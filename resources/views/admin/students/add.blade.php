@extends('layouts.main')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
:root {
    --navy:   #0a1628;
    --navy2:  #112240;
    --gold:   #f0a500;
    --cream:  #fdf8f0;
    --blue:   #2563eb;
    --green:  #06d6a0;
    --red:    #ef476f;
    --yellow: #ffd166;
    --slate:  #64748b;
    --border: rgba(15,30,60,.09);
    --card:   #ffffff;
    --bg:     #f1f5f9;
}

* { margin:0; padding:0; box-sizing:border-box; }
body { background: var(--bg); font-family: 'Syne', sans-serif; }
.admin-wrap { display:flex; min-height:100vh; }

/* ── SIDEBAR (same as dashboard) ── */
.sidebar {
    width: 260px; background: var(--navy); color: white;
    display: flex; flex-direction: column; justify-content: space-between;
    position: sticky; top: 0; height: 100vh;
    padding: 28px 18px; flex-shrink: 0;
}
.sidebar-brand { display:flex; align-items:center; gap:12px; margin-bottom:36px; padding-bottom:24px; border-bottom:1px solid rgba(255,255,255,.08); }
.brand-logo { width:44px; height:44px; border-radius:12px; border:2px solid var(--gold); overflow:hidden; flex-shrink:0; }
.brand-logo img { width:100%; height:100%; object-fit:cover; }
.brand-text h3 { font-size:.95rem; font-weight:800; color:white; line-height:1.2; }
.brand-text p  { font-size:.72rem; color:var(--gold); margin-top:2px; }
.nav-label { font-size:.68rem; font-weight:700; color:rgba(255,255,255,.3); text-transform:uppercase; letter-spacing:1.2px; padding:0 12px; margin:20px 0 8px; }
.sidebar-nav { display:flex; flex-direction:column; gap:4px; }
.sidebar-nav a { display:flex; align-items:center; gap:12px; padding:12px 16px; border-radius:12px; color:rgba(255,255,255,.65); text-decoration:none; font-size:.88rem; font-weight:600; transition:all .2s; }
.sidebar-nav a:hover  { background:rgba(255,255,255,.08); color:white; transform:translateX(3px); }
.sidebar-nav a.active { background:var(--gold); color:var(--navy); }
.sidebar-nav a .icon  { font-size:1.1rem; width:22px; text-align:center; }
.sidebar-footer { border-top:1px solid rgba(255,255,255,.08); padding-top:20px; }
.admin-info { display:flex; align-items:center; gap:10px; margin-bottom:14px; }
.admin-avatar { width:38px; height:38px; border-radius:10px; background:var(--gold); color:var(--navy); display:flex; align-items:center; justify-content:center; font-weight:800; font-size:.9rem; flex-shrink:0; }
.admin-info-text p     { font-size:.85rem; font-weight:700; color:white; }
.admin-info-text small { font-size:.72rem; color:rgba(255,255,255,.4); }
.logout-btn { width:100%; background:rgba(239,71,111,.15); color:#ef476f; border:1.5px solid rgba(239,71,111,.3); padding:11px; border-radius:12px; font-weight:700; font-family:'Syne',sans-serif; cursor:pointer; transition:all .2s; font-size:.88rem; }
.logout-btn:hover { background:#ef476f; color:white; }

/* ── MAIN ── */
.main { flex:1; padding:28px; overflow-x:hidden; }

.topbar { background:white; border-radius:18px; padding:20px 28px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 2px 16px rgba(0,0,0,.05); margin-bottom:28px; border:1px solid var(--border); }
.topbar-left h1 { font-size:1.6rem; font-weight:800; color:var(--navy); }
.topbar-left p  { font-size:.82rem; color:var(--slate); margin-top:2px; font-family:'DM Mono',monospace; }
.topbar-right   { display:flex; align-items:center; gap:12px; }
.date-badge { background:var(--cream); color:var(--navy); padding:8px 16px; border-radius:50px; font-size:.8rem; font-weight:600; font-family:'DM Mono',monospace; border:1px solid var(--border); }
.back-btn { background:var(--navy); color:white; padding:9px 20px; border-radius:50px; font-size:.82rem; font-weight:700; text-decoration:none; transition:opacity .2s; }
.back-btn:hover { opacity:.8; }

/* ── FORM CARD ── */
.form-card {
    background: white;
    border-radius: 20px;
    border: 1px solid var(--border);
    box-shadow: 0 4px 24px rgba(0,0,0,.06);
    overflow: hidden;
}

.form-card-header {
    background: var(--navy);
    padding: 22px 30px;
    display: flex;
    align-items: center;
    gap: 14px;
}

.form-card-header .hicon {
    width: 46px; height: 46px;
    background: var(--gold);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
}

.form-card-header h2 { color: white; font-size: 1.15rem; font-weight: 800; }
.form-card-header p  { color: rgba(255,255,255,.5); font-size: .78rem; margin-top: 2px; }

.form-body { padding: 32px 30px; }

/* ── ROLL NO BADGE ── */
.rollno-preview {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--cream);
    border: 1.5px solid var(--gold);
    border-radius: 12px;
    padding: 12px 20px;
    margin-bottom: 28px;
    font-family: 'DM Mono', monospace;
}
.rollno-preview .label { font-size: .75rem; color: var(--slate); font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
.rollno-preview .value { font-size: 1.4rem; font-weight: 800; color: var(--navy); line-height: 1; }
.rollno-preview .badge { background: var(--gold); color: var(--navy); font-size: .7rem; font-weight: 800; padding: 3px 10px; border-radius: 50px; }

/* ── GRID ── */
.form-section-title {
    font-size: .72rem; font-weight: 700; color: var(--slate);
    text-transform: uppercase; letter-spacing: 1px;
    margin: 0 0 14px;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--border);
}

.form-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 18px; margin-bottom: 24px; }
.form-grid.cols-3 { grid-template-columns: repeat(3,1fr); }
.form-grid.cols-1 { grid-template-columns: 1fr; }

