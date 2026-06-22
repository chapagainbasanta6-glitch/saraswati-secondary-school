<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Requests | SIMS</title>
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
        .btn-danger { background:#e53e3e; color:white; border:none; cursor:pointer; font-family:'DM Sans',sans-serif; }
        .btn-danger:hover { background:#c53030; }

        .container { max-width:1100px; margin:auto; padding:30px; }

        .hero { background:linear-gradient(135deg,#0f1e3c,#1f4d8f); color:white; padding:35px; border-radius:18px; margin-bottom:25px; }
        .hero h1 { font-size:30px; margin-bottom:8px; font-family:'Playfair Display',serif; }
        .hero p { color:#d6e2ff; }

        .back-link { display:inline-block; margin-bottom:20px; color:var(--muted); text-decoration:none; font-size:14px; }
        .back-link:hover { color:var(--navy); }

        .stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:16px; margin-bottom:25px; }
        .stat-card { background:white; border-radius:12px; padding:20px; text-align:center; border:1px solid var(--border); }
        .stat-number { font-size:28px; font-weight:700; }
        .stat-number.pending  { color:#d97706; }
        .stat-number.approved { color:#16a34a; }
        .stat-number.rejected { color:#dc2626; }
        .stat-label { font-size:13px; color:var(--muted); margin-top:4px; }

        .filter-bar {
            background:white; border-radius:12px; padding:16px 20px;
            border:1px solid var(--border); margin-bottom:20px;
            display:flex; gap:12px; align-items:center; flex-wrap:wrap;
        }
        .filter-bar select {
            padding:8px 12px; border:1px solid var(--border); border-radius:8px;
            font-size:14px; font-family:'DM Sans',sans-serif; background:#f7fafc;
        }
        .filter-bar label { font-size:13px; color:var(--muted); font-weight:600; }

        .leave-card {
            background:white; border-radius:14px; padding:24px;
            border:1px solid var(--border); margin-bottom:16px; transition:.3s;
        }
        .leave-card:hover { border-color:var(--gold); }
        .leave-card.pending  { border-left:4px solid #f59e0b; }
        .leave-card.approved { border-left:4px solid #16a34a; }
        .leave-card.rejected { border-left:4px solid #dc2626; }

        .leave-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:14px; }
        .student-name { font-size:18px; font-weight:600; color:var(--navy); }
        .submitted-at { font-size:13px; color:var(--muted); margin-top:3px; }

        .status-badge { padding:6px 14px; border-radius:20px; font-size:12px; font-weight:700; }
        .status-pending  { background:#fef9c3; color:#854d0e; }
        .status-approved { background:#dcfce7; color:#166534; }
        .status-rejected { background:#fee2e2; color:#991b1b; }

        .leave-meta { display:flex; gap:20px; flex-wrap:wrap; margin-bottom:14px; }
        .meta-item { font-size:13px; color:var(--muted); }
        .meta-item strong { color:var(--text); }

        .leave-reason {
            font-size:14px; color:var(--muted); line-height:1.6;
            background:#f7fafc; padding:12px 14px; border-radius:8px; margin-bottom:14px;
        }

        .actions { display:flex; gap:10px; flex-wrap:wrap; align-items:center; }

        .btn-approve {
            padding:9px 18px; background:#16a34a; color:white;
            border:none; border-radius:8px; font-size:14px; font-weight:600;
            font-family:'DM Sans',sans-serif; cursor:pointer; transition:.3s;
        }
        .btn-approve:hover { background:#15803d; }

        .btn-reject {
            padding:9px 18px; background:#dc2626; color:white;
            border:none; border-radius:8px; font-size:14px; font-weight:600;
            font-family:'DM Sans',sans-serif; cursor:pointer; transition:.3s;
        }
        .btn-reject:hover { background:#b91c1c; }

        .note-input {
            flex:1; min-width:200px; padding:9px 12px;
            border:1px solid var(--border); border-radius:8px;
            font-size:14px; font-family:'DM Sans',sans-serif; background:#f7fafc;
        }
        .note-input:focus { outline:none; border-color:var(--gold); background:white; }

        .teacher-note { font-size:13px; color:#991b1b; background:#fee2e2; padding:10px 14px; border-radius:8px; margin-top:8px; }
        .approved-note { font-size:13px; color:#166534; background:#dcfce7; padding:10px 14px; border-radius:8px; margin-top:8px; }

        .empty { text-align:center; padding:60px; background:white; border-radius:16px; border:1px solid var(--border); }
        .empty p { color:var(--muted); margin-top:10px; }

        .alert-success { background:#f0fff4; border:1px solid #9ae6b4; color:#276749; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-size:14px; }

        @media(max-width:768px) {
            .topbar { padding:0 15px; }
            .brand h2 { font-size:16px; }
            .container { padding:20px; }
            .leave-header { flex-direction:column; gap:10px; }
            .actions { flex-direction:column; }
            .note-input { width:100%; }
        }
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
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>
</div>

<div class="container">

    <a href="{{ route('teacher.dashboard') }}" class="back-link">← Back to Dashboard</a>

    <div class="hero">
        <h1>Leave Requests</h1>
        <p>Review and manage student leave applications.</p>
    </div>

    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif

    {{-- Stats --}}
    <div class="stats">
        <div class="stat-card">
            <div class="stat-number pending">{{ $leaves->where('status','pending')->count() }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-number approved">{{ $leaves->where('status','approved')->count() }}</div>
            <div class="stat-label">Approved</div>
        </div>
        <div class="stat-card">
            <div class="stat-number rejected">{{ $leaves->where('status','rejected')->count() }}</div>
            <div class="stat-label">Rejected</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" style="color:var(--navy);">{{ $leaves->total() }}</div>
            <div class="stat-label">Total</div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="filter-bar">
        <label>Filter:</label>
        <select onchange="filterLeaves(this.value)">
            <option value="all">All Requests</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>

    {{-- Leave Cards --}}
    @if($leaves->isEmpty())
        <div class="empty">
            <div style="font-size:48px;">📋</div>
            <p>No leave requests submitted yet.</p>
        </div>
    @else
        <div id="leaves-container">
        @foreach($leaves as $leave)
        <div class="leave-card {{ $leave->status }}" data-status="{{ $leave->status }}">

            <div class="leave-header">
                <div>
                    <div class="student-name">{{ $leave->student_name }}</div>
                    <div class="submitted-at">Submitted: {{ $leave->created_at->format('M d, Y • h:i A') }}</div>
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
                <div class="meta-item">
                    <strong>From:</strong>
                    {{ \Carbon\Carbon::parse($leave->from_date)->format('M d, Y') }}
                </div>
                <div class="meta-item">
                    <strong>To:</strong>
                    {{ \Carbon\Carbon::parse($leave->to_date)->format('M d, Y') }}
                </div>
                <div class="meta-item">
                    <strong>Days:</strong>
                    {{ \Carbon\Carbon::parse($leave->from_date)->diffInDays(\Carbon\Carbon::parse($leave->to_date)) + 1 }}
                </div>
            </div>

            <div class="leave-reason">
                <strong style="color:var(--text);display:block;margin-bottom:4px;">Reason:</strong>
                {{ $leave->reason }}
            </div>

            @if($leave->teacher_note)
                <div class="{{ $leave->status === 'approved' ? 'approved-note' : 'teacher-note' }}">
                    📝 Note: {{ $leave->teacher_note }}
                </div>
            @endif

            {{-- Action buttons only for pending --}}
            @if($leave->status === 'pending')
            <div class="actions" style="margin-top:14px;">

                {{-- Approve --}}
                <form method="POST" action="{{ route('teacher.leave.approve', $leave->id) }}" style="display:contents;">
                    @csrf
                    <button type="submit" class="btn-approve">✓ Approve</button>
                </form>

                {{-- Reject with note --}}
                <form method="POST" action="{{ route('teacher.leave.reject', $leave->id) }}" style="display:contents;">
                    @csrf
                    <input type="text" name="note" class="note-input" placeholder="Rejection reason (optional)">
                    <button type="submit" class="btn-reject">✕ Reject</button>
                </form>

            </div>
            @endif

        </div>
        @endforeach
        </div>

        <div style="margin-top:20px;">{{ $leaves->links() }}</div>
    @endif

</div>

<script>
function filterLeaves(status) {
    document.querySelectorAll('.leave-card').forEach(card => {
        card.style.display = (status === 'all' || card.dataset.status === status)
            ? 'block' : 'none';
    });
}
</script>

</body>
</html>
