@extends('layouts.main')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

{{-- ── HERO BANNER ── --}}
<div class="ts-hero">
    <div class="ts-hero-overlay"></div>
    <div class="ts-hero-content">
        <span class="ts-eyebrow">Saraswati Secondary School</span>
        <h1>Technical Stream</h1>
        <p>Computer Engineering · Science · Technology · Mathematics</p>
        <div class="ts-hero-badges">
            <span class="ts-badge"><i class="fa fa-computer"></i> Computer Engineering</span>
            <span class="ts-badge"><i class="fa fa-flask"></i> Practical Labs</span>
            <span class="ts-badge"><i class="fa fa-award"></i> Government Approved</span>
        </div>
        <a href="{{ url('/entrance?stream=technical') }}" class="ts-apply-btn">
            <i class="fa fa-file-pen"></i> Apply Now
        </a>
    </div>
    <div class="ts-hero-scroll"><i class="fa fa-chevron-down"></i></div>
</div>

{{-- ── INTRO STRIP ── --}}
<div class="ts-intro-strip">
    <div class="ts-container">
        <div class="ts-intro-grid">
            <div class="ts-intro-item">
                <i class="fa fa-code"></i>
                <div><strong>Web Development</strong><span>HTML, CSS, JS & More</span></div>
            </div>
            <div class="ts-intro-item">
                <i class="fa fa-database"></i>
                <div><strong>DBMS</strong><span>Database Management</span></div>
            </div>
            <div class="ts-intro-item">
                <i class="fa fa-microchip"></i>
                <div><strong>Microprocessor</strong><span>Hardware & Systems</span></div>
            </div>
            <div class="ts-intro-item">
                <i class="fa fa-laptop-code"></i>
                <div><strong>Programming</strong><span>Java, C & OOP</span></div>
            </div>
        </div>
    </div>
</div>

{{-- ── PROGRAM OVERVIEW ── --}}
<section class="ts-section ts-overview-section">
    <div class="ts-container">
        <div class="ts-about-grid">

            <div class="ts-img-col" data-animate="fade-left">
                <div class="ts-img-stack">
                    <img class="ts-img-main" src="{{ asset('assets/images/technical-student.jpg') }}" alt="Technical Stream">
                    <div class="ts-img-float">
                        <i class="fa fa-computer"></i>
                        <span>Hands-on Technical Education</span>
                    </div>
                </div>
            </div>

            <div class="ts-about-content" data-animate="fade-right">
                <div class="ts-section-eyebrow">About the Program</div>
                <h2 class="ts-section-title">Build Your Technical<br>Future Here</h2>
                <div class="ts-gold-line"></div>
                <p class="ts-lead">
                    Our Technical Stream (Computer Engineering) is one of the most sought-after
                    programs in Koshi Province, offering cutting-edge education in computing,
                    electronics, and engineering fundamentals.
                </p>
                <p class="ts-body">
                    Students gain <strong>practical, hands-on experience</strong> in our
                    AC-equipped computer lab with high-speed PCs and interactive panel boards.
                    From web design to microprocessors, our curriculum is aligned with
                    Nepal's technical education standards and industry needs.
                </p>
                <div class="ts-features">
                    <div class="ts-feature"><i class="fa-solid fa-circle-check"></i> AC Computer Lab</div>
                    <div class="ts-feature"><i class="fa-solid fa-circle-check"></i> High Speed Internet</div>
                    <div class="ts-feature"><i class="fa-solid fa-circle-check"></i> Interactive Panel Boards</div>
                    <div class="ts-feature"><i class="fa-solid fa-circle-check"></i> Expert Faculty</div>
                    <div class="ts-feature"><i class="fa-solid fa-circle-check"></i> Project-Based Learning</div>
                    <div class="ts-feature"><i class="fa-solid fa-circle-check"></i> Government Approved</div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── SUBJECTS & FACILITIES ── --}}
