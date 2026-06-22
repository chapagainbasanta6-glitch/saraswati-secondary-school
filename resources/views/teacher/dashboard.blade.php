<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard | SIMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ── TOKENS ── */
        :root {
            --navy:    #0d1b35;
            --navy2:   #162444;
            --gold:    #e9a800;
            --gold-lt: #fef3d0;
            --cream:   #f5f6fa;
            --white:   #ffffff;
            --text:    #1e293b;
            --muted:   #64748b;
            --border:  #e2e8f0;
            --green:   #059669;
            --green-lt:#d1fae5;
            --red:     #dc2626;
            --red-lt:  #fee2e2;
            --blue-lt: #dbeafe;
            --blue:    #1d4ed8;
            --radius:  12px;
            --shadow:  0 1px 4px rgba(0,0,0,.07);
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--cream);
            color: var(--text);
            font-size: 14px;
            line-height: 1.5;
        }

        /* ── TOPBAR ── */
        .topbar {
            position: sticky; top: 0; z-index: 100;
            height: 64px;
            background: var(--navy);
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 28px;
            box-shadow: 0 2px 12px rgba(0,0,0,.18);
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-logo {
            width: 38px; height: 38px; border-radius: 50%;
            border: 2px solid var(--gold); object-fit: cover;
        }
        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 17px; color: #fff; letter-spacing: .2px;
        }
        .top-right { display: flex; align-items: center; gap: 10px; }
        .role-pill {
            background: var(--gold); color: var(--navy);
            padding: 4px 12px; border-radius: 20px;
            font-size: 11px; font-weight: 700; letter-spacing: .5px;
        }
        .btn-top {
            text-decoration: none; padding: 8px 14px; border-radius: 8px;
            font-size: 13px; font-weight: 600; transition: .2s;
        }
        .btn-portal { background: rgba(255,255,255,.12); color: #fff; }
        .btn-portal:hover { background: rgba(255,255,255,.22); }
        .btn-logout {
            background: #b91c1c; color: #fff; border: none;
            cursor: pointer; font-family: 'Inter', sans-serif;
            padding: 8px 14px; border-radius: 8px;
            font-size: 13px; font-weight: 600; transition: .2s;
        }
        .btn-logout:hover { background: #991b1b; }

        /* ── LAYOUT ── */
        .wrap { max-width: 1180px; margin: auto; padding: 28px 24px; }

        /* ── HERO ── */
        .hero {
            background: var(--navy);
            border-radius: 16px;
            padding: 32px 36px;
            margin-bottom: 24px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 20px;
            overflow: hidden;
            position: relative;
        }
        .hero::before {
            content: '';
            position: absolute; right: -60px; top: -60px;
            width: 260px; height: 260px;
            background: radial-gradient(circle, rgba(233,168,0,.18) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-left h1 {
            font-family: 'Playfair Display', serif;
            font-size: 30px; color: #fff; margin-bottom: 6px;
        }
        .hero-left p { color: #94a3b8; font-size: 14px; }
        .hero-date {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 10px;
            padding: 12px 20px;
            text-align: right;
            flex-shrink: 0;
        }
        .hero-date .day { font-size: 28px; font-weight: 700; color: var(--gold); line-height: 1; }
        .hero-date .month { font-size: 13px; color: #94a3b8; margin-top: 2px; }

        /* ── ALERTS ── */
        .alert {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px; border-radius: 10px;
            font-size: 13px; font-weight: 600; margin-bottom: 16px;
        }
        .alert-success { background: var(--green-lt); color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error   { background: var(--red-lt);   color: #991b1b; border: 1px solid #fca5a5; }

        /* ── PROFILE STRIP ── */
        .profile-strip {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 24px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .pfield label { font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; display: block; margin-bottom: 4px; }
        .pfield span  { font-size: 15px; font-weight: 600; color: var(--navy); }

        /* ── STATS ROW ── */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 14px;
            margin-bottom: 28px;
        }
        .stat {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            text-align: center;
            transition: transform .2s, box-shadow .2s;
        }
        .stat:hover { transform: translateY(-3px); box-shadow: 0 6px 18px rgba(0,0,0,.08); }
        .stat-num   { font-size: 30px; font-weight: 700; color: var(--navy); line-height: 1; }
        .stat-lbl   { font-size: 12px; color: var(--muted); margin-top: 6px; font-weight: 500; }

        /* ── SECTION HEADING ── */
        .sec-head {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 14px; margin-top: 8px;
        }
        .sec-head h2 {
            font-family: 'Playfair Display', serif;
            font-size: 16px; color: var(--navy); font-weight: 700;
        }
        .sec-head::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }

        /* ── PANEL ── */
        .panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
        }
        .panel-hd {
            background: var(--navy2);
            padding: 14px 20px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .panel-hd h3 { font-size: 14px; font-weight: 600; color: #fff; }
        .toggle-btn {
            background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15);
            color: #fff; padding: 5px 14px; border-radius: 7px;
            cursor: pointer; font-size: 12px; font-weight: 600;
            font-family: 'Inter', sans-serif; transition: .2s;
        }
        .toggle-btn:hover { background: var(--gold); color: var(--navy); border-color: var(--gold); }
        .panel-bd { padding: 20px; }

        /* ── FORM ── */
        .form-wrap {
            display: none; background: #f8fafc;
            border: 1px solid var(--border); border-radius: 10px;
            padding: 20px; margin-bottom: 18px;
        }
        .form-wrap.open { display: block; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
        .form-grid.full { grid-template-columns: 1fr; }
        .fg { display: flex; flex-direction: column; gap: 5px; }
        .fg label { font-size: 12px; font-weight: 600; color: var(--navy); }
        .fg input, .fg select, .fg textarea {
            padding: 9px 12px; border: 1.5px solid var(--border);
            border-radius: 8px; font-family: 'Inter', sans-serif;
            font-size: 13px; background: #fff; color: var(--text);
            transition: border-color .2s;
        }
        .fg input:focus, .fg select:focus, .fg textarea:focus {
            outline: none; border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(233,168,0,.12);
        }
        .fg textarea { resize: vertical; min-height: 85px; }
        .submit-btn {
            background: var(--navy); color: var(--gold);
            border: none; padding: 10px 24px; border-radius: 9px;
            font-weight: 700; font-size: 13px; cursor: pointer;
            font-family: 'Inter', sans-serif; transition: .2s; margin-top: 2px;
        }
        .submit-btn:hover { background: #1e3a6e; }

        /* ── TABLE ── */
        .tbl-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #f8fafc; }
        thead th {
            padding: 10px 14px; font-size: 11px; font-weight: 700;
            color: var(--muted); text-transform: uppercase; letter-spacing: .4px;
            text-align: left; border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        tbody tr { border-bottom: 1px solid var(--border); transition: background .12s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f8faff; }
        td { padding: 11px 14px; font-size: 13px; vertical-align: middle; }
        .empty { text-align: center; color: var(--muted); padding: 28px; font-size: 13px; }

        /* ── BADGES ── */
        .badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 20px; font-size: 11px; font-weight: 700; white-space: nowrap;
        }
        .badge-pending   { background: #fef9c3; color: #92400e; }
        .badge-approved  { background: var(--green-lt); color: #065f46; }
        .badge-declined,
        .badge-cancelled { background: var(--red-lt); color: #991b1b; }
        .badge-cat { background: var(--blue-lt); color: var(--blue); }

        /* ── DELETE BUTTON ── */
        .del-btn {
            background: var(--red-lt); color: var(--red);
            border: none; padding: 4px 12px; border-radius: 6px;
            font-size: 12px; font-weight: 700; cursor: pointer;
            font-family: 'Inter', sans-serif; transition: .2s;
        }
        .del-btn:hover { background: #fca5a5; }

        /* ── MODULE GRID ── */
        .mod-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }
        .mod-card {
            background: var(--white); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 22px 24px;
            text-decoration: none; color: inherit;
            display: flex; flex-direction: column; gap: 8px;
            transition: transform .2s, border-color .2s, box-shadow .2s;
            box-shadow: var(--shadow);
        }
        .mod-card:hover {
            transform: translateY(-4px);
            border-color: var(--gold);
            box-shadow: 0 8px 24px rgba(0,0,0,.09);
        }
        .mod-icon { font-size: 26px; line-height: 1; }
        .mod-title {
            font-family: 'Playfair Display', serif;
            font-size: 17px; color: var(--navy); font-weight: 700;
        }
        .mod-desc { font-size: 13px; color: var(--muted); line-height: 1.55; }
        .mod-tags { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 4px; }
        .mod-tag {
            background: #f1f5f9; color: #475569;
            padding: 3px 9px; border-radius: 5px;
            font-size: 11px; font-weight: 600;
        }
        .mod-arrow { margin-top: auto; color: var(--gold); font-weight: 700; font-size: 13px; padding-top: 10px; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .topbar { padding: 0 16px; }
            .brand-name { font-size: 14px; }
            .wrap { padding: 20px 16px; }
            .hero { padding: 24px 22px; }
            .hero-left h1 { font-size: 24px; }
            .hero-date { display: none; }
            .form-grid { grid-template-columns: 1fr; }
            .profile-strip { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

{{-- TOPBAR --}}
<header class="topbar">
    <div class="brand">
        <img class="brand-logo"
             src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/382739024_122093878028065107_4670015633976527_n.jpg?stp=dst-jpg_tt6&cstp=mx798x799&ctp=s798x799&_nc_cat=105&ccb=1-7&_nc_sid=6ee11a&_nc_eui2=AeGj3mFIbjWakW8cE4e8hOTDzXg3TTkHcLzNeDdNOQdwvJQNmxj-z15HURaCV-uFIcqDG1zNsNahFJt626kX1DRC&_nc_ohc=EucBv1iQ2scQ7kNvwEW2tLZ&_nc_oc=Adqed59uXiQSM-CLKrpzJtIq4pcjcW7lfcgAaWysdnlzyxdfGuP0UAgSDHT8Mylg-_w&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=GmIh7s6JOWPFm46BvzKM1Q&_nc_ss=7b2a8&oh=00_Af_dlo9JcI4nTMCFxMc_U4k_wD4FfaMtiPYI-0MKjDv25w&oe=6A2BF25D"
             alt="School Logo">
        <span class="brand-name">Saraswati Secondary School</span>
    </div>
    <div class="top-right">
        <span class="role-pill">TEACHER</span>
        <a href="{{ route('sims.dashboard') }}" class="btn-top btn-portal">Portal</a>
        <form method="POST" action="{{ route('teacher.logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</header>

<div class="wrap">

    {{-- HERO --}}
    <div class="hero">
        <div class="hero-left">
            <h1>Welcome, {{ $teacher->name ?? 'Teacher' }}</h1>
            <p>Manage homework, results, leave applications, notices and student activities.</p>
        </div>
        <div class="hero-date">
            <div class="day">{{ now()->format('d') }}</div>
            <div class="month">{{ now()->format('M Y') }}</div>
        </div>
    </div>

    {{-- FLASH ALERTS --}}
    @if(session('leave_success'))
        <div class="alert alert-success">✅ {{ session('leave_success') }}</div>
    @endif
    @if(session('notice_success'))
        <div class="alert alert-success">✅ {{ session('notice_success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">❌ {{ $errors->first() }}</div>
    @endif

    {{-- PROFILE STRIP --}}
    <div class="profile-strip">
        <div class="pfield">
            <label>Name</label>
            <span>{{ $teacher->name ?? '—' }}</span>
        </div>
        <div class="pfield">
            <label>Subject</label>
            <span>{{ $teacher->subject ?? '—' }}</span>
        </div>
        <div class="pfield">
            <label>Class</label>
            <span>{{ $teacher->class ?? '—' }}</span>
        </div>
        <div class="pfield">
            <label>Stream</label>
            <span>{{ $teacher->stream ?? '—' }}</span>
        </div>
    </div>

    {{-- STATS --}}
    <div class="stats">
        <div class="stat">
            <div class="stat-num">{{ $stats['homework_count'] }}</div>
            <div class="stat-lbl">Homeworks Posted</div>
        </div>
        <div class="stat">
            <div class="stat-num">{{ $stats['students_9'] }}</div>
            <div class="stat-lbl">Class 9 Students</div>
        </div>
        <div class="stat">
            <div class="stat-num">{{ $stats['students_10'] }}</div>
            <div class="stat-lbl">Class 10 Students</div>
        </div>
        <div class="stat">
            <div class="stat-num">{{ $stats['students_11'] }}</div>
            <div class="stat-lbl">Class 11 Students</div>
        </div>
        <div class="stat">
            <div class="stat-num">{{ $stats['students_12'] }}</div>
            <div class="stat-lbl">Class 12 Students</div>
        </div>
    </div>

    {{-- ══ LEAVE PANEL ══ --}}
    <div class="sec-head"><h2>📅 Leave Management</h2></div>

    <div class="panel">
        <div class="panel-hd">
            <h3>Leave Applications</h3>
            <button class="toggle-btn" onclick="toggleForm('leave-form')">＋ Apply for Leave</button>
        </div>
        <div class="panel-bd">

            <div class="form-wrap" id="leave-form">
                <form method="POST" action="{{ route('teacher.leave.apply') }}">
                    @csrf
                    <div class="form-grid">
                        <div class="fg">
                            <label>From Date *</label>
                            <input type="date" name="from_date" min="{{ date('Y-m-d') }}"
                                   value="{{ old('from_date') }}" required>
                        </div>
                        <div class="fg">
                            <label>To Date *</label>
                            <input type="date" name="to_date" min="{{ date('Y-m-d') }}"
                                   value="{{ old('to_date') }}" required>
                        </div>
                    </div>
                    <div class="form-grid full">
                        <div class="fg">
                            <label>Reason *</label>
                            <input type="text" name="reason" placeholder="e.g. Medical, Personal, Family"
                                   value="{{ old('reason') }}" required maxlength="255">
                        </div>
                    </div>
                    <div class="form-grid full">
                        <div class="fg">
                            <label>Additional Details (optional)</label>
                            <textarea name="description" placeholder="Any additional information for the admin...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="submit-btn">Submit Application</button>
                </form>
            </div>

            @if($myLeaves->count())
            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Days</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Admin Note</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($myLeaves as $i => $leave)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $leave->from_date->format('d M Y') }}</td>
                            <td>{{ $leave->to_date->format('d M Y') }}</td>
                            <td>{{ $leave->days }}</td>
                            <td>{{ $leave->reason }}</td>
                            <td>
                                <span class="badge badge-{{ $leave->status }}">
                                    @if($leave->status === 'approved') ✅ Approved
                                    @elseif($leave->status === 'declined') ❌ Declined
                                    @else ⏳ Pending
                                    @endif
                                </span>
                            </td>
                            <td style="max-width:160px; color:var(--muted);">{{ $leave->admin_note ?? '—' }}</td>
                            <td>
                                @if($leave->status === 'pending')
                                <form method="POST" action="{{ route('teacher.leave.cancel', $leave->id) }}"
                                      onsubmit="return confirm('Cancel this leave request?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="del-btn">Cancel</button>
                                </form>
                                @else
                                <span style="color:var(--muted);">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
                <p class="empty">No leave applications yet. Click "Apply for Leave" to get started.</p>
            @endif

        </div>
    </div>

    {{-- ══ NOTICE PANEL ══ --}}
    <div class="sec-head"><h2>📢 Notice Requests</h2></div>

    <div class="panel">
        <div class="panel-hd">
            <h3>Submit a Notice to Admin</h3>
            <button class="toggle-btn" onclick="toggleForm('notice-form')">＋ New Notice</button>
        </div>
        <div class="panel-bd">

            <div class="form-wrap" id="notice-form">
                <form method="POST" action="{{ route('teacher.notice.submit') }}">
                    @csrf
                    <div class="form-grid">
                        <div class="fg">
                            <label>Notice Title *</label>
                            <input type="text" name="title" placeholder="e.g. Class Test Next Week"
                                   value="{{ old('title') }}" required maxlength="255">
                        </div>
                        <div class="fg">
                            <label>Category *</label>
                            <select name="category">
                                @foreach(['General','Urgent','Academic','Event','Holiday','Other'] as $cat)
                                <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-grid full">
                        <div class="fg">
                            <label>Notice Content *</label>
                            <textarea name="body" placeholder="Write the full notice here..." required maxlength="2000">{{ old('body') }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="submit-btn">Send to Admin</button>
                </form>
            </div>

            @if($myNotices->count())
            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Admin Note</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($myNotices as $i => $notice)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td style="font-weight:600; max-width:200px;">{{ $notice->title }}</td>
                            <td><span class="badge badge-cat">{{ $notice->category }}</span></td>
                            <td>
                                <span class="badge badge-{{ $notice->status }}">
                                    @if($notice->status === 'approved') ✅ Approved
                                    @elseif($notice->status === 'cancelled') ❌ Cancelled
                                    @else ⏳ Pending
                                    @endif
                                </span>
                            </td>
                            <td style="color:var(--muted);">{{ $notice->created_at->format('d M Y') }}</td>
                            <td style="max-width:160px; color:var(--muted);">{{ $notice->admin_note ?? '—' }}</td>
                            <td>
                                @if($notice->status === 'pending')
                                <form method="POST" action="{{ route('teacher.notice.withdraw', $notice->id) }}"
                                      onsubmit="return confirm('Withdraw this notice?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="del-btn">Withdraw</button>
                                </form>
                                @else
                                <span style="color:var(--muted);">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
                <p class="empty">No notices submitted yet. Click "New Notice" to submit one for admin approval.</p>
            @endif

        </div>
    </div>

    {{-- ══ ACADEMIC MODULES ══ --}}
    <div class="sec-head"><h2>📚 Academic Management</h2></div>
    <div class="mod-grid">

        <a href="{{ route('teacher.homework.index') }}" class="mod-card">
            <div class="mod-icon">📝</div>
            <div class="mod-title">Homework</div>
            <div class="mod-desc">Upload, edit, and manage homework assignments for students.</div>
            <div class="mod-arrow">Open →</div>
        </a>

        <a href="{{ route('teacher.result.select') }}" class="mod-card">
            <div class="mod-icon">📊</div>
            <div class="mod-title">Results</div>
            <div class="mod-desc">Enter and manage results for General and Technical streams.</div>
            <div class="mod-tags">
                <span class="mod-tag">General</span>
                <span class="mod-tag">Technical</span>
            </div>
            <div class="mod-arrow">Open →</div>
        </a>

        <a href="{{ route('teacher.timetable.index') }}" class="mod-card">
            <div class="mod-icon">🗓️</div>
            <div class="mod-title">Timetable</div>
            <div class="mod-desc">Manage weekly class timetables visible to students.</div>
            <div class="mod-arrow">Open →</div>
        </a>

        <a href="{{ route('teacher.exams.index') }}" class="mod-card">
            <div class="mod-icon">📋</div>
            <div class="mod-title">Exam Schedule</div>
            <div class="mod-desc">Post upcoming exams with dates, times and room assignments.</div>
            <div class="mod-arrow">Open →</div>
        </a>

        <a href="{{ route('teacher.materials.create') }}" class="mod-card">
            <div class="mod-icon">📁</div>
            <div class="mod-title">Study Materials</div>
            <div class="mod-desc">Upload notes, PDFs, question papers and learning resources.</div>
            <div class="mod-tags">
                <span class="mod-tag">PDF</span>
                <span class="mod-tag">DOC</span>
                <span class="mod-tag">PPT</span>
            </div>
            <div class="mod-arrow">Open →</div>
        </a>

    </div>

    {{-- ══ STUDENT MODULES ══ --}}
    <div class="sec-head"><h2>👥 Student Management</h2></div>
    <div class="mod-grid">

        <a href="{{ route('teacher.leave.requests') }}" class="mod-card">
            <div class="mod-icon">🏖️</div>
            <div class="mod-title">Student Leave Requests</div>
            <div class="mod-desc">Review and approve or reject student leave applications.</div>
            <div class="mod-tags">
                <span class="mod-tag">Pending</span>
                <span class="mod-tag">Approved</span>
                <span class="mod-tag">Rejected</span>
            </div>
            <div class="mod-arrow">Open →</div>
        </a>

        <a href="{{ route('teacher.announcements.index') }}" class="mod-card">
            <div class="mod-icon">📣</div>
            <div class="mod-title">Announcements</div>
            <div class="mod-desc">Post class-specific announcements and urgent alerts for students.</div>
            <div class="mod-tags">
                <span class="mod-tag">General</span>
                <span class="mod-tag">Urgent</span>
            </div>
            <div class="mod-arrow">Open →</div>
        </a>
<a href="{{ route('teacher.gallery.create') }}" class="mod-card">
    <div class="mod-icon">🖼️</div>
    <div class="mod-title">Gallery Upload</div>
    <div class="mod-desc">Upload photos and videos to the school gallery for visitors to view.</div>
    <div class="mod-tags">
        <span class="mod-tag">Photos</span>
        <span class="mod-tag">Videos</span>
        <span class="mod-tag">Albums</span>
    </div>
    <div class="mod-arrow">Upload →</div>
</a>
    </div>

</div>

<script>
function toggleForm(id) {
    document.getElementById(id).classList.toggle('open');
}
@if($errors->any())
    @if($errors->has('from_date') || $errors->has('to_date') || $errors->has('reason'))
        document.getElementById('leave-form').classList.add('open');
    @endif
    @if($errors->has('title') || $errors->has('body') || $errors->has('category'))
        document.getElementById('notice-form').classList.add('open');
    @endif
@endif
</script>

</body>
</html>
