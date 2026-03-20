<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'bio'        => ['nullable', 'string', 'max:500'],
            'phone'      => ['nullable', 'string', 'max:20'],
            'avatar'     => ['nullable', 'image', 'max:2048'],
        ]);

        $user = $request->user();

        // Fill basic fields from validated data only —
        // exclude avatar since it requires separate file handling
        $user->fill(
            collect($validated)->except('avatar')->toArray()
        );

        // Handle avatar upload only if a new file was submitted
        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = $request->file('avatar')
                ->store('avatars', 'public');
        }

        $user->save();

        $user->activityLogs()->create([
            'action' => 'Updated profile',
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profile updated successfully.');
    }
}