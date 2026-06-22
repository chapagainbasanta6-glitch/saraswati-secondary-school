<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0a0a0f; --surface: #111118; --surface-2: #18181f;
            --border: rgba(255,255,255,0.07); --border-hover: rgba(255,255,255,0.14);
            --text: #f0f0f5; --text-muted: rgba(240,240,245,0.45);
            --accent: #7B6EF6; --accent-glow: rgba(123,110,246,0.18); --accent-hover: #9488f8;
            --danger: #f87171; --success: #4ade80;
        }
        html, body { height: 100%; background: var(--bg); font-family: 'DM Sans', sans-serif; color: var(--text); -webkit-font-smoothing: antialiased; }
        body { display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 1.5rem; position: relative; overflow: hidden; }
        body::before { content: ''; position: fixed; inset: 0; background-image: linear-gradient(rgba(123,110,246,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(123,110,246,0.03) 1px, transparent 1px); background-size: 40px 40px; pointer-events: none; }
        body::after { content: ''; position: fixed; top: -20%; left: 50%; transform: translateX(-50%); width: 600px; height: 400px; background: radial-gradient(ellipse, rgba(123,110,246,0.07) 0%, transparent 70%); pointer-events: none; }
        .wrapper { width: 100%; max-width: 420px; position: relative; z-index: 1; animation: fadeUp .4s cubic-bezier(.22,1,.36,1) both; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }

        .brand { text-align: center; margin-bottom: 2rem; }
        .brand-icon { display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: var(--accent-glow); border: 1px solid rgba(123,110,246,0.25); border-radius: 14px; margin-bottom: .875rem; }
        .brand-icon svg { width: 22px; height: 22px; stroke: var(--accent); }
        .brand h1 { font-family: 'Syne', sans-serif; font-size: 1.4rem; font-weight: 800; letter-spacing: -.02em; }
        .brand p { font-size: .75rem; color: var(--text-muted); margin-top: .25rem; letter-spacing: .08em; text-transform: uppercase; font-weight: 500; }

        .card { background: var(--surface); border: 1px solid var(--border); border-radius: 20px; padding: 2rem; }

        .notice { font-size: .8125rem; color: var(--text-muted); line-height: 1.6; margin-bottom: 1.5rem; }

        .success-msg { background: rgba(74,222,128,0.08); border: 1px solid rgba(74,222,128,0.2); border-radius: 10px; padding: .875rem 1rem; font-size: .8125rem; color: var(--success); margin-bottom: 1.25rem; }

        .form-group { margin-bottom: 1.125rem; }
        label { display: block; font-size: .8125rem; font-weight: 500; color: var(--text-muted); margin-bottom: .5rem; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: .875rem; top: 50%; transform: translateY(-50%); pointer-events: none; display: flex; }
        .input-icon svg { width: 15px; height: 15px; stroke: var(--text-muted); }
        input[type="email"], input[type="text"], input[type="password"] {
            width: 100%; height: 44px; background: var(--surface-2); border: 1px solid var(--border);
            border-radius: 8px; padding: 0 1rem 0 2.625rem; font-family: 'DM Sans', sans-serif;
            font-size: .9rem; color: var(--text); outline: none; transition: border-color .15s, box-shadow .15s;
        }
        input::placeholder { color: rgba(240,240,245,0.2); }
        input:focus { border-color: rgba(123,110,246,0.5); box-shadow: 0 0 0 3px rgba(123,110,246,0.1); }
        .error-msg { font-size: .75rem; color: var(--danger); margin-top: .375rem; }

        .btn { width: 100%; height: 46px; background: var(--accent); border: none; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: .9rem; font-weight: 600; color: #fff; cursor: pointer; transition: background .15s, box-shadow .15s; margin-top: .5rem; }
        .btn:hover { background: var(--accent-hover); box-shadow: 0 4px 20px rgba(123,110,246,0.35); }
        .btn:active { transform: scale(0.985); }

        .back-link { display: flex; align-items: center; justify-content: center; gap: .375rem; margin-top: 1.25rem; font-size: .8125rem; color: var(--text-muted); text-decoration: none; transition: color .15s; }
        .back-link:hover { color: var(--text); }
        .back-link svg { width: 13px; height: 13px; stroke: currentColor; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="brand">
        <div class="brand-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
            </svg>
        </div>
        <h1>Forgot Password</h1>
        <p>Admin Portal</p>
    </div>

    <div class="card">
        @if(session('status'))
            <div class="success-msg">{{ session('status') }}</div>
        @endif

        <p class="notice">Enter your registered email and the secret code to submit a password reset request.</p>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    </span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com" required autofocus />
                </div>
                @error('email') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="secret_code">Secret Code</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/></svg>
                    </span>
                    <input type="password" id="secret_code" name="secret_code" placeholder="Enter secret code" required />
                </div>
                @error('secret_code') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn">Submit Reset Request</button>
        </form>

        <a href="{{ route('login') }}" class="back-link">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Back to login
        </a>
    </div>
</div>
</body>
</html>
