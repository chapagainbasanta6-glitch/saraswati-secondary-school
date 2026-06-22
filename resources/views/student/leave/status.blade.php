<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Status | SIMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:#0f1e3c; --gold:#f0a500; --cream:#f8f9fc;
            --white:#fff; --text:#2d3748; --muted:#718096; --border:#e2e8f0;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:var(--cream); color:var(--text); }
        .topbar { height:70px; background:var(--navy); display:flex; justify-content:space-between; align-items:center; padding:0 30px; color:white; }
        .brand { display:flex; align-items:center; gap:14px; }
        .brand img { width:42px; height:42px; border-radius:50%; border:2px solid var(--gold); object-fit:cover; }
        .brand h2 { font-size:20px; font-family:'Playfair Display',serif; }
        .badge { background:var(--gold); color:var(--navy); padding:6px 12px; border-radius:30px; font-size:12px; font-weight:700; }
        .btn { text-decoration:none; padding:10px 16px; border-radius:8px; font-size:14px; font-weight:600; transition:.3s; }
        .btn-light { background:white; color:var(--navy); }
        .container { max-width:900px; margin:auto; padding:30px; }
        .hero { background:linear-gradient(135deg,#0f1e3c,#1f4d8f); color:white; padding:35px; border-radius:18px; margin-bottom:25px; }
        .hero h1 { font-size:30px; margin-bottom:8px; font-family:'Playfair Display',serif; }
        .hero p { color:#d6e2ff; }
        .back-link { display:inline-block; margin-bottom:20px; color:var(--muted); text-decoration:none; font-size:14px; }
        .nav-tabs { display:flex; gap:10px; margin-bottom:25px; }
        .nav-tab { padding:10px 20px; border-radius:8px; font-size:14px; font-weight:600; text-decoration:none; color:var(--muted); background:white; border:1px solid var(--border); transition:.3s; }
        .nav-tab.active { background:var(--navy); color:white; border-color:var(--navy); }

        .leave-card { background:white; border-radius:14px; padding:24px; border:1px solid var(--border); margin-bottom:16px; transition:.3s; }
        .leave-card:hover { border-color:var(--gold); }
        .leave-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:14px; }
        .leave-name { font-size:17px; font-weight:600; color:var(--navy); }
        .leave-date { font-size:13px; color:var(--muted); margin-top:3px; }

        .status-badge { padding:6px 14px; border-radius:20px; font-size:12px; font-weight:700; }
        .status-pending  { background:#fef9c3; color:#854d0e; }
        .status-approved { background:#dcfce7; color:#166534; }
        .status-rejected { background:#fee2e2; color:#991b1b; }

        .leave-meta { display:flex; gap:20px; flex-wrap:wrap; margin-bottom:12px; }
        .meta-item { font-size:13px; color:var(--muted); }
        .meta-item strong { color:var(--text); }

        .leave-reason { font-size:14px; color:var(--muted); line-height:1.6; background:#f7fafc; padding:12px 14px; border-radius:8px; }
        .teacher-note { font-size:13px; color:#991b1b; background:#fee2e2; padding:10px 14px; border-radius:8px; margin-top:10px; }

        .empty { text-align:center; padding:60px; background:white; border-radius:16px; border:1px solid var(--border); }
        .empty p { color:var(--muted); margin-top:10px; }

        .alert-success { background:#f0fff4; border:1px solid #9ae6b4; color:#276749; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-size:14px; }

        @media(max-width:768px) { .topbar{padding:0 15px;} .brand h2{font-size:16px;} .container{padding:20px;} .leave-header{flex-direction:column;gap:10px;} }
    </style>
</head>
<body>

<div class="topbar">
    <div class="brand">
        <img src="https://www.saraswatidamak.edu.np/assets/icons/logo_for_navbar.png">
        <h2>Saraswati Secondary School</h2>
    </div>
    <div style="display:flex;align-items:center;gap:15px;">
        <span class="badge">STUDENT</span>
        <a href="{{ route('student.dashboard') }}" class="btn btn-light">Dashboard</a>
    </div>
</div>

<div class="container">

    <a href="{{ route('student.dashboard') }}" class="back-link">← Back to Dashboard</a>

    <div class="hero">
        <h1>My Leave Status</h1>
        <p>Track the status of your submitted leave requests.</p>
    </div>

    <div class="nav-tabs">
        <a href="{{ route('student.leave') }}"        class="nav-tab">Apply for Leave</a>
        <a href="{{ route('student.leave.status') }}" class="nav-tab active">My Leave Status</a>
    </div>

    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif

    @if($leaves->isEmpty())
        <div class="empty">
            <div style="font-size:48px;">📋</div>
            <p>No leave requests submitted yet.</p>
            <a href="{{ route('student.leave') }}" style="display:inline-block;margin-top:16px;color:var(--gold);font-weight:600;">Apply for Leave →</a>
        </div>
    @else
        @foreach($leaves as $leave)
        <div class="leave-card">
            <div class="leave-header">
                <div>
                    <div class="leave-name">{{ $leave->student_name }}</div>
                    <div class="leave-date">Submitted: {{ $leave->created_at->format('M d, Y') }}</div>
                </div>
                <span class="status-badge status-{{ $leave->status }}">
                    {{ ucfirst($leave->status) }}
                </span>
            </div>

            <div class="leave-meta">
                <div class="meta-item">
                    <strong>Class:</strong>
                    {{ is_numeric($leave->class) ? 'Class '.$leave->class : $leave->class }}
                </div>
                @if($leave->stream)
                <div class="meta-item"><strong>Stream:</strong> {{ $leave->stream }}</div>
                @endif
                <div class="meta-item"><strong>From:</strong> {{ \Carbon\Carbon::parse($leave->from_date)->format('M d, Y') }}</div>
                <div class="meta-item"><strong>To:</strong> {{ \Carbon\Carbon::parse($leave->to_date)->format('M d, Y') }}</div>
                <div class="meta-item">
                    <strong>Days:</strong>
                    {{ \Carbon\Carbon::parse($leave->from_date)->diffInDays(\Carbon\Carbon::parse($leave->to_date)) + 1 }}
                </div>
            </div>

            <div class="leave-reason">{{ $leave->reason }}</div>

            @if($leave->teacher_note)
                <div class="teacher-note">📝 Teacher's note: {{ $leave->teacher_note }}</div>
            @endif
        </div>
        @endforeach

        <div style="margin-top:20px;">{{ $leaves->links() }}</div>
    @endif

</div>

</body>
</html>
