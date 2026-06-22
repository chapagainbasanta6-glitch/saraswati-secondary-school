@extends('layouts.main')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap');

*{box-sizing:border-box;margin:0;padding:0}

:root{
    --navy:#0a0f1e;
    --navy-2:#111827;
    --blue:#1a56db;
    --blue-soft:#3b82f6;
    --blue-pale:#eff6ff;
    --blue-border:#bfdbfe;
    --green-deep:#065f46;
    --green-soft:#d1fae5;
    --red-deep:#991b1b;
    --red-soft:#fee2e2;
    --amber-deep:#78350f;
    --amber-soft:#fef3c7;
    --slate:#6b7280;
    --slate-2:#9ca3af;
    --slate-bg:#f8fafc;
    --border:#e5e7eb;
    --border-2:#f3f4f6;
    --white:#ffffff;
    --r-sm:10px;
    --r-md:16px;
    --r-lg:24px;
    --r-xl:32px;
    --shadow-xs:0 1px 2px rgba(0,0,0,.05);
    --shadow-sm:0 1px 4px rgba(0,0,0,.06),0 2px 8px rgba(0,0,0,.04);
    --shadow-md:0 4px 16px rgba(0,0,0,.07),0 1px 4px rgba(0,0,0,.04);
    --shadow-lg:0 8px 32px rgba(0,0,0,.1),0 2px 8px rgba(0,0,0,.06);
    --shadow-xl:0 20px 60px rgba(0,0,0,.12),0 8px 24px rgba(0,0,0,.07);
}

body{
    background:var(--slate-bg);
    font-family:'Plus Jakarta Sans',sans-serif;
    font-size:14px;
    color:var(--navy);
    -webkit-font-smoothing:antialiased;
    line-height:1.5;
}

/* ── LAYOUT ── */
.page-wrap{
    max-width:1400px;
    margin:0 auto;
    padding:40px 32px 80px;
}

/* ── HERO HEADER ── */
.hero{
    background:linear-gradient(135deg,var(--navy) 0%,#1e3a8a 55%,#1d4ed8 100%);
    border-radius:var(--r-xl);
    padding:52px 56px;
    margin-bottom:40px;
    position:relative;
    overflow:hidden;
}
.hero::before{
    content:'';
    position:absolute;inset:0;
    background:
        radial-gradient(ellipse 60% 80% at 80% -10%,rgba(59,130,246,.3) 0%,transparent 60%),
        radial-gradient(ellipse 40% 60% at 10% 100%,rgba(16,185,129,.15) 0%,transparent 50%);
    pointer-events:none;
}
.hero-dots{
    position:absolute;
    top:0;right:0;bottom:0;left:0;
    background-image:radial-gradient(rgba(255,255,255,.07) 1px,transparent 1px);
    background-size:28px 28px;
    pointer-events:none;
}
.hero-inner{
    position:relative;
    z-index:1;
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:24px;
}
.hero-left{}
.hero-eyebrow{
    display:inline-flex;
    align-items:center;
    gap:8px;
    font-size:11px;
    font-weight:700;
    letter-spacing:1.2px;
    text-transform:uppercase;
    color:rgba(147,197,253,1);
    margin-bottom:14px;
}
.hero-eyebrow-dot{
    width:6px;height:6px;
    border-radius:50%;
    background:#60a5fa;
    box-shadow:0 0 8px #60a5fa;
}
.hero h1{
    font-size:38px;
    font-weight:800;
    color:#fff;
    letter-spacing:-.8px;
    line-height:1.1;
    margin-bottom:10px;
}
.hero-sub{
    color:rgba(191,219,254,.8);
    font-size:15px;
    font-weight:400;
}
.hero-actions{display:flex;gap:12px;flex-wrap:wrap}
.btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:11px 22px;
    border-radius:var(--r-sm);
    font-family:inherit;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
    border:none;
    text-decoration:none;
    transition:all .18s ease;
    white-space:nowrap;
    letter-spacing:.1px;
}
.btn svg{width:15px;height:15px;flex-shrink:0}
.btn-ghost{
    background:rgba(255,255,255,.1);
    color:#fff;
    border:1px solid rgba(255,255,255,.2);
    backdrop-filter:blur(8px);
}
.btn-ghost:hover{background:rgba(255,255,255,.18);border-color:rgba(255,255,255,.35)}

