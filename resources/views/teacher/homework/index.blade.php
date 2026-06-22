{{-- resources/views/teacher/homework/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Homework Studio – SIMS</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
    --ink:     #0e1520;
    --ink2:    #1c2d45;
    --gold:    #d4920c;
    --gold2:   #f0b429;
    --paper:   #f5f2ec;
    --white:   #ffffff;
    --mist:    #8494a9;
    --line:    #e0dbd0;
    --green:   #0d8a5e;
    --red:     #c0392b;
    --amber:   #c97a0a;
    --r:       12px;
}

*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--paper);
    color: var(--ink);
    min-height: 100vh;
}

/* ── TOPBAR ── */
.nav {
    background: var(--ink);
    height: 62px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 32px;
    position: sticky;
    top: 0;
    z-index: 300;
    box-shadow: 0 1px 0 rgba(255,255,255,.06), 0 4px 24px rgba(0,0,0,.3);
}

.nav-brand { display:flex; align-items:center; gap:12px; }

.nav-logo {
    width: 36px; height: 36px;
    border-radius: 50%;
    border: 2px solid var(--gold);
    object-fit: cover;
}

.nav-name {
    font-family: 'Fraunces', serif;
    font-size: 1.05rem;
    font-weight: 700;
    color: white;
    letter-spacing: .2px;
}

.nav-right { display:flex; align-items:center; gap:10px; }

.badge {
    background: var(--gold);
    color: var(--ink);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    padding: 3px 9px;
    border-radius: 30px;
}

.nav-link {
    color: rgba(255,255,255,.6);
    font-size: 13px;
    text-decoration: none;
    border: 1px solid rgba(255,255,255,.15);
    padding: 6px 14px;
    border-radius: 8px;
    transition: .2s;
    font-weight: 500;
}

.nav-link:hover { background: rgba(255,255,255,.08); color: white; }

/* ── HERO ── */
.hero {
    background: var(--ink);
    padding: 48px 32px 40px;
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: '';
    position: absolute;
    right: -60px; top: -60px;
    width: 320px; height: 320px;
    background: radial-gradient(circle, rgba(212,146,12,.12) 0%, transparent 70%);
    pointer-events: none;
}

.hero::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    opacity: .5;
}

.hero-inner { max-width: 1160px; margin: auto; position: relative; z-index: 1; }

.hero-label {
    font-size: 10px;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    color: var(--gold2);
    font-weight: 600;
    margin-bottom: 10px;
}

.hero-title {
    font-family: 'Fraunces', serif;
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 900;
    color: white;
    line-height: 1.05;
    margin-bottom: 8px;
}

.hero-sub { color: rgba(255,255,255,.45); font-size: .9rem; font-weight: 300; }

/* ── LAYOUT ── */
.wrap {
    max-width: 1160px;
    margin: 0 auto;
    padding: 36px 20px 80px;
    display: grid;
    grid-template-columns: 420px 1fr;
    gap: 28px;
    align-items: start;
}

@media (max-width: 960px) {
    .wrap { grid-template-columns: 1fr; }
    .nav { padding: 0 16px; }
    .hero { padding: 32px 16px 28px; }
}

/* ── UPLOAD CARD ── */
.upload-card {
    background: white;
    border-radius: 18px;
    border: 1px solid var(--line);
    overflow: hidden;
    position: sticky;
    top: 78px;
    box-shadow: 0 4px 24px rgba(14,21,32,.06);
}

.upload-card-head {
    background: var(--ink2);
    padding: 18px 22px;
    display: flex;
    align-items: center;
    gap: 11px;
}

.upload-head-icon {
    width: 34px; height: 34px;
    background: rgba(212,146,12,.2);
    border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

.upload-head-title {
    font-family: 'Fraunces', serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: white;
}

.upload-head-sub { font-size: 11px; color: rgba(255,255,255,.4); margin-top: 2px; }

.form-body { padding: 22px; }

.fg { margin-bottom: 16px; }

.fl {
    display: block;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .8px;
    text-transform: uppercase;
    color: var(--mist);
    margin-bottom: 6px;
}

.fc {
    width: 100%;
    padding: 10px 13px;
    border: 1.5px solid var(--line);
    border-radius: 9px;
    font-size: .875rem;
    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
    background: #fafaf8;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}

.fc:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(212,146,12,.1); background: white; }

textarea.fc { height: 80px; resize: vertical; }

/* ── DROP ZONE ── */
.drop-zone {
    border: 2px dashed var(--line);
    border-radius: 12px;
    padding: 24px 16px;
    text-align: center;
    cursor: pointer;
    transition: .25s;
    background: #fafaf8;
    position: relative;
}

.drop-zone.dragging {
    border-color: var(--gold);
    background: rgba(212,146,12,.05);
}

.drop-zone input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
    width: 100%;
    height: 100%;
}