<section class="ts-section ts-subjects-section">
    <div class="ts-container">
        <div class="ts-section-head">
            <div class="ts-section-eyebrow">Curriculum</div>
            <h2 class="ts-section-title">Subjects & Facilities</h2>
            <p class="ts-section-sub">A comprehensive technical education program</p>
            <div class="ts-gold-line"></div>
        </div>

        <div class="ts-cards-grid">

            <div class="ts-card" data-animate="fade-up">
                <div class="ts-card-icon" style="background:linear-gradient(135deg,#0b1f5e,#1a3a9c)">
                    <i class="fa fa-book-open"></i>
                </div>
                <h3>Core Subjects</h3>
                <ul class="ts-list">
                    <li><i class="fa fa-check"></i> Web Design &amp; Development</li>
                    <li><i class="fa fa-check"></i> Database Management (DBMS)</li>
                    <li><i class="fa fa-check"></i> Microprocessor</li>
                    <li><i class="fa fa-check"></i> Computer Organisation &amp; Architecture</li>
                    <li><i class="fa fa-check"></i> Operating System</li>
                    <li><i class="fa fa-check"></i> Software Development</li>
                    <li><i class="fa fa-check"></i> Java Programming</li>
                    <li><i class="fa fa-check"></i> C Programming &amp; OOP</li>
                    <li><i class="fa fa-check"></i> Hardware &amp; Networking</li>
                    <li><i class="fa fa-check"></i> Electro System</li>
                    <li><i class="fa fa-check"></i> Mathematics</li>
                    <li><i class="fa fa-check"></i> English</li>
                </ul>
            </div>

            <div class="ts-card" data-animate="fade-up" style="--delay:.1s">
                <div class="ts-card-icon" style="background:linear-gradient(135deg,#27ae60,#2ecc71)">
                    <i class="fa fa-flask"></i>
                </div>
                <h3>Lab & Practical Work</h3>
                <ul class="ts-list">
                    <li><i class="fa fa-check"></i> Practical Lab Sessions</li>
                    <li><i class="fa fa-check"></i> Computer Repairing</li>
                    <li><i class="fa fa-check"></i> Project Work</li>
                    <li><i class="fa fa-check"></i> Viva Voce</li>
                    <li><i class="fa fa-check"></i> Technical Workshop</li>
                    <li><i class="fa fa-check"></i> Live Coding Sessions</li>
                </ul>
                <h3 style="margin-top:22px;">Facilities</h3>
                <ul class="ts-list">
                    <li><i class="fa fa-check"></i> AC Computer Lab</li>
                    <li><i class="fa fa-check"></i> High-Speed Internet</li>
                    <li><i class="fa fa-check"></i> High-Speed PCs</li>
                    <li><i class="fa fa-check"></i> Interactive Panel Board</li>
                    <li><i class="fa fa-check"></i> Library Access</li>
                    <li><i class="fa fa-check"></i> Free Counseling</li>
                </ul>
            </div>

            <div class="ts-card" data-animate="fade-up" style="--delay:.2s">
                <div class="ts-card-icon" style="background:linear-gradient(135deg,#f5a623,#d4870a)">
                    <i class="fa fa-briefcase"></i>
                </div>
                <h3>Career Opportunities</h3>
                <div class="ts-career-grid">
                    <div class="ts-career-item"><i class="fa fa-code"></i> Web Developer</div>
                    <div class="ts-career-item"><i class="fa fa-network-wired"></i> Network Engineer</div>
                    <div class="ts-career-item"><i class="fa fa-database"></i> DBA / Data Analyst</div>
                    <div class="ts-career-item"><i class="fa fa-laptop"></i> IT Professional</div>
                    <div class="ts-career-item"><i class="fa fa-microchip"></i> Hardware Engineer</div>
                    <div class="ts-career-item"><i class="fa fa-globe"></i> Freelancer</div>
                    <div class="ts-career-item"><i class="fa fa-graduation-cap"></i> IOE / CTEVT</div>
                    <div class="ts-career-item"><i class="fa fa-robot"></i> Software Developer</div>
                </div>

                <h3 style="margin-top:22px;">Why Choose Us?</h3>
                <ul class="ts-list">
                    <li><i class="fa fa-check"></i> Scholarships Available</li>
                    <li><i class="fa fa-check"></i> Expert &amp; Qualified Teachers</li>
                    <li><i class="fa fa-check"></i> Smart &amp; Practical Learning</li>
                    <li><i class="fa fa-check"></i> 100% SEE Pass Rate</li>
                </ul>
            </div>

        </div>
    </div>
