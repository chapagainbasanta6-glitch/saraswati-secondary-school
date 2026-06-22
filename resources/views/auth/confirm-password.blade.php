<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirm Password</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0a0a0f; --surface: #111118; --surface-2: #18181f;
            --border: rgba(255,255,255,0.07); --border-hover: rgba(255,255,255,0.14);
            --text: #f0f0f5; --text-muted: rgba(240,240,245,0.45);
            --accent: #7B6EF6; --accent-glow: rgba(123,110,246,0.18); --accent-hover: #9488f8;
            --danger: #f87171; --warning-glow: rgba(251,191,36,0.1); --warning: #fbbf24;
        }
        html, body { height: 100%; background: var(--bg); font-family: 'DM Sans', sans-serif; color: var(--text); -webkit-font-smoothing: antialiased; }
        body { display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 1.5rem; position: relative; overflow: hidden; }
        body::before { content: ''; position: fixed; inset: 0; background-image: linear-gradient(rgba(123,110,246,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(123,110,246,0.03) 1px, transparent 1px); background-size: 40px 40px; pointer-events: none; }
        body::after { content: ''; position: fixed; top: -20%; left: 50%; transform: translateX(-50%); width: 600px; height: 400px; background: radial-gradient(ellipse, rgba(123,110,246,0.07) 0%, transparent 70%); pointer-events: none; }
        .login-wrapper { width: 100%; max-width: 420px; position: relative; z-index: 1; animation: fadeUp .4s cubic-bezier(.22,1,.36,1) both; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }

        .brand { text-align: center; margin-bottom: 2rem; }
        .brand-icon { display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: var(--warning-glow); border: 1px solid rgba(251,191,36,0.25); border-radius: 14px; margin-bottom: .875rem; }
        .brand-icon svg { width: 22px; height: 22px; stroke: var(--warning); }
        .brand h1 { font-family: 'Syne', sans-serif; font-size: 1.4rem; font-weight: 800; letter-spacing: -.02em; color: var(--text); }
        .brand p { font-size: .75rem; color: var(--text-muted); margin-top: .25rem; letter-spacing: .08em; text-transform: uppercase; font-weight: 500; }

        .card { background: var(--surface); border: 1px solid var(--border); border-radius: 20px; padding: 2rem; position: relative; }
        .card::before { content: ''; position: absolute; inset: 0; border-radius: 20px; background: linear-gradient(135deg, rgba(251,191,36,0.03) 0%, transparent 60%); pointer-events: none; }

        .notice { display: flex; gap: .75rem; align-items: flex-start; background: rgba(251,191,36,0.06); border: 1px solid rgba(251,191,36,0.15); border-radius: 10px; padding: .875rem 1rem; margin-bottom: 1.5rem; }
        .notice svg { width: 16px; height: 16px; stroke: var(--warning); flex-shrink: 0; margin-top: 1px; }
        .notice p { font-size: .8125rem; color: rgba(240,240,245,0.55); line-height: 1.5; }

        .form-group { margin-bottom: 1.125rem; }
        label { display: block; font-size: .8125rem; font-weight: 500; color: var(--text-muted); margin-bottom: .5rem; letter-spacing: .01em; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: .875rem; top: 50%; transform: translateY(-50%); pointer-events: none; display: flex; }
        .input-icon svg { width: 15px; height: 15px; stroke: var(--text-muted); }
        input[type="password"], input[type="text"] { width: 100%; height: 44px; background: var(--surface-2); border: 1px solid var(--border); border-radius: 8px; padding: 0 2.5rem 0 2.625rem; font-family: 'DM Sans', sans-serif; font-size: .9rem; color: var(--text); outline: none; transition: border-color .15s, box-shadow .15s; -webkit-appearance: none; }
        input::placeholder { color: rgba(240,240,245,0.2); }
        input:focus { border-color: rgba(123,110,246,0.5); box-shadow: 0 0 0 3px rgba(123,110,246,0.1); }
        .toggle-pw { position: absolute; right: .875rem; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-muted); padding: 2px; display: flex; transition: color .15s; }
        .toggle-pw:hover { color: var(--text); }
        .toggle-pw svg { width: 15px; height: 15px; stroke: currentColor; }
        .error-msg { font-size: .75rem; color: var(--danger); margin-top: .375rem; }

        .btn-confirm { width: 100%; height: 46px; background: var(--accent); border: none; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: .9rem; font-weight: 600; color: #fff; cursor: pointer; letter-spacing: .01em; transition: background .15s, transform .1s, box-shadow .15s; position: relative; overflow: hidden; margin-top: .5rem; }
        .btn-confirm:hover { background: var(--accent-hover); box-shadow: 0 4px 20px rgba(123,110,246,0.35); }
        .btn-confirm:active { transform: scale(0.985); }
        .btn-confirm::after { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, transparent 60%); pointer-events: none; }

        .back-link { display: flex; align-items: center; justify-content: center; gap: .375rem; margin-top: 1.25rem; font-size: .8125rem; color: var(--text-muted); text-decoration: none; transition: color .15s; }
        .back-link:hover { color: var(--text); }
        .back-link svg { width: 13px; height: 13px; stroke: currentColor; }
    </style>
</head>
<body>
<div class="login-wrapper">

    <div class="brand">
        <div class="brand-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
            </svg>
        </div>
        <h1>Confirm Identity</h1>
        <p>Security checkpoint</p>
    </div>

    <div class="card">
        <div class="notice">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
            <p>{{ __('This is a secure area. Please confirm your password before continuing.') }}</p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="form-group">
                <label for="password">Current password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    </span>
                    <input id="password" type="password" name="password" placeholder="••••••••" required autocomplete="current-password"/>
                    <button type="button" class="toggle-pw" onclick="togglePw('password','eye1')" aria-label="Show password">
                        <svg id="eye1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </button>
                </div>
                @error('password')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-confirm">Confirm &amp; continue</button>
        </form>

        <a href="{{ url()->previous() }}" class="back-link">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Go back
        </a>
    </div>
</div>
<script>
function togglePw(id, eyeId) {
    const input = document.getElementById(id);
    const icon = document.getElementById(eyeId);
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    icon.innerHTML = show
        ? '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>'
        : '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>';
}
</script>
</body>
</html>
