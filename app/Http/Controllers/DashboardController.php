<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\SavingsLog;
use Illuminate\View\View;


class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Active goals — not yet completed
        $goals = Goal::where('user_id', $user->id)
                     ->where('is_completed', false)
                     ->latest()
                     ->get();

        // Monthly savings — sum of all logs this month
        $monthlySaved = SavingsLog::where('user_id', $user->id)
                                  ->whereMonth('date', now()->month)
                                  ->whereYear('date', now()->year)
                                  ->sum('amount');

        $monthlyTarget  = 14000;
        $monthlyRemaining = max($monthlyTarget - $monthlySaved, 0);

        // Pie chart data — each goal's % of total savings
        $totalSaved = $goals->sum('saved_amount');

        $pieData = $goals->map(fn($goal) => [
            'title'      => $goal->title,
            'saved'      => $goal->saved_amount,
            'percentage' => $totalSaved > 0
                ? round(($goal->saved_amount / $totalSaved) * 100, 1)
                : 0,
        ]);

        return view('dashboard', compact(
            'goals',
            'monthlySaved',
            'monthlyTarget',
            'monthlyRemaining',
            'pieData'
        ));
    }
}