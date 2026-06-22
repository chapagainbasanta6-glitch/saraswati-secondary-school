@extends('layouts.main')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

{{-- ── HERO BANNER ── --}}
<div class="gs-hero">
    <div class="gs-hero-overlay"></div>
    <div class="gs-hero-content">
        <span class="gs-eyebrow">Saraswati Secondary School</span>
        <h1>General Stream</h1>
        <p>Science · Management · Humanities</p>
        <div class="gs-hero-badges">
            <span class="gs-badge"><i class="fa fa-book-open"></i> Broad Curriculum</span>
            <span class="gs-badge"><i class="fa fa-chalkboard-teacher"></i> Expert Faculty</span>
            <span class="gs-badge"><i class="fa fa-award"></i> Government Approved</span>
        </div>
        <a href="{{ url('/entrance?stream=general') }}" class="gs-apply-btn">
            <i class="fa fa-file-pen"></i> Apply Now
        </a>
    </div>
    <div class="gs-hero-scroll"><i class="fa fa-chevron-down"></i></div>
</div>

{{-- ── INTRO STRIP ── --}}
<div class="gs-intro-strip">
    <div class="gs-container">
        <div class="gs-intro-grid">
            <div class="gs-intro-item">
                <i class="fa fa-calculator"></i>
                <div><strong>Mathematics</strong><span>Core & Optional Math</span></div>
            </div>
            <div class="gs-intro-item">
                <i class="fa fa-flask"></i>
                <div><strong>Science</strong><span>Physics, Chemistry, Bio</span></div>
            </div>
            <div class="gs-intro-item">
                <i class="fa fa-coins"></i>
                <div><strong>Management</strong><span>Economics & Accountancy</span></div>
            </div>
            <div class="gs-intro-item">
                <i class="fa fa-globe"></i>
                <div><strong>Humanities</strong><span>Social Studies & English</span></div>
            </div>
        </div>
    </div>
</div>

{{-- ── PROGRAM OVERVIEW ── --}}
<section class="gs-section gs-overview-section">
    <div class="gs-container">
        <div class="gs-about-grid">

            <div class="gs-img-col" data-animate="fade-left">
                <div class="gs-img-stack">
                    <img class="gs-img-main"
                         src="{{ asset('assets/images/general_stream.jpg') }}"
                         alt="General Stream">
                    <div class="gs-img-float">
                        <i class="fa fa-graduation-cap"></i>
                        <span>Strong Academic Foundation</span>
                    </div>
                </div>
            </div>

            <div class="gs-about-content" data-animate="fade-right">
                <div class="gs-section-eyebrow">About the Program</div>
                <h2 class="gs-section-title">Build Your Academic<br>Future Here</h2>
                <div class="gs-gold-line"></div>
                <p class="gs-lead">
                    Our General Stream offers a comprehensive academic curriculum covering
                    Science, Management, and Humanities — preparing students for higher
                    education and professional careers.
                </p>
                <p class="gs-body">
                    Students benefit from <strong>smart classrooms, expert teachers,</strong>
                    and a disciplined learning environment. Our curriculum follows Nepal
                    Government standards with a strong focus on conceptual understanding,
                    practical skills, and exam preparation.
                </p>
                <div class="gs-features">
                    <div class="gs-feature"><i class="fa-solid fa-circle-check"></i> Smart Classrooms</div>
                    <div class="gs-feature"><i class="fa-solid fa-circle-check"></i> High Speed Internet</div>
                    <div class="gs-feature"><i class="fa-solid fa-circle-check"></i> Interactive Panel Boards</div>
                    <div class="gs-feature"><i class="fa-solid fa-circle-check"></i> Expert Faculty</div>
                    <div class="gs-feature"><i class="fa-solid fa-circle-check"></i> Free Counseling</div>
                    <div class="gs-feature"><i class="fa-solid fa-circle-check"></i> Government Approved</div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── SUBJECTS & FACILITIES ── --}}
