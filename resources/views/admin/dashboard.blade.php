@extends('layouts.main')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
:root {
    --navy:   #0a1628;
    --gold:   #f0a500;
    --cream:  #fdf8f0;
    --blue:   #2563eb;
    --green:  #06d6a0;
    --red:    #ef476f;
    --slate:  #64748b;
    --border: rgba(15,30,60,.09);
    --bg:     #f1f5f9;
}
* { margin:0; padding:0; box-sizing:border-box; }
body { background:var(--bg); font-family:'Syne',sans-serif; }
.admin-wrap { display:flex; min-height:100vh; }

/* ── SIDEBAR ── */
.sidebar {
    width:260px; background:var(--navy); color:white;
    display:flex; flex-direction:column; justify-content:space-between;
    position:sticky; top:0; height:100vh; padding:28px 18px; flex-shrink:0;
    overflow-y:auto;
}
.sidebar-brand {
    display:flex; align-items:center; gap:12px;
    margin-bottom:36px; padding-bottom:24px;
    border-bottom:1px solid rgba(255,255,255,.08);
}
.brand-logo { width:44px; height:44px; border-radius:12px; border:2px solid var(--gold); overflow:hidden; flex-shrink:0; }
.brand-logo img { width:100%; height:100%; object-fit:cover; }
.brand-text h3 { font-size:.95rem; font-weight:800; color:white; line-height:1.2; }
.brand-text p  { font-size:.72rem; color:var(--gold); margin-top:2px; }

.nav-label {
    font-size:.68rem; font-weight:700; color:rgba(255,255,255,.3);
    text-transform:uppercase; letter-spacing:1.2px; padding:0 12px; margin:20px 0 8px;
}
.sidebar-nav { display:flex; flex-direction:column; gap:4px; }
.sidebar-nav a {
    display:flex; align-items:center; gap:12px; padding:12px 16px;
    border-radius:12px; color:rgba(255,255,255,.65); text-decoration:none;
    font-size:.88rem; font-weight:600; transition:all .2s;
    justify-content:space-between;
}
.sidebar-nav a:hover  { background:rgba(255,255,255,.08); color:white; transform:translateX(3px); }
.sidebar-nav a.active { background:var(--gold); color:var(--navy); }
.sidebar-nav a .nav-left { display:flex; align-items:center; gap:12px; }
.sidebar-nav a .icon  { font-size:1.1rem; width:22px; text-align:center; }
.pending-pill {
    background:var(--red); color:white;
    padding:1px 8px; border-radius:50px;
    font-size:.65rem; font-weight:800; flex-shrink:0;
}
.sidebar-nav a.active .pending-pill { background:var(--navy); color:var(--gold); }

