<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password – Teacher Portal</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root { --navy:#0a1f5c; --blue:#1648c8; --accent:#d3f705; }
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'DM Sans', sans-serif;
    background: linear-gradient(270deg, #0f0c29, #302b63, #24243e, #0a1f5c);
    background-size: 400% 400%;
    animation: bgShift 12s ease infinite;
    padding: 20px;
}

@keyframes bgShift {
    0%   { background-position: 0% 50%; }
    50%  { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background: repeating-linear-gradient(45deg, transparent, transparent 28px, rgba(255,255,255,0.018) 28px, rgba(255,255,255,0.018) 29px);
    pointer-events: none;
}

.card {
    width: 420px;
    max-width: 100%;
    padding: 40px 36px 32px;
    border-radius: 24px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);
    border: 1px solid rgba(255,255,255,0.18);
    box-shadow: 0 24px 64px rgba(0,0,0,0.5);
    text-align: center;
    animation: popIn 0.7s cubic-bezier(.34,1.56,.64,1) both;
}

@keyframes popIn {
    from { opacity: 0; transform: scale(0.88) translateY(20px); }
    to   { opacity: 1; transform: scale(1) translateY(0); }
}

.school-logo {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    display: block;
    margin: 0 auto 14px;
    border: 3px solid rgba(255,255,255,0.2);
}

.school-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(211,247,5,0.12);
    border: 1px solid rgba(211,247,5,0.3);
    color: var(--accent);
    font-size: 10px;
    font-weight: 600;
    padding: 5px 13px;
    border-radius: 20px;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 16px;
}

.card-title {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    font-weight: 900;
    color: #fff;
    margin-bottom: 8px;
}

.card-desc {
    font-size: 13px;
    color: rgba(255,255,255,0.5);
    margin-bottom: 28px;
    line-height: 1.6;
}

.alert-success {
    background: rgba(25,135,84,0.2);
    border: 1px solid rgba(25,135,84,0.4);
    color: #a3f5c8;
    border-radius: 12px;
    padding: 12px 14px;
    font-size: 13px;
    text-align: left;
    margin-bottom: 20px;
    line-height: 1.5;
}

.alert-error {
    background: rgba(220,53,69,0.2);
    border: 1px solid rgba(220,53,69,0.4);
    color: #ffb3bb;
    border-radius: 12px;
    padding: 12px 14px;
    font-size: 13px;
    text-align: left;
    margin-bottom: 16px;
}

.field-wrap {
    position: relative;
    margin-bottom: 16px;
    text-align: left;
}

.field-wrap input {
    width: 100%;
    height: 54px;
    border: 1px solid rgba(255,255,255,0.16);
    border-radius: 14px;
    padding: 20px 16px 6px;
    background: rgba(255,255,255,0.07);
    color: #fff;
    font-size: 14px;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    transition: border-color 0.2s;
}

.field-wrap input:focus {
    border-color: rgba(211,247,5,0.55);
    background: rgba(255,255,255,0.1);
}

.field-wrap label {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 13px;
    color: rgba(255,255,255,0.45);
    pointer-events: none;
    transition: all 0.2s;
    font-family: 'DM Sans', sans-serif;
}

.field-wrap input:focus ~ label,
.field-wrap input:not(:placeholder-shown) ~ label {
    top: 13px;
    transform: translateY(0);
    font-size: 10px;
    color: rgba(211,247,5,0.85);
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.btn-primary {
    width: 100%;
    height: 50px;
    border: none;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--blue), #6d28d9);
    color: #fff;
    font-size: 15px;
    font-weight: 600;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    letter-spacing: 0.02em;
    transition: opacity 0.2s, transform 0.15s;
}

.btn-primary:hover  { opacity: 0.9; transform: translateY(-1px); }
.btn-primary:active { transform: scale(0.98); }

.back-link {
    display: block;
    text-align: center;
    margin-top: 18px;
    font-size: 13px;
    color: rgba(255,255,255,0.4);
    text-decoration: none;
    transition: color 0.2s;
}

.back-link:hover { color: var(--accent); }
</style>
</head>
<body>

<div class="card">

    <img src="https://saraswatidamak.edu.np/assets/icons/logo_for_navbar.png"
         class="school-logo" alt="School Logo"
         onerror="this.style.display='none'">

    <div class="school-badge">🏛 Teacher Portal</div>

    <div class="card-title">Forgot Password?</div>
    <div class="card-desc">
        Enter your email and we'll send you a link to reset your password.
    </div>

    @if (session('status'))
        <div class="alert-success">
            ✅ {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('teacher.password.email') }}">
        @csrf

        <div class="field-wrap">
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   placeholder=" "
                   autocomplete="email"
                   required>
            <label for="email">Email address</label>
        </div>

        <button type="submit" class="btn-primary">
            Send Reset Link
        </button>
    </form>

    <a href="{{ route('teacher.login') }}" class="back-link">
        ← Back to Sign In
    </a>

</div>

</body>
</html>
