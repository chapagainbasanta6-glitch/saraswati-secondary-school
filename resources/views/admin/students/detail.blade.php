@extends('layouts.main')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
:root {
    --navy:  #0a1628;
    --navy2: #112240;
    --navy3: #1a3358;
    --gold:  #f0a500;
    --gold2: #ffc233;
    --red:   #e74c3c;
    --green: #2ecc71;
    --text:  #ccd6f6;
    --muted: #8892b0;
}
* { box-sizing: border-box; margin: 0; padding: 0; }
body { background: var(--navy); font-family: 'Syne', sans-serif; color: var(--text); }

.page-wrap { max-width: 860px; margin: 0 auto; padding: 2rem 1.5rem 4rem; }

/* ── Back link ── */
.back-link {
    display: inline-flex; align-items: center; gap: .4rem;
    color: var(--muted); font-size: .85rem; text-decoration: none;
    margin-bottom: 1.5rem; transition: color .2s;
}
.back-link:hover { color: var(--gold); }

/* ── Header card ── */
.student-header {
    background: var(--navy2);
    border: 1px solid rgba(240,165,0,.15);
    border-radius: 16px;
    padding: 1.8rem 2rem;
    display: flex; align-items: center; gap: 1.4rem;
    margin-bottom: 1.5rem;
}
.avatar {
    width: 64px; height: 64px; border-radius: 50%;
    background: linear-gradient(135deg, var(--gold), #c07800);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem; font-weight: 800; color: var(--navy); flex-shrink: 0;
}
.student-meta h2 { font-size: 1.4rem; font-weight: 800; color: #fff; }
.student-meta p  { color: var(--muted); font-size: .85rem; margin-top: .25rem; }
.badges { display: flex; gap: .5rem; margin-top: .5rem; flex-wrap: wrap; }
.badge {
    display: inline-block; padding: .2rem .65rem; border-radius: 20px;
    font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em;
}
.badge-class  { background: rgba(240,165,0,.12); color: var(--gold); border: 1px solid rgba(240,165,0,.3); }
.badge-stream { background: rgba(100,180,255,.1); color: #64b4ff; border: 1px solid rgba(100,180,255,.25); }
.badge-active { background: rgba(46,204,113,.12); color: #2ecc71; border: 1px solid rgba(46,204,113,.3); }
.badge-inactive { background: rgba(231,76,60,.1); color: #e74c3c; border: 1px solid rgba(231,76,60,.25); }

/* ── Alert ── */
.alert {
    padding: 1rem 1.4rem; border-radius: 10px; font-size: .88rem;
    margin-bottom: 1.2rem; display: flex; align-items: center; gap: .7rem;
}
.alert-success { background: rgba(46,204,113,.1); border: 1px solid rgba(46,204,113,.3); color: #2ecc71; }
.alert-error   { background: rgba(231,76,60,.1);  border: 1px solid rgba(231,76,60,.3);  color: #e74c3c; }

/* ── Section cards ── */
.card {
    background: var(--navy2);
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 14px;
    padding: 1.6rem 1.8rem;
    margin-bottom: 1.2rem;
}
.card-title {
    font-size: .72rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .1em; color: var(--gold); margin-bottom: 1.2rem;
    padding-bottom: .7rem; border-bottom: 1px solid rgba(240,165,0,.15);
}

/* ── Info grid ── */
.info-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
}
.info-item label {
    display: block; font-size: .7rem; text-transform: uppercase;
    letter-spacing: .07em; color: var(--muted); margin-bottom: .3rem;
}
.info-item span {
    font-size: .9rem; color: #fff; font-weight: 500;
}

/* ── Credentials box ── */
.cred-grid {
    display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
    margin-bottom: 1.4rem;
}
@media (max-width: 520px) { .cred-grid { grid-template-columns: 1fr; } }

.cred-box {
    background: rgba(240,165,0,.06);
    border: 1px solid rgba(240,165,0,.25);
    border-radius: 10px; padding: 1rem 1.2rem;
}
.cred-box label {
    display: block; font-size: .68rem; text-transform: uppercase;
    letter-spacing: .08em; color: var(--muted); margin-bottom: .5rem;
}
.cred-value-wrap {
    display: flex; align-items: center; gap: .6rem;
}
.cred-value {
    font-family: 'DM Mono', monospace; font-size: 1.05rem;
    color: var(--gold); flex: 1; word-break: break-all;
}
.cred-value.none { color: var(--muted); font-style: italic; font-size: .85rem; }
.btn-copy {
    background: rgba(240,165,0,.15); border: 1px solid rgba(240,165,0,.3);
    color: var(--gold); font-size: .7rem; font-family: 'Syne', sans-serif;
    font-weight: 700; padding: .3rem .65rem; border-radius: 6px;
    cursor: pointer; transition: all .2s; white-space: nowrap; flex-shrink: 0;
}
.btn-copy:hover { background: rgba(240,165,0,.28); }

/* ── Regen button ── */
.btn-regen {
    display: inline-flex; align-items: center; gap: .5rem;
    background: rgba(240,165,0,.1); border: 1px solid rgba(240,165,0,.3);
    color: var(--gold); font-family: 'Syne', sans-serif; font-weight: 700;
    font-size: .82rem; padding: .6rem 1.2rem; border-radius: 8px;
    cursor: pointer; transition: all .2s;
}
.btn-regen:hover { background: rgba(240,165,0,.22); }

/* ── Password change form ── */
.form-row { display: flex; flex-direction: column; gap: .4rem; margin-bottom: 1rem; }
.form-row label {
    font-size: .72rem; text-transform: uppercase; letter-spacing: .07em; color: var(--muted);
}
.input-wrap { position: relative; }
.form-input {
    width: 100%; background: var(--navy3); border: 1px solid rgba(255,255,255,.1);
    color: #fff; font-family: 'Syne', sans-serif; font-size: .9rem;
    padding: .7rem 2.8rem .7rem 1rem; border-radius: 8px; outline: none;
    transition: border-color .2s;
}
.form-input:focus { border-color: var(--gold); }
.toggle-pw {
    position: absolute; right: .8rem; top: 50%; transform: translateY(-50%);
    background: none; border: none; cursor: pointer; color: var(--muted);
    font-size: 1rem; padding: 0; line-height: 1;
}
.toggle-pw:hover { color: var(--gold); }
.form-hint { font-size: .72rem; color: var(--muted); margin-top: .25rem; }
.form-error { font-size: .75rem; color: #e74c3c; margin-top: .25rem; }

.btn-save {
    background: var(--gold); color: var(--navy); font-family: 'Syne', sans-serif;
    font-weight: 800; font-size: .88rem; padding: .7rem 1.6rem;
    border-radius: 9px; border: none; cursor: pointer; transition: all .2s;
    display: inline-flex; align-items: center; gap: .5rem;
}
.btn-save:hover { background: var(--gold2); transform: translateY(-1px); }

.strength-bar {
    height: 4px; border-radius: 2px; background: rgba(255,255,255,.08);
    margin-top: .5rem; overflow: hidden;
}
.strength-fill { height: 100%; width: 0; border-radius: 2px; transition: width .3s, background .3s; }
</style>

<div class="page-wrap">

    <a href="{{ route('admin.students.index') }}" class="back-link">← Back to Students</a>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success">✔ {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">✖ {{ $errors->first() }}</div>
    @endif

    {{-- Header --}}
    <div class="student-header">
        <div class="avatar">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
        <div class="student-meta">
            <h2>{{ $student->name }}</h2>
            <p>{{ $student->email }}</p>
            <div class="badges">
                @if($student->class)
                    <span class="badge badge-class">Class {{ $student->class }}</span>
                @endif
                @if($student->stream)
                    <span class="badge badge-stream">{{ ucfirst($student->stream) }}</span>
                @endif
                <span class="badge {{ $student->whatsapp_status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                    WhatsApp {{ $student->whatsapp_status ?? 'inactive' }}
                </span>
                @if($student->roll_no)
                    <span class="badge badge-class">Roll {{ str_pad($student->roll_no, 3, '0', STR_PAD_LEFT) }}</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Student Info --}}
    <div class="card">
        <div class="card-title">Student Information</div>
        <div class="info-grid">
            <div class="info-item">
                <label>Full Name</label>
                <span>{{ $student->name }}</span>
            </div>
            <div class="info-item">
                <label>Email</label>
                <span>{{ $student->email ?? '—' }}</span>
            </div>
            <div class="info-item">
                <label>Class</label>
                <span>{{ $student->class ?? '—' }}</span>
            </div>
            <div class="info-item">
                <label>Stream</label>
                <span>{{ ucfirst($student->stream ?? '—') }}</span>
            </div>
            <div class="info-item">
                <label>Roll Number</label>
                <span>{{ $student->roll_no ? str_pad($student->roll_no, 3, '0', STR_PAD_LEFT) : '—' }}</span>
            </div>
            <div class="info-item">
                <label>Subject</label>
                <span>{{ $student->subject ?? '—' }}</span>
            </div>
            <div class="info-item">
                <label>Parent Phone</label>
                <span>{{ $student->parent_phone ?? '—' }}</span>
            </div>
            <div class="info-item">
                <label>CallMeBot API Key</label>
                <span>{{ $student->callmebot_apikey ?? '—' }}</span>
            </div>
            <div class="info-item">
                <label>Joined</label>
                <span>{{ $student->created_at->format('d M Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Credentials --}}
    <div class="card">
        <div class="card-title">Login Credentials</div>

        <div class="cred-grid">
            <div class="cred-box">
                <label>Student Code</label>
                <div class="cred-value-wrap">
                    @if($student->student_code)
                        <span class="cred-value" id="codeVal">{{ $student->student_code }}</span>
                        <button class="btn-copy" onclick="copyField('codeVal', this)">Copy</button>
                    @else
                        <span class="cred-value none">Not generated yet</span>
                    @endif
                </div>
            </div>
            <div class="cred-box">
                <label>Current Password (plain text)</label>
                <div class="cred-value-wrap">
                    @if($student->plain_password)
                        <span class="cred-value" id="passVal">{{ $student->plain_password }}</span>
                        <button class="btn-copy" onclick="copyField('passVal', this)">Copy</button>
                    @else
                        <span class="cred-value none">{{ $student->student_code ? 'Password was changed (custom)' : 'Not generated yet' }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Regenerate --}}
        <form method="POST"
              action="{{ route('admin.students.generateCredentials', $student->id) }}"
              onsubmit="return confirm('Regenerate credentials? The old code and password will stop working immediately.')">
            @csrf
            <button type="submit" class="btn-regen">🔄 Generate New Code &amp; Password</button>
        </form>

        <p style="color:var(--muted);font-size:.75rem;margin-top:.8rem;">
            ⚠️ Generating new credentials immediately invalidates the old ones. Share the new code and password with the student right away.
        </p>
    </div>

    {{-- Change Password --}}
    <div class="card">
        <div class="card-title">Set Custom Password</div>
        <p style="color:var(--muted);font-size:.83rem;margin-bottom:1.2rem;">
            Set a custom password for this student. It will be hashed (bcrypt) and saved. The student can use their
            <strong style="color:var(--text)">student code</strong> + this new password to log in.
        </p>

        <form method="POST" action="{{ route('admin.students.changePassword', $student->id) }}">
            @csrf

            <div class="form-row">
                <label>New Password</label>
                <div class="input-wrap">
                    <input type="password" name="password" id="pwInput"
                           class="form-input" placeholder="Enter new password"
                           oninput="checkStrength(this.value)" autocomplete="new-password">
                    <button type="button" class="toggle-pw" onclick="togglePw('pwInput', 'eye1')">
                        <span id="eye1">👁</span>
                    </button>
                </div>
                <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                @error('password')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-row">
                <label>Confirm Password</label>
                <div class="input-wrap">
                    <input type="password" name="password_confirmation" id="pwConfirm"
                           class="form-input" placeholder="Repeat password" autocomplete="new-password">
                    <button type="button" class="toggle-pw" onclick="togglePw('pwConfirm', 'eye2')">
                        <span id="eye2">👁</span>
                    </button>
                </div>
                <div class="form-hint">Minimum 6 characters. Student logs in with their code + this password.</div>
            </div>

            <button type="submit" class="btn-save">💾 Save Password</button>
        </form>
    </div>

</div>

<script>
function copyField(id, btn) {
    const text = document.getElementById(id).textContent.trim();
    navigator.clipboard.writeText(text).then(() => {
        const orig = btn.textContent;
        btn.textContent = '✔ Copied!';
        setTimeout(() => btn.textContent = orig, 1800);
    });
}

function togglePw(inputId, eyeId) {
    const inp = document.getElementById(inputId);
    inp.type = inp.type === 'password' ? 'text' : 'password';
}

function checkStrength(val) {
    const fill = document.getElementById('strengthFill');
    let score = 0;
    if (val.length >= 6)  score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const colors = ['#e74c3c','#e67e22','#f0a500','#2ecc71','#00b894'];
    fill.style.width  = (score * 20) + '%';
    fill.style.background = colors[score - 1] || '#e74c3c';
}
</script>
@endsection
