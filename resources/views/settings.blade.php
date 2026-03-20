@extends('layouts.app')

@section('content')

{{-- =============================================
     PAGE HEADER
============================================= --}}
<div style="margin-bottom:28px">
    <h1 style="font-size:18px;font-weight:600;color:#f1f5f9">Settings</h1>
    <p style="font-size:13px;color:#475569;margin-top:3px">Manage your account preferences</p>
</div>

<div style="max-width:560px;display:flex;flex-direction:column;gap:20px">

    {{-- =============================================
         SECURITY — Change Password
    ============================================= --}}
    <div class="card">
        <h3 style="font-size:14px;font-weight:600;color:#f1f5f9;margin-bottom:4px">Security</h3>
        <p style="font-size:12px;color:#475569;margin-bottom:20px">Update your account password</p>

        {{-- Validation errors --}}
        @if($errors->any())
            <div style="margin-bottom:16px;padding:12px 16px;background:#1a0404;border:1px solid #991b1b;border-radius:8px">
                <ul style="margin:0;padding-left:16px">
                    @foreach($errors->all() as $error)
                        <li style="font-size:13px;color:#f87171">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            @method('PATCH')

            <div style="margin-bottom:14px">
                <label class="form-label">Current Password</label>
                <input class="form-input" type="password"
                       name="current_password" required>
            </div>
            <div style="margin-bottom:14px">
                <label class="form-label">New Password</label>
                <input class="form-input" type="password"
                       name="password" required>
            </div>
            <div style="margin-bottom:20px">
                <label class="form-label">Confirm New Password</label>
                <input class="form-input" type="password"
                       name="password_confirmation" required>
            </div>

            <button type="submit" class="btn-primary">
                Update Password
            </button>
        </form>
    </div>

    {{-- =============================================
         NOTIFICATIONS
    ============================================= --}}
    <div class="card">
        <h3 style="font-size:14px;font-weight:600;color:#f1f5f9;margin-bottom:4px">Notifications</h3>
        <p style="font-size:12px;color:#475569;margin-bottom:16px">Manage your notification preferences</p>

        <div style="display:flex;flex-direction:column;gap:0">

            <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 0;border-bottom:1px solid #1e293b">
                <div>
                    <div style="font-size:13px;font-weight:500;color:#f1f5f9">Goal Reminders</div>
                    <div style="font-size:12px;color:#475569;margin-top:2px">Get notified about your savings targets</div>
                </div>
                <div class="toggle on" onclick="this.classList.toggle('on')">
                    <div class="toggle-thumb"></div>
                </div>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 0">
                <div>
                    <div style="font-size:13px;font-weight:500;color:#f1f5f9">Monthly Report</div>
                    <div style="font-size:12px;color:#475569;margin-top:2px">Receive monthly savings summary</div>
                </div>
                <div class="toggle" onclick="this.classList.toggle('on')">
                    <div class="toggle-thumb"></div>
                </div>
            </div>

        </div>
    </div>

    {{-- =============================================
         LANGUAGE
    ============================================= --}}
    <div class="card">
        <h3 style="font-size:14px;font-weight:600;color:#f1f5f9;margin-bottom:16px">Language</h3>
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div style="font-size:13px;font-weight:500;color:#f1f5f9">Display Language</div>
            <select class="form-input" style="width:140px">
                <option>English</option>
                <option>Filipino</option>
            </select>
        </div>
    </div>

    {{-- =============================================
         ACTIVITY LOGS
    ============================================= --}}
    <div class="card">
        <h3 style="font-size:14px;font-weight:600;color:#f1f5f9;margin-bottom:16px">Activity Logs</h3>

        @if($activityLogs->isEmpty())
            <p style="font-size:13px;color:#475569">No activity yet.</p>
        @else
            <div style="display:flex;flex-direction:column">
                @foreach($activityLogs as $log)
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #1e293b">
                        <span style="font-size:13px;color:#94a3b8">{{ $log->action }}</span>
                        <span style="font-size:11px;color:#475569">
                            {{ $log->created_at->diffForHumans() }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

@endsection

{{-- =============================================
     TOGGLE STYLES
============================================= --}}
@push('scripts')
<style>
    .toggle {
        width: 38px;
        height: 22px;
        background: #1e293b;
        border-radius: 99px;
        position: relative;
        cursor: pointer;
        border: 1px solid #334155;
        transition: background 0.2s;
        flex-shrink: 0;
    }
    .toggle.on { background: #1d4ed8; border-color: #1d4ed8; }
    .toggle-thumb {
        width: 16px;
        height: 16px;
        background: #475569;
        border-radius: 50%;
        position: absolute;
        top: 2px;
        left: 2px;
        transition: left 0.2s, background 0.2s;
    }
    .toggle.on .toggle-thumb {
        left: 18px;
        background: #fff;
    }
</style>
@endpush


