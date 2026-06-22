<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Timetable | SIMS</title>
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
        .btn { text-decoration:none; padding:8px 18px; border-radius:8px; font-size:13px; font-weight:600; transition:.2s; color:white; border:1.5px solid rgba(255,255,255,.3); }
        .btn:hover { background:rgba(255,255,255,.1); }
        .container { max-width:900px; margin:auto; padding:36px 24px; }
        .hero { background:linear-gradient(135deg,var(--navy),#1a3a6b); color:white; border-radius:20px; padding:36px 40px; margin-bottom:28px; }
        .hero h1 { font-family:'Playfair Display',serif; font-size:2rem; margin-bottom:8px; }
        .hero p { opacity:.75; font-size:.95rem; }
        .back-link { display:inline-block; margin-bottom:20px; color:var(--slate); text-decoration:none; font-size:14px; }
        .back-link:hover { color:var(--navy); }
        .filter-bar { background:white; border-radius:14px; padding:18px 22px; border:1px solid var(--border); margin-bottom:24px; display:flex; gap:14px; flex-wrap:wrap; align-items:flex-end; }
        .filter-group { display:flex; flex-direction:column; gap:6px; }
        .filter-group label { font-size:12px; font-weight:600; color:var(--slate); text-transform:uppercase; }
        .filter-group select { padding:9px 14px; border:1px solid var(--border); border-radius:8px; font-size:14px; font-family:'DM Sans',sans-serif; background:#f7fafc; }
        .day-block { margin-bottom:22px; }
        .day-header { font-size:15px; font-weight:700; color:var(--navy); padding:10px 18px; background:white; border-radius:10px 10px 0 0; border:1px solid var(--border); border-bottom:2px solid var(--gold); }
        .period-row { background:white; padding:16px 20px; border:1px solid var(--border); border-top:none; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; }
        .period-row:last-child { border-radius:0 0 12px 12px; }
        .period-subject { font-size:16px; font-weight:600; color:var(--navy); }
        .period-meta { display:flex; gap:16px; font-size:13px; color:var(--slate); margin-top:4px; flex-wrap:wrap; }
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
        <h1>Class Timetable</h1>
        <p>Your weekly class schedule and period timings.</p>
    </div>

    <div class="filter-bar">
        <div class="filter-group">
            <label>Class</label>
            <select onchange="this.form && this.form.submit()" id="classFilter">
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

    @if($timetables->isEmpty())
        <div class="empty">
            <div style="font-size:48px;">🗓️</div>
            <p>No timetable entries found. Try selecting a different class or stream.</p>
        </div>
    @else
        @foreach($days as $day)
            @if(isset($timetables[$day]) && $timetables[$day]->count())
            <div class="day-block">
                <div class="day-header">{{ $day }}</div>
                @foreach($timetables[$day]->sortBy('start_time') as $period)
                <div class="period-row">
                    <div>
                        <div class="period-subject">{{ $period->subject }}</div>
                        <div class="period-meta">
                            <span>🕐 {{ $period->start_time }} – {{ $period->end_time }}</span>
                            <span>🏫 {{ is_numeric($period->class) ? 'Class '.$period->class : $period->class }}</span>
                            @if($period->room)<span>📍 {{ $period->room }}</span>@endif
                        </div>
                    </div>
                    @if($period->stream)
                        <span class="tag">{{ $period->stream }}</span>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        @endforeach
    @endif
</div>

<script>
function applyFilter() {
    const c = document.getElementById('classFilter').value;
    const s = document.getElementById('streamFilter').value;
    window.location.href = '{{ route("student.timetable") }}?class=' + c + '&stream=' + s;
}
</script>
</body>
</html>
