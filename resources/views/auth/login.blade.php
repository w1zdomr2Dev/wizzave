<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wizzave — Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #0d1117; color: #e2e8f0; }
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
        .btn-primary {
            width: 100%;
            background: #3b82f6;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.15s;
        }
        .btn-primary:hover { opacity: 0.85; }
    </style>
</head>
<body>

<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px">
    <div style="width:100%;max-width:400px">

        {{-- Brand --}}
        <div style="text-align:center;margin-bottom:32px">
            <div style="width:44px;height:44px;border-radius:12px;background:#1d4ed8;display:flex;align-items:center;justify-content:center;margin:0 auto 12px">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>
                </svg>
            </div>
            <h1 style="font-size:22px;font-weight:700;color:#f1f5f9">Welcome back</h1>
            <p style="font-size:13px;color:#475569;margin-top:4px">Sign in to your account</p>
        </div>

        {{-- Card --}}
        <div style="background:#111827;border:1px solid #1e293b;border-radius:16px;padding:32px">

            {{-- Session status --}}
            @if(session('status'))
                <div style="margin-bottom:16px;padding:12px 16px;background:#0a1f0a;border:1px solid #166534;border-radius:8px;color:#4ade80;font-size:13px">
                    {{ session('status') }}
                </div>
            @endif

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

            <form action="{{ route('login') }}" method="POST">
                @csrf

                {{-- Email --}}
                <div style="margin-bottom:16px">
                    <label class="form-label">Email</label>
                    <input class="form-input" type="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="juan@email.com"
                           required autofocus autocomplete="username">
                </div>

                {{-- Password --}}
                <div style="margin-bottom:8px">
                    <label class="form-label">Password</label>
                    <input class="form-input" type="password" name="password"
                           placeholder="Your password"
                           required autocomplete="current-password">
                </div>

                {{-- Forgot password --}}
                <div style="text-align:right;margin-bottom:20px">
                    <a href="{{ route('password.request') }}"
                       style="font-size:12px;color:#3b82f6;text-decoration:none">
                        Forgot password?
                    </a>
                </div>

                {{-- Remember me --}}
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:20px">
                    <input type="checkbox" name="remember" id="remember"
                           style="width:14px;height:14px;accent-color:#3b82f6">
                    <label for="remember" style="font-size:13px;color:#64748b;cursor:pointer">
                        Remember me
                    </label>
                </div>

                <button type="submit" class="btn-primary">
                    Sign in
                </button>

            </form>

            <p style="text-align:center;margin-top:16px;font-size:12px;color:#475569">
                Don't have an account?
                <a href="{{ route('register') }}" style="color:#3b82f6;text-decoration:none">Register</a>
            </p>

        </div>
    </div>
</div>

</body>
</html>