<section class="gs-section gs-subjects-section">
    <div class="gs-container">
        <div class="gs-section-head">
            <div class="gs-section-eyebrow">Curriculum</div>
            <h2 class="gs-section-title">Subjects & Facilities</h2>
            <p class="gs-section-sub">A well-rounded academic education program</p>
            <div class="gs-gold-line"></div>
        </div>

        <div class="gs-cards-grid">

            <div class="gs-card" data-animate="fade-up">
                <div class="gs-card-icon" style="background:linear-gradient(135deg,#0b1f5e,#1a3a9c)">
                    <i class="fa fa-book-open"></i>
                </div>
                <h3>Core Subjects</h3>
                <ul class="gs-list">
                    <li><i class="fa fa-check"></i> Compulsory English</li>
                    <li><i class="fa fa-check"></i> Compulsory Nepali</li>
                    <li><i class="fa fa-check"></i> Mathematics</li>
                    <li><i class="fa fa-check"></i> Optional Mathematics</li>
                    <li><i class="fa fa-check"></i> Science</li>
                    <li><i class="fa fa-check"></i> Social Studies</li>
                    <li><i class="fa fa-check"></i> Health &amp; Population</li>
                    <li><i class="fa fa-check"></i> Accountancy</li>
                    <li><i class="fa fa-check"></i> Economics</li>
                    <li><i class="fa fa-check"></i> Business Studies</li>
                    <li><i class="fa fa-check"></i> Computer Education</li>
                    <li><i class="fa fa-check"></i> Moral Education</li>
                </ul>
            </div>

            <div class="gs-card" data-animate="fade-up" style="--delay:.1s">
                <div class="gs-card-icon" style="background:linear-gradient(135deg,#27ae60,#2ecc71)">
                    <i class="fa fa-school"></i>
                </div>
                <h3>Facilities</h3>
                <ul class="gs-list">
                    <li><i class="fa fa-check"></i> Smart Classrooms</li>
                    <li><i class="fa fa-check"></i> Computer Lab Access</li>
                    <li><i class="fa fa-check"></i> High-Speed Internet</li>
                    <li><i class="fa fa-check"></i> Interactive Panel Board</li>
                    <li><i class="fa fa-check"></i> Library Access</li>
                    <li><i class="fa fa-check"></i> Free Counseling</li>
                </ul>
                <h3 style="margin-top:22px;">Why Choose Us?</h3>
                <ul class="gs-list">
                    <li><i class="fa fa-check"></i> Scholarships Available</li>
                    <li><i class="fa fa-check"></i> Expert &amp; Qualified Teachers</li>
                    <li><i class="fa fa-check"></i> Excellent Academic Results</li>
                    <li><i class="fa fa-check"></i> 100% SEE Pass Rate</li>
                </ul>
            </div>

            <div class="gs-card" data-animate="fade-up" style="--delay:.2s">
                <div class="gs-card-icon" style="background:linear-gradient(135deg,#f5a623,#d4870a)">
                    <i class="fa fa-briefcase"></i>
                </div>
                <h3>Career Opportunities</h3>
                <div class="gs-career-grid">
                    <div class="gs-career-item"><i class="fa fa-stethoscope"></i> Doctor</div>
                    <div class="gs-career-item"><i class="fa fa-landmark"></i> Banker</div>
                    <div class="gs-career-item"><i class="fa fa-file-invoice"></i> Accountant</div>
                    <div class="gs-career-item"><i class="fa fa-chalkboard"></i> Teacher</div>
                    <div class="gs-career-item"><i class="fa fa-scale-balanced"></i> Lawyer</div>
                    <div class="gs-career-item"><i class="fa fa-chart-line"></i> Economist</div>
                    <div class="gs-career-item"><i class="fa fa-building"></i> Civil Servant</div>
                    <div class="gs-career-item"><i class="fa fa-plane"></i> Foreign Employment</div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     SECONDARY LEVEL TEACHERS
════════════════════════════════════════════ --}}
<section class="gs-section gs-staff-section">
    <div class="gs-container">

        <div class="gs-section-head">
            <div class="gs-section-eyebrow">Our Faculty</div>
            <h2 class="gs-section-title">Secondary Level Teachers</h2>
            <p class="gs-section-sub">Qualified and experienced educators dedicated to your success</p>
            <div class="gs-gold-line"></div>
        </div>

        @php
$secondary = [
    ["Shree Sitaram Dhakal",        "Principal",             "English",        asset('assets/images/sitaram_dhakal.jpg'),        "https://www.facebook.com/sitaram.dhakal.79", "principal"],
    ["Shree Bhagirath Mishra",       "Assistant Headmaster",  "English",        asset('assets/images/bhagirath_mishra.jpg'),      "https://www.facebook.com/bhagirath.mishra.794528", "headmaster"],
    ["Shree Shivaprasad Regmi",      "Teacher",               "Nepali",         asset('assets/images/shivaprasad_regmi.jpg'),     "https://www.facebook.com/shiva.pranat", false],
    ["Shree Shivaprasad Dhakal",     "Teacher",               "Nepali",         asset('assets/images/shivaprasad_dhakal.jpg'),    "https://www.facebook.com/shiva.dhakal.106", false],
    ["Shree Bhimprasad Sapkota",     "Teacher",               "Accountancy",    asset('assets/images/bhimprasad_sapkota.jpg'),    "https://www.facebook.com/bhimpd.sapkota.142", false],
    ["Shree Chhavilal Nepal",        "Teacher",               "Science/Math",   asset('assets/images/chhavilal_nepal.jpg'),       "https://www.facebook.com/chhabi.nepal.54", false],
    ["Shree Bimala Mishra",          "Teacher",               "Social Studies", asset('assets/images/bimala_mishra.jpg'),         "https://www.facebook.com/bimala.mishra.5", false],
    ["Shree Kulraj Poudel",          "Teacher",               "Mathematics",    asset('assets/images/kulraj_poudel.jpg'),         "https://www.facebook.com/kulraj.paudel", false],
    ["Shree Bandana Bhattarai",      "Teacher",               "Accountancy",    asset('assets/images/bandana_bhattarai.jpg'),     "https://www.facebook.com/bandanaa.kafle", false],
    ["Shree Manoj Gajurel",          "Teacher",               "Science",        asset('assets/images/manoj_gajurel.jpg'),         "https://www.facebook.com/manoj.gajurel", false],
    ["Shree Savita Dhakal",          "Teacher",               "English",        asset('assets/images/savita_dhakal.jpg'),         "https://www.facebook.com/sabita.dhakal.311", false],
    ["Shree Santosh Kumar Thakur",   "Teacher",               "English",        asset('assets/images/santosh_kumar_thakur.jpg'),  "https://www.facebook.com/santosh.thakur.917719", false],
];

