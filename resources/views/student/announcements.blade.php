<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements | SIMS</title>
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
        .container { max-width:860px; margin:auto; padding:36px 24px; }
        .hero { background:linear-gradient(135deg,var(--navy),#1a3a6b); color:white; border-radius:20px; padding:36px 40px; margin-bottom:28px; }
        .hero h1 { font-family:'Playfair Display',serif; font-size:2rem; margin-bottom:8px; }
        .hero p { opacity:.75; }
        .back-link { display:inline-block; margin-bottom:20px; color:var(--slate); text-decoration:none; font-size:14px; }
        .ann-card { background:white; border-radius:16px; padding:24px; border:1px solid var(--border); margin-bottom:16px; border-left:4px solid var(--border); transition:.2s; }
        .ann-card:hover { border-color:var(--gold); }
        .ann-card.normal    { border-left-color:#0369a1; }
        .ann-card.important { border-left-color:#d97706; }
        .ann-card.urgent    { border-left-color:#dc2626; }
        .ann-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px; flex-wrap:wrap; gap:10px; }
        .ann-title { font-size:18px; font-weight:600; color:var(--navy); }
        .ann-meta { font-size:13px; color:var(--slate); margin-top:3px; }
        .priority-badge { padding:5px 14px; border-radius:20px; font-size:12px; font-weight:700; white-space:nowrap; }
        .priority-normal    { background:#e0f2fe; color:#0369a1; }
        .priority-important { background:#fef9c3; color:#854d0e; }
        .priority-urgent    { background:#fee2e2; color:#991b1b; }
        .ann-body { font-size:15px; color:var(--slate); line-height:1.8; margin-bottom:14px; }
        .ann-footer { display:flex; gap:8px; flex-wrap:wrap; }
        .tag { padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600; background:#ebf8ff; color:#2b6cb0; }
        .empty { text-align:center; padding:60px; background:white; border-radius:16px; border:1px solid var(--border); }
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
        <h1>Announcements</h1>
        <p>Important notices and updates from your teachers.</p>
    </div>

    @if($announcements->isEmpty())
        <div class="empty">
            <div style="font-size:48px;">📢</div>
            <p style="color:var(--slate);margin-top:10px;">No announcements at this time. Check back later.</p>
        </div>
    @else
        @foreach($announcements as $ann)
        <div class="ann-card {{ $ann->priority }}">
            <div class="ann-header">
                <div>
                    <div class="ann-title">{{ $ann->title }}</div>
                    <div class="ann-meta">
                        Posted {{ $ann->created_at->diffForHumans() }}
                        @if($ann->expires_at)
                            · Expires {{ \Carbon\Carbon::parse($ann->expires_at)->format('M d, Y') }}
                        @endif
                    </div>
                </div>
                <span class="priority-badge priority-{{ $ann->priority }}">
                    {{ $ann->priority === 'urgent' ? '🚨 Urgent' : ($ann->priority === 'important' ? '⚠️ Important' : '📢 Notice') }}
                </span>
            </div>
            <div class="ann-body">{{ $ann->body }}</div>
            <div class="ann-footer">
                <span class="tag">
                    {{ $ann->class === 'all' ? 'All Classes' : (is_numeric($ann->class) ? 'Class '.$ann->class : $ann->class) }}
                </span>
                @if($ann->stream)
                    <span class="tag">{{ $ann->stream }}</span>
                @endif
            </div>
        </div>
        @endforeach
    @endif
</div>

</body>
</html>
