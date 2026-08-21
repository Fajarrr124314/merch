<?php

namespace App\Http\Controllers;

use App\Models\ChecklistTemplate;
use App\Models\StoreChecklist;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChecklistController extends Controller
{
    /**
     * Display the checklist dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        if ($user->isAdmin() || $user->isRegional()) {
            $activeTheme = Theme::where('status', 'active')->orderBy('start_date', 'desc')->first();
            return $this->adminIndex($activeTheme);
        }

        $activeTheme = Theme::where('status', 'active')
            ->orderBy('start_date', 'desc')
            ->get()
            ->filter(function ($theme) use ($user) {
                if (empty($theme->target_branches)) {
                    return true;
                }
                return in_array('all', $theme->target_branches) || in_array($user->store_name, $theme->target_branches);
            })
            ->first();

        return $this->staffIndex($user, $activeTheme);
    }

    /**
     * Admin & Regional view: manage template tasks and review store completions.
     */
    protected function adminIndex($activeTheme)
    {
        $user = Auth::user();
        $templates = ChecklistTemplate::orderBy('created_at', 'desc')->get();
        
        $query = User::where('role', 'staff');
        if ($user->isRegional() && $user->region_id) {
            $query->where('region_id', $user->region_id);
        }
        $stores = $query->orderBy('store_name', 'asc')->get();
        $branches = $stores;

        // Get all completed checklists grouped by store for the active theme
        $storeSubmissions = [];
        if ($activeTheme) {
            foreach ($stores as $store) {
                // Filter checklists that apply only to this store
                $storeTemplates = $templates->filter(function($t) use ($store) {
                    if (empty($t->target_branches)) {
                        return true;
                    }
                    return in_array('all', $t->target_branches) || in_array($store->store_name, $t->target_branches);
                });

                $storeTemplateIds = $storeTemplates->pluck('id');

                $checklists = StoreChecklist::with('template')
                    ->where('theme_id', $activeTheme->id)
                    ->where('user_id', $store->id)
                    ->whereIn('checklist_template_id', $storeTemplateIds)
                    ->get();
                
                $completedCount = $checklists->where('is_completed', true)->count();
                $totalTemplates = $storeTemplates->count();
                $completionPercent = $totalTemplates > 0 ? round(($completedCount / $totalTemplates) * 100) : 0;

                $storeSubmissions[] = [
                    'store' => $store,
                    'checklists' => $checklists,
                    'completed_count' => $completedCount,
                    'total_count' => $totalTemplates,
                    'percent' => $completionPercent,
                ];
            }
        }

        return view('checklists.admin', compact('templates', 'storeSubmissions', 'activeTheme', 'branches'));
    }

    /**
     * Staff view: check off items and upload photos.
     */
    protected function staffIndex($user, $activeTheme)
    {
        // Load only templates targeted to this branch
        $templates = ChecklistTemplate::orderBy('created_at', 'asc')
            ->get()
            ->filter(function ($template) use ($user) {
                if (empty($template->target_branches)) {
                    return true;
                }
                return in_array('all', $template->target_branches) || in_array($user->store_name, $template->target_branches);
            });

        $checklists = collect();
        $storeName = $user->store_name ?: 'Cabang Toko';

        if ($activeTheme) {
            // Get or create store checklists for the active theme
            foreach ($templates as $template) {
                $item = StoreChecklist::firstOrCreate(
                    [
                        'theme_id' => $activeTheme->id,
                        'user_id' => $user->id,
                        'checklist_template_id' => $template->id,
                    ],
                    [
                        'store_name' => $storeName,
                        'is_completed' => false,
                        'photo_path' => null,
                    ]
                );
                $checklists->push($item);
            }
        }

        return view('checklists.staff', compact('checklists', 'activeTheme', 'templates'));
    }

    /**
     * Admin creates a new checklist task template.
     */
    public function storeTemplate(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'task_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_branches' => 'nullable|array',
        ]);

        $targetBranches = $request->input('target_branches', ['all']);
        if (in_array('all', $targetBranches)) {
            $targetBranches = ['all'];
        }

        ChecklistTemplate::create([
            'task_name' => $request->task_name,
            'description' => $request->description,
            'target_branches' => $targetBranches,
        ]);

        return redirect()->back()->with('success', 'Tugas checklist baru berhasil ditambahkan.');
    }

    /**
     * Admin deletes a checklist task template.
     */
    public function destroyTemplate(ChecklistTemplate $template)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $template->delete();

        return redirect()->back()->with('success', 'Tugas checklist berhasil dihapus.');
    }

    /**
     * Staff submits or updates a checklist item.
     */
    public function submitChecklist(Request $request)
    {
        $request->validate([
            'store_checklist_id' => 'required|exists:store_checklists,id',
            'is_completed' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ], [
            'photo.max' => 'Ukuran foto bukti tidak boleh lebih dari 5 MB. Harap kompres atau pilih foto dengan ukuran maksimal 5 MB.',
            'photo.image' => 'File foto harus berupa gambar (JPG, PNG, WEBP).',
        ]);

        $item = StoreChecklist::findOrFail($request->store_checklist_id);

        // Ensure user owns this store checklist
        if ($item->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $data = [];
        
        // Handle checkbox completion
        $data['is_completed'] = $request->has('is_completed') ? (bool) $request->is_completed : false;

        // Handle file upload safely
        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            try {
                // Ensure target directory exists
                $targetDir = storage_path('app/public/checklists');
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0775, true);
                }

                // Delete old photo if exists
                if ($item->photo_path && Storage::disk('public')->exists($item->photo_path)) {
                    Storage::disk('public')->delete($item->photo_path);
                }

                $path = $request->file('photo')->store('checklists', 'public');
                $data['photo_path'] = $path;
                
                // Auto complete task when uploading a photo
                $data['is_completed'] = true;
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', 'Gagal mengunggah gambar: ' . $e->getMessage());
            }
        }

        $item->update($data);

        return redirect()->back()->with('success', 'Tugas checklist "' . $item->template->task_name . '" berhasil diperbarui.');
    }
}