$subjectColors = [
    'English'       => '#2980b9',
    'Nepali'        => '#8e44ad',
    'Mathematics'   => '#c0392b',
    'Science'       => '#27ae60',
    'Science/Math'  => '#16a085',
    'Social Studies'=> '#d35400',
    'Accountancy'   => '#1a3a9c',
    'Economics'     => '#f5a623',
    'Computer'      => '#0b1f5e',
    'General'       => '#7f8c8d',
];
@endphp

        {{-- PRINCIPAL SPOTLIGHT --}}
        @foreach($secondary as $t)
            @if($t[5] === 'principal')
            <div class="gs-coordinator-card" data-animate="fade-up">
                <div class="gs-coord-img-wrap">
                    <img src="{{ $t[3] }}"
                         alt="{{ $t[0] }}"
                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($t[0]) }}&background=0b1f5e&color=fff&size=200'">
                    <div class="gs-coord-crown"><i class="fa fa-crown"></i> Principal</div>
                </div>
                <div class="gs-coord-info">
                    <h3>{{ $t[0] }}</h3>
                    <span class="gs-coord-subject" style="background:{{ $subjectColors[$t[2]] ?? '#1a3a9c' }}">
                        <i class="fa fa-book"></i> {{ $t[2] }} Department
                    </span>
                    <p>Leading Saraswati Secondary School with a vision for quality education, discipline, and holistic development for every student in the community.</p>
                    <div class="gs-coord-badges">
                        <span><i class="fa fa-circle-check"></i> School Principal</span>
                        <span><i class="fa fa-circle-check"></i> Community Leader</span>
                        <span><i class="fa fa-circle-check"></i> Student Mentor</span>
                    </div>
                    <a href="{{ $t[4] }}" target="_blank" class="gs-fb-btn">
                        <i class="fab fa-facebook-f"></i> Connect on Facebook
                    </a>
                </div>
            </div>
            @endif
        @endforeach

        {{-- ASSISTANT HEADMASTER SPOTLIGHT --}}
        @foreach($secondary as $t)
            @if($t[5] === 'headmaster')
            <div class="gs-coordinator-card gs-headmaster-card" data-animate="fade-up">
                <div class="gs-coord-img-wrap">
                    <img src="{{ $t[3] }}"
                         alt="{{ $t[0] }}"
                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($t[0]) }}&background=1a3a9c&color=fff&size=200'">
                    <div class="gs-coord-crown" style="background:var(--gs-success)"><i class="fa fa-star"></i> Assistant Headmaster</div>
                </div>
                <div class="gs-coord-info">
                    <h3>{{ $t[0] }}</h3>
                    <span class="gs-coord-subject" style="background:{{ $subjectColors[$t[2]] ?? '#1a3a9c' }}">
                        <i class="fa fa-book"></i> {{ $t[2] }} Department
                    </span>
                    <p>Supporting school administration and academic excellence as Assistant Headmaster, ensuring a productive learning environment for all students.</p>
                    <div class="gs-coord-badges">
                        <span><i class="fa fa-circle-check"></i> Assistant Headmaster</span>
                        <span><i class="fa fa-circle-check"></i> Academic Supervisor</span>
                        <span><i class="fa fa-circle-check"></i> Student Guide</span>
                    </div>
                    <a href="{{ $t[4] }}" target="_blank" class="gs-fb-btn">
                        <i class="fab fa-facebook-f"></i> Connect on Facebook
                    </a>
                </div>
            </div>
            @endif
        @endforeach

        {{-- TEACHER GRID --}}
        <div class="gs-staff-grid">
            @foreach($secondary as $i => $t)
                @if($t[5] === false)
                <div class="gs-staff-card" data-animate="fade-up" style="--delay:{{ ($i % 5) * 0.07 }}s">
                    <div class="gs-staff-img-wrap">
                        <img src="{{ $t[3] }}"
                             alt="{{ $t[0] }}"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($t[0]) }}&background=0b1f5e&color=fff&size=200'">
                        <div class="gs-subject-tag"
                             style="background:{{ $subjectColors[$t[2]] ?? '#1a3a9c' }}">
                            {{ $t[2] }}
                        </div>
                    </div>
                    <div class="gs-staff-info">
                        <h4>{{ $t[0] }}</h4>
                        <span class="gs-staff-role">{{ $t[1] }}</span>
                        @if($t[4])
                        <a href="{{ $t[4] }}" target="_blank" class="gs-staff-fb">
                            <i class="fab fa-facebook-f"></i> Connect
                        </a>
                        @endif
                    </div>
                </div>
                @endif
            @endforeach
        </div>

    </div>
