<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GoalController extends Controller
{
    public function index(): View
    {
        $goals = Goal::where('user_id', auth()->id())
                     ->where('is_completed', false)
                     ->latest()
                     ->get();

        return view('goals.index', compact('goals'));
    }

    public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'title'           => 'required|string|max:255',
        'description'     => 'nullable|string|max:500',
        'image'           => 'nullable|image|max:2048',
        'target_amount'   => 'required|numeric|min:1',
        'starting_amount' => 'nullable|numeric|min:0|lt:target_amount',
        'category'        => 'required|in:Travel,Gadget,Emergency,Education,Health,Other',
        'priority'        => 'required|in:Low,Medium,High',
        'target_date'     => 'required|date|after:today',
    ]);

    $validated['user_id']      = auth()->id();
    $validated['saved_amount'] = $validated['starting_amount'] ?? 0;

    // Handle image upload
    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')
            ->store('goals', 'public');
    }

    $goal = Goal::create($validated);

    auth()->user()->activityLogs()->create([
        'action' => 'Created goal: ' . $goal->title,
    ]);

    return redirect()
        ->route('goals.index')
        ->with('success', 'Goal created successfully.');
}

    public function update(Request $request, Goal $goal): RedirectResponse
    {
        if ($goal->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string|max:500',
            'target_amount' => 'required|numeric|min:1',
            'category'      => 'required|in:Travel,Gadget,Emergency,Education,Health,Other',
            'priority'      => 'required|in:Low,Medium,High',
            'target_date'   => 'required|date|after:today',
        ]);

        $goal->update($validated);

        auth()->user()->activityLogs()->create([
            'action' => 'Updated goal: ' . $goal->title,
        ]);

        return redirect()
            ->route('goals.index')
            ->with('success', 'Goal updated successfully.');
    }

    public function destroy(Goal $goal): RedirectResponse
    {
        if ($goal->user_id !== auth()->id()) {
            abort(403);
        }

        $title = $goal->title;

        $goal->delete();

        auth()->user()->activityLogs()->create([
            'action' => 'Deleted goal: ' . $title,
        ]);

        return redirect()
            ->route('goals.index')
            ->with('success', 'Goal deleted successfully.');
    }
}