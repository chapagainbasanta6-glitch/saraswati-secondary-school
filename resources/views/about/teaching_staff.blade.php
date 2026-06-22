@extends('layouts.main')

@section('content')

<style>
/* ══ VARIABLES ══ */
:root {
    --navy:    #0a1f5c;
    --blue:    #1648c8;
    --accent:  #d3f705;
    --light:   #f4f7fc;
    --card-bg: #ffffff;
    --text:    #1a2340;
    --muted:   #64748b;
    --radius:  14px;
    --green:   #16a34a;
    --teal:    #0891b2;
    --purple:  #7c3aed;
    --orange:  #ea580c;
}

/* ══ HERO ══ */
.staff-hero {
    position: relative;
    background:
        linear-gradient(150deg, rgba(10,31,92,0.93) 0%, rgba(0,0,0,0.72) 100%),
        url('{{ asset('assets/images/teaching-staff.jpg') }}') no-repeat;
    background-size: cover;
    background-position: center;
    color: #fff;
    padding: 88px 20px 76px;
    text-align: center;
    overflow: hidden;
}

.staff-hero::after {
    content: '';
    position: absolute;
    bottom: -2px; left: 0; right: 0;
    height: 56px;
    background: var(--light);
    clip-path: ellipse(55% 100% at 50% 100%);
}

.hero-chip {
    display: inline-block;
    background: var(--accent);
    color: var(--navy);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 4px 16px;
    border-radius: 30px;
    margin-bottom: 16px;
}

.staff-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(28px, 5vw, 52px);
    font-weight: 900;
    margin-bottom: 10px;
}

.staff-hero p {
    font-size: clamp(13px, 2vw, 17px);
    color: rgba(255,255,255,0.7);
    margin: 0;
}

/* ══ STATS BAR ══ */
.stats-bar {
    background: linear-gradient(90deg, var(--navy), var(--blue));
    padding: 22px 0;
    text-align: center;
}

.stat-num {
    font-family: 'Playfair Display', serif;
    font-size: 32px;
    font-weight: 900;
    color: var(--accent);
    line-height: 1;
}

.stat-lbl {
    font-size: 11px;
    color: rgba(255,255,255,0.65);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 3px;
}

.stat-div {
    width: 1px;
    height: 44px;
    background: rgba(255,255,255,0.12);
}

/* ══ SECTION HEADER ══ */
.sec-header {
    text-align: center;
    margin: 60px 0 32px;
}

.sec-header .chip {
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 3px 14px;
    border-radius: 20px;
    margin-bottom: 10px;
}

.chip-secondary { background: rgba(22,72,200,0.1); color: var(--blue); }
.chip-lower     { background: rgba(22,163,74,0.1);  color: var(--green); }
.chip-pre       { background: rgba(234,88,12,0.1);  color: var(--orange); }
.chip-autism    { background: rgba(124,58,237,0.1); color: var(--purple); }
.chip-visual    { background: rgba(8,145,178,0.1);  color: var(--teal); }

.sec-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(20px, 3vw, 30px);
    font-weight: 900;
    color: var(--navy);
    margin-bottom: 10px;
}

.sec-header .bar {
    width: 60px;
    height: 4px;
    border-radius: 4px;
    margin: 0 auto;
}

