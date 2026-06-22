@extends('layouts.main')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

{{-- ── HERO ── --}}
<div class="nc-hero">
    <div class="nc-hero-overlay"></div>
    <div class="nc-hero-content">
        <span class="nc-eyebrow">Saraswati Secondary School</span>
        <h1>School Notices</h1>
        <p>Latest announcements, exams, admissions &amp; events</p>
        <div class="nc-hero-badges">
            <span class="nc-badge"><i class="fa fa-bell"></i> Live Updates</span>
            <span class="nc-badge"><i class="fa fa-calendar"></i> Stay Informed</span>
        </div>
    </div>
</div>

{{-- ── INTRO STRIP ── --}}
<div class="nc-strip">
    <div class="nc-container">
        <div class="nc-strip-grid">
            <div class="nc-strip-item">
                <i class="fa fa-file-lines"></i>
                <div><strong>All Notices</strong><span>View latest updates</span></div>
            </div>
            <div class="nc-strip-item">
                <i class="fa fa-graduation-cap"></i>
                <div><strong>Exam Notices</strong><span>Routines & schedules</span></div>
            </div>
            <div class="nc-strip-item">
                <i class="fa fa-door-open"></i>
                <div><strong>Admission</strong><span>Enrollment updates</span></div>
            </div>
            <div class="nc-strip-item">
                <i class="fa fa-calendar-days"></i>
                <div><strong>Events</strong><span>School activities</span></div>
            </div>
        </div>
    </div>
</div>

{{-- ── MAIN CONTENT ── --}}
<section class="nc-section">
    <div class="nc-container">

        {{-- SEARCH & SORT --}}
        <div class="nc-filter-row">
            <div class="nc-search-wrap">
                <i class="fa fa-search"></i>
                <input type="text" id="searchInput"
                       placeholder="Search notices..."
                       onkeyup="filterNotices()">
            </div>
            <select id="sortSelect" onchange="sortNotices()">
                <option value="newest">Newest First</option>
                <option value="oldest">Oldest First</option>
            </select>
        </div>

        {{-- CATEGORY TABS --}}
        <div class="nc-tabs">
            <button class="nc-tab active" onclick="filterCategory(event,'all')">
                <i class="fa fa-border-all"></i> All
            </button>
            <button class="nc-tab" onclick="filterCategory(event,'exam')">
                <i class="fa fa-graduation-cap"></i> Exams
            </button>
            <button class="nc-tab" onclick="filterCategory(event,'admission')">
                <i class="fa fa-door-open"></i> Admission
            </button>
            <button class="nc-tab" onclick="filterCategory(event,'events')">
                <i class="fa fa-calendar"></i> Events
            </button>
            <button class="nc-tab" onclick="filterCategory(event,'technical')">
                <i class="fa fa-computer"></i> Technical
            </button>
            <button class="nc-tab" onclick="filterCategory(event,'academic')">
                <i class="fa fa-book"></i> Academic
            </button>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
        <div class="nc-alert">
            <i class="fa fa-circle-check"></i> {{ session('success') }}
        </div>
        @endif

        {{-- NOTICE LIST --}}
        <div id="noticeList" class="nc-list">

            @foreach ($notices as $id => $notice)
            <div class="nc-card {{ $notice['category'] }}" data-date="{{ $notice['date'] }}">

                @if(!empty($notice['image']))
                <div class="nc-card-img">
                    <img src="{{ $notice['image'] }}" alt="{{ $notice['title'] }}">
                    <div class="nc-card-category-badge">
                        {{ ucfirst($notice['category']) }}
                    </div>
                </div>
                @endif

                <div class="nc-card-body">
                    <div class="nc-card-meta">
                        <span class="nc-date">
                            <i class="fa fa-calendar"></i> {{ $notice['date'] }}
                        </span>
                        <span class="nc-cat-pill nc-cat-{{ $notice['category'] }}">
                            {{ ucfirst($notice['category']) }}
                        </span>
                    </div>
                    <h3>{{ $notice['title'] }}</h3>
                    <p>{{ $notice['short'] }}</p>
                    <a href="{{ url('/notices/' . $id) }}" class="nc-btn">
                        <i class="fa fa-eye"></i> View Details
                    </a>
                </div>

            </div>
            @endforeach

            {{-- DB NOTICES --}}
            @if(isset($dbNotices) && count($dbNotices))
                @foreach($dbNotices as $dbNotice)
                <div class="nc-card {{ $dbNotice['category'] ?? 'general' }}"
                     data-date="{{ $dbNotice['date'] ?? ($dbNotice['created_at'] ?? '') }}">

                    @if(!empty($dbNotice['image']))
                    <div class="nc-card-img">
                        <img src="{{ $dbNotice['image'] }}" alt="{{ $dbNotice['title'] }}">
                        <div class="nc-card-category-badge">
                            {{ ucfirst($dbNotice['category'] ?? 'General') }}
                        </div>
                    </div>
                    @endif

                    <div class="nc-card-body">
                        <div class="nc-card-meta">
                            <span class="nc-date">
                                <i class="fa fa-calendar"></i>
                                {{ $dbNotice['date'] ?? substr($dbNotice['created_at'] ?? '', 0, 10) }}
                            </span>
                            <span class="nc-cat-pill nc-cat-{{ $dbNotice['category'] ?? 'general' }}">
                                {{ ucfirst($dbNotice['category'] ?? 'General') }}
                            </span>
                        </div>
                        <h3>{{ $dbNotice['title'] }}</h3>
                        <p>{{ $dbNotice['short'] ?? $dbNotice['description'] ?? '' }}</p>
                        <a href="{{ url('/notices/' . $dbNotice['id']) }}" class="nc-btn">
                            <i class="fa fa-eye"></i> View Details
                        </a>
                    </div>

                </div>
                @endforeach
            @endif

            {{-- EMPTY STATE --}}
            <div id="emptyState" class="nc-empty" style="display:none;">
                <i class="fa fa-bell-slash"></i>
                <p>No notices found.</p>
            </div>

        </div>

    </div>