</section>

{{-- ── TEACHERS ── --}}
<section class="ts-section ts-staff-section">
    <div class="ts-container">
        <div class="ts-section-head">
            <div class="ts-section-eyebrow">Our Faculty</div>
            <h2 class="ts-section-title">Technical Stream Teachers</h2>
            <p class="ts-section-sub">Qualified and experienced educators dedicated to your success</p>
            <div class="ts-gold-line"></div>
        </div>

        @php
$teachers = [
    ["Shree Tikaram Dahal",       "Technical Incharge",    "Computer",    asset('assets/images/tikaram_dahal.jpg'),        "https://www.facebook.com/dip.dahal.3", true],
    ["Shree Yogendra Acharya",     "Teacher",               "Physics",     asset('assets/images/yogendra_acharya.jpg'),     "https://www.facebook.com/acharya.yogendra.2025", false],
    ["Shree Dipak Bhattarai",      "Teacher",               "Chemistry",   asset('assets/images/dipak_bhattarai.jpg'),      "https://www.facebook.com/deepak.bhattarai.7330", false],
    ["Sumit Kumar Shah",           "Teacher",               "Computer",    asset('assets/images/sumit_kumar_shah.jpg'),     "https://www.facebook.com/sumit.shah.631953", false],
    ["Shree Manoj Gajurel",        "Teacher",               "Science",     asset('assets/images/manoj_gajurel.jpg'),        "https://www.facebook.com/manoj.gajurel", false],
    ["Shree Vishnu Gurung",        "Teacher",               "Electronics", asset('assets/images/bishnu_gurung.jpg'),        "https://www.facebook.com/bishnubgurung", false],
    ["Shree Laxman Pandey",        "Teacher",               "Computer",    asset('assets/images/laxman_pandey.jpg'),        "https://www.facebook.com/laxman.panday.96", false],
    ["Shree Santosh Kumar Thakur", "Teacher",               "English",     asset('assets/images/santosh_kumar_thakur.jpg'), "https://www.facebook.com/santosh.thakur.917719", false],
    ["Shree Sanjaya Chhetri",       "Teacher",               "Electronics", asset('assets/images/sanjaya_chhetri.jpg'),       "https://www.facebook.com/chetri.sanjay", false],
    ["Shree Prakash Pokhrel",       "Teacher",               "Computer",    asset('assets/images/prakash_pokhrel.jpg'),       "https://www.facebook.com/Prakashpokhrel49", false],
];

$subjectColors = [
    'Computer'    => '#1a3a9c',
    'Physics'     => '#c0392b',
    'Chemistry'   => '#27ae60',
    'Electronics' => '#f5a623',
    'Science'     => '#8e44ad',
    'English'     => '#2980b9',
];
@endphp

       {{-- COORDINATOR SPOTLIGHT --}}
