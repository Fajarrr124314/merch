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
            'chartData'
        ));
    }

    /**
     * Store Staff Dashboard.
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

        return view('dashboard.staff', compact(
            'activeTheme',
            'currentSubmission',
            'pastSubmissions',
            'upcomingThemes',
            'endingThemes'
        ));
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
        ]);

        User::create([
            'name' => 'Staf ' . str_replace('Toko ', '', $request->store_name),
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'staff',
            'store_name' => $request->store_name,
        ]);

        return redirect()->back()->with('success', 'Cabang "' . $request->store_name . '" berhasil ditambahkan.');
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
        ]);

        $data = [
            'name' => 'Staf ' . str_replace('Toko ', '', $request->store_name),
            'email' => $request->email,
            'store_name' => $request->store_name,
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->update($data);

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

        $user->delete();

        return redirect()->back()->with('success', 'Cabang berhasil dihapus.');
    }
}
