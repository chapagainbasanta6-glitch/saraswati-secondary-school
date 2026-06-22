<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="theme-color" content="#002b88">
    <title>Saraswati Secondary School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
#page-loader {
    position: fixed;
    inset: 0;
    background: #0b1325;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 999999;
    transition: opacity 0.5s ease, visibility 0.5s ease;
}
#page-loader.hidden {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}
.loader-logo-wrap {
    position: relative;
    width: 80px;
    height: 80px;
    margin-bottom: 22px;
}
.loader-logo-wrap img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
    position: relative;
    z-index: 2;
}
.loader-ring-svg {
    position: absolute;
    inset: -10px;
    width: calc(100% + 20px);
    height: calc(100% + 20px);
}
.loader-name {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    font-weight: 700;
    color: #fff;
    text-align: center;
    margin-bottom: 5px;
    opacity: 0;
    transform: translateY(10px);
    animation: loaderFadeUp 0.5s ease 0.2s forwards;
}
.loader-tagline {
    font-size: 10px;
    font-weight: 600;
    color: #d3f705;
    letter-spacing: 4px;
    text-transform: uppercase;
    text-align: center;
    margin-bottom: 30px;
    opacity: 0;
    transform: translateY(6px);
    animation: loaderFadeUp 0.4s ease 0.4s forwards;
}
@keyframes loaderFadeUp {
    to { opacity: 1; transform: translateY(0); }
}
.loader-track {
    width: 180px;
    height: 2px;
    background: rgba(255,255,255,0.1);
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 10px;
    opacity: 0;
    animation: loaderFadeUp 0.4s ease 0.5s forwards;
}
.loader-fill {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, #003893, #d3f705);
    border-radius: 2px;
}
.loader-pct {
    font-size: 11px;
    color: rgba(255,255,255,0.35);
    letter-spacing: 1px;
    opacity: 0;
    animation: loaderFadeUp 0.4s ease 0.5s forwards;
}
        /* ══ RESET & BASE ══ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; font-size: 16px; }
        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            background: #f4f7fc;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
        }
        img { max-width: 100%; height: auto; }

        /* ══ HEADER ══ */
        .main-header {
            background: #fff;
            padding: 16px 0;
            border-bottom: 1px solid #eaeaea;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .header-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            flex: 1;
            min-width: 0;
        }
        .header-logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .brand-text { min-width: 0; }
        .school-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(16px, 2.5vw, 26px);
            font-weight: 900;
            color: #0f172a;
            line-height: 1.2;
            margin-bottom: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .school-address {
            font-size: clamp(11px, 1.5vw, 13px);
            color: #64748b;
            margin-bottom: 5px;
        }
        .school-motto {
            display: inline-block;
            background: #1e3a8a;
            color: #fff;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: clamp(10px, 1.2vw, 12px);
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .header-contact {
            text-align: right;
            flex-shrink: 0;
        }
        .header-contact p {
            margin-bottom: 3px;
            font-size: clamp(12px, 1.4vw, 14px);
            color: #333;
        }
        .header-contact i { color: #0b2e83; width: 18px; }
        .header-contact a { color: inherit; text-decoration: none; }
        .header-contact a:hover { color: #0b2e83; }

        /* ══ NAVBAR ══ */
        .main-navbar {
            background: linear-gradient(90deg, #002b88, #0044cc);
            padding: 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .main-navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 52px;
        }
        .nav-toggler {
            display: none;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 8px;
            padding: 8px 12px;
            cursor: pointer;
            color: #fff;
            font-size: 18px;
            transition: 0.2s;
            align-items: center;
            gap: 8px;
        }
        .nav-toggler:hover { background: rgba(255,255,255,0.25); }
        .nav-menu {
            display: flex;
            align-items: center;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 2px;
            flex: 1;
        }
        .nav-menu .nav-item { position: relative; }
        .nav-menu .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-size: 13.5px;
            padding: 14px 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            text-decoration: none;
            display: block;
            white-space: nowrap;
            transition: 0.2s;
            border-bottom: 3px solid transparent;
        }
        .nav-menu .nav-link:hover,
        .nav-menu .nav-link.active {
            color: #d3f705 !important;
            border-bottom-color: #d3f705;
            background: rgba(255,255,255,0.08);
        }
        .nav-dropdown { position: relative; }
        .dropdown-menu-custom {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            min-width: 220px;
            padding: 8px 0;
            z-index: 1000;
            border: 1px solid #eef2f7;
        }
        .nav-dropdown:hover .dropdown-menu-custom,
        .nav-dropdown.open .dropdown-menu-custom {
            display: block;
            animation: dropFade 0.2s ease;
        }
        @keyframes dropFade {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .dropdown-menu-custom a {
            display: block;
            padding: 9px 18px;
            font-size: 13.5px;
            color: #2c3e50;
            text-decoration: none;
            transition: 0.2s;
            font-weight: 500;
        }
        .dropdown-menu-custom a:hover { background: #f1f5ff; color: #002b88; }
        .dropdown-menu-custom hr { margin: 6px 12px; border-color: #eee; }
        .dropdown-menu-custom .dropdown-header {
            padding: 6px 18px;
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .btn-sims {
            background: #d3f705;
            color: #111;
            border: none;
            padding: 8px 18px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            transition: 0.3s;
            white-space: nowrap;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            flex-shrink: 0;
        }
        .btn-sims:hover { background: #b8d604; transform: translateY(-2px); color: #111; }

        /* ══ FOOTER ══ */
        footer {
            background: #0f172a;
            color: #fff;
            padding: 50px 0 0;
            margin-top: 60px;
        }
        footer a { color: #ccc; text-decoration: none; transition: 0.3s; }
        footer a:hover { color: #fff; }
        .footer-heading {
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .footer-col { padding: 0 12px; }
        .fb-embed-wrap {
            background: #1c2a4a;
            border-radius: 12px;
            padding: 12px;
            border: 1px solid rgba(255,255,255,0.08);
        }
        .fb-embed-wrap iframe { border-radius: 8px; display: block; width: 100%; }
        .calendar-wrap iframe { border: 0; border-radius: 10px; overflow: hidden; width: 100%; }
        .footer-bottom {
            background: #080f1e;
            margin-top: 40px;
            padding: 20px;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.07);
        }
        .footer-bottom p { margin: 0; font-size: 13px; color: #94a3b8; }
        .footer-bottom strong { color: #60a5fa; }

        /* ══ HOLIDAY POPUP ══ */
        #holidayPopup {
            position: fixed;
            top: 16px;
            right: 16px;
            width: min(290px, calc(100vw - 32px));
            background: #fff3cd;
            border-left: 5px solid #ffc107;
            padding: 14px 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            display: none;
            z-index: 99999;
            border-radius: 8px;
            animation: slideIn 0.5s ease;
        }
        @keyframes slideIn {
            from { transform: translateX(120px); opacity: 0; }
            to   { transform: translateX(0);     opacity: 1; }
        }
        #holidayPopup h6 { margin: 0 0 5px; color: #856404; font-size: 14px; font-weight: 700; }
        #holidayPopup p  { margin: 0; font-size: 13px; color: #533d00; }
        #holidayClose {
            position: absolute;
            top: 8px; right: 10px;
            background: none; border: none;
            font-size: 18px; cursor: pointer;
            color: #856404; line-height: 1;
        }

        /* ══ MOBILE NAV ══ */
        @media (max-width: 991px) {
            .nav-toggler { display: flex; }
            .nav-collapse {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: #001f6b;
                padding: 10px 0;
                box-shadow: 0 8px 20px rgba(0,0,0,0.2);
                z-index: 999;
            }
            .nav-collapse.open { display: block; }
            .nav-menu { flex-direction: column; gap: 0; align-items: stretch; }
            .nav-menu .nav-link {
                padding: 12px 20px;
                border-bottom: 1px solid rgba(255,255,255,0.07);
                border-bottom-width: 1px !important;
                border-left: 3px solid transparent;
            }
            .nav-menu .nav-link:hover,
            .nav-menu .nav-link.active {
                border-left-color: #d3f705;
                border-bottom-color: rgba(255,255,255,0.07) !important;
                background: rgba(255,255,255,0.08);
            }
            .dropdown-menu-custom {
                position: static;
                box-shadow: none;
                border-radius: 0;
                border: none;
                background: rgba(0,0,0,0.25);
                padding: 0;
                display: none;
            }
            .nav-dropdown.open .dropdown-menu-custom { display: block; }
            .dropdown-menu-custom a {
                color: rgba(255,255,255,0.8);
                padding: 10px 20px 10px 36px;
                border-bottom: 1px solid rgba(255,255,255,0.05);
                font-size: 13px;
            }
            .dropdown-menu-custom a:hover { background: rgba(255,255,255,0.1); color: #fff; }
            .dropdown-menu-custom .dropdown-header { color: rgba(255,255,255,0.4); padding-left: 36px; }
            .dropdown-menu-custom hr { border-color: rgba(255,255,255,0.1); }
            .nav-sims-wrap {
                padding: 12px 20px;
                border-top: 1px solid rgba(255,255,255,0.1);
            }
            .btn-sims { width: 100%; text-align: center; display: block; }
            .main-navbar .container {
                flex-wrap: wrap;
                position: relative;
                padding: 10px 16px;
            }
        }
        @media (max-width: 768px) {
            .header-inner { flex-direction: column; align-items: flex-start; gap: 10px; }
            .header-contact { text-align: left; width: 100%; border-top: 1px solid #eee; padding-top: 10px; }
            .header-logo { width: 58px; height: 58px; }
            .school-title { white-space: normal; font-size: 18px; }
            .footer-col { margin-bottom: 24px; }
        }
        @media (max-width: 480px) {
            .main-header { padding: 12px 0; }
            .header-logo { width: 50px; height: 50px; }
            .school-title { font-size: 15px; }
            .school-motto { font-size: 10px; }
            footer { padding: 36px 0 0; margin-top: 40px; }
        }

        /* ══ UTILITY ══ */
        .announcement-box { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .announcement-item h5 { color: #002b88; font-weight: 700; }
        .announcement-item p { color: #444; }
        .date { font-size: 12px; color: gray; }
        .highlight { background: #fff7e6; padding: 15px; border-left: 5px solid orange; border-radius: 8px; }
        .announcement-item { transition: 0.3s; }
        .announcement-item:hover { transform: translateY(-3px); }
    </style>
</head>

<body>
<div id="page-loader">
    <div class="loader-logo-wrap">
        <svg class="loader-ring-svg" id="loaderRingSvg" viewBox="0 0 100 100" fill="none">
            <circle cx="50" cy="50" r="46" stroke="rgba(255,255,255,0.07)" stroke-width="2"/>
            <circle cx="50" cy="50" r="46" stroke="url(#loaderGrad)" stroke-width="2.5"
                    stroke-linecap="round" stroke-dasharray="72 216"/>
            <defs>
                <linearGradient id="loaderGrad" x1="50" y1="4" x2="50" y2="96" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#d3f705"/>
                    <stop offset="100%" stop-color="#003893"/>
                </linearGradient>
            </defs>
        </svg>
        <img src="{{ asset('assets/images/school_logo.jpg') }}" alt="School Logo">
    </div>
    <div class="loader-name">Shree Saraswati Secondary School</div>
    <div class="loader-tagline">Discipline &bull; Quality &bull; Success</div>
    <div class="loader-track">
        <div class="loader-fill" id="loaderFill"></div>
    </div>
    <div class="loader-pct" id="loaderPct">0%</div>
</div>

{{-- ══ HEADER ══ --}}
<header class="main-header">
    <div class="container">
        <div class="header-inner">
            <div class="header-brand">
                <img src="{{ asset('assets/images/school_logo.jpg') }}" alt="School Logo" class="header-logo">
                <div class="brand-text">
                    <div class="school-title">Shree Saraswati Secondary School</div>
                    <div class="school-address">📍 Damak-9, Itabhatta, Jhapa</div>
                    <div class="school-motto">"Discipline • Quality • Success"</div>
                </div>
            </div>
            <div class="header-contact">
                <p><i class="fa fa-phone"></i> <a href="tel:023582350">023-582350</a></p>
                <p><i class="fa fa-envelope"></i> <a href="mailto:saraswatitechschool@gmail.com">saraswatitechschool@gmail.com</a></p>
                <p>
                    <i class="fa fa-clock"></i>
                    <span id="liveStatus" class="fw-bold text-success"></span>
                    &nbsp;|&nbsp;
                    <span id="liveTime"></span>
                </p>
            </div>
        </div>
    </div>
</header>

{{-- ══ NAVBAR ══ --}}
<nav class="main-navbar">
    <div class="container">
        <button class="nav-toggler" id="navToggler" onclick="toggleNav()">
            <i class="fa fa-bars" id="toggleIcon"></i>
            <span style="font-size:13px;font-weight:600;">Menu</span>
        </button>
        <div class="nav-collapse" id="navCollapse">
            <ul class="nav-menu">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}"><i class="fa fa-home" style="margin-right:5px"></i> Home</a>
                </li>
                <li class="nav-item nav-dropdown" id="aboutDropdown">
                    <a class="nav-link" href="#" onclick="toggleDropdown(event,'aboutDropdown')">
                        About Us <i class="fa fa-chevron-down" style="font-size:10px;margin-left:4px"></i>
                    </a>
                    <div class="dropdown-menu-custom">
                        <a href="{{ url('/about-school') }}">🏫 About School</a>
                        <a href="{{ url('/teaching-staff') }}">👩‍🏫 Teaching Staff</a>
                        <a href="{{ url('/non-teaching-staff') }}">🧑‍🔧 Non-Teaching Staff</a>
                        <a href="{{ url('/management-committee') }}">🏛 Management Committee</a>
                        <hr>
                        <div class="dropdown-header">🎓 Students</div>
                        <a href="{{ url('/students/captains') }}">👑 School Leaders</a>
                        <a href="{{ url('/students/all') }}">📚 All Students</a>
                    </div>
                </li>
                <li class="nav-item nav-dropdown" id="streamsDropdown">
                    <a class="nav-link" href="#" onclick="toggleDropdown(event,'streamsDropdown')">
                        Streams <i class="fa fa-chevron-down" style="font-size:10px;margin-left:4px"></i>
                    </a>
                    <div class="dropdown-menu-custom">
                        <a href="{{ url('/streams/technical') }}">💻 Technical Stream</a>
                        <a href="{{ url('/streams/general') }}">📖 General Stream</a>
                        <a href="{{ route('autism.centre') }}">🧩 Autism Centre</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/notices') }}"><i class="fa fa-bell" style="margin-right:5px"></i> Notices</a>
                </li>
                <li class="nav-item nav-dropdown" id="galleryDropdown">
                    <a class="nav-link" href="#" onclick="toggleDropdown(event,'galleryDropdown')">
                        Gallery <i class="fa fa-chevron-down" style="font-size:10px;margin-left:4px"></i>
                    </a>
                    <div class="dropdown-menu-custom">
                        <a href="{{ url('/gallery/albums') }}">📸 Images (Albums)</a>
                        <a href="{{ url('/gallery/videos') }}">🎥 Videos</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/events') }}"><i class="fa fa-calendar" style="margin-right:5px"></i> Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}#contact"><i class="fa fa-envelope" style="margin-right:5px"></i> Contact</a>
                </li>
            </ul>
            <div class="nav-sims-wrap">
                <a href="{{ url('/sims') }}" class="btn-sims">
                    <i class="fa fa-graduation-cap"></i> SIMS Portal
                </a>
            </div>
        </div>
    </div>
</nav>

{{-- ══ MAIN CONTENT ══ --}}
<main>
    @yield('content')
</main>

<style>
footer {
    background: #0b1325;
    color: #fff;
    padding: 0;
    margin-top: 60px;
    font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
}
.footer-flag-stripe { height: 4px; background: linear-gradient(90deg, #003893 50%, #DC143C 50%); }
.footer-body { padding: 52px 0 12px; }
.footer-heading {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 20px;
    padding-bottom: 11px;
    font-size: 12px;
    font-weight: 800;
    color: #93c5fd;
    text-transform: uppercase;
    letter-spacing: 1.4px;
    border-bottom: 1px solid rgba(147,197,253,0.18);
}
.footer-heading i { font-size: 13px; }
.footer-about-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
.footer-about-brand img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(147,197,253,0.3); flex-shrink: 0; }
.footer-about-brand-name { font-size: 13.5px; font-weight: 700; color: #fff; line-height: 1.4; }
.footer-about-brand-loc { font-size: 11px; color: #64748b; margin-top: 2px; }
.footer-about-desc { font-size: 13px; color: rgba(255,255,255,0.52); line-height: 1.85; margin-bottom: 20px; }
.footer-social-btns { display: flex; gap: 8px; flex-wrap: wrap; }
.footer-social-btn { display: inline-flex; align-items: center; gap: 6px; padding: 7px 15px; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; transition: opacity 0.2s, transform 0.2s; }
.footer-social-btn:hover { opacity: 0.85; transform: translateY(-1px); }
.footer-social-btn.fb { background: #1877F2; color: #fff; }
.footer-social-btn.tt { background: #111; color: #fff; border: 1px solid rgba(255,255,255,0.15); }
.footer-link-list { list-style: none; margin: 0; padding: 0; }
.footer-link-list li { margin-bottom: 2px; }
.footer-link-list li a { display: flex; align-items: center; gap: 8px; padding: 7px 9px; border-radius: 7px; color: rgba(255,255,255,0.6); font-size: 13px; font-weight: 500; text-decoration: none; transition: background 0.18s, color 0.18s, padding-left 0.18s; }
.footer-link-list li a:hover { background: rgba(147,197,253,0.1); color: #fff; padding-left: 14px; }
.footer-badge { font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 4px; margin-left: auto; flex-shrink: 0; letter-spacing: 0.3px; }
.badge-gov { background: rgba(16,185,129,0.18); color: #34d399; }
.badge-edu { background: rgba(147,197,253,0.18); color: #93c5fd; }
.fb-embed-wrap { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 14px; padding: 12px; overflow: hidden; }
.footer-contact-item { display: flex; align-items: flex-start; gap: 11px; margin-bottom: 14px; }
.footer-contact-icon { width: 32px; height: 32px; border-radius: 9px; background: rgba(147,197,253,0.1); display: flex; align-items: center; justify-content: center; color: #93c5fd; font-size: 13px; flex-shrink: 0; margin-top: 2px; }
.footer-contact-label { font-size: 10px; color: #475569; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px; }
.footer-contact-value { font-size: 13px; color: rgba(255,255,255,0.65); line-height: 1.55; }
.footer-contact-value a { color: rgba(255,255,255,0.65); text-decoration: none; transition: color 0.2s; }
.footer-contact-value a:hover { color: #93c5fd; }
.footer-map-wrap { border-radius: 10px; overflow: hidden; margin-top: 16px; border: 1px solid rgba(255,255,255,0.07); }
.footer-map-wrap iframe { display: block; width: 100%; border: 0; }
.footer-cal-wrap { border-radius: 10px; overflow: hidden; margin-top: 6px; border: 1px solid rgba(255,255,255,0.07); }
.footer-cal-wrap iframe { display: block; width: 100%; border: 0; }
.footer-divider { border: none; border-top: 1px solid rgba(255,255,255,0.07); margin: 0; }
.footer-bottom { background: #060d1a; padding: 22px 20px; text-align: center; }
.footer-bottom p { margin: 0; font-size: 13px; color: #475569; line-height: 1.8; }
.footer-bottom strong { color: #93c5fd; font-weight: 700; }
.footer-bottom .dev-name { color: #60a5fa; }
@media (max-width: 768px) {
    .footer-body { padding: 36px 0 12px; }
    [class*="col-"] { margin-bottom: 28px; }
}
</style>

<footer>
    <div class="footer-flag-stripe"></div>
    <div class="container footer-body">
        <div class="row g-4">
            {{-- Col 1: About --}}
            <div class="col-lg-3 col-md-6">
                <div class="footer-heading"><i class="fa fa-school"></i> About Us</div>
                <div class="footer-about-brand">
                    <img src="{{ asset('assets/images/school_logo.jpg') }}" alt="School Logo" style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:2px solid #ddd;">
                    <div>
                        <div class="footer-about-brand-name">Shree Saraswati Secondary School</div>
                        <div class="footer-about-brand-loc">📍 Damak-9, Itabhatta, Jhapa, Nepal</div>
                    </div>
                </div>
                <p class="footer-about-desc">Committed to quality education through technical and general streams, shaping future leaders with discipline, innovation, and excellence.</p>
                <div class="footer-social-btns">
                    <a href="https://www.facebook.com/saraswatidamak2024" target="_blank" class="footer-social-btn fb"><i class="fab fa-facebook-f"></i> Facebook</a>
                    <a href="#" target="_blank" class="footer-social-btn tt"><i class="fab fa-tiktok"></i> TikTok</a>
                </div>
            </div>

            {{-- Col 2: Quick Links --}}
            <div class="col-lg-2 col-md-6">
                <div class="footer-heading"><i class="fa fa-link"></i> Quick Links</div>
                <ul class="footer-link-list">
                    <li><a href="{{ url('/') }}">🏠 Home</a></li>
                    <li><a href="{{ url('/about-school') }}">🏫 About School</a></li>
                    <li><a href="{{ url('/admission') }}">📝 Admission</a></li>
                    <li><a href="{{ url('/student/select') }}">📊 Results</a></li>
                    <li><a href="{{ url('/streams/technical') }}">💻 Technical Stream</a></li>
                    <li><a href="{{ route('autism.centre') }}">🧩 Autism Centre</a></li>
                    <li><a href="{{ url('/sims') }}">🎓 SIMS Portal</a></li>
                    <li><a href="https://gradewise.pustakalaya.org/" target="_blank">📚 Free Books</a></li>
                </ul>
                <div class="footer-heading mt-4"><i class="fa fa-globe"></i> Gov / Edu Links</div>
                <ul class="footer-link-list">
                    <li><a href="https://neb.gov.np/" target="_blank">🎓 NEB Nepal <span class="footer-badge badge-gov">GOV</span></a></li>
                    <li><a href="https://moest.gov.np/" target="_blank">🏛 MOEST <span class="footer-badge badge-gov">GOV</span></a></li>
                    <li><a href="https://www.ctevt.org.np/" target="_blank">🔧 CTEVT <span class="footer-badge badge-gov">GOV</span></a></li>
                    <li><a href="https://damakmun.gov.np/" target="_blank">🏙️ Damak Municipality <span class="footer-badge badge-gov">GOV</span></a></li>
                    <li><a href="https://edusanjal.com/" target="_blank">📋 Edu Sanjal <span class="footer-badge badge-edu">EDU</span></a></li>
                    <li><a href="https://www.hamropatro.com/" target="_blank">📅 Hamro Patro</a></li>
                </ul>
            </div>

            {{-- Col 3: Facebook --}}
            <div class="col-lg-4 col-md-6">
                <div class="footer-heading"><i class="fab fa-facebook" style="color:#1877F2"></i> Follow Us on Facebook</div>
                <div class="fb-embed-wrap">
                    <div id="fb-root"></div>
                    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v19.0"></script>
                    <div class="fb-page" data-href="https://www.facebook.com/saraswatidamak2024" data-tabs="timeline" data-width="340" data-height="400" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                        <blockquote cite="https://www.facebook.com/saraswatidamak2024" class="fb-xfbml-parse-ignore">
                            <a href="https://www.facebook.com/saraswatidamak2024">Saraswati Secondary School</a>
                        </blockquote>
                    </div>
                </div>
            </div>

            {{-- Col 4: Contact --}}
            <div class="col-lg-3 col-md-6">
                <div class="footer-heading"><i class="fa fa-envelope"></i> Contact Us</div>
                <div class="footer-contact-item">
                    <div class="footer-contact-icon"><i class="fa fa-map-marker-alt"></i></div>
                    <div>
                        <div class="footer-contact-label">Address</div>
                        <div class="footer-contact-value">Damak-9, Itabhatta, Jhapa,<br>Province No. 1, Nepal</div>
                    </div>
                </div>
                <div class="footer-contact-item">
                    <div class="footer-contact-icon"><i class="fa fa-phone"></i></div>
                    <div>
                        <div class="footer-contact-label">Phone</div>
                        <div class="footer-contact-value">
                            <a href="tel:023582350">023-582350</a> &nbsp;/&nbsp;
                            <a href="tel:9852675320">985-267-5320</a>
                        </div>
                    </div>
                </div>
                <div class="footer-contact-item">
                    <div class="footer-contact-icon"><i class="fa fa-envelope"></i></div>
                    <div>
                        <div class="footer-contact-label">Email</div>
                        <div class="footer-contact-value"><a href="mailto:saraswatitechschool@gmail.com">saraswatitechschool@gmail.com</a></div>
                    </div>
                </div>
                <div class="footer-contact-item">
                    <div class="footer-contact-icon"><i class="fa fa-clock"></i></div>
                    <div>
                        <div class="footer-contact-label">Office Hours</div>
                        <div class="footer-contact-value">Sun – Fri: 10:00 AM – 4:00 PM</div>
                    </div>
                </div>
                <div class="footer-map-wrap">
                    <iframe src="https://www.google.com/maps?q=Shree+Saraswati+Secondary+School+Damak+Jhapa+Nepal&output=embed" height="130" loading="lazy" allowfullscreen></iframe>
                </div>
                <div class="footer-heading mt-4"><i class="fa fa-calendar-alt"></i> Nepali Calendar</div>
                <div class="footer-cal-wrap">
                    <iframe src="https://www.hamropatro.com/widgets/calender-small.php" height="200" scrolling="no"></iframe>
                </div>
            </div>
        </div>
    </div>
    <hr class="footer-divider">
    <div class="footer-bottom">
        <p class="mb-1">© {{ date('Y') }} Shree Saraswati Secondary School · All Rights Reserved.</p>
        <p>Designed &amp; Developed by <strong class="dev-name">Basanta Chapagain</strong> &nbsp;·&nbsp; <span>Samip Pariyar</span></p>
    </div>
</footer>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>
  :root {
    --navy-dark: #0d1f4e; --navy-light: #1a3a8f; --purple: #7c3aed; --blue: #2563eb;
    --bg-soft: #f7f9ff; --bg-hover: #f0f4ff; --border: #e0e4f0; --border-mid: #e8ecf7;
    --text-main: #111; --text-muted: #6677aa; --text-dim: #7a8ab0;
    --online-clr: #31a24c; --offline-clr: #bcc0c4;
    --reason-bg: #f0fdf4; --reason-txt: #166534;
    --shadow-btn: rgba(13,31,78,.45); --shadow-panel: rgba(0,0,0,.18);
  }
  .tw-widget { position: fixed; bottom: 24px; right: 24px; z-index: 999999; font-family: 'Segoe UI', Arial, sans-serif; }
  .tw-btn { width: 58px; height: 58px; border-radius: 50%; background: linear-gradient(135deg, var(--navy-dark), var(--navy-light)); color: #fff; border: none; cursor: pointer; font-size: 22px; box-shadow: 0 8px 25px var(--shadow-btn); transition: transform .2s, box-shadow .2s; display: flex; align-items: center; justify-content: center; position: relative; }
  .tw-btn:hover { transform: scale(1.08); box-shadow: 0 12px 30px var(--shadow-btn); }
  .tw-btn-badge { position: absolute; top: 2px; right: 2px; width: 16px; height: 16px; background: var(--online-clr); border: 2px solid #fff; border-radius: 50%; font-size: 8px; font-weight: 800; color: #fff; display: none; align-items: center; justify-content: center; }
  .tw-btn-badge.visible { display: flex; }
  .tw-panel { position: absolute; bottom: 70px; right: 0; width: 280px; background: #fff; border-radius: 16px; box-shadow: 0 12px 40px var(--shadow-panel); border: 1px solid var(--border); overflow: hidden; display: none; }
  .tw-panel.open { display: block; animation: tw-slideUp .25s ease; }
  @keyframes tw-slideUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
  .tw-header { background: linear-gradient(135deg, var(--navy-dark), var(--navy-light)); color: #fff; padding: 12px 14px; font-size: 13px; font-weight: 700; text-align: center; letter-spacing: .3px; }
  .tw-tab-bar { display: flex; background: var(--bg-soft); border-bottom: 2px solid var(--border-mid); }
  .tw-tab { flex: 1; padding: 9px 6px; border: none; border-bottom: 3px solid transparent; margin-bottom: -2px; background: transparent; font-size: 11.5px; font-weight: 600; color: var(--text-dim); cursor: pointer; transition: color .15s; }
  .tw-tab.active { color: var(--navy-dark); border-bottom-color: var(--navy-dark); background: #fff; }
  .tw-pane { display: none; }
  .tw-pane.active { display: block; }
  .tw-teacher { display: flex; align-items: center; gap: 10px; padding: 10px 12px; text-decoration: none; color: var(--text-main); border-bottom: 1px solid #eef0f7; transition: background .15s; }
  .tw-teacher:last-of-type { border-bottom: none; }
  .tw-teacher:hover { background: var(--bg-hover); }
  .tw-avatar-wrap { position: relative; flex-shrink: 0; width: 40px; height: 40px; }
  .tw-avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #d0d8f0; display: block; }
  .tw-avatar-icon { width: 40px; height: 40px; border-radius: 50%; background: var(--bg-hover); border: 2px solid #d0d8f0; display: flex; align-items: center; justify-content: center; color: var(--navy-dark); font-size: 16px; }
  .tw-status-dot { position: absolute; bottom: 1px; right: 1px; width: 11px; height: 11px; border-radius: 50%; border: 2px solid #fff; background: var(--offline-clr); transition: background .4s ease; }
  .tw-status-dot.online { background: var(--online-clr); animation: tw-glow 2.5s ease-in-out infinite; }
  @keyframes tw-glow { 0%, 100% { box-shadow: 0 0 0 0 rgba(49,162,76,.5); } 50% { box-shadow: 0 0 0 3px rgba(49,162,76,0); } }
  .tw-info { flex: 1; min-width: 0; }
  .tw-info-name { font-size: 12.5px; font-weight: 700; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .tw-info-role { font-size: 10.5px; color: var(--text-muted); margin-top: 1px; }
  .tw-info-status { font-size: 10px; font-weight: 600; margin-top: 2px; color: var(--offline-clr); transition: color .4s ease; }
  .tw-info-status.online { color: var(--online-clr); }
  .tw-footer { padding: 10px 12px; background: var(--bg-soft); text-align: center; font-size: 11px; color: var(--text-muted); border-top: 1px solid var(--border-mid); }
  .tw-footer-link { color: var(--navy-light); cursor: pointer; font-weight: 700; text-decoration: underline; }
  .tw-status-bar { display: flex; align-items: center; justify-content: center; gap: 6px; padding: 6px 12px; background: #f0fdf4; border-bottom: 1px solid #bbf7d0; font-size: 10.5px; font-weight: 600; color: #166534; }
  .tw-status-bar-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--online-clr); animation: tw-glow 2s ease-in-out infinite; }
  .tw-status-bar.all-offline { background: #f5f5f5; border-color: #e0e0e0; color: #888; }
  .tw-status-bar.all-offline .tw-status-bar-dot { background: var(--offline-clr); animation: none; }
  .tw-ai-wrap { display: flex; flex-direction: column; height: 380px; }
  .tw-ai-brand { display: flex; align-items: center; gap: 8px; padding: 8px 12px; background: linear-gradient(90deg, #fdf6ff, var(--bg-hover)); border-bottom: 1px solid #e5e9f7; }
  .tw-ai-icon { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, var(--purple), var(--blue)); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 15px; flex-shrink: 0; overflow: hidden; }
  .tw-ai-icon img { width: 100%; height: 100%; object-fit: cover; }
  .tw-ai-name { font-size: 13px; font-weight: 800; color: var(--navy-dark); }
  .tw-ai-tagline { font-size: 10px; color: var(--text-dim); }
  .tw-reason-badge { margin-left: auto; font-size: 9px; font-weight: 700; background: var(--reason-bg); color: var(--reason-txt); border: 1px solid #bbf7d0; border-radius: 10px; padding: 2px 7px; display: none; align-items: center; gap: 4px; white-space: nowrap; }
  .tw-reason-badge.visible { display: flex; }
  .tw-reason-dot { width: 6px; height: 6px; border-radius: 50%; background: #22c55e; animation: tw-pulse 1s infinite; }
  @keyframes tw-pulse { 0%,100% { opacity:1; transform:scale(1); } 50% { opacity:.4; transform:scale(.7); } }
  .tw-ai-messages { flex: 1; overflow-y: auto; padding: 10px 10px 6px; display: flex; flex-direction: column; gap: 8px; scroll-behavior: smooth; }
  .tw-ai-messages::-webkit-scrollbar { width: 4px; }
  .tw-ai-messages::-webkit-scrollbar-thumb { background: #d0d8f0; border-radius: 4px; }
  .tw-msg { max-width: 88%; padding: 8px 11px; border-radius: 14px; font-size: 12px; line-height: 1.5; word-break: break-word; }
  .tw-msg.bot { background: var(--bg-hover); color: #1a1a2e; border-bottom-left-radius: 4px; align-self: flex-start; }
  .tw-msg.user { background: linear-gradient(135deg, var(--navy-dark), var(--navy-light)); color: #fff; border-bottom-right-radius: 4px; align-self: flex-end; }
  .tw-dots { display: flex; gap: 4px; padding: 2px 0; }
  .tw-dots span { width: 7px; height: 7px; border-radius: 50%; background: #8899cc; animation: tw-bounce .9s infinite; }
  .tw-dots span:nth-child(2) { animation-delay: .15s; }
  .tw-dots span:nth-child(3) { animation-delay: .30s; }
  @keyframes tw-bounce { 0%,60%,100% { transform: translateY(0); } 30% { transform: translateY(-5px); } }
  .tw-ai-input-row { display: flex; gap: 6px; padding: 8px 10px; border-top: 1px solid var(--border-mid); background: #fff; }
  .tw-ai-input { flex: 1; border: 1.5px solid #d0d8f0; border-radius: 20px; padding: 7px 12px; font-size: 12px; outline: none; color: var(--text-main); transition: border-color .15s; }
  .tw-ai-input:focus { border-color: var(--navy-dark); }
  .tw-ai-send { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, var(--navy-dark), var(--navy-light)); border: none; color: #fff; cursor: pointer; font-size: 13px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: transform .15s; }
  .tw-ai-send:hover { transform: scale(1.1); }
  .tw-ai-send:disabled { opacity: .5; cursor: not-allowed; transform: none; }
  .tw-model-info { text-align: center; font-size: 9.5px; color: var(--text-dim); padding: 3px 0 5px; background: #fff; border-top: 1px solid var(--border-mid); letter-spacing: .2px; }
  .tw-model-info span { color: var(--reason-txt); font-weight: 700; }
</style>

{{-- ══ FLOATING WIDGET ══ --}}
<div class="tw-widget" id="twWidget">
  <button class="tw-btn" id="twToggle" aria-label="Open Support Panel" aria-expanded="false">
    <i class="fas fa-user-tie"></i>
    <span class="tw-btn-badge" id="twBtnBadge">0</span>
  </button>
  <div class="tw-panel" id="twPanel" role="dialog" aria-label="School Support Center">
    <div class="tw-header">School Support Center</div>
    <div class="tw-tab-bar" role="tablist">
      <button class="tw-tab active" role="tab" data-tab="teachers" aria-selected="true"><i class="fas fa-chalkboard-teacher"></i> Teachers</button>
      <button class="tw-tab" role="tab" data-tab="ai" aria-selected="false"><i class="fas fa-robot"></i> Saraswati AI</button>
    </div>
    <div class="tw-pane active" id="pane-teachers" role="tabpanel">
      <div class="tw-status-bar all-offline" id="twStatusBar">
        <div class="tw-status-bar-dot"></div>
        <span id="twStatusText">Checking status...</span>
      </div>
      <a href="https://www.facebook.com/sitaram.dhakal.79" target="_blank" rel="noopener" class="tw-teacher">
        <div class="tw-avatar-wrap">
          <img src="{{ asset('assets/images/principal.jpg') }}" alt="Sitaram Dhakal" class="tw-avatar">
          <div class="tw-status-dot" id="dot-sitaram"></div>
        </div>
        <div class="tw-info">
          <div class="tw-info-name">Sitaram Dhakal</div>
          <div class="tw-info-role">Principal</div>
          <div class="tw-info-status" id="status-sitaram">Offline</div>
        </div>
      </a>
      <a href="https://www.facebook.com/bhagirath.mishra.794528" target="_blank" rel="noopener" class="tw-teacher">
        <div class="tw-avatar-wrap">
          <img src="{{ asset('assets/images/bhagirath_mishra.jpg') }}" alt="Bhagirath Mishra" class="tw-avatar">
          <div class="tw-status-dot" id="dot-bhagirath"></div>
        </div>
        <div class="tw-info">
          <div class="tw-info-name">Bhagirath Mishra</div>
          <div class="tw-info-role">Vice Principal</div>
          <div class="tw-info-status" id="status-bhagirath">Offline</div>
        </div>
      </a>
      <a href="https://www.facebook.com/shiva.dhakal.106" target="_blank" rel="noopener" class="tw-teacher">
        <div class="tw-avatar-wrap">
          <img src="{{ asset('assets/images/shiva_dhakal.jpg') }}" alt="Shiva Dhakal" class="tw-avatar">
          <div class="tw-status-dot" id="dot-shiva"></div>
        </div>
        <div class="tw-info">
          <div class="tw-info-name">Shiva Dhakal</div>
          <div class="tw-info-role">+2 Coordinator</div>
          <div class="tw-info-status" id="status-shiva">Offline</div>
        </div>
      </a>
      <a href="https://www.facebook.com/dip.dahal.3" target="_blank" rel="noopener" class="tw-teacher">
        <div class="tw-avatar-wrap">
          <img src="{{ asset('assets/images/tikaram_dahal.jpg') }}" alt="Dip Dahal" class="tw-avatar">
          <div class="tw-status-dot" id="dot-dip"></div>
        </div>
        <div class="tw-info">
          <div class="tw-info-name">Dip Dahal</div>
          <div class="tw-info-role">Technical Coordinator</div>
          <div class="tw-info-status" id="status-dip">Offline</div>
        </div>
      </a>
      <a href="tel:023570620" class="tw-teacher">
        <div class="tw-avatar-wrap">
          <img src="{{ asset('assets/images/school_logo.jpg') }}" alt="School Office" class="tw-avatar">
        </div>
        <div class="tw-info">
          <div class="tw-info-name">School Office</div>
          <div class="tw-info-role">023-570620</div>
          <div class="tw-info-status online" style="color:#2563eb;">Call Now</div>
        </div>
      </a>
      <div class="tw-footer">
        Teachers offline?&nbsp;
        <span class="tw-footer-link" data-goto-ai>Chat with Saraswati AI &rarr;</span>
      </div>
    </div>
    <div class="tw-pane" id="pane-ai" role="tabpanel">
      <div class="tw-ai-wrap">
        <div class="tw-ai-brand">
          <div class="tw-ai-icon">
            <img src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/382739024_122093878028065107_4670015633976527_n.jpg?stp=dst-jpg_tt6&cstp=mx798x799&ctp=s798x799&_nc_cat=105&ccb=1-7&_nc_sid=6ee11a&_nc_ohc=WmgNAqZtQacQ7kNvwH0u5ZW&_nc_oc=AdqLLMf60SLL2ZVD-jUebjTXAwZSn4LoD_cU_aSa3o3g2529kwGJ-Fslqb5KE-HGmYM&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=7c9boMCxRVVnGqfD_ihHNA&_nc_ss=7b2a8&oh=00_Af-k8l8ixA6sAMnSrYe3a11_ruLqcQtMsTVTWozqoToFlQ&oe=6A32195D" alt="Saraswati AI">
          </div>
          <div>
            <div class="tw-ai-name">Saraswati AI</div>
            <div class="tw-ai-tagline">Goddess of Knowledge &bull; Always Online</div>
          </div>
          <div class="tw-reason-badge" id="reasonBadge">
            <div class="tw-reason-dot"></div>
            Thinking...
          </div>
        </div>
        <div class="tw-ai-messages" id="aiMessages" aria-live="polite"></div>
        <div class="tw-ai-input-row">
          <input class="tw-ai-input" id="aiInput" type="text" placeholder="Ask me anything..." autocomplete="off" aria-label="Message Saraswati AI"/>
          <button class="tw-ai-send" id="aiSendBtn" aria-label="Send message"><i class="fas fa-paper-plane"></i></button>
        </div>
        <div class="tw-model-info">Powered by <span>basanta.ai</span></div>
      </div>
    </div>
  </div>
</div>

{{-- ══ HOLIDAY POPUP ══ --}}
<div id="holidayPopup">
    <button id="holidayClose" onclick="document.getElementById('holidayPopup').style.display='none'" title="Close">✕</button>
    <h6 id="holidayTitle">📅 Holiday Notice</h6>
    <p id="holidayText"></p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ══ PAGE LOADER ══ */
(function () {
    const loader = document.getElementById('page-loader');
    const fill   = document.getElementById('loaderFill');
    const pct    = document.getElementById('loaderPct');
    const ring   = document.getElementById('loaderRingSvg');
    const DURATION = 2000;
    let start = null, rafId = null;
    function easeOut(t) { return 1 - Math.pow(1 - t, 2); }
    function tick(ts) {
        if (!start) start = ts;
        const elapsed = Math.min(ts - start, DURATION);
        const p = Math.round(easeOut(elapsed / DURATION) * 100);
        if (ring) ring.style.transform = 'rotate(' + (elapsed / 1000 * 180) + 'deg)';
        if (fill) fill.style.width = p + '%';
        if (pct)  pct.textContent  = p + '%';
        if (elapsed < DURATION) rafId = requestAnimationFrame(tick);
    }
    function hideLoader() {
        if (rafId) cancelAnimationFrame(rafId);
        if (fill) fill.style.width = '100%';
        if (pct)  pct.textContent  = '100%';
        loader.classList.add('hidden');
    }
    rafId = requestAnimationFrame(tick);
    setTimeout(hideLoader, DURATION);
    const headerLogo = document.querySelector('.header-logo');
    if (headerLogo) {
        headerLogo.addEventListener('click', function (e) {
            e.preventDefault();
            loader.classList.remove('hidden');
            start = null;
            if (fill) fill.style.width = '0%';
            if (pct)  pct.textContent  = '0%';
            rafId = requestAnimationFrame(tick);
            setTimeout(function () { location.reload(); }, 300);
        });
    }
})();

/* ══ NAV TOGGLE ══ */
function toggleNav() {
    const collapse = document.getElementById('navCollapse');
    const icon     = document.getElementById('toggleIcon');
    collapse.classList.toggle('open');
    icon.className = collapse.classList.contains('open') ? 'fa fa-times' : 'fa fa-bars';
}
function toggleDropdown(e, id) {
    e.preventDefault();
    document.querySelectorAll('.nav-dropdown').forEach(function (d) {
        if (d.id !== id) d.classList.remove('open');
    });
    document.getElementById(id).classList.toggle('open');
}
document.addEventListener('click', function (e) {
    const nav = document.getElementById('navCollapse');
    const tog = document.getElementById('navToggler');
    if (nav && !nav.contains(e.target) && tog && !tog.contains(e.target)) {
        nav.classList.remove('open');
        document.getElementById('toggleIcon').className = 'fa fa-bars';
    }
});
window.addEventListener('resize', function () {
    if (window.innerWidth >= 992) {
        document.getElementById('navCollapse').classList.remove('open');
        document.getElementById('toggleIcon').className = 'fa fa-bars';
    }
});

/* ══ LIVE CLOCK ══ */
function updateClock() {
    const now  = new Date();
    const h    = now.getHours();
    const mm   = String(now.getMinutes()).padStart(2, '0');
    const ss   = String(now.getSeconds()).padStart(2, '0');
    const ampm = h >= 12 ? 'PM' : 'AM';
    const h12  = h % 12 || 12;
    const el   = document.getElementById('liveTime');
    if (el) el.innerText = h12 + ':' + mm + ':' + ss + ' ' + ampm;
}
setInterval(updateClock, 1000);
updateClock();

/* ══ WEEKEND STATUS (default before API loads) ══ */
(function() {
    const day = new Date().getDay();
    const el  = document.getElementById('liveStatus');
    if (!el) return;
    if (day === 0 || day === 6) {
        el.innerText = 'Closed (Weekend)';
        el.className = 'fw-bold text-danger';
    } else {
        const h = new Date().getHours();
        if (h >= 10 && h < 16) {
            el.innerText = 'Open Now';
            el.className = 'fw-bold text-success';
        } else {
            el.innerText = 'Closed';
            el.className = 'fw-bold text-warning';
        }
    }
    // Show weekend popup
    if (day === 0 || day === 6) {
        const dayName = day === 0 ? 'Sunday' : 'Saturday';
        document.getElementById('holidayTitle').innerText = '🎉 Weekly Holiday';
        document.getElementById('holidayText').innerText  = 'Today is ' + dayName + ' — weekly holiday. School is closed.';
        document.getElementById('holidayPopup').style.display = 'block';
        setTimeout(function () { document.getElementById('holidayPopup').style.display = 'none'; }, 12000);
    }
})();

/* ══ ADMIN NOTIFICATIONS + STATUS OVERRIDE ══ */
const _NOTIF_COLORS = {
    holiday: '#0C447C', event: '#993C1D', exam: '#3B6D11', general: '#534AB7'
};

function _buildNotifPopup(notif, delayMs) {
    const labels = { holiday:'Holiday', event:'Event', exam:'Exam Notice', general:'Announcement' };
    let badgeText = labels[notif.type] || 'Notice';
    if (notif.type === 'holiday') {
        badgeText = notif.holiday_kind === 'partial' ? 'Admin Open · School Closed' : 'Full Administrative Holiday';
    }
    const bg   = _NOTIF_COLORS[notif.type] || '#333';
    const wrap = document.createElement('div');
    wrap.style.cssText =
        'background:' + bg + ';color:#fff;border-radius:10px;padding:12px 14px 10px;' +
        'max-width:290px;min-width:220px;position:relative;pointer-events:all;' +
        'box-shadow:0 4px 16px rgba(0,0,0,.25);opacity:0;transform:translateY(12px);' +
        'transition:opacity .3s ease,transform .3s ease;font-family:inherit;font-size:14px';

    let dateStr = '';
    if (notif.date_from) {
        const opts = { day:'numeric', month:'short', year:'numeric' };
        dateStr = new Date(notif.date_from).toLocaleDateString('en-IN', opts);
        if (notif.date_to && notif.date_to !== notif.date_from)
            dateStr += ' \u2013 ' + new Date(notif.date_to).toLocaleDateString('en-IN', opts);
    }

    wrap.innerHTML =
        '<button onclick="this.parentNode.remove()" aria-label="Close" ' +
        'style="position:absolute;top:7px;right:9px;background:none;border:none;' +
        'color:rgba(255,255,255,.7);font-size:18px;cursor:pointer;line-height:1;padding:0">&times;</button>' +
        '<span style="background:rgba(255,255,255,.2);font-size:10px;font-weight:700;' +
        'padding:2px 8px;border-radius:20px;display:inline-block;margin-bottom:6px;' +
        'text-transform:uppercase;letter-spacing:.05em">' + badgeText + '</span>' +
        '<div style="font-weight:700;font-size:.88rem;margin-bottom:4px;padding-right:18px">' + notif.title + '</div>' +
        '<div style="font-size:.78rem;opacity:.88;line-height:1.5">' + notif.message + '</div>' +
        (dateStr ? '<div style="font-size:.7rem;opacity:.6;margin-top:5px">&#128197; ' + dateStr + '</div>' : '');

    let stack = document.getElementById('_notif_stack');
    if (!stack) {
        stack = document.createElement('div');
        stack.id = '_notif_stack';
        stack.style.cssText =
            'position:fixed;bottom:90px;right:20px;z-index:99998;' +
            'display:flex;flex-direction:column;gap:10px;align-items:flex-end;' +
            'pointer-events:none;max-width:310px';
        document.body.appendChild(stack);
    }
    stack.appendChild(wrap);

    setTimeout(function () { wrap.style.opacity = '1'; wrap.style.transform = 'translateY(0)'; }, delayMs);
    setTimeout(function () {
        wrap.style.opacity = '0'; wrap.style.transform = 'translateY(8px)';
        setTimeout(function () { wrap.remove(); }, 350);
    }, delayMs + 12000);
}

async function fetchNotifications() {
    try {
        const res  = await fetch('/api/notifications/active');
        const data = await res.json();
        const day  = new Date().getDay();
        const el   = document.getElementById('liveStatus');

        // Override live status only on weekdays
        if (day !== 0 && day !== 6 && el) {
            if (data.office_status === 'closed') {
                el.innerText = 'Closed Today';
                el.className = 'fw-bold text-danger';
            } else if (data.office_status === 'admin_open') {
                el.innerText = 'Admin Open';
                el.className = 'fw-bold text-warning';
            }
        }

        // Full holiday → update #holidayPopup (replaces weekend popup if needed)
        const fullHol = (data.notifications || []).find(function(n) {
            return n.type === 'holiday' && n.holiday_kind === 'full';
        });
        if (fullHol) {
            document.getElementById('holidayTitle').innerText = '\uD83D\uDD34 ' + fullHol.title;
            document.getElementById('holidayText').innerText  = fullHol.message;
            document.getElementById('holidayPopup').style.display = 'block';
            setTimeout(function () { document.getElementById('holidayPopup').style.display = 'none'; }, 14000);
        }

        // Bottom-right colored popups for ALL active notifications
        let delay = 600;
        (data.notifications || []).forEach(function (notif) {
            _buildNotifPopup(notif, delay);
            delay += 500;
        });

    } catch(e) {
        console.warn('Notification API error:', e);
    }
}

fetchNotifications();

/* ══ TEACHER STATUS WIDGET ══ */
(() => {
    'use strict';
    const NPT_OFFSET_MS = (5 * 60 + 45) * 60 * 1000;
    const TEACHERS = [
        { id: 'sitaram',   startH: 9,  startM: 0,  endH: 17, endM: 0,  days: [0,1,2,3,4,5] },
        { id: 'bhagirath', startH: 9,  startM: 30, endH: 17, endM: 30, days: [0,1,2,3,4,5] },
        { id: 'shiva',     startH: 10, startM: 0,  endH: 17, endM: 0,  days: [0,1,2,3,4,5] },
        { id: 'dip',       startH: 9,  startM: 0,  endH: 18, endM: 0,  days: [0,1,2,3,4,5,6] },
    ];
    function getNPTNow() {
        const d = new Date(Date.now() + NPT_OFFSET_MS);
        return { dayOfWeek: d.getUTCDay(), hour: d.getUTCHours(), minute: d.getUTCMinutes() };
    }
    function isOnline(t) {
        const { dayOfWeek, hour, minute } = getNPTNow();
        if (!t.days.includes(dayOfWeek)) return false;
        const now = hour * 60 + minute;
        return now >= t.startH * 60 + t.startM && now < t.endH * 60 + t.endM;
    }
    function applyStatuses() {
        let count = 0;
        TEACHERS.forEach(t => {
            const online = isOnline(t);
            const dot    = document.getElementById('dot-' + t.id);
            const stEl   = document.getElementById('status-' + t.id);
            if (!dot || !stEl) return;
            if (online) { dot.classList.add('online'); stEl.textContent = 'Online'; stEl.className = 'tw-info-status online'; count++; }
            else        { dot.classList.remove('online'); stEl.textContent = 'Offline'; stEl.className = 'tw-info-status'; }
        });
        const bar     = document.getElementById('twStatusBar');
        const barText = document.getElementById('twStatusText');
        const badge   = document.getElementById('twBtnBadge');
        if (count > 0) {
            bar.classList.remove('all-offline');
            barText.textContent = count + ' teacher' + (count > 1 ? 's' : '') + ' online now';
            badge.textContent = count; badge.classList.add('visible');
        } else {
            bar.classList.add('all-offline');
            barText.textContent = 'All teachers currently offline';
            badge.classList.remove('visible');
        }
    }
    applyStatuses();
    setInterval(applyStatuses, 60000);

    const toggleBtn = document.getElementById('twToggle');
    const panel     = document.getElementById('twPanel');
    const tabs      = document.querySelectorAll('.tw-tab');
    const panes     = document.querySelectorAll('.tw-pane');
    const gotoAi   = document.querySelector('[data-goto-ai]');
    let isOpen = false;
    toggleBtn.addEventListener('click', e => {
        e.stopPropagation();
        isOpen = !isOpen;
        panel.classList.toggle('open', isOpen);
        toggleBtn.setAttribute('aria-expanded', String(isOpen));
    });
    document.addEventListener('click', e => {
        if (isOpen && !panel.contains(e.target) && e.target !== toggleBtn) {
            isOpen = false; panel.classList.remove('open');
            toggleBtn.setAttribute('aria-expanded', 'false');
        }
    });
    function switchTab(name) {
        tabs.forEach(t => { const a = t.dataset.tab === name; t.classList.toggle('active', a); t.setAttribute('aria-selected', String(a)); });
        panes.forEach(p => p.classList.toggle('active', p.id === 'pane-' + name));
    }
    tabs.forEach(tab => tab.addEventListener('click', () => switchTab(tab.dataset.tab)));
    gotoAi.addEventListener('click', () => switchTab('ai'));

    /* ── Saraswati AI ── */
   const API_KEY = "";
    const AI_MODEL  = 'nvidia/nemotron-3-nano-30b-a3b:free';
    const AI_URL    = 'https://openrouter.ai/api/v1/chat/completions';
    const SYSTEM_PROMPT = `You are Saraswati AI, a helpful and knowledgeable school assistant for Shree Saraswati Secondary School. Answer warmly, clearly, and accurately in the language the user writes in (Nepali or English).
SCHOOL INFORMATION:
- Full Name: Shree Saraswati Secondary School
- Location: Damak-9, Itabhatta, Jhapa
- Established: 2042 BS
- Principal: Sitaram Dhakal | Vice Principal: Bhagirath Mishra
- +2 Coordinator: Shiva Dhakal | Technical Coordinator: Dip Dahal
- Streams: General (Management, Education), Technical (Computer Engineering), Autism
- Contact: 023-570620 | 9852675320
Always encourage students warmly.`;
    const msgBox = document.getElementById('aiMessages');
    const inputEl = document.getElementById('aiInput');
    const sendBtn = document.getElementById('aiSendBtn');
    const reasonBadge = document.getElementById('reasonBadge');
    let isLoading = false, history = [];

    function appendMsg(role, text, isTyping) {
        const div = document.createElement('div');
        div.className = 'tw-msg ' + role;
        if (isTyping) { div.id = 'tw-typing'; div.innerHTML = '<div class="tw-dots"><span></span><span></span><span></span></div>'; }
        else div.textContent = text;
        msgBox.appendChild(div); msgBox.scrollTop = msgBox.scrollHeight;
        return div;
    }
    function removeTyping() { const el = document.getElementById('tw-typing'); if (el) el.remove(); }
    function setLoading(s) { isLoading = s; sendBtn.disabled = s; inputEl.disabled = s; reasonBadge.classList.toggle('visible', s); }

    async function sendMessage() {
        if (isLoading) return;
        const text = inputEl.value.trim();
        if (!text) return;
        inputEl.value = '';
        setLoading(true);
        appendMsg('user', text, false);
        history.push({ role: 'user', content: text });
        appendMsg('bot', '', true);
        try {
            const res = await fetch(AI_URL, {
                method: 'POST',
                headers: { 'Authorization': 'Bearer ' + API_KEY, 'Content-Type': 'application/json', 'HTTP-Referer': 'https://saraswatidamak.edu.np/', 'X-Title': 'Saraswati AI' },
                body: JSON.stringify({ model: AI_MODEL, messages: [{ role:'system', content: SYSTEM_PROMPT }, ...history], max_tokens: 600 })
            });
            removeTyping();
            if (!res.ok) throw new Error('API ' + res.status);
            const result = await res.json();
            const reply = (result.choices?.[0]?.message?.content || '').trim() || 'Sorry, empty response. Please try again.';
            history.push({ role: 'assistant', content: reply });
            appendMsg('bot', reply, false);
        } catch (err) {
            removeTyping();
            appendMsg('bot', 'Connection failed. Please check your internet and try again.', false);
        } finally { setLoading(false); inputEl.focus(); }
    }
    sendBtn.addEventListener('click', sendMessage);
    inputEl.addEventListener('keydown', e => { if (e.key === 'Enter' && !isLoading) sendMessage(); });
    const welcome = "Namaste! I'm Saraswati AI. I can answer all your questions about Shree Saraswati Secondary School. How can I help you?";
    appendMsg('bot', welcome, false);
    history.push({ role: 'assistant', content: welcome });
})();
</script>

</body>
</html>
