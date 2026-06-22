<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Portal – Saraswati Secondary School</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<style>
:root {
    --navy:   #0a1f5c;
    --blue:   #1648c8;
    --accent: #d3f705;
    --gold:   #f0a500;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'DM Sans', sans-serif;
    overflow: hidden;
    background: linear-gradient(270deg, #0f0c29, #302b63, #24243e, #0a1f5c);
    background-size: 400% 400%;
    animation: bgShift 12s ease infinite;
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
    background: repeating-linear-gradient(
        45deg, transparent, transparent 30px,
        rgba(255,255,255,0.018) 30px,
        rgba(255,255,255,0.018) 31px
    );
    pointer-events: none;
}

/* ══ INTRO SCENE ══ */
#intro {
    position: fixed; inset: 0;
    display: flex; align-items: center; justify-content: center;
    z-index: 9999; pointer-events: none;
}

.teacher {
    position: absolute; left: -120px; bottom: 220px;
    animation: walk 4s ease-in-out forwards;
}

@keyframes walk { to { left: calc(50% - 160px); } }

.t-head { width: 32px; height: 32px; background: #f5d0a3; border-radius: 50%; margin: 0 auto; }
.t-body { width: 42px; height: 56px; background: var(--blue); border-radius: 10px; margin: 3px auto 0; }
.t-legs { width: 42px; height: 44px; position: relative; margin: 0 auto; }
.t-leg  { position: absolute; width: 8px; height: 38px; background: var(--navy); bottom: 0; border-radius: 4px; animation: legswing 0.38s infinite alternate; }
.t-leg:first-child { left: 8px; }
.t-leg:last-child  { right: 8px; animation-delay: .19s; }

@keyframes legswing { from { transform: rotate(-11deg); } to { transform: rotate(11deg); } }

.box-wrap { position: absolute; bottom: 180px; }
.box-base { width: 120px; height: 86px; background: linear-gradient(180deg, #8b5a2b, #5c3610); border-radius: 12px; position: relative; box-shadow: 0 0 40px rgba(22,72,200,0.3); }
.box-lid  { width: 120px; height: 20px; background: #a66b35; border-radius: 4px 4px 0 0; position: absolute; top: -15px; left: 0; transform-origin: left center; animation: openLid 0.9s 4s forwards ease-in-out; }

@keyframes openLid { to { transform: rotate(-100deg); } }

/* ══ LOGIN WRAPPER ══ */
#loginWrapper {
    position: fixed; inset: 0;
    display: flex; justify-content: center; align-items: center;
    opacity: 0; transform: scale(0.15);
    transition: opacity 1s ease, transform 1.1s cubic-bezier(.34,1.56,.64,1);
    z-index: 10000; padding: 20px;
}
#loginWrapper.show { opacity: 1; transform: scale(1); }

/* ══ CARD ══ */
.login-card {
    width: 420px; max-width: 100%;
    padding: 40px 36px 32px; border-radius: 24px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(22px); -webkit-backdrop-filter: blur(22px);
    border: 1px solid rgba(255,255,255,0.18);
    box-shadow: 0 24px 64px rgba(0,0,0,0.5); text-align: center;
}

.school-logo { width: 78px; height: 78px; border-radius: 50%; display: block; margin: 0 auto 14px; border: 3px solid rgba(255,255,255,0.2); }

.school-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(211,247,5,0.12); border: 1px solid rgba(211,247,5,0.3);
    color: var(--accent); font-size: 10px; font-weight: 600;
    padding: 5px 13px; border-radius: 20px;
    letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 16px;
}

.portal-title { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 900; color: #fff; margin-bottom: 5px; }
.portal-sub   { font-size: 13px; color: rgba(255,255,255,0.55); margin-bottom: 28px; }

/* ══ FORM FIELDS ══ */
.field-wrap { position: relative; margin-bottom: 14px; text-align: left; }
.field-wrap input {
    width: 100%; height: 54px;
    border: 1px solid rgba(255,255,255,0.16); border-radius: 14px;
    padding: 20px 40px 6px 16px;
    background: rgba(255,255,255,0.07); color: #fff;
    font-size: 14px; font-family: 'DM Sans', sans-serif;
    outline: none; transition: border-color 0.2s;
}
.field-wrap input:focus { border-color: rgba(211,247,5,0.55); background: rgba(255,255,255,0.1); }
.field-wrap label {
    position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
    font-size: 13px; color: rgba(255,255,255,0.45);
    pointer-events: none; transition: all 0.2s; font-family: 'DM Sans', sans-serif;
}
.field-wrap input:focus ~ label,
.field-wrap input:not(:placeholder-shown) ~ label {
    top: 13px; transform: translateY(0);
    font-size: 10px; color: rgba(211,247,5,0.85);
    letter-spacing: 0.08em; text-transform: uppercase;
}
.eye-toggle {
    position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
    background: none; border: none; color: rgba(255,255,255,0.35);
    cursor: pointer; padding: 6px; font-size: 16px; line-height: 1; transition: color 0.2s;
}
.eye-toggle:hover { color: rgba(255,255,255,0.7); }

/* ══ ALERTS ══ */
.alert-error {
    background: rgba(220,53,69,0.2); border: 1px solid rgba(220,53,69,0.4);
    color: #ffb3bb; border-radius: 12px; padding: 10px 14px;
    font-size: 13px; text-align: left; margin-bottom: 16px;
}

/* ══ BUTTON ══ */
.btn-login {
    width: 100%; height: 50px; border: none; border-radius: 14px;
    background: linear-gradient(135deg, var(--blue), #6d28d9);
    color: #fff; font-size: 15px; font-weight: 600;
    font-family: 'DM Sans', sans-serif; cursor: pointer; margin-top: 8px;
    letter-spacing: 0.02em; transition: opacity 0.2s, transform 0.15s;
    display: flex; align-items: center; justify-content: center; gap: 8px;
}
.btn-login:hover  { opacity: 0.9; transform: translateY(-1px); }
.btn-login:active { transform: scale(0.98); }

/* ══ DIVIDER ══ */
.divider { display: flex; align-items: center; gap: 10px; margin: 20px 0 14px; }
.divider span { font-size: 11px; color: rgba(255,255,255,0.22); white-space: nowrap; }
.divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: rgba(255,255,255,0.08); }

.footer-text { font-size: 11px; color: rgba(255,255,255,0.25); }
</style>
</head>

<body>

{{-- ══ INTRO SCENE ══ --}}
<div id="intro">
    <div class="teacher">
        <div class="t-head"></div>
        <div class="t-body"></div>
        <div class="t-legs">
            <div class="t-leg"></div>
            <div class="t-leg"></div>
        </div>
    </div>
    <div class="box-wrap">
        <div class="box-base"><div class="box-lid"></div></div>
    </div>
</div>

{{-- ══ LOGIN ══ --}}
<div id="loginWrapper">
    <div class="login-card">

        <img src="https://saraswatidamak.edu.np/assets/icons/logo_for_navbar.png"
             class="school-logo" alt="School Logo"
             onerror="this.style.display='none'">

        <div class="school-badge">🏛 Shree Saraswati Secondary School</div>
        <div class="portal-title">Teacher Portal</div>
        <div class="portal-sub">Sign in to access your dashboard</div>

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('teacher.login.submit') }}">
            @csrf

            <div class="field-wrap">
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}" placeholder=" "
                       autocomplete="email" required>
                <label for="email">Email address</label>
            </div>

            <div class="field-wrap">
                <input type="password" id="password" name="password"
                       placeholder=" " autocomplete="current-password" required>
                <label for="password">Password</label>
                <button type="button" class="eye-toggle" onclick="togglePassword()" aria-label="Toggle password">👁</button>
            </div>

            <button type="submit" class="btn-login">
                🔐 Sign In
            </button>
        </form>

        <div class="divider"><span>Damak-9, Jhapa · Session 2082</span></div>
        <div class="footer-text">Saraswati Secondary School &copy; {{ date('Y') }}</div>

    </div>
</div>

<script>
// ── Intro animation ──────────────────────────────
window.onload = () => {
    setTimeout(() => {
        document.getElementById('loginWrapper').classList.add('show');
    }, 4400);

    setTimeout(() => {
        const intro = document.getElementById('intro');
        intro.style.transition = 'opacity 1s ease';
        intro.style.opacity = '0';
        setTimeout(() => intro.remove(), 1000);
    }, 5500);
};

// ── Password toggle ──────────────────────────────
function togglePassword() {
    const input = document.getElementById('password');
    const btn   = input.nextElementSibling;
    if (input.type === 'password') { input.type = 'text';     btn.textContent = '🙈'; }
    else                           { input.type = 'password'; btn.textContent = '👁'; }
}
</script>

</body>
</html>