.drop-icon { font-size: 2rem; margin-bottom: 8px; }

.drop-label {
    font-size: .82rem;
    color: var(--ink);
    font-weight: 600;
    margin-bottom: 4px;
}

.drop-sub {
    font-size: .72rem;
    color: var(--mist);
    line-height: 1.5;
}

/* ── FILE PREVIEW LIST ── */
.file-preview-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-top: 10px;
    max-height: 200px;
    overflow-y: auto;
}

.fp-item {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f5f7fa;
    border: 1px solid var(--line);
    border-radius: 8px;
    padding: 8px 12px;
}

.fp-thumb {
    width: 36px; height: 36px;
    border-radius: 6px;
    object-fit: cover;
    flex-shrink: 0;
    border: 1px solid var(--line);
}

.fp-icon {
    width: 36px; height: 36px;
    border-radius: 6px;
    background: #eff6ff;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.fp-icon.pdf { background: #fff0f0; }
.fp-icon.doc { background: #f0f7ff; }
.fp-icon.xls { background: #f0fff4; }

.fp-info { flex: 1; min-width: 0; }

.fp-name {
    font-size: .78rem;
    font-weight: 600;
    color: var(--ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.fp-size { font-size: .7rem; color: var(--mist); margin-top: 1px; }

.fp-remove {
    background: none;
    border: none;
    color: var(--mist);
    font-size: 1rem;
    cursor: pointer;
    padding: 2px 5px;
    border-radius: 4px;
    flex-shrink: 0;
    transition: color .15s;
}

.fp-remove:hover { color: var(--red); }

/* ── TABS (Files / Folder) ── */
.upload-tabs {
    display: flex;
    background: #f0ede8;
    border-radius: 10px;
    padding: 3px;
    margin-bottom: 14px;
}

.utab {
    flex: 1;
    padding: 8px;
    text-align: center;
    font-size: .8rem;
    font-weight: 600;
    color: var(--mist);
    border-radius: 8px;
    cursor: pointer;
    transition: .2s;
    border: none;
    background: none;
    font-family: 'DM Sans', sans-serif;
}

.utab.active {
    background: white;
    color: var(--ink);
    box-shadow: 0 1px 4px rgba(0,0,0,.1);
}

/* ── SUBMIT BTN ── */
.btn-submit {
    width: 100%;
    background: var(--ink);
    color: white;
    padding: 13px;
    border: none;
    border-radius: 10px;
    font-size: .92rem;
    font-weight: 600;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    transition: .2s;
    margin-top: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-submit:hover { background: var(--ink2); transform: translateY(-1px); box-shadow: 0 4px 16px rgba(14,21,32,.15); }

/* ── RIGHT PANEL ── */
.panel-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
    flex-wrap: wrap;
    gap: 12px;
}

.panel-title {
    font-family: 'Fraunces', serif;
    font-size: 1.6rem;
    font-weight: 900;
    color: var(--ink);
}

.count-badge {
    background: var(--ink);
    color: var(--gold2);
    font-size: 11px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 20px;
}

/* ── FILTER ROW ── */
.filter-row {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.fsel {
    padding: 8px 13px;
    border: 1.5px solid var(--line);
    border-radius: 9px;
    font-size: .82rem;
    font-family: 'DM Sans', sans-serif;
    background: white;
    color: var(--ink);
    font-weight: 500;
    outline: none;
    transition: border-color .2s;
}

.fsel:focus { border-color: var(--gold); }

/* ── FLASH ── */
.flash {
    background: #edfaf3;
    border: 1px solid #a7f0c4;
    color: #0a5c39;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: .875rem;
    font-weight: 500;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* ── HW CARD ── */
.hw-card {
    background: white;
    border-radius: 16px;
    border: 1px solid var(--line);
    margin-bottom: 12px;
    overflow: hidden;
    transition: box-shadow .2s, transform .15s;
    box-shadow: 0 2px 8px rgba(14,21,32,.04);
}

.hw-card:hover { box-shadow: 0 8px 32px rgba(14,21,32,.1); transform: translateY(-2px); }

.hw-head {
    background: var(--ink2);
    padding: 12px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
}

.hw-pills { display:flex; gap:6px; flex-wrap:wrap; align-items:center; }

.pill {
    font-size: 9.5px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
    padding: 3px 9px;
    border-radius: 20px;
}

.pill-stream { background: rgba(212,146,12,.2); color: var(--gold2); }
.pill-class  { background: rgba(255,255,255,.1); color: rgba(255,255,255,.75); }
.pill-subj   { background: rgba(255,255,255,.07); color: rgba(255,255,255,.6); border: 1px solid rgba(255,255,255,.12); }

.due-chip {
    font-size: .72rem;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 20px;
}

.due-over { background: rgba(192,57,43,.25); color: #f1948a; }
.due-soon { background: rgba(201,122,10,.25); color: #f5b041; }
.due-ok   { background: rgba(255,255,255,.08); color: rgba(255,255,255,.5); }

.hw-body { padding: 16px 18px; }

.hw-title {
    font-family: 'Fraunces', serif;
    font-size: 1rem;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 6px;
}

.hw-desc {
    font-size: .84rem;
    color: var(--mist);
    line-height: 1.65;
    margin-bottom: 12px;
}

.hw-meta {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    font-size: .76rem;
    color: var(--mist);
    margin-bottom: 12px;
}

/* ── FILE ATTACHMENTS ── */
.file-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
    gap: 8px;
    margin-bottom: 12px;
}

.file-tile {
    background: #f5f7fa;
    border: 1px solid var(--line);
    border-radius: 10px;
    overflow: hidden;
    cursor: pointer;
    transition: .2s;
    text-decoration: none;
    display: flex;
    flex-direction: column;
}

.file-tile:hover { border-color: var(--gold); box-shadow: 0 4px 14px rgba(212,146,12,.15); transform: translateY(-1px); }

.file-tile-thumb {
    width: 100%;
    height: 64px;
    object-fit: cover;
    display: block;
}

.file-tile-icon {
    width: 100%;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    background: #eff4ff;
}

.file-tile-icon.pdf { background: #fff0f0; }
.file-tile-icon.xls { background: #f0fff6; }
.file-tile-icon.doc { background: #f0f4ff; }
.file-tile-icon.zip { background: #fdf5e6; }
.file-tile-icon.ppt { background: #fff3eb; }
.file-tile-icon.vid { background: #f3f0ff; }

.file-tile-label {
    font-size: 9.5px;
    font-weight: 600;
    color: var(--ink);
    padding: 5px 7px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    border-top: 1px solid var(--line);
}

.file-count-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #eff4ff;
    border: 1px solid #c3d5f9;
    color: #2b5cbf;
    font-size: .76rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 7px;
    margin-bottom: 10px;
}

/* ── ACTIONS ── */
.hw-actions {
    display: flex;
    gap: 8px;
    padding-top: 12px;
    border-top: 1px solid var(--line);
    flex-wrap: wrap;
}

.btn-del {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: none;
    color: var(--red);
    font-size: .78rem;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 8px;
    border: 1px solid #f5c6c6;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: .2s;
}

.btn-del:hover { background: #fdf0f0; }

/* ── EMPTY ── */
.empty {
    text-align: center;
    padding: 70px 20px;
    background: white;
    border-radius: 16px;
    border: 1px dashed var(--line);
    color: var(--mist);
}

.empty-icon { font-size: 3rem; margin-bottom: 12px; }

.empty-title {
    font-family: 'Fraunces', serif;
    font-size: 1.25rem;
    color: var(--ink);
    margin-bottom: 6px;
}

/* ── SCROLLBAR ── */
::-webkit-scrollbar { width: 5px; height: 5px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--line); border-radius: 10px; }
</style>
</head>
<body>

<!-- NAV -->
<nav class="nav">
    <div class="nav-brand">
        <img src="https://www.saraswatidamak.edu.np/assets/icons/logo_for_navbar.png" class="nav-logo" alt="">
        <span class="nav-name">Saraswati Secondary School</span>
    </div>
    <div class="nav-right">
        <span class="badge">Teacher</span>
        <a href="{{ route('teacher.dashboard') }}" class="nav-link">← Dashboard</a>
    </div>
</nav>

<!-- HERO -->
<div class="hero">
    <div class="hero-inner">
        <div class="hero-label">Academic Portal · SIMS</div>
        <div class="hero-title">Homework Studio</div>
        <div class="hero-sub">Upload tasks, attach any files or entire folders, manage and track student homework</div>
    </div>
</div>

<!-- MAIN -->
<div class="wrap">

    <!-- ── LEFT: UPLOAD CARD ── -->
    <div class="upload-card">
        <div class="upload-card-head">
            <div class="upload-head-icon">📤</div>
            <div>
                <div class="upload-head-title">Upload Homework</div>
                <div class="upload-head-sub">Supports all file types · folder upload</div>
            </div>
        </div>

        <div class="form-body">
            <form method="POST" action="{{ route('teacher.homework.upload') }}"
                  enctype="multipart/form-data" id="hw-form">
                @csrf

                <div class="fg">
                    <label class="fl">Stream</label>
                    <select name="stream" id="stream" class="fc" onchange="loadClasses()" required>
                        <option value="">Select stream</option>
                        <option value="technical">Technical</option>
                        <option value="general">General</option>
                    </select>
                </div>

                <div class="fg">
                    <label class="fl">Class</label>
                    <select name="class" id="class" class="fc" onchange="loadSubjects()" required>
                        <option value="">Select stream first</option>
                    </select>
                </div>

                <div class="fg">
                    <label class="fl">Subject</label>
                    <select name="subject" id="subject" class="fc" required>
                        <option value="">Select class first</option>
                    </select>
                </div>

                <div class="fg">
                    <label class="fl">Homework Title</label>
                    <input type="text" name="title" class="fc"
                        placeholder="e.g. Trigonometry – Exercise 8.3" required>
                </div>

                <div class="fg">
                    <label class="fl">Description</label>
                    <textarea name="description" class="fc"
                        placeholder="Describe what students need to do…"></textarea>
                </div>

                <div class="fg">
                    <label class="fl">Due Date</label>
                    <input type="date" name="due_date" class="fc">
                </div>

                <!-- FILE / FOLDER TABS -->
                <div class="fg">
                    <label class="fl">Attachments</label>

                    <div class="upload-tabs" id="upload-tabs">
                        <button type="button" class="utab active" onclick="switchTab('files')">📄 Files</button>
                        <button type="button" class="utab" onclick="switchTab('folder')">📁 Folder</button>
                    </div>

                    <!-- FILES TAB -->
                    <div id="tab-files">
                        <div class="drop-zone" id="drop-zone-files"
                             ondrop="handleDrop(event,'files')"
                             ondragover="event.preventDefault(); this.classList.add('dragging')"
                             ondragleave="this.classList.remove('dragging')">
                            <input type="file" name="files[]" id="file-input"
                                   multiple accept="*/*"
                                   onchange="previewFiles(this.files, 'files')">
                            <div class="drop-icon">📎</div>
                            <div class="drop-label">Drop files here or click to browse</div>
                            <div class="drop-sub">PDF · Word · Excel · PowerPoint · Images · ZIP<br>Videos · Any format · Max 50 MB each</div>
                        </div>
                    </div>

                    <!-- FOLDER TAB -->
                    <div id="tab-folder" style="display:none">
                        <div class="drop-zone" id="drop-zone-folder"
                             ondrop="handleDrop(event,'folder')"
                             ondragover="event.preventDefault(); this.classList.add('dragging')"
                             ondragleave="this.classList.remove('dragging')">
                            <input type="file" name="files[]" id="folder-input"
                                   multiple webkitdirectory mozdirectory
                                   onchange="previewFiles(this.files, 'folder')">
                            <div class="drop-icon">📁</div>
                            <div class="drop-label">Click to select an entire folder</div>
                            <div class="drop-sub">All files inside the folder will be uploaded<br>Subdirectories included</div>
                        </div>
                    </div>

                    <!-- PREVIEW -->
                    <div class="file-preview-list" id="file-preview-list"></div>
                </div>

                <button type="submit" class="btn-submit">
                    <span>💾</span> Save & Publish Homework
                </button>
            </form>
        </div>
    </div>

    <!-- ── RIGHT: LIST ── -->
    <div>
        @if(session('success'))
            <div class="flash">✅ {{ session('success') }}</div>
        @endif

        <div class="panel-top">
            <div class="panel-title">Uploaded Homework</div>
            <span class="count-badge">{{ $homeworks->count() }} task{{ $homeworks->count() != 1 ? 's' : '' }}</span>
        </div>

        <div class="filter-row">
            <select class="fsel" id="f-stream" onchange="filterList()">
                <option value="">All Streams</option>
                <option value="technical">Technical</option>
                <option value="general">General</option>
            </select>
            <select class="fsel" id="f-class" onchange="filterList()">
                <option value="">All Classes</option>
                @foreach(['Nursery','KG',1,2,3,4,5,6,7,8,9,10,11,12] as $c)
                    <option value="{{ $c }}">{{ is_numeric($c) ? 'Class '.$c : $c }}</option>
                @endforeach
            </select>
            <select class="fsel" id="f-subject" onchange="filterList()">
                <option value="">All Subjects</option>
                @foreach($homeworks->pluck('subject')->unique()->sort() as $s)
                    <option>{{ $s }}</option>
                @endforeach
            </select>
        </div>

        <div id="hw-list">
        @forelse($homeworks as $hw)
            @php
                $isPast   = $hw->due_date && \Carbon\Carbon::parse($hw->due_date)->isPast();
                $isSoon   = $hw->due_date && !$isPast && \Carbon\Carbon::parse($hw->due_date)->diffInDays(now()) <= 2;
                $dueClass = $isPast ? 'due-over' : ($isSoon ? 'due-soon' : 'due-ok');
                $dueText  = $hw->due_date
                    ? ($isPast ? '⚠ Overdue · ' : ($isSoon ? '⏰ Soon · ' : '📅 '))
                        . \Carbon\Carbon::parse($hw->due_date)->format('d M Y')
                    : null;

                // Support both old single-file and new multi-file
                // Assumes files stored as JSON array or single path
                $rawFiles = $hw->files ?? ($hw->file ? [$hw->file] : []);
                if (is_string($rawFiles)) {
                    $decoded = json_decode($rawFiles, true);
                    $fileList = is_array($decoded) ? $decoded : [$rawFiles];
                } else {
                    $fileList = (array) $rawFiles;
                }
                $fileList = array_filter($fileList);
            @endphp

            <div class="hw-card"
                 data-stream="{{ $hw->stream }}"
                 data-class="{{ $hw->class }}"
                 data-subject="{{ $hw->subject }}">

                <div class="hw-head">
                    <div class="hw-pills">
                        <span class="pill pill-stream">{{ ucfirst($hw->stream) }}</span>
                        <span class="pill pill-class">{{ is_numeric($hw->class) ? 'Class '.$hw->class : $hw->class }}</span>
                        <span class="pill pill-subj">{{ $hw->subject }}</span>
                    </div>
                    @if($dueText)
                        <span class="due-chip {{ $dueClass }}">{{ $dueText }}</span>
                    @endif
                </div>

                <div class="hw-body">
                    <div class="hw-title">{{ $hw->title }}</div>

                    @if($hw->description)
                        <div class="hw-desc">{{ $hw->description }}</div>
                    @endif

                    <div class="hw-meta">
                        <span>🕐 {{ \Carbon\Carbon::parse($hw->created_at)->diffForHumans() }}</span>
                        @if($hw->due_date)
                            <span>📅 Due {{ \Carbon\Carbon::parse($hw->due_date)->format('d M Y') }}</span>
                        @endif
                        @if(count($fileList) > 0)
                            <span>📎 {{ count($fileList) }} file{{ count($fileList) > 1 ? 's' : '' }}</span>
                        @endif
                    </div>

                    @if(count($fileList) > 0)
                        <div class="file-count-chip">
                            📂 {{ count($fileList) }} attachment{{ count($fileList) > 1 ? 's' : '' }}
                        </div>
                        <div class="file-grid">
                            @foreach($fileList as $fp)
                                @php
                                    $fname = basename($fp);
                                    $ext   = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
                                    $imgs  = ['jpg','jpeg','png','gif','webp','svg','bmp'];
                                    $isImg = in_array($ext, $imgs);
                                    $url   = \Storage::url($fp);
                                    $iconMap = [
                                        'pdf' => ['🧾','pdf'],
                                        'doc' => ['📝','doc'], 'docx' => ['📝','doc'],
                                        'xls' => ['📊','xls'], 'xlsx' => ['📊','xls'],
                                        'ppt' => ['📊','ppt'], 'pptx' => ['📊','ppt'],
                                        'zip' => ['🗜️','zip'], 'rar' => ['🗜️','zip'],
                                        'mp4' => ['🎬','vid'], 'mov' => ['🎬','vid'],
                                        'mp3' => ['🎵','doc'], 'wav' => ['🎵','doc'],
                                        'txt' => ['📄','doc'],
                                    ];
                                    $ic = $iconMap[$ext] ?? ['📎','doc'];
                                @endphp
                                <a href="{{ $url }}" target="_blank" class="file-tile" title="{{ $fname }}">
                                    @if($isImg)
                                        <img src="{{ $url }}" class="file-tile-thumb" alt="{{ $fname }}">
                                    @else
                                        <div class="file-tile-icon {{ $ic[1] }}">{{ $ic[0] }}</div>
                                    @endif
                                    <div class="file-tile-label">{{ $fname }}</div>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="hw-actions">
                        <form method="POST" action="{{ route('teacher.homework.delete', $hw->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn-del" type="submit"
                                onclick="return confirm('Delete this homework and all its files?')">
                                🗑 Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty">
                <div class="empty-icon">📭</div>
                <div class="empty-title">No homework uploaded yet</div>
                <p style="font-size:.875rem;">Use the form to publish your first assignment.</p>
            </div>
        @endforelse
        </div>
    </div>

</div>

<script>
/* ── CLASS / SUBJECT MAP ── */
const classMap = {
    technical: ['9','10','11','12'],
    general:   ['Nursery','KG','1','2','3','4','5','6','7','8','9','10','11','12']
};

const subjectMap = {
    technical: {
        '9':  ['Mathematics','English','Nepali','Science','Optional Mathematics','C Programming','Electro-System','Computer Fundamentals & Applications','Website Design'],
        '10': ['Mathematics','English','Nepali','Science','Optional Mathematics','C++','DBMS','Electronics Repair & Maintenance','Computer Hardware'],
        '11': ['Mathematics','English','Nepali','Physics','Chemistry','Java Programming','Operating System','Computer Organization & Architecture','Web & Mobile App Development'],
        '12': ['Mathematics','English','Nepali','Physics','Chemistry','Visual Programming','Computer Network','Contemporary Technology','Software Engineering & Project']
    },
    general: {
        'Nursery': ['English','Nepali','Mathematics','EVS','Drawing','Moral Science','GK','Music','Physical Education'],
        'KG':      ['English','Nepali','Mathematics','EVS','Drawing','Moral Science','GK','Music','Physical Education'],
        '1':  ['English','Nepali','Mathematics','EVS','Drawing','Moral Science','GK','Physical Education'],
        '2':  ['English','Nepali','Mathematics','EVS','Drawing','Moral Science','GK','Physical Education'],
        '3':  ['English','Nepali','Mathematics','Science','Social Studies','Drawing','Moral Science','GK','Physical Education'],
        '4':  ['English','Nepali','Mathematics','Science','Social Studies','Drawing','Moral Science','GK','Physical Education'],
        '5':  ['English','Nepali','Mathematics','Science','Social Studies','Drawing','Moral Science','GK','Physical Education'],
        '6':  ['English','Nepali','Mathematics','Science','Social Studies','Computer','Optional Mathematics','Health','Physical Education'],
        '7':  ['English','Nepali','Mathematics','Science','Social Studies','Computer','Optional Mathematics','Health','Physical Education'],
        '8':  ['English','Nepali','Mathematics','Science','Social Studies','Computer','Optional Mathematics','Health','Physical Education'],
        '9':  ['English','Nepali','Mathematics','Science','Social Studies','Computer','Optional Mathematics','Health','Physical Education'],
        '10': ['English','Nepali','Mathematics','Science','Social Studies','Computer','Optional Mathematics','Health','Physical Education'],
        '11': ['English','Nepali','Mathematics','Physics','Chemistry','Biology','Computer Science','Economics','Physical Education'],
        '12': ['English','Nepali','Mathematics','Physics','Chemistry','Biology','Computer Science','Economics','Physical Education']
    }
};

function loadClasses() {
    const s = document.getElementById('stream').value;
    const cl = document.getElementById('class');
    const su = document.getElementById('subject');
    cl.innerHTML = '<option value="">Select class</option>';
    su.innerHTML = '<option value="">Select class first</option>';
    if (!s) return;
    classMap[s].forEach(c => {
        const o = document.createElement('option');
        o.value = c;
        o.textContent = isNaN(c) ? c : 'Class ' + c;
        cl.appendChild(o);
    });
}

function loadSubjects() {
    const s = document.getElementById('stream').value;
    const c = document.getElementById('class').value;
    const su = document.getElementById('subject');
    su.innerHTML = '<option value="">Select subject</option>';
    if (!s || !c) return;
    const subs = (subjectMap[s] && subjectMap[s][c]) || [];
    subs.forEach(sub => {
        const o = document.createElement('option');
        o.value = sub; o.textContent = sub;
        su.appendChild(o);
    });
}

/* ── TABS ── */
let activeTab = 'files';

function switchTab(tab) {
    activeTab = tab;
    document.getElementById('tab-files').style.display   = tab === 'files'  ? '' : 'none';
    document.getElementById('tab-folder').style.display  = tab === 'folder' ? '' : 'none';
    document.querySelectorAll('.utab').forEach((b, i) => {
        b.classList.toggle('active', (i === 0 && tab === 'files') || (i === 1 && tab === 'folder'));
    });
    clearPreviews();
}

/* ── FILE PREVIEW ── */
let selectedFiles = [];

function previewFiles(fileList, source) {
    selectedFiles = Array.from(fileList);
    renderPreviews();
}

function handleDrop(e, source) {
    e.preventDefault();
    document.getElementById('drop-zone-' + source).classList.remove('dragging');
    const items = e.dataTransfer.items;
    const files = [];
    if (items) {
        for (let item of items) {
            if (item.kind === 'file') files.push(item.getAsFile());
        }
    } else {
        for (let f of e.dataTransfer.files) files.push(f);
    }
    selectedFiles = files;
    renderPreviews();
    // Sync to input
    const dt = new DataTransfer();
    files.forEach(f => dt.items.add(f));
    const inp = source === 'folder' ? document.getElementById('folder-input') : document.getElementById('file-input');
    inp.files = dt.files;
}

function renderPreviews() {
    const list = document.getElementById('file-preview-list');
    list.innerHTML = '';
    selectedFiles.forEach((file, idx) => {
        const ext  = file.name.split('.').pop().toLowerCase();
        const imgs = ['jpg','jpeg','png','gif','webp','svg','bmp'];
        const item = document.createElement('div');
        item.className = 'fp-item';

        let thumbHtml;
        if (imgs.includes(ext)) {
            const url = URL.createObjectURL(file);
            thumbHtml = `<img src="${url}" class="fp-thumb" alt="">`;
        } else {
            const iconMap = {pdf:'🧾',doc:'📝',docx:'📝',xls:'📊',xlsx:'📊',ppt:'📊',pptx:'📊',zip:'🗜️',rar:'🗜️',mp4:'🎬',mov:'🎬',mp3:'🎵',txt:'📄'};
            const icon = iconMap[ext] || '📎';
            const cls  = ['pdf','xls','xlsx'].includes(ext) ? ext : (ext === 'doc' || ext === 'docx' ? 'doc' : '');
            thumbHtml = `<div class="fp-icon ${cls}">${icon}</div>`;
        }

        item.innerHTML = `
            ${thumbHtml}
            <div class="fp-info">
                <div class="fp-name">${file.name}</div>
                <div class="fp-size">${formatBytes(file.size)}</div>
            </div>
            <button class="fp-remove" type="button" onclick="removeFile(${idx})">✕</button>
        `;
        list.appendChild(item);
    });
}

function removeFile(idx) {
    selectedFiles.splice(idx, 1);
    renderPreviews();
    // Update input
    const dt = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    const inp = activeTab === 'folder' ? document.getElementById('folder-input') : document.getElementById('file-input');
    inp.files = dt.files;
}

function clearPreviews() {
    selectedFiles = [];
    document.getElementById('file-preview-list').innerHTML = '';
}

function formatBytes(bytes) {
    if (bytes === 0) return '0 B';
    const k = 1024, s = ['B','KB','MB','GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + s[i];
}

/* ── FILTER ── */
function filterList() {
    const stream  = document.getElementById('f-stream').value;
    const cls     = document.getElementById('f-class').value;
    const subject = document.getElementById('f-subject').value;
    document.querySelectorAll('#hw-list .hw-card').forEach(card => {
        const ms = !stream  || card.dataset.stream  === stream;
        const mc = !cls     || card.dataset.class   === cls;
        const msu= !subject || card.dataset.subject === subject;
        card.style.display = (ms && mc && msu) ? '' : 'none';
    });
}
</script>
</body>
</html>
