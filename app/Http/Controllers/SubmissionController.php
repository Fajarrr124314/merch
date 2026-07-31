<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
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

        return redirect()->route('dashboard')->with('success', $message);
    }

    /**
     * Central Admin reviews a store submission.
     */
    public function review(Request $request, Submission $submission)
    {
        // Ensure only admin can perform reviews
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'status' => 'required|in:approved,revision',
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'status' => $request->status,
            'feedback' => $request->feedback ?: $request->admin_notes,
            'admin_notes' => $request->feedback ?: $request->admin_notes,
        ]);

        $statusText = $request->status === 'approved' ? 'DISETUJUI' : 'PERLU REVISI';
        
        return redirect()->route('dashboard')->with('success', "Laporan display dari {$submission->store_name} telah diperbarui dengan status: {$statusText}.");
    }
}