</section>

{{-- ═══════════════════════════════════════════
     LOWER SECONDARY & PRIMARY
════════════════════════════════════════════ --}}
<section class="gs-section gs-lower-section">
    <div class="gs-container">

        <div class="gs-section-head">
            <div class="gs-section-eyebrow">Lower Secondary & Primary</div>
            <h2 class="gs-section-title">Lower Secondary & Primary Level</h2>
            <p class="gs-section-sub">Dedicated teachers for early education</p>
            <div class="gs-gold-line"></div>
        </div>

        @php
$primary = [
    [
        "Shree Harikumar Subedi",
        "Lower Secondary",
        "Social Studies",
        asset('assets/images/harikumar_subedi.jpg'),
        "https://www.facebook.com/hari.subedi.7503314"
    ],
    [
        "Shree Devibhakt Niraula",
        "Lower Secondary",
        "English",
        asset('assets/images/devibhakt_niraula.jpg'),
        "https://www.facebook.com/devibhakta.niroula.96"
    ],
    [
        "Shree Tulasa Khanal",
        "Lower Secondary",
        "Nepali",
        asset('assets/images/tulasa_khanal.jpg'),
        "https://www.facebook.com/tulasa.khanal.752"
    ],
    [
        "Shree Loknath Gajurel",
        "Lower Secondary",
        "Science",
        asset('assets/images/loknath_gajurel.jpg'),
        "https://www.facebook.com/loknath.gajurel.1"
    ],
    [
        "Shree Dilliram Mishra",
        "Lower Secondary",
        "Social Studies",
        asset('assets/images/dilliram_mishra.jpg'),
        "https://www.facebook.com/dilli.mishra.7"
    ],
    [
        "Shree Jagat Prasad Mishra",
        "Lower Secondary",
        "Mathematics",
        asset('assets/images/default.jpg'),
        ""
    ],
    [
        "Shree Ganesh Khanal",
        "Primary",
        "General",
        asset('assets/images/ganesh_khanal.jpg'),
        "https://www.facebook.com/ganesh.khanal.1297"
    ],
    [
        "Shree Sushila Rayamajhi",
        "Primary",
        "General",
        asset('assets/images/sushila_rayamajhi.jpg'),
        "https://www.facebook.com/sushilarayamajhi2053"
    ],
    [
        "Shree Tekmaya Baral",
        "Primary",
        "General",
        asset('assets/images/tekmaya_baral.jpg'),
        "https://www.facebook.com/tekmaya.baral.5"
    ],
    [
        "Shree Himmat Khadka",
        "Primary",
        "General",
        asset('assets/images/himmat_khadka.jpg'),
        "https://www.facebook.com/himmat.khadka.1"
    ],
    [
        "Shree Kajankumari Khatiwada",
        "Primary",
        "General",
        asset('assets/images/default.jpg'),
        "https://www.facebook.com/kajan.khatiwada"
    ],
    [
        "Shree Fanindrakumar Bhattarai",
        "Primary",
        "General",
        asset('assets/images/default.jpg'),
        ""
    ],
    [
        "Shree Minakumari Khanal",
        "Primary",
        "General",
        asset('assets/images/default.jpg'),
        ""
    ],
    [
        "Shree Indira Sharma Bhandari",
        "Primary",
        "General",
        asset('assets/images/indira_sharma_bhandari.jpg'),
        "https://www.facebook.com/indira.bhandari.507"
    ],
    [
        "Shree Basudev Dhungel",
        "Primary",
        "General",
        asset('assets/images/basudev_dhungel.jpg'),
        "https://www.facebook.com/basudev.dhungel.7"
    ],
    [
        "Shree Vivek Bhattarai",
        "Primary",
        "General",
        asset('assets/images/vivek_bhattarai.jpg'),
        "https://www.facebook.com/bibek.bhattarai.58"
    ],
    [
        "Shree Manmaya Timsina",
        "Primary",
        "General",
        asset('assets/images/default.jpg'),
        ""
    ],
];
@endphp

        <div class="gs-staff-grid gs-lower-grid">
            @foreach($primary as $i => $t)
            <div class="gs-staff-card" data-animate="fade-up" style="--delay:{{ ($i % 5) * 0.07 }}s">
                <div class="gs-staff-img-wrap" style="background:linear-gradient(135deg,#1a3a6e,#2a5298)">
                    <img src="{{ $t[3] }}"
                         alt="{{ $t[0] }}"
                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($t[0]) }}&background=1a3a6e&color=fff&size=200'">
                    <div class="gs-subject-tag" style="background:{{ $t[1]==='Primary'?'#27ae60':'#c0392b' }}">
                        {{ $t[1] }}
                    </div>
                </div>
                <div class="gs-staff-info">
                    <h4>{{ $t[0] }}</h4>
                    <span class="gs-staff-role">{{ $t[2] }}</span>
                    @if(!empty($t[4]))
                    <a href="{{ $t[4] }}" target="_blank" class="gs-staff-fb">
                        <i class="fab fa-facebook-f"></i> Connect
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

