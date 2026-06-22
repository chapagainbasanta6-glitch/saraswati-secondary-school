<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identity Card{{ isset($bulk) ? 's' : (' — '.($user->name ?? '')) }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">
    <style>
        @page { size: A4 portrait; margin: 10mm; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #b8ccd8; font-family: 'Inter', sans-serif; min-height: 100vh; }

        /* ── TOOLBAR ── */
        .print-bar {
            background: #0a1628; padding: 10px 24px;
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 8px; position: sticky; top: 0; z-index: 100;
            border-bottom: 2px solid #f0a500;
        }
        .pb-title { color:#fff; font-size:.88rem; font-weight:700; }
        .pb-title span { color:#f0a500; }
        .pb-btn { padding:7px 18px; border-radius:7px; font-weight:700; font-size:.8rem; border:none; cursor:pointer; transition:all .2s; text-decoration:none; display:inline-flex; align-items:center; gap:5px; font-family:'Inter',sans-serif; }
        .pb-gold { background:#f0a500; color:#0a1628; }
        .pb-gold:hover { background:#ffc233; }
        .pb-dark { background:rgba(255,255,255,.1); color:#ccc; border:1px solid rgba(255,255,255,.15); }

        /* ── CARD GRID ── */
        .cards-page { padding:24px; display:flex; flex-wrap:wrap; gap:24px; justify-content:center; align-items:flex-start; }

        /* ── CARD ── */
        .id-card {
            width: 270px;
            height: 430px;
            position: relative; overflow: hidden;
            border-radius: 14px;
            box-shadow: 0 14px 48px rgba(0,0,0,.45), 0 4px 12px rgba(0,0,0,.25);
            flex-shrink: 0;
            page-break-inside: avoid; break-inside: avoid;
            font-family: 'Inter', sans-serif;
            transition: transform .2s, box-shadow .2s;
        }
        .id-card:hover { transform: translateY(-3px); box-shadow: 0 20px 56px rgba(0,0,0,.55); }

        /* ── BACKGROUNDS ── */
        .bg-white { position:absolute; top:0; left:0; right:0; height:192px; background:#f0f5ff; z-index:0; }
        .bg-blue  { position:absolute; top:172px; left:0; right:0; bottom:0; background:linear-gradient(160deg,#1565c0 0%,#0d3b7a 100%); z-index:0; }

        /* ── HEADER ── */
        .header-row {
            position:absolute; top:10px; left:10px; right:10px;
            display:flex; align-items:center; gap:8px; z-index:10;
        }
        .logo-image { width:66px; height:66px; flex-shrink:0; object-fit:contain; }
        .school-text { display:flex; flex-direction:column; justify-content:center; }
        .sch-n1 { font-size:15.5pt; font-weight:900; color:#1565c0; text-transform:uppercase; letter-spacing:.05em; line-height:1.0; }
        .sch-n2 { font-size:10.5pt; font-weight:800; color:#c62828; text-transform:uppercase; letter-spacing:.04em; line-height:1.1; display:block; margin-top:1px; }
        .sch-ad { font-size:6.8pt; font-weight:700; color:#c62828; letter-spacing:.04em; text-transform:uppercase; margin-top:3px; font-family:'Roboto Condensed',sans-serif; }

        .hdr-div { position:absolute; top:82px; left:10px; right:10px; height:1.5px; background:linear-gradient(90deg,#c62828,#1565c0,#c62828); z-index:10; }

        /* ── PHOTO ── */
        .photo-box {
            position:absolute; top:92px; left:50%; transform:translateX(-50%);
            width:80px; height:96px; border-radius:8px; border:3px solid #1565c0;
            box-shadow:0 4px 14px rgba(0,0,0,.3); background:#d0dce8;
            overflow:hidden; display:flex; align-items:center; justify-content:center;
            z-index:10; font-size:2.6rem;
        }
        .photo-box img { width:100%; height:100%; object-fit:cover; }

        /* ── SIDE TAB ── */
        .side-tab {
            position:absolute; left:0; top:92px; width:14px; height:98px;
            border-radius:0 5px 5px 0; z-index:10;
            display:flex; align-items:center; justify-content:center;
            writing-mode:vertical-rl; text-orientation:mixed; transform:rotate(180deg);
        }
        .side-tab span { font-size:4.6pt; font-weight:900; letter-spacing:.14em; text-transform:uppercase; white-space:nowrap; font-family:'Roboto Condensed',sans-serif; }
        .tab-stu { background:linear-gradient(180deg,#2e7d32,#43a047); }
        .tab-stu span { color:#ffeb3b; }
        .tab-tch { background:linear-gradient(180deg,#1a237e,#283593); }
        .tab-tch span { color:#f0a500; }

        /* ── TYPE BADGE ── */
        .type-badge { position:absolute; top:198px; left:0; right:0; text-align:center; z-index:11; }
        .type-badge span {
            display:inline-block; font-size:6pt; font-weight:800; color:#fff;
            background:rgba(0,0,0,.3); padding:3px 13px; border-radius:20px;
            letter-spacing:.12em; text-transform:uppercase;
            font-family:'Roboto Condensed',sans-serif; border:1px solid rgba(255,255,255,.3);
        }

        /* ── INFO BLOCK ── */
        .info-block { position:absolute; top:213px; left:17px; right:13px; z-index:11; }
        .card-name { font-size:10pt; font-weight:800; color:#fff; text-align:center; line-height:1.2; margin-bottom:5px; word-break:break-word; }
        .info-row { display:flex; align-items:baseline; font-size:7pt; line-height:1.80; font-family:'Roboto Condensed',sans-serif; }
        .lbl { min-width:66px; flex-shrink:0; color:#fff; font-weight:700; }
        .sep { margin:0 3px 0 0; color:rgba(255,255,255,.5); }
        .val { font-weight:600; color:#b9f6ca; flex:1; word-break:break-word; }
        .roll-no { font-size:6pt; color:rgba(255,255,255,.6); text-align:right; margin-bottom:2px; font-family:'Roboto Condensed',sans-serif; }

        /* ── VALID + SIG + STAMP ── */
        .bottom-row {
            position:absolute; bottom:30px; left:13px; right:13px;
            z-index:11; display:flex; align-items:flex-end; justify-content:space-between;
        }
        .valid-lbl { font-size:5.8pt; color:rgba(255,255,255,.72); font-weight:600; font-family:'Roboto Condensed',sans-serif; }
        .sig-block { text-align:center; position:relative; min-width:75px; }
        .sig-name { font-size:5.6pt; color:rgba(255,255,255,.75); font-weight:700; margin-top:2px; font-family:'Roboto Condensed',sans-serif; z-index: 2; position: relative; }

        /* Stamp position layered context */
        .stamp-container { position:absolute; bottom:8px; right:15px; width:42px; height:42px; z-index:1; pointer-events:none; }
        .stamp-img { width:100%; height:100%; object-fit:contain; opacity:0.82; }

        /* ── FOOTER ── */
        .footer-bar {
            position:absolute; bottom:0; left:0; right:0; height:27px;
            background:linear-gradient(90deg,#bf360c 0%,#e64a19 25%,#f57c00 60%,#f9a825 100%);
            z-index:12; display:flex; align-items:center; padding:0 8px; gap:4px;
        }
        .fdot { width:4px; height:4px; border-radius:50%; background:#fff; flex-shrink:0; }
        .ftext { font-size:4.8pt; color:#fff; font-weight:700; white-space:nowrap; font-family:'Roboto Condensed',sans-serif; }

        /* ── PRINT RENDERING OPTIMIZATIONS ── */
        @media print {
            body { background:white !important; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
            .print-bar { display:none !important; }
            .cards-page {
                padding:0 !important; margin:0 !important;
                display:grid !important;
                grid-template-columns:repeat(2, 90mm) !important;
                gap:6mm 8mm !important;
                justify-content:center !important;
            }
            .id-card { width:90mm !important; height:143mm !important; box-shadow:none !important; border:0.5px solid #ccc !important; border-radius:8px !important; transform:none !important; }
            .bg-white { height:64mm !important; }
            .bg-blue  { top:57mm !important; }
            .header-row { top:2.5mm !important; left:2.5mm !important; right:2.5mm !important; gap:2mm !important; }
            .logo-image { width:21mm !important; height:21mm !important; }
            .sch-n1 { font-size:13pt !important; }
            .sch-n2 { font-size:9pt !important; }
            .sch-ad { font-size:6pt !important; }
            .hdr-div { top:28mm !important; }
            .photo-box { top:30mm !important; width:25mm !important; height:30mm !important; }
            .side-tab { top:30mm !important; width:4mm !important; height:31mm !important; }
            .side-tab span { font-size:4pt !important; }
            .type-badge { top:64mm !important; }
            .type-badge span { font-size:5.5pt !important; padding:1.5px 7px !important; }
            .info-block { top:70mm !important; left:3.5mm !important; right:3mm !important; }
            .card-name { font-size:9pt !important; margin-bottom:1.5mm !important; }
            .info-row { font-size:6.3pt !important; line-height:1.62 !important; }
            .lbl { min-width:17mm !important; }
            .bottom-row { bottom:9mm !important; left:3.5mm !important; right:3.5mm !important; }
            .valid-lbl { font-size:5pt !important; }
            .sig-name  { font-size:5pt !important; }
            .footer-bar { height:7.5mm !important; }
            .ftext { font-size:4.2pt !important; }
            .fdot  { width:1mm !important; height:1mm !important; }
            .stamp-img { filter: brightness(1.05) contrast(1.1); }
        }
    </style>
</head>
<body>

<div class="print-bar">
    <div class="pb-title">
        🪪 Saraswati Secondary School
        @if(isset($bulk)) — <span>{{ $users->count() }} cards</span>
        @else — <span>{{ $user->name ?? '' }}</span>
        @endif
    </div>
    <div style="display:flex;gap:8px;align-items:center;">
        <a href="{{ route('admin.identity-cards.index') }}" class="pb-btn pb-dark">← Back</a>
        <button class="pb-btn pb-gold" onclick="window.print()">🖨 Print All</button>
    </div>
</div>

<div class="cards-page">
@php
/* ── users collection ── */
$cardUsers = isset($users) ? $users : collect([$user ?? null])->filter();

/* one card per teacher */
if (($cardUsers->first()->role ?? '') === 'teacher') {
    $cardUsers = $cardUsers->unique('id')->values();
}

/* ── school constants ── */
$SW_NAME1     = 'SARASWATI';
$SW_NAME2     = 'SECONDARY SCHOOL';
$SW_ADDR      = 'DAMAK-9, ITAVATTA, JHAPA';
$SW_PHONE1    = '023-570620';
$SW_PHONE2    = '9852675320';
$SW_EMAIL     = 'saraswatitechschool@gmail.com';
$SW_WEB       = 'www.saraswatidamak.edu.np';
$SW_PRINCIPAL = $settings->principal_name ?? 'Sitaram Dhakal';
$validTill    = $settings->valid_until ?? '2083/02/32';

/* ──────────────────────────────────────────────────────────────
   PASTE YOUR DIRECT IMAGE URLS INSIDE THE QUOTES BELOW
   ────────────────────────────────────────────────────────────── */
$MY_LOGO_URL  = 'https://your-domain.com/images/school-logo.png';
$MY_STAMP_URL = 'https://your-domain.com/images/school-stamp.png';
$MY_SIG_URL   = 'https://your-domain.com/images/principal-sig.png';

/* ── swoosh SVG background overlay layout template ── */
$swoosh = '<svg width="270" height="56" viewBox="0 0 270 56" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" style="position:absolute;top:160px;left:0;width:100%;height:56px;z-index:1;">  <path d="M0,0 Q95,56 270,20 L270,56 L0,56 Z" fill="#f0f5ff"/>  <path d="M0,0 Q95,56 270,20 L270,0 Z" fill="url(#sw)"/>  <defs>    <linearGradient id="sw" x1="0" y1="0" x2="1" y2="1">      <stop offset="0%" stop-color="#1565c0"/>      <stop offset="100%" stop-color="#0d3b7a"/>    </linearGradient>  </defs></svg>';
@endphp

@foreach($cardUsers as $u)
@php
$isTch = ($u->role === 'teacher');

/* normalise subjects for teachers */
$subjects = '';
if ($isTch) {
    $raw = $u->subject ?? $u->subjects ?? '';
    if (is_array($raw)) {
        $subjects = implode(', ', array_filter($raw));
    } else {
        $dec = json_decode($raw, true);
        $subjects = is_array($dec) ? implode(', ', array_filter($dec)) : trim($raw);
    }
}
/* stream label */
$streamLabel = $u->stream ? ucfirst($u->stream) : '';
/* roll no */
$rollNo = $u->roll_no ? str_pad($u->roll_no, 3, '0', STR_PAD_LEFT) : '';
@endphp

<div class="id-card">
    <div class="bg-white"></div>
    <div class="bg-blue"></div>
    {!! $swoosh !!}

    <div class="header-row">
        <img src="https://scontent.fmey1-1.fna.fbcdn.net/v/t39.30808-6/382739024_122093878028065107_4670015633976527_n.jpg?stp=dst-jpg_tt6&cstp=mx798x799&ctp=s798x799&_nc_cat=105&ccb=1-7&_nc_sid=6ee11a&_nc_ohc=dAmkFjfXD_MQ7kNvwEqS41t&_nc_oc=AdoCtj5uFsUwsM1F8rylwHtgcmyYGbC3CQl3vCJN815AK51O45LQR8nt2tVQDIqscKM&_nc_zt=23&_nc_ht=scontent.fmey1-1.fna&_nc_gid=2uCvpl7ttdgYJu1WY2OGOQ&_nc_ss=7b2a8&oh=00_Af9h-nX40l5xPYyLtORag5Mh-jP8jOarfOFCmiFeSyuMxQ&oe=6A33DB5D" class="logo-image" alt="School Logo">

        <div class="school-text">
            <div class="sch-n1">{{ $SW_NAME1 }}</div>
            <span class="sch-n2">{{ $SW_NAME2 }}</span>
            <div class="sch-ad">{{ $SW_ADDR }}</div>
        </div>
    </div>
    <div class="hdr-div"></div>

    <div class="photo-box">
        @if($u->photo)
            <img src="{{ asset('storage/'.$u->photo) }}" alt="{{ $u->name }}">
        @else
            👤
        @endif
    </div>

    <div class="side-tab {{ $isTch ? 'tab-tch' : 'tab-stu' }}">
        <span>{{ $isTch ? "TEACHER'S IDENTITY CARD" : "STUDENT'S IDENTITY CARD" }}</span>
    </div>

    <div class="type-badge">
        <span>✦ {{ $isTch ? 'TEACHER' : 'STUDENT' }} IDENTITY CARD ✦</span>
    </div>

    <div class="info-block">
        @if($rollNo)
        <div class="roll-no">Roll No: {{ $rollNo }}</div>
        @endif
        <div class="card-name">{{ $u->name }}</div>

        @if($isTch)
            {{-- ── TEACHER fields ── --}}
            @if($subjects)
            <div class="info-row"><span class="lbl">Subject(s)</span><span class="sep">:</span><span class="val">{{ $subjects }}</span></div>
            @endif
            @if($streamLabel)
            <div class="info-row"><span class="lbl">Stream</span><span class="sep">:</span><span class="val">{{ $streamLabel }}</span></div>
            @endif
            @if($u->designation ?? $u->position ?? false)
            <div class="info-row"><span class="lbl">Designation</span><span class="sep">:</span><span class="val">{{ $u->designation ?? $u->position }}</span></div>
            @endif
            @if($u->parent_phone ?? $u->phone ?? false)
            <div class="info-row"><span class="lbl">Contact</span><span class="sep">:</span><span class="val">{{ $u->parent_phone ?? $u->phone }}</span></div>
            @endif
            @if($u->email ?? false)
            <div class="info-row"><span class="lbl">Email</span><span class="sep">:</span><span class="val">{{ Str::limit($u->email,26) }}</span></div>
            @endif
        @else
            {{-- ── STUDENT fields — ALL 7 fields ── --}}
            <div class="info-row">
                <span class="lbl">Class</span>
                <span class="sep">:</span>
                <span class="val">
                    {{ $u->class ?? '—' }}
                    @if($streamLabel) ({{ $streamLabel }}) @endif
                </span>
            </div>

            @if(!($u->class ?? false) && $streamLabel)
            <div class="info-row"><span class="lbl">Stream</span><span class="sep">:</span><span class="val">{{ $streamLabel }}</span></div>
            @endif

            <div class="info-row">
                <span class="lbl">Roll No</span>
                <span class="sep">:</span>
                <span class="val">{{ $u->roll_no ?? '—' }}</span>
            </div>

            <div class="info-row">
                <span class="lbl">IEMIS ID</span>
                <span class="sep">:</span>
                <span class="val">{{ $u->iemis ?? '—' }}</span>
            </div>

            <div class="info-row">
                <span class="lbl">Guardian</span>
                <span class="sep">:</span>
                <span class="val">{{ $u->guardian_name ?? '—' }}</span>
            </div>

            <div class="info-row">
                <span class="lbl">Contact</span>
                <span class="sep">:</span>
                <span class="val">{{ $u->parent_phone ?? '—' }}</span>
            </div>

            <div class="info-row">
                <span class="lbl">Address</span>
                <span class="sep">:</span>
                <span class="val">{{ $u->address ? Str::limit($u->address, 30) : '—' }}</span>
            </div>
        @endif
    </div>

    <div class="bottom-row">
        <div class="valid-lbl">Valid Till: {{ $validTill }}</div>
        <div class="sig-block">
            <div class="stamp-container">
                <img src="{{ $MY_STAMP_URL }}" class="stamp-img" alt="Official Stamp">
            </div>

            <img style="height:22px;max-width:68px;object-fit:contain;filter:brightness(10);opacity:.85;display:block;margin:0 auto;position:relative;z-index:2;"
                 src="{{ $MY_SIG_URL }}" alt="Signature">

            <div class="sig-name">{{ $SW_PRINCIPAL }}, Principal</div>
        </div>
    </div>

    <div class="footer-bar">
        <div class="fdot"></div><span class="ftext">{{ $SW_PHONE1 }}</span>
        <div class="fdot"></div><span class="ftext">{{ $SW_PHONE2 }}</span>
        <div class="fdot"></div><span class="ftext">{{ $SW_EMAIL }}</span>
        <div class="fdot"></div><span class="ftext">{{ $SW_WEB }}</span>
    </div>
</div>
@endforeach
</div>

@if(request('print') == 1)
<script>
    window.onload = () => setTimeout(() => window.print(), 600);
</script>
@endif
</body>
</html>
