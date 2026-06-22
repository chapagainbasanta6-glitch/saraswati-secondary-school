@extends('layouts.main')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

{{-- ── HERO BANNER ── --}}
<div class="ac-hero">
    <div class="ac-hero-overlay"></div>
    <div class="ac-hero-content">
        <span class="ac-eyebrow">Saraswati Secondary School</span>
        <h1>Autism &amp; Inclusive<br>Support Centre</h1>
        <p>Koshi Province's Leading Centre for Special &amp; Inclusive Education</p>
        <div class="ac-hero-badges">
            <span class="ac-badge"><i class="fa fa-award"></i> Government Recognized</span>
            <span class="ac-badge"><i class="fa fa-heart"></i> Inclusive Learning</span>
            <span class="ac-badge"><i class="fa fa-users"></i> Expert Staff</span>
        </div>
    </div>
    <div class="ac-hero-scroll">
        <i class="fa fa-chevron-down"></i>
    </div>
</div>

{{-- ── INTRO STRIP ── --}}
<div class="ac-intro-strip">
    <div class="container">
        <div class="ac-intro-grid">
            <div class="ac-intro-item">
                <i class="fa fa-brain"></i>
                <div>
                    <strong>ASD Support</strong>
                    <span>Autism Spectrum Disorder</span>
                </div>
            </div>
            <div class="ac-intro-item">
                <i class="fa fa-eye-slash"></i>
                <div>
                    <strong>Visual Impairment</strong>
                    <span>Blindness Education</span>
                </div>
            </div>
            <div class="ac-intro-item">
                <i class="fa fa-ear-deaf"></i>
                <div>
                    <strong>Hearing Impairment</strong>
                    <span>Specialized Programs</span>
                </div>
            </div>
            <div class="ac-intro-item">
                <i class="fa fa-hands-helping"></i>
                <div>
                    <strong>Inclusive Learning</strong>
                    <span>Every Child Matters</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── ABOUT THE CENTRE ── --}}
<section class="ac-section ac-about-section">
    <div class="container">
        <div class="ac-about-grid">

            <div class="ac-about-img-col" data-animate="fade-left">
                <div class="ac-img-stack">
                <img class="ac-img-main" src="{{ asset('assets/images/autisim.jpg') }}" alt="Autism Centre">
                    <div class="ac-img-float">
                        <i class="fa fa-heart"></i>
                        <span>Every child deserves a chance to shine</span>
                    </div>
                </div>
            </div>

            <div class="ac-about-content" data-animate="fade-right">
                <div class="ac-section-eyebrow">About the Centre</div>
                <h2 class="ac-section-title">A Safe Space for<br>Every Learner</h2>
                <div class="ac-gold-line"></div>
                <p class="ac-lead">
                    Our Autism &amp; Inclusive Support Centre at Saraswati Secondary School is dedicated
                    to providing specialized education, therapy, and holistic support for children
                    with diverse learning needs.
                </p>
                <p class="ac-body">
                    Located in Damak-9, Jhapa, we are proud to be recognized as
                    <strong>Koshi Province's best Autism Support Centre</strong>, offering
                    individualized programs tailored to each child's unique strengths and challenges.
                    Our team of trained professionals works closely with families to ensure
                    every student reaches their fullest potential.
                </p>

                <div class="ac-features">
                    <div class="ac-feature"><i class="fa-solid fa-circle-check"></i> Individualized Education Plans (IEP)</div>
                    <div class="ac-feature"><i class="fa-solid fa-circle-check"></i> Speech &amp; Language Therapy</div>
                    <div class="ac-feature"><i class="fa-solid fa-circle-check"></i> Behavioral Support</div>
                    <div class="ac-feature"><i class="fa-solid fa-circle-check"></i> Sensory Integration Activities</div>
                    <div class="ac-feature"><i class="fa-solid fa-circle-check"></i> Parent Counseling Sessions</div>
                    <div class="ac-feature"><i class="fa-solid fa-circle-check"></i> Community Inclusion Programs</div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── SERVICES ── --}}
