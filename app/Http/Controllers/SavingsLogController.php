<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SavingsLogController extends Controller
{
    public function store(Request $request, Goal $goal): RedirectResponse
    {
        if ($goal->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'date'   => 'required|date|before_or_equal:today',
            'notes'  => 'nullable|string|max:500',
        ]);

        $validated['goal_id'] = $goal->id;
        $validated['user_id'] = auth()->id();

        $goal->savingsLogs()->create($validated);

        $goal->increment('saved_amount', $validated['amount']);

        // Re-fetch goal to get updated saved_amount
        $goal->refresh();

        if ($goal->progress_percentage >= 100) {
            $goal->update([
                'is_completed' => true,
                'completed_at' => now(),
            ]);
        }

        auth()->user()->activityLogs()->create([
            'action' => 'Added ₱' . number_format($validated['amount'], 2) . ' to ' . $goal->title,
        ]);

        return redirect()
            ->route('goals.index')
            ->with('success', 'Savings added successfully.');
    }
}