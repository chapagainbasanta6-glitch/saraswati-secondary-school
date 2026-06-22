<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Exam | SIMS</title>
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
        .form-group textarea { resize:vertical; min-height:90px; }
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
        <a href="{{ route('teacher.exams.index') }}" class="btn btn-light">View Exams</a>
        <form method="POST" action="{{ route('teacher.logout') }}" style="display:inline;">
            @csrf <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>
</div>
<div class="container">
    <a href="{{ route('teacher.exams.index') }}" class="back-link">← Back to Exams</a>
    <div class="hero">
        <h1>Schedule Exam</h1>
        <p>Post upcoming exam details for students.</p>
    </div>
    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="card-title">Exam Details</div>
        <form method="POST" action="{{ route('teacher.exams.store') }}">
            @csrf
            <div class="form-group">
                <label>Exam Title</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. First Terminal Examination" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" placeholder="e.g. Mathematics" required>
                </div>
                <div class="form-group">
                    <label>Room</label>
                    <input type="text" name="room" value="{{ old('room') }}" placeholder="e.g. Hall A">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Class</label>
                    <select name="class" required>
                        <option value="">— Select —</option>
                        @foreach(['Nursery','LKG','UKG','1','2','3','4','5','6','7','8','9','10','11','12'] as $c)
                            <option value="{{ $c }}" {{ old('class')==$c?'selected':'' }}>{{ is_numeric($c)?'Class '.$c:$c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Stream</label>
                    <select name="stream">
                        <option value="">— All —</option>
                        <option value="General" {{ old('stream')=='General'?'selected':'' }}>General</option>
                        <option value="Technical" {{ old('stream')=='Technical'?'selected':'' }}>Technical</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Exam Date</label>
                    <input type="date" name="exam_date" value="{{ old('exam_date') }}" min="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label>Start Time</label>
                        <input type="time" name="start_time" value="{{ old('start_time') }}" required>
                    </div>
                    <div>
                        <label>End Time</label>
                        <input type="time" name="end_time" value="{{ old('end_time') }}" required>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Notes (optional)</label>
                <textarea name="notes" placeholder="Any additional instructions...">{{ old('notes') }}</textarea>
            </div>
            <button type="submit" class="submit-btn">Schedule Exam</button>
        </form>
    </div>
</div>
</body>
</html>