@foreach($teachers as $i => $t)
  @if($t[5])
    <div class="ts-coordinator-card" data-animate="fade-up">
                <div class="ts-coord-img-wrap">
                    <img src="{{ $t[3] }}"
                         alt="{{ $t[0] }}"
                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($t[0]) }}&background=0b1f5e&color=fff&size=200'">
                    <div class="ts-coord-crown"><i class="fa fa-star"></i> Technical Incharge</div>
                </div>
                <div class="ts-coord-info">
                    <h3>{{ $t[0] }}</h3>
                    <span class="ts-coord-subject" style="background:{{ $subjectColors[$t[2]] ?? '#1a3a9c' }}">
                        <i class="fa fa-computer"></i> {{ $t[2] }} Department
                    </span>
                    <p>Leading the Technical Stream as Technical Incharge, guiding students toward excellence in Computer Engineering and technology.</p>
                    <div class="ts-coord-badges">
                        <span><i class="fa fa-circle-check"></i> Technical Incharge</span>
                        <span><i class="fa fa-circle-check"></i> Industry Experienced</span>
                        <span><i class="fa fa-circle-check"></i> Student Mentor</span>
                    </div>
                    <a href="{{ $t[4] }}" target="_blank" class="ts-fb-btn">
                        <i class="fab fa-facebook-f"></i> Connect on Facebook
                    </a>
                </div>
            </div>
            @endif
        @endforeach

       {{-- TEACHER GRID --}}
<div class="ts-staff-grid">
    @foreach($teachers as $i => $t)
      @if(!$t[5])
                <div class="ts-staff-card" data-animate="fade-up" style="--delay:{{ ($i % 5) * 0.08 }}s">
                    <div class="ts-staff-img-wrap">
                        <img src="{{ $t[3] }}"
                             alt="{{ $t[0] }}"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($t[0]) }}&background=0b1f5e&color=fff&size=200'">
                        <div class="ts-subject-tag"
                             style="background:{{ $subjectColors[$t[2]] ?? '#1a3a9c' }}">
                            {{ $t[2] }}
                        </div>
                    </div>
                    <div class="ts-staff-info">
                        <h4>{{ $t[0] }}</h4>
                        <span class="ts-staff-role">{{ $t[1] }}</span>
                        <a href="{{ $t[4] }}" target="_blank" class="ts-staff-fb">
                            <i class="fab fa-facebook-f"></i> Connect
                        </a>
                    </div>
                </div>
                @endif
            @endforeach
        </div>

    </div>
</section>

