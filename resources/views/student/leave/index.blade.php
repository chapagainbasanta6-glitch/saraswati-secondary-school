<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Application | SIMS</title>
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
            --success: #276749;
            --success-bg: #f0fff4;
            --success-border: #9ae6b4;
            --danger: #c53030;
            --danger-bg: #fff5f5;
            --danger-border: #feb2b2;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--text); }

        .topbar {
            height: 70px; background: var(--navy);
            display: flex; justify-content: space-between;
            align-items: center; padding: 0 30px; color: white;
        }
        .brand { display: flex; align-items: center; gap: 14px; }
        .brand img { width: 42px; height: 42px; border-radius: 50%; border: 2px solid var(--gold); object-fit: cover; }
        .brand h2 { font-size: 20px; font-family: 'Playfair Display', serif; }
        .badge { background: var(--gold); color: var(--navy); padding: 6px 12px; border-radius: 30px; font-size: 12px; font-weight: 700; }
        .btn { text-decoration: none; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; transition: .3s; display: inline-block; }
        .btn-light { background: white; color: var(--navy); }
        .btn-gold { background: var(--gold); color: var(--navy); }
        .btn-light:hover { opacity: .9; }

        .container { max-width: 780px; margin: auto; padding: 30px; }

        .hero {
            background: linear-gradient(135deg, #0f1e3c, #1f4d8f);
            color: white; padding: 35px; border-radius: 18px; margin-bottom: 25px;
        }
        .hero h1 { font-size: 30px; margin-bottom: 8px; font-family: 'Playfair Display', serif; }
        .hero p { color: #d6e2ff; font-size: 15px; }

        .back-link { display: inline-block; margin-bottom: 20px; color: var(--muted); text-decoration: none; font-size: 14px; }
        .back-link:hover { color: var(--navy); }

        .nav-tabs { display: flex; gap: 10px; margin-bottom: 25px; }
        .nav-tab {
            padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600;
            text-decoration: none; color: var(--muted); background: white;
            border: 1px solid var(--border); transition: .3s;
        }
        .nav-tab.active { background: var(--navy); color: white; border-color: var(--navy); }
        .nav-tab:hover:not(.active) { border-color: var(--gold); color: var(--navy); }

        .card {
            background: white; border-radius: 16px; padding: 32px;
            border: 1px solid var(--border);
        }

        .card-title {
            font-size: 20px; font-weight: 600; color: var(--navy);
            font-family: 'Playfair Display', serif; margin-bottom: 24px;
            padding-bottom: 16px; border-bottom: 1px solid var(--border);
        }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block; font-size: 12px; font-weight: 600;
            color: var(--muted); margin-bottom: 8px;
            text-transform: uppercase; letter-spacing: .5px;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%; padding: 12px 14px;
            border: 1px solid var(--border); border-radius: 10px;
            font-size: 15px; font-family: 'DM Sans', sans-serif;
            color: var(--text); background: #f7fafc; transition: border .2s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none; border-color: var(--gold); background: white;
        }
        .form-group textarea { resize: vertical; min-height: 120px; }

        .char-count { font-size: 12px; color: var(--muted); text-align: right; margin-top: 4px; }

        .submit-btn {
            width: 100%; padding: 14px; background: var(--navy); color: white;
            border: none; border-radius: 10px; font-size: 16px; font-weight: 600;
            font-family: 'DM Sans', sans-serif; cursor: pointer; transition: .3s; margin-top: 6px;
        }
        .submit-btn:hover { background: #1f4d8f; }

        .alert {
            padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 14px;
        }
        .alert-success { background: var(--success-bg); border: 1px solid var(--success-border); color: var(--success); }
        .alert-error   { background: var(--danger-bg);  border: 1px solid var(--danger-border);  color: var(--danger); }

        .info-box {
            background: #eff6ff; border: 1px solid #bfdbfe;
            border-radius: 10px; padding: 16px 20px; margin-bottom: 24px;
            font-size: 14px; color: #1e40af; line-height: 1.6;
        }
        .info-box strong { display: block; margin-bottom: 4px; }

        @media(max-width: 768px) {
            .topbar { padding: 0 15px; }
            .brand h2 { font-size: 16px; }
            .container { padding: 20px; }
            .form-row { grid-template-columns: 1fr; }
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
        <span class="badge">STUDENT</span>
        <a href="{{ route('student.dashboard') }}" class="btn btn-light">Dashboard</a>
    </div>
</div>

<div class="container">

    <a href="{{ route('student.dashboard') }}" class="back-link">← Back to Dashboard</a>

    <div class="hero">
        <h1>Leave Application</h1>
        <p>Submit a leave request to your teacher for approval.</p>
    </div>

    <div class="nav-tabs">
        <a href="{{ route('student.leave') }}"        class="nav-tab active">Apply for Leave</a>
        <a href="{{ route('student.leave.status') }}" class="nav-tab">My Leave Status</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>✕ {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-title">Leave Request Form</div>

        <div class="info-box">
            <strong>📋 Before you apply:</strong>
            Leaves are subject to teacher approval. Submit at least one day in advance.
            You will be able to track your request status on the Status page.
        </div>

        <form method="POST" action="{{ route('student.leave.store') }}">
            @csrf

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="student_name" value="{{ old('student_name') }}"
                       placeholder="Enter your full name" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Class</label>
                    <select name="class" required>
                        <option value="">— Select Class —</option>
                        @foreach(['Nursery','LKG','UKG','1','2','3','4','5','6','7','8','9','10','11','12'] as $c)
                            <option value="{{ $c }}" {{ old('class') == $c ? 'selected' : '' }}>
                                {{ is_numeric($c) ? 'Class '.$c : $c }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Stream</label>
                    <select name="stream">
                        <option value="">— Select Stream —</option>
                        <option value="General"  {{ old('stream') == 'General'  ? 'selected' : '' }}>General</option>
                        <option value="Technical" {{ old('stream') == 'Technical' ? 'selected' : '' }}>Technical</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>From Date</label>
                    <input type="date" name="from_date" value="{{ old('from_date') }}"
                           min="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>To Date</label>
                    <input type="date" name="to_date" value="{{ old('to_date') }}"
                           min="{{ date('Y-m-d') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Reason for Leave</label>
                <textarea name="reason" id="reason" placeholder="Explain your reason clearly (minimum 10 characters)..."
                          required oninput="updateCount()">{{ old('reason') }}</textarea>
                <div class="char-count"><span id="char-count">0</span> / 1000 characters</div>
            </div>

            <button type="submit" class="submit-btn">Submit Leave Request</button>
        </form>
    </div>

</div>

<script>
function updateCount() {
    const val = document.getElementById('reason').value.length;
    document.getElementById('char-count').textContent = val;
}
updateCount();

// Auto-set to_date min when from_date changes
document.querySelector('[name="from_date"]').addEventListener('change', function() {
    document.querySelector('[name="to_date"]').min = this.value;
});
</script>

</body>
</html>
