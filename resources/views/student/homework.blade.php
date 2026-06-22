{{-- resources/views/student/homework.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home Task Diary – SIMS</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
    --ink:   #0e1520;
    --ink2:  #1c2d45;
    --gold:  #d4920c;
    --gold2: #f0b429;
    --paper: #f5f2ec;
    --white: #ffffff;
    --mist:  #8494a9;
    --line:  #e0dbd0;
    --green: #0d8a5e;
    --red:   #c0392b;
    --amber: #c97a0a;
    --r:     12px;
}

*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--paper);
    color: var(--ink);
    min-height: 100vh;
}

/* NAV */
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

/* HERO */
.hero {
    background: var(--ink);
    padding: 48px 32px 36px;
    position: relative;
    overflow: hidden;
    border-bottom: 3px solid var(--gold);
}

.hero::before {
    content: '';
    position: absolute;
    right: -80px; top: -80px;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(212,146,12,.1) 0%, transparent 65%);
    pointer-events: none;
}

.hero-inner { max-width: 960px; margin: auto; position: relative; z-index: 1; }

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
    margin-bottom: 10px;
}

.hero-meta {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    font-size: .875rem;
    color: rgba(255,255,255,.5);
    font-weight: 300;
}

.hero-stats {
    display: flex;
    gap: 12px;
    margin-top: 28px;
    flex-wrap: wrap;
}

.hstat {
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 10px;
    padding: 12px 20px;
    text-align: center;
    min-width: 80px;
}

.hstat-num {
    font-family: 'Fraunces', serif;
    font-size: 1.8rem;
    font-weight: 900;
    color: var(--gold2);
    line-height: 1;
}

.hstat-label {
    font-size: 10px;
    color: rgba(255,255,255,.4);
    letter-spacing: .6px;
    text-transform: uppercase;
    margin-top: 4px;
    font-weight: 600;
}

/* MAIN */
.main { max-width: 960px; margin: 0 auto; padding: 32px 20px 80px; }

/* FILTER */
.filter-bar {
    display: flex;
    gap: 8px;
    align-items: center;
    margin-bottom: 28px;
    flex-wrap: wrap;
    background: white;
    padding: 12px 16px;
    border-radius: 12px;
    border: 1px solid var(--line);
    box-shadow: 0 2px 8px rgba(14,21,32,.04);
}

.filter-bar label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .8px;
    text-transform: uppercase;
    color: var(--mist);
}

.fsel {
    padding: 7px 12px;
    border: 1.5px solid var(--line);
    border-radius: 8px;
    font-size: .82rem;
    font-family: 'DM Sans', sans-serif;
    background: #fafaf8;
    color: var(--ink);
    font-weight: 500;
    outline: none;
    transition: border-color .2s;
}

.fsel:focus { border-color: var(--gold); }

.filter-count {
    margin-left: auto;
    font-size: .8rem;
    color: var(--mist);
    font-weight: 600;
}

/* SUBJECT SECTION */
.subj-section { margin-bottom: 36px; }

.subj-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--line);
}

.subj-icon {
    width: 38px; height: 38px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.subj-name {
    font-family: 'Fraunces', serif;
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--ink);
}

.subj-count {
    margin-left: auto;
    font-size: 11px;
    font-weight: 700;
    color: var(--mist);
    background: white;
    border: 1px solid var(--line);
    padding: 3px 10px;
    border-radius: 20px;
}

/* HW CARD */
.hw-card {
    background: white;
    border-radius: 14px;
    border: 1px solid var(--line);
    margin-bottom: 10px;
    overflow: hidden;
    transition: box-shadow .2s, transform .15s;
    box-shadow: 0 2px 8px rgba(14,21,32,.04);
    cursor: pointer;
}

.hw-card:hover { box-shadow: 0 8px 28px rgba(14,21,32,.1); transform: translateY(-1px); }

.hw-card-head {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 18px;
}

.status-dot {
    width: 10px; height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}

