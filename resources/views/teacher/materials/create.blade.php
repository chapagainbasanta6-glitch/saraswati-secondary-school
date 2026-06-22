<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Study Material | SIMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0f1e3c;
            --gold: #f0a500;
            --cream: #f8f9fc;
            --white: #ffffff;
            --text: #2d3748;
            --muted: #718096;
            --border: #e2e8f0;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--text); }

        .topbar {
            height: 70px;
            background: var(--navy);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            color: white;
        }
        .brand { display: flex; align-items: center; gap: 14px; }
        .brand img { width: 42px; height: 42px; border-radius: 50%; border: 2px solid var(--gold); object-fit: cover; }
        .brand h2 { font-size: 20px; font-family: 'Playfair Display', serif; }
        .top-actions { display: flex; align-items: center; gap: 15px; }
        .badge { background: var(--gold); color: var(--navy); padding: 6px 12px; border-radius: 30px; font-size: 12px; font-weight: 700; }
        .btn { text-decoration: none; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; transition: .3s; }
        .btn-light { background: white; color: var(--navy); }
        .btn-danger { background: #e53e3e; color: white; border: none; cursor: pointer; }
        .btn-danger:hover { background: #c53030; }

        .container { max-width: 800px; margin: auto; padding: 30px; }

        .hero {
            background: linear-gradient(135deg, #0f1e3c, #1f4d8f);
            color: white;
            padding: 35px;
            border-radius: 18px;
            margin-bottom: 25px;
        }
        .hero h1 { font-size: 32px; margin-bottom: 8px; font-family: 'Playfair Display', serif; }
        .hero p { color: #d6e2ff; }

        .card {
            background: var(--white);
            border-radius: 16px;
            padding: 30px;
            border: 1px solid var(--border);
        }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: var(--muted); margin-bottom: 8px; text-transform: uppercase; letter-spacing: .5px; }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 15px;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: #f7fafc;
            transition: border .2s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--gold);
            background: white;
        }
        .form-group textarea { resize: vertical; min-height: 100px; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        .file-zone {
            border: 2px dashed var(--border);
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: .3s;
            background: #f7fafc;
        }
        .file-zone:hover { border-color: var(--gold); background: #fffbf0; }
        .file-zone input { display: none; }
        .file-zone p { color: var(--muted); font-size: 14px; margin-top: 8px; }
        .file-zone strong { color: var(--navy); font-size: 15px; }
        .file-name { margin-top: 10px; color: var(--gold); font-weight: 600; font-size: 14px; }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: .3s;
            margin-top: 10px;
        }
        .submit-btn:hover { background: #1f4d8f; }

        .back-link { display: inline-block; margin-bottom: 20px; color: var(--muted); text-decoration: none; font-size: 14px; }
        .back-link:hover { color: var(--navy); }

        .alert-success {
            background: #f0fff4;
            border: 1px solid #9ae6b4;
            color: #276749;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-error {
            background: #fff5f5;
            border: 1px solid #feb2b2;
            color: #c53030;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        @media(max-width: 768px) {
            .form-row { grid-template-columns: 1fr; }
            .topbar { padding: 0 15px; }
            .brand h2 { font-size: 16px; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="brand">
        <img src="https://www.saraswatidamak.edu.np/assets/icons/logo_for_navbar.png">
        <h2>Saraswati Secondary School</h2>
    </div>
    <div class="top-actions">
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
        <h1>Upload Study Material</h1>
        <p>Share notes, PDFs, question papers, and resources with your students.</p>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('teacher.materials.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Chapter 5 Notes — Algebra" required>
            </div>

            <div class="form-group">
                <label>Description (optional)</label>
                <textarea name="description" placeholder="Brief description of this material...">{{ old('description') }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Class</label>
                    <select name="class" required>
                        <option value="">— Select Class —</option>
                        @foreach(['Nursery','LKG','UKG','1','2','3','4','5','6','7','8','9','10','11','12'] as $class)
                            <option value="{{ $class }}" {{ old('class') == $class ? 'selected' : '' }}>
                                {{ is_numeric($class) ? 'Class ' . $class : $class }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Stream</label>
                    <select name="stream" required>
                        <option value="">— Select Stream —</option>
                        <option value="General"  {{ old('stream') == 'General'  ? 'selected' : '' }}>General</option>
                        <option value="Technical" {{ old('stream') == 'Technical' ? 'selected' : '' }}>Technical</option>
                        <option value="Both"     {{ old('stream') == 'Both'     ? 'selected' : '' }}>Both</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" value="{{ old('subject') }}" placeholder="e.g. Mathematics, Science, English">
            </div>

            <div class="form-group">
                <label>File</label>
                <div class="file-zone" onclick="document.getElementById('file-input').click()">
                    <input type="file" id="file-input" name="file"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png" required
                           onchange="document.getElementById('file-name').textContent = this.files[0]?.name ?? ''">
                    <strong>Click to choose a file</strong>
                    <p>PDF, DOC, DOCX, PPT, PPTX, JPG, PNG — max 20MB</p>
                    <div class="file-name" id="file-name"></div>
                </div>
            </div>

            <button type="submit" class="submit-btn">Upload Material</button>
        </form>
    </div>

</div>

</body>
</html>
