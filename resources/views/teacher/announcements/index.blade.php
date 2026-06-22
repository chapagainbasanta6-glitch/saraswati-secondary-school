<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements | SIMS</title>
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
        .container { max-width:900px; margin:auto; padding:30px; }
        .hero { background:linear-gradient(135deg,#0f1e3c,#1f4d8f); color:white; padding:35px; border-radius:18px; margin-bottom:25px; }
        .hero h1 { font-size:30px; font-family:'Playfair Display',serif; margin-bottom:8px; }
        .hero p { color:#d6e2ff; }
        .back-link { display:inline-block; margin-bottom:20px; color:var(--muted); text-decoration:none; font-size:14px; }
        .top-bar { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
        .ann-card { background:white; border-radius:14px; padding:22px 24px; border:1px solid var(--border); margin-bottom:14px; border-left:4px solid var(--border); transition:.3s; }
        .ann-card.normal    { border-left-color:#0369a1; }
        .ann-card.important { border-left-color:#d97706; }
        .ann-card.urgent    { border-left-color:#dc2626; }
        .ann-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px; }
        .ann-title { font-size:17px; font-weight:600; color:var(--navy); }
        .ann-meta { font-size:13px; color:var(--muted); margin-top:3px; }
        .priority-badge { padding:5px 12px; border-radius:20px; font-size:12px; font-weight:700; }
        .priority-normal    { background:#e0f2fe; color:#0369a1; }
        .priority-important { background:#fef9c3; color:#854d0e; }
        .priority-urgent    { background:#fee2e2; color:#991b1b; }
        .ann-body { font-size:14px; color:var(--text); line-height:1.7; margin-bottom:12px; }
        .ann-footer { display:flex; justify-content:space-between; align-items:center; }
        .ann-tags { display:flex; gap:8px; }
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
        <h1>Announcements</h1>
        <p>Post and manage announcements for your students.</p>
    </div>
    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif
    <div class="top-bar">
        <span style="color:var(--muted);font-size:14px;">{{ $announcements->count() }} announcement(s)</span>
        <a href="{{ route('teacher.announcements.create') }}" class="btn btn-gold">+ Post Announcement</a>
    </div>
    @if($announcements->isEmpty())
        <div class="empty">
            <div style="font-size:48px;">📢</div>
            <p style="color:var(--muted);margin-top:10px;">No announcements yet. <a href="{{ route('teacher.announcements.create') }}" style="color:var(--gold);">Post one →</a></p>
        </div>
    @else
        @foreach($announcements as $ann)
        <div class="ann-card {{ $ann->priority }}">
            <div class="ann-header">
                <div>
                    <div class="ann-title">{{ $ann->title }}</div>
                    <div class="ann-meta">Posted {{ $ann->created_at->diffForHumans() }}
                        @if($ann->expires_at) · Expires {{ \Carbon\Carbon::parse($ann->expires_at)->format('M d, Y') }} @endif
                    </div>
                </div>
                <span class="priority-badge priority-{{ $ann->priority }}">
                    {{ $ann->priority === 'urgent' ? '🚨' : ($ann->priority === 'important' ? '⚠️' : '📢') }}
                    {{ ucfirst($ann->priority) }}
                </span>
            </div>
            <div class="ann-body">{{ $ann->body }}</div>
            <div class="ann-footer">
                <div class="ann-tags">
                    <span class="tag">{{ $ann->class === 'all' ? 'All Classes' : (is_numeric($ann->class) ? 'Class '.$ann->class : $ann->class) }}</span>
                    @if($ann->stream) <span class="tag">{{ $ann->stream }}</span> @endif
                </div>
                <form method="POST" action="{{ route('teacher.announcements.destroy', $ann->id) }}" onsubmit="return confirm('Delete this announcement?')">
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
