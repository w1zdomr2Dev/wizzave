@extends('layouts.app')

@section('content')

{{-- =============================================
     PAGE HEADER
============================================= --}}
<div style="margin-bottom:28px">
    <h1 style="font-size:18px;font-weight:600;color:#f1f5f9">Analytics</h1>
    <p style="font-size:13px;color:#475569;margin-top:3px">Track your savings progress over time</p>
</div>

{{-- =============================================
     SUMMARY STATS
============================================= --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:24px">
    <div class="card">
        <div style="font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Total Saved</div>
        <div style="font-size:22px;font-weight:700;color:#3b82f6">₱{{ number_format($totalSaved, 0) }}</div>
    </div>
    <div class="card">
        <div style="font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Remaining</div>
        <div style="font-size:22px;font-weight:700;color:#f59e0b">₱{{ number_format($totalRemaining, 0) }}</div>
    </div>
    <div class="card">
        <div style="font-size:11px;color:#475569;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">Overall Progress</div>
        <div style="font-size:22px;font-weight:700;color:#f1f5f9">{{ $overallProgress }}%</div>
    </div>
</div>

{{-- =============================================
     BOTTOM ROW — Trend + Progress per Goal
============================================= --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

    {{-- Monthly Savings Trend --}}
    <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
            <h3 style="font-size:14px;font-weight:600;color:#f1f5f9">Monthly Savings Trend</h3>
            <div style="display:flex;gap:4px">
                <button onclick="setTrend('6m')" id="tab-6m"
                        style="padding:4px 12px;border-radius:20px;font-size:12px;cursor:pointer;border:1px solid #1e293b;background:#1d4ed8;color:#fff;font-weight:600">
                    6 mo
                </button>
                <button onclick="setTrend('1y')" id="tab-1y"
                        style="padding:4px 12px;border-radius:20px;font-size:12px;cursor:pointer;border:1px solid #1e293b;background:transparent;color:#64748b">
                    1 yr
                </button>
            </div>
        </div>
        <div style="display:flex;gap:14px;margin-bottom:12px">
            <span style="font-size:11px;color:#64748b;display:flex;align-items:center;gap:4px">
                <span style="width:8px;height:8px;border-radius:50%;background:#3b82f6;display:inline-block"></span>Saved
            </span>
            <span style="font-size:11px;color:#64748b;display:flex;align-items:center;gap:4px">
                <span style="width:8px;height:8px;border-radius:50%;background:#1e293b;border:1px solid #334155;display:inline-block"></span>Target
            </span>
        </div>
        <div id="barChart" style="display:flex;align-items:flex-end;gap:6px;height:140px"></div>
        <div id="barLabels" style="display:flex;gap:6px;margin-top:8px"></div>
    </div>

    {{-- Progress per Goal --}}
    <div class="card">
        <h3 style="font-size:14px;font-weight:600;color:#f1f5f9;margin-bottom:20px">Progress per Goal</h3>

        @if($goals->isEmpty())
            <p style="font-size:13px;color:#475569">No active goals yet.</p>
        @else
            <div style="display:flex;flex-direction:column;gap:18px">
                @foreach($goals as $index => $goal)
                    <div>
                        <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                            <span style="font-size:13px;color:#94a3b8">{{ $goal->title }}</span>
                            <span style="font-size:13px;font-weight:600;color:#f1f5f9">
                                {{ $goal->progress_percentage }}%
                            </span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill"
                                 style="width:{{ $goal->progress_percentage }}%;background:{{ ['#3b82f6','#f59e0b','#f87171','#4ade80','#a78bfa','#22d3ee'][$index % 6] }}">
                            </div>
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-top:4px">
                            <span style="font-size:11px;color:#475569">
                                ₱{{ number_format($goal->saved_amount, 0) }} saved
                            </span>
                            <span style="font-size:11px;color:#475569">
                                ₱{{ number_format($goal->target_amount, 0) }} target
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

@endsection

{{-- =============================================
     SCRIPTS
============================================= --}}
@push('scripts')
<script>
    const monthlyTrend = @json($monthlyTrend);

    function renderBar(mode) {
        const filtered = mode === '6m'
            ? monthlyTrend.slice(-6)
            : monthlyTrend;

        const max = Math.max(...filtered.map(d => d.target));
        const h   = 140;

        document.getElementById('barChart').innerHTML = filtered.map(d => `
            <div style="display:flex;gap:3px;align-items:flex-end;flex:1">
                <div style="border-radius:4px 4px 0 0;flex:1;min-width:8px;height:${Math.round((d.saved/max)*h)}px;background:#3b82f6"></div>
                <div style="border-radius:4px 4px 0 0;flex:1;min-width:8px;height:${Math.round((d.target/max)*h)}px;background:#1e293b;border:1px solid #334155"></div>
            </div>`).join('');

        document.getElementById('barLabels').innerHTML = filtered.map(d =>
            `<div style="flex:1;text-align:center;font-size:10px;color:#475569">${d.month}</div>`
        ).join('');

        document.getElementById('tab-6m').style.background = mode === '6m' ? '#1d4ed8' : 'transparent';
        document.getElementById('tab-6m').style.color      = mode === '6m' ? '#fff' : '#64748b';
        document.getElementById('tab-1y').style.background = mode === '1y' ? '#1d4ed8' : 'transparent';
        document.getElementById('tab-1y').style.color      = mode === '1y' ? '#fff' : '#64748b';
    }

    function setTrend(mode) { renderBar(mode); }
    renderBar('6m');
</script>
@endpush