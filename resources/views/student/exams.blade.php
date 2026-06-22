<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Schedule | SIMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --navy:#0f1e3c; --gold:#f0a500; --cream:#fdf8f0; --slate:#4a5568; --card:#fff; --border:#e2e8f0; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:var(--cream); color:var(--navy); }
        .topbar { background:var(--navy); color:white; padding:0 32px; height:64px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:100; box-shadow:0 2px 20px rgba(15,30,60,.4); }
        .topbar-left { display:flex; align-items:center; gap:14px; }
        .topbar-logo { width:38px; height:38px; border-radius:50%; border:2px solid var(--gold); }
        .topbar-title { font-family:'Playfair Display',serif; font-size:1.2rem; }
        .topbar-badge { background:var(--gold); color:var(--navy); font-size:11px; font-weight:700; padding:3px 10px; border-radius:20px; }
        .btn { text-decoration:none; padding:8px 18px; border-radius:8px; font-size:13px; font-weight:600; color:white; border:1.5px solid rgba(255,255,255,.3); transition:.2s; }
        .btn:hover { background:rgba(255,255,255,.1); }
        .container { max-width:900px; margin:auto; padding:36px 24px; }
        .hero { background:linear-gradient(135deg,var(--navy),#1a3a6b); color:white; border-radius:20px; padding:36px 40px; margin-bottom:28px; }
        .hero h1 { font-family:'Playfair Display',serif; font-size:2rem; margin-bottom:8px; }
        .hero p { opacity:.75; font-size:.95rem; }
        .back-link { display:inline-block; margin-bottom:20px; color:var(--slate); text-decoration:none; font-size:14px; }
        .filter-bar { background:white; border-radius:14px; padding:18px 22px; border:1px solid var(--border); margin-bottom:24px; display:flex; gap:14px; flex-wrap:wrap; align-items:flex-end; }
        .filter-group { display:flex; flex-direction:column; gap:6px; }
        .filter-group label { font-size:12px; font-weight:600; color:var(--slate); text-transform:uppercase; }
        .filter-group select { padding:9px 14px; border:1px solid var(--border); border-radius:8px; font-size:14px; font-family:'DM Sans',sans-serif; background:#f7fafc; }
        .exam-card { background:white; border-radius:16px; padding:24px; border:1px solid var(--border); margin-bottom:16px; display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:14px; transition:.2s; }
        .exam-card:hover { border-color:var(--gold); }
        .exam-title { font-size:18px; font-weight:600; color:var(--navy); }
        .exam-subject { font-size:14px; color:var(--slate); margin-top:3px; }
        .exam-meta { display:flex; gap:16px; font-size:13px; color:var(--slate); flex-wrap:wrap; margin-top:10px; }
        .exam-notes { font-size:13px; color:var(--slate); margin-top:8px; background:#f7fafc; padding:10px 14px; border-radius:8px; }
        .countdown { padding:8px 18px; border-radius:20px; font-size:13px; font-weight:700; white-space:nowrap; }
        .soon     { background:#fee2e2; color:#991b1b; }
        .upcoming { background:#fef9c3; color:#854d0e; }
        .future   { background:#dcfce7; color:#166534; }
        .passed   { background:#f1f5f9; color:#64748b; }
        .tag { padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600; background:#ebf8ff; color:#2b6cb0; }
        .empty { text-align:center; padding:60px; background:white; border-radius:16px; border:1px solid var(--border); }
        .empty p { color:var(--slate); margin-top:10px; }
        @media(max-width:600px) { .topbar{padding:0 16px;} .container{padding:20px 16px;} .hero{padding:28px 24px;} .hero h1{font-size:1.5rem;} }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-left">
        <img src="https://www.saraswatidamak.edu.np/assets/icons/logo_for_navbar.png" class="topbar-logo">
        <span class="topbar-title">Saraswati Secondary School</span>
    </div>
    <div style="display:flex;align-items:center;gap:12px;">
        <span class="topbar-badge">STUDENT</span>
        <a href="{{ route('student.dashboard') }}" class="btn">Dashboard</a>
    </div>
</div>

<div class="container">
    <a href="{{ route('student.dashboard') }}" class="back-link">← Back to Dashboard</a>

    <div class="hero">
        <h1>Exam Schedule</h1>
        <p>Upcoming examinations, dates, timings and rooms.</p>
    </div>

    <div class="filter-bar">
        <div class="filter-group">
            <label>Class</label>
            <select id="classFilter">
                <option value="">All Classes</option>
                @foreach(['Nursery','LKG','UKG','1','2','3','4','5','6','7','8','9','10','11','12'] as $c)
                    <option value="{{ $c }}" {{ $class == $c ? 'selected' : '' }}>
                        {{ is_numeric($c) ? 'Class '.$c : $c }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Stream</label>
            <select id="streamFilter">
                <option value="">All Streams</option>
                <option value="General"  {{ $stream == 'General'  ? 'selected' : '' }}>General</option>
                <option value="Technical" {{ $stream == 'Technical' ? 'selected' : '' }}>Technical</option>
            </select>
        </div>
        <button onclick="applyFilter()" style="padding:9px 20px;background:var(--navy);color:white;border:none;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;">Filter</button>
    </div>

    @if($exams->isEmpty())
        <div class="empty">
            <div style="font-size:48px;">✏️</div>
            <p>No upcoming exams found. Check back later.</p>
        </div>
    @else
        @foreach($exams as $exam)
        @php
            $d = $exam->days_left;
            $countdownClass = $d < 0 ? 'passed' : ($d <= 3 ? 'soon' : ($d <= 7 ? 'upcoming' : 'future'));
            $countdownText  = $d < 0 ? 'Passed' : ($d == 0 ? 'Today!' : ($d == 1 ? 'Tomorrow!' : "In $d days"));
        @endphp
        <div class="exam-card">
            <div style="flex:1;">
                <div class="exam-title">{{ $exam->title }}</div>
                <div class="exam-subject">{{ $exam->subject }}</div>
                <div class="exam-meta">
                    <span>📅 {{ \Carbon\Carbon::parse($exam->exam_date)->format('l, M d Y') }}</span>
                    <span>🕐 {{ $exam->start_time }} – {{ $exam->end_time }}</span>
                    <span>🏫 {{ is_numeric($exam->class) ? 'Class '.$exam->class : $exam->class }}</span>
                    @if($exam->room)<span>📍 {{ $exam->room }}</span>@endif
                </div>
                @if($exam->notes)
                    <div class="exam-notes">📋 {{ $exam->notes }}</div>
                @endif
            </div>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px;">
                @if($exam->stream)<span class="tag">{{ $exam->stream }}</span>@endif
                <span class="countdown {{ $countdownClass }}">{{ $countdownText }}</span>
            </div>
        </div>
        @endforeach
    @endif
</div>

<script>
function applyFilter() {
    const c = document.getElementById('classFilter').value;
    const s = document.getElementById('streamFilter').value;
    window.location.href = '{{ route("student.exams") }}?class=' + c + '&stream=' + s;
}
</script>
</body>
</html>
