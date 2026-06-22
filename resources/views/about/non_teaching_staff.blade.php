@extends('layouts.main')

@section('content')

<style>
/* ══ IMPORT (matches mgmt page) ══ */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap');

/* ══ VARIABLES — identical to mgmt page ══ */
:root {
    --navy:    #0a1f5c;
    --blue:    #1648c8;
    --accent:  #d3f705;
    --gold:    #f0a500;
    --light:   #f4f7fc;
    --card-bg: #ffffff;
    --text:    #1a2340;
    --muted:   #64748b;
    --radius:  16px;
}

body { font-family: 'DM Sans', sans-serif; }

/* ══ HERO ══ */
.staff-hero {
    position: relative;
    background:
        linear-gradient(160deg, rgba(10,31,92,0.92) 0%, rgba(0,0,0,0.75) 100%),
      url('{{ asset('assets/images/non-teaching-staff.jpg') }}');
    background-size: cover;
    background-position: center;
    color: #fff;
    padding: 90px 20px 80px;
    text-align: center;
    overflow: hidden;
}

.staff-hero::before {
    content: '';
    position: absolute;
    bottom: -2px; left: 0; right: 0;
    height: 60px;
    background: var(--light);
    clip-path: ellipse(55% 100% at 50% 100%);
}

.staff-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(26px, 5vw, 52px);
    font-weight: 900;
    letter-spacing: -0.5px;
    margin-bottom: 10px;
    animation: heroFade 0.8s ease both;
}

.staff-hero p {
    font-size: clamp(14px, 2vw, 18px);
    color: rgba(255,255,255,0.75);
    animation: heroFade 0.8s 0.2s ease both;
}

.hero-badge {
    display: inline-block;
    background: var(--accent);
    color: var(--navy);
    font-weight: 800;
    font-size: 12px;
    padding: 4px 14px;
    border-radius: 30px;
    margin-bottom: 14px;
    letter-spacing: 1px;
    text-transform: uppercase;
    animation: heroFade 0.8s 0.1s ease both;
}

@keyframes heroFade {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ══ STATS BAR ══ */
.stats-bar {
    background: linear-gradient(90deg, var(--blue), var(--navy));
    color: #fff;
    padding: 28px 0;
    text-align: center;
}

.stat-item .num {
    font-family: 'Playfair Display', serif;
    font-size: 36px;
    font-weight: 900;
    color: var(--accent);
    line-height: 1;
}

.stat-item .lbl {
    font-size: 12px;
    color: rgba(255,255,255,0.7);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 4px;
}

.stat-divider {
    width: 1px;
    background: rgba(255,255,255,0.15);
    height: 50px;
}

/* ══ SECTION HEADER ══ */
.section-header {
    text-align: center;
    margin: 60px 0 36px;
}

.section-header .label {
    display: inline-block;
    background: rgba(22,72,200,0.10);
    color: var(--blue);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 4px 14px;
    border-radius: 30px;
    margin-bottom: 10px;
}

.section-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(22px, 3.5vw, 34px);
    font-weight: 900;
    color: var(--navy);
    margin-bottom: 12px;
}

.section-header .underline {
    width: 70px;
    height: 4px;
    background: linear-gradient(90deg, var(--blue), var(--accent));
    border-radius: 4px;
    margin: 0 auto;
}

/* ══ SEARCH BAR ══ */
.staff-search-wrap {
    max-width: 460px;
    margin: 0 auto 40px;
    position: relative;
}

.staff-search-wrap input {
    width: 100%;
    padding: 12px 20px 12px 46px;
    border: 2px solid rgba(22,72,200,0.15);
    border-radius: 40px;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    color: var(--text);
    background: #fff;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.staff-search-wrap input:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 4px rgba(22,72,200,0.08);
}

.staff-search-wrap .search-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 16px;
    pointer-events: none;
}

/* ══ STAFF CARDS ══ */
.staff-card {
    background: var(--card-bg);
    border-radius: var(--radius);
    box-shadow: 0 4px 24px rgba(10,31,92,0.08);
    padding: 28px 20px 22px;
    text-align: center;
    position: relative;
    transition: transform 0.3s, box-shadow 0.3s;
    height: 100%;
    border: 1px solid rgba(22,72,200,0.06);
    overflow: hidden;
}

.staff-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--blue), var(--accent));
    opacity: 0;
    transition: opacity 0.3s;
}

.staff-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 40px rgba(10,31,92,0.14);
}

.staff-card:hover::before { opacity: 1; }

.staff-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--blue);
    margin: 0 auto 14px;
    display: block;
    transition: border-color 0.3s;
}