<section class="ac-section ac-services-section">
    <div class="container">
        <div class="ac-section-head">
            <div class="ac-section-eyebrow">What We Offer</div>
            <h2 class="ac-section-title">Our Services</h2>
            <p class="ac-section-sub">Comprehensive support programs for children with special needs</p>
            <div class="ac-gold-line"></div>
        </div>

        <div class="ac-services-grid">

            <div class="ac-service-card" data-animate="fade-up">
                <div class="ac-service-icon" style="background:linear-gradient(135deg,#0b1f5e,#1a3a9c)">
                    <i class="fa fa-brain"></i>
                </div>
                <h3>Autism Spectrum Disorder (ASD)</h3>
                <p>Specialized programs designed for children with ASD including structured routines, social skills training, and sensory-friendly environments.</p>
                <ul class="ac-service-list">
                    <li><i class="fa fa-check"></i> Applied Behavior Analysis (ABA)</li>
                    <li><i class="fa fa-check"></i> Social Skills Groups</li>
                    <li><i class="fa fa-check"></i> Play-Based Therapy</li>
                    <li><i class="fa fa-check"></i> Communication Support</li>
                </ul>
            </div>

            <div class="ac-service-card" data-animate="fade-up" style="--delay:.1s">
                <div class="ac-service-icon" style="background:linear-gradient(135deg,#c0392b,#e74c3c)">
                    <i class="fa fa-eye-slash"></i>
                </div>
                <h3>Visual Impairment Support</h3>
                <p>Dedicated programs for students with blindness or low vision, using tactile learning materials and assistive technology.</p>
                <ul class="ac-service-list">
                    <li><i class="fa fa-check"></i> Braille Literacy</li>
                    <li><i class="fa fa-check"></i> Orientation &amp; Mobility Training</li>
                    <li><i class="fa fa-check"></i> Assistive Technology</li>
                    <li><i class="fa fa-check"></i> Daily Living Skills</li>
                </ul>
            </div>

            <div class="ac-service-card" data-animate="fade-up" style="--delay:.2s">
                <div class="ac-service-icon" style="background:linear-gradient(135deg,#27ae60,#2ecc71)">
                    <i class="fa fa-ear-deaf"></i>
                </div>
                <h3>Hearing Impairment Programs</h3>
                <p>Tailored education for students with hearing impairments using sign language, visual aids, and auditory training.</p>
                <ul class="ac-service-list">
                    <li><i class="fa fa-check"></i> Nepali Sign Language (NSL)</li>
                    <li><i class="fa fa-check"></i> Lip Reading Training</li>
                    <li><i class="fa fa-check"></i> Hearing Aid Support</li>
                    <li><i class="fa fa-check"></i> Visual Learning Materials</li>
                </ul>
            </div>

            <div class="ac-service-card" data-animate="fade-up" style="--delay:.3s">
                <div class="ac-service-icon" style="background:linear-gradient(135deg,#f5a623,#d4870a)">
                    <i class="fa fa-hands-holding-child"></i>
                </div>
                <h3>Inclusive Education</h3>
                <p>We integrate students with diverse needs into mainstream classrooms with proper support systems and peer buddy programs.</p>
                <ul class="ac-service-list">
                    <li><i class="fa fa-check"></i> Co-Teaching Models</li>
                    <li><i class="fa fa-check"></i> Peer Support Programs</li>
                    <li><i class="fa fa-check"></i> Adapted Curriculum</li>
                    <li><i class="fa fa-check"></i> Family Engagement</li>
                </ul>
            </div>

        </div>
    </div>
</section>

