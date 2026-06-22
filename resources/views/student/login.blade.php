<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root {
    --navy:  #0a1628;
    --navy2: #112240;
    --navy3: #1a3358;
    --gold:  #f0a500;
    --gold2: #ffc233;
    --text:  #ccd6f6;
    --muted: #8892b0;
}
* { box-sizing: border-box; margin: 0; padding: 0; }
html, body {
    height: 100%; background: var(--navy);
    font-family: 'Syne', sans-serif; color: var(--text);
    display: flex; align-items: center; justify-content: center;
}

/* glow orbs */
body::before, body::after {
    content: ''; position: fixed; border-radius: 50%; filter: blur(80px);
    pointer-events: none; z-index: 0;
}
body::before {
    width: 400px; height: 400px;
    background: rgba(240,165,0,.07);
    top: -100px; left: -100px;
}
body::after {
    width: 300px; height: 300px;
    background: rgba(100,150,255,.06);
    bottom: -80px; right: -80px;
}

.login-wrap {
    position: relative; z-index: 1;
    width: 100%; max-width: 420px; padding: 1.5rem;
}

.school-badge {
    text-align: center; margin-bottom: 2rem;
}
.school-badge .icon {
    width: 56px; height: 56px; border-radius: 14px;
    background: linear-gradient(135deg, var(--gold), #c07800);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 1.6rem; margin-bottom: .8rem;
}
.school-badge h1 {
    font-size: 1.3rem; font-weight: 800; color: #fff; margin-bottom: .25rem;
}
.school-badge p { color: var(--muted); font-size: .85rem; }

.card {
    background: var(--navy2);
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 18px; padding: 2rem;
}

.card-title {
    font-size: .7rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .1em; color: var(--gold);
    margin-bottom: 1.5rem; text-align: center;
}

/* Alert */
.alert {
    padding: .75rem 1rem; border-radius: 8px;
    font-size: .82rem; margin-bottom: 1.2rem;
    display: flex; gap: .5rem; align-items: center;
}
.alert-error   { background: rgba(231,76,60,.1); border: 1px solid rgba(231,76,60,.3); color: #e74c3c; }
.alert-success { background: rgba(46,204,113,.1); border: 1px solid rgba(46,204,113,.3); color: #2ecc71; }

.form-row { margin-bottom: 1.1rem; }
.form-row label {
    display: block; font-size: .7rem; text-transform: uppercase;
    letter-spacing: .07em; color: var(--muted); margin-bottom: .4rem;
}
.input-wrap { position: relative; }
.form-input {
    width: 100%; background: var(--navy3);
    border: 1px solid rgba(255,255,255,.1); color: #fff;
    font-family: 'DM Mono', monospace; font-size: .92rem;
    padding: .75rem 2.8rem .75rem 1rem; border-radius: 9px;
    outline: none; transition: border-color .2s, box-shadow .2s;
    letter-spacing: .03em;
}
.form-input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(240,165,0,.12);
}
.form-input::placeholder { color: var(--muted); font-size: .82rem; letter-spacing: 0; }
.toggle-pw {
    position: absolute; right: .9rem; top: 50%; transform: translateY(-50%);
    background: none; border: none; cursor: pointer; color: var(--muted);
    font-size: .95rem; line-height: 1; transition: color .2s;
}
.toggle-pw:hover { color: var(--gold); }
.field-error { font-size: .72rem; color: #e74c3c; margin-top: .3rem; }

.btn-login {
    width: 100%; background: var(--gold); color: var(--navy);
    font-family: 'Syne', sans-serif; font-weight: 800; font-size: .92rem;
    padding: .85rem; border-radius: 10px; border: none; cursor: pointer;
    transition: background .2s, transform .1s; margin-top: .4rem;
    letter-spacing: .02em;
}
.btn-login:hover { background: var(--gold2); transform: translateY(-1px); }
.btn-login:active { transform: translateY(0); }

.login-hint {
    text-align: center; margin-top: 1.3rem;
    font-size: .78rem; color: var(--muted); line-height: 1.6;
}
.login-hint strong { color: var(--text); }

.divider {
    display: flex; align-items: center; gap: .8rem; margin: 1.2rem 0;
}
.divider::before, .divider::after {
    content: ''; flex: 1; height: 1px; background: rgba(255,255,255,.08);
}
.divider span { font-size: .7rem; color: var(--muted); white-space: nowrap; }
</style>
</head>
<body>

<div class="login-wrap">
    <div class="school-badge">
        <div class="icon">🎓</div>
        <h1>Student Portal</h1>
        <p>Sign in with your student credentials</p>
    </div>

    <div class="card">
        <div class="card-title">Student Login</div>

        @if(session('success'))
            <div class="alert alert-success">✔ {{ session('success') }}</div>
        @endif

        @if($errors->has('student_code'))
            <div class="alert alert-error">✖ {{ $errors->first('student_code') }}</div>
        @endif

        <form method="POST" action="{{ route('student.login.post') }}">
            @csrf

            <div class="form-row">
                <label>Student Code</label>
                <div class="input-wrap">
                    <input type="text" name="student_code"
                           class="form-input"
                           placeholder="e.g. SCH-00042"
                           value="{{ old('student_code') }}"
                           autocomplete="username"
                           autofocus>
                </div>
                @error('student_code')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label>Password</label>
                <div class="input-wrap">
                    <input type="password" name="password" id="pwField"
                           class="form-input"
                           placeholder="Your password"
                           autocomplete="current-password">
                    <button type="button" class="toggle-pw" onclick="togglePw()">👁</button>
                </div>
                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-login">Sign In →</button>
        </form>

        <div class="login-hint">
            Don't have credentials?<br>
            Contact your <strong>class teacher or admin</strong> to get your Student Code and Password.
        </div>
    </div>
</div>

<script>
function togglePw() {
    const f = document.getElementById('pwField');
    f.type = f.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