{{-- ═══════════════════════════════════════════
     PRE-PRIMARY
════════════════════════════════════════════ --}}
<section class="gs-section gs-preprimary-section">
    <div class="gs-container">

        <div class="gs-section-head">
            <div class="gs-section-eyebrow">Early Childhood</div>
            <h2 class="gs-section-title">Pre-Primary Level</h2>
            <p class="gs-section-sub">Nurturing young minds from the very beginning</p>
            <div class="gs-gold-line"></div>
        </div>

       @php
$pre = [
    [
        "Shree Sharmila Kunwar",
        "Pre-Primary Teacher",
        asset('assets/images/sharmila_kunwar.jpg'),
        "https://www.facebook.com/sarmila.subedi.707985"
    ],
    [
        "Shree Sushila Pokhrel",
        "Pre-Primary Teacher",
        asset('assets/images/sushila_pokhrel.jpg'),
        "https://www.facebook.com/sushila.pokhrelbhattarai.9"
    ],
    [
        "Shree Bhaumkumari Poudel",
        "Pre-Primary Teacher",
        asset('assets/images/default.jpg'),
        ""
    ],
];
@endphp

        <div class="gs-pre-grid">
            @foreach($pre as $i => $p)
            <div class="gs-pre-card" data-animate="fade-up" style="--delay:{{ $i * 0.1 }}s">
                <div class="gs-pre-img-wrap">
                    <img src="{{ $p[2] }}"
                         alt="{{ $p[0] }}"
                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($p[0]) }}&background=f5a623&color=0b1f5e&size=200'">
                    <div class="gs-pre-badge"><i class="fa fa-child"></i></div>
                </div>
                <div class="gs-pre-info">
                    <h4>{{ $p[0] }}</h4>
                    <span>{{ $p[1] }}</span>
                    @if(!empty($p[3]))
                    <a href="{{ $p[3] }}" target="_blank" class="gs-staff-fb" style="margin-top:10px">
                        <i class="fab fa-facebook-f"></i> Connect
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

