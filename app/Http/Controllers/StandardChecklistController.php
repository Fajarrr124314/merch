<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\StandardVmCategory;
use App\Models\StandardVmItem;
use App\Models\StoreStandardChecklist;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StandardChecklistController extends Controller
{
    /**
     * Display standard VM checklist page based on user role and active category.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $categories = StandardVmCategory::with('items')->orderBy('sort_order', 'asc')->get();

        // Determine active subfeature category from query string or default to first category ('supermarket')
        $activeSlug = $request->get('category', 'supermarket');
        $activeCategory = $categories->firstWhere('slug', $activeSlug) ?? $categories->first();

        if ($user->isAdmin() || $user->isRegional() || $user->isManager()) {
            return $this->adminOrRegionalIndex($request, $user, $categories, $activeCategory);
        }

        return $this->staffIndex($user, $categories, $activeCategory);
    }

    /**
     * Admin, Regional & Manager view: monitor store compliance & handle audit findings.
     */
    protected function adminOrRegionalIndex(Request $request, $user, $categories, $activeCategory)
    {
        $regions = Region::orderBy('name', 'asc')->get();
        $selectedRegionId = $request->get('region_id');

        $query = User::where('role', 'staff');

        // Scoping by role
        if ($user->isRegional()) {
            // Regional inspectors only view stores in their assigned region
            if ($user->region_id) {
                $query->where('region_id', $user->region_id);
            }
        } elseif ($user->isManager()) {
            // Manager only views their own store
            $query->where('store_name', $user->store_name);
        } elseif ($user->isAdmin() && $selectedRegionId) {
            // Admin can filter by region
            $query->where('region_id', $selectedRegionId);
        }

        $stores = $query->orderBy('store_name', 'asc')->get();
        $selectedStoreId = $request->get('store_id');

        $totalItemsCount = StandardVmItem::count();
        $catItemIds = $activeCategory->items->pluck('id');
        $catTotalItems = $activeCategory->items->count();

        $storeSummaries = [];
        foreach ($stores as $store) {
            $userChecklists = StoreStandardChecklist::where('user_id', $store->id)->get();
            $completedCount = $userChecklists->whereIn('status', ['sesuai', 'selesai'])->count();
            $overallPercent = $totalItemsCount > 0 ? round(($completedCount / $totalItemsCount) * 100) : 0;

            // Stats for active subfeature category
            $catChecklists = $userChecklists->whereIn('item_id', $catItemIds);
            $catCompleted = $catChecklists->whereIn('status', ['sesuai', 'selesai'])->count();
            $catPercent = $catTotalItems > 0 ? round(($catCompleted / $catTotalItems) * 100) : 0;

            // Pending fix count
            $pendingFixes = $catChecklists->where('status', 'perlu_perbaikan')->count();
            $verifyFixes = $catChecklists->where('status', 'proses_verifikasi')->count();

            $storeSummaries[] = [
                'store' => $store,
                'checklists' => $catChecklists,
                'completed_count' => $catCompleted,
                'total_count' => $catTotalItems,
                'percent' => $catPercent,
                'overall_percent' => $overallPercent,
                'pending_fixes' => $pendingFixes,
                'verify_fixes' => $verifyFixes,
            ];
        }

        // Active store inspector details
        $activeStore = null;
        $activeChecklists = collect();

        if ($selectedStoreId) {
            $activeStore = $stores->firstWhere('id', $selectedStoreId);
            if ($activeStore) {
                // Ensure checklists exist for all standard items for active store
                $allItems = StandardVmItem::all();
                foreach ($allItems as $item) {
                    StoreStandardChecklist::firstOrCreate(
                        [
                            'user_id' => $activeStore->id,
                            'item_id' => $item->id,
                        ],
                        [
                            'store_name' => $activeStore->store_name,
                            'status' => 'belum',
                            'is_completed' => false,
                        ]
                    );
                }

                $activeChecklists = StoreStandardChecklist::with(['item.category', 'auditor'])
                    ->where('user_id', $activeStore->id)
                    ->whereIn('item_id', $catItemIds)
                    ->get();
            }
        }

        return view('standard_checklists.admin', compact(
            'categories',
            'activeCategory',
            'regions',
            'selectedRegionId',
            'stores',
            'storeSummaries',
            'totalItemsCount',
            'catTotalItems',
            'selectedStoreId',
            'activeStore',
            'activeChecklists'
        ));
    }

    /**
     * Staff view: audit & checklist standard VM items + handle repair requests.
     */
    protected function staffIndex($user, $categories, $activeCategory)
    {
        // Ensure store checklists exist for all standard items
        $allItems = StandardVmItem::all();
        foreach ($allItems as $item) {
            StoreStandardChecklist::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'item_id' => $item->id,
                ],
                [
                    'store_name' => $user->store_name,
                    'status' => 'belum',
                    'is_completed' => false,
                    'photo_path' => null,
                    'notes' => null,
                ]
            );
        }

        $allChecklists = StoreStandardChecklist::with(['item.category', 'auditor'])
            ->where('user_id', $user->id)
            ->get();

        $totalItems = $allChecklists->count();
        $completedItems = $allChecklists->whereIn('status', ['sesuai', 'selesai'])->count();
        $overallPercent = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;

        // Checklists for the active subfeature category
        $catItemIds = $activeCategory->items->pluck('id');
        $activeChecklists = $allChecklists->whereIn('item_id', $catItemIds);
        $catTotal = $activeChecklists->count();
        $catCompleted = $activeChecklists->whereIn('status', ['sesuai', 'selesai'])->count();
        $catPercent = $catTotal > 0 ? round(($catCompleted / $catTotal) * 100) : 0;

        $pendingFixesCount = $activeChecklists->where('status', 'perlu_perbaikan')->count();

        return view('standard_checklists.staff', compact(
            'categories',
            'activeCategory',
            'activeChecklists',
            'totalItems',
            'completedItems',
            'overallPercent',
            'catTotal',
            'catCompleted',
            'catPercent',
            'pendingFixesCount'
        ));
    }

    /**
     * Submit or update a standard checklist item (Staff).
     */
    public function submitChecklist(Request $request)
    {
        $request->validate([
            'store_standard_checklist_id' => 'required|exists:store_standard_checklists,id',
            'status' => 'nullable|in:sesuai,perlu_perbaikan,proses_verifikasi,selesai,tidak_ada,belum',
            'is_completed' => 'nullable|boolean',
            'notes' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ], [
            'photo.max' => 'Ukuran foto bukti tidak boleh lebih dari 5 MB.',
            'photo.image' => 'File foto harus berupa gambar (JPG, PNG, WEBP).',
        ]);

        $item = StoreStandardChecklist::findOrFail($request->store_standard_checklist_id);

        if ($item->user_id !== Auth::id() && !Auth::user()->isAdmin() && !Auth::user()->isRegional()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $data = [
            'checked_at' => now(),
        ];

        if ($request->has('status')) {
            $data['status'] = $request->status;
            if (in_array($request->status, ['sesuai', 'selesai'])) {
                $data['is_completed'] = true;
            } elseif ($request->status === 'belum') {
                $data['is_completed'] = false;
            }
        }

        if ($request->has('notes')) {
            $data['notes'] = $request->notes;
        }

        // Upload photo proof
        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            try {
                $targetDir = storage_path('app/public/standard_checklists');
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0775, true);
                }

                if ($item->photo_path && Storage::disk('public')->exists($item->photo_path)) {
                    Storage::disk('public')->delete($item->photo_path);
                }

                $path = $request->file('photo')->store('standard_checklists', 'public');
                $data['photo_path'] = $path;
                $data['is_completed'] = true;
                if ($item->status === 'belum') {
                    $data['status'] = 'sesuai';
                }
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', 'Gagal mengunggah foto bukti: ' . $e->getMessage());
            }
        }

        $item->update($data);

        return redirect()->back()->with('success', 'Checklist Standart VM "' . $item->item->name . '" berhasil diperbarui.');
    }

    /**
     * Regional / Admin submits an Audit Finding (Foto Sebelum + Catatan Perbaikan).
     */
    public function storeFinding(Request $request)
    {
        $user = Auth::user();
        if (!$user->isRegional() && !$user->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak. Hanya VM Regional/Admin yang dapat mencatat temuan perbaikan.');
        }

        $request->validate([
            'store_standard_checklist_id' => 'required|exists:store_standard_checklists,id',
            'finding_notes' => 'required|string|max:1000',
            'finding_photo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ], [
            'finding_notes.required' => 'Catatan instruksi perbaikan wajib diisi.',
            'finding_photo.required' => 'Foto bukti sebelum perbaikan wajib diunggah.',
            'finding_photo.max' => 'Ukuran foto bukti tidak boleh lebih dari 5 MB.',
        ]);

        $item = StoreStandardChecklist::findOrFail($request->store_standard_checklist_id);

        try {
            $targetDir = storage_path('app/public/standard_checklists/findings');
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0775, true);
            }

            if ($item->finding_photo_path && Storage::disk('public')->exists($item->finding_photo_path)) {
                Storage::disk('public')->delete($item->finding_photo_path);
            }

            $path = $request->file('finding_photo')->store('standard_checklists/findings', 'public');

            $item->update([
                'auditor_id' => $user->id,
                'status' => 'perlu_perbaikan',
                'is_completed' => false,
                'finding_notes' => $request->finding_notes,
                'finding_photo_path' => $path,
                'fix_photo_path' => null,
                'fix_notes' => null,
                'checked_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Catatan temuan & instruksi perbaikan berhasil dikirim ke toko.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan temuan: ' . $e->getMessage());
        }
    }

    /**
     * Admin Pusat submits/updates an Executive Note on a standard checklist item.
     */
    public function storeAdminNotes(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak. Hanya Admin Pusat yang dapat menambah catatan pusat.');
        }

        $request->validate([
            'store_standard_checklist_id' => 'required|exists:store_standard_checklists,id',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $item = StoreStandardChecklist::findOrFail($request->store_standard_checklist_id);
        $item->update([
            'admin_notes' => $request->admin_notes,
        ]);

        return redirect()->back()->with('success', 'Catatan Admin Pusat untuk "' . $item->item->name . '" berhasil disimpan.');
    }

    /**
     * Staff uploads Fix Proof (Foto Sesudah Perbaikan + Catatan).
     */
    public function submitFix(Request $request)
    {
        $request->validate([
            'store_standard_checklist_id' => 'required|exists:store_standard_checklists,id',
            'fix_notes' => 'nullable|string|max:1000',
            'fix_photo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ], [
            'fix_photo.required' => 'Foto bukti sesudah perbaikan wajib diunggah.',
            'fix_photo.max' => 'Ukuran foto bukti tidak boleh lebih dari 5 MB.',
        ]);

        $item = StoreStandardChecklist::findOrFail($request->store_standard_checklist_id);

        if ($item->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        try {
            $targetDir = storage_path('app/public/standard_checklists/fixes');
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0775, true);
            }

            if ($item->fix_photo_path && Storage::disk('public')->exists($item->fix_photo_path)) {
                Storage::disk('public')->delete($item->fix_photo_path);
            }

            $path = $request->file('fix_photo')->store('standard_checklists/fixes', 'public');

            $item->update([
                'status' => 'proses_verifikasi',
                'fix_photo_path' => $path,
                'fix_notes' => $request->fix_notes,
                'checked_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Bukti perbaikan untuk "' . $item->item->name . '" berhasil dikirim dan menunggu verifikasi Regional.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal mengirim bukti perbaikan: ' . $e->getMessage());
        }
    }

    /**
     * Staf Cabang submits a proactive report (Foto Sebelum Kondisi Area + Catatan Pengajuan Perbaikan).
     */
    public function submitProactive(Request $request)
    {
        $request->validate([
            'store_standard_checklist_id' => 'required|exists:store_standard_checklists,id',
            'finding_photo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'finding_notes' => 'required|string|max:1000',
        ], [
            'finding_photo.required' => 'Foto kondisi sebelum perbaikan wajib diunggah.',
            'finding_notes.required' => 'Penjelasan perbaikan wajib diisi.',
            'finding_photo.max' => 'Ukuran foto tidak boleh lebih dari 5 MB.',
        ]);

        $item = StoreStandardChecklist::findOrFail($request->store_standard_checklist_id);

        if ($item->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        try {
            $targetDir = storage_path('app/public/standard_checklists/findings');
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0775, true);
            }

            if ($item->finding_photo_path && Storage::disk('public')->exists($item->finding_photo_path)) {
                Storage::disk('public')->delete($item->finding_photo_path);
            }

            $path = $request->file('finding_photo')->store('standard_checklists/findings', 'public');

            $item->update([
                'status' => 'proses_pengajuan',
                'finding_notes' => '[Pengajuan Perbaikan Cabang] ' . $request->finding_notes,
                'finding_photo_path' => $path,
                'checked_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Pengajuan perbaikan kondisi area berhasil dikirim ke Regional untuk disetujui.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal mengirim pengajuan perbaikan: ' . $e->getMessage());
        }
    }

    /**
     * Regional / Admin verifies & approves completed fix or proactive submission.
     */
    public function verifyFix(Request $request)
    {
        $user = Auth::user();
        if (!$user->isRegional() && !$user->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'store_standard_checklist_id' => 'required|exists:store_standard_checklists,id',
            'action' => 'required|in:approve,reject',
            'notes' => 'nullable|string|max:1000',
        ]);

        $item = StoreStandardChecklist::findOrFail($request->store_standard_checklist_id);

        if ($item->status === 'proses_pengajuan') {
            if ($request->action === 'approve') {
                $notes = $request->filled('notes') ? '[Instruksi Regional] ' . $request->notes : $item->finding_notes;
                $item->update([
                    'status' => 'perlu_perbaikan',
                    'finding_notes' => $notes,
                    'is_completed' => false,
                    'checked_at' => now(),
                ]);
                return redirect()->back()->with('success', 'Pengajuan perbaikan dari toko disetujui. Catatan & instruksi dikirim ke toko untuk mengunggah foto sesudah perbaikan.');
            } else {
                $notes = $request->filled('notes') ? '[Catatan Penolakan Regional] ' . $request->notes : $item->finding_notes;
                $item->update([
                    'status' => 'sesuai',
                    'finding_notes' => $notes,
                    'is_completed' => true,
                ]);
                return redirect()->back()->with('info', 'Pengajuan perbaikan dari toko ditolak karena area dianggap sudah sesuai standar.');
            }
        }

        if ($request->action === 'approve') {
            $notes = $request->filled('notes') ? $request->notes : $item->finding_notes;
            $item->update([
                'status' => 'selesai',
                'finding_notes' => $notes,
                'is_completed' => true,
                'checked_at' => now(),
            ]);
            return redirect()->back()->with('success', 'Perbaikan untuk "' . $item->item->name . '" di toko ' . $item->store_name . ' telah disetujui & diverifikasi selesai.');
        } else {
            $notes = $request->filled('notes') ? '[Revisi Regional] ' . $request->notes : ($item->finding_notes ?: 'Foto perbaikan belum sesuai standar, mohon lakukan perbaikan ulang & kirim foto terbaru.');
            $item->update([
                'status' => 'perlu_perbaikan',
                'is_completed' => false,
                'finding_notes' => $notes,
            ]);
            return redirect()->back()->with('warning', 'Perbaikan ditolak dan dikembalikan ke cabang untuk mengunggah foto perbaikan terbaru.');
        }
    }

    /**
     * Admin creates a new standard item (titik pemeriksaan).
     */
    public function storeItem(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'category_id' => 'required|exists:standard_vm_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        StandardVmItem::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'sort_order' => StandardVmItem::where('category_id', $request->category_id)->max('sort_order') + 1,
        ]);

        return redirect()->back()->with('success', 'Titik pemeriksaan standart baru berhasil ditambahkan.');
    }

    /**
     * Admin deletes a standard item.
     */
    public function destroyItem(StandardVmItem $item)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $item->delete();

        return redirect()->back()->with('success', 'Titik pemeriksaan standart berhasil dihapus.');
    }
}
