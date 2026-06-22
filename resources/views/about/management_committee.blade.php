@extends('layouts.main')

@section('content')

<style>
/* ══ VARIABLES ══ */
:root {
    --navy:   #0a1f5c;
    --blue:   #1648c8;
    --accent: #d3f705;
    --gold:   #f0a500;
    --light:  #f4f7fc;
    --card-bg:#ffffff;
    --text:   #1a2340;
    --muted:  #64748b;
    --radius: 16px;
}

/* ══ HERO ══ */
.mgmt-hero {
    position: relative;
    background:
        linear-gradient(160deg, rgba(10,31,92,0.92) 0%, rgba(0,0,0,0.75) 100%),
        url('{{ asset('assets/images/committee-team.jpg') }}') no-repeat center/cover;
    background-size: cover;
    background-position: center;
    color: #fff;
    padding: 90px 20px 80px;
    text-align: center;
    overflow: hidden;
}

.mgmt-hero::before {
    content: '';
    position: absolute;
    bottom: -2px; left: 0; right: 0;
    height: 60px;
    background: var(--light);
    clip-path: ellipse(55% 100% at 50% 100%);
}

.mgmt-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(26px, 5vw, 52px);
    font-weight: 900;
    letter-spacing: -0.5px;
    margin-bottom: 10px;
    animation: heroFade 0.8s ease both;
}

.mgmt-hero p {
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

/* ══ SECTION TITLE ══ */
.section-header {
    text-align: center;
    margin: 60px 0 36px;
}

.section-header .label {
    display: inline-block;
    background: rgba(22,72,200,0.1);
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

/* ══ CURRENT MEMBER CARDS ══ */
.member-card {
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

.member-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--blue), var(--accent));
    opacity: 0;
    transition: opacity 0.3s;
}

.member-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 40px rgba(10,31,92,0.14);
}

.member-card:hover::before { opacity: 1; }

/* Chairman card special */
.member-card.chairman-card {
    border: 2px solid var(--gold);
    background: linear-gradient(160deg, #fffbf0 0%, #fff 60%);
}

.member-card.chairman-card::before {
    background: linear-gradient(90deg, var(--gold), #f7d705);
    opacity: 1;
}

.member-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--blue);
    margin: 0 auto 14px;
    display: block;
    transition: border-color 0.3s;
}

.chairman-card .member-avatar {
    width: 120px;
    height: 120px;
    border-color: var(--gold);
    box-shadow: 0 0 0 6px rgba(240,165,0,0.15);
}

.member-card:hover .member-avatar { border-color: var(--accent); }

