<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SaveWise — {{ $title ?? 'Dashboard' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #0d1117;
            color: #e2e8f0;
        }

        /* Sidebar nav links */
        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
            transition: all 0.15s;
        }
        .nav-link:hover { background: #161d2d; color: #cbd5e1; }
        .nav-link.active { background: #161d2d; color: #f1f5f9; }
        .nav-link svg { width: 16px; height: 16px; flex-shrink: 0; }

        /* Progress bar */
        .progress-track {
            height: 5px;
            background: #1e293b;
            border-radius: 99px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            border-radius: 99px;
            background: #3b82f6;
            transition: width 0.4s ease;
        }

        /* Cards */
        .card {
            background: #111827;
            border: 1px solid #1e293b;
            border-radius: 12px;
            padding: 20px;
        }

        /* Buttons */
        .btn-primary {
            background: #3b82f6;
            color: #fff;
            border: none;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.15s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-primary:hover { opacity: 0.85; }

        .btn-ghost {
            background: transparent;
            color: #64748b;
            border: 1px solid #1e293b;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-ghost:hover { background: #161d2d; color: #cbd5e1; }

        /* Form inputs */
        .form-input {
            width: 100%;
            background: #161d2d;
            border: 1px solid #1e293b;
            border-radius: 8px;
            padding: 9px 12px;
            color: #e2e8f0;
            font-size: 13px;
            outline: none;
            transition: border-color 0.15s;
        }
        .form-input:focus { border-color: #3b82f6; }

        .form-label {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 6px;
            display: block;
        }

        /* Modal overlay */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 50;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
        }
        .modal-overlay.show {
            opacity: 1;
            pointer-events: all;
        }
        .modal {
            background: #111827;
            border: 1px solid #1e293b;
            border-radius: 14px;
            padding: 24px;
            width: 440px;
            max-width: 95vw;
            max-height: 85vh;
            overflow-y: auto;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-travel    { background: #1a1500; color: #f59e0b; border: 1px solid #92400e; }
        .badge-gadget    { background: #0a1628; color: #60a5fa; border: 1px solid #1e40af; }
        .badge-emergency { background: #1a0404; color: #f87171; border: 1px solid #991b1b; }
        .badge-education { background: #0a1a0a; color: #4ade80; border: 1px solid #166534; }
        .badge-health    { background: #1a0a1a; color: #c084fc; border: 1px solid #6b21a8; }
        .badge-other     { background: #1a1a1a; color: #94a3b8; border: 1px solid #334155; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: #0d1117; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 99px; }
    </style>
</head>
<body>

<div style="display:flex;height:100vh;overflow:hidden">

    {{-- =============================================
         SIDEBAR
    ============================================= --}}
    <aside style="width:220px;min-width:220px;background:#0a0f1a;border-right:1px solid #1e293b;display:flex;flex-direction:column">

        {{-- Brand --}}
        <div style="padding:20px 18px 16px;border-bottom:1px solid #1e293b">
            <div style="display:flex;align-items:center;gap:10px">
                <div style="width:28px;height:28px;border-radius:6px;background:#1d4ed8;display:flex;align-items:center;justify-content:center">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <span style="font-weight:600;color:#f1f5f9;font-size:15px;letter-spacing:-0.3px">SaveWise</span>
            </div>
        </div>

        {{-- Navigation --}}
        <nav style="flex:1;padding:12px 10px;display:flex;flex-direction:column;gap:2px">

            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>

            <a href="{{ route('goals.index') }}" class="nav-link {{ request()->routeIs('goals.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                Goals
            </a>

            <a href="{{ route('analytics') }}" class="nav-link {{ request()->routeIs('analytics') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                Analytics
            </a>

            <div style="flex:1"></div>

            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Profile
            </a>

            <a href="{{ route('settings') }}" class="nav-link {{ request()->routeIs('settings*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                Settings
            </a>

        </nav>

        {{-- User footer --}}
        <div style="padding:12px 10px;border-top:1px solid #1e293b">
            <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:8px;background:#161d2d">
                <div style="width:32px;height:32px;border-radius:50%;background:#1d4ed8;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;flex-shrink:0">
                    {{ auth()->user()->initials }}
                </div>
                <div style="overflow:hidden;flex:1">
                    <div style="font-size:12px;font-weight:600;color:#f1f5f9;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        {{ auth()->user()->full_name }}
                    </div>
                    <div style="font-size:11px;color:#475569">Free Plan</div>
                </div>
            </div>
        </div>

    </aside>

    {{-- =============================================
         MAIN CONTENT
    ============================================= --}}
    <main style="flex:1;overflow-y:auto;background:#0d1117">

        {{-- Success message --}}
        @if(session('success'))
            <div style="margin:24px 32px 0;padding:12px 16px;background:#0a1f0a;border:1px solid #166534;border-radius:8px;color:#4ade80;font-size:13px">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error message --}}
        @if(session('error'))
            <div style="margin:24px 32px 0;padding:12px 16px;background:#1a0a0a;border:1px solid #991b1b;border-radius:8px;color:#f87171;font-size:13px">
                {{ session('error') }}
            </div>
        @endif

        {{-- Page content --}}
        <div style="padding:28px 32px">
            @yield('content')
        </div>

    </main>

</div>

@stack('modals')
@stack('scripts')

</body>
</html>