<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    /**
     * Display theme guidelines and submission upload form for branch stores.
     */
    public function index()
    {
        $user = Auth::user();

        // Get active themes targeting this store
        $activeThemes = Theme::where('status', 'active')
            ->orderBy('start_date', 'desc')
            ->get()
            ->filter(function ($theme) use ($user) {
                if (empty($theme->target_branches)) {
                    return true;
                }
                return in_array('all', $theme->target_branches) || in_array($user->store_name, $theme->target_branches);
            });

        // Get current submission for active theme if any
        $activeTheme = $activeThemes->first();
        $submission = null;
        if ($activeTheme) {
            $submission = Submission::where('theme_id', $activeTheme->id)
                ->where('user_id', $user->id)
                ->first();
        }

        return view('display_tema.index', compact('activeThemes', 'activeTheme', 'submission'));
    }

    /**
     * Store or update a store display submission.
     */
    public function store(Request $request)
    {
        $request->validate([
            'theme_id' => 'required|exists:themes,id',
            'photo_window' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'photo_mannequin' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'photo_shelf' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'photo_focal_point' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ], [
            'photo_window.max' => 'Ukuran foto Window Display melebihi 5 MB. Maksimal ukuran foto adalah 5 MB.',
            'photo_mannequin.max' => 'Ukuran foto Mannequin melebihi 5 MB. Maksimal ukuran foto adalah 5 MB.',
            'photo_shelf.max' => 'Ukuran foto Wall & Shelf melebihi 5 MB. Maksimal ukuran foto adalah 5 MB.',
            'photo_focal_point.max' => 'Ukuran foto Focal Point & POSM melebihi 5 MB. Maksimal ukuran foto adalah 5 MB.',
        ]);

        $user = Auth::user();

        // Check if submission already exists for this theme and store
        $submission = Submission::where('theme_id', $request->theme_id)
            ->where('user_id', $user->id)
            ->first();

        // If it's a new submission, ensure at least one photo is uploaded
        if (!$submission && !$request->hasFile('photo_window') && !$request->hasFile('photo_mannequin') && !$request->hasFile('photo_shelf') && !$request->hasFile('photo_focal_point')) {
            return redirect()->back()->with('error', 'Silakan unggah minimal salah satu foto display toko Anda.');
        }

        $data = [
            'theme_id' => $request->theme_id,
            'user_id' => $user->id,
            'store_name' => $user->store_name,
            'status' => 'pending', // Reset status to pending on new/updated submission
        ];

        // Process uploads safely
        $targetDir = storage_path('app/public/submissions');
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        try {
            if ($request->hasFile('photo_window') && $request->file('photo_window')->isValid()) {
                if ($submission && $submission->photo_window && Storage::disk('public')->exists($submission->photo_window)) {
                    Storage::disk('public')->delete($submission->photo_window);
                }
                $data['photo_window'] = $request->file('photo_window')->store('submissions', 'public');
            }

            if ($request->hasFile('photo_mannequin') && $request->file('photo_mannequin')->isValid()) {
                if ($submission && $submission->photo_mannequin && Storage::disk('public')->exists($submission->photo_mannequin)) {
                    Storage::disk('public')->delete($submission->photo_mannequin);
                }
                $data['photo_mannequin'] = $request->file('photo_mannequin')->store('submissions', 'public');
            }

            if ($request->hasFile('photo_shelf') && $request->file('photo_shelf')->isValid()) {
                if ($submission && $submission->photo_shelf && Storage::disk('public')->exists($submission->photo_shelf)) {
                    Storage::disk('public')->delete($submission->photo_shelf);
                }
                $data['photo_shelf'] = $request->file('photo_shelf')->store('submissions', 'public');
            }

            if ($request->hasFile('photo_focal_point') && $request->file('photo_focal_point')->isValid()) {
                if ($submission && $submission->photo_focal_point && Storage::disk('public')->exists($submission->photo_focal_point)) {
                    Storage::disk('public')->delete($submission->photo_focal_point);
                }
                $data['photo_focal_point'] = $request->file('photo_focal_point')->store('submissions', 'public');
            }

            // Handle dynamic extra photos (slot_5, slot_6, ...)
            $extraPhotos = $submission ? ($submission->extra_photos ?? []) : [];
            if ($request->hasFile('extra_photos')) {
                foreach ($request->file('extra_photos') as $slotKey => $file) {
                    if ($file && $file->isValid()) {
                        if (isset($extraPhotos[$slotKey]) && Storage::disk('public')->exists($extraPhotos[$slotKey])) {
                            Storage::disk('public')->delete($extraPhotos[$slotKey]);
                        }
                        $extraPhotos[$slotKey] = $file->store('submissions', 'public');
                    }
                }
            }
            $data['extra_photos'] = $extraPhotos;
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah foto laporan: ' . $e->getMessage());
        }

        if ($submission) {
            $submission->update($data);
            $message = 'Laporan display toko berhasil diperbarui dan dikirim ulang untuk direview.';
        } else {
            Submission::create($data);
            $message = 'Laporan display toko berhasil diunggah dan dikirim ke Admin Pusat.';
        }

        return redirect()->route('display-tema.index')->with('success', $message);
    }

    /**
     * Delete a specific photo slot from a store submission.
     */
    public function deletePhoto(Request $request, Submission $submission, string $slot)
    {
        $user = Auth::user();

        // Ensure staff owns the submission or is admin
        if ($user->id !== $submission->user_id && !$user->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $validSlots = ['photo_window', 'photo_mannequin', 'photo_shelf', 'photo_focal_point'];

        if (in_array($slot, $validSlots)) {
            if ($submission->$slot && Storage::disk('public')->exists($submission->$slot)) {
                Storage::disk('public')->delete($submission->$slot);
            }
            $submission->update([
                $slot => null,
                'status' => 'pending', // Reset status to pending when a photo is changed/deleted
            ]);
        } elseif (str_starts_with($slot, 'slot_')) {
            $extraPhotos = $submission->extra_photos ?? [];
            if (isset($extraPhotos[$slot])) {
                if (Storage::disk('public')->exists($extraPhotos[$slot])) {
                    Storage::disk('public')->delete($extraPhotos[$slot]);
                }
                unset($extraPhotos[$slot]);
                $submission->update([
                    'extra_photos' => $extraPhotos,
                    'status' => 'pending',
                ]);
            }
        }

        return redirect()->back()->with('success', 'Foto display berhasil dihapus.');
    }

    /**
     * Delete entire store submission.
     */
    public function destroy(Submission $submission)
    {
        $user = Auth::user();
        if ($user->id !== $submission->user_id && !$user->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $photos = [$submission->photo_window, $submission->photo_mannequin, $submission->photo_shelf, $submission->photo_focal_point];
        foreach ($photos as $p) {
            if ($p && Storage::disk('public')->exists($p)) {
                Storage::disk('public')->delete($p);
            }
        }
        if (is_array($submission->extra_photos)) {
            foreach ($submission->extra_photos as $ex) {
                if ($ex && Storage::disk('public')->exists($ex)) {
                    Storage::disk('public')->delete($ex);
                }
            }
        }

        $submission->delete();

        return redirect()->route('display-tema.index')->with('success', 'Seluruh laporan foto display toko berhasil dihapus.');
    }

    /**
     * Display store display submissions within VM Regional's assigned region for review.
     */
    public function regionalIndex()
    {
        $user = Auth::user();
        if (!$user->isRegional()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Menu ini khusus VM Regional.');
        }

        $region = null;
        if ($user->region_id) {
            $region = \App\Models\Region::find($user->region_id);
            $storeNames = User::where('region_id', $user->region_id)->pluck('store_name')->toArray();

            $submissions = Submission::with(['theme', 'user'])
                ->where(function($q) use ($storeNames, $user) {
                    $q->whereIn('store_name', $storeNames)
                      ->orWhereHas('user', function($uQ) use ($user) {
                          $uQ->where('region_id', $user->region_id);
                      });
                })
                ->orderBy('updated_at', 'desc')
                ->get();

            // Fallback: If no specific region matches, return all submissions
            if ($submissions->isEmpty()) {
                $submissions = Submission::with(['theme', 'user'])
                    ->orderBy('updated_at', 'desc')
                    ->get();
            }
        } else {
            $submissions = Submission::with(['theme', 'user'])
                ->orderBy('updated_at', 'desc')
                ->get();
        }

        $pendingCount = $submissions->where('status', 'pending')->count();

        return view('regional_submissions.index', compact('region', 'submissions', 'pendingCount'));
    }

    /**
     * Regional Inspector or Central Admin reviews a store submission.
     */
    public function review(Request $request, Submission $submission)
    {
        $user = Auth::user();

        // Ensure only Admin or VM Regional can perform reviews
        if (!$user->isAdmin() && !$user->isRegional()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        // If VM Regional, check if store is in their region
        if ($user->isRegional()) {
            $request->validate([
                'status' => 'required|in:approved,revision',
                'feedback' => 'nullable|string',
            ]);

            $submission->update([
                'status' => $request->status,
                'feedback' => $request->feedback ?: $request->admin_notes,
            ]);

            $statusText = $request->status === 'approved' ? 'DISETUJUI (Siap Dilihat Pusat)' : 'PERLU REVISI';
            return redirect()->back()->with('success', "Laporan display dari {$submission->store_name} telah diperbarui dengan status: {$statusText}.");
        }

        // If Admin Pusat, update executive notes directly without changing status
        $submission->update([
            'admin_notes' => $request->admin_notes ?: $request->feedback,
        ]);

        return redirect()->back()->with('success', "Catatan Admin Pusat untuk {$submission->store_name} berhasil disimpan.");
    }
}