.member-badge {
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

.badge-chairman { background: var(--gold); color: #5a3a00; }
.badge-secretary { background: var(--blue); color: #fff; }
.badge-ward { background: #28a745; color: #fff; }
.badge-teacher { background: #6f42c1; color: #fff; }

.member-name {
    font-family: 'Playfair Display', serif;
    font-size: 16px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 4px;
    line-height: 1.3;
}

.member-role {
    font-size: 12px;
    font-weight: 600;
    color: var(--blue);
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.member-desc {
    font-size: 12.5px;
    color: var(--muted);
    line-height: 1.6;
    margin-bottom: 14px;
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
}

.btn-fb:hover { background: #0d5cbf; color: #fff; transform: scale(1.04); }

/* ══ HISTORY SECTION ══ */
.history-section {
    background: var(--navy);
    padding: 60px 0;
    margin-top: 60px;
    position: relative;
    overflow: hidden;
}

.history-section::before {
    content: '';
    position: absolute;
    top: -60px; left: 0; right: 0;
    height: 60px;
    background: var(--light);
    clip-path: ellipse(55% 100% at 50% 0%);
}

.history-section .section-header .label {
    background: rgba(211,247,5,0.15);
    color: var(--accent);
}

.history-section .section-header h2 { color: #fff; }

/* Timeline layout for history */
.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 50%;
    top: 0; bottom: 0;
    width: 2px;
    background: rgba(255,255,255,0.1);
    transform: translateX(-50%);
}

.timeline-item {
    display: flex;
    justify-content: flex-end;
    padding-right: calc(50% + 30px);
    margin-bottom: 32px;
    position: relative;
}

.timeline-item:nth-child(even) {
    justify-content: flex-start;
    padding-right: 0;
    padding-left: calc(50% + 30px);
}

.timeline-dot {
    position: absolute;
    left: 50%;
    top: 20px;
    transform: translateX(-50%);
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: var(--accent);
    border: 3px solid var(--navy);
    box-shadow: 0 0 0 3px rgba(211,247,5,0.3);
    z-index: 2;
}

.history-card {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: var(--radius);
    padding: 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    transition: 0.3s;
    max-width: 340px;
    width: 100%;
    backdrop-filter: blur(4px);
}

.history-card:hover {
    background: rgba(255,255,255,0.1);
    transform: scale(1.02);
}

.history-avatar {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid rgba(211,247,5,0.5);
    flex-shrink: 0;
}

.history-info { min-width: 0; }

.history-name {
    font-size: 13.5px;
    font-weight: 700;
    color: #fff;
    line-height: 1.3;
    margin-bottom: 3px;
}

.history-role {
    font-size: 11px;
    font-weight: 600;
    color: var(--accent);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.history-period {
    font-size: 11.5px;
    color: rgba(255,255,255,0.55);
    display: flex;
    align-items: center;
    gap: 4px;
    margin-bottom: 4px;
}

.history-remark {
    font-size: 11px;
    color: rgba(255,255,255,0.4);
    font-style: italic;
}

.history-fb {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-top: 6px;
    font-size: 11px;
    color: #90b8ff;
    text-decoration: none;
    font-weight: 600;
}

.history-fb:hover { color: #fff; }

/* Mobile timeline fallback */
@media (max-width: 767px) {
    .timeline::before { left: 20px; }
    .timeline-item,
    .timeline-item:nth-child(even) {
        justify-content: flex-start;
        padding-left: 50px;
        padding-right: 0;
    }
    .timeline-dot { left: 20px; }
    .history-card { max-width: 100%; }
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

/* ══ ANIMATION ══ */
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
<div class="mgmt-hero">
    <div class="hero-badge">🏛 Official</div>
    <h1>School Management Committee</h1>
    <p>Shree Saraswati Secondary School, Damak-9, Jhapa</p>
</div>

{{-- ══ STATS BAR ══ --}}
<div class="stats-bar">
    <div class="container">
        <div class="d-flex justify-content-center align-items-center gap-4 flex-wrap">
            <div class="stat-item">
                <div class="num">9</div>
                <div class="lbl">Current Members</div>
            </div>
            <div class="stat-divider d-none d-sm-block"></div>
            <div class="stat-item">
                <div class="num">11</div>
                <div class="lbl">Past Chairpersons</div>
            </div>
            <div class="stat-divider d-none d-sm-block"></div>
            <div class="stat-item">
                <div class="num">2024</div>
                <div class="lbl">Established (BS)</div>
            </div>
            <div class="stat-divider d-none d-sm-block"></div>
            <div class="stat-item">
                <div class="num">2082</div>
                <div class="lbl">Current Term</div>
            </div>
        </div>
    </div>
</div>

<div style="background:var(--light); padding-bottom: 20px;">

{{-- ══ CURRENT COMMITTEE ══ --}}
<div class="container">

    <div class="section-header fade-up">
        <div class="label">✦ Active Term 2082</div>
        <h2>Current Management Committee</h2>
        <div class="underline"></div>
    </div>

   @php
$current = [
    [
        "name"  => "Rewat Raj Puri (Gagan Puri)",
        "role"  => "SMC Chairman",
        "desc"  => "Leading the committee with a vision for excellence in educational infrastructure and student success.",
        "img"   => asset('assets/images/rewat_raj_puri.jpg'),
        "fb"    => "https://www.facebook.com/gagan.puri.877009",
        "badge" => "chairman",
        "label" => "Chairman"
    ],
    [
        "name"  => "Shree Sitaram Dhakal",
        "role"  => "Member Secretary / Principal",
        "desc"  => "Ensuring effective communication between management and academic administration.",
        "img"   => asset('assets/images/sitaram_dhakal.jpg'),
        "fb"    => "https://www.facebook.com/sitaram.dhakal.79",
        "badge" => "secretary",
        "label" => "Member Secretary"
    ],
    [
        "name"  => "Mr. Som Bahadur Tamang",
        "role"  => "Member",
        "desc"  => "Works collectively for effective school management.",
        "img"   => asset('assets/images/som_bahadur_tamang.jpg'),
        "fb"    => "https://www.facebook.com/somtamang.somtamang.180",
        "badge" => "",
        "label" => ""
    ],
    [
        "name"  => "Mrs. Dhan Kumari Adhikari",
        "role"  => "Member",
        "desc"  => "Supports school governance and planning.",
        "img"   => asset('assets/images/dhan_kumari_adhikari.jpg'),
        "fb"    => "#",
        "badge" => "",
        "label" => ""
    ],
    [
        "name"  => "Mrs. Sapana B.K",
        "role"  => "Member",
        "desc"  => "Supports school governance and planning.",
        "img"   => asset('assets/images/sapana_bk.jpg'),
        "fb"    => "#",
        "badge" => "",
        "label" => ""
    ],
    [
        "name"  => "Mr. Kuber Prasad Bhattarai",
        "role"  => "Ward Representative (Ward 9 Chairperson)",
        "desc"  => "Supports monitoring, funding and community coordination.",
        "img"   => asset('assets/images/kuber_prasad_bhattarai.jpg'),
        "fb"    => "https://www.facebook.com/kuber.bhattarai.16",
        "badge" => "ward",
        "label" => "Ward Rep"
    ],
    [
        "name"  => "Mr. Ramesh Rijal",
        "role"  => "Member",
        "desc"  => "Works collectively for transparent school management.",
        "img"   => asset('assets/images/ramesh_rijal.jpg'),
        "fb"    => "https://www.facebook.com/ramesh.rijal.5",
        "badge" => "",
        "label" => ""
    ],
    [
        "name"  => "Mrs. Indira Bhandari Kafle",
        "role"  => "Member",
        "desc"  => "Supports school governance and planning.",
        "img"   => asset('assets/images/indira_bhandari_kafle.jpg'),
        "fb"    => "https://www.facebook.com/ikafle12",
        "badge" => "",
        "label" => ""
    ],
    [
        "name"  => "Mr. Yogendra Prasad Acharya",
        "role"  => "Teacher Representative",
        "desc"  => "Represents teachers in management coordination.",
        "img"   => asset('assets/images/yogendra_acharya.jpg'),
        "fb"    => "https://www.facebook.com/acharya.yogendra.2025",
        "badge" => "teacher",
        "label" => "Teacher Rep"
    ],
];
@endphp
    {{-- Chairman highlighted row --}}
    <div class="row justify-content-center mb-4 fade-up">
        <div class="col-md-4 col-lg-3">
            @php $m = $current[0]; @endphp
            <div class="member-card chairman-card h-100">
                <span class="member-badge badge-chairman">⭐ {{ $m['label'] }}</span>
                <img src="{{ $m['img'] }}" class="member-avatar"
                     onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($m['name']) }}&background=0a1f5c&color=fff'">
                <div class="member-name">{{ $m['name'] }}</div>
                <div class="member-role">{{ $m['role'] }}</div>
                <div class="member-desc">{{ $m['desc'] }}</div>
                <a href="{{ $m['fb'] }}" class="btn-fb" target="_blank">
                    <i class="fab fa-facebook"></i> Facebook
                </a>
            </div>
        </div>
    </div>

    {{-- Remaining members --}}
    <div class="row g-4">
        @foreach(array_slice($current, 1) as $i => $m)
        <div class="col-md-4 col-lg-3 fade-up" style="transition-delay: {{ ($i * 0.07) }}s">
            <div class="member-card h-100">
                @if($m['badge'])
                <span class="member-badge badge-{{ $m['badge'] }}">{{ $m['label'] }}</span>
                @endif
                <img src="{{ $m['img'] }}" class="member-avatar"
                     onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($m['name']) }}&background=1648c8&color=fff'">
                <div class="member-name">{{ $m['name'] }}</div>
                <div class="member-role">{{ $m['role'] }}</div>
                <div class="member-desc">{{ $m['desc'] }}</div>
                @if($m['fb'] !== '#')
                <a href="{{ $m['fb'] }}" class="btn-fb" target="_blank">
                    <i class="fab fa-facebook"></i> Facebook
                </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>

</div>

</div>{{-- end light bg --}}

{{-- ══ HISTORY SECTION ══ --}}
<div class="history-section">
    <div class="container">

        <div class="section-header fade-up">
            <div class="label">📜 Since 2024 BS</div>
            <h2>Chairpersons Through History</h2>
            <div class="underline"></div>
        </div>

        @php
$history = [
    [
        "Shri Ishwor B. Adhikari (श्री ईश्वर व. अधिकारी)",
        "Founder",
        "2024 – 2048 BS",
        "Founder (संस्थापक)",
        asset('assets/images/ishwor.jpg'),
        ""
    ],
    [
        "Shri Gopal Koirala (श्री गोपाल कोइराला)",
        "Chairman",
        "2049 Kartik 3 – 2054 Asoj 17",
        "",
        asset('assets/images/gopal.jpg'),
        ""
    ],
    [
        "Committee Not Formed",
        "Vacant Period",
        "2054 Asoj – 2058 Poush",
        "वि. व्यवस्थापन स. गठन नभएको",
        asset('assets/images/default.jpg'),
        ""
    ],
    [
        "Shri Bhakta B. Niraula (श्री भक्त व. निरौला)",
        "Chairman",
        "2059 Poush 23 – 2065 Shrawan 10",
        "",
        asset('assets/images/bhakta_b_niraula.jpg'),
        "https://www.facebook.com/bhakta.niroula.563132"
    ],
    [
        "Shri Shankar Chapagai (श्री शंकर चापागाईं)",
        "Chairman",
        "2065 Bhadra 13 – 2066 Bhadra",
        "",
        asset('assets/images/shankar_chapagai.jpg'),
        "https://www.facebook.com/kabi.kanchha"
    ],
    [
        "Shri Govinda Basnet (श्री गोविन्द बस्नेत)",
        "Chairman",
        "2066 Bhadra 10 – 2069 Ashadh 15",
        "",
        asset('assets/images/govinda_basnet.jpg'),
        ""
    ],
    [
        "Shri Govinda Basnet (श्री गोविन्द बस्नेत)",
        "Chairman",
        "2069 Shrawan 14 – 2073 Magh 26",
        "",
        asset('assets/images/govinda_basnet.jpg'),
        ""
    ],
    [
        "Shri Yogeshwor Luintel (श्री योगेश्वर लुइँटेल)",
        "Senior Member",
        "2073 Magh 27 – 2075 Shrawan",
        "जेष्ठ सदस्यको रुपमा",
        asset('assets/images/yogeshwor.jpg'),
        ""
    ],
    [
        "Shri Samin Rijal (श्री समिन रिजाल)",
        "Chairperson",
        "2075 Asoj 8 – 2079 Jestha 5",
        "Ward Chairperson (Municipality/WMC nominated)",
        asset('assets/images/samin.jpg'),
        ""
    ],
    [
        "Shri Rewat Raj Puri (श्री रेवतराज पुरी)",
        "Chairman",
        "2079/04/29 – 2082/04/28",
        "",
        asset('assets/images/rewat_raj_puri.jpg'),
        "https://www.facebook.com/gagan.puri.877009"
    ],
    [
        "Shri Rewat Raj Puri (श्री रेवतराज पुरी)",
        "Chairman",
        "2082/08/01 – Present",
        "Current Chairman",
        asset('assets/images/rewat_raj_puri.jpg'),
        "https://www.facebook.com/gagan.puri.877009"
    ],
];
@endphp

        <div class="timeline">
            @foreach($history as $i => $h)
            <div class="timeline-item fade-up" style="transition-delay: {{ $i * 0.06 }}s">
                <div class="timeline-dot"></div>
                <div class="history-card">
                    <img src="{{ $h[4] }}" class="history-avatar"
                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($h[0]) }}&background=1648c8&color=fff'">
                    <div class="history-info">
                        <div class="history-name">{{ $h[0] }}</div>
                        <div class="history-role">{{ $h[1] }}</div>
                        <div class="history-period">📅 {{ $h[2] }}</div>
                        @if(!empty($h[3]))
                        <div class="history-remark">{{ $h[3] }}</div>
                        @endif
                        @if(!empty($h[5]))
                        <a href="{{ $h[5] }}" target="_blank" class="history-fb">
                            <i class="fab fa-facebook"></i> Facebook
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>

<script>
// Scroll-triggered fade-in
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