.dot-over   { background: #e53e3e; box-shadow: 0 0 0 3px rgba(229,62,62,.15); }
.dot-soon   { background: var(--amber); box-shadow: 0 0 0 3px rgba(201,122,10,.15); }
.dot-ok     { background: #3182ce; box-shadow: 0 0 0 3px rgba(49,130,206,.15); }

.hw-card-title {
    font-weight: 600;
    font-size: .93rem;
    color: var(--ink);
    flex: 1;
}

.due-tag {
    font-size: .75rem;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 20px;
    white-space: nowrap;
}

.tag-over { background: #fff0f0; color: var(--red); border: 1px solid #f5c6c6; }
.tag-soon { background: #fff8ee; color: var(--amber); border: 1px solid #fde68a; }
.tag-ok   { background: #ebf4ff; color: #2b6cb0; border: 1px solid #bee3f8; }
.tag-none { background: #f5f5f5; color: var(--mist); border: 1px solid var(--line); }

.hw-chevron {
    font-size: .8rem;
    color: var(--mist);
    transition: transform .3s;
    flex-shrink: 0;
}

.hw-card.open .hw-chevron { transform: rotate(180deg); }

.hw-card-body { display: none; border-top: 1px solid var(--line); }
.hw-card.open .hw-card-body { display: block; }

/* EXPAND CONTENT */
.hw-expand { padding: 18px 20px; }

.hw-desc {
    font-size: .875rem;
    color: var(--mist);
    line-height: 1.7;
    margin-bottom: 16px;
}

/* FILE GRID */
.attach-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .8px;
    text-transform: uppercase;
    color: var(--mist);
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.attach-label span {
    background: var(--ink);
    color: var(--gold2);
    font-size: 9px;
    padding: 2px 7px;
    border-radius: 20px;
}

.file-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 8px;
    margin-bottom: 16px;
}

.file-tile {
    background: #f5f7fa;
    border: 1px solid var(--line);
    border-radius: 10px;
    overflow: hidden;
    cursor: pointer;
    transition: .2s;
    display: flex;
    flex-direction: column;
}

.file-tile:hover {
    border-color: var(--gold);
    box-shadow: 0 4px 14px rgba(212,146,12,.15);
    transform: translateY(-2px);
}

.tile-thumb {
    width: 100%;
    height: 70px;
    object-fit: cover;
    display: block;
}

.tile-icon {
    width: 100%;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
}

.tile-icon.pdf  { background: #fff0f0; }
.tile-icon.doc  { background: #f0f4ff; }
.tile-icon.xls  { background: #f0fff6; }
.tile-icon.ppt  { background: #fff3eb; }
.tile-icon.zip  { background: #fdf5e6; }
.tile-icon.vid  { background: #f3f0ff; }
.tile-icon.misc { background: #f5f5f5; }

.tile-name {
    font-size: 9.5px;
    font-weight: 600;
    color: var(--ink);
    padding: 5px 7px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    border-top: 1px solid var(--line);
    background: white;
}

/* ACTION ROW */
.action-row {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 6px;
}

.btn-view {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: var(--ink);
    color: white;
    font-size: .78rem;
    font-weight: 600;
    padding: 7px 14px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: .2s;
    text-decoration: none;
}

.btn-view:hover { background: var(--ink2); }

.btn-dl {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: none;
    color: var(--mist);
    font-size: .78rem;
    font-weight: 600;
    padding: 7px 13px;
    border-radius: 8px;
    border: 1px solid var(--line);
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    text-decoration: none;
    transition: .2s;
}

.btn-dl:hover { background: var(--paper); color: var(--ink); }

/* DIARY FOOTER */
.diary-footer {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 0;
    border-top: 1px solid var(--line);
    margin-top: 16px;
}

.diary-col {
    padding: 12px 16px;
    text-align: center;
    border-right: 1px solid var(--line);
}

.diary-col:last-child { border-right: none; }

.diary-col-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .6px;
    text-transform: uppercase;
    color: var(--mist);
    margin-bottom: 10px;
}

.sign-line {
    display: block;
    width: 60px;
    height: 1px;
    background: var(--line);
    margin: 0 auto 5px;
}

.sign-label { font-size: 10px; color: var(--mist); }

.rem-badge {
    display: inline-block;
    font-size: .75rem;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 20px;
}

.rem-over { background: #fff0f0; color: var(--red); border: 1px solid #f5c6c6; }
.rem-soon { background: #fff8ee; color: var(--amber); border: 1px solid #fde68a; }
.rem-ok   { background: #ebf4ff; color: #2b6cb0; border: 1px solid #bee3f8; }

.posted-label { font-size: .75rem; color: var(--mist); margin-top: 12px; }

/* EMPTY */
.empty {
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 16px;
    border: 1px dashed var(--line);
}

.empty-icon { font-size: 3.5rem; margin-bottom: 14px; }

.empty-title {
    font-family: 'Fraunces', serif;
    font-size: 1.4rem;
    color: var(--ink);
    margin-bottom: 8px;
}

.empty-sub { font-size: .875rem; color: var(--mist); }

/* SUBJECT ICON COLORS */
.si-math    { background: #eff6ff; color: #1d4ed8; }
.si-english { background: #fdf4ff; color: #7e22ce; }
.si-nepali  { background: #fff7ed; color: #c2410c; }
.si-science { background: #f0fdf4; color: #15803d; }
.si-comp    { background: #f0f9ff; color: #0369a1; }
.si-default { background: #f8f8f8; color: var(--mist); }

/* MODAL */
.modal-bg {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: rgba(8,12,22,.88);
    backdrop-filter: blur(8px);
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.modal-bg.active { display: flex; }

.modal {
    background: white;
    border-radius: 18px;
    width: 100%;
    max-width: 900px;
    max-height: 92vh;
    display: flex;
    flex-direction: column;
    box-shadow: 0 40px 100px rgba(0,0,0,.5);
    overflow: hidden;
    animation: modalIn .25s cubic-bezier(.34,1.56,.64,1);
}

@keyframes modalIn {
    from { transform: scale(.94) translateY(16px); opacity: 0; }
    to   { transform: scale(1) translateY(0); opacity: 1; }
}

.modal-head {
    padding: 14px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid var(--line);
    flex-shrink: 0;
    gap: 12px;
}

.modal-head-info { display:flex; align-items:center; gap:10px; flex:1; min-width:0; }

.modal-subj-pill {
    font-size: 9.5px;
    font-weight: 700;
    letter-spacing: .6px;
    text-transform: uppercase;
    background: var(--ink);
    color: var(--gold2);
    padding: 3px 9px;
    border-radius: 20px;
    flex-shrink: 0;
}

.modal-title {
    font-family: 'Fraunces', serif;
    font-size: 1rem;
    font-weight: 700;
    color: var(--ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.modal-acts { display:flex; gap:8px; align-items:center; flex-shrink:0; }

.modal-dl {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--gold);
    color: var(--ink);
    padding: 7px 16px;
    border-radius: 8px;
    font-size: .78rem;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
    font-family: 'DM Sans', sans-serif;
}

.modal-dl:hover { background: var(--ink); color: white; }

.modal-close {
    background: none;
    border: none;
    font-size: 1.4rem;
    cursor: pointer;
    color: var(--mist);
    padding: 4px 8px;
    border-radius: 6px;
    line-height: 1;
    transition: .2s;
}

.modal-close:hover { background: var(--paper); color: var(--ink); }

/* thumbnail strip */
.modal-strip {
    display: flex;
    gap: 6px;
    padding: 10px 14px;
    border-bottom: 1px solid var(--line);
    overflow-x: auto;
    flex-shrink: 0;
    background: #f8f8f6;
}

.strip-item {
    width: 50px; height: 50px;
    border-radius: 7px;
    object-fit: cover;
    border: 2px solid transparent;
    cursor: pointer;
    flex-shrink: 0;
    transition: .15s;
}

.strip-item.active { border-color: var(--gold); }

.strip-icon {
    width: 50px; height: 50px;
    border-radius: 7px;
    border: 2px solid var(--line);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    cursor: pointer;
    flex-shrink: 0;
    background: white;
    transition: .15s;
}

.strip-icon.active { border-color: var(--gold); }

.modal-body {
    flex: 1;
    overflow: auto;
    background: #eceae6;
    min-height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-body iframe { width:100%; height:100%; min-height:60vh; border:none; display:block; }
.modal-body img.preview-img { max-width:100%; max-height:72vh; object-fit:contain; padding:20px; display:block; }

@media (max-width: 640px) {
    .nav { padding:0 16px; }
    .hero { padding:28px 16px 24px; }
    .diary-footer { grid-template-columns:1fr; }
    .diary-col { border-right:none; border-bottom:1px solid var(--line); }
    .diary-col:last-child { border-bottom:none; }
}

::-webkit-scrollbar { width:5px; height:5px; }
::-webkit-scrollbar-track { background:transparent; }
::-webkit-scrollbar-thumb { background:var(--line); border-radius:10px; }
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
        <span class="badge">Student</span>
        <a href="{{ route('student.dashboard') }}" class="nav-link">← Dashboard</a>
    </div>
</nav>

<!-- HERO -->
<div class="hero">
    <div class="hero-inner">
        <div class="hero-label">Academic Portal · SIMS</div>
        <div class="hero-title">Home Task Diary</div>
        <div class="hero-meta">
            <span>🎓 {{ $studentName }}</span>
            <span>📚 {{ is_numeric($class) ? 'Class '.$class : $class }}</span>
            <span>🏫 {{ ucfirst($stream) }} Stream</span>
            <span>📅 {{ now()->format('d M Y') }}</span>
        </div>

        @php
            $hws      = collect($homeworks);
            $total    = $hws->count();
            $overdue  = $hws->filter(fn($h) => $h['due_date'] && \Carbon\Carbon::parse($h['due_date'])->isPast())->count();
            $dueSoon  = $hws->filter(fn($h) => $h['due_date'] && \Carbon\Carbon::parse($h['due_date'])->isFuture() && \Carbon\Carbon::parse($h['due_date'])->diffInDays(now()) <= 2)->count();
            $upcoming = $total - $overdue - $dueSoon;
        @endphp

        <div class="hero-stats">
            <div class="hstat">
                <div class="hstat-num">{{ $total }}</div>
                <div class="hstat-label">Total</div>
            </div>
            <div class="hstat">
                <div class="hstat-num" style="color:#f87171;">{{ $overdue }}</div>
                <div class="hstat-label">Overdue</div>
            </div>
            <div class="hstat">
                <div class="hstat-num" style="color:#fbbf24;">{{ $dueSoon }}</div>
                <div class="hstat-label">Due Soon</div>
            </div>
            <div class="hstat">
                <div class="hstat-num" style="color:#6ee7b7;">{{ $upcoming }}</div>
                <div class="hstat-label">Upcoming</div>
            </div>
        </div>
    </div>
</div>

<!-- MAIN -->
<div class="main">

    <!-- FILTER -->
    <div class="filter-bar">
        <label>Filter:</label>
        <select class="fsel" id="f-status" onchange="applyFilter()">
            <option value="">All Status</option>
            <option value="over">Overdue</option>
            <option value="soon">Due Soon</option>
            <option value="ok">Upcoming</option>
        </select>
        <select class="fsel" id="f-subject" onchange="applyFilter()">
            <option value="">All Subjects</option>
            @foreach(collect($homeworks)->pluck('subject')->unique()->sort() as $s)
                <option>{{ $s }}</option>
            @endforeach
        </select>
        <span class="filter-count" id="filter-count">{{ count($homeworks) }} task(s)</span>
    </div>

    @php
    $grouped = collect($homeworks)->groupBy('subject');

    $subjectIcons = [
        'Mathematics'  => ['📐','si-math'],
        'Math'         => ['📐','si-math'],
        'Optional Mathematics' => ['📐','si-math'],
        'English'      => ['📖','si-english'],
        'Nepali'       => ['🇳🇵','si-nepali'],
        'Science'      => ['🔬','si-science'],
        'Physics'      => ['⚛️','si-science'],
        'Chemistry'    => ['🧪','si-science'],
        'Biology'      => ['🧬','si-science'],
        'C Programming'=> ['💻','si-comp'],
        'C++'          => ['💻','si-comp'],
        'Java Programming' => ['☕','si-comp'],
        'DBMS'         => ['🗄️','si-comp'],
        'Computer Fundamentals & Applications' => ['🖥️','si-comp'],
        'Website Design' => ['🌐','si-comp'],
        'Operating System' => ['⚙️','si-comp'],
        'Computer Network' => ['🔌','si-comp'],
    ];
    @endphp

    @forelse($grouped as $subject => $hwList)
        @php
            [$sIcon, $sClass] = $subjectIcons[$subject] ?? ['📝', 'si-default'];
        @endphp

        <div class="subj-section" data-subject="{{ $subject }}">
            <div class="subj-header">
                <div class="subj-icon {{ $sClass }}">{{ $sIcon }}</div>
                <div class="subj-name">{{ $subject }}</div>
                <div class="subj-count">{{ $hwList->count() }} task{{ $hwList->count() > 1 ? 's' : '' }}</div>
            </div>

            @foreach($hwList as $hw)
                @php
                    $isPast  = $hw['due_date'] && \Carbon\Carbon::parse($hw['due_date'])->isPast();
                    $isSoon  = $hw['due_date'] && !$isPast && \Carbon\Carbon::parse($hw['due_date'])->diffInDays(now()) <= 2;
                    $sk      = $isPast ? 'over' : ($isSoon ? 'soon' : 'ok');

                    $dueText = $hw['due_date']
                        ? ($isPast ? 'Overdue · ' : ($isSoon ? 'Due soon · ' : 'Due · '))
                            . \Carbon\Carbon::parse($hw['due_date'])->format('d M Y')
                        : 'No deadline';

                    // Normalise file list — support single file or JSON array
                    $rawFiles = $hw['file_path'] ?? null;
                    if ($rawFiles) {
                        $decoded = is_string($rawFiles) ? json_decode($rawFiles, true) : null;
                        $fileList = is_array($decoded) ? $decoded : [$rawFiles];
                    } else {
                        $fileList = [];
                    }
                    $fileList = array_filter($fileList);

                    // Build JS-safe list for modal
                    $jsFiles = json_encode(array_values(array_map(fn($fp) => [
                        'url'  => \Storage::url($fp),
                        'name' => basename($fp),
                        'ext'  => strtolower(pathinfo($fp, PATHINFO_EXTENSION)),
                    ], $fileList)));
                @endphp

                <div class="hw-card"
                     data-status="{{ $sk }}"
                     data-subject="{{ $subject }}"
                     onclick="toggleCard(this)">

                    <div class="hw-card-head">
                        <div class="status-dot dot-{{ $sk }}"></div>
                        <div class="hw-card-title">{{ $hw['title'] }}</div>
                        <div class="due-tag tag-{{ $hw['due_date'] ? $sk : 'none' }}">{{ $dueText }}</div>
                        <div class="hw-chevron">▾</div>
                    </div>

                    <div class="hw-card-body" onclick="event.stopPropagation()">
                        <div class="hw-expand">

                            @if($hw['description'])
                                <div class="hw-desc">{{ $hw['description'] }}</div>
                            @endif

                            @if(count($fileList) > 0)
                                <div class="attach-label">
                                    Attachments <span>{{ count($fileList) }}</span>
                                </div>
                                <div class="file-grid">
                                    @foreach($fileList as $i => $fp)
                                        @php
                                            $fname   = basename($fp);
                                            $ext     = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
                                            $imgs    = ['jpg','jpeg','png','gif','webp','svg','bmp'];
                                            $isImg   = in_array($ext, $imgs);
                                            $url     = \Storage::url($fp);
                                            $iconMap = [
                                                'pdf'  => ['🧾','pdf'],
                                                'doc'  => ['📝','doc'], 'docx' => ['📝','doc'],
                                                'xls'  => ['📊','xls'], 'xlsx' => ['📊','xls'],
                                                'ppt'  => ['📊','ppt'], 'pptx' => ['📊','ppt'],
                                                'zip'  => ['🗜️','zip'], 'rar'  => ['🗜️','zip'],
                                                'mp4'  => ['🎬','vid'], 'mov'  => ['🎬','vid'],
                                                'mp3'  => ['🎵','misc'],'wav'  => ['🎵','misc'],
                                                'txt'  => ['📄','misc'],
                                            ];
                                            $ic = $iconMap[$ext] ?? ['📎','misc'];
                                        @endphp
                                        <div class="file-tile"
                                             onclick="openModal({{ $jsFiles }}, {{ $i }}, '{{ addslashes($hw['title']) }}', '{{ addslashes($subject) }}')">
                                            @if($isImg)
                                                <img src="{{ $url }}" class="tile-thumb" alt="{{ $fname }}">
                                            @else
                                                <div class="tile-icon {{ $ic[1] }}">{{ $ic[0] }}</div>
                                            @endif
                                            <div class="tile-name">{{ $fname }}</div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="action-row">
                                    @if(count($fileList) === 1)
                                        @php $firstFile = \Storage::url($fileList[0]); @endphp
                                        <button class="btn-view"
                                            onclick="openModal({{ $jsFiles }}, 0, '{{ addslashes($hw['title']) }}', '{{ addslashes($subject) }}')">
                                            👁 Open File
                                        </button>
                                        <a href="{{ $firstFile }}" download class="btn-dl">⬇ Download</a>
                                    @else
                                        <button class="btn-view"
                                            onclick="openModal({{ $jsFiles }}, 0, '{{ addslashes($hw['title']) }}', '{{ addslashes($subject) }}')">
                                            👁 View All Files
                                        </button>
                                    @endif
                                </div>
                            @else
                                <div style="font-size:.82rem;color:var(--mist);margin-bottom:12px;">📭 No files attached</div>
                            @endif

                            <div class="posted-label">
                                Posted {{ \Carbon\Carbon::parse($hw['uploaded_at'])->diffForHumans() }}
                            </div>
                        </div>

                        <!-- DIARY FOOTER -->
                        <div class="diary-footer">
                            <div class="diary-col">
                                <div class="diary-col-label">Teacher's Sign</div>
                                <span class="sign-line"></span>
                                <span class="sign-label">Signature</span>
                            </div>
                            <div class="diary-col">
                                <div class="diary-col-label">Status</div>
                                <span class="rem-badge rem-{{ $sk }}">
                                    {{ $isPast ? '⚠ Overdue' : ($isSoon ? '⏰ Due Soon' : '📋 Pending') }}
                                </span>
                            </div>
                            <div class="diary-col">
                                <div class="diary-col-label">Guardian's Sign</div>
                                <span class="sign-line"></span>
                                <span class="sign-label">Signature</span>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @empty
        <div class="empty">
            <div class="empty-icon">📭</div>
            <div class="empty-title">No homework posted yet</div>
            <div class="empty-sub">Your teacher hasn't uploaded any tasks for {{ is_numeric($class) ? 'Class '.$class : $class }} ({{ ucfirst($stream) }}) yet.</div>
        </div>
    @endforelse

</div>

<!-- FILE VIEWER MODAL -->
<div class="modal-bg" id="fileModal" onclick="closeBg(event)">
    <div class="modal">
        <div class="modal-head">
            <div class="modal-head-info">
                <span class="modal-subj-pill" id="modalSubj">Subject</span>
                <span class="modal-title" id="modalTitle">Homework</span>
            </div>
            <div class="modal-acts">
                <a href="#" id="modalDl" download class="modal-dl">⬇ Download</a>
                <button class="modal-close" onclick="closeModal()">✕</button>
            </div>
        </div>
        <div class="modal-strip" id="modalStrip"></div>
        <div class="modal-body" id="modalBody"></div>
    </div>
</div>

<script>
/* ── CARD TOGGLE ── */
function toggleCard(card) { card.classList.toggle('open'); }

/* ── FILTER ── */
function applyFilter() {
    const st  = document.getElementById('f-status').value;
    const sub = document.getElementById('f-subject').value;
    let n = 0;

    document.querySelectorAll('.hw-card').forEach(c => {
        const ms = !st  || c.dataset.status  === st;
        const mu = !sub || c.dataset.subject === sub;
        c.style.display = (ms && mu) ? '' : 'none';
        if (ms && mu) n++;
    });

    document.getElementById('filter-count').textContent = n + ' task(s)';

    document.querySelectorAll('.subj-section').forEach(s => {
        const any = [...s.querySelectorAll('.hw-card')].some(c => c.style.display !== 'none');
        s.style.display = any ? '' : 'none';
    });
}

/* ── MODAL ── */
let modalFiles  = [];
let activeIndex = 0;

const IMGS = ['jpg','jpeg','png','gif','webp','svg','bmp'];
const ICON_MAP = {
    pdf:'🧾', doc:'📝', docx:'📝', xls:'📊', xlsx:'📊',
    ppt:'📊', pptx:'📊', zip:'🗜️', rar:'🗜️',
    mp4:'🎬', mov:'🎬', webm:'🎬', mp3:'🎵', wav:'🎵', txt:'📄'
};

function openModal(files, idx, title, subject) {
    modalFiles  = files;
    activeIndex = idx;
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalSubj').textContent  = subject;
    buildStrip();
    loadFile(idx);
    document.getElementById('fileModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function buildStrip() {
    const strip = document.getElementById('modalStrip');
    strip.innerHTML = '';
    if (modalFiles.length <= 1) { strip.style.display = 'none'; return; }
    strip.style.display = 'flex';

    modalFiles.forEach((f, i) => {
        let el;
        if (IMGS.includes(f.ext)) {
            el = document.createElement('img');
            el.src = f.url;
            el.className = 'strip-item' + (i === activeIndex ? ' active' : '');
        } else {
            el = document.createElement('div');
            el.className = 'strip-icon' + (i === activeIndex ? ' active' : '');
            el.textContent = ICON_MAP[f.ext] || '📎';
        }
        el.onclick = () => { activeIndex = i; loadFile(i); updateStrip(); };
        strip.appendChild(el);
    });
}

function updateStrip() {
    const strip = document.getElementById('modalStrip');
    [...strip.children].forEach((el, i) => {
        el.classList.toggle('active', i === activeIndex);
    });
}

function loadFile(idx) {
    const f    = modalFiles[idx];
    const body = document.getElementById('modalBody');
    const dl   = document.getElementById('modalDl');

    dl.href     = f.url;
    dl.download = f.name;

    if (IMGS.includes(f.ext)) {
        body.innerHTML = `<img class="preview-img" src="${f.url}" alt="${f.name}">`;
    } else if (f.ext === 'pdf') {
        body.innerHTML = `<iframe src="${f.url}#toolbar=0" title="${f.name}"></iframe>`;
    } else {
        const gdocs = `https://docs.google.com/gview?url=${encodeURIComponent(location.origin + f.url)}&embedded=true`;
        body.innerHTML = `<iframe src="${gdocs}" title="${f.name}"></iframe>`;
    }
}

function closeModal() {
    document.getElementById('fileModal').classList.remove('active');
    document.getElementById('modalBody').innerHTML = '';
    document.getElementById('modalStrip').innerHTML = '';
    document.body.style.overflow = '';
    modalFiles = [];
}

function closeBg(e) { if (e.target.id === 'fileModal') closeModal(); }

/* Keyboard nav */
document.addEventListener('keydown', e => {
    if (!document.getElementById('fileModal').classList.contains('active')) return;
    if (e.key === 'Escape') return closeModal();
    if (e.key === 'ArrowRight' && activeIndex < modalFiles.length - 1) {
        activeIndex++; loadFile(activeIndex); updateStrip();
    }
    if (e.key === 'ArrowLeft' && activeIndex > 0) {
        activeIndex--; loadFile(activeIndex); updateStrip();
    }
});
</script>
</body>
</html>
