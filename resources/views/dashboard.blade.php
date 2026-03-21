@extends('layouts.app')

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px">
    <div>
        <h1 style="font-size:18px;font-weight:600;color:#f1f5f9">
            Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ auth()->user()->first_name }}
        </h1>
        <p style="font-size:13px;color:#475569;margin-top:3px">Here's your savings overview</p>
    </div>
    <button onclick="document.getElementById('newGoalModal').classList.add('show')" class="btn-primary">
        + New Goal
    </button>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
    <h2 style="font-size:14px;font-weight:600;color:#f1f5f9">Active Savings Goals</h2>
    <a href="{{ route('goals.index') }}" style="font-size:12px;color:#3b82f6;text-decoration:none">View all →</a>
</div>

@if($goals->isEmpty())
    <div class="card" style="text-align:center;padding:40px;margin-bottom:28px">
        <p style="color:#475569;font-size:14px">No active goals yet.</p>
        <p style="color:#334155;font-size:13px;margin-top:6px">Click "+ New Goal" to get started.</p>
    </div>
@else
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px">
        @foreach($goals->take(3) as $goal)
            @include('partials.goal-card', ['goal' => $goal])
        @endforeach
    </div>
@endif

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

    <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
            <h3 style="font-size:14px;font-weight:600;color:#f1f5f9">Monthly Savings</h3>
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
        <div id="barChart" style="display:flex;align-items:flex-end;gap:6px;height:120px"></div>
        <div id="barLabels" style="display:flex;gap:6px;margin-top:8px"></div>
        <div style="display:flex;justify-content:space-between;margin-top:16px;padding-top:14px;border-top:1px solid #1e293b">
            <div style="text-align:center">
                <div style="font-size:14px;font-weight:600;color:#f1f5f9">₱{{ number_format($monthlySaved, 0) }}</div>
                <div style="font-size:10px;color:#475569;margin-top:2px">Saved this month</div>
            </div>
            <div style="text-align:center">
                <div style="font-size:14px;font-weight:600;color:#f1f5f9">₱{{ number_format($monthlyTarget, 0) }}</div>
                <div style="font-size:10px;color:#475569;margin-top:2px">Target</div>
            </div>
            <div style="text-align:center">
                <div style="font-size:14px;font-weight:600;color:#f59e0b">₱{{ number_format($monthlyRemaining, 0) }}</div>
                <div style="font-size:10px;color:#475569;margin-top:2px">Remaining</div>
            </div>
        </div>
    </div>

    <div class="card">
        <h3 style="font-size:14px;font-weight:600;color:#f1f5f9;margin-bottom:16px">Savings by Goal</h3>
        <div style="position:relative;width:140px;height:140px;margin:0 auto 16px">
            <svg id="pieChart" viewBox="0 0 140 140" style="width:140px;height:140px"></svg>
            <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center">
                <div style="font-size:14px;font-weight:600;color:#f1f5f9">
                    ₱{{ number_format($goals->sum('saved_amount') / 1000, 0) }}k
                </div>
                <div style="font-size:10px;color:#475569;text-align:center;line-height:1.3">Total<br>Savings</div>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px">
            @foreach($pieData as $index => $item)
                <div style="display:flex;align-items:center;justify-content:space-between">
                    <div style="display:flex;align-items:center;gap:8px">
                        <div class="pie-dot-{{ $index }}" style="width:10px;height:10px;border-radius:50%"></div>
                        <span style="font-size:12px;color:#94a3b8">{{ $item['title'] }}</span>
                    </div>
                    <span style="font-size:12px;font-weight:600;color:#f1f5f9">{{ $item['percentage'] }}%</span>
                </div>
            @endforeach
        </div>
    </div>

</div>

@endsection