.sidebar-footer { border-top:1px solid rgba(255,255,255,.08); padding-top:20px; margin-top:20px; }
.admin-info { display:flex; align-items:center; gap:10px; margin-bottom:14px; }
.admin-avatar {
    width:38px; height:38px; border-radius:10px; background:var(--gold);
    color:var(--navy); display:flex; align-items:center; justify-content:center;
    font-weight:800; font-size:.9rem; flex-shrink:0;
}
.admin-info-text p     { font-size:.85rem; font-weight:700; color:white; }
.admin-info-text small { font-size:.72rem; color:rgba(255,255,255,.4); }
.logout-btn {
    width:100%; background:rgba(239,71,111,.15); color:#ef476f;
    border:1.5px solid rgba(239,71,111,.3); padding:11px; border-radius:12px;
    font-weight:700; font-family:'Syne',sans-serif; cursor:pointer; transition:all .2s; font-size:.88rem;
}
.logout-btn:hover { background:#ef476f; color:white; }

/* ── MAIN ── */
.main { flex:1; padding:28px; overflow-x:hidden; }
.topbar {
    background:white; border-radius:18px; padding:20px 28px;
    display:flex; justify-content:space-between; align-items:center;
    box-shadow:0 2px 16px rgba(0,0,0,.05); margin-bottom:28px; border:1px solid var(--border);
}
.topbar-left h1 { font-size:1.6rem; font-weight:800; color:var(--navy); }
.topbar-left p  { font-size:.82rem; color:var(--slate); margin-top:2px; font-family:'DM Mono',monospace; }
.topbar-right   { display:flex; align-items:center; gap:12px; }
.date-badge {
    background:var(--cream); color:var(--navy); padding:8px 16px; border-radius:50px;
    font-size:.8rem; font-weight:600; font-family:'DM Mono',monospace; border:1px solid var(--border);
}
.stream-badge { background:var(--navy); color:var(--gold); padding:8px 16px; border-radius:50px; font-size:.8rem; font-weight:700; }

/* ── STATS ── */
.stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; margin-bottom:28px; }
@media(max-width:900px) { .stats-grid { grid-template-columns:repeat(2,1fr); } }
.stat-card {
    background:white; border-radius:18px; padding:24px 22px; border:1px solid var(--border);
    box-shadow:0 2px 12px rgba(0,0,0,.04); position:relative; overflow:hidden; transition:transform .2s;
}
.stat-card:hover { transform:translateY(-3px); box-shadow:0 8px 28px rgba(0,0,0,.09); }
.stat-card::after {
    content:''; position:absolute; top:0; left:0; right:0; height:3px; border-radius:18px 18px 0 0;
}
.stat-card.blue::after   { background:var(--blue); }
.stat-card.green::after  { background:var(--green); }
.stat-card.gold::after   { background:var(--gold); }
.stat-card.navy::after   { background:var(--navy); }
.stat-card.red::after    { background:var(--red); }
.stat-icon  { font-size:2rem; margin-bottom:12px; }
.stat-num   { font-size:2.4rem; font-weight:800; color:var(--navy); line-height:1; }
.stat-label { font-size:.75rem; color:var(--slate); margin-top:6px; font-weight:600; text-transform:uppercase; letter-spacing:.5px; }

/* ── SECTION TITLE ── */
.section-title {
    font-size:1.1rem; font-weight:800; color:var(--navy);
    margin-bottom:16px; display:flex; align-items:center; gap:8px;
}

/* ── REQUEST BANNER ── */
.request-banner { display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px; margin-bottom:28px; }
@media(max-width:900px) { .request-banner { grid-template-columns:1fr; } }
.req-banner-card {
    background:white; border-radius:16px; padding:20px 22px;
    border:1px solid var(--border); box-shadow:0 2px 12px rgba(0,0,0,.04);
    display:flex; align-items:center; justify-content:space-between;
    text-decoration:none; color:inherit; transition:all .2s;
    position:relative; overflow:hidden;
}
.req-banner-card::before {
    content:''; position:absolute; top:0; left:0; bottom:0; width:4px;
}
.req-banner-card.leaves::before    { background:var(--gold); }
.req-banner-card.notices::before   { background:var(--blue); }
.req-banner-card.grievance::before { background:var(--red); }
.req-banner-card:hover { transform:translateY(-3px); box-shadow:0 8px 28px rgba(0,0,0,.09); }
.req-banner-left { padding-left:8px; }
.req-banner-left h4 { font-size:.95rem; font-weight:800; color:var(--navy); margin-bottom:4px; }
.req-banner-left p  { font-size:.78rem; color:var(--slate); }
.req-banner-right { display:flex; flex-direction:column; align-items:flex-end; gap:6px; }
.req-count { font-size:2rem; font-weight:800; line-height:1; }
.req-count.has-pending { color:var(--red); }
.req-count.no-pending  { color:var(--green); }
.req-label { font-size:.7rem; font-weight:700; color:var(--slate); text-transform:uppercase; letter-spacing:.5px; }
.req-arrow { font-size:.78rem; font-weight:700; color:var(--gold); margin-top:6px; }

/* ── ALERT ── */
.alert-success {
    background:#d1fae5; color:#065f46; padding:12px 20px;
    border-radius:12px; margin-bottom:18px; font-weight:600; font-size:.88rem;
    display:flex; align-items:center; gap:8px;
}