@media(max-width:700px) { .form-grid, .form-grid.cols-3 { grid-template-columns: 1fr; } }

/* ── FIELD ── */
.field { display: flex; flex-direction: column; gap: 6px; }
.field label { font-size: .8rem; font-weight: 700; color: var(--navy); display: flex; align-items: center; gap: 5px; }
.field label .req { color: var(--red); }

.field input,
.field select {
    padding: 12px 15px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    font-family: 'Syne', sans-serif;
    font-size: .88rem;
    color: var(--navy);
    transition: border-color .2s, box-shadow .2s;
    background: white;
    outline: none;
}

.field input:focus,
.field select:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 4px rgba(240,165,0,.1);
}

.field input.readonly-field {
    background: #f8faff;
    color: var(--slate);
    cursor: not-allowed;
    font-family: 'DM Mono', monospace;
    font-weight: 600;
}

.field .hint { font-size: .72rem; color: var(--slate); font-family: 'DM Mono', monospace; }

/* ── DIVIDER ── */
.form-divider { height: 1px; background: var(--border); margin: 28px 0; }

/* ── SUBMIT ── */
.form-actions { display: flex; gap: 12px; align-items: center; padding-top: 4px; }

.btn-submit {
    background: var(--gold);
    color: var(--navy);
    border: none;
    padding: 14px 36px;
    border-radius: 14px;
    font-family: 'Syne', sans-serif;
    font-size: .95rem;
    font-weight: 800;
    cursor: pointer;
    transition: all .2s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-submit:hover { background: #d4920a; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(240,165,0,.35); }

.btn-reset {
    background: transparent;
    color: var(--slate);
    border: 1.5px solid #e2e8f0;
    padding: 14px 28px;
    border-radius: 14px;
    font-family: 'Syne', sans-serif;
    font-size: .9rem;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s;
}

.btn-reset:hover { border-color: var(--slate); color: var(--navy); }

/* ── ALERTS ── */
.alert {
    padding: 14px 18px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: .88rem;
    font-weight: 600;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.alert.success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
.alert.error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

.error-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 3px; }
.error-list li::before { content: '• '; }

/* ── PASSWORD TOGGLE ── */
.pass-wrap { position: relative; }
.pass-wrap input { padding-right: 44px; }
.pass-toggle { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1rem; color: var(--slate); }

/* ── RESPONSIVE ── */
@media(max-width:900px) {
    .admin-wrap { flex-direction:column; }
    .sidebar    { width:100%; height:auto; position:relative; }
    .main       { padding:16px; }
    .form-body  { padding: 20px 16px; }
}
</style>

<div class="admin-wrap">

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div>
            <div class="sidebar-brand">
                <div class="brand-logo">
                    <img src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/382739024_122093878028065107_4670015633976527_n.jpg?stp=dst-jpg_tt6&cstp=mx798x799&ctp=s798x799&_nc_cat=105&ccb=1-7&_nc_sid=6ee11a&_nc_eui2=AeGj3mFIbjWakW8cE4e8hOTDzXg3TTkHcLzNeDdNOQdwvJQNmxj-z15HURaCV-uFIcqDG1zNsNahFJt626kX1DRC&_nc_ohc=EucBv1iQ2scQ7kNvwEW2tLZ&_nc_oc=Adqed59uXiQSM-CLKrpzJtIq4pcjcW7lfcgAaWysdnlzyxdfGuP0UAgSDHT8Mylg-_w&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=GmIh7s6JOWPFm46BvzKM1Q&_nc_ss=7b2a8&oh=00_Af_dlo9JcI4nTMCFxMc_U4k_wD4FfaMtiPYI-0MKjDv25w&oe=6A2BF25D" alt="Logo">
                </div>
                <div class="brand-text">
                    <h3>Saraswati</h3>
                    <p>Admin Panel</p>
                </div>
            </div>

            <div class="nav-label">Main Menu</div>

            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}">
                    <span class="icon">📊</span> Dashboard
                </a>
                <a href="{{ url('/students/all') }}" class="active">
                    <span class="icon">👨‍🎓</span> Students
                </a>
                <a href="{{ url('/teaching-staff') }}">
                    <span class="icon">👨‍🏫</span> Teachers
                </a>
                <a href="{{ url('/results') }}">
                    <span class="icon">📝</span> Results
                </a>
                <a href="{{ route('admin.attendance.report') }}">
                    <span class="icon">📋</span> Attendance
                </a>
                <a href="{{ route('admin.notices.create') }}">
                    <span class="icon">📢</span> Notices
                </a>
                <a href="{{ route('admin.events.create') }}">
                    <span class="icon">📅</span> Events
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <div class="admin-info">
                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="admin-info-text">
                    <p>{{ auth()->user()->name ?? 'Admin' }}</p>
                    <small>{{ ucfirst(auth()->user()->stream ?? 'Admin') }} Stream</small>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="logout-btn">🚪 Logout</button>
            </form>
        </div>
    </aside>

    {{-- MAIN --}}
    <main class="main">

        {{-- TOPBAR --}}
        <div class="topbar">
            <div class="topbar-left">
                <h1>Add Student</h1>
                <p>Home › Students › Add New Student · {{ now()->format('D, d M Y') }}</p>
            </div>
            <div class="topbar-right">
                <span class="date-badge">🕐 {{ now()->format('h:i A') }}</span>
                <a href="{{ url('/students/all') }}" class="back-btn">← Back to Students</a>
            </div>
        </div>

        {{-- ALERTS --}}
        @if(session('success'))
        <div class="alert success">
            <span>✅</span>
            <div>{{ session('success') }}</div>
        </div>
        @endif

        @if($errors->any())
        <div class="alert error">
            <span>❌</span>
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- FORM CARD --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="hicon">👨‍🎓</div>
                <div>
                    <h2>New Student Registration</h2>
                    <p>Fill in the details below — Roll No is assigned automatically</p>
                </div>
            </div>

            <div class="form-body">

                {{-- ROLL NO PREVIEW --}}
                @php
                    $previewClass  = old('class', '9');
                    $previewStream = old('stream', auth()->user()->stream ?? 'technical');
                    $nextRoll = \App\Models\User::where('role','student')
                                    ->where('class', $previewClass)
                                    ->where('stream', $previewStream)
                                    ->max('roll_no') + 1 ?? 1;
                @endphp

                <div class="rollno-preview">
                    <div>
                        <div class="label">Auto Roll No</div>
                        <div class="value" id="rollNoDisplay">{{ str_pad($nextRoll, 3, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <span class="badge">AUTO</span>
                </div>

                <form method="POST" action="{{ route('admin.students.store') }}" id="addStudentForm">
                    @csrf

                    {{-- SECTION: PERSONAL INFO --}}
                    <div class="form-section-title">👤 Personal Information</div>
                    <div class="form-grid">
                        <div class="field">
                            <label>Full Name <span class="req">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Ram Prasad Sharma" required>
                        </div>
                        <div class="field">
                            <label>Email Address <span class="req">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="student@example.com" required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="field">
                            <label>Password <span class="req">*</span></label>
                            <div class="pass-wrap">
                                <input type="password" name="password" id="passwordField" placeholder="Minimum 8 characters" required>
                                <button type="button" class="pass-toggle" onclick="togglePass()">👁️</button>
                            </div>
                        </div>
                        <div class="field">
                            <label>Parent Phone <span class="req">*</span></label>
                            <input type="text" name="parent_phone" value="{{ old('parent_phone') }}" placeholder="e.g. 9800000000" required>
                        </div>
                    </div>

                    <div class="form-divider"></div>

                    {{-- SECTION: ACADEMIC --}}
                    <div class="form-section-title">🏫 Academic Details</div>
                    <div class="form-grid cols-3">
                        <div class="field">
                            <label>Class <span class="req">*</span></label>
                            <select name="class" id="classSelect" onchange="updateRollPreview()" required>
                                <option value="">Select Class</option>
                                @foreach(['9','10','11','12'] as $cls)
                                    <option value="{{ $cls }}" {{ old('class') == $cls ? 'selected' : '' }}>
                                        Class {{ $cls }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label>Stream <span class="req">*</span></label>
                            <select name="stream" id="streamSelect" onchange="updateRollPreview()" required>
                                <option value="">Select Stream</option>
                                <option value="technical"  {{ old('stream', auth()->user()->stream) == 'technical'  ? 'selected' : '' }}>Technical</option>
                                <option value="general"    {{ old('stream', auth()->user()->stream) == 'general'    ? 'selected' : '' }}>General</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Roll No</label>
                            <input type="text" class="readonly-field" id="rollNoField" value="{{ str_pad($nextRoll, 3, '0', STR_PAD_LEFT) }}" readonly>
                            {{-- Hidden field: actual value sent --}}
                            <input type="hidden" name="roll_no" id="rollNoHidden" value="{{ $nextRoll }}">
                            <span class="hint">Auto-assigned by class &amp; stream</span>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="field">
                            <label>Subject (Optional)</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" placeholder="e.g. Science, Commerce">
                            <span class="hint">Leave blank if not applicable</span>
                        </div>
                        <div class="field">
                            <label>WhatsApp Status</label>
                            <select name="whatsapp_status">
                                <option value="active"    {{ old('whatsapp_status','active') == 'active'   ? 'selected' : '' }}>Active</option>
                                <option value="inactive"  {{ old('whatsapp_status') == 'inactive'          ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-divider"></div>

                    {{-- SECTION: CALLMEBOT --}}
                    <div class="form-section-title">📲 Notification Settings</div>
                    <div class="form-grid">
                        <div class="field">
                            <label>CallMeBot API Key</label>
                            <input type="text" name="callmebot_apikey" value="{{ old('callmebot_apikey') }}" placeholder="Optional — for WhatsApp alerts">
                            <span class="hint">Leave blank if not using WhatsApp notifications</span>
                        </div>
                        <div class="field" style="justify-content:flex-end;">
                            {{-- role hidden --}}
                            <input type="hidden" name="role" value="student">
                        </div>
                    </div>

                    {{-- ACTIONS --}}
                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            ➕ Add Student
                        </button>
                        <button type="reset" class="btn-reset" onclick="resetRollPreview()">Reset</button>
                    </div>

                </form>
            </div>
        </div>

    </main>
</div>

<script>
// ── AJAX-based roll number preview ──
function updateRollPreview() {
    const cls    = document.getElementById('classSelect').value;
    const stream = document.getElementById('streamSelect').value;

    if (!cls || !stream) return;

    fetch(`{{ url('/admin/students/next-roll') }}?class=${cls}&stream=${stream}`)
        .then(r => r.json())
        .then(data => {
            const padded = String(data.roll_no).padStart(3, '0');
            document.getElementById('rollNoDisplay').textContent = padded;
            document.getElementById('rollNoField').value          = padded;
            document.getElementById('rollNoHidden').value         = data.roll_no;
        })
        .catch(() => {});
}

function resetRollPreview() {
    document.getElementById('rollNoDisplay').textContent = '---';
    document.getElementById('rollNoField').value          = '';
    document.getElementById('rollNoHidden').value         = '';
}

function togglePass() {
    const f = document.getElementById('passwordField');
    f.type = f.type === 'password' ? 'text' : 'password';
}

// Trigger on load if values pre-filled (old input)
window.addEventListener('DOMContentLoaded', () => {
    const cls    = document.getElementById('classSelect').value;
    const stream = document.getElementById('streamSelect').value;
    if (cls && stream) updateRollPreview();
});
</script>

@endsection