@push('modals')
<div class="modal-overlay" id="newGoalModal">
    <div class="modal">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
            <h3 style="font-size:16px;font-weight:600;color:#f1f5f9">Create New Goal</h3>
            <button onclick="document.getElementById('newGoalModal').classList.remove('show')"
                    style="background:none;border:none;color:#475569;font-size:20px;cursor:pointer;line-height:1">×</button>
        </div>
        <form action="{{ route('goals.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom:14px">
                <label class="form-label">Goal Title</label>
                <input class="form-input" type="text" name="title"
                       placeholder="e.g. Japan Trip" required>
            </div>
            <div style="margin-bottom:14px">
                <label class="form-label">Description</label>
                <input class="form-input" type="text" name="description"
                       placeholder="Short description">
            </div>
            <div style="margin-bottom:14px">
                <label class="form-label">Goal Image (optional)</label>
                <label style="display:flex;align-items:center;gap:12px;background:#161d2d;border:1px solid #1e293b;border-radius:8px;padding:10px 14px;cursor:pointer;transition:border-color 0.15s"
                       onmouseover="this.style.borderColor='#3b82f6'"
                       onmouseout="this.style.borderColor='#1e293b'">
                    <div style="width:36px;height:36px;border-radius:8px;background:#1e293b;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    </div>
                    <div style="flex:1;overflow:hidden">
                        <div id="imageFileName" style="font-size:13px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            Click to upload image
                        </div>
                        <div style="font-size:11px;color:#334155;margin-top:2px">JPG, PNG — max 2MB</div>
                    </div>
                    <input type="file" name="image" accept="image/*" style="display:none"
                           onchange="updateImageLabel(this)">
                </label>
                <div id="imagePreviewWrap" style="display:none;margin-top:8px;border-radius:8px;overflow:hidden;height:120px">
                    <img id="imagePreview" src="" style="width:100%;height:100%;object-fit:cover">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px">
                <div>
                    <label class="form-label">Target Amount (₱)</label>
                    <input class="form-input" type="number" name="target_amount"
                           placeholder="80000" required>
                </div>
                <div>
                    <label class="form-label">Starting Amount (₱)</label>
                    <input class="form-input" type="number" name="starting_amount"
                           placeholder="0">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px">
                <div>
                    <label class="form-label">Category</label>
                    <select class="form-input" name="category">
                        <option>Travel</option>
                        <option>Gadget</option>
                        <option>Emergency</option>
                        <option>Education</option>
                        <option>Health</option>
                        <option>Other</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Priority</label>
                    <select class="form-input" name="priority">
                        <option>High</option>
                        <option selected>Medium</option>
                        <option>Low</option>
                    </select>
                </div>
            </div>
            <div style="margin-bottom:20px">
                <label class="form-label">Target Date</label>
                <input class="form-input" type="date" name="target_date" required>
            </div>
            <div style="display:flex;gap:10px">
                <button type="button" class="btn-ghost" style="flex:1"
                        onclick="document.getElementById('newGoalModal').classList.remove('show')">
                    Cancel
                </button>
                <button type="submit" class="btn-primary" style="flex:2;justify-content:center">
                    Create Goal
                </button>
            </div>
        </form>
    </div>
</div>
@endpush

