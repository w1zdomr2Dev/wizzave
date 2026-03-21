@extends('layouts.app')

@section('content')

<div style="margin-bottom:28px">
    <h1 style="font-size:18px;font-weight:600;color:#f1f5f9">Completed Goals</h1>
    <p style="font-size:13px;color:#475569;margin-top:3px">Celebrate your achievements</p>
</div>

@if($completed->isEmpty())
    <div class="card" style="text-align:center;padding:60px">
        <p style="color:#475569;font-size:14px">No completed goals yet.</p>
        <p style="color:#334155;font-size:13px;margin-top:6px">Keep saving — you'll get there!</p>
    </div>
@else
    <div style="display:flex;flex-direction:column;gap:12px">
        @foreach($completed as $goal)
            <div class="card" style="display:flex;align-items:center;gap:16px">
                <div style="width:44px;height:44px;border-radius:10px;background:#0a1f0a;border:1px solid #166534;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div style="flex:1">
                    <div style="font-size:14px;font-weight:600;color:#f1f5f9">{{ $goal->title }}</div>
                    <div style="font-size:12px;color:#475569;margin-top:2px">
                        {{ $goal->category }} · Completed {{ $goal->completed_at->format('M d, Y') }}
                    </div>
                </div>
                <div style="text-align:right">
                    <div style="font-size:16px;font-weight:700;color:#4ade80">
                        ₱{{ number_format($goal->saved_amount, 0) }}
                    </div>
                    <div style="font-size:11px;color:#475569;margin-top:2px">
                        of ₱{{ number_format($goal->target_amount, 0) }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

@endsection