.bar-blue   { background: linear-gradient(90deg, var(--blue), var(--accent)); }
.bar-green  { background: linear-gradient(90deg, var(--green), #86efac); }
.bar-orange { background: linear-gradient(90deg, var(--orange), #fcd34d); }
.bar-purple { background: linear-gradient(90deg, var(--purple), #c4b5fd); }
.bar-teal   { background: linear-gradient(90deg, var(--teal), #67e8f9); }

/* ══ STAFF CARD ══ */
.staff-card {
    background: var(--card-bg);
    border-radius: var(--radius);
    box-shadow: 0 4px 20px rgba(10,31,92,0.07);
    padding: 26px 18px 20px;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
    border: 1px solid rgba(22,72,200,0.06);
    position: relative;
    overflow: hidden;
    height: 100%;
}

.staff-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    opacity: 0;
    transition: opacity 0.3s;
}

.staff-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 16px 36px rgba(10,31,92,0.13);
}

.staff-card:hover::before { opacity: 1; }

/* Color variants */
.card-blue::before   { background: linear-gradient(90deg, var(--blue), var(--accent)); }
.card-green::before  { background: linear-gradient(90deg, var(--green), #86efac); }
.card-orange::before { background: linear-gradient(90deg, var(--orange), #fcd34d); }
.card-purple::before { background: linear-gradient(90deg, var(--purple), #c4b5fd); }
.card-teal::before   { background: linear-gradient(90deg, var(--teal), #67e8f9); }

/* Principal card */
.card-principal {
    border: 2px solid #f0a500;
    background: linear-gradient(160deg, #fffbf0 0%, #fff 70%);
}
.card-principal::before {
    background: linear-gradient(90deg, #f0a500, var(--accent));
    opacity: 1;
}

/* Avatar ring color by section */
.staff-img {
    width: 96px;
    height: 96px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--blue);
    margin: 0 auto 12px;
    display: block;
    transition: transform 0.3s;
}

.card-principal .staff-img { width: 112px; height: 112px; border-color: #f0a500; }
.card-green  .staff-img    { border-color: var(--green); }
.card-orange .staff-img    { border-color: var(--orange); }
.card-purple .staff-img    { border-color: var(--purple); }
.card-teal   .staff-img    { border-color: var(--teal); }

.staff-card:hover .staff-img { transform: scale(1.05); }

.staff-name {
    font-weight: 700;
    font-size: 14.5px;
    color: var(--text);
    margin-bottom: 3px;
    line-height: 1.3;
}

.staff-role {
    font-size: 12px;
    font-weight: 600;
    color: var(--blue);
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-bottom: 6px;
}

.card-green  .staff-role { color: var(--green); }
.card-orange .staff-role { color: var(--orange); }
.card-purple .staff-role { color: var(--purple); }
.card-teal   .staff-role { color: var(--teal); }
.card-principal .staff-role { color: #b45309; }

.subject-tag {
    display: inline-block;
    background: rgba(22,72,200,0.08);
    color: var(--blue);
    font-size: 11.5px;
    font-weight: 600;
    padding: 3px 11px;
    border-radius: 20px;
    margin-bottom: 12px;
}

.card-green  .subject-tag { background: rgba(22,163,74,0.09);  color: var(--green); }
.card-orange .subject-tag { background: rgba(234,88,12,0.09);  color: var(--orange); }
.card-purple .subject-tag { background: rgba(124,58,237,0.09); color: var(--purple); }
.card-teal   .subject-tag { background: rgba(8,145,178,0.09);  color: var(--teal); }
.card-principal .subject-tag { background: rgba(240,165,0,0.12); color: #92400e; }

.btn-fb {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 14px;
    background: #1877f2;
    color: #fff;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s;
}

.btn-fb:hover { background: #0d5cbf; color: #fff; transform: scale(1.04); }

/* No-fb placeholder */
.no-fb {
    display: inline-block;
    padding: 6px 14px;
    background: #f1f5f9;
    color: #94a3b8;
    border-radius: 20px;
    font-size: 11px;
}

/* ══ SECTION DIVIDER ══ */
.sec-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(22,72,200,0.15), transparent);
    margin: 20px 0 0;
}

/* ══ FADE-UP ANIMATION ══ */
.fade-up {
    opacity: 0;
    transform: translateY(22px);
    transition: opacity 0.5s ease, transform 0.5s ease;
}
.fade-up.visible { opacity: 1; transform: translateY(0); }

/* ══ SECTION WRAPPER ══ */
.section-wrap {
    padding: 0 0 20px;
    background: var(--light);
}
.qualification-space{
    min-height: 22px; /* keeps space even if qualification is empty */
    font-size: 12px;
    color: var(--muted);
    margin-top: 4px;
    margin-bottom: 8px;
}
</style>

{{-- ══ HERO ══ --}}
<div class="staff-hero">
    <div class="hero-chip">👩‍🏫 Our Educators</div>
    <h1>Teaching Staff</h1>
    <p>Shree Saraswati Secondary School, Damak-9, Jhapa</p>
</div>

{{-- ══ STATS BAR ══ --}}
<div class="stats-bar">
    <div class="container">
        <div class="d-flex justify-content-center align-items-center gap-4 flex-wrap">
            <div><div class="stat-num">19</div><div class="stat-lbl">Secondary</div></div>
            <div class="stat-div d-none d-sm-block"></div>
            <div><div class="stat-num">8</div><div class="stat-lbl">Lower Secondary</div></div>
            <div class="stat-div d-none d-sm-block"></div>
            <div><div class="stat-num">10</div><div class="stat-lbl">Primary</div></div>
            <div class="stat-div d-none d-sm-block"></div>
            <div><div class="stat-num">3</div><div class="stat-lbl">Pre-Primary</div></div>
            <div class="stat-div d-none d-sm-block"></div>
            <div><div class="stat-num">5</div><div class="stat-lbl">Special Ed.</div></div>
        </div>
    </div>
</div>

<div class="section-wrap">
<div class="container">

{{-- ══════════════════════════════════════
     SECONDARY LEVEL
══════════════════════════════════════ --}}
<div class="sec-header fade-up">
    <div class="chip chip-secondary">🏫 Secondary Level</div>
    <h2>माध्यमिक तह — Secondary Level</h2>
    <div class="bar bar-blue"></div>
</div>

@php
$secondary = [
    ["Shree Sitaram Dhakal",       "Principal",            "English",       asset('assets/images/sitaram_dhakal.jpg'),     "https://www.facebook.com/sitaram.dhakal.79",  "principal" , "MA / M.Ed"],
    ["Shree Bhagirath Mishra",     "Assistant Headmaster", "English",       asset('assets/images/bhagirath_mishra.jpg'),     "https://www.facebook.com/bhagirath.mishra.794528",    "blue" , "MA / M.Ed"],
    ["Shree Shivaprasad Regmi",    "Teacher",              "Nepali",        asset('assets/images/shivaprasad_regmi.jpg'),    "https://www.facebook.com/shiva.pranat",               "blue"  ,"MA / M.Ed"],
    ["Shree Shivaprasad Dhakal",   "Teacher",              "Nepali",        asset('assets/images/shivaprasad_dhakal.jpg'),   "https://www.facebook.com/shiva.dhakal.106",           "blue" , "MA / M.Ed"],
    ["Shree Bhimprasad Sapkota",   "Teacher",              "Accountancy",   asset('assets/images/bhimprasad_sapkota.jpg'),   "https://www.facebook.com/bhimpd.sapkota.142",         "blue"  ,"MBA"],
    ["Shree Tikaram Dahal",        "Teacher",              "Computer",      asset('assets/images/tikaram_dahal.jpg'),        "https://www.facebook.com/dip.dahal.3",                "blue" , "B.E (Computer)"],
    ["Shree Yogendra Acharya",     "Teacher",              "Physics",       asset('assets/images/yogendra_acharya.jpg'),     "https://www.facebook.com/acharya.yogendra.2025",      "blue" , "M.sc Phyiscs"],
    ["Shree Dipak Bhattarai",      "Teacher",              "Chemistry",     asset('assets/images/dipak_bhattarai.jpg'),      "https://www.facebook.com/deepak.bhattarai.7330",      "blue",  "Msc. Chemistry"],
    ["Sumit Kumar Shah",           "Teacher",              "Computer",      asset('assets/images/sumit_kumar_shah.jpg'),     "https://www.facebook.com/sumit.shah.631953",          "blue" , "B.E(Computer Engineering)"],
    ["Shree Chhabilal Nepal",      "Teacher",              "Science / Math",asset('assets/images/chhavilal_nepal.jpg'),      "https://www.facebook.com/chhabi.nepal.54",            "blue","Bsc/B.Ed/M.Ed"],
    ["Shree Bimala Mishra",        "Teacher",              "Social Studies",asset('assets/images/bimala_mishra.jpg'),        "https://www.facebook.com/bimala.mishra.5",            "blue","M.Ed"],
    ["Shree Kulraj Poudel",        "Teacher",              "Mathematics",   asset('assets/images/kulraj_poudel.jpg'),        "https://www.facebook.com/kulraj.paudel",              "blue","M.Ed"],
    ["Shree Bandana Bhattarai",    "Teacher",              "Accountancy",   asset('assets/images/bandana_bhattarai.jpg'),    "https://www.facebook.com/bandanaa.kafle",             "blue","M.Ed"],
    ["Shree Manoj Gajurel",        "Teacher",              "Science",       asset('assets/images/manoj_gajurel.jpg'),        "https://www.facebook.com/manoj.gajurel",              "blue","Msc/M.Ed"],
    ["Shree Bishnu Gurung",        "Teacher",              "Electronics",   asset('assets/images/bishnu_gurung.jpg'),        "https://www.facebook.com/bishnubgurung",              "blue","B.E(E&T)/B.Ed(Computer)"],
    ["Shree Laxman Pandey",        "Teacher",              "Computer",      asset('assets/images/laxman_pandey.jpg'),        "https://www.facebook.com/laxman.panday.96",           "blue"  , "BIT"],
    ["Shree Savita Dhakal",        "Teacher",              "English",       asset('assets/images/savita_dhakal.jpg'),        "https://www.facebook.com/sabita.dhakal.311",          "blue","B.Ed"],
    ["Shree Santosh Kumar Thakur", "Teacher",              "English",       asset('assets/images/santosh_kumar_thakur.jpg'), "https://www.facebook.com/santosh.thakur.917719", "blue","MA/B.Ed"],
    ["Shree Yubraj Nepal",         "Teacher",              "Mathematics",   asset('assets/images/yubraj_nepal.jpg'),         "",                                                    "blue" ,"M.Sc. IT"],
];
@endphp

{{-- Principal row --}}
<div class="row justify-content-center mb-4 fade-up">
    <div class="col-md-4 col-lg-3">
        @php $t = $secondary[0]; @endphp
        <div class="staff-card card-principal">
            <img src="{{ $t[3] }}" class="staff-img"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($t[0]) }}&background=0a1f5c&color=fff'">
            <div class="staff-name">{{ $t[0] }}</div>
            <div class="staff-role">⭐ {{ $t[1] }}</div>
            <div class="subject-tag">📘 {{ $t[2] }}</div>
<div class="qualification-space">
    {{ $t[6] ?? '' }}
</div>
<br>
            @if($t[4])
                <a href="{{ $t[4] }}" target="_blank" class="btn-fb"><i class="fab fa-facebook"></i> Facebook</a>
            @else
                <span class="no-fb">No link</span>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    @foreach(array_slice($secondary, 1) as $i => $t)
    <div class="col-md-4 col-lg-3 fade-up" style="transition-delay:{{ $i * 0.05 }}s">
        <div class="staff-card card-{{ $t[5] }}">
            <img src="{{ $t[3] }}" class="staff-img"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($t[0]) }}&background=1648c8&color=fff'">
            <div class="staff-name">{{ $t[0] }}</div>
            <div class="staff-role">{{ $t[1] }}</div>
            <div class="subject-tag">📘 {{ $t[2] }}</div>
<div class="qualification-space">
    {{ $t[6] ?? '' }}
</div>
<br>
            @if($t[4])
                <a href="{{ $t[4] }}" target="_blank" class="btn-fb"><i class="fab fa-facebook"></i> Facebook</a>
            @else
                <span class="no-fb">No link</span>
            @endif
        </div>
    </div>
    @endforeach
</div>

<div class="sec-divider mt-5"></div>

{{-- ══════════════════════════════════════
     LOWER SECONDARY & PRIMARY
══════════════════════════════════════ --}}
<div class="sec-header fade-up">
    <div class="chip chip-lower">🏫 Lower Secondary & Primary</div>
    <h2>निम्न माध्यमिक तथा प्राथमिक तह</h2>
    <div class="bar bar-green"></div>
</div>

@php
$primary = [
    ["Shree Harikumar Subedi",      "Lower Secondary", "Social Studies", asset('assets/images/harikumar_subedi.jpg'),      "https://www.facebook.com/hari.subedi.7503314", "blue", "B.Ed"],
    ["Shree Devibhakt Niraula",     "Lower Secondary", "English",        asset('assets/images/devibhakt_niraula.jpg'),     "https://www.facebook.com/devibhakta.niroula.96", "blue", "M.Ed"],
    ["Shree Tulasa Khanal",         "Lower Secondary", "Nepali",         asset('assets/images/tulasa_khanal.jpg'),         "https://www.facebook.com/tulasa.khanal.752", "blue", "B.Ed"],
    ["Shree Loknath Gajurel",       "Lower Secondary", "Science",        asset('assets/images/loknath_gajurel.jpg'),       "https://www.facebook.com/loknath.gajurel.1", "blue", "Bsc/B.Ed"],
    ["Shree Dilliram Mishra",       "Lower Secondary", "Social Studies", asset('assets/images/dilliram_mishra.jpg'),       "https://www.facebook.com/dilli.mishra.7", "blue", "MBS/B.Ed"],
    ["Shree Jagat Prasad Mishra",   "Lower Secondary", "Mathematics",    asset('assets/images/jagat_prasad_mishra.jpg'),   "https://www.facebook.com/jagatprakash.mishra.1", "blue", "MSc/B.Ed"],
    ["Shree Sanjaya Chhetri",       "Lower Secondary", "Electronics",    asset('assets/images/sanjaya_chhetri.jpg'),       "https://www.facebook.com/chetri.sanjay", "blue", "B.E(E&T)"],
    ["Shree Prakash Pokhrel",       "Lower Secondary", "Computer",       asset('assets/images/prakash_pokhrel.jpg'),       "https://www.facebook.com/Prakashpokhrel49", "blue", "BSC(CSIT)/ MSC(E-governance)"],
    ["Shree Ganesh Khanal",         "Primary",         "General",        asset('assets/images/ganesh_khanal.jpg'),         "https://www.facebook.com/ganesh.khanal.1297", "blue", "Intermediate in Arts"],
    ["Shree Sushila Rayamajhi",     "Primary",         "General",        asset('assets/images/sushila_rayamajhi.jpg'),     "https://www.facebook.com/sushilarayamajhi2053", "blue", "Intermediate in Arts"],
    ["Shree Tekmaya Baral",         "Primary",         "General",        asset('assets/images/tekmaya_baral.jpg'),         "https://www.facebook.com/tekmaya.baral.5", "blue", "Intermediate in Arts"],
    ["Shree Himmat Khadka",         "Primary",         "General",        asset('assets/images/himmat_khadka.jpg'),         "https://www.facebook.com/himmat.khadka.1", "blue", "MA/M.Ed"],
    ["Shree Kajankumari Khatiwada", "Primary",         "General",        asset('assets/images/kajankumari_khatiwada.jpg'), "https://www.facebook.com/friends/suggestions/?profile_id=100004480327481", "blue", "I.Ed"],
    ["Shree Fanindrakumar Bhattarai","Primary",        "General",        asset('assets/images/fanindrakumar_bhattarai.jpg'), "", "B.Ed"],
    ["Shree Minakumari Khanal",     "Primary",         "General",        asset('assets/images/minakumari_khanal.jpg'),     "", "I.Ed"],
    ["Shree Indira Sharma Bhandari","Primary",         "General",        asset('assets/images/indira_sharma_bhandari.jpg'),"https://www.facebook.com/indira.bhandari.507", "blue", "I.Ed"],
    ["Shree Basudev Dhungel",       "Primary",         "General",        asset('assets/images/basudev_dhungel.jpg'),       "https://www.facebook.com/basudev.dhungel.7", "blue", "BA/B.Ed"],
    ["Shree Vivek Bhattarai",       "Primary",         "General",        asset('assets/images/vivek_bhattarai.jpg'),       "https://www.facebook.com/bibek.bhattarai.58", "blue", "B.Ed"],
    ["Shree Manmaya Timsina",       "Primary",         "General",        asset('assets/images/manmaya_timsina.jpg'),       "", "B.Ed"],
];
@endphp

<div class="row g-4">
    @foreach($primary as $i => $t)
    <div class="col-md-4 col-lg-3 fade-up" style="transition-delay:{{ ($i % 4) * 0.06 }}s">
        <div class="staff-card card-green">
            <img src="{{ $t[3] }}" class="staff-img"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($t[0]) }}&background=16a34a&color=fff'">
            <div class="staff-name">{{ $t[0] }}</div>
            <div class="staff-role">{{ $t[1] }}</div>
            <div class="subject-tag">📘 {{ $t[2] }}</div>
<div class="qualification-space">
    {{ $t[6] ?? '' }}
</div>
<br>

            @if(!empty($t[4]))
                <a href="{{ $t[4] }}" target="_blank" class="btn-fb"><i class="fab fa-facebook"></i> Facebook</a>
            @else
                <span class="no-fb">No link</span>
            @endif
        </div>
    </div>
    @endforeach
</div>

<div class="sec-divider mt-5"></div>

{{-- ══════════════════════════════════════
     PRE-PRIMARY
══════════════════════════════════════ --}}
<div class="sec-header fade-up">
    <div class="chip chip-pre">🌱 Pre-Primary</div>
    <h2>पूर्व प्राथमिक तह — Pre-Primary Level</h2>
    <div class="bar bar-orange"></div>
</div>

@php
$pre = [
    [
        "Shree Sharmila Kunwar",
        "Pre-Primary Teacher",
        asset('assets/images/sharmila_kunwar.jpg'),
        "https://www.facebook.com/sarmila.subedi.707985",


    ],
    [
        "Shree Sushila Pokhrel",
        "Pre-Primary Teacher",
        asset('assets/images/sushila_pokhrel.jpg'),
        "https://www.facebook.com/sushila.pokhrelbhattarai.9",

    ],
    [
        "Shree Bhaumkumari Poudel",
        "Pre-Primary Teacher",
        asset('assets/images/default.jpg'),
        "",
    ],
];
@endphp

<div class="row justify-content-center g-4">
    @foreach($pre as $i => $t)
    <div class="col-md-4 col-lg-3 fade-up" style="transition-delay:{{ $i * 0.08 }}s">
        <div class="staff-card card-orange">
            <img src="{{ $t[2] }}" class="staff-img"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($t[0]) }}&background=ea580c&color=fff'">
            <div class="staff-name">{{ $t[0] }}</div>
            <div class="staff-role">{{ $t[1] }}</div><br>
            @if(!empty($t[3]))
                <a href="{{ $t[3] }}" target="_blank" class="btn-fb"><i class="fab fa-facebook"></i> Facebook</a>
            @else
                <span class="no-fb">No link</span>
            @endif
        </div>
    </div>
    @endforeach
</div>

<div class="sec-divider mt-5"></div>

{{-- ══════════════════════════════════════
     SPECIAL EDUCATION — AUTISM CENTER
══════════════════════════════════════ --}}
<div class="sec-header fade-up">
    <div class="chip chip-autism">🧩 Autism Center</div>
    <h2>Special Education — Autism Center</h2>
    <div class="bar bar-purple"></div>
</div>

@php
$special = [
    [
        "Shree Sabita Koirala Bhattarai",
        "Special Ed. Teacher",
        asset('assets/images/sabita_koirala_bhattarai.jpg'),
        "https://www.facebook.com/sabita.koirala.5836",
        "blue",
        "M.Sc. IT"
    ],
    [
        "Shree Puja Shrestha",
        "Special Ed. Teacher",
        asset('assets/images/puja_shrestha.jpg'),
        "https://www.facebook.com/pooja.shrestha.3511",
        "blue",
        "M.Sc. IT"
    ],
    [
        "Shree Savina Rijal",
        "Special Ed. Teacher",
        asset('assets/images/savina_rijal.jpg'),
        "https://www.facebook.com/sabina.s.rijal",
        "blue",
        "M.Sc. IT"
    ],
    [
        "Shree Suja Shah",
        "Special Ed. Teacher",
        asset('assets/images/suja_shah.jpg'),
        "https://www.facebook.com/kali.shah.75",
        "blue",
        "M.Sc. IT"
    ],
    [
        "Shree Bhavana Pokhrel",
        "Special Ed. Teacher",
        asset('assets/images/bhavana_pokhrel.jpg'),
        "https://www.facebook.com/Suppose009917320",
        "blue",
        "M.Sc. IT"
    ],
];
@endphp
<div class="row justify-content-center g-4">
    @foreach($special as $i => $t)
    <div class="col-md-4 col-lg-3 fade-up" style="transition-delay:{{ $i * 0.08 }}s">
        <div class="staff-card card-purple">
            <img src="{{ $t[2] }}" class="staff-img"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($t[0]) }}&background=7c3aed&color=fff'">
            <div class="staff-name">{{ $t[0] }}</div>
            <div class="staff-role">{{ $t[1] }}</div><br>
            @if(!empty($t[3]))
                <a href="{{ $t[3] }}" target="_blank" class="btn-fb"><i class="fab fa-facebook"></i> Facebook</a>
            @else
                <span class="no-fb">No link</span>
            @endif
        </div>
    </div>
    @endforeach
</div>

<div class="sec-divider mt-5"></div>

{{-- ══════════════════════════════════════
     VISUALLY IMPAIRED RESOURCE CLASS
══════════════════════════════════════ --}}
<div class="sec-header fade-up">
    <div class="chip chip-visual">👁 Visually Impaired</div>
    <h2>दृष्टिविहीन स्रोत कक्षा — Resource Class</h2>
    <div class="bar bar-teal"></div>
</div>

<div class="row justify-content-center g-4 pb-5">
    <div class="col-md-4 col-lg-3 fade-up">
        <div class="staff-card card-teal">
            <img src="{{ asset('assets/images/manmaya_timsina.jpg') }}" class="staff-img"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode('Shree Manmaya Timsina') }}&background=0891b2&color=fff'">
            <div class="staff-name">Shree Manmaya Timsina</div>
            <div class="staff-role">Primary / Resource Teacher</div><br>
            <span class="no-fb">No link</span>
        </div>
    </div>
</div>

</div>{{-- end container --}}
</div>{{-- end section-wrap --}}

<script>
const obs = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }
    });
}, { threshold: 0.08 });
document.querySelectorAll('.fade-up').forEach(el => obs.observe(el));
</script>

@endsection
