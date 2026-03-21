<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\SavingsLog;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $goals = Goal::where('user_id', $user->id)
                     ->where('is_completed', false)
                     ->latest()
                     ->get();

        $monthlyTrend = collect(range(5, 0))->map(function ($monthsAgo) use ($user) {
            $date = now()->subMonths($monthsAgo);

            $saved = SavingsLog::where('user_id', $user->id)
                               ->whereMonth('date', $date->month)
                               ->whereYear('date', $date->year)
                               ->sum('amount');

            return [
                'month'  => $date->format('M'),
                'saved'  => $saved,
                'target' => 14000,
            ];
        });

        $totalSaved     = $goals->sum('saved_amount');
        $totalTarget    = $goals->sum('target_amount');
        $totalRemaining = max($totalTarget - $totalSaved, 0);
        $overallProgress = $totalTarget > 0
            ? round(($totalSaved / $totalTarget) * 100, 1)
            : 0;

        return view('analytics', compact(
            'goals',
            'monthlyTrend',
            'totalSaved',
            'totalTarget',
            'totalRemaining',
            'overallProgress'
        ));
    }
}