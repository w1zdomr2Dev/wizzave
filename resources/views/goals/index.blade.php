@extends('layouts.app')

@section('content')

{{-- =============================================
     PAGE HEADER
============================================= --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px">
    <div>
        <h1 style="font-size:18px;font-weight:600;color:#f1f5f9">Savings Goals</h1>
        <p style="font-size:13px;color:#475569;margin-top:3px">Manage and track all your goals</p>
    </div>
    <button onclick="document.getElementById('newGoalModal').classList.add('show')" class="btn-primary">
        + New Goal
    </button>
</div>

{{-- =============================================
     GOALS GRID
============================================= --}}
@if($goals->isEmpty())
    <div class="card" style="text-align:center;padding:60px">
        <p style="color:#475569;font-size:14px">No active goals yet.</p>
        <p style="color:#334155;font-size:13px;margin-top:6px">Click "+ New Goal" to get started.</p>
    </div>
@else
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
        @foreach($goals as $goal)
            @include('partials.goal-card', ['goal' => $goal])
        @endforeach
    </div>
@endif

@endsection

{{-- =============================================
     NEW GOAL MODAL
============================================= --}}
@push('modals')
<div class="modal-overlay" id="newGoalModal">
    <div class="modal">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
            <h3 style="font-size:16px;font-weight:600;color:#f1f5f9">Create New Goal</h3>
            <button onclick="document.getElementById('newGoalModal').classList.remove('show')"
                    style="background:none;border:none;color:#475569;font-size:20px;cursor:pointer;line-height:1">×</button>
        </div>

        <form action="{{ route('goals.store') }}" method="POST">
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

{{-- =============================================
     ADD SAVINGS MODAL
============================================= --}}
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

{{-- =============================================
     SCRIPTS
============================================= --}}
@push('scripts')
<script>
    function openAddSavings(goalId, goalTitle, actionUrl) {
        document.getElementById('addSavingsForm').action = actionUrl;
        document.querySelector('#savingsGoalName div:last-child').textContent = goalTitle;
        document.getElementById('addSavingsModal').classList.add('show');
    }
</script>
@endpush