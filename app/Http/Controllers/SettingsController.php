<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $activityLogs = $user->activityLogs()->latest()->take(10)->get();

        return view('settings', compact('user', 'activityLogs'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password'         => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        auth()->user()->activityLogs()->create([
            'action' => 'Changed password',
        ]);

        return redirect()
            ->route('settings')
            ->with('success', 'Password updated successfully.');
    }
}