{{-- ── GALLERY ── --}}
<section class="ac-section ac-gallery-section">
    <div class="container">
        <div class="ac-section-head">
            <div class="ac-section-eyebrow">Centre Life</div>
            <h2 class="ac-section-title">Photo Gallery</h2>
            <p class="ac-section-sub">Moments from our centre's daily activities</p>
            <div class="ac-gold-line"></div>
        </div>

        <div class="ac-gallery-grid">
    <div class="ac-gallery-item ac-gallery-large" data-animate="fade-up">
        <img src="{{ asset('assets/images/slider_04.jpeg') }}" alt="Centre" onclick="acOpenLightbox(this.src)">
        <div class="ac-gallery-label">Our Centre</div>
    </div>

    <div class="ac-gallery-item" data-animate="fade-up" style="--delay:.1s">
        <img src="{{ asset('assets/images/learning_activities.jpg') }}" alt="Activity" onclick="acOpenLightbox(this.src)">
        <div class="ac-gallery-label">Learning Activities</div>
    </div>

    <div class="ac-gallery-item" data-animate="fade-up" style="--delay:.2s">
        <img src="{{ asset('assets/images/therapy_sessions.jpg') }}" alt="Lab" onclick="acOpenLightbox(this.src)">
        <div class="ac-gallery-label">Therapy Sessions</div>
    </div>

    <div class="ac-gallery-item" data-animate="fade-up" style="--delay:.3s">
        <img src="{{ asset('assets/images/special_events.jpg') }}" alt="Events" onclick="acOpenLightbox(this.src)">
        <div class="ac-gallery-label">Special Events</div>
    </div>

    <div class="ac-gallery-item" data-animate="fade-up" style="--delay:.4s">
        <img src="{{ asset('assets/images/student_activities.jpg') }}" alt="Students" onclick="acOpenLightbox(this.src)">
        <div class="ac-gallery-label">Student Activities</div>
    </div>
</div>
    </div>
</section>

{{-- ── STAFF ── --}}
<section class="ac-section ac-staff-section">
    <div class="container">
        <div class="ac-section-head">
            <div class="ac-section-eyebrow">Our Team</div>
            <h2 class="ac-section-title">Autism Centre Staff</h2>
            <p class="ac-section-sub">Dedicated professionals committed to every child's growth</p>
            <div class="ac-gold-line"></div>
        </div>

       @php
$special = [
    [
        "Shree Sabita Koirala Bhattarai",
        "Teacher",
        asset('assets/images/sabita_koirala_bhattarai.jpg'),
        "https://www.facebook.com/sabita.koirala.5836"
    ],
    [
        "Shree Puja Shrestha",
        "Teacher",
        asset('assets/images/puja_shrestha.jpg'),
        "https://www.facebook.com/pooja.shrestha.3511"
    ],
    [
        "Shree Savina Rijal",
        "Teacher",
        asset('assets/images/savina_rijal.jpg'),
        "https://www.facebook.com/sabina.s.rijal"
    ],
    [
        "Shree Suja Shah",
        "Teacher",
        asset('assets/images/suja_shah.jpg'),
        "https://www.facebook.com/kali.shah.75"
    ],
    [
        "Shree Bhavana Pokhrel",
        "Teacher",
        asset('assets/images/bhavana_pokhrel.jpg'),
        "https://www.facebook.com/Suppose009917320"
    ],
];

$badgeIcons = ['fa-star', 'fa-heart', 'fa-graduation-cap', 'fa-hands-holding-child', 'fa-seedling'];
$badgeColors = ['var(--ac-gold)', 'var(--ac-success)', 'var(--ac-crimson)', 'var(--ac-royal)', 'var(--ac-gold-dk)'];
$badgeTextColors = ['var(--ac-navy)', '#fff', '#fff', '#fff', '#fff'];
@endphp
        {{-- ── INCHARGE SPOTLIGHT ── --}}
<div class="ac-incharge-wrap" data-animate="fade-up">
    <div class="ac-incharge-card">
        <div class="ac-incharge-img-wrap">
            <img src="{{ asset('assets/images/sarita_ojha.jpg') }}"
                 alt="Sarita Ojha"
                 onerror="this.src='https://ui-avatars.com/api/?name=Sarita+Ojha&background=0b1f5e&color=fff&size=200'">
            <div class="ac-incharge-crown"><i class="fa fa-crown"></i></div>
        </div>
        <div class="ac-incharge-info">
            <div class="ac-incharge-badge-label">Incharge</div>
            <h3>Shree Sarita Ojha</h3>
            <span class="ac-incharge-role">Incharge — Autism &amp; Inclusive Support Centre</span>
            <p class="ac-incharge-desc">
                Leading the Autism &amp; Inclusive Support Centre with dedication and expertise,
                ensuring every child receives the highest quality of care and education.
            </p>
            <a href="https://www.facebook.com/sarita.ojha.121" target="_blank" class="ac-staff-fb">
                <i class="fab fa-facebook-f"></i> Connect
            </a>
        </div>
    </div>
