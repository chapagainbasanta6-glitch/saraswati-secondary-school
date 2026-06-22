<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Announcement | SIMS</title>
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
        .btn-danger { background:#e53e3e; color:white; border:none; cursor:pointer; font-family:'DM Sans',sans-serif; }
        .container { max-width:780px; margin:auto; padding:30px; }
        .hero { background:linear-gradient(135deg,#0f1e3c,#1f4d8f); color:white; padding:35px; border-radius:18px; margin-bottom:25px; }
        .hero h1 { font-size:30px; font-family:'Playfair Display',serif; margin-bottom:8px; }
        .hero p { color:#d6e2ff; }
        .back-link { display:inline-block; margin-bottom:20px; color:var(--muted); text-decoration:none; font-size:14px; }
        .card { background:white; border-radius:16px; padding:30px; border:1px solid var(--border); }
        .card-title { font-size:18px; font-weight:600; color:var(--navy); margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid var(--border); font-family:'Playfair Display',serif; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
        .form-group { margin-bottom:20px; }
        .form-group label { display:block; font-size:12px; font-weight:600; color:var(--muted); margin-bottom:8px; text-transform:uppercase; letter-spacing:.5px; }
        .form-group input, .form-group select, .form-group textarea { width:100%; padding:12px 14px; border:1px solid var(--border); border-radius:10px; font-size:15px; font-family:'DM Sans',sans-serif; color:var(--text); background:#f7fafc; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline:none; border-color:var(--gold); background:white; }
        .form-group textarea { resize:vertical; min-height:140px; }
        .priority-btns { display:flex; gap:10px; }
        .priority-btn { flex:1; padding:10px; border-radius:8px; font-size:14px; font-weight:600; border:2px solid transparent; cursor:pointer; transition:.2s; font-family:'DM Sans',sans-serif; text-align:center; }
        .priority-btn.normal   { background:#f0f9ff; color:#0369a1; border-color:#bae6fd; }
        .priority-btn.important { background:#fef9c3; color:#854d0e; border-color:#fde047; }
        .priority-btn.urgent   { background:#fee2e2; color:#991b1b; border-color:#fca5a5; }
        .priority-btn.selected.normal    { background:#0369a1; color:white; }
        .priority-btn.selected.important { background:#d97706; color:white; }
        .priority-btn.selected.urgent    { background:#dc2626; color:white; }
        .submit-btn { width:100%; padding:14px; background:var(--navy); color:white; border:none; border-radius:10px; font-size:16px; font-weight:600; font-family:'DM Sans',sans-serif; cursor:pointer; transition:.3s; }
        .submit-btn:hover { background:#1f4d8f; }
        .alert-success { background:#f0fff4; border:1px solid #9ae6b4; color:#276749; padding:14px 18px; border-radius:10px; margin-bottom:20px; font-size:14px; }
        @media(max-width:768px) { .topbar{padding:0 15px;} .form-row{grid-template-columns:1fr;} }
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
        <a href="{{ route('teacher.announcements.index') }}" class="btn btn-light">View All</a>
        <form method="POST" action="{{ route('teacher.logout') }}" style="display:inline;">
            @csrf <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>
</div>
<div class="container">
    <a href="{{ route('teacher.announcements.index') }}" class="back-link">← Back to Announcements</a>
    <div class="hero">
        <h1>Post Announcement</h1>
        <p>Notify students about important updates.</p>
    </div>
    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="card-title">Announcement Details</div>
        <form method="POST" action="{{ route('teacher.announcements.store') }}">
            @csrf
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Holiday Notice" required>
            </div>
            <div class="form-group">
                <label>Message</label>
                <textarea name="body" placeholder="Write your announcement here..." required>{{ old('body') }}</textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Target Class</label>
                    <select name="class" required>
                        <option value="all">All Classes</option>
                        @foreach(['Nursery','LKG','UKG','1','2','3','4','5','6','7','8','9','10','11','12'] as $c)
                            <option value="{{ $c }}" {{ old('class')==$c?'selected':'' }}>{{ is_numeric($c)?'Class '.$c:$c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Stream</label>
                    <select name="stream">
                        <option value="">All Streams</option>
                        <option value="General" {{ old('stream')=='General'?'selected':'' }}>General</option>
                        <option value="Technical" {{ old('stream')=='Technical'?'selected':'' }}>Technical</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Priority</label>
                <div class="priority-btns">
                    <button type="button" class="priority-btn normal selected" onclick="setPriority('normal')">📢 Normal</button>
                    <button type="button" class="priority-btn important" onclick="setPriority('important')">⚠️ Important</button>
                    <button type="button" class="priority-btn urgent" onclick="setPriority('urgent')">🚨 Urgent</button>
                </div>
                <input type="hidden" name="priority" id="priority-input" value="{{ old('priority','normal') }}">
            </div>
            <div class="form-group">
                <label>Expires On (optional)</label>
                <input type="date" name="expires_at" value="{{ old('expires_at') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
            </div>
            <button type="submit" class="submit-btn">Post Announcement</button>
        </form>
    </div>
</div>
<script>
function setPriority(p) {
    document.querySelectorAll('.priority-btn').forEach(b => b.classList.remove('selected'));
    document.querySelector('.priority-btn.'+p).classList.add('selected');
    document.getElementById('priority-input').value = p;
}
</script>
</body>
</html>
