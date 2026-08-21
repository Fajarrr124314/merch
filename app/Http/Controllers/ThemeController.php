<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ThemeController extends Controller
{

    /**
     * Display a listing of themes.
     */
    public function index()
    {
        $this->checkAdmin();
        $themes = Theme::orderBy('created_at', 'desc')->get();
        $submissions = Submission::with('theme')->orderBy('updated_at', 'desc')->get();
        $pendingSubmissionsCount = $submissions->where('status', 'pending')->count();
        return view('themes.index', compact('themes', 'submissions', 'pendingSubmissionsCount'));
    }

    /**
     * Show the form for creating a new theme.
     */
    public function create()
    {
        $this->checkAdmin();
        $branches = User::where('role', 'staff')->orderBy('store_name', 'asc')->get();
        return view('themes.create', compact('branches'));
    }

    /**
     * Store a newly created theme in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'season' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:draft,active,archived',
            'guideline_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'colors' => 'nullable|array',
            'colors.*' => 'nullable|string|size:7', // e.g. #ffffff
            'target_branches' => 'nullable|array',
            'photo_slot_labels' => 'nullable|array',
        ]);

        $data = $request->except(['guideline_image', 'colors', 'target_branches', 'photo_slot_labels']);

        // Handle photo slot labels dynamically (slot_1, slot_2, ..., slot_N)
        $rawLabels = $request->input('photo_slot_labels', []);
        $slotLabels = [];
        if (is_array($rawLabels)) {
            foreach ($rawLabels as $key => $val) {
                if (!empty($key) && str_starts_with($key, 'slot_')) {
                    $slotLabels[$key] = $val !== null ? trim($val) : '';
                }
            }
        }
        $data['photo_slot_labels'] = $slotLabels;

        // Handle target branches
        $targetBranches = $request->input('target_branches', ['all']);
        if (in_array('all', $targetBranches)) {
            $targetBranches = ['all'];
        }
        $data['target_branches'] = $targetBranches;

        // Handle color palette
        $colors = array_filter($request->input('colors', []), function($val) {
            return !empty($val) && str_starts_with($val, '#');
        });
        $data['color_palette'] = array_values($colors);

        // Handle file upload
        if ($request->hasFile('guideline_image')) {
            $path = $request->file('guideline_image')->store('guidelines', 'public');
            $data['guideline_image'] = $path;
        }

        // If status is active, we should archive or draft others?
        // To keep it simple, we allow multiple active, but typically only one is actively compliance-tracked
        if ($request->status === 'active') {
            // Optional: Theme::where('status', 'active')->update(['status' => 'draft']);
        }

        Theme::create($data);

        return redirect()->route('themes.index')->with('success', 'Tema baru berhasil dibuat dan disimpan.');
    }

    /**
     * Show the form for editing the specified theme.
     */
    public function edit(Theme $theme)
    {
        $this->checkAdmin();
        $branches = User::where('role', 'staff')->orderBy('store_name', 'asc')->get();
        return view('themes.edit', compact('theme', 'branches'));
    }

    /**
     * Update the specified theme in storage.
     */
    public function update(Request $request, Theme $theme)
    {
        $this->checkAdmin();
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'season' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:draft,active,archived',
            'guideline_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'colors' => 'nullable|array',
            'colors.*' => 'nullable|string|size:7',
            'target_branches' => 'nullable|array',
            'photo_slot_labels' => 'nullable|array',
        ]);

        $data = $request->except(['guideline_image', 'colors', 'target_branches', 'photo_slot_labels']);

        // Handle photo slot labels dynamically (slot_1, slot_2, ..., slot_N)
        $rawLabels = $request->input('photo_slot_labels', []);
        $slotLabels = [];
        if (is_array($rawLabels)) {
            foreach ($rawLabels as $key => $val) {
                if (!empty($key) && str_starts_with($key, 'slot_')) {
                    $slotLabels[$key] = $val !== null ? trim($val) : '';
                }
            }
        }
        $data['photo_slot_labels'] = $slotLabels;

        // Handle target branches
        $targetBranches = $request->input('target_branches', ['all']);
        if (in_array('all', $targetBranches)) {
            $targetBranches = ['all'];
        }
        $data['target_branches'] = $targetBranches;

        // Handle color palette
        $colors = array_filter($request->input('colors', []), function($val) {
            return !empty($val) && str_starts_with($val, '#');
        });
        $data['color_palette'] = array_values($colors);

        // Handle file upload
        if ($request->hasFile('guideline_image')) {
            // Delete old image if exists
            if ($theme->guideline_image) {
                Storage::disk('public')->delete($theme->guideline_image);
            }

            $path = $request->file('guideline_image')->store('guidelines', 'public');
            $data['guideline_image'] = $path;
        }

        $theme->update($data);

        return redirect()->route('themes.index')->with('success', 'Tema berhasil diperbarui.');
    }

    /**
     * Remove the specified theme from storage.
     */
    public function destroy(Theme $theme)
    {
        $this->checkAdmin();
        if ($theme->guideline_image) {
            Storage::disk('public')->delete($theme->guideline_image);
        }
        
        $theme->delete();

        return redirect()->route('themes.index')->with('success', 'Tema berhasil dihapus.');
    }

    /**
     * Quick update theme guideline banner from admin dashboard.
     */
    public function quickUpdateBanner(Request $request, Theme $theme)
    {
        $this->checkAdmin();
        
        $request->validate([
            'guideline_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        if ($request->hasFile('guideline_image') && $request->file('guideline_image')->isValid()) {
            try {
                $targetDir = storage_path('app/public/guidelines');
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0775, true);
                }

                // Delete old image if exists
                if ($theme->guideline_image && Storage::disk('public')->exists($theme->guideline_image)) {
                    Storage::disk('public')->delete($theme->guideline_image);
                }

                $path = $request->file('guideline_image')->store('guidelines', 'public');
                $theme->update(['guideline_image' => $path]);

                return redirect()->route('dashboard')->with('success', 'Banner panduan tema "' . $theme->name . '" berhasil diperbarui!');
            } catch (\Throwable $e) {
                return redirect()->route('dashboard')->with('error', 'Gagal memperbarui banner panduan: ' . $e->getMessage());
            }
        }

        return redirect()->route('dashboard')->with('error', 'Gagal memperbarui banner panduan.');
    }

    /**
     * Check if user is an admin.
     */
    private function checkAdmin(): void
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Admin Pusat.');
        }
    }
}