</div>
            </div>
        </div>

        {{-- ── TEACHERS GRID ── --}}
        <div class="ac-staff-grid-5">
            @foreach($special as $i => $s)
            <div class="ac-staff-card" data-animate="fade-up" style="--delay:{{ $i * 0.1 }}s">
                <div class="ac-staff-img-wrap">
                    <img src="{{ $s[2] }}"
                         alt="{{ $s[0] }}"
                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($s[0]) }}&background=0b1f5e&color=fff&size=200'">
                    <div class="ac-staff-badge"
                         style="background:{{ $badgeColors[$i] }};color:{{ $badgeTextColors[$i] }}">
                        <i class="fa {{ $badgeIcons[$i] }}"></i>
                    </div>
                </div>
                <div class="ac-staff-info">
                    <h4>{{ $s[0] }}</h4>
                    <span class="ac-staff-role">{{ $s[1] }} — Autism Centre</span>
                    <a href="{{ $s[3] }}" target="_blank" class="ac-staff-fb">
                        <i class="fab fa-facebook-f"></i> Connect
                    </a>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

{{-- ── CTA CONTACT ── --}}
<section class="ac-cta-section">
    <div class="ac-cta-overlay"></div>
    <div class="container ac-cta-inner">
        <div data-animate="fade-up">
            <div class="ac-section-eyebrow" style="color:var(--ac-gold)">Enroll Your Child</div>
            <h2 style="font-family:'Playfair Display',serif;font-size:38px;color:#fff;margin:10px 0 14px;">Ready to Join Our Centre?</h2>
            <p style="color:rgba(255,255,255,.75);font-size:16px;max-width:560px;margin:0 auto 32px;">
                Contact us today to learn more about our programs, schedule a visit,
                or enroll your child. Every child deserves the right support.
            </p>
            <div class="ac-cta-btns">
                <a href="tel:023570620" class="ac-cta-btn gold">
                    <i class="fa fa-phone"></i> Call: 023-570620
                </a>
                <a href="mailto:saraswatitechschool@gmail.com" class="ac-cta-btn outline">
                    <i class="fa fa-envelope"></i> Email Us
                </a>
                <a href="https://facebook.com/saraswatidamak2024" target="_blank" class="ac-cta-btn fb">
                    <i class="fab fa-facebook-f"></i> Facebook
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ── LIGHTBOX ── --}}
<div id="acLightbox" class="ac-lightbox-overlay" onclick="acCloseLightbox()">
    <button class="ac-lightbox-close" onclick="acCloseLightbox()">×</button>
    <img id="acLightboxImg" src="" alt="Preview">
</div>