{{-- ── CTA ── --}}
<section class="gs-cta-section">
    <div class="gs-cta-overlay"></div>
    <div class="gs-container gs-cta-inner">
        <div data-animate="fade-up">
            <div class="gs-section-eyebrow" style="color:var(--gs-gold)">Enroll Today</div>
            <h2 style="font-family:'Playfair Display',serif;font-size:38px;color:#fff;margin:10px 0 14px;">
                Start Your Future Today
            </h2>
            <p style="color:rgba(255,255,255,.75);font-size:16px;max-width:560px;margin:0 auto 32px;">
                Join Saraswati Secondary School's General Stream and build a
                strong foundation for your academic and professional future.
            </p>
            <div class="gs-cta-btns">
                <a href="{{ url('/entrance?stream=general') }}" class="gs-cta-btn gold">
                    <i class="fa fa-file-pen"></i> Apply Now
                </a>
                <a href="tel:023570620" class="gs-cta-btn outline">
                    <i class="fa fa-phone"></i> Call: 023-570620
                </a>
                <a href="https://facebook.com/saraswatidamak2024" target="_blank" class="gs-cta-btn fb">
                    <i class="fab fa-facebook-f"></i> Facebook
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═══ STYLES ═══ --}}
<style>
    :root {
        --gs-navy:      #0b1f5e;
        --gs-royal:     #1a3a9c;
        --gs-gold:      #f5a623;
        --gs-gold-dk:   #d4870a;
        --gs-crimson:   #c0392b;
        --gs-success:   #27ae60;
        --gs-light:     #f7f9fc;
        --gs-white:     #ffffff;
        --gs-text:      #2c3e50;
        --gs-muted:     #7f8c8d;
        --gs-shadow:    0 20px 60px rgba(11,31,94,.13);
        --gs-shadow-sm: 0 8px 30px rgba(11,31,94,.08);
        --gs-radius:    16px;
        --gs-trans:     all .3s cubic-bezier(.25,.46,.45,.94);
    }

    /* ── HERO ── */
    .gs-hero {
        position: relative; height: 540px;
        background: url('{{ asset("assets/images/general_cta.jpg") }}') center/cover no-repeat;
        display: flex; align-items: center; justify-content: center;
        text-align: center; overflow: hidden;
    }
    .gs-hero-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(135deg, rgba(11,31,94,.90), rgba(39,174,96,.45));
    }
    .gs-hero-content {
        position: relative; z-index: 2;
        max-width: 780px; padding: 0 24px;
        animation: gsFadeUp .9s ease both;
    }
    .gs-eyebrow {
        display: inline-block;
        text-transform: uppercase; letter-spacing: 3px;
        font-size: 12px; font-weight: 700; color: var(--gs-gold);
        margin-bottom: 16px;
        border: 1px solid rgba(245,166,35,.4);
        padding: 6px 18px; border-radius: 30px;
    }
    .gs-hero-content h1 {
        font-family: 'Playfair Display', serif;
        font-size: 56px; font-weight: 900;
        color: #fff; line-height: 1.1; margin-bottom: 14px;
        text-shadow: 0 4px 20px rgba(0,0,0,.3);
    }
    .gs-hero-content > p { font-size: 18px; color: rgba(255,255,255,.82); margin-bottom: 24px; }
    .gs-hero-badges { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; margin-bottom: 28px; }
    .gs-badge {
        background: rgba(255,255,255,.12); backdrop-filter: blur(6px);
        border: 1px solid rgba(255,255,255,.2);
        color: #fff; padding: 8px 18px; border-radius: 30px;
        font-size: 13px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 7px;
    }
    .gs-apply-btn {
        display: inline-flex; align-items: center; gap: 9px;
        background: var(--gs-gold); color: var(--gs-navy);
        padding: 14px 32px; border-radius: 10px;
        font-weight: 700; font-size: 16px; text-decoration: none;
        transition: var(--gs-trans);
    }
    .gs-apply-btn:hover { background: var(--gs-gold-dk); transform: translateY(-3px); box-shadow: 0 12px 30px rgba(245,166,35,.4); }
    .gs-hero-scroll {
        position: absolute; bottom: 24px; left: 50%; transform: translateX(-50%);
        color: rgba(255,255,255,.5); font-size: 18px;
        animation: gsBounce 2s infinite; z-index: 2;
    }
    @keyframes gsBounce { 0%,100%{transform:translateX(-50%) translateY(0)} 50%{transform:translateX(-50%) translateY(8px)} }

    /* ── INTRO STRIP ── */
    .gs-intro-strip { background: var(--gs-navy); padding: 28px 0; border-bottom: 3px solid rgba(245,166,35,.35); }
    .gs-intro-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 20px; }
    .gs-intro-item {
        display: flex; align-items: center; gap: 14px; color: #fff;
        padding: 14px 18px; border-right: 1px solid rgba(255,255,255,.12);
    }
    .gs-intro-item:last-child { border-right: none; }
    .gs-intro-item i { font-size: 26px; color: var(--gs-gold); flex-shrink: 0; }
    .gs-intro-item strong { display: block; font-size: 14px; font-weight: 700; }
    .gs-intro-item span { font-size: 12px; color: rgba(255,255,255,.6); }

    /* ── CONTAINER ── */
    .gs-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

    /* ── SECTION SHARED ── */
    .gs-section { padding: 86px 0; }
    .gs-section-eyebrow {
        display: inline-block; text-transform: uppercase;
        letter-spacing: 2px; font-size: 12px; font-weight: 700;
        color: var(--gs-gold); margin-bottom: 10px;
    }
    .gs-section-title {
        font-family: 'Playfair Display', serif;
        font-size: 38px; font-weight: 900;
        color: var(--gs-navy); margin: 0 0 10px; line-height: 1.15;
    }
    .gs-section-sub { color: var(--gs-muted); font-size: 16px; }
    .gs-section-head { text-align: center; margin-bottom: 52px; }
    .gs-gold-line { display: inline-block; width: 56px; height: 3px; background: var(--gs-gold); border-radius: 2px; margin-top: 14px; }

    /* ── OVERVIEW ── */
    .gs-overview-section { background: #fff; }
    .gs-about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center; }
    .gs-img-stack { position: relative; }
    .gs-img-main { width: 100%; border-radius: var(--gs-radius); box-shadow: var(--gs-shadow); display: block; }
    .gs-img-float {
        position: absolute; bottom: -18px; right: -18px;
        background: var(--gs-gold); color: var(--gs-navy);
        padding: 18px 22px; border-radius: 14px;
        box-shadow: 0 12px 35px rgba(245,166,35,.4);
        font-size: 13px; font-weight: 700; max-width: 200px;
        text-align: center; line-height: 1.4;
    }
    .gs-img-float i { display: block; font-size: 22px; margin-bottom: 6px; }
    .gs-about-content .gs-section-title { font-size: 34px; }
    .gs-about-content .gs-gold-line { display: block; margin: 14px 0 22px; }
    .gs-lead { color: var(--gs-crimson); font-weight: 700; font-size: 17px; margin-bottom: 14px; line-height: 1.6; }
    .gs-body { color: var(--gs-muted); line-height: 1.85; font-size: 15px; margin-bottom: 26px; }
    .gs-features { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .gs-feature { display: flex; align-items: center; gap: 9px; font-size: 14px; font-weight: 600; color: var(--gs-text); }
    .gs-feature i { color: var(--gs-success); font-size: 15px; }

    /* ── SUBJECTS ── */
    .gs-subjects-section { background: var(--gs-light); }
    .gs-cards-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 24px; }
    .gs-card {
        background: #fff; border-radius: 20px; padding: 36px;
        box-shadow: var(--gs-shadow-sm); transition: var(--gs-trans);
        animation: gsFadeUp .6s ease both; animation-delay: var(--delay,0s);
    }
    .gs-card:hover { transform: translateY(-6px); box-shadow: var(--gs-shadow); }
    .gs-card-icon { width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; }
    .gs-card-icon i { font-size: 24px; color: #fff; }
    .gs-card h3 { font-family: 'Playfair Display', serif; font-size: 20px; color: var(--gs-navy); margin-bottom: 16px; }
    .gs-list { list-style: none; padding: 0; margin: 0; }
    .gs-list li { display: flex; align-items: center; gap: 9px; font-size: 14px; color: var(--gs-text); padding: 6px 0; border-bottom: 1px dashed #eee; }
    .gs-list li:last-child { border-bottom: none; }
    .gs-list li i { color: var(--gs-success); font-size: 13px; flex-shrink: 0; }
    .gs-career-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .gs-career-item { background: var(--gs-light); border-radius: 8px; padding: 10px 12px; font-size: 13px; font-weight: 600; color: var(--gs-navy); display: flex; align-items: center; gap: 7px; }
    .gs-career-item i { color: var(--gs-gold-dk); }

    /* ── STAFF SHARED ── */
    .gs-staff-section { background: #fff; }
    .gs-lower-section { background: var(--gs-light); }
    .gs-preprimary-section { background: #fff; }

    /* COORDINATOR (Principal / Headmaster) */
    .gs-coordinator-card {
        display: grid; grid-template-columns: 300px 1fr;
        gap: 48px; align-items: center;
        background: linear-gradient(135deg, var(--gs-navy), var(--gs-royal));
        border-radius: 24px; padding: 44px;
        margin-bottom: 40px; box-shadow: var(--gs-shadow);
        animation: gsFadeUp .6s ease both;
    }
    .gs-headmaster-card {
        background: linear-gradient(135deg, #1a4a2e, #27ae60);
    }
    .gs-coord-img-wrap { position: relative; text-align: center; }
    .gs-coord-img-wrap img {
        width: 200px; height: 200px; border-radius: 50%;
        object-fit: cover; border: 5px solid var(--gs-gold);
        box-shadow: 0 12px 40px rgba(0,0,0,.3); display: inline-block;
    }
    .gs-coord-crown {
        position: absolute; top: -14px; left: 50%; transform: translateX(-50%);
        background: var(--gs-gold); color: var(--gs-navy);
        padding: 6px 20px; border-radius: 30px;
        font-size: 13px; font-weight: 700; white-space: nowrap;
        display: flex; align-items: center; gap: 6px;
        box-shadow: 0 4px 15px rgba(245,166,35,.5);
    }
    .gs-coord-info h3 { font-family: 'Playfair Display', serif; font-size: 28px; color: #fff; margin-bottom: 12px; }
    .gs-coord-subject { display: inline-flex; align-items: center; gap: 8px; color: #fff; padding: 7px 18px; border-radius: 30px; font-size: 13px; font-weight: 700; margin-bottom: 16px; }
    .gs-coord-info p { color: rgba(255,255,255,.75); font-size: 15px; line-height: 1.7; margin-bottom: 20px; }
    .gs-coord-badges { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px; }
    .gs-coord-badges span { background: rgba(255,255,255,.12); color: #fff; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 6px; }
    .gs-coord-badges span i { color: var(--gs-gold); }
    .gs-fb-btn { display: inline-flex; align-items: center; gap: 9px; background: #1877f2; color: #fff; padding: 12px 24px; border-radius: 10px; font-weight: 700; font-size: 15px; text-decoration: none; transition: var(--gs-trans); }
    .gs-fb-btn:hover { background: #1266d6; transform: translateY(-2px); }

    /* TEACHER GRID */
    .gs-staff-grid { display: grid; grid-template-columns: repeat(5,1fr); gap: 18px; }
    .gs-lower-grid { grid-template-columns: repeat(5,1fr); }
    .gs-staff-card { background: #fff; border-radius: 18px; overflow: hidden; box-shadow: var(--gs-shadow-sm); transition: var(--gs-trans); border: 1px solid #eef2f7; animation: gsFadeUp .6s ease both; animation-delay: var(--delay,0s); }
    .gs-staff-card:hover { transform: translateY(-6px); box-shadow: var(--gs-shadow); }
    .gs-staff-img-wrap { position: relative; background: linear-gradient(135deg, var(--gs-navy), var(--gs-royal)); padding: 24px 0 0; text-align: center; }
    .gs-staff-img-wrap img { width: 86px; height: 86px; border-radius: 50%; object-fit: cover; border: 3px solid var(--gs-gold); box-shadow: 0 6px 20px rgba(0,0,0,.2); display: inline-block; }
    .gs-subject-tag { position: absolute; top: 10px; right: 8px; color: #fff; padding: 3px 9px; border-radius: 20px; font-size: 10px; font-weight: 700; }
    .gs-staff-info { padding: 16px 14px; border-top: 3px solid var(--gs-gold); text-align: center; }
    .gs-staff-info h4 { font-family: 'Playfair Display', serif; font-size: 14px; color: var(--gs-navy); margin-bottom: 3px; line-height: 1.3; }
    .gs-staff-role { display: block; font-size: 11px; color: var(--gs-muted); font-weight: 600; text-transform: uppercase; letter-spacing: .3px; margin-bottom: 10px; }
    .gs-staff-fb { display: inline-flex; align-items: center; gap: 5px; background: #1877f2; color: #fff; padding: 5px 12px; border-radius: 7px; font-size: 11px; font-weight: 600; text-decoration: none; transition: var(--gs-trans); }
    .gs-staff-fb:hover { background: #1266d6; transform: translateY(-1px); }

    /* PRE-PRIMARY */
    .gs-pre-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 24px; max-width: 700px; margin: 0 auto; }
    .gs-pre-card { background: #fff; border-radius: 20px; overflow: hidden; box-shadow: var(--gs-shadow-sm); transition: var(--gs-trans); text-align: center; animation: gsFadeUp .6s ease both; animation-delay: var(--delay,0s); }
    .gs-pre-card:hover { transform: translateY(-6px); box-shadow: var(--gs-shadow); }
    .gs-pre-img-wrap { position: relative; background: linear-gradient(135deg,#f5a623,#d4870a); padding: 28px 0 0; }
    .gs-pre-img-wrap img { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 4px solid #fff; display: inline-block; box-shadow: 0 6px 20px rgba(0,0,0,.15); }
    .gs-pre-badge { position: absolute; top: 12px; right: 12px; width: 30px; height: 30px; border-radius: 50%; background: var(--gs-navy); color: var(--gs-gold); display: flex; align-items: center; justify-content: center; font-size: 13px; }
    .gs-pre-info { padding: 18px 16px; border-top: 3px solid var(--gs-gold); }
    .gs-pre-info h4 { font-family: 'Playfair Display', serif; font-size: 15px; color: var(--gs-navy); margin-bottom: 4px; }
    .gs-pre-info span { display: block; font-size: 12px; color: var(--gs-muted); font-weight: 600; text-transform: uppercase; }

    /* ── CTA ── */
    .gs-cta-section { position: relative; background: url({{ asset('assets/images/general_cta.jpg') }}) center/cover no-repeat; padding: 90px 0; text-align: center; }
    .gs-cta-overlay { position: absolute; inset: 0; background: linear-gradient(135deg, rgba(11,31,94,.92), rgba(26,58,156,.80)); }
    .gs-cta-inner { position: relative; z-index: 2; }
    .gs-cta-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
    .gs-cta-btn { display: inline-flex; align-items: center; gap: 9px; padding: 14px 28px; border-radius: 10px; font-weight: 700; font-size: 15px; text-decoration: none; transition: var(--gs-trans); border: 2px solid transparent; }
    .gs-cta-btn.gold { background: var(--gs-gold); color: var(--gs-navy); }
    .gs-cta-btn.gold:hover { background: var(--gs-gold-dk); transform: translateY(-3px); box-shadow: 0 12px 30px rgba(245,166,35,.4); }
    .gs-cta-btn.outline { border-color: rgba(255,255,255,.6); color: #fff; }
    .gs-cta-btn.outline:hover { background: rgba(255,255,255,.12); transform: translateY(-3px); }
    .gs-cta-btn.fb { background: #1877f2; color: #fff; }
    .gs-cta-btn.fb:hover { background: #1266d6; transform: translateY(-3px); }

    /* ── ANIMATIONS ── */
    @keyframes gsFadeUp { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }
    [data-animate] { opacity:0; transform:translateY(28px); transition:opacity .65s ease,transform .65s ease; }
    [data-animate="fade-left"]  { transform:translateX(-30px); }
    [data-animate="fade-right"] { transform:translateX(30px); }
    [data-animate].in-view { opacity:1; transform:translate(0,0); }

    /* ── RESPONSIVE ── */
    @media(max-width:1200px) {
        .gs-staff-grid, .gs-lower-grid { grid-template-columns: repeat(4,1fr); }
    }
    @media(max-width:1024px) {
        .gs-cards-grid { grid-template-columns: 1fr 1fr; }
        .gs-staff-grid, .gs-lower-grid { grid-template-columns: repeat(3,1fr); }
        .gs-coordinator-card { grid-template-columns: 220px 1fr; gap: 28px; padding: 30px; }
        .gs-coord-img-wrap img { width: 170px; height: 170px; }
    }
    @media(max-width:992px) {
        .gs-about-grid { grid-template-columns: 1fr; }
        .gs-intro-grid { grid-template-columns: repeat(2,1fr); }
        .gs-coordinator-card { grid-template-columns: 1fr; text-align: center; }
        .gs-coord-badges { justify-content: center; }
        .gs-hero-content h1 { font-size: 40px; }
        .gs-hero { height: 460px; }
        .gs-img-float { right: 0; bottom: -10px; }
    }
    @media(max-width:768px) {
        .gs-cards-grid { grid-template-columns: 1fr; }
        .gs-staff-grid, .gs-lower-grid { grid-template-columns: repeat(2,1fr); }
        .gs-pre-grid { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width:600px) {
        .gs-intro-grid { grid-template-columns: 1fr; }
        .gs-hero-content h1 { font-size: 28px; }
        .gs-hero { height: 380px; }
        .gs-section-title { font-size: 26px; }
        .gs-features { grid-template-columns: 1fr; }
        .gs-cta-btns { flex-direction: column; align-items: center; }
        .gs-pre-grid { grid-template-columns: 1fr; max-width: 300px; }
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

