<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Schedule | SIMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#0f1e3c; --gold:#f0a500; --cream:#f8f9fc; --white:#fff; --text:#2d3748; --muted:#718096; --border:#e2e8f0; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:var(--cream); color:var(--text); }
        .topbar { height:70px; background:var(--navy); display:flex; justify-content:space-between; align-items:center; padding:0 30px; color:white; }
        .brand { display:flex; align-items:center; gap:14px; }
        .brand img { width:42px; height:42px; border-radius:50%; border:2px solid var(--gold); object-fit:cover; }
        .brand h2 { font-size:20px; font-family:'Playfair Display',serif; }
        .badge { background:var(--gold); color:var(--navy); padding:6px 12px; border-radius:30px; font-size:12px; font-weight:700; }
        .btn { text-decoration:none; padding:10px 16px; border-radius:8px; font-size:14px; font-weight:600; transition:.3s; }
        .btn-light { background:white; color:var(--navy); }
        .btn-gold { background:var(--gold); color:var(--navy); }
        .btn-danger { background:#e53e3e; color:white; border:none; cursor:pointer; font-family:'DM Sans',sans-serif; }
        .container { max-width:1000px; margin:auto; padding:30px; }
        .hero { background:linear-gradient(135deg,#0f1e3c,#1f4d8f); color:white; padding:35px; border-radius:18px; margin-bottom:25px; }
        .hero h1 { font-size:30px; font-family:'Playfair Display',serif; margin-bottom:8px; }
        .hero p { color:#d6e2ff; }
        .back-link { display:inline-block; margin-bottom:20px; color:var(--muted); text-decoration:none; font-size:14px; }
        .top-bar { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
        .exam-card { background:white; border-radius:14px; padding:22px 24px; border:1px solid var(--border); margin-bottom:14px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; transition:.3s; }
        .exam-card:hover { border-color:var(--gold); }
        .exam-title { font-size:17px; font-weight:600; color:var(--navy); }
        .exam-subject { font-size:14px; color:var(--muted); margin-top:3px; }
        .exam-meta { display:flex; gap:16px; font-size:13px; color:var(--muted); flex-wrap:wrap; margin-top:8px; }
        .countdown { padding:8px 16px; border-radius:20px; font-size:13px; font-weight:700; }
        .countdown.soon { background:#fee2e2; color:#991b1b; }
        .countdown.upcoming { background:#fef9c3; color:#854d0e; }
        .countdown.future { background:#dcfce7; color:#166534; }
        .tag { padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600; background:#ebf8ff; color:#2b6cb0; }
        .btn-del { padding:7px 14px; background:#fee2e2; color:#991b1b; border:none; border-radius:7px; font-size:13px; font-weight:600; cursor:pointer; font-family:'DM Sans',sans-serif; }
        .empty { text-align:center; padding:60px; background:white; border-radius:16px; border:1px solid var(--border); }
        .alert-success { background:#f0fff4; border:1px solid #9ae6b4; color:#276749; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-size:14px; }
        @media(max-width:768px) { .topbar{padding:0 15px;} .container{padding:20px;} }
    </style>
</head>
<body>
<div class="topbar">
    <div class="brand">
        <img src="https://www.saraswatidamak.edu.np/assets/icons/logo_for_navbar.png">
        <h2>Saraswati Secondary School</h2>
    </div>
    <div style="display:flex;align-items:center;gap:15px;">
        <span class="badge">TEACHER</span>
        <a href="{{ route('teacher.dashboard') }}" class="btn btn-light">Dashboard</a>
        <form method="POST" action="{{ route('teacher.logout') }}" style="display:inline;">
            @csrf <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>
</div>
<div class="container">
    <a href="{{ route('teacher.dashboard') }}" class="back-link">← Back to Dashboard</a>
    <div class="hero">
        <h1>Exam Schedule</h1>
        <p>Manage upcoming examinations for your students.</p>
    </div>
    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif
    <div class="top-bar">
        <span style="color:var(--muted);font-size:14px;">{{ $exams->count() }} exam(s) scheduled</span>
        <a href="{{ route('teacher.exams.create') }}" class="btn btn-gold">+ Schedule Exam</a>
    </div>
    @if($exams->isEmpty())
        <div class="empty">
            <div style="font-size:48px;">📝</div>
            <p style="color:var(--muted);margin-top:10px;">No exams scheduled yet. <a href="{{ route('teacher.exams.create') }}" style="color:var(--gold);">Schedule one →</a></p>
        </div>
    @else
        @foreach($exams as $exam)
        @php
            $daysLeft = \Carbon\Carbon::today()->diffInDays(\Carbon\Carbon::parse($exam->exam_date), false);
            $countdownClass = $daysLeft <= 3 ? 'soon' : ($daysLeft <= 7 ? 'upcoming' : 'future');
            $countdownText = $daysLeft < 0 ? 'Passed' : ($daysLeft == 0 ? 'Today!' : "In $daysLeft days");
        @endphp
        <div class="exam-card">
            <div>
                <div class="exam-title">{{ $exam->title }}</div>
                <div class="exam-subject">{{ $exam->subject }}</div>
                <div class="exam-meta">
                    <span>📅 {{ \Carbon\Carbon::parse($exam->exam_date)->format('M d, Y') }}</span>
                    <span>🕐 {{ $exam->start_time }} – {{ $exam->end_time }}</span>
                    <span>🏫 {{ is_numeric($exam->class) ? 'Class '.$exam->class : $exam->class }}</span>
                    @if($exam->room) <span>📍 {{ $exam->room }}</span> @endif
                </div>
                @if($exam->notes)
                    <div style="font-size:13px;color:var(--muted);margin-top:6px;">📋 {{ $exam->notes }}</div>
                @endif
            </div>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:10px;">
                @if($exam->stream) <span class="tag">{{ $exam->stream }}</span> @endif
                <span class="countdown {{ $countdownClass }}">{{ $countdownText }}</span>
                <form method="POST" action="{{ route('teacher.exams.destroy', $exam->id) }}" onsubmit="return confirm('Delete this exam?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-del">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    @endif
</div>
</body>
</html>