{{-- ═══════════════ STYLES ═══════════════ --}}
<style>
    :root {
        --ac-navy:    #0b1f5e;
        --ac-royal:   #1a3a9c;
        --ac-gold:    #f5a623;
        --ac-gold-dk: #d4870a;
        --ac-crimson: #c0392b;
        --ac-success: #27ae60;
        --ac-light:   #f7f9fc;
        --ac-white:   #ffffff;
        --ac-text:    #2c3e50;
        --ac-muted:   #7f8c8d;
        --ac-shadow:  0 20px 60px rgba(11,31,94,.13);
        --ac-shadow-sm: 0 8px 30px rgba(11,31,94,.08);
        --ac-radius:  16px;
        --ac-trans:   all .3s cubic-bezier(.25,.46,.45,.94);
    }

    /* ── HERO ── */
    .ac-hero {
        position: relative;
        height: 520px;
        background: url('{{ asset("assets/images/autism.jpg") }}') center/cover no-repeat;
        display: flex; align-items: center; justify-content: center;
        text-align: center;
        overflow: hidden;
    }
    .ac-hero-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(135deg, rgba(11,31,94,.88), rgba(26,58,156,.65));
    }
    .ac-hero-content {
        position: relative; z-index: 2;
        max-width: 760px; padding: 0 24px;
        animation: acFadeUp .9s ease both;
    }
    .ac-eyebrow {
        display: inline-block;
        text-transform: uppercase; letter-spacing: 3px;
        font-size: 12px; font-weight: 700; color: var(--ac-gold);
        margin-bottom: 16px;
        border: 1px solid rgba(245,166,35,.4);
        padding: 6px 18px; border-radius: 30px;
    }
    .ac-hero-content h1 {
        font-family: 'Playfair Display', serif;
        font-size: 54px; font-weight: 900;
        color: #fff; line-height: 1.1;
        margin-bottom: 16px;
        text-shadow: 0 4px 20px rgba(0,0,0,.3);
    }
    .ac-hero-content p {
        font-size: 18px; color: rgba(255,255,255,.82);
        margin-bottom: 28px;
    }
    .ac-hero-badges { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
    .ac-badge {
        background: rgba(255,255,255,.12);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255,255,255,.2);
        color: #fff; padding: 8px 18px;
        border-radius: 30px; font-size: 13px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 7px;
    }
    .ac-hero-scroll {
        position: absolute; bottom: 24px; left: 50%; transform: translateX(-50%);
        color: rgba(255,255,255,.5); font-size: 18px;
        animation: acBounce 2s infinite;
        z-index: 2;
    }
    @keyframes acBounce { 0%,100%{transform:translateX(-50%) translateY(0)} 50%{transform:translateX(-50%) translateY(8px)} }

    /* ── INTRO STRIP ── */
    .ac-intro-strip {
        background: var(--ac-navy);
        padding: 28px 0;
        border-bottom: 3px solid rgba(245,166,35,.35);
    }
    .ac-intro-grid {
        display: grid; grid-template-columns: repeat(4,1fr);
        gap: 20px;
    }
    .ac-intro-item {
        display: flex; align-items: center; gap: 14px;
        color: #fff;
        padding: 14px 18px;
        border-right: 1px solid rgba(255,255,255,.12);
    }
    .ac-intro-item:last-child { border-right: none; }
    .ac-intro-item i {
        font-size: 26px; color: var(--ac-gold);
        flex-shrink: 0;
    }
    .ac-intro-item strong { display: block; font-size: 14px; font-weight: 700; }
    .ac-intro-item span { font-size: 12px; color: rgba(255,255,255,.6); }

    /* ── SECTION SHARED ── */
    .ac-section { padding: 86px 0; }
    .ac-section-eyebrow {
        display: inline-block;
        text-transform: uppercase; letter-spacing: 2px;
        font-size: 12px; font-weight: 700; color: var(--ac-gold);
        margin-bottom: 10px;
    }
    .ac-section-title {
        font-family: 'Playfair Display', serif;
        font-size: 38px; font-weight: 900;
        color: var(--ac-navy); margin: 0 0 10px;
        line-height: 1.15;
    }
    .ac-section-sub { color: var(--ac-muted); font-size: 16px; margin-bottom: 0; }
    .ac-section-head { text-align: center; margin-bottom: 52px; }
    .ac-gold-line {
        display: inline-block; width: 56px; height: 3px;
        background: var(--ac-gold); border-radius: 2px;
        margin-top: 14px;
    }

    /* ── ABOUT ── */
    .ac-about-section { background: #fff; }
    .ac-about-grid {
        display: grid; grid-template-columns: 1fr 1fr;
        gap: 64px; align-items: center;
    }
    .ac-img-stack { position: relative; }
    .ac-img-main {
        width: 100%; border-radius: var(--ac-radius);
        box-shadow: var(--ac-shadow); display: block;
    }
    .ac-img-float {
        position: absolute; bottom: -18px; right: -18px;
        background: var(--ac-gold); color: var(--ac-navy);
        padding: 18px 22px; border-radius: 14px;
        box-shadow: 0 12px 35px rgba(245,166,35,.4);
        font-size: 13px; font-weight: 700;
        max-width: 200px; text-align: center;
        line-height: 1.4;
    }
    .ac-img-float i { display: block; font-size: 22px; margin-bottom: 6px; }
    .ac-about-content .ac-section-title { font-size: 34px; }
    .ac-about-content .ac-gold-line { display: block; margin: 14px 0 22px; }
    .ac-lead {
        color: var(--ac-crimson); font-weight: 700;
        font-size: 17px; margin-bottom: 14px; line-height: 1.6;
    }
    .ac-body {
        color: var(--ac-muted); line-height: 1.85;
        font-size: 15px; margin-bottom: 26px;
    }
    .ac-features {
        display: grid; grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .ac-feature {
        display: flex; align-items: center; gap: 9px;
        font-size: 14px; font-weight: 600; color: var(--ac-text);
    }
    .ac-feature i { color: var(--ac-success); font-size: 15px; }

    /* ── SERVICES ── */
    .ac-services-section { background: var(--ac-light); }
    .ac-services-grid {
        display: grid; grid-template-columns: repeat(2,1fr);
        gap: 24px;
    }
    .ac-service-card {
        background: #fff; border-radius: 20px;
        padding: 36px; box-shadow: var(--ac-shadow-sm);
        transition: var(--ac-trans);
        animation: acFadeUp .6s ease both;
        animation-delay: var(--delay, 0s);
    }
    .ac-service-card:hover { transform: translateY(-6px); box-shadow: var(--ac-shadow); }
    .ac-service-icon {
        width: 60px; height: 60px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 20px;
    }
    .ac-service-icon i { font-size: 24px; color: #fff; }
    .ac-service-card h3 {
        font-family: 'Playfair Display', serif;
        font-size: 20px; color: var(--ac-navy);
        margin-bottom: 12px;
    }
    .ac-service-card > p {
        color: var(--ac-muted); font-size: 14px;
        line-height: 1.7; margin-bottom: 18px;
    }
    .ac-service-list { list-style: none; padding: 0; margin: 0; }
    .ac-service-list li {
        display: flex; align-items: center; gap: 9px;
        font-size: 14px; color: var(--ac-text);
        padding: 5px 0;
        border-bottom: 1px dashed #eee;
    }
    .ac-service-list li:last-child { border-bottom: none; }
    .ac-service-list li i { color: var(--ac-success); font-size: 13px; flex-shrink: 0; }

    /* ── GALLERY ── */
    .ac-gallery-section { background: #fff; }
    .ac-gallery-grid {
        display: grid;
        grid-template-columns: repeat(3,1fr);
        grid-template-rows: auto auto;
        gap: 16px;
    }
    .ac-gallery-item {
        position: relative; border-radius: 14px;
        overflow: hidden; box-shadow: var(--ac-shadow-sm);
        cursor: pointer;
        animation: acFadeUp .6s ease both;
        animation-delay: var(--delay, 0s);
    }
    .ac-gallery-large {
        grid-column: 1 / 3;
        grid-row: 1 / 3;
    }
    .ac-gallery-item img {
        width: 100%; height: 100%;
        object-fit: cover; display: block;
        transition: transform .5s ease;
        min-height: 200px;
    }
    .ac-gallery-large img { min-height: 420px; }
    .ac-gallery-item:hover img { transform: scale(1.07); }
    .ac-gallery-label {
        position: absolute; bottom: 0; left: 0; right: 0;
        background: linear-gradient(transparent, rgba(11,31,94,.82));
        color: #fff; padding: 28px 16px 14px;
        font-weight: 700; font-size: 14px;
        transform: translateY(100%);
        transition: var(--ac-trans);
    }
    .ac-gallery-item:hover .ac-gallery-label { transform: translateY(0); }

    /* ── STAFF ── */
    .ac-staff-section { background: var(--ac-light); }

    /* Incharge spotlight */
    .ac-incharge-wrap {
        display: flex; justify-content: center;
        margin-bottom: 40px;
    }
    .ac-incharge-card {
        display: flex; align-items: center; gap: 40px;
        background: linear-gradient(135deg, var(--ac-navy), var(--ac-royal));
        border-radius: 24px;
        padding: 40px 52px;
        max-width: 700px; width: 100%;
        box-shadow: var(--ac-shadow);
        border: 2px solid rgba(245,166,35,.4);
        position: relative;
        overflow: hidden;
    }
    .ac-incharge-card::before {
        content: '';
        position: absolute; top: -50px; right: -50px;
        width: 180px; height: 180px;
        background: rgba(245,166,35,.07);
        border-radius: 50%;
        pointer-events: none;
    }
    .ac-incharge-card::after {
        content: '';
        position: absolute; bottom: -60px; left: -30px;
        width: 140px; height: 140px;
        background: rgba(255,255,255,.04);
        border-radius: 50%;
        pointer-events: none;
    }
    .ac-incharge-img-wrap {
        position: relative; flex-shrink: 0;
    }
    .ac-incharge-img-wrap img {
        width: 140px; height: 140px;
        border-radius: 50%; object-fit: cover;
        border: 4px solid var(--ac-gold);
        box-shadow: 0 0 0 7px rgba(245,166,35,.18);
        display: block;
    }
    .ac-incharge-crown {
        position: absolute; top: -12px; left: 50%;
        transform: translateX(-50%);
        background: var(--ac-gold); color: var(--ac-navy);
        width: 32px; height: 32px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px;
        box-shadow: 0 4px 14px rgba(245,166,35,.55);
    }
    .ac-incharge-info { flex: 1; position: relative; z-index: 1; }
    .ac-incharge-badge-label {
        display: inline-block;
        background: var(--ac-gold); color: var(--ac-navy);
        font-size: 11px; font-weight: 800;
        text-transform: uppercase; letter-spacing: 2.5px;
        padding: 5px 16px; border-radius: 30px;
        margin-bottom: 12px;
    }
    .ac-incharge-info h3 {
        font-family: 'Playfair Display', serif;
        font-size: 28px; font-weight: 900;
        color: #fff; margin: 0 0 5px;
        line-height: 1.2;
    }
    .ac-incharge-role {
        display: block;
        font-size: 13px; font-weight: 700;
        color: var(--ac-gold);
        text-transform: uppercase; letter-spacing: .6px;
        margin-bottom: 14px;
    }
    .ac-incharge-desc {
        font-size: 14px; color: rgba(255,255,255,.72);
        line-height: 1.75; margin-bottom: 18px;
    }

    /* Teacher grid */
    .ac-staff-grid {
        display: grid; grid-template-columns: repeat(4,1fr);
        gap: 22px;
    }
    .ac-staff-grid-5 {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 20px;
    }
    .ac-staff-card {
        background: #fff; border-radius: 20px;
        overflow: hidden; box-shadow: var(--ac-shadow-sm);
        transition: var(--ac-trans);
        animation: acFadeUp .6s ease both;
        animation-delay: var(--delay, 0s);
    }
    .ac-staff-card:hover { transform: translateY(-6px); box-shadow: var(--ac-shadow); }
    .ac-staff-img-wrap {
        position: relative;
        background: linear-gradient(135deg, var(--ac-navy), var(--ac-royal));
        padding: 28px 0 0;
        text-align: center;
    }
    .ac-staff-img-wrap img {
        width: 100px; height: 100px;
        border-radius: 50%; object-fit: cover;
        border: 4px solid var(--ac-gold);
        box-shadow: 0 8px 25px rgba(0,0,0,.2);
        display: inline-block;
    }
    .ac-staff-badge {
        position: absolute; top: 14px; right: 14px;
        width: 32px; height: 32px; border-radius: 50%;
        background: var(--ac-gold);
        display: flex; align-items: center; justify-content: center;
        color: var(--ac-navy); font-size: 13px;
    }
    .ac-staff-info {
        padding: 22px 20px;
        border-top: 3px solid var(--ac-gold);
    }
    .ac-staff-info h4 {
        font-family: 'Playfair Display', serif;
        font-size: 17px; color: var(--ac-navy);
        margin-bottom: 4px;
    }
    .ac-staff-role {
        display: block; font-size: 12px;
        color: var(--ac-gold-dk); font-weight: 700;
        text-transform: uppercase; letter-spacing: .4px;
        margin-bottom: 10px;
    }
    .ac-staff-info p {
        font-size: 13px; color: var(--ac-muted);
        line-height: 1.65; margin-bottom: 14px;
    }
    .ac-staff-fb {
        display: inline-flex; align-items: center; gap: 7px;
        background: #1877f2; color: #fff;
        padding: 7px 16px; border-radius: 8px;
        font-size: 13px; font-weight: 600;
        text-decoration: none; transition: var(--ac-trans);
    }
    .ac-staff-fb:hover { background: #1266d6; transform: translateY(-1px); }

    /* ── CTA ── */
    .ac-cta-section {
        position: relative;
        background: url('{{ asset("assets/images/autism.jpg") }}') center/cover no-repeat;
        padding: 90px 0; text-align: center;
    }
    .ac-cta-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(135deg, rgba(11,31,94,.92), rgba(26,58,156,.80));
    }
    .ac-cta-inner { position: relative; z-index: 2; }
    .ac-cta-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
    .ac-cta-btn {
        display: inline-flex; align-items: center; gap: 9px;
        padding: 14px 28px; border-radius: 10px;
        font-weight: 700; font-size: 15px;
        text-decoration: none; transition: var(--ac-trans);
        border: 2px solid transparent;
    }
    .ac-cta-btn.gold { background: var(--ac-gold); color: var(--ac-navy); }
    .ac-cta-btn.gold:hover { background: var(--ac-gold-dk); transform: translateY(-3px); box-shadow: 0 12px 30px rgba(245,166,35,.4); }
    .ac-cta-btn.outline { border-color: rgba(255,255,255,.6); color: #fff; }
    .ac-cta-btn.outline:hover { background: rgba(255,255,255,.12); transform: translateY(-3px); }
    .ac-cta-btn.fb { background: #1877f2; color: #fff; }
    .ac-cta-btn.fb:hover { background: #1266d6; transform: translateY(-3px); }

    /* ── LIGHTBOX ── */
    .ac-lightbox-overlay {
        position: fixed; inset: 0;
        background: rgba(0,0,0,.92); z-index: 9999;
        display: none; align-items: center; justify-content: center;
    }
    .ac-lightbox-overlay.open { display: flex; }
    .ac-lightbox-overlay img {
        max-width: 90vw; max-height: 90vh;
        border-radius: 10px; box-shadow: 0 0 80px rgba(0,0,0,.5);
    }
    .ac-lightbox-close {
        position: absolute; top: 20px; right: 24px;
        color: #fff; font-size: 36px;
        cursor: pointer; background: none; border: none; line-height: 1;
    }

    /* ── ANIMATIONS ── */
    @keyframes acFadeUp {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    [data-animate] { opacity: 0; transform: translateY(28px); transition: opacity .65s ease, transform .65s ease; }
    [data-animate="fade-left"]  { transform: translateX(-30px); }
    [data-animate="fade-right"] { transform: translateX(30px); }
    [data-animate].in-view { opacity: 1; transform: translate(0,0); }

    /* ── RESPONSIVE ── */
    @media (max-width: 1200px) {
        .ac-staff-grid-5 { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 1024px) {
        .ac-staff-grid { grid-template-columns: repeat(2,1fr); }
        .ac-staff-grid-5 { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 992px) {
        .ac-about-grid, .ac-services-grid { grid-template-columns: 1fr; }
        .ac-intro-grid { grid-template-columns: repeat(2,1fr); }
        .ac-gallery-grid { grid-template-columns: 1fr 1fr; }
        .ac-gallery-large { grid-column: 1 / 3; grid-row: auto; }
        .ac-hero-content h1 { font-size: 38px; }
        .ac-hero { height: 420px; }
        .ac-img-float { right: 0; bottom: -10px; }
        .ac-staff-grid-5 { grid-template-columns: repeat(2, 1fr); }
        .ac-incharge-card { padding: 30px 32px; gap: 28px; }
        .ac-incharge-info h3 { font-size: 22px; }
    }
    @media (max-width: 600px) {
        .ac-staff-grid { grid-template-columns: 1fr; }
        .ac-staff-grid-5 { grid-template-columns: 1fr 1fr; }
        .ac-intro-grid { grid-template-columns: 1fr; }
        .ac-gallery-grid { grid-template-columns: 1fr; }
        .ac-gallery-large { grid-column: auto; }
        .ac-hero-content h1 { font-size: 28px; }
        .ac-hero { height: 360px; }
        .ac-section-title { font-size: 28px; }
        .ac-features { grid-template-columns: 1fr; }
        .ac-cta-btns { flex-direction: column; align-items: center; }
        .ac-incharge-card { flex-direction: column; text-align: center; padding: 28px 22px; gap: 20px; }
        .ac-incharge-img-wrap img { width: 120px; height: 120px; }
        .ac-incharge-info h3 { font-size: 20px; }
    }
</style>

{{-- ═══════════════ SCRIPTS ═══════════════ --}}
<script>
    /* ── LIGHTBOX ── */
    function acOpenLightbox(src) {
        document.getElementById('acLightboxImg').src = src;
        document.getElementById('acLightbox').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function acCloseLightbox() {
        document.getElementById('acLightbox').classList.remove('open');
        document.body.style.overflow = '';
    }

    /* ── SCROLL REVEAL ── */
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
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        els.forEach(function (el) { io.observe(el); });
    })();
</script>

@endsection