/* ── QUICK ACTIONS ── */
.actions-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; margin-bottom:28px; }
@media(max-width:1100px) { .actions-grid { grid-template-columns:repeat(2,1fr); } }
@media(max-width:560px)  { .actions-grid { grid-template-columns:1fr; } }
.action-card {
    background:white; border-radius:18px; padding:24px; border:1px solid var(--border);
    box-shadow:0 2px 12px rgba(0,0,0,.04); text-decoration:none; color:inherit;
    transition:all .2s; display:flex; flex-direction:column; gap:10px;
}
.action-card:hover { transform:translateY(-3px); box-shadow:0 10px 30px rgba(0,0,0,.1); border-color:var(--gold); }
.action-card-icon {
    width:48px; height:48px; border-radius:14px;
    display:flex; align-items:center; justify-content:center; font-size:1.4rem;
}
.action-card-icon.blue   { background:#dbeafe; }
.action-card-icon.green  { background:#d1fae5; }
.action-card-icon.gold   { background:#fef9c3; }
.action-card-icon.red    { background:#fee2e2; }
.action-card-icon.navy   { background:#e0e7ff; }
.action-card-icon.purple { background:#f3e8ff; }
.action-card-icon.teal   { background:#ccfbf1; }
.action-card h4 { font-size:.95rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
.action-card p  { font-size:.8rem; color:var(--slate); line-height:1.5; }
.action-arrow   { font-size:.8rem; font-weight:700; color:var(--gold); margin-top:4px; }
.card-pending-pill {
    background:var(--red); color:white;
    font-size:.65rem; padding:2px 8px; border-radius:50px; font-weight:800;
}

@media(max-width:900px) {
    .admin-wrap { flex-direction:column; }
    .sidebar    { width:100%; height:auto; position:relative; }
    .main       { padding:16px; }
}
</style>

@php
    $stream         = auth()->user()->stream ?? 'technical';
    $pendingLeaves  = \App\Models\TeacherLeave::where('status', 'pending')->count();
    $pendingNotices = \App\Models\TeacherNotice::where('status', 'pending')->count();
    $pendingCount   = \App\Models\Grievance::where('status', 'pending')->count();
@endphp

<div class="admin-wrap">

    {{-- ═══════════ SIDEBAR ═══════════ --}}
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
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-left"><span class="icon">📊</span> Dashboard</span>
                </a>
                <a href="{{ route('admin.students.index') }}" class="{{ request()->is('admin/students*') ? 'active' : '' }}">
                    <span class="nav-left"><span class="icon">👨‍🎓</span> Students</span>
                </a>
                <a href="{{ route('admin.teachers.index') }}" class="{{ request()->is('admin/teachers*') ? 'active' : '' }}">
                    <span class="nav-left"><span class="icon">👨‍🏫</span> Teachers</span>
                </a>
                <a href="{{ url('/results') }}" class="{{ request()->is('results*') ? 'active' : '' }}">
                    <span class="nav-left"><span class="icon">📝</span> Results</span>
                </a>
                <a href="{{ route('admin.attendance.report') }}" class="{{ request()->is('admin/attendance*') ? 'active' : '' }}">
                    <span class="nav-left"><span class="icon">📋</span> Attendance</span>
                </a>
                <a href="{{ route('admin.notices.create') }}" class="{{ request()->is('admin/notices*') ? 'active' : '' }}">
                    <span class="nav-left"><span class="icon">📢</span> Notices</span>
                </a>
                <a href="{{ route('admin.events.create') }}" class="{{ request()->is('admin/events*') ? 'active' : '' }}">
                    <span class="nav-left"><span class="icon">📅</span> Events</span>
                </a>
                <a href="{{ route('admin.gallery.index') }}" class="{{ request()->is('admin/gallery*') ? 'active' : '' }}">
                    <span class="nav-left"><span class="icon">🖼️</span> Gallery</span>
                </a>
            </nav>

            <div class="nav-label">Requests</div>
            <nav class="sidebar-nav">
                <a href="{{ route('admin.teacher.leave.index') }}" class="{{ request()->is('admin/teacher-leaves*') ? 'active' : '' }}">
                    <span class="nav-left"><span class="icon">🏖️</span> Teacher Leaves</span>
                    @if($pendingLeaves > 0)
                        <span class="pending-pill">{{ $pendingLeaves }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.teacher.notice.index') }}" class="{{ request()->is('admin/teacher-notices*') ? 'active' : '' }}">
                    <span class="nav-left"><span class="icon">📨</span> Notice Requests</span>
                    @if($pendingNotices > 0)
                        <span class="pending-pill">{{ $pendingNotices }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.grievances.index') }}" class="{{ request()->is('admin/grievances*') ? 'active' : '' }}">
                    <span class="nav-left"><span class="icon">📣</span> Grievances</span>
                    @if($pendingCount > 0)
                        <span class="pending-pill">{{ $pendingCount }}</span>
                    @endif
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <div class="admin-info">
                <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                <div class="admin-info-text">
                    <p>{{ auth()->user()->name ?? 'Admin' }}</p>
                    <small>{{ ucfirst($stream) }} Stream</small>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="logout-btn">🚪 Logout</button>
            </form>
        </div>
    </aside>

    {{-- ═══════════ MAIN ═══════════ --}}
    <main class="main">

        {{-- TOPBAR --}}
        <div class="topbar">
            <div class="topbar-left">
                <h1>Dashboard</h1>
                <p>Home › Admin Dashboard · {{ now()->format('D, d M Y') }}</p>
            </div>
            <div class="topbar-right">
                <span class="date-badge">🕐 {{ now()->format('h:i A') }}</span>
                <span class="stream-badge">{{ ucfirst($stream) }}</span>
            </div>
        </div>

        {{-- SUCCESS ALERT --}}
        @if(session('schedule_success'))
            <div class="alert-success">✅ {{ session('schedule_success') }}</div>
        @endif

        {{-- STATS --}}
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon">👨‍🎓</div>
                <div class="stat-num">{{ \App\Models\User::where('role','student')->count() }}</div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon">👨‍🏫</div>
                <div class="stat-num">{{ \App\Models\User::where('role','teacher')->count() }}</div>
                <div class="stat-label">Total Teachers</div>
            </div>
            <div class="stat-card gold">
                <div class="stat-icon">📝</div>
                <div class="stat-num">{{ \App\Models\Result::count() }}</div>
                <div class="stat-label">Result Entries</div>
            </div>
            <div class="stat-card red">
                <div class="stat-icon">📣</div>
                <div class="stat-num">{{ $pendingCount }}</div>
                <div class="stat-label">Pending Grievances</div>
            </div>
        </div>

        {{-- REQUEST BANNERS --}}
        <div class="section-title">🔔 Pending Requests</div>
        <div class="request-banner">

            <a href="{{ route('admin.teacher.leave.index') }}" class="req-banner-card leaves">
                <div class="req-banner-left">
                    <h4>🏖️ Teacher Leaves</h4>
                    <p>Review, approve or decline teacher leave applications.</p>
                    <div class="req-arrow">Manage Leaves →</div>
                </div>
                <div class="req-banner-right">
                    <span class="req-count {{ $pendingLeaves > 0 ? 'has-pending' : 'no-pending' }}">{{ $pendingLeaves }}</span>
                    <span class="req-label">Pending</span>
                </div>
            </a>

            <a href="{{ route('admin.teacher.notice.index') }}" class="req-banner-card notices">
                <div class="req-banner-left">
                    <h4>📨 Notice Requests</h4>
                    <p>Approve teacher notices to publish them live on the school notices page.</p>
                    <div class="req-arrow">Manage Notices →</div>
                </div>
                <div class="req-banner-right">
                    <span class="req-count {{ $pendingNotices > 0 ? 'has-pending' : 'no-pending' }}">{{ $pendingNotices }}</span>
                    <span class="req-label">Pending</span>
                </div>
            </a>

            <a href="{{ route('admin.grievances.index') }}" class="req-banner-card grievance">
                <div class="req-banner-left">
                    <h4>📣 Grievances</h4>
                    <p>Review and respond to grievances submitted by parents and students.</p>
                    <div class="req-arrow">View Grievances →</div>
                </div>
                <div class="req-banner-right">
                    <span class="req-count {{ $pendingCount > 0 ? 'has-pending' : 'no-pending' }}">{{ $pendingCount }}</span>
                    <span class="req-label">Pending</span>
                </div>
            </a>

        </div>

        {{-- RESULT SCHEDULER --}}
        <div class="section-title">📅 Result Publish Scheduler</div>
        <div style="background:white; border-radius:18px; border:1px solid var(--border); padding:30px; text-align:center; margin-bottom:28px;">
            <a href="{{ route('admin.result.scheduler') }}"
               style="background:var(--navy); color:var(--gold); padding:14px 32px; border-radius:10px; text-decoration:none; font-size:1rem; font-weight:700; display:inline-block;">
                📅 Open Result Scheduler
            </a>
            <p style="color:var(--slate); margin-top:12px; font-size:.85rem;">Manage publish dates, go live, or stop results per class.</p>
        </div>

        {{-- QUICK ACTIONS --}}
        <div class="section-title">⚡ Quick Actions</div>
        <div class="actions-grid">
            <a href="{{ route('admin.students.create') }}" class="action-card">
                <div class="action-card-icon teal">➕</div>
                <h4>Add Student</h4>
                <p>Register a new student with auto roll number assignment.</p>
                <div class="action-arrow">Add Student →</div>
            </a>
            <a href="{{ route('admin.students.index') }}" class="action-card">
                <div class="action-card-icon red">👨‍🎓</div>
                <h4>All Students</h4>
                <p>View, search, and manage all enrolled students.</p>
                <div class="action-arrow">View Students →</div>
            </a>
            <a href="{{ route('admin.teachers.index') }}" class="action-card">
                <div class="action-card-icon purple">👨‍🏫</div>
                <h4>Teachers</h4>
                <p>Manage teachers, reset passwords and class assignments.</p>
                <div class="action-arrow">View Teachers →</div>
            </a>
            <a href="{{ route('admin.attendance.report') }}" class="action-card">
                <div class="action-card-icon blue">📋</div>
                <h4>Attendance Report</h4>
                <p>View monthly and daily attendance records across all classes.</p>
                <div class="action-arrow">View Report →</div>
            </a>
            <a href="{{ route('admin.notices.create') }}" class="action-card">
                <div class="action-card-icon gold">📢</div>
                <h4>Post Notice</h4>
                <p>Create and publish important school notices instantly.</p>
                <div class="action-arrow">Create Notice →</div>
            </a>
            <a href="{{ route('admin.events.create') }}" class="action-card">
                <div class="action-card-icon navy">📅</div>
                <h4>Add Event</h4>
                <p>Schedule school events, holidays and important dates.</p>
                <div class="action-arrow">Add Event →</div>
            </a>
            <a href="{{ route('admin.gallery.index') }}" class="action-card">
                <div class="action-card-icon teal">🖼️</div>
                <h4>Gallery</h4>
                <p>Upload photos and videos visible on the public school gallery.</p>
                <div class="action-arrow">Manage Gallery →</div>
            </a>
            <a href="{{ route('admin.grievances.index') }}" class="action-card">
                <div class="action-card-icon red">📣</div>
                <h4>
                    Grievances
                    @if($pendingCount > 0)
                        <span class="card-pending-pill">{{ $pendingCount }}</span>
                    @endif
                </h4>
                <p>Review and respond to grievances submitted by parents and students.</p>
                <div class="action-arrow">View Grievances →</div>
            </a>
<a href="{{ route('admin.notifications.index') }}">
    <i class="fa fa-bell"></i> Popup Notifications
</a>
        </div>

    </main>
</div>

@endsection