/* ── STATS ROW ── */
.stats-row{
    display:flex;
    gap:16px;
    flex-wrap:wrap;
    margin-bottom:32px;
}
.stat-card{
    flex:1;
    min-width:160px;
    background:var(--white);
    border-radius:var(--r-md);
    padding:20px 24px;
    border:1px solid var(--border);
    box-shadow:var(--shadow-xs);
    display:flex;
    align-items:center;
    gap:16px;
}
.stat-icon{
    width:44px;height:44px;
    border-radius:var(--r-sm);
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;
}
.stat-icon svg{width:20px;height:20px}
.stat-icon.blue{background:var(--blue-pale);color:var(--blue)}
.stat-icon.green{background:var(--green-soft);color:var(--green-deep)}
.stat-icon.amber{background:var(--amber-soft);color:var(--amber-deep)}
.stat-icon.slate{background:#f1f5f9;color:#475569}
.stat-val{font-size:26px;font-weight:800;letter-spacing:-1px;line-height:1}
.stat-lbl{font-size:12px;color:var(--slate);font-weight:500;margin-top:3px}

/* ── STREAM TABS ── */
.controls{
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:16px;
    margin-bottom:28px;
}
.tab-group{
    display:flex;
    background:var(--white);
    border:1px solid var(--border);
    border-radius:var(--r-sm);
    padding:4px;
    gap:4px;
    box-shadow:var(--shadow-xs);
}
.tab{
    padding:8px 20px;
    border-radius:7px;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
    border:none;
    font-family:inherit;
    transition:all .15s;
    color:var(--slate);
    background:transparent;
    letter-spacing:.1px;
}
.tab:hover{color:var(--navy);background:var(--slate-bg)}
.tab.active-tech{background:var(--navy);color:#fff;box-shadow:var(--shadow-sm)}
.tab.active-gen{background:var(--green-deep);color:#fff;box-shadow:var(--shadow-sm)}
.tab.active-all{background:var(--blue);color:#fff;box-shadow:var(--shadow-sm)}

.count-badge{
    font-size:12px;
    color:var(--slate);
    font-weight:600;
    background:var(--white);
    border:1px solid var(--border);
    padding:6px 14px;
    border-radius:999px;
    box-shadow:var(--shadow-xs);
}

/* ── STREAM SECTION ── */
.stream-section{display:none}
.stream-section.visible{display:block}

.section-label{
    display:flex;
    align-items:center;
    gap:12px;
    font-size:11px;
    font-weight:800;
    letter-spacing:1.5px;
    text-transform:uppercase;
    color:var(--slate-2);
    margin-bottom:24px;
}
.section-label::after{
    content:'';
    flex:1;
    height:1px;
    background:var(--border);
}

/* ── CLASS BLOCK ── */
.class-block{
    background:var(--white);
    border-radius:var(--r-lg);
    border:1px solid var(--border);
    box-shadow:var(--shadow-md);
    overflow:hidden;
    margin-bottom:28px;
    transition:box-shadow .2s;
}
.class-block:hover{box-shadow:var(--shadow-lg)}

.cb-header{
    padding:22px 28px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    background:linear-gradient(135deg,var(--navy) 0%,#1e3a8a 100%);
    border-bottom:1px solid rgba(255,255,255,.08);
}
.cb-left{display:flex;align-items:center;gap:16px}
.cb-class-badge{
    width:52px;height:52px;
    border-radius:var(--r-sm);
    background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.2);
    display:flex;align-items:center;justify-content:center;
    font-size:22px;
    font-weight:800;
    color:#fff;
    font-family:'JetBrains Mono',monospace;
    flex-shrink:0;
}
.cb-title{
    font-size:20px;
    font-weight:800;
    color:#fff;
    letter-spacing:-.4px;
    line-height:1.1;
}
.cb-subtitle{
    font-size:12px;
    color:rgba(191,219,254,.75);
    margin-top:3px;
    font-weight:500;
}
.cb-right{display:flex;align-items:center;gap:10px}
.badge{
    padding:5px 14px;
    border-radius:999px;
    font-size:11px;
    font-weight:700;
    letter-spacing:.4px;
    text-transform:uppercase;
}
.badge-tech{background:rgba(59,130,246,.2);color:#93c5fd;border:1px solid rgba(59,130,246,.3)}
.badge-gen{background:rgba(16,185,129,.2);color:#6ee7b7;border:1px solid rgba(16,185,129,.3)}
.badge-count{background:rgba(255,255,255,.1);color:rgba(255,255,255,.8);border:1px solid rgba(255,255,255,.15)}

/* ── TABLE ── */
.cb-table-wrap{overflow-x:auto;padding:0}

table.rtable{
    width:100%;
    border-collapse:separate;
    border-spacing:0;
    font-size:13px;
}

/* Subject group header */
.rtable thead tr.subj-header th{
    padding:0;
    background:transparent;
}
.subj-group-cell{
    padding:10px 0 0 0;
    text-align:center;
    border-bottom:none;
}
.subj-group-inner{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    padding:8px 12px;
    margin:0 4px;
    background:var(--blue-pale);
    border-radius:var(--r-sm) var(--r-sm) 0 0;
    border:1px solid var(--blue-border);
    border-bottom:none;
    font-size:11px;
    font-weight:700;
    color:var(--blue);
    letter-spacing:.3px;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
    max-width:120px;
}
.subj-group-inner svg{width:12px;height:12px;flex-shrink:0;opacity:.6}

/* Column headers */
.rtable thead tr.col-header th{
    padding:10px 16px;
    text-align:left;
    font-weight:700;
    font-size:11px;
    letter-spacing:.5px;
    text-transform:uppercase;
    color:var(--slate);
    background:var(--border-2);
    border-bottom:2px solid var(--border);
    white-space:nowrap;
}
.rtable thead tr.col-header th.subj-col{
    text-align:center;
    background:var(--blue-pale);
    color:var(--blue);
    border-bottom:2px solid var(--blue-border);
    padding:10px 12px;
    min-width:90px;
}
.rtable thead tr.col-header th.subj-col:first-of-type{
    border-left:1px solid var(--blue-border);
}
.rtable thead tr.col-header th.subj-col:last-of-type{
    border-right:1px solid var(--blue-border);
}

/* Body rows */
.rtable tbody tr{transition:background .12s}
.rtable tbody tr:hover td{background:#f8fafc}
.rtable tbody tr:hover td.subj-col-data{background:#eff6ff}

.rtable td{
    padding:14px 16px;
    border-bottom:1px solid var(--border-2);
    vertical-align:middle;
    color:var(--navy);
}
.rtable tbody tr:last-child td{border-bottom:none}

.rtable td.subj-col-data{
    text-align:center;
    background:#fafcff;
    border-left:1px solid #f0f4ff;
    border-right:1px solid #f0f4ff;
    padding:10px 8px;
}
.rtable td.subj-col-data:first-of-type{border-left:1px solid var(--blue-border)}
.rtable td.subj-col-data:last-of-type{border-right:1px solid var(--blue-border)}

/* Student cell */
.student-cell{display:flex;align-items:center;gap:12px}
.student-avatar{
    width:34px;height:34px;
    border-radius:50%;
    background:linear-gradient(135deg,var(--navy),var(--blue-soft));
    display:flex;align-items:center;justify-content:center;
    font-size:12px;
    font-weight:700;
    color:#fff;
    flex-shrink:0;
    letter-spacing:-.5px;
}
.student-name{font-weight:700;font-size:13px;color:var(--navy)}
.student-rank{
    font-size:11px;
    color:var(--slate-2);
    font-family:'JetBrains Mono',monospace;
    font-weight:500;
}

/* Score pill */
.score-pill{
    display:inline-flex;
    flex-direction:column;
    align-items:center;
    gap:1px;
    padding:6px 10px;
    border-radius:var(--r-sm);
    min-width:52px;
}
.score-pill.pass{
    background:var(--green-soft);
    border:1px solid #a7f3d0;
}
.score-pill.fail{
    background:var(--red-soft);
    border:1px solid #fca5a5;
}
.score-pill .s-marks{
    font-family:'JetBrains Mono',monospace;
    font-size:14px;
    font-weight:700;
    line-height:1;
}
.score-pill.pass .s-marks{color:var(--green-deep)}
.score-pill.fail .s-marks{color:var(--red-deep)}
.score-pill .s-full{
    font-size:9px;
    font-weight:500;
    opacity:.6;
    font-family:'JetBrains Mono',monospace;
}
.score-pill.pass .s-full{color:var(--green-deep)}
.score-pill.fail .s-full{color:var(--red-deep)}
.score-dash{color:#d1d5db;font-size:16px;font-weight:300}

/* GPA badge */
.gpa-chip{
    display:inline-flex;
    align-items:center;
    gap:5px;
    padding:6px 12px;
    border-radius:var(--r-sm);
    font-family:'JetBrains Mono',monospace;
    font-size:14px;
    font-weight:600;
    line-height:1;
}
.gpa-a{background:#d1fae5;color:#065f46;border:1px solid #6ee7b7}
.gpa-b{background:#dbeafe;color:#1e40af;border:1px solid #93c5fd}
.gpa-c{background:#fef3c7;color:#92400e;border:1px solid #fcd34d}
.gpa-d{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5}
.gpa-na{background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0}

/* Remarks chip */
.remarks-chip{
    display:inline-flex;
    align-items:center;
    gap:5px;
    padding:5px 12px;
    border-radius:999px;
    font-size:11px;
    font-weight:700;
    letter-spacing:.4px;
    text-transform:uppercase;
}
.remarks-pass{background:var(--green-soft);color:var(--green-deep)}
.remarks-fail{background:var(--red-soft);color:var(--red-deep)}
.remarks-dot{width:5px;height:5px;border-radius:50%;background:currentColor}

/* ── RANK BADGE ── */
.rank-badge{
    display:inline-flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    width:42px;height:42px;
    border-radius:50%;
    font-family:'JetBrains Mono',monospace;
    font-weight:800;
    font-size:15px;
    flex-shrink:0;
    line-height:1;
    border:2px solid transparent;
}
.rank-1{
    background:linear-gradient(135deg,#fef3c7,#fde68a);
    color:#78350f;
    border-color:#fcd34d;
    box-shadow:0 2px 8px rgba(252,211,77,.5);
}
.rank-2{
    background:linear-gradient(135deg,#f1f5f9,#e2e8f0);
    color:#374151;
    border-color:#cbd5e1;
    box-shadow:0 2px 6px rgba(0,0,0,.08);
}
.rank-3{
    background:linear-gradient(135deg,#fef3c7,#fed7aa);
    color:#92400e;
    border-color:#fdba74;
    box-shadow:0 2px 6px rgba(251,146,60,.35);
}
.rank-other{
    background:var(--border-2);
    color:var(--slate);
    border-color:var(--border);
}
.rank-medal{font-size:9px;margin-top:1px;line-height:1}

/* ── GENERAL STREAM ── */
.gen-table td.subj-cell{
    font-size:12px;
    font-weight:600;
    color:var(--slate);
    padding:12px 16px;
    background:#fafaf9;
    border-left:3px solid var(--border);
}
.marks-cell{
    font-family:'JetBrains Mono',monospace;
    font-size:13px;
    font-weight:600;
}
.marks-cell .full{color:var(--slate-2);font-size:11px;font-weight:400}

/* ── EMPTY ── */
.empty-box{
    padding:64px 32px;
    text-align:center;
}
.empty-box svg{width:52px;height:52px;opacity:.2;margin-bottom:16px;color:var(--slate)}
.empty-box p{font-size:16px;font-weight:700;color:var(--slate);margin-bottom:6px}
.empty-box small{font-size:13px;color:var(--slate-2)}

/* ── PRINT ── */
@media print{
    body{background:#fff!important;font-size:11px}
    .hero{background:var(--navy)!important;-webkit-print-color-adjust:exact;print-color-adjust:exact;border-radius:0;margin:0 0 20px;padding:24px}
    .hero-actions,.controls,.no-print,.stats-row{display:none!important}
    .page-wrap{padding:0;max-width:100%}
    .stream-section{display:block!important}
    .class-block{box-shadow:none;border:1px solid var(--border);break-inside:avoid;margin-bottom:20px}
    .cb-header{background:var(--navy)!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}
    @page{margin:15mm;size:A4 landscape}
}

/* ── RESPONSIVE ── */
@media(max-width:768px){
    .page-wrap{padding:20px 16px 48px}
    .hero{padding:32px 28px}
    .hero h1{font-size:26px}
    .stats-row{display:none}
}
</style>

<div class="page-wrap">

    {{-- ── HERO HEADER ── --}}
    <div class="hero no-print">
        <div class="hero-dots"></div>
        <div class="hero-inner">
            <div class="hero-left">
                <div class="hero-eyebrow">
                    <span class="hero-eyebrow-dot"></span>
                    Saraswati Secondary School
                </div>
                <h1>Examination Results</h1>
                <p class="hero-sub">Subject-wise breakdown · Technical &amp; General streams · All classes</p>
            </div>
            <div class="hero-actions">
                <button class="btn btn-ghost" onclick="window.print()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print Results
                </button>
            </div>
        </div>
    </div>

    {{-- ── STATS ROW ── --}}
    <div class="stats-row no-print">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>
            </div>
            <div>
                <div class="stat-val">{{ $technical->flatten(1)->count() + $general->flatten(1)->count() }}</div>
                <div class="stat-lbl">Total Students</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon slate">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2v-4M9 21H5a2 2 0 01-2-2v-4m0 0h18"/></svg>
            </div>
            <div>
                <div class="stat-val">{{ $technical->count() + $general->count() }}</div>
                <div class="stat-lbl">Classes</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
            </div>
            <div>
                <div class="stat-val">{{ $technical->flatten(1)->count() }}</div>
                <div class="stat-lbl">Technical Stream</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div>
                <div class="stat-val">{{ $general->flatten(1)->count() }}</div>
                <div class="stat-lbl">General Stream</div>
            </div>
        </div>
    </div>

    {{-- ── STREAM TABS ── --}}
    <div class="controls no-print">
        <div class="tab-group">
            <button class="tab active-tech" onclick="showStream('technical')">⚡ Technical Stream</button>
            <button class="tab" onclick="showStream('general')">📚 General Stream</button>
            <button class="tab" onclick="showStream('all')">🌐 All Streams</button>
        </div>
        <span class="count-badge" id="classCountLabel"></span>
    </div>

    {{-- ══════════════════════════════════
         TECHNICAL STREAM
    ══════════════════════════════════ --}}
    <div class="stream-section visible" id="section-technical">
        <div class="section-label">Technical Stream</div>

        @if($technical->isEmpty())
            <div class="empty-box">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p>No technical stream results found</p>
                <small>Results will appear here once published by teachers</small>
            </div>
        @else
            @foreach($technical as $className => $students)
                @php $subjects = $techSubjectsByClass[$className] ?? []; @endphp
                <div class="class-block">

                    {{-- Class header --}}
                    <div class="cb-header">
                        <div class="cb-left">
                            <div class="cb-class-badge">{{ $className }}</div>
                            <div>
                                <div class="cb-title">Class {{ $className }}</div>
                                <div class="cb-subtitle">{{ count($subjects) }} subjects &nbsp;·&nbsp; {{ $students->count() }} students enrolled</div>
                            </div>
                        </div>
                        <div class="cb-right">
                            <span class="badge badge-tech">Technical</span>
                            <span class="badge badge-count">{{ $students->count() }} students</span>
                        </div>
                    </div>

                    {{-- Result table --}}
                    <div class="cb-table-wrap">
                        <table class="rtable">
                            <thead>
                                {{-- Row 1: subject group labels --}}
                                <tr class="subj-header">
                                    <th colspan="1" style="background:var(--border-2);padding:10px 16px 0;border-bottom:none"></th>
                                    @foreach($subjects as $subj)
                                        <th class="subj-col">
                                            <div class="subj-group-inner" title="{{ $subj }}">
                                                {{ $subj }}
                                            </div>
                                        </th>
                                    @endforeach
                                    <th colspan="2" style="background:var(--border-2);padding:10px 16px 0;border-bottom:none"></th>
                                </tr>
                                {{-- Row 2: column labels --}}
                                <tr class="col-header">
                                    <th style="width:60px;text-align:center">Rank</th>
                                    <th style="min-width:200px">Student</th>
                                    @foreach($subjects as $subj)
                                        <th class="subj-col">Total</th>
                                    @endforeach
                                    <th style="min-width:80px">GPA</th>
                                    <th style="min-width:80px">Marks</th>
                                    <th style="min-width:90px">Result</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                    @php
                                        $gpa    = $student['gpa'];
                                        $gpaCls = 'gpa-na';
                                        if ($gpa >= 3.5)     $gpaCls = 'gpa-a';
                                        elseif ($gpa >= 2.5) $gpaCls = 'gpa-b';
                                        elseif ($gpa >= 1.5) $gpaCls = 'gpa-c';
                                        elseif ($gpa > 0)    $gpaCls = 'gpa-d';
                                        $allPass   = true;
                                        $initials  = collect(explode(' ', $student['student_name']))->map(fn($w) => strtoupper($w[0]))->take(2)->join('');
                                        $rank      = $student['rank'];
                                        $rankCls   = match($rank){ 1=>'rank-1', 2=>'rank-2', 3=>'rank-3', default=>'rank-other' };
                                        $rankMedal = match($rank){ 1=>'🥇', 2=>'🥈', 3=>'🥉', default=>'' };
                                    @endphp
                                    <tr>
                                        {{-- Rank --}}
                                        <td style="text-align:center;padding:10px 8px">
                                            <div class="rank-badge {{ $rankCls }}">
                                                {{ $rank }}
                                                @if($rankMedal)<div class="rank-medal">{{ $rankMedal }}</div>@endif
                                            </div>
                                        </td>
                                        {{-- Student --}}
                                        <td>
                                            <div class="student-cell">
                                                <div class="student-avatar">{{ $initials }}</div>
                                                <div>
                                                    <div class="student-name">{{ $student['student_name'] }}</div>
                                                    <div class="student-rank">Total: {{ $student['total_marks'] }} marks</div>
                                                </div>
                                            </div>
                                        </td>
                                        {{-- Subject scores --}}
                                        @foreach($subjects as $subj)
                                            @php
                                                $row      = $student['subjects'][$subj] ?? null;
                                                $total    = $row ? $row->total : null;
                                                $fullMark = $row ? ($row->full_theory + $row->full_practical) : 100;
                                                $passLine = $fullMark * 0.35;
                                                $passed   = !is_null($total) && $total >= $passLine;
                                                if (!is_null($total) && !$passed) $allPass = false;
                                            @endphp
                                            <td class="subj-col-data">
                                                @if(!is_null($total))
                                                    <span class="score-pill {{ $passed ? 'pass' : 'fail' }}">
                                                        <span class="s-marks">{{ $total }}</span>
                                                        <span class="s-full">/{{ $fullMark }}</span>
                                                    </span>
                                                @else
                                                    <span class="score-dash">—</span>
                                                @endif
                                            </td>
                                        @endforeach
                                        {{-- GPA --}}
                                        <td>
                                            <span class="gpa-chip {{ $gpaCls }}">{{ number_format($gpa,2) }}</span>
                                        </td>
                                        {{-- Total marks --}}
                                        <td>
                                            <span style="font-family:'JetBrains Mono',monospace;font-size:14px;font-weight:700;color:var(--navy)">
                                                {{ $student['total_marks'] }}
                                            </span>
                                        </td>
                                        {{-- Result --}}
                                        <td>
                                            <span class="remarks-chip {{ $allPass ? 'remarks-pass' : 'remarks-fail' }}">
                                                <span class="remarks-dot"></span>
                                                {{ $allPass ? 'Pass' : 'Fail' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>{{-- end class-block --}}
            @endforeach
        @endif
    </div>

    {{-- ══════════════════════════════════
         GENERAL STREAM
    ══════════════════════════════════ --}}
    <div class="stream-section" id="section-general">
        <div class="section-label" style="margin-top:4px">General Stream</div>

        @if($general->isEmpty())
            <div class="empty-box">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p>No general stream results found</p>
            </div>
        @else
            @foreach($general as $className => $students)
                <div class="class-block">
                    <div class="cb-header">
                        <div class="cb-left">
                            <div class="cb-class-badge">{{ $className }}</div>
                            <div>
                                <div class="cb-title">Class {{ $className }}</div>
                                <div class="cb-subtitle">{{ $students->count() }} students enrolled</div>
                            </div>
                        </div>
                        <div class="cb-right">
                            <span class="badge badge-gen">General</span>
                            <span class="badge badge-count">{{ $students->count() }} students</span>
                        </div>
                    </div>
                    <div class="cb-table-wrap">
                        <table class="rtable gen-table">
                            <thead>
                                <tr class="col-header">
                                    <th style="width:60px;text-align:center">Rank</th>
                                    <th style="min-width:200px">Student</th>
                                    <th>Subject</th>
                                    <th>Theory</th>
                                    <th>Practical</th>
                                    <th>Total</th>
                                    <th>Grade</th>
                                    <th>GPA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                    @php
                                        $initials  = collect(explode(' ', $student['student_name']))->map(fn($w) => strtoupper($w[0]))->take(2)->join('');
                                        $subjCount = count($student['subjects']);
                                        $rank      = $student['rank'];
                                        $rankCls   = match($rank){ 1=>'rank-1', 2=>'rank-2', 3=>'rank-3', default=>'rank-other' };
                                        $rankMedal = match($rank){ 1=>'🥇', 2=>'🥈', 3=>'🥉', default=>'' };
                                    @endphp
                                    @foreach($student['subjects'] as $subj => $row)
                                        <tr>
                                            @if($loop->first)
                                                <td rowspan="{{ $subjCount }}" style="text-align:center;vertical-align:top;padding-top:16px;border-right:1px solid var(--border)">
                                                    <div class="rank-badge {{ $rankCls }}" style="margin:0 auto">
                                                        {{ $rank }}
                                                        @if($rankMedal)<div class="rank-medal">{{ $rankMedal }}</div>@endif
                                                    </div>
                                                </td>
                                                <td rowspan="{{ $subjCount }}" style="vertical-align:top;padding-top:16px;border-right:1px solid var(--border)">
                                                    <div class="student-cell">
                                                        <div class="student-avatar">{{ $initials }}</div>
                                                        <div>
                                                            <div class="student-name">{{ $student['student_name'] }}</div>
                                                            <div class="student-rank">Total: {{ $student['total_marks'] }} marks</div>
                                                        </div>
                                                    </div>
                                                </td>
                                            @endif
                                            <td class="subj-cell">{{ $subj }}</td>
                                            <td class="marks-cell">{{ $row->theory }}<span class="full">/{{ $row->full_theory }}</span></td>
                                            <td class="marks-cell">{{ $row->practical }}<span class="full">/{{ $row->full_practical }}</span></td>
                                            <td><strong style="font-family:'JetBrains Mono',monospace;font-size:14px">{{ $row->total }}</strong></td>
                                            <td>
                                                @php
                                                    $gc = match(true){ $row->gpa>=3.5=>'gpa-a',$row->gpa>=2.5=>'gpa-b',$row->gpa>=1.5=>'gpa-c',$row->gpa>0=>'gpa-d',default=>'gpa-na' };
                                                @endphp
                                                <span class="gpa-chip {{ $gc }}" style="font-size:12px;padding:4px 10px">{{ $row->grade }}</span>
                                            </td>
                                            <td>
                                                <span class="gpa-chip {{ $gc }}" style="font-size:12px;padding:4px 10px">{{ $row->gpa }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

</div>{{-- end .page-wrap --}}

<script>
(function(){
    var techCount = {{ $technical->flatten(1)->count() }};
    var genCount  = {{ $general->flatten(1)->count()  }};
    var sT = document.getElementById('section-technical');
    var sG = document.getElementById('section-general');
    var lbl = document.getElementById('classCountLabel');
    var tabs = document.querySelectorAll('.tab');

    function setLabel(s){
        lbl.textContent = s==='technical'
            ? techCount+' technical students'
            : s==='general'
            ? genCount+' general students'
            : (techCount+genCount)+' students total';
    }

    window.showStream = function(s){
        tabs.forEach(function(t,i){
            t.classList.remove('active-tech','active-gen','active-all');
            if(['technical','general','all'][i]===s){
                t.classList.add(s==='general'?'active-gen':s==='all'?'active-all':'active-tech');
            }
        });
        sT.classList.toggle('visible', s==='technical'||s==='all');
        sG.classList.toggle('visible', s==='general'  ||s==='all');
        setLabel(s);
    };

    setLabel('technical');
})();
</script>

@endsection
