<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use Illuminate\View\View;

class CompletedController extends Controller
{
    public function index(): View
    {
        $completed = Goal::where('user_id', auth()->id())
                         ->where('is_completed', true)
                         ->latest('completed_at')
                         ->get();

        return view('completed', compact('completed'));
    }
}