{{-- ── CTA ── --}}
<section class="ts-cta-section">
    <div class="ts-cta-overlay"></div>
    <div class="ts-container ts-cta-inner">
        <div data-animate="fade-up">
            <div class="ts-section-eyebrow" style="color:var(--ts-gold)">Enroll Today</div>
            <h2 style="font-family:'Playfair Display',serif;font-size:38px;color:#fff;margin:10px 0 14px;">
                Build Your Technical Future Today
            </h2>
            <p style="color:rgba(255,255,255,.75);font-size:16px;max-width:560px;margin:0 auto 32px;">
                Join Saraswati Secondary School's Technical Stream and gain the skills
                to thrive in today's technology-driven world.
            </p>
            <div class="ts-cta-btns">
                <a href="{{ url('/entrance?stream=technical') }}" class="ts-cta-btn gold">
                    <i class="fa fa-file-pen"></i> Apply Now
                </a>
                <a href="tel:023570620" class="ts-cta-btn outline">
                    <i class="fa fa-phone"></i> Call: 023-570620
                </a>
                <a href="https://facebook.com/saraswatidamak2024" target="_blank" class="ts-cta-btn fb">
                    <i class="fab fa-facebook-f"></i> Facebook
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═══ STYLES ═══ --}}
<style>
    :root {
        --ts-navy:    #0b1f5e;
        --ts-royal:   #1a3a9c;
        --ts-gold:    #f5a623;
        --ts-gold-dk: #d4870a;
        --ts-crimson: #c0392b;
        --ts-success: #27ae60;
        --ts-light:   #f7f9fc;
        --ts-white:   #ffffff;
        --ts-text:    #2c3e50;
        --ts-muted:   #7f8c8d;
        --ts-shadow:  0 20px 60px rgba(11,31,94,.13);
        --ts-shadow-sm: 0 8px 30px rgba(11,31,94,.08);
        --ts-radius:  16px;
        --ts-trans:   all .3s cubic-bezier(.25,.46,.45,.94);
    }

    /* ── HERO ── */
    .ts-hero {
        position: relative; height: 540px;
        background: url('{{ asset('assets/images/technical.jpg') }}') center/cover no-repeat;
        display: flex; align-items: center; justify-content: center;
        text-align: center; overflow: hidden;
    }
    .ts-hero-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(135deg, rgba(11,31,94,.90), rgba(26,58,156,.68));
    }
    .ts-hero-content {
        position: relative; z-index: 2;
        max-width: 780px; padding: 0 24px;
        animation: tsFadeUp .9s ease both;
    }
    .ts-eyebrow {
        display: inline-block;
        text-transform: uppercase; letter-spacing: 3px;
        font-size: 12px; font-weight: 700; color: var(--ts-gold);
        margin-bottom: 16px;
        border: 1px solid rgba(245,166,35,.4);
        padding: 6px 18px; border-radius: 30px;
    }
    .ts-hero-content h1 {
        font-family: 'Playfair Display', serif;
        font-size: 56px; font-weight: 900;
        color: #fff; line-height: 1.1; margin-bottom: 14px;
        text-shadow: 0 4px 20px rgba(0,0,0,.3);
    }
    .ts-hero-content > p {
        font-size: 18px; color: rgba(255,255,255,.82); margin-bottom: 24px;
    }
    .ts-hero-badges { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; margin-bottom: 28px; }
    .ts-badge {
        background: rgba(255,255,255,.12); backdrop-filter: blur(6px);
        border: 1px solid rgba(255,255,255,.2);
        color: #fff; padding: 8px 18px; border-radius: 30px;
        font-size: 13px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 7px;
    }
    .ts-apply-btn {
        display: inline-flex; align-items: center; gap: 9px;
        background: var(--ts-gold); color: var(--ts-navy);
        padding: 14px 32px; border-radius: 10px;
        font-weight: 700; font-size: 16px; text-decoration: none;
        transition: var(--ts-trans);
    }
    .ts-apply-btn:hover { background: var(--ts-gold-dk); transform: translateY(-3px); box-shadow: 0 12px 30px rgba(245,166,35,.4); }
    .ts-hero-scroll {
        position: absolute; bottom: 24px; left: 50%; transform: translateX(-50%);
        color: rgba(255,255,255,.5); font-size: 18px;
        animation: tsBounce 2s infinite; z-index: 2;
    }
    @keyframes tsBounce { 0%,100%{transform:translateX(-50%) translateY(0)} 50%{transform:translateX(-50%) translateY(8px)} }

    /* ── INTRO STRIP ── */
    .ts-intro-strip {
        background: var(--ts-navy); padding: 28px 0;
        border-bottom: 3px solid rgba(245,166,35,.35);
    }
    .ts-intro-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 20px; }
    .ts-intro-item {
        display: flex; align-items: center; gap: 14px;
        color: #fff; padding: 14px 18px;
        border-right: 1px solid rgba(255,255,255,.12);
    }
    .ts-intro-item:last-child { border-right: none; }
    .ts-intro-item i { font-size: 26px; color: var(--ts-gold); flex-shrink: 0; }
    .ts-intro-item strong { display: block; font-size: 14px; font-weight: 700; }
    .ts-intro-item span { font-size: 12px; color: rgba(255,255,255,.6); }

    /* ── CONTAINER ── */
    .ts-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

    /* ── SECTION SHARED ── */
    .ts-section { padding: 86px 0; }
    .ts-section-eyebrow {
        display: inline-block; text-transform: uppercase;
        letter-spacing: 2px; font-size: 12px; font-weight: 700;
        color: var(--ts-gold); margin-bottom: 10px;
    }
    .ts-section-title {
        font-family: 'Playfair Display', serif;
        font-size: 38px; font-weight: 900;
        color: var(--ts-navy); margin: 0 0 10px; line-height: 1.15;
    }
    .ts-section-sub { color: var(--ts-muted); font-size: 16px; }
    .ts-section-head { text-align: center; margin-bottom: 52px; }
    .ts-gold-line {
        display: inline-block; width: 56px; height: 3px;
        background: var(--ts-gold); border-radius: 2px; margin-top: 14px;
    }

    /* ── OVERVIEW ── */
    .ts-overview-section { background: #fff; }
    .ts-about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center; }
    .ts-img-stack { position: relative; }
    .ts-img-main { width: 100%; border-radius: var(--ts-radius); box-shadow: var(--ts-shadow); display: block; }
    .ts-img-float {
        position: absolute; bottom: -18px; right: -18px;
        background: var(--ts-gold); color: var(--ts-navy);
        padding: 18px 22px; border-radius: 14px;
        box-shadow: 0 12px 35px rgba(245,166,35,.4);
        font-size: 13px; font-weight: 700; max-width: 200px;
        text-align: center; line-height: 1.4;
    }
    .ts-img-float i { display: block; font-size: 22px; margin-bottom: 6px; }
    .ts-about-content .ts-section-title { font-size: 34px; }
    .ts-about-content .ts-gold-line { display: block; margin: 14px 0 22px; }
    .ts-lead { color: var(--ts-crimson); font-weight: 700; font-size: 17px; margin-bottom: 14px; line-height: 1.6; }
    .ts-body { color: var(--ts-muted); line-height: 1.85; font-size: 15px; margin-bottom: 26px; }
    .ts-features { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .ts-feature { display: flex; align-items: center; gap: 9px; font-size: 14px; font-weight: 600; color: var(--ts-text); }
    .ts-feature i { color: var(--ts-success); font-size: 15px; }

    /* ── SUBJECTS ── */
    .ts-subjects-section { background: var(--ts-light); }
    .ts-cards-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 24px; }
    .ts-card {
        background: #fff; border-radius: 20px; padding: 36px;
        box-shadow: var(--ts-shadow-sm); transition: var(--ts-trans);
        animation: tsFadeUp .6s ease both; animation-delay: var(--delay,0s);
    }
    .ts-card:hover { transform: translateY(-6px); box-shadow: var(--ts-shadow); }
    .ts-card-icon {
        width: 60px; height: 60px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center; margin-bottom: 20px;
    }
    .ts-card-icon i { font-size: 24px; color: #fff; }
    .ts-card h3 { font-family: 'Playfair Display', serif; font-size: 20px; color: var(--ts-navy); margin-bottom: 16px; }
    .ts-list { list-style: none; padding: 0; margin: 0; }
    .ts-list li {
        display: flex; align-items: center; gap: 9px;
        font-size: 14px; color: var(--ts-text);
        padding: 6px 0; border-bottom: 1px dashed #eee;
    }
    .ts-list li:last-child { border-bottom: none; }
    .ts-list li i { color: var(--ts-success); font-size: 13px; flex-shrink: 0; }
    .ts-career-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 4px; }
    .ts-career-item {
        background: var(--ts-light); border-radius: 8px;
        padding: 10px 12px; font-size: 13px; font-weight: 600;
        color: var(--ts-navy); display: flex; align-items: center; gap: 7px;
    }
    .ts-career-item i { color: var(--ts-gold-dk); }

    /* ── STAFF ── */
    .ts-staff-section { background: #fff; }

    /* COORDINATOR */
    .ts-coordinator-card {
        display: grid; grid-template-columns: 320px 1fr;
        gap: 48px; align-items: center;
        background: linear-gradient(135deg, var(--ts-navy), var(--ts-royal));
        border-radius: 24px; padding: 44px;
        margin-bottom: 48px; box-shadow: var(--ts-shadow);
        animation: tsFadeUp .6s ease both;
    }
    .ts-coord-img-wrap { position: relative; text-align: center; }
    .ts-coord-img-wrap img {
        width: 220px; height: 220px; border-radius: 50%;
        object-fit: cover; border: 5px solid var(--ts-gold);
        box-shadow: 0 12px 40px rgba(0,0,0,.3);
        display: inline-block;
    }
    .ts-coord-crown {
        position: absolute; top: -14px; left: 50%; transform: translateX(-50%);
        background: var(--ts-gold); color: var(--ts-navy);
        padding: 6px 20px; border-radius: 30px;
        font-size: 13px; font-weight: 700; white-space: nowrap;
        display: flex; align-items: center; gap: 6px;
        box-shadow: 0 4px 15px rgba(245,166,35,.5);
    }
    .ts-coord-info h3 {
        font-family: 'Playfair Display', serif;
        font-size: 30px; color: #fff; margin-bottom: 12px;
    }
    .ts-coord-subject {
        display: inline-flex; align-items: center; gap: 8px;
        color: #fff; padding: 7px 18px; border-radius: 30px;
        font-size: 13px; font-weight: 700; margin-bottom: 16px;
    }
    .ts-coord-info p { color: rgba(255,255,255,.75); font-size: 15px; line-height: 1.7; margin-bottom: 20px; }
    .ts-coord-badges { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px; }
    .ts-coord-badges span {
        background: rgba(255,255,255,.12); color: #fff;
        padding: 6px 14px; border-radius: 20px;
        font-size: 13px; font-weight: 600;
        display: flex; align-items: center; gap: 6px;
    }
    .ts-coord-badges span i { color: var(--ts-gold); }
    .ts-fb-btn {
        display: inline-flex; align-items: center; gap: 9px;
        background: #1877f2; color: #fff;
        padding: 12px 24px; border-radius: 10px;
        font-weight: 700; font-size: 15px; text-decoration: none;
        transition: var(--ts-trans);
    }
    .ts-fb-btn:hover { background: #1266d6; transform: translateY(-2px); }

    /* TEACHER GRID */
    .ts-staff-grid {
        display: grid; grid-template-columns: repeat(5,1fr); gap: 20px;
    }
    .ts-staff-card {
        background: #fff; border-radius: 18px; overflow: hidden;
        box-shadow: var(--ts-shadow-sm); transition: var(--ts-trans);
        border: 1px solid #eef2f7;
        animation: tsFadeUp .6s ease both; animation-delay: var(--delay,0s);
    }
    .ts-staff-card:hover { transform: translateY(-6px); box-shadow: var(--ts-shadow); }
    .ts-staff-img-wrap {
        position: relative;
        background: linear-gradient(135deg, var(--ts-navy), var(--ts-royal));
        padding: 28px 0 0; text-align: center;
    }
    .ts-staff-img-wrap img {
        width: 90px; height: 90px; border-radius: 50%;
        object-fit: cover; border: 3px solid var(--ts-gold);
        box-shadow: 0 6px 20px rgba(0,0,0,.2);
        display: inline-block;
    }
    .ts-subject-tag {
        position: absolute; top: 12px; right: 10px;
        color: #fff; padding: 3px 10px; border-radius: 20px;
        font-size: 11px; font-weight: 700;
    }
    .ts-staff-info {
        padding: 18px 16px; border-top: 3px solid var(--ts-gold);
        text-align: center;
    }
    .ts-staff-info h4 { font-family: 'Playfair Display', serif; font-size: 15px; color: var(--ts-navy); margin-bottom: 4px; }
    .ts-staff-role { display: block; font-size: 11px; color: var(--ts-muted); font-weight: 600; text-transform: uppercase; letter-spacing: .4px; margin-bottom: 12px; }
    .ts-staff-fb {
        display: inline-flex; align-items: center; gap: 6px;
        background: #1877f2; color: #fff;
        padding: 6px 14px; border-radius: 8px;
        font-size: 12px; font-weight: 600; text-decoration: none;
        transition: var(--ts-trans);
    }
    .ts-staff-fb:hover { background: #1266d6; transform: translateY(-1px); }

    /* ── CTA ── */
    .ts-cta-section {
        position: relative;
        background: url('{{ asset('assets/images/technical.jpg') }}') center/cover no-repeat;
        padding: 90px 0; text-align: center;
    }
    .ts-cta-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(135deg, rgba(11,31,94,.92), rgba(26,58,156,.80));
    }
    .ts-cta-inner { position: relative; z-index: 2; }
    .ts-cta-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
    .ts-cta-btn {
        display: inline-flex; align-items: center; gap: 9px;
        padding: 14px 28px; border-radius: 10px;
        font-weight: 700; font-size: 15px;
        text-decoration: none; transition: var(--ts-trans);
        border: 2px solid transparent;
    }
    .ts-cta-btn.gold { background: var(--ts-gold); color: var(--ts-navy); }
    .ts-cta-btn.gold:hover { background: var(--ts-gold-dk); transform: translateY(-3px); box-shadow: 0 12px 30px rgba(245,166,35,.4); }
    .ts-cta-btn.outline { border-color: rgba(255,255,255,.6); color: #fff; }
    .ts-cta-btn.outline:hover { background: rgba(255,255,255,.12); transform: translateY(-3px); }
    .ts-cta-btn.fb { background: #1877f2; color: #fff; }
    .ts-cta-btn.fb:hover { background: #1266d6; transform: translateY(-3px); }

    /* ── ANIMATIONS ── */
    @keyframes tsFadeUp { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }
    [data-animate] { opacity:0; transform:translateY(28px); transition:opacity .65s ease,transform .65s ease; }
    [data-animate="fade-left"]  { transform:translateX(-30px); }
    [data-animate="fade-right"] { transform:translateX(30px); }
    [data-animate].in-view { opacity:1; transform:translate(0,0); }

    /* ── RESPONSIVE ── */
    @media(max-width:1200px) {
        .ts-staff-grid { grid-template-columns: repeat(4,1fr); }
    }
    @media(max-width:1024px) {
        .ts-cards-grid { grid-template-columns: 1fr 1fr; }
        .ts-staff-grid { grid-template-columns: repeat(3,1fr); }
        .ts-coordinator-card { grid-template-columns: 240px 1fr; gap: 32px; padding: 32px; }
        .ts-coord-img-wrap img { width: 180px; height: 180px; }
    }
    @media(max-width:992px) {
        .ts-about-grid { grid-template-columns: 1fr; }
        .ts-intro-grid { grid-template-columns: repeat(2,1fr); }
        .ts-coordinator-card { grid-template-columns: 1fr; text-align: center; }
        .ts-coord-badges { justify-content: center; }
        .ts-hero-content h1 { font-size: 40px; }
        .ts-hero { height: 460px; }
        .ts-img-float { right: 0; bottom: -10px; }
    }
    @media(max-width:768px) {
        .ts-cards-grid { grid-template-columns: 1fr; }
        .ts-staff-grid { grid-template-columns: repeat(2,1fr); }
    }
    @media(max-width:600px) {
        .ts-intro-grid { grid-template-columns: 1fr; }
        .ts-hero-content h1 { font-size: 28px; }
        .ts-hero { height: 380px; }
        .ts-section-title { font-size: 28px; }
        .ts-features { grid-template-columns: 1fr; }
        .ts-cta-btns { flex-direction: column; align-items: center; }
        .ts-staff-grid { grid-template-columns: 1fr 1fr; }
    }
</style>

{{-- ═══ SCRIPTS ═══ --}}
<script>
    (function () {
        var els = document.querySelectorAll('[data-animate]');
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    var delay = e.target.style.getPropertyValue('--delay') || '0s';
                    setTimeout(function () {
                        e.target.classList.add('in-view');
                    }, parseFloat(delay) * 1000);
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        els.forEach(function (el) { io.observe(el); });
    })();
</script>

@endsection
