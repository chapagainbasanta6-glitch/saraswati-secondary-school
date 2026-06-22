<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Materials | SIMS</title>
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
        .btn-danger { background:#e53e3e; color:white; border:none; cursor:pointer; }
        .btn-danger:hover { background:#c53030; }
        .container { max-width:1100px; margin:auto; padding:30px; }
        .hero { background:linear-gradient(135deg,#0f1e3c,#1f4d8f); color:white; padding:35px; border-radius:18px; margin-bottom:25px; }
        .hero h1 { font-size:32px; margin-bottom:8px; font-family:'Playfair Display',serif; }
        .hero p { color:#d6e2ff; }
        .top-bar { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
        table { width:100%; border-collapse:collapse; background:white; border-radius:14px; overflow:hidden; border:1px solid var(--border); }
        th { background:#f7fafc; padding:14px 18px; text-align:left; font-size:13px; color:var(--muted); text-transform:uppercase; letter-spacing:.5px; font-weight:600; }
        td { padding:14px 18px; border-top:1px solid var(--border); font-size:14px; }
        tr:hover td { background:#fafafa; }
        .tag { padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600; }
        .tag-class { background:#ebf8ff; color:#2b6cb0; }
        .tag-stream { background:#f0fff4; color:#276749; }
        .back-link { display:inline-block; margin-bottom:20px; color:var(--muted); text-decoration:none; font-size:14px; }
        .empty { text-align:center; padding:60px; color:var(--muted); }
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
        <h1>My Study Materials</h1>
        <p>Manage all materials you have uploaded for students.</p>
    </div>

    <div class="top-bar">
        <span style="color:var(--muted);font-size:14px;">{{ $materials->count() }} material(s) uploaded</span>
        <a href="{{ route('teacher.materials.create') }}" class="btn btn-gold">+ Upload New</a>
    </div>

    @if(session('success'))
        <div style="background:#f0fff4;border:1px solid #9ae6b4;color:#276749;padding:14px 18px;border-radius:10px;margin-bottom:20px;font-size:14px;">
            {{ session('success') }}
        </div>
    @endif

    @if($materials->isEmpty())
        <div class="empty">
            <div style="font-size:48px;">📂</div>
            <p style="margin-top:10px;">No materials uploaded yet. <a href="{{ route('teacher.materials.create') }}" style="color:var(--gold);">Upload your first one →</a></p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Subject</th>
                    <th>Class</th>
                    <th>Stream</th>
                    <th>File</th>
                    <th>Uploaded</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($materials as $material)
                <tr>
                    <td><strong>{{ $material->title }}</strong></td>
                    <td>{{ $material->subject ?? '—' }}</td>
                    <td><span class="tag tag-class">{{ is_numeric($material->class) ? 'Class '.$material->class : $material->class }}</span></td>
                    <td><span class="tag tag-stream">{{ $material->stream }}</span></td>
                    <td>{{ strtoupper(pathinfo($material->file_name, PATHINFO_EXTENSION)) }}</td>
                    <td>{{ $material->created_at->format('M d, Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('teacher.materials.destroy', $material->id) }}"
                              onsubmit="return confirm('Delete this material?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding:7px 14px;font-size:13px;">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>

</body>
</html>