.staff-card:hover .staff-avatar { border-color: var(--accent); }

.staff-avatar-fallback {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: var(--navy);
    border: 4px solid var(--blue);
    margin: 0 auto 14px;
    display: none;
    align-items: center;
    justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    font-weight: 700;
    color: var(--accent);
}

.role-badge {
    position: absolute;
    top: 14px;
    right: 14px;
    font-size: 10px;
    font-weight: 800;
    padding: 3px 10px;
    border-radius: 20px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.badge-admin    { background: var(--blue);   color: #fff; }
.badge-nurse    { background: #28a745;       color: #fff; }
.badge-library  { background: #6f42c1;       color: #fff; }
.badge-security { background: #dc3545;       color: #fff; }
.badge-account  { background: var(--gold);   color: #5a3a00; }

.staff-name {
    font-family: 'Playfair Display', serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 4px;
    line-height: 1.3;
}

.staff-name-prefix {
    font-family: 'DM Sans', sans-serif;
    font-weight: 400;
    font-size: 12px;
    color: var(--muted);
}

.staff-role {
    font-size: 12px;
    font-weight: 600;
    color: var(--blue);
    margin-bottom: 16px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-fb {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 16px;
    background: #1877f2;
    color: #fff;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s;
    font-family: 'DM Sans', sans-serif;
}

.btn-fb:hover { background: #0d5cbf; color: #fff; transform: scale(1.04); text-decoration: none; }

/* ══ EMPTY STATE ══ */
.staff-empty {
    display: none;
    text-align: center;
    padding: 48px 20px;
    color: var(--muted);
    font-size: 15px;
}

/* ══ FADE-UP ANIMATION ══ */
.fade-up {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 0.5s ease, transform 0.5s ease;
}
.fade-up.visible {
    opacity: 1;
    transform: translateY(0);
}
</style>

{{-- ══ HERO ══ --}}
<div class="staff-hero">
    <div class="hero-badge">🏢 Non-Teaching Staff</div>
    <h1>Administrative & Support Staff</h1>
    <p>Shree Saraswati Secondary School, Damak-9, Jhapa</p>
</div>

{{-- ══ STATS BAR ══ --}}
<div class="stats-bar">
    <div class="container">
        <div class="d-flex justify-content-center align-items-center gap-4 flex-wrap">
            <div class="stat-item">
                <div class="num" id="visible-count">10</div>
                <div class="lbl">Total Staff</div>
            </div>
            <div class="stat-divider d-none d-sm-block"></div>
            <div class="stat-item">
                <div class="num">6</div>
                <div class="lbl">Admin Roles</div>
            </div>
            <div class="stat-divider d-none d-sm-block"></div>
            <div class="stat-item">
                <div class="num">4</div>
                <div class="lbl">Support Roles</div>
            </div>
            <div class="stat-divider d-none d-sm-block"></div>
            <div class="stat-item">
                <div class="num">2083</div>
                <div class="lbl">Current Session</div>
            </div>
        </div>
    </div>
</div>

@php
$staff = [
    [
        "name"     => "Niraj Kumar Thakur",
        "prefix"   => "Shree",
        "role"     => "Computer Operator / Accounts",
        "image"    => asset('assets/images/niraj_kumar_thakur.jpg'),
        "facebook" => "https://www.facebook.com/profile.php?id=100089767585357",
        "badge"    => "account",
        "blabel"   => "Accounts"
    ],
    [
        "name"     => "Lila Ban Bharati",
        "prefix"   => "Shree",
        "role"     => "Accountant",
        "image"    => asset('assets/images/lila_ban_bharati.jpg'),
        "facebook" => "https://www.facebook.com/lila.ban.902",
        "badge"    => "account",
        "blabel"   => "Accounts"
    ],
    [
        "name"     => "Milan B.K.",
        "prefix"   => "Shree",
        "role"     => "Lab Assistant / Administration",
        "image"    => asset('assets/images/milan_bk.jpg'),
        "facebook" => "https://www.facebook.com/natureguys123",
        "badge"    => "admin",
        "blabel"   => "Lab / Admin"
    ],
    [
        "name"     => "Radha Rijal",
        "prefix"   => "Shree",
        "role"     => "Librarian",
        "image"    => asset('assets/images/radha_rijal.jpg'),
        "facebook" => "https://www.facebook.com/radha.rijalchapagai",
        "badge"    => "library",
        "blabel"   => "Library"
    ],
    [
        "name"     => "Sita Adhikari",
        "prefix"   => "Shree",
        "role"     => "School Nurse",
        "image"    => asset('assets/images/sita_adhikari.jpg'),
        "facebook" => "https://www.facebook.com/sita.adhikari.1865",
        "badge"    => "nurse",
        "blabel"   => "Nurse"
    ],
    [
        "name"     => "Shyam Bahadur Basnet",
        "prefix"   => "Shree",
        "role"     => "Office Assistant",
        "image"    => asset('assets/images/shyam_basnet.jpg'),
        "facebook" => "https://www.facebook.com/profile.php?id=61563147270632",
        "badge"    => "admin",
        "blabel"   => "Admin"
    ],
    [
        "name"     => "Pijgala Pokhrel",
        "prefix"   => "Shree",
        "role"     => "Office Assistant",
        "image"    => asset('assets/images/pijgala_pokhrel.jpg'),
        "facebook" => "https://facebook.com/pijgala",
        "badge"    => "admin",
        "blabel"   => "Admin"
    ],
    [
        "name"     => "Uma Tamang",
        "prefix"   => "Shree",
        "role"     => "Caretaker / Office Assistant",
        "image"    => asset('assets/images/uma_tamang.jpg'),
        "facebook" => "https://facebook.com/uma",
        "badge"    => "admin",
        "blabel"   => "Admin"
    ],
    [
        "name"     => "Laxmi Majhi",
        "prefix"   => "Shree",
        "role"     => "Sweeper / Office Assistant",
        "image"    => asset('assets/images/laxmi_majhi.jpg'),
        "facebook" => "https://www.facebook.com/laxmi.majhi.912385",
        "badge"    => "admin",
        "blabel"   => "Support"
    ],
    [
        "name"     => "Durgabahadur Thapa",
        "prefix"   => "Shree",
        "role"     => "Security Guard / Peon",
        "image"    => asset('assets/images/durgabahadur_thapa.jpg'),
        "facebook" => "https://facebook.com/durga",
        "badge"    => "security",
        "blabel"   => "Security"
    ],
];
@endphp

<div style="background: var(--light); padding-bottom: 40px;">
<div class="container">

    <div class="section-header fade-up">
        <div class="label">✦ Session 2082</div>
        <h2>Non-Teaching & Administrative Staff</h2>
        <div class="underline"></div>
    </div>

    {{-- Search --}}
    <div class="staff-search-wrap fade-up">
        <span class="search-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
        </span>
        <input
            type="text"
            id="staff-search"
            placeholder="Search by name or role…"
            oninput="filterStaff()"
            aria-label="Search staff"
        />
    </div>

    {{-- Grid --}}
    <div class="row g-4" id="staff-grid">
        @foreach($staff as $i => $s)
        @php $initials = implode('', array_map(fn($w) => strtoupper($w[0]), array_slice(explode(' ', $s['name']), 0, 2))); @endphp
        <div class="col-md-4 col-lg-3 fade-up staff-item"
             data-search="{{ strtolower($s['name'] . ' ' . $s['role']) }}"
             style="transition-delay: {{ $i * 0.07 }}s">
            <div class="staff-card h-100">

                @if($s['badge'])
                <span class="role-badge badge-{{ $s['badge'] }}">{{ $s['blabel'] }}</span>
                @endif

                <img
                    src="{{ $s['image'] }}"
                    class="staff-avatar"
                    alt="{{ $s['prefix'] }} {{ $s['name'] }}"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                >
                <div class="staff-avatar-fallback">{{ $initials }}</div>

                <div class="staff-name">
                    <span class="staff-name-prefix">{{ $s['prefix'] }} </span>{{ $s['name'] }}
                </div>
                <div class="staff-role">{{ $s['role'] }}</div>

                <a href="{{ $s['facebook'] }}" target="_blank" rel="noopener" class="btn-fb">
                    <i class="fab fa-facebook"></i> Facebook
                </a>

            </div>
        </div>
        @endforeach
    </div>

    <p class="staff-empty" id="staff-empty">No staff members match your search.</p>

</div>
</div>

<script>
// Live search filter
function filterStaff() {
    const q = document.getElementById('staff-search').value.toLowerCase().trim();
    const items = document.querySelectorAll('.staff-item');
    let visible = 0;
    items.forEach(item => {
        const match = !q || item.dataset.search.includes(q);
        item.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('visible-count').textContent = visible;
    document.getElementById('staff-empty').style.display = visible === 0 ? 'block' : 'none';
}

// Scroll-triggered fade-in (same as mgmt page)
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.classList.add('visible');
            observer.unobserve(e.target);
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
</script>

@endsection
