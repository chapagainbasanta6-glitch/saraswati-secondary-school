<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard – SIMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#0f1e3c; --gold:#f0a500; --cream:#fdf8f0; --slate:#4a5568; --card:#fff; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:var(--cream); color:var(--navy); min-height:100vh; }

        .topbar { background:var(--navy); color:white; padding:0 32px; height:64px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:100; box-shadow:0 2px 20px rgba(15,30,60,.4); }
        .topbar-left { display:flex; align-items:center; gap:14px; }
        .topbar-logo { width:38px; height:38px; border-radius:50%; border:2px solid var(--gold); }
        .topbar-title { font-family:'Playfair Display',serif; font-size:1.2rem; }
        .topbar-right { display:flex; align-items:center; gap:12px; }
        .topbar-badge { background:var(--gold); color:var(--navy); font-size:11px; font-weight:700; padding:3px 10px; border-radius:20px; }
        .nav-btn { padding:8px 18px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; transition:.2s; background:none; cursor:pointer; font-family:'DM Sans',sans-serif; }
        .nav-btn-ghost { color:white; border:1.5px solid rgba(255,255,255,.3); }
        .nav-btn-ghost:hover { background:rgba(255,255,255,.1); }

        .main { max-width:900px; margin:0 auto; padding:40px 24px; }

        .welcome { background:linear-gradient(135deg,var(--navy),#1a3a6b); color:white; border-radius:20px; padding:36px 40px; margin-bottom:32px; position:relative; overflow:hidden; }
        .welcome::after { content:''; position:absolute; right:-30px; top:-30px; width:200px; height:200px; background:var(--gold); opacity:.07; border-radius:50%; }
        .welcome-greeting { font-size:.9rem; opacity:.7; margin-bottom:6px; letter-spacing:.5px; text-transform:uppercase; }
        .welcome-name { font-family:'Playfair Display',serif; font-size:2.2rem; margin-bottom:10px; }
        .welcome-info { display:flex; gap:14px; flex-wrap:wrap; }
        .info-pill { background:rgba(255,255,255,.12); padding:5px 14px; border-radius:20px; font-size:.82rem; font-weight:500; }

        .section-label { font-size:13px; font-weight:700; color:var(--slate); text-transform:uppercase; letter-spacing:1px; margin-bottom:14px; margin-top:28px; border-left:3px solid var(--gold); padding-left:10px; }

        .cards { display:grid; grid-template-columns:1fr 1fr; gap:20px; }

        .action-card { background:var(--card); border-radius:18px; padding:28px; border:1px solid rgba(15,30,60,.08); box-shadow:0 2px 16px rgba(0,0,0,.04); text-decoration:none; color:inherit; transition:.25s; display:block; }
        .action-card:hover { transform:translateY(-3px); box-shadow:0 10px 30px rgba(15,30,60,.12); border-color:var(--gold); }
        .action-icon { font-size:2.4rem; margin-bottom:14px; }
        .action-title { font-family:'Playfair Display',serif; font-size:1.15rem; margin-bottom:8px; }
        .action-desc { font-size:.87rem; color:var(--slate); line-height:1.6; }
        .action-arrow { display:inline-block; margin-top:16px; font-size:.85rem; font-weight:700; color:var(--gold); }

        .logout-row { text-align:center; margin-top:36px; }
        .logout-link { font-size:.87rem; color:var(--slate); text-decoration:none; padding:8px 20px; border:1.5px solid rgba(15,30,60,.15); border-radius:8px; transition:.2s; }
        .logout-link:hover { background:rgba(15,30,60,.05); }

        @media(max-width:580px) {
            .cards { grid-template-columns:1fr; }
            .topbar { padding:0 16px; }
            .topbar-title { font-size:1rem; }
            .main { padding:24px 16px; }
            .welcome { padding:28px 24px; }
            .welcome-name { font-size:1.7rem; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-left">
        <img src="https://www.saraswatidamak.edu.np/assets/icons/logo_for_navbar.png" class="topbar-logo" alt="Logo">
        <span class="topbar-title">Saraswati Secondary School</span>
    </div>
    <div class="topbar-right">
        <span class="topbar-badge">STUDENT</span>
        <form method="POST" action="{{ route('student.logout') }}" style="display:inline">
            @csrf
            <button type="submit" class="nav-btn nav-btn-ghost">Sign Out</button>
        </form>
    </div>
</div>

<div class="main">

    <div class="welcome">
        <div class="welcome-greeting">Welcome back</div>
        <div class="welcome-name">{{ $studentName }}</div>
        <div class="welcome-info">
            <span class="info-pill">📚 Class {{ $class }}</span>
            <span class="info-pill">🔖 {{ ucfirst($stream) }} Stream</span>
            <span class="info-pill">🏫 Saraswati Secondary School</span>
        </div>
    </div>

    <div class="section-label">Academics</div>
    <div class="cards">

        <a href="{{ route('student.homework') }}" class="action-card">
            <div class="action-icon">📖</div>
            <div class="action-title">My Homework</div>
            <div class="action-desc">View all homework assignments posted by your teachers.</div>
            <div class="action-arrow">View Homework →</div>
        </a>

        {{-- MARKSHEET LINK — uses logged-in student's own data --}}
        <a href="{{ route('student.result') }}" class="action-card">
    <div class="action-icon">📊</div>
    <div class="action-title">My Marksheet</div>
    <div class="action-desc">View and print your grade sheet with subject-wise results.</div>
    <div class="action-arrow">View Marksheet →</div>
</a>

        <a href="{{ route('student.materials') }}" class="action-card">
            <div class="action-icon">📂</div>
            <div class="action-title">Study Materials</div>
            <div class="action-desc">Download notes, PDFs, practical files and question banks.</div>
            <div class="action-arrow">Open Materials →</div>
        </a>

        <a href="{{ route('student.timetable') }}" class="action-card">
            <div class="action-icon">🗓️</div>
            <div class="action-title">Timetable</div>
            <div class="action-desc">View your weekly class schedule and period timings.</div>
            <div class="action-arrow">View Timetable →</div>
        </a>

        <a href="{{ route('student.exams') }}" class="action-card">
            <div class="action-icon">✏️</div>
            <div class="action-title">Exam Schedule</div>
            <div class="action-desc">Check upcoming exam dates, subjects, rooms and timings.</div>
            <div class="action-arrow">View Exams →</div>
        </a>

    </div>

    <div class="section-label">Student Services</div>
    <div class="cards">

        <a href="{{ route('student.leave') }}" class="action-card">
            <div class="action-icon">📝</div>
            <div class="action-title">Leave Application</div>
            <div class="action-desc">Apply for leave and track approval status from teachers.</div>
            <div class="action-arrow">Apply Leave →</div>
        </a>

        <a href="{{ route('student.announcements') }}" class="action-card">
            <div class="action-icon">📢</div>
            <div class="action-title">Announcements</div>
            <div class="action-desc">Read important notices and updates from your teachers.</div>
            <div class="action-arrow">View Announcements →</div>
        </a>

    </div>

    <div class="logout-row">
        <a href="{{ route('sims.dashboard') }}" class="logout-link">← Back to Portal</a>
    </div>

</div>

</body>
</html>
