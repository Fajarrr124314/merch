<?php

namespace App\Http\Controllers;

use App\Models\Theme;
use App\Models\Submission;
use App\Models\User;
use App\Models\ChecklistTemplate;
use App\Models\StoreChecklist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArchiveController extends Controller
{
    /**
     * Display list of archived themes grouped by month/period.
     */
    public function index(Request $request)
    {
        $query = Theme::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('season', 'like', "%{$search}%");
            });
        }

        // Get all themes (sorted newest first)
        $themes = $query->orderBy('start_date', 'desc')->get();

        // Calculate summary metadata for each theme card
        $totalStoresCount = User::where('role', 'staff')->count();
        foreach ($themes as $theme) {
            $submissionsCount = Submission::where('theme_id', $theme->id)->count();
            $approvedCount = Submission::where('theme_id', $theme->id)->where('status', 'approved')->count();
            $complianceRate = $totalStoresCount > 0 ? round(($approvedCount / $totalStoresCount) * 100) : 0;

            $theme->submissions_count = $submissionsCount;
            $theme->approved_count = $approvedCount;
            $theme->compliance_rate = $complianceRate;
        }

        return view('archives.index', compact('themes'));
    }

    /**
     * Display detailed archive report for a specific theme.
     */
    public function show($id)
    {
        $theme = Theme::findOrFail($id);
        $totalStores = User::where('role', 'staff')->orderBy('store_name', 'asc')->get();
        $allTemplates = ChecklistTemplate::all();
        
        // Calculate Historical Leaderboard for this specific theme
        $leaderboard = [];
        foreach ($totalStores as $store) {
            $storeTemplates = $allTemplates->filter(function($t) use ($store) {
                return empty($t->target_branches) || in_array('all', $t->target_branches) || in_array($store->store_name, $t->target_branches);
            });
            
            $totalChecklists = $storeTemplates->count();
            $checklistPercent = 0;
            if ($totalChecklists > 0) {
                $completedCount = StoreChecklist::where('theme_id', $theme->id)
                    ->where('user_id', $store->id)
                    ->where('is_completed', true)
                    ->count();
                $checklistPercent = round(($completedCount / $totalChecklists) * 100);
            }

            $sub = Submission::where('theme_id', $theme->id)->where('user_id', $store->id)->first();
            $submissionStatus = 'Belum Mengirim';
            $submissionScore = 0;
            if ($sub) {
                if ($sub->status === 'approved') {
                    $submissionStatus = 'Disetujui';
                    $submissionScore = 30;
                } elseif ($sub->status === 'pending') {
                    $submissionStatus = 'Review';
                    $submissionScore = 15;
                } elseif ($sub->status === 'revision') {
                    $submissionStatus = 'Revisi';
                    $submissionScore = 5;
                }
            }

            $totalScore = min(100, round(($checklistPercent * 0.7) + $submissionScore));

            $leaderboard[] = [
                'user_id' => $store->id,
                'store_name' => $store->store_name,
                'email' => $store->email,
                'checklist_percent' => $checklistPercent,
                'submission_status' => $submissionStatus,
                'submission' => $sub,
                'score' => $totalScore,
            ];
        }

        usort($leaderboard, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        foreach ($leaderboard as $index => &$item) {
            $rank = $index + 1;
            $item['rank'] = $rank;
            if ($rank === 1) {
                $item['badge_name'] = 'Juara 1 VM';
                $item['badge_bg'] = '#fef3c7';
                $item['badge_color'] = '#92400e';
                $item['badge_border'] = '#f59e0b';
            } elseif ($rank === 2) {
                $item['badge_name'] = 'Juara 2 VM';
                $item['badge_bg'] = '#f1f5f9';
                $item['badge_color'] = '#475569';
                $item['badge_border'] = '#cbd5e1';
            } elseif ($rank === 3) {
                $item['badge_name'] = 'Juara 3 VM';
                $item['badge_bg'] = '#ffedd5';
                $item['badge_color'] = '#9a3412';
                $item['badge_border'] = '#fed7aa';
            } else {
                $item['badge_name'] = 'Peringkat #' . $rank;
                $item['badge_bg'] = '#e0f2fe';
                $item['badge_color'] = '#0369a1';
                $item['badge_border'] = '#bae6fd';
            }
        }
        unset($item);

        // Fetch all store submissions with full details for photo gallery
        $submissions = Submission::with('user')
            ->where('theme_id', $theme->id)
            ->get();

        return view('archives.show', compact('theme', 'leaderboard', 'submissions', 'totalStores'));
    }

    /**
     * Export Theme Compliance Report to CSV / Excel.
     */
    public function exportCsv($id)
    {
        $theme = Theme::findOrFail($id);
        $totalStores = User::where('role', 'staff')->orderBy('store_name', 'asc')->get();
        $allTemplates = ChecklistTemplate::all();

        $filename = 'Laporan_Kepatuhan_VM_' . \Illuminate\Support\Str::slug($theme->name) . '_' . date('Ymd_His') . '.csv';

        $headers = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$filename}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($theme, $totalStores, $allTemplates) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Microsoft Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // CSV Header Row
            fputcsv($file, [
                'Rank Peringkat',
                'Cabang Toko',
                'Email Akun',
                'Checklist Kepatuhan (%)',
                'Status Laporan Foto',
                'Skor Total Poin',
                'Tanggal Diperbarui',
                'Catatan Evaluasi Admin'
            ]);

            // Calculate Leaderboard
            $leaderboard = [];
            foreach ($totalStores as $store) {
                $storeTemplates = $allTemplates->filter(function($t) use ($store) {
                    return empty($t->target_branches) || in_array('all', $t->target_branches) || in_array($store->store_name, $t->target_branches);
                });
                $totalChecklists = $storeTemplates->count();
                $checklistPercent = 0;
                if ($totalChecklists > 0) {
                    $completedCount = StoreChecklist::where('theme_id', $theme->id)
                        ->where('user_id', $store->id)
                        ->where('is_completed', true)
                        ->count();
                    $checklistPercent = round(($completedCount / $totalChecklists) * 100);
                }

                $sub = Submission::where('theme_id', $theme->id)->where('user_id', $store->id)->first();
                $submissionStatus = 'Belum Mengirim';
                $submissionScore = 0;
                $updatedAt = '-';
                $notes = '-';

                if ($sub) {
                    $notes = $sub->admin_notes ?: ($sub->feedback ?: '-');
                    $updatedAt = $sub->updated_at->format('d/m/Y H:i');
                    if ($sub->status === 'approved') {
                        $submissionStatus = 'Disetujui';
                        $submissionScore = 30;
                    } elseif ($sub->status === 'pending') {
                        $submissionStatus = 'Review';
                        $submissionScore = 15;
                    } elseif ($sub->status === 'revision') {
                        $submissionStatus = 'Revisi';
                        $submissionScore = 5;
                    }
                }

                $totalScore = min(100, round(($checklistPercent * 0.7) + $submissionScore));

                $leaderboard[] = [
                    'store_name' => $store->store_name,
                    'email' => $store->email,
                    'checklist_percent' => $checklistPercent . '%',
                    'submission_status' => $submissionStatus,
                    'score' => $totalScore,
                    'updated_at' => $updatedAt,
                    'notes' => $notes,
                ];
            }

            usort($leaderboard, function($a, $b) {
                return $b['score'] <=> $a['score'];
            });

            foreach ($leaderboard as $index => $row) {
                fputcsv($file, [
                    '#' . ($index + 1),
                    $row['store_name'],
                    $row['email'],
                    $row['checklist_percent'],
                    $row['submission_status'],
                    $row['score'],
                    $row['updated_at'],
                    $row['notes'],
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Printable PDF Report View.
     */
    public function printReport($id)
    {
        $theme = Theme::findOrFail($id);
        $totalStores = User::where('role', 'staff')->orderBy('store_name', 'asc')->get();
        $allTemplates = ChecklistTemplate::all();
        
        $leaderboard = [];
        foreach ($totalStores as $store) {
            $storeTemplates = $allTemplates->filter(function($t) use ($store) {
                return empty($t->target_branches) || in_array('all', $t->target_branches) || in_array($store->store_name, $t->target_branches);
            });
            
            $totalChecklists = $storeTemplates->count();
            $checklistPercent = 0;
            if ($totalChecklists > 0) {
                $completedCount = StoreChecklist::where('theme_id', $theme->id)
                    ->where('user_id', $store->id)
                    ->where('is_completed', true)
                    ->count();
                $checklistPercent = round(($completedCount / $totalChecklists) * 100);
            }

            $sub = Submission::where('theme_id', $theme->id)->where('user_id', $store->id)->first();
            $submissionStatus = 'Belum Mengirim';
            $submissionScore = 0;
            if ($sub) {
                if ($sub->status === 'approved') {
                    $submissionStatus = 'Disetujui';
                    $submissionScore = 30;
                } elseif ($sub->status === 'pending') {
                    $submissionStatus = 'Review';
                    $submissionScore = 15;
                } elseif ($sub->status === 'revision') {
                    $submissionStatus = 'Revisi';
                    $submissionScore = 5;
                }
            }

            $totalScore = min(100, round(($checklistPercent * 0.7) + $submissionScore));

            $leaderboard[] = [
                'user_id' => $store->id,
                'store_name' => $store->store_name,
                'email' => $store->email,
                'checklist_percent' => $checklistPercent,
                'submission_status' => $submissionStatus,
                'submission' => $sub,
                'score' => $totalScore,
            ];
        }

        usort($leaderboard, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        foreach ($leaderboard as $index => &$item) {
            $item['rank'] = $index + 1;
        }
        unset($item);

        $submissions = Submission::with('user')->where('theme_id', $theme->id)->get();

        return view('archives.print', compact('theme', 'leaderboard', 'submissions', 'totalStores'));
    }
}
