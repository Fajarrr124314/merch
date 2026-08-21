<?php

namespace App\Http\Controllers;

use App\Models\Theme;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the user dashboard based on their role.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        return $this->staffDashboard($user);
    }

    /**
     * Central Admin VM Dashboard.
     */
    protected function adminDashboard()
    {
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $upcomingThemes = Theme::where('start_date', $tomorrow)->get();
        $endingThemes = Theme::where('end_date', $tomorrow)->orWhere('end_date', $today)->get();

        // Theme Statistics
        $totalThemes = Theme::count();
        $activeThemesCount = Theme::where('status', 'active')->count();
        $draftThemesCount = Theme::where('status', 'draft')->count();

        // Active Themes
        $activeThemes = Theme::where('status', 'active')->get();
        $activeThemeIds = $activeThemes->pluck('id');

        // Submissions to review
        $submissions = Submission::with(['theme', 'user'])
            ->orderBy('updated_at', 'desc')
            ->get();

        // Calculate compliance rate
        $totalStores = User::where('role', 'staff')->orderBy('store_name', 'asc')->get();
        $totalStoresCount = $totalStores->count();
        $approvedSubmissionsCount = 0;
        
        if ($activeThemes->isNotEmpty() && $totalStoresCount > 0) {
            // Count unique stores that have APPROVED submissions for current active themes
            $approvedSubmissionsCount = Submission::whereIn('theme_id', $activeThemeIds)
                ->where('status', 'approved')
                ->distinct('store_name')
                ->count();
            
            $complianceRate = round(($approvedSubmissionsCount / $totalStoresCount) * 100);
        } else {
            $complianceRate = 0;
        }

        $pendingSubmissionsCount = Submission::where('status', 'pending')->count();

        // Calculate Checklist Compliance for each store for the "Kotak Tinggi" Chart
        $chartData = [];
        $activeTheme = $activeThemes->first();
        if ($activeTheme) {
            $totalChecklistItems = \App\Models\ChecklistTemplate::count();
            foreach ($totalStores as $store) {
                if ($totalChecklistItems > 0) {
                    $completedCount = \App\Models\StoreChecklist::where('theme_id', $activeTheme->id)
                        ->where('user_id', $store->id)
                        ->where('is_completed', true)
                        ->count();
                    $percent = round(($completedCount / $totalChecklistItems) * 100);
                } else {
                    $percent = 0;
                }
                $chartData[] = [
                    'store_name' => $store->store_name,
                    'percent' => $percent,
                ];
            }
        } else {
            foreach ($totalStores as $store) {
                $chartData[] = [
                    'store_name' => $store->store_name,
                    'percent' => 0,
                ];
            }
        }

        // Calculate Leaderboard Ranking
        $leaderboard = $this->calculateLeaderboard($activeTheme, $totalStores);
        $regionalLeaderboard = $this->calculateRegionalLeaderboard($leaderboard);

        return view('dashboard.admin', compact(
            'totalThemes',
            'activeThemesCount',
            'draftThemesCount',
            'submissions',
            'complianceRate',
            'pendingSubmissionsCount',
            'approvedSubmissionsCount',
            'totalStoresCount',
            'activeThemes',
            'upcomingThemes',
            'endingThemes',
            'totalStores',
            'chartData',
            'leaderboard',
            'regionalLeaderboard'
        ));
    }

    /**
     * Store Staff, Regional, and Manager Dashboard.
     */
    protected function staffDashboard($user)
    {
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $upcomingThemes = Theme::where('start_date', $tomorrow)->get();
        $endingThemes = Theme::where('end_date', $tomorrow)->orWhere('end_date', $today)->get();

        // Get current active theme targeted to this branch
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

        // Get this store's submission for the active theme
        $currentSubmission = null;
        if ($activeTheme) {
            $currentSubmission = Submission::where('theme_id', $activeTheme->id)
                ->where('user_id', $user->id)
                ->first();
        }

        // Get past submissions history
        $pastSubmissions = Submission::with('theme')
            ->where('user_id', $user->id)
            ->where(function($query) use ($activeTheme) {
                if ($activeTheme) {
                    $query->where('theme_id', '!=', $activeTheme->id);
                }
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Global Leaderboard calculation across all stores
        $totalStores = User::where('role', 'staff')->orderBy('store_name', 'asc')->get();
        $leaderboard = $this->calculateLeaderboard($activeTheme, $totalStores);
        $regionalLeaderboard = $this->calculateRegionalLeaderboard($leaderboard);
        
        // Find user's store region
        $userRegionId = $user->region_id;
        $userStoreName = $user->store_name;
        if (!$userRegionId && $userStoreName) {
            $staffUser = User::where('role', 'staff')->where('store_name', $userStoreName)->first();
            if ($staffUser) {
                $userRegionId = $staffUser->region_id;
            }
        }

        // Filter stores in user's region
        $regionalStoresLeaderboard = collect($leaderboard)->filter(function($item) use ($userRegionId) {
            return $item['region_id'] == $userRegionId;
        })->values()->all();

        // Re-assign regional ranks #1..#M
        foreach ($regionalStoresLeaderboard as $idx => &$item) {
            $item['regional_rank'] = $idx + 1;
        }
        unset($item);

        // Find myGlobalRankData & myRegionalRankData
        $myGlobalRankData = collect($leaderboard)->firstWhere('store_name', $userStoreName);
        $myRegionalRankData = collect($regionalStoresLeaderboard)->firstWhere('store_name', $userStoreName);

        // Find user's region rank among all regions
        $myRegionLeaderboardData = collect($regionalLeaderboard)->firstWhere('region_id', $userRegionId);

        return view('dashboard.staff', compact(
            'activeTheme',
            'currentSubmission',
            'pastSubmissions',
            'upcomingThemes',
            'endingThemes',
            'leaderboard',
            'regionalLeaderboard',
            'regionalStoresLeaderboard',
            'myGlobalRankData',
            'myRegionalRankData',
            'myRegionLeaderboardData'
        ));
    }

    /**
     * Calculate leaderboard ranking for all stores.
     */
    protected function calculateLeaderboard($activeTheme, $totalStores)
    {
        $leaderboard = [];
        $allTemplates = \App\Models\ChecklistTemplate::all();

        foreach ($totalStores as $store) {
            $checklistPercent = 0;
            if ($activeTheme) {
                $storeTemplates = $allTemplates->filter(function($t) use ($store) {
                    return empty($t->target_branches) || in_array('all', $t->target_branches) || in_array($store->store_name, $t->target_branches);
                });
                $totalChecklists = $storeTemplates->count();
                if ($totalChecklists > 0) {
                    $completedCount = \App\Models\StoreChecklist::where('theme_id', $activeTheme->id)
                        ->where('user_id', $store->id)
                        ->where('is_completed', true)
                        ->count();
                    $checklistPercent = round(($completedCount / $totalChecklists) * 100);
                }
            }

            $submissionStatus = 'Belum Mengirim';
            $submissionScore = 0;
            if ($activeTheme) {
                $sub = Submission::where('theme_id', $activeTheme->id)
                    ->where('user_id', $store->id)
                    ->first();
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
            }

            // Total Gamification Score out of 100
            $totalScore = min(100, round(($checklistPercent * 0.7) + $submissionScore));

            $leaderboard[] = [
                'user_id' => $store->id,
                'store_name' => $store->store_name,
                'email' => $store->email,
                'region_id' => $store->region_id,
                'region_name' => $store->region ? $store->region->name : 'Tanpa Region',
                'checklist_percent' => $checklistPercent,
                'submission_status' => $submissionStatus,
                'submission_score' => $submissionScore,
                'score' => $totalScore,
            ];
        }

        // Sort by total score descending
        usort($leaderboard, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Assign Rank Position & Badges
        foreach ($leaderboard as $index => &$item) {
            $rank = $index + 1;
            $item['rank'] = $rank;
            if ($rank === 1) {
                $item['badge_name'] = 'Juara 1 VM';
                $item['badge_bg'] = '#fef3c7';
                $item['badge_color'] = '#92400e';
                $item['badge_border'] = '#f59e0b';
                $item['badge_type'] = 'gold';
            } elseif ($rank === 2) {
                $item['badge_name'] = 'Juara 2 VM';
                $item['badge_bg'] = '#f1f5f9';
                $item['badge_color'] = '#475569';
                $item['badge_border'] = '#cbd5e1';
                $item['badge_type'] = 'silver';
            } elseif ($rank === 3) {
                $item['badge_name'] = 'Juara 3 VM';
                $item['badge_bg'] = '#ffedd5';
                $item['badge_color'] = '#9a3412';
                $item['badge_border'] = '#fed7aa';
                $item['badge_type'] = 'bronze';
            } else {
                $item['badge_name'] = 'Peringkat #' . $rank;
                $item['badge_bg'] = '#e0f2fe';
                $item['badge_color'] = '#0369a1';
                $item['badge_border'] = '#bae6fd';
                $item['badge_type'] = 'standard';
            }
        }
        unset($item);

        return $leaderboard;
    }

    /**
     * Calculate leaderboard ranking between regions based on average score.
     */
    protected function calculateRegionalLeaderboard($leaderboard)
    {
        $regions = \App\Models\Region::all();
        $regionalLeaderboard = [];

        foreach ($regions as $region) {
            $regionStores = collect($leaderboard)->filter(function($item) use ($region) {
                return $item['region_id'] == $region->id;
            });

            $storeCount = $regionStores->count();
            $avgScore = $storeCount > 0 ? round($regionStores->avg('score')) : 0;
            $avgChecklist = $storeCount > 0 ? round($regionStores->avg('checklist_percent')) : 0;

            // Sort store branches in this region by score descending
            $sortedStores = $regionStores->sortByDesc('score')->values()->toArray();
            foreach ($sortedStores as $idx => &$st) {
                $st['regional_rank'] = $idx + 1;
            }
            unset($st);

            // Get regional inspector user
            $inspector = \App\Models\User::where('role', 'regional')->where('region_id', $region->id)->first();

            $regionalLeaderboard[] = [
                'region_id' => $region->id,
                'region_name' => $region->name,
                'region_code' => $region->code,
                'store_count' => $storeCount,
                'avg_score' => $avgScore,
                'avg_checklist' => $avgChecklist,
                'inspector_name' => $inspector ? $inspector->name : null,
                'inspector_email' => $inspector ? $inspector->email : null,
                'stores' => $sortedStores,
            ];
        }

        // Sort by average score descending
        usort($regionalLeaderboard, function ($a, $b) {
            return $b['avg_score'] <=> $a['avg_score'];
        });

        // Assign Rank
        foreach ($regionalLeaderboard as $idx => &$rItem) {
            $rItem['rank'] = $idx + 1;
        }
        unset($rItem);

        return $regionalLeaderboard;
    }

    /**
     * Admin creates a new branch store account.
     */
    public function storeBranch(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'store_name' => 'required|string|max:255|unique:users,store_name',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'region_id' => 'nullable|exists:regions,id',
            'pin' => 'nullable|string|size:6',
        ]);

        $pin = $request->input('pin', '444444');

        $staff = User::create([
            'name' => 'Staf ' . $request->store_name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'staff',
            'store_name' => $request->store_name,
            'region_id' => $request->region_id,
            'pin' => $pin,
        ]);

        // Auto create Manager account for this store
        $slug = \Illuminate\Support\Str::slug(str_replace('Yogya ', '', $request->store_name));
        User::updateOrCreate(
            ['email' => 'manager.' . $slug . '@merchcontrol.id'],
            [
                'name' => 'Manager ' . $request->store_name,
                'password' => \Illuminate\Support\Facades\Hash::make($request->password),
                'role' => 'manager',
                'store_name' => $request->store_name,
                'region_id' => $request->region_id,
                'pin' => '333333',
            ]
        );

        return redirect()->back()->with('success', 'Cabang "' . $request->store_name . '" & akun Manager berhasil ditambahkan.');
    }

    /**
     * Admin updates a branch store account.
     */
    public function updateBranch(Request $request, User $user)
    {
        if (!Auth::user()->isAdmin() || $user->role !== 'staff') {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'store_name' => 'required|string|max:255|unique:users,store_name,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'region_id' => 'nullable|exists:regions,id',
            'pin' => 'nullable|string|size:6',
        ]);

        $oldStoreName = $user->store_name;

        $data = [
            'name' => 'Staf ' . $request->store_name,
            'email' => $request->email,
            'store_name' => $request->store_name,
            'region_id' => $request->region_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }
        if ($request->filled('pin')) {
            $data['pin'] = $request->pin;
        }

        $user->update($data);

        // Update associated Manager account
        User::where('role', 'manager')->where('store_name', $oldStoreName)->update([
            'store_name' => $request->store_name,
            'name' => 'Manager ' . $request->store_name,
            'region_id' => $request->region_id,
        ]);

        return redirect()->back()->with('success', 'Cabang "' . $request->store_name . '" berhasil diperbarui.');
    }

    /**
     * Admin deletes a branch store account.
     */
    public function destroyBranch(User $user)
    {
        if (!Auth::user()->isAdmin() || $user->role !== 'staff') {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $storeName = $user->store_name;
        
        // Delete Manager account for this store as well
        User::where('role', 'manager')->where('store_name', $storeName)->delete();
        $user->delete();

        return redirect()->back()->with('success', 'Cabang "' . $storeName . '" & akun Manager berhasil dihapus.');
    }
}