@push('modals')
<div class="modal-overlay" id="addSavingsModal">
    <div class="modal">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
            <h3 style="font-size:16px;font-weight:600;color:#f1f5f9">Add Savings</h3>
            <button onclick="document.getElementById('addSavingsModal').classList.remove('show')"
                    style="background:none;border:none;color:#475569;font-size:20px;cursor:pointer;line-height:1">×</button>
        </div>
        <div id="savingsGoalName" style="background:#161d2d;border-radius:8px;padding:10px 14px;margin-bottom:16px">
            <div style="font-size:11px;color:#475569">Goal</div>
            <div style="font-size:14px;font-weight:600;color:#f1f5f9;margin-top:2px"></div>
        </div>
        <form id="addSavingsForm" action="" method="POST">
            @csrf
            <div style="margin-bottom:14px">
                <label class="form-label">Amount (₱)</label>
                <input class="form-input" type="number" name="amount"
                       placeholder="5000" required>
            </div>
            <div style="margin-bottom:14px">
                <label class="form-label">Date</label>
                <input class="form-input" type="date" name="date"
                       value="{{ now()->format('Y-m-d') }}" required>
            </div>
            <div style="margin-bottom:20px">
                <label class="form-label">Notes (optional)</label>
                <input class="form-input" type="text" name="notes"
                       placeholder="e.g. Bonus from work">
            </div>
            <div style="display:flex;gap:10px">
                <button type="button" class="btn-ghost" style="flex:1"
                        onclick="document.getElementById('addSavingsModal').classList.remove('show')">
                    Cancel
                </button>
                <button type="submit" class="btn-primary" style="flex:2;justify-content:center">
                    Add Savings
                </button>
            </div>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
    const pieData   = @json($pieData);
    const COLORS    = ['#3b82f6','#f59e0b','#f87171','#4ade80','#a78bfa','#22d3ee'];
    const svg       = document.getElementById('pieChart');
    const cx = 70, cy = 70, r = 58, inner = 36;
    let angle = -Math.PI / 2;

    pieData.forEach((item, i) => {
        const frac = item.percentage / 100;
        const a    = frac * 2 * Math.PI;
        if (a === 0) return;
        const x1 = cx + r * Math.cos(angle);
        const y1 = cy + r * Math.sin(angle);
        const x2 = cx + r * Math.cos(angle + a);
        const y2 = cy + r * Math.sin(angle + a);
        const ix1 = cx + inner * Math.cos(angle);
        const iy1 = cy + inner * Math.sin(angle);
        const ix2 = cx + inner * Math.cos(angle + a);
        const iy2 = cy + inner * Math.sin(angle + a);
        const lg  = a > Math.PI ? 1 : 0;
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('d', `M${ix1},${iy1} L${x1},${y1} A${r},${r} 0 ${lg},1 ${x2},${y2} L${ix2},${iy2} A${inner},${inner} 0 ${lg},0 ${ix1},${iy1} Z`);
        path.setAttribute('fill', COLORS[i % COLORS.length]);
        path.setAttribute('stroke', '#0d1117');
        path.setAttribute('stroke-width', '2');
        svg.appendChild(path);
        const dot = document.querySelector(`.pie-dot-${i}`);
        if (dot) dot.style.background = COLORS[i % COLORS.length];
        angle += a;
    });

    const data6m = {
        labels: ['Oct','Nov','Dec','Jan','Feb','Mar'],
        saved:  [8000, 11000, 9000, 13000, 15000, {{ $monthlySaved }}],
        target: [14000,14000,14000,14000,14000,14000],
    };
    const data1y = {
        labels: ['Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec','Jan','Feb','Mar'],
        saved:  [5000,7000,9000,8000,10000,11000,8000,11000,9000,13000,15000,{{ $monthlySaved }}],
        target: [10000,10000,10000,12000,12000,12000,14000,14000,14000,14000,14000,14000],
    };

    function renderBar(mode) {
        const d   = mode === '6m' ? data6m : data1y;
        const max = Math.max(...d.target);
        const h   = 120;
        document.getElementById('barChart').innerHTML = d.labels.map((_, i) => `
            <div style="display:flex;gap:3px;align-items:flex-end;flex:1">
                <div style="border-radius:4px 4px 0 0;flex:1;min-width:8px;height:${Math.round((d.saved[i]/max)*h)}px;background:#3b82f6"></div>
                <div style="border-radius:4px 4px 0 0;flex:1;min-width:8px;height:${Math.round((d.target[i]/max)*h)}px;background:#1e293b;border:1px solid #334155"></div>
            </div>`).join('');
        document.getElementById('barLabels').innerHTML = d.labels.map(l =>
            `<div style="flex:1;text-align:center;font-size:10px;color:#475569">${l}</div>`
        ).join('');
        document.getElementById('tab-6m').style.background = mode === '6m' ? '#1d4ed8' : 'transparent';
        document.getElementById('tab-6m').style.color      = mode === '6m' ? '#fff' : '#64748b';
        document.getElementById('tab-1y').style.background = mode === '1y' ? '#1d4ed8' : 'transparent';
        document.getElementById('tab-1y').style.color      = mode === '1y' ? '#fff' : '#64748b';
    }

    function setTrend(mode) { renderBar(mode); }
    renderBar('6m');

    function openAddSavings(goalId, goalTitle, actionUrl) {
        document.getElementById('addSavingsForm').action = actionUrl;
        document.querySelector('#savingsGoalName div:last-child').textContent = goalTitle;
        document.getElementById('addSavingsModal').classList.add('show');
    }

    function updateImageLabel(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        document.getElementById('imageFileName').textContent = file.name;
        document.getElementById('imageFileName').style.color = '#f1f5f9';
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreviewWrap').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
</script>
@endpush