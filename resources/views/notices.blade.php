@extends('layouts.main')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@400;500;600;700&display=swap');

:root {
    --ink:       #0d1117;
    --paper:     #f7f6f3;
    --gold:      #c9820a;
    --gold-lt:   #f5e6c8;
    --border:    #e2e0db;
    --muted:     #6b7280;
    --card:      #ffffff;
    --shadow:    0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.06);
    --shadow-lg: 0 8px 32px rgba(0,0,0,0.12);
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'DM Sans', sans-serif;
    background: url("{{ asset('assets/images/school-building.jpg') }}") no-repeat center center fixed var(--paper) opaxcity(0.09);
    background-size: cover;
}

/* ── HERO ── */
.pub-hero {
    background: linear-gradient(rgba(13, 17, 23, 0.85), rgba(13, 17, 23, 0.85)),
                url("{{ asset('assets/images/school-building.jpg') }}") no-repeat center center;
    background-size: cover;
    padding: 70px 40px 60px;
    border-bottom: 3px solid var(--gold);
    text-align: center;
}
.pub-hero h1 {
    font-family: 'Instrument Serif', serif;
    font-size: clamp(28px, 5vw, 48px);
    color: #fff;
    line-height: 1.15;
}
.pub-hero h1 em { color: var(--gold); font-style: italic; }
.pub-hero p { color: rgba(255,255,255,0.65); font-size: 15px; margin-top: 10px; }

/* ── FILTER BAR ── */
.pub-filters {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: center;
    padding: 28px 40px 0;
}
.filter-btn {
    padding: 8px 20px;
    border-radius: 99px;
    border: 1.5px solid var(--border);
    background: var(--card);
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    color: var(--muted);
    cursor: pointer;
    transition: all 0.18s;
}
.filter-btn:hover, .filter-btn.active {
    background: var(--ink); color: #fff; border-color: var(--ink);
}
.filter-btn[data-cat="exam"].active      { background: #991b1b; border-color: #991b1b; }
.filter-btn[data-cat="admission"].active { background: #065f46; border-color: #065f46; }
.filter-btn[data-cat="events"].active    { background: #854d0e; border-color: #854d0e; }
.filter-btn[data-cat="holiday"].active   { background: #3730a3; border-color: #3730a3; }
.filter-btn[data-cat="general"].active   { background: #374151; border-color: #374151; }

/* ── GRID ── */
.pub-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 24px;
    padding: 32px 40px 80px;
    max-width: 1200px;
    margin: 0 auto;
}
@media(max-width:600px) {
    .pub-grid    { padding: 24px 16px 60px; }
    .pub-hero    { padding: 50px 20px 45px; }
    .pub-filters { padding: 20px 16px 0; }
}

/* ── CARD ── */
.notice-card {
    background: var(--card);
    border-radius: 16px;
    border: 1.5px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.22s, box-shadow 0.22s;
    position: relative;
}
.notice-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}
.notice-card.teacher-card { border-left: 3px solid #2563eb; }

.notice-card-img {
    width: 100%; height: 180px;
    object-fit: cover; display: block; background: var(--paper);
}
.notice-card-img-placeholder {
    width: 100%; height: 180px;
    background: linear-gradient(135deg, #f0ede8 0%, #e8e4dc 100%);
    display: flex; align-items: center; justify-content: center; font-size: 48px;
}

.notice-card-body {
    padding: 20px; flex: 1;
    display: flex; flex-direction: column; gap: 10px;
}

.notice-card-meta {
    display: flex; align-items: center; gap: 8px; flex-wrap: wrap;
}

.cat-badge {
    padding: 3px 10px; border-radius: 99px;
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.05em;
}
.cat-badge.exam      { background: #fee2e2; color: #991b1b; }
.cat-badge.admission { background: #d1fae5; color: #065f46; }
.cat-badge.events    { background: #fef9c3; color: #854d0e; }
.cat-badge.holiday   { background: #e0e7ff; color: #3730a3; }
.cat-badge.general   { background: #f3f4f6; color: #374151; }

.notice-date { font-size: 12px; color: var(--muted); }

.source-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 2px 8px; border-radius: 20px;
    font-size: 11px; font-weight: 700;
}
.source-badge.admin   { background: #fef9c3; color: #854d0e; }
.source-badge.teacher { background: #dbeafe; color: #1d4ed8; }

.notice-card-title {
    font-family: 'Instrument Serif', serif;
    font-size: 20px; color: var(--ink); line-height: 1.3;
}
.notice-card-short {
    font-size: 13.5px; color: var(--muted); line-height: 1.6; flex: 1;
}
.notice-posted-by {
    font-size: 12px; color: var(--muted);
    display: flex; align-items: center; gap: 4px;
    padding-top: 6px; border-top: 1px solid var(--border);
}

.notice-card-footer { padding: 0 20px 20px; }
.btn-read-more {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 10px 20px; background: var(--ink); color: #fff;
    border-radius: 10px; font-size: 13px; font-weight: 700;
    font-family: 'DM Sans', sans-serif; text-decoration: none; transition: background 0.18s;
}
.btn-read-more:hover { background: var(--gold); }

/* ── EMPTY ── */
.pub-empty {
    grid-column: 1 / -1; text-align: center;
    padding: 60px 20px; color: var(--muted); font-size: 15px;
}
.pub-empty span { font-size: 48px; display: block; margin-bottom: 12px; }
.no-results {
    display: none; grid-column: 1 / -1; text-align: center;
    padding: 60px 20px; color: var(--muted); font-size: 15px;
}
.no-results span { font-size: 48px; display: block; margin-bottom: 12px; }
</style>

{{-- HERO --}}
<div class="pub-hero">
    <h1>School <em>Notices</em></h1>
    <p>Stay up to date with the latest announcements and updates</p>
</div>

{{-- FILTER BAR --}}
<div class="pub-filters">
    <button class="filter-btn active" data-cat="all">All Notices</button>
    <button class="filter-btn" data-cat="exam">📝 Exam</button>
    <button class="filter-btn" data-cat="admission">🎓 Admission</button>
    <button class="filter-btn" data-cat="events">📅 Events</button>
    <button class="filter-btn" data-cat="holiday">🏖 Holiday</button>
    <button class="filter-btn" data-cat="general">📌 General</button>
</div>

{{-- NOTICES GRID --}}
<div class="pub-grid" id="noticesGrid">

    @forelse($notices as $notice)
        @php
            $isTeacher = ($notice['source'] ?? 'admin') === 'teacher';
            $icons = ['exam'=>'📝','admission'=>'🎓','events'=>'📅','holiday'=>'🏖','general'=>'📌'];
        @endphp

        <div class="notice-card {{ $isTeacher ? 'teacher-card' : '' }}" data-cat="{{ $notice['category'] }}">

            {{-- Image or Local Fallback Background --}}
            @if(!empty($notice['image']))
                <img class="notice-card-img" src="{{ asset($notice['image']) }}" alt="{{ $notice['title'] }}" loading="lazy">
            @else
                <div class="notice-card-img-placeholder">
                    {{ $icons[$notice['category']] ?? '📢' }}
                </div>
            @endif

            <div class="notice-card-body">
                <div class="notice-card-meta">
                    <span class="cat-badge {{ $notice['category'] }}">{{ $notice['category'] }}</span>
                    <span class="notice-date">📅 {{ \Carbon\Carbon::parse($notice['date'])->format('M d, Y') }}</span>

                    {{-- Source badge --}}
                    <span class="source-badge {{ $isTeacher ? 'teacher' : 'admin' }}">
                        {{ $isTeacher ? '👨‍🏫 Teacher' : '🏫 Admin' }}
                    </span>
                </div>

                <div class="notice-card-title">{{ $notice['title'] }}</div>
                <div class="notice-card-short">{{ Str::limit($notice['short'], 100) }}</div>

                {{-- Posted by line --}}
                <div class="notice-posted-by">
                    📌 Posted by <strong>{{ $notice['posted_by'] ?? 'Administration' }}</strong>
                </div>
            </div>

            <div class="notice-card-footer">
                <a href="{{ route('notices.show', $notice['id']) }}" class="btn-read-more">
                    Read More →
                </a>
            </div>

        </div>
    @empty
        <div class="pub-empty">
            <span>📭</span>
            No notices have been published yet. Check back soon.
        </div>
    @endforelse

    <div class="no-results" id="noResults">
        <span>🔍</span>
        No notices found in this category.
    </div>

</div>

<script>
const filterBtns = document.querySelectorAll('.filter-btn');
const cards      = document.querySelectorAll('.notice-card');
const noResults  = document.getElementById('noResults');

filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const cat = btn.dataset.cat;
        let visible = 0;

        cards.forEach(card => {
            const show = cat === 'all' || card.dataset.cat === cat;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        noResults.style.display = visible === 0 ? 'block' : 'none';
    });
});
</script>

@endsection