</section>

{{-- ═══ STYLES ═══ --}}
<style>
    :root {
        --nc-navy:    #0b1f5e;
        --nc-royal:   #1a3a9c;
        --nc-gold:    #f5a623;
        --nc-gold-dk: #d4870a;
        --nc-crimson: #c0392b;
        --nc-success: #27ae60;
        --nc-light:   #f7f9fc;
        --nc-white:   #ffffff;
        --nc-text:    #2c3e50;
        --nc-muted:   #7f8c8d;
        --nc-shadow:  0 20px 60px rgba(11,31,94,.12);
        --nc-shadow-sm: 0 8px 30px rgba(11,31,94,.08);
        --nc-trans:   all .3s cubic-bezier(.25,.46,.45,.94);
    }

    /* ── HERO ── */
    .nc-hero {
        position: relative; height: 380px;
        background: url('https://saraswatidamak.edu.np/assets/images/Slider_01.jpeg') center/cover no-repeat;
        display: flex; align-items: center; justify-content: center;
        text-align: center; overflow: hidden;
    }
    .nc-hero-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(135deg, rgba(11,31,94,.90), rgba(26,58,156,.70));
    }
    .nc-hero-content {
        position: relative; z-index: 2;
        max-width: 680px; padding: 0 24px;
        animation: ncFadeUp .8s ease both;
    }
    .nc-eyebrow {
        display: inline-block;
        text-transform: uppercase; letter-spacing: 3px;
        font-size: 12px; font-weight: 700; color: var(--nc-gold);
        margin-bottom: 14px;
        border: 1px solid rgba(245,166,35,.4);
        padding: 5px 16px; border-radius: 30px;
    }
    .nc-hero-content h1 {
        font-family: 'Playfair Display', serif;
        font-size: 48px; font-weight: 900;
        color: #fff; line-height: 1.1; margin-bottom: 12px;
        text-shadow: 0 4px 20px rgba(0,0,0,.3);
    }
    .nc-hero-content p { font-size: 17px; color: rgba(255,255,255,.82); margin-bottom: 22px; }
    .nc-hero-badges { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
    .nc-badge {
        background: rgba(255,255,255,.12); backdrop-filter: blur(6px);
        border: 1px solid rgba(255,255,255,.2);
        color: #fff; padding: 7px 16px; border-radius: 30px;
        font-size: 13px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 7px;
    }

    /* ── STRIP ── */
    .nc-strip { background: var(--nc-navy); padding: 24px 0; border-bottom: 3px solid rgba(245,166,35,.35); }
    .nc-strip-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; }
    .nc-strip-item {
        display: flex; align-items: center; gap: 12px; color: #fff;
        padding: 12px 16px; border-right: 1px solid rgba(255,255,255,.12);
    }
    .nc-strip-item:last-child { border-right: none; }
    .nc-strip-item i { font-size: 22px; color: var(--nc-gold); flex-shrink: 0; }
    .nc-strip-item strong { display: block; font-size: 13px; font-weight: 700; }
    .nc-strip-item span { font-size: 11px; color: rgba(255,255,255,.6); }

    /* ── CONTAINER ── */
    .nc-container { max-width: 1100px; margin: 0 auto; padding: 0 24px; }

    /* ── SECTION ── */
    .nc-section { padding: 60px 0 80px; background: var(--nc-light); }

    /* ── FILTER ROW ── */
    .nc-filter-row {
        display: flex; gap: 14px; margin-bottom: 24px; flex-wrap: wrap;
    }
    .nc-search-wrap {
        flex: 1; position: relative; min-width: 220px;
    }
    .nc-search-wrap i {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--nc-muted); font-size: 14px;
    }
    .nc-search-wrap input {
        width: 100%; padding: 12px 16px 12px 40px;
        border: 1.5px solid #dde3ec; border-radius: 10px;
        font-size: 14px; outline: none; background: #fff;
        transition: border-color .2s;
    }
    .nc-search-wrap input:focus { border-color: var(--nc-royal); }
    #sortSelect {
        padding: 12px 16px; border: 1.5px solid #dde3ec;
        border-radius: 10px; font-size: 14px; outline: none;
        background: #fff; cursor: pointer; color: var(--nc-text);
        transition: border-color .2s;
    }
    #sortSelect:focus { border-color: var(--nc-royal); }

    /* ── TABS ── */
    .nc-tabs { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 30px; }
    .nc-tab {
        padding: 9px 18px; border: 2px solid #dde3ec;
        border-radius: 30px; background: #fff; cursor: pointer;
        font-size: 13px; font-weight: 600; color: var(--nc-text);
        transition: var(--nc-trans);
        display: inline-flex; align-items: center; gap: 6px;
    }
    .nc-tab:hover { border-color: var(--nc-royal); color: var(--nc-royal); }
    .nc-tab.active {
        background: var(--nc-navy); color: #fff; border-color: var(--nc-navy);
    }

    /* ── ALERT ── */
    .nc-alert {
        background: #e8f8f0; color: var(--nc-success);
        border: 1px solid #a8e6c3; border-radius: 10px;
        padding: 14px 18px; margin-bottom: 24px;
        font-weight: 600; display: flex; align-items: center; gap: 10px;
    }

    /* ── NOTICE LIST ── */
    .nc-list { display: flex; flex-direction: column; gap: 18px; }

    /* ── NOTICE CARD ── */
    .nc-card {
        background: #fff; border-radius: 16px;
        box-shadow: var(--nc-shadow-sm);
        border-left: 5px solid var(--nc-royal);
        overflow: hidden; transition: var(--nc-trans);
        display: flex; align-items: stretch;
    }
    .nc-card:hover { transform: translateY(-4px); box-shadow: var(--nc-shadow); }
    .nc-card.exam       { border-left-color: var(--nc-crimson); }
    .nc-card.admission  { border-left-color: var(--nc-royal); }
    .nc-card.events     { border-left-color: var(--nc-gold-dk); }
    .nc-card.technical  { border-left-color: #8e44ad; }
    .nc-card.academic   { border-left-color: var(--nc-success); }

    .nc-card-img {
        width: 200px; flex-shrink: 0; position: relative; overflow: hidden;
    }
    .nc-card-img img {
        width: 100%; height: 100%; object-fit: cover; display: block;
        transition: transform .5s ease;
    }
    .nc-card:hover .nc-card-img img { transform: scale(1.06); }
    .nc-card-category-badge {
        position: absolute; top: 10px; left: 10px;
        background: rgba(11,31,94,.75); color: #fff;
        padding: 4px 10px; border-radius: 20px;
        font-size: 11px; font-weight: 700; backdrop-filter: blur(4px);
    }

    .nc-card-body { padding: 24px 28px; flex: 1; }
    .nc-card-meta {
        display: flex; align-items: center; gap: 12px;
        margin-bottom: 10px; flex-wrap: wrap;
    }
    .nc-date { font-size: 13px; color: var(--nc-muted); display: flex; align-items: center; gap: 5px; }
    .nc-cat-pill {
        padding: 3px 12px; border-radius: 20px;
        font-size: 11px; font-weight: 700; color: #fff;
    }
    .nc-cat-exam       { background: var(--nc-crimson); }
    .nc-cat-admission  { background: var(--nc-royal); }
    .nc-cat-events     { background: var(--nc-gold-dk); }
    .nc-cat-technical  { background: #8e44ad; }
    .nc-cat-academic   { background: var(--nc-success); }
    .nc-cat-general    { background: var(--nc-muted); }

    .nc-card-body h3 {
        font-family: 'Playfair Display', serif;
        font-size: 20px; font-weight: 700; color: var(--nc-navy);
        margin-bottom: 8px; line-height: 1.3;
    }
    .nc-card-body p { color: var(--nc-muted); font-size: 14px; line-height: 1.65; margin-bottom: 16px; }
    .nc-btn {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--nc-navy); color: #fff;
        padding: 9px 20px; border-radius: 8px;
        font-size: 13px; font-weight: 600; text-decoration: none;
        transition: var(--nc-trans);
    }
    .nc-btn:hover { background: var(--nc-royal); transform: translateY(-2px); }

    /* ── EMPTY STATE ── */
    .nc-empty {
        text-align: center; padding: 60px 20px;
        color: var(--nc-muted);
    }
    .nc-empty i { font-size: 48px; margin-bottom: 16px; display: block; opacity: .4; }
    .nc-empty p { font-size: 16px; }

    /* ── ANIMATIONS ── */
    @keyframes ncFadeUp { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }

    /* ── RESPONSIVE ── */
    @media(max-width:768px) {
        .nc-card { flex-direction: column; }
        .nc-card-img { width: 100%; height: 180px; }
        .nc-strip-grid { grid-template-columns: repeat(2,1fr); }
        .nc-hero-content h1 { font-size: 34px; }
        .nc-hero { height: 300px; }
        .nc-card-body { padding: 18px; }
    }
    @media(max-width:480px) {
        .nc-strip-grid { grid-template-columns: 1fr; }
        .nc-hero-content h1 { font-size: 26px; }
        .nc-filter-row { flex-direction: column; }
    }
</style>

{{-- ═══ SCRIPTS ═══ --}}
<script>
    function filterNotices() {
        var input = document.getElementById('searchInput').value.toLowerCase();
        var cards = document.querySelectorAll('.nc-card');
        var visible = 0;

        cards.forEach(function(card) {
            var text = card.innerText.toLowerCase();
            var show = text.includes(input);
            card.style.display = show ? 'flex' : 'none';
            if (show) visible++;
        });

        document.getElementById('emptyState').style.display = visible === 0 ? 'block' : 'none';
    }

    function filterCategory(e, category) {
        var cards   = document.querySelectorAll('.nc-card');
        var buttons = document.querySelectorAll('.nc-tab');
        var visible = 0;

        buttons.forEach(function(btn) { btn.classList.remove('active'); });
        e.target.classList.add('active');

        cards.forEach(function(card) {
            var show = category === 'all' || card.classList.contains(category);
            card.style.display = show ? 'flex' : 'none';
            if (show) visible++;
        });

        document.getElementById('emptyState').style.display = visible === 0 ? 'block' : 'none';
    }

    function sortNotices() {
        var container = document.getElementById('noticeList');
        var cards     = Array.from(container.querySelectorAll('.nc-card'));
        var order     = document.getElementById('sortSelect').value;

        cards.sort(function(a, b) {
            return order === 'newest'
                ? new Date(b.dataset.date) - new Date(a.dataset.date)
                : new Date(a.dataset.date) - new Date(b.dataset.date);
        });

        cards.forEach(function(card) { container.insertBefore(card, document.getElementById('emptyState')); });
    }
</script>

@endsection
