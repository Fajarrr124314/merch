<?php

namespace App\Http\Controllers;

use App\Models\Theme;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display the visual theme schedule.
     */
    public function index(Request $request)
    {
        // Default to current year (2026) and month (7 - July) matching metadata local time
        $year = intval($request->input('year', 2026));
        $month = intval($request->input('month', 7));

        // Format dates
        $firstDayTimestamp = strtotime("$year-$month-01");
        $firstDayOfWeek = date('N', $firstDayTimestamp); // 1 (Mon) to 7 (Sun)
        
        // Convert to 0 (Sun) to 6 (Sat) for Sunday-start grid
        $firstDayIndex = ($firstDayOfWeek == 7) ? 0 : $firstDayOfWeek; 
        
        // Native days count fallback
        $totalDays = intval(date('t', $firstDayTimestamp));

        // Fetch themes overlapping this month
        $startDateLimit = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
        $endDateLimit = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-$totalDays";

        $themes = Theme::where(function ($query) use ($startDateLimit, $endDateLimit) {
            $query->where('start_date', '<=', $endDateLimit)
                  ->where('end_date', '>=', $startDateLimit);
        })->get();

        // Indonesian Month names
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $monthName = $monthNames[$month];

        // Navigation calculations
        $prevMonth = $month - 1;
        $prevYear = $year;
        if ($prevMonth == 0) {
            $prevMonth = 12;
            $prevYear--;
        }

        $nextMonth = $month + 1;
        $nextYear = $year;
        if ($nextMonth == 13) {
            $nextMonth = 1;
            $nextYear++;
        }

        // List of all themes for quick scheduling modal dropdown
        $allThemes = Theme::all();

        return view('schedules.index', compact(
            'themes',
            'allThemes',
            'year',
            'month',
            'monthName',
            'totalDays',
            'firstDayIndex',
            'prevMonth',
            'prevYear',
            'nextMonth',
            'nextYear'
        ));
    }

    /**
     * Update dates of a theme from the calendar.
     */
    public function updateDates(Request $request, Theme $theme)
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak. Hanya Admin Pusat yang bisa memperbarui jadwal.');
        }

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $theme->update([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('schedules.index', ['year' => date('Y', strtotime($request->start_date)), 'month' => date('m', strtotime($request->start_date))])
            ->with('success', 'Jadwal tema "' . $theme->name . '" berhasil diperbarui.');
    }
}
