{{-- resources/views/admin/attendance-report.blade.php --}}
@extends('layouts.main')

@section('content')

{{-- ══════════════════════════════════════════════════════════
     SCOPED STYLES — only affect this page
══════════════════════════════════════════════════════════ --}}
<style>
/* ── CSS Variables (match your existing --navy, --gold, --border) ── */
:root {
  --navy:   #0b1929;
  --navy2:  #0f2440;
  --gold:   #e9a614;
  --gold2:  #f5c842;
  --teal:   #0f7a6e;
  --teal2:  #13a896;
  --green:  #059669;
  --red:    #dc2626;
  --amber:  #d97706;
  --slate:  #64748b;
  --bg:     #f4f6f9;
  --card:   #ffffff;
  --border: #e2e8f0;
  --border-light: rgba(0,0,0,0.07);
}

/* ── Page layout ── */
.ar-wrap {
  display: flex;
  min-height: 100vh;
  background: var(--bg);
  font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
}
.ar-main {
  flex: 1;
  padding: 0;
  min-width: 0;
  display: flex;
  flex-direction: column;
}

/* ── Top bar ── */
.ar-topbar {
  background: var(--card);
  border-bottom: 1px solid var(--border);
  padding: 20px 32px;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
  position: sticky;
  top: 0;
  z-index: 50;
  box-shadow: 0 1px 12px rgba(0,0,0,0.05);
}
.ar-topbar-left h1 {
  font-size: 22px;
  font-weight: 800;
  color: var(--navy);
  margin: 0 0 4px;
  letter-spacing: -0.3px;
}
.ar-topbar-left p {
  font-size: 12.5px;
  color: var(--slate);
  margin: 0;
}
.ar-topbar-right {
  display: flex;
  gap: 10px;
  align-items: center;
  flex-wrap: wrap;
}

/* ── Filter form ── */
.ar-filter-bar {
  background: var(--card);
  border-bottom: 1px solid var(--border);
  padding: 14px 32px;
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
  align-items: flex-end;
}
.ar-filter-bar select,
.ar-filter-bar input[type="month"] {
  padding: 9px 14px;
  border: 1.5px solid var(--border);
  border-radius: 10px;
  font-size: 13px;
  color: var(--navy);
  background: var(--bg);
  font-family: inherit;
  outline: none;
  transition: border-color .2s;
  cursor: pointer;
}
.ar-filter-bar select:focus,
.ar-filter-bar input[type="month"]:focus {
  border-color: var(--navy);
}
.ar-filter-bar .btn-view {
  padding: 9px 24px;
  background: var(--navy);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-weight: 700;
  font-size: 13px;
  cursor: pointer;
  transition: background .2s;
  font-family: inherit;
}
.ar-filter-bar .btn-view:hover { background: #1a3a6b; }
.ar-filter-bar .btn-print {
  padding: 9px 18px;
  background: transparent;
  color: var(--slate);
  border: 1.5px solid var(--border);
  border-radius: 10px;
  font-weight: 600;
  font-size: 13px;
  cursor: pointer;
  font-family: inherit;
  transition: border-color .2s, color .2s;
  display: flex;
  align-items: center;
  gap: 6px;
}
.ar-filter-bar .btn-print:hover { border-color: var(--navy); color: var(--navy); }
.mode-toggle {
  display: flex;
  background: var(--bg);
  border: 1.5px solid var(--border);
  border-radius: 10px;
  overflow: hidden;
}
.mode-toggle button {
  padding: 8px 16px;
  border: none;
  background: transparent;
  font-size: 12px;
  font-weight: 700;
  color: var(--slate);
  cursor: pointer;
  font-family: inherit;
  transition: all .2s;
}
.mode-toggle button.active {
  background: var(--navy);
  color: #fff;
}

/* ── Summary stat cards ── */
.ar-stats-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 14px;
  padding: 20px 32px 0;
}
.ar-stat-card {
  background: var(--card);
  border-radius: 14px;
  padding: 16px 20px;
  border: 1px solid var(--border);
  box-shadow: 0 1px 6px rgba(0,0,0,0.04);
  transition: transform 0.2s, box-shadow 0.2s;
}
.ar-stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.ar-stat-card .label {
  font-size: 10.5px;
  font-weight: 700;
  color: var(--slate);
  text-transform: uppercase;
  letter-spacing: .8px;
  margin-bottom: 6px;
}
.ar-stat-card .value {
  font-size: 26px;
  font-weight: 800;
  line-height: 1;
}
.ar-stat-card .sub {
  font-size: 11px;
  color: var(--slate);
  margin-top: 4px;
}

/* ── Tabs (one per class) ── */
.ar-tabs-bar {
  padding: 20px 32px 0;
  display: flex;
  gap: 6px;
  overflow-x: auto;
  scrollbar-width: none;
  scroll-snap-type: x mandatory;
  -webkit-overflow-scrolling: touch;
}
.ar-tabs-bar::-webkit-scrollbar { display: none; }
.ar-tab-btn {
  padding: 8px 18px;
  border-radius: 10px 10px 0 0;
  border: 1.5px solid var(--border);
  border-bottom: none;
  background: var(--bg);
  color: var(--slate);
  font-size: 12.5px;
  font-weight: 700;
  cursor: pointer;
  white-space: nowrap;
  font-family: inherit;
  transition: all .2s;
  position: relative;
  top: 1px;
  scroll-snap-align: start;
  flex-shrink: 0;
}
.ar-tab-btn:hover { background: #e8eef6; color: var(--navy); }
.ar-tab-btn.active {
  background: var(--card);
  color: var(--navy);
  border-color: var(--border);
  border-bottom-color: var(--card);
  box-shadow: 0 -2px 0 var(--gold) inset;
}
.ar-tab-btn .tab-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  font-size: 9px;
  font-weight: 800;
  margin-left: 6px;
  vertical-align: middle;
}
.tab-badge-warn { background: #fee2e2; color: var(--red); }
.tab-badge-ok   { background: #d1fae5; color: var(--green); }

/* ── Content area ── */
.ar-content {
  flex: 1;
  padding: 0 32px 32px;
}
.ar-panel {
  display: none;
  background: var(--card);
  border-radius: 0 14px 14px 14px;
  border: 1px solid var(--border);
  box-shadow: 0 2px 14px rgba(0,0,0,0.05);
  overflow: hidden;
}
.ar-panel.active { display: block; }

/* ── Class header inside panel ── */
.ar-class-header {
  padding: 16px 22px;
  background: var(--navy);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
}
.ar-class-header h2 {
  color: #fff;
  font-size: 16px;
  font-weight: 700;
  margin: 0;
}
.ar-class-header p {
  color: rgba(255,255,255,.45);
  font-size: 11.5px;
  margin: 2px 0 0;
}
.ar-class-summary {
  display: flex;
  gap: 16px;
  flex-wrap: wrap;
}
.ar-cs-item {
  text-align: center;
  min-width: 50px;
}
.ar-cs-item .cv {
  font-size: 18px;
  font-weight: 800;
  line-height: 1;
}
.ar-cs-item .cl {
  font-size: 9px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .6px;
  margin-top: 2px;
  opacity: .6;
}

/* ── Search inside panel ── */
.ar-search-row {
  padding: 12px 18px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}
.ar-search-row input {
  padding: 8px 14px;
  border: 1.5px solid var(--border);
  border-radius: 9px;
  font-size: 12.5px;
  color: var(--navy);
  background: var(--bg);
  font-family: inherit;
  outline: none;
  min-width: 200px;
  transition: border-color .2s;
}
.ar-search-row input:focus { border-color: var(--navy); }
.ar-search-row .at-risk-filter {
  padding: 7px 14px;
  border: 1.5px solid #fee2e2;
  border-radius: 9px;
  background: #fff5f5;
  color: var(--red);
  font-size: 12px;
  font-weight: 700;
  cursor: pointer;
  font-family: inherit;
  transition: all .2s;
}
.ar-search-row .at-risk-filter:hover,
.ar-search-row .at-risk-filter.active {
  background: var(--red);
  color: #fff;
  border-color: var(--red);
}
.ar-search-row .count-chip {
  margin-left: auto;
  font-size: 11.5px;
  color: var(--slate);
  font-weight: 600;
}

/* ── Attendance table ── */
.ar-table-scroll {
  overflow-x: auto;
  max-height: 65vh;
  overflow-y: auto;
}
.ar-table {
  border-collapse: collapse;
  width: 100%;
  min-width: 700px;
  font-size: 12px;
}
.ar-table thead {
  position: sticky;
  top: 0;
  z-index: 5;
}
.ar-table thead tr:first-child th {
  background: var(--navy);
  padding: 11px 7px;
  text-align: center;
  color: rgba(255,255,255,.55);
  font-size: 10px;
  font-weight: 700;
  white-space: nowrap;
  min-width: 40px;
}
.ar-table thead tr:first-child th.sticky-col {
  text-align: left;
  padding: 11px 18px;
  min-width: 180px;
  position: sticky;
  left: 0;
  z-index: 6;
  background: var(--navy);
}
.ar-table thead tr:first-child th.day-hol {
  background: rgba(251,191,36,.18);
  color: #fbbf24;
}
.ar-table thead tr:first-child th .day-num {
  font-size: 14px;
  font-weight: 800;
  color: #fff;
  display: block;
  line-height: 1.1;
}
.ar-table thead tr:first-child th.day-hol .day-num { color: #fbbf24; }
.ar-table thead tr:first-child th .day-name {
  font-size: 9px;
  opacity: .5;
  display: block;
}
.ar-table thead tr:first-child th .hol-label {
  font-size: 8px;
  color: #fbbf24;
  display: block;
  margin-top: 2px;
  opacity: .8;
}

/* summary cols */
.ar-table thead tr:first-child th.sum-col {
  min-width: 44px;
  background: #0f2440;
}

.ar-table tbody tr { border-bottom: 1px solid var(--border); }
.ar-table tbody tr:hover { background: #f8faff !important; }
.ar-table tbody tr.at-risk { background: #fff8f8 !important; }
.ar-table tbody tr.at-risk:hover { background: #fff0f0 !important; }

.ar-table tbody td {
  padding: 7px 4px;
  text-align: center;
  vertical-align: middle;
  font-size: 12px;
}
.ar-table tbody td.sticky-col{
    text-align:left;
    padding:10px 18px;
    position:sticky;
    left:0;
    z-index:4;
    white-space:nowrap;
    border-right:1px solid var(--border);
    background:inherit;
}
.student-meta { display: flex; align-items: center; gap: 9px; }
.student-avatar {
  width: 28px; height: 28px;
  border-radius: 7px;
  background: var(--navy);
  color: var(--gold);
  display: flex; align-items: center; justify-content: center;
  font-size: 9px; font-weight: 800;
  flex-shrink: 0;
}
.student-name { font-weight: 700; color: var(--navy); font-size: 13px; }
.student-num  { font-size: 10px; color: var(--slate); }

/* status cells */
.cell-P { background: #d1fae5; }
.cell-A { background: #fee2e2; }
.cell-L { background: #fef9c3; }
.cell-H { background: #fef3c7; }
.cell-empty { background: transparent; }
.status-badge {
  font-weight: 800;
  font-size: 11px;
  display: inline-block;
  transition: transform 0.1s;
}
.cell-P:hover .status-badge,
.cell-A:hover .status-badge,
.cell-L:hover .status-badge {
  transform: scale(1.2);
}
.status-P { color: var(--green); }
.status-A { color: var(--red); }
.status-L { color: var(--amber); }
.status-H { color: #d97706; }
.status-empty { color: #cbd5e1; }

/* summary cols in tbody */
.ar-table tbody td.sum-col {
  font-weight: 800;
  font-family: monospace;
  font-size: 12px;
}
.pct-badge {
  padding: 3px 8px;
  border-radius: 6px;
  font-weight: 800;
  font-family: monospace;
  font-size: 11.5px;
  display: inline-block;
  min-width: 42px;
  text-align: center;
}
.pct-ok   { background: #d1fae5; color: var(--green); }
.pct-warn { background: #fee2e2; color: var(--red); }
.pct-mid  { background: #fef9c3; color: var(--amber); }
.pct-na   { background: #f1f5f9; color: var(--slate); }

/* ── No data state ── */
.ar-empty {
  padding: 60px 20px;
  text-align: center;
  color: var(--slate);
}
.ar-empty .icon { font-size: 44px; margin-bottom: 14px; opacity: .5; }
.ar-empty p { font-size: 14px; font-weight: 600; margin: 0; }
.ar-empty small { font-size: 12px; }

/* ── Stream divider tab ── */
.ar-stream-label {
  padding: 6px 14px;
  border-radius: 8px;
  font-size: 10px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .8px;
  margin-right: 4px;
}
.stream-gen  { background: rgba(59,130,246,.1);  color: #2563eb; }
.stream-tech { background: rgba(5,150,105,.1);   color: var(--green); }

/* ── Loading skeleton ── */
.ar-loading {
  padding: 48px;
  text-align: center;
  color: var(--slate);
}
.ar-loading .spinner {
  width: 32px; height: 32px;
  border: 3px solid var(--border);
  border-top-color: var(--navy);
  border-radius: 50%;
  animation: spin .7s linear infinite;
  margin: 0 auto 14px;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* ── Print styles ── */
@media print {
  .admin-wrap > :not(.ar-main) { display: none !important; }
  .ar-topbar-right, .ar-filter-bar, .ar-tabs-bar { display: none !important; }
  .ar-panel { display: block !important; page-break-after: always; }
  .ar-table-scroll { max-height: none; overflow: visible; }
  .ar-table thead { position: static; }
  .ar-table tbody td.sticky-col { position: static; }
}

/* ── Responsive ── */
@media (max-width: 768px) {
  .ar-topbar, .ar-filter-bar, .ar-tabs-bar, .ar-content, .ar-stats-row {
    padding-left: 16px;
    padding-right: 16px;
  }
  .ar-topbar {
    flex-direction: column;
  }
  .ar-filter-bar {
    flex-direction: column;
    align-items: stretch;
  }
  .ar-search-row {
    flex-direction: column;
    align-items: stretch;
  }
  .ar-search-row input {
    width: 100% !important;
    min-width: unset;
  }
  .ar-class-header {
    flex-direction: column;
    align-items: flex-start;
  }
  .ar-class-summary {
    width: 100%;
    justify-content: space-around;
  }
}

/* ── Live indicator ── */
.live-indicator {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(34,197,94,0.12);
  border: 1px solid rgba(34,197,94,0.3);
  border-radius: 20px;
  padding: 4px 14px 4px 10px;
  font-size: 11px;
  font-weight: 600;
  color: #22c55e;
}
.live-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #22c55e;
  animation: pulse-dot 1.5s ease-in-out infinite;
  display: inline-block;
}
@keyframes pulse-dot {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.3; transform: scale(0.7); }
}
</style>

<div class="admin-wrap" style="display:flex;min-height:100vh;">

  @include('admin.partials.sidebar')

  <main class="ar-main">

    {{-- ── Top bar ── --}}
    <div class="ar-topbar">
      <div class="ar-topbar-left">
        <h1>📊 Attendance Report</h1>
        <p>All Classes · Monthly View · {{ \Carbon\Carbon::parse($month.'-01')->format('F Y') }}</p>
      </div>
      <div class="ar-topbar-right">
        <div class="mode-toggle" id="modeToggle">
          <button class="active" data-mode="table">📋 Table</button>
          <button data-mode="summary">📊 Summary</button>
        </div>
      </div>
    </div>

    {{-- ── Filter bar ── --}}
    <form method="GET" action="{{ url('/admin/attendance-report') }}" class="ar-filter-bar" id="filterForm">
      <div>
        <label style="display:block;font-size:10.5px;font-weight:700;color:var(--slate);text-transform:uppercase;letter-spacing:.7px;margin-bottom:5px;">Month</label>
        <input type="month" name="month" value="{{ $month }}" max="{{ now()->format('Y-m') }}">
      </div>

      <div>
        <label style="display:block;font-size:10.5px;font-weight:700;color:var(--slate);text-transform:uppercase;letter-spacing:.7px;margin-bottom:5px;">Stream</label>
        <select name="stream">
          <option value="all"   {{ $stream=='all'     ? 'selected':'' }}>All Streams</option>
          <option value="general"   {{ $stream=='general'   ? 'selected':'' }}>General Only</option>
          <option value="technical" {{ $stream=='technical' ? 'selected':'' }}>Technical Only</option>
        </select>
      </div>

      <div>
        <label style="display:block;font-size:10.5px;font-weight:700;color:var(--slate);text-transform:uppercase;letter-spacing:.7px;margin-bottom:5px;">Show Sundays</label>
        <select name="show_sundays">
          <option value="0" {{ !$showSundays ? 'selected':'' }}>Hide Sundays</option>
          <option value="1" {{ $showSundays  ? 'selected':'' }}>Show Sundays</option>
        </select>
      </div>

      <button type="submit" class="btn-view" onclick="this.innerHTML='⏳ Loading...';this.disabled=true;">
        🔍 View Report
      </button>

      <button type="button" class="btn-print" onclick="window.print()">
        🖨️ Print
      </button>

      <a href="{{ url('/admin/attendance-report/export?month='.$month.'&stream='.$stream) }}"
         class="btn-print"
         style="text-decoration:none;">
        📥 Export CSV
      </a>
    </form>

    {{-- ── Summary stat cards ── --}}
    @php
      $totalStudents  = $classSummaries->sum('total_students');
      $totalPresent   = $classSummaries->sum('total_present');
      $totalAbsent    = $classSummaries->sum('total_absent');
      $totalLate      = $classSummaries->sum('total_late');
      $totalWorkingDays = $days->count();
      $overallPct     = $totalStudents && $totalWorkingDays
                        ? round($totalPresent / ($totalStudents * $totalWorkingDays) * 100)
                        : 0;
      $atRiskCount    = $classSummaries->sum('at_risk_count');
    @endphp
    <div class="ar-stats-row">
      <div class="ar-stat-card">
        <div class="label">Total Students</div>
        <div class="value" style="color:var(--navy);">{{ $totalStudents }}</div>
        <div class="sub">across {{ $classSummaries->count() }} classes</div>
      </div>
      <div class="ar-stat-card">
        <div class="label">Avg Attendance</div>
        <div class="value" style="color:{{ $overallPct >= 75 ? 'var(--green)' : 'var(--red)' }};">{{ $overallPct }}%</div>
        <div class="sub">school-wide this month</div>
      </div>
      <div class="ar-stat-card">
        <div class="label">Total Present</div>
        <div class="value" style="color:var(--green);">{{ number_format($totalPresent) }}</div>
        <div class="sub">student-days recorded</div>
      </div>
      <div class="ar-stat-card">
        <div class="label">Total Absent</div>
        <div class="value" style="color:var(--red);">{{ number_format($totalAbsent) }}</div>
        <div class="sub">student-days absent</div>
      </div>
      <div class="ar-stat-card">
        <div class="label">Late Arrivals</div>
        <div class="value" style="color:var(--amber);">{{ number_format($totalLate) }}</div>
        <div class="sub">student-days late</div>
      </div>
      <div class="ar-stat-card">
        <div class="label">At-Risk Students</div>
        <div class="value" style="color:var(--red);">{{ $atRiskCount }}</div>
        <div class="sub">below 75% attendance</div>
      </div>
    </div>

    {{-- ── Summary mode (overview of all classes) ── --}}
    <div id="view-summary" style="display:none;padding:20px 32px 32px;">
      <div style="background:var(--card);border-radius:16px;border:1px solid var(--border);overflow-x:auto;">
        <div style="background:var(--navy);padding:14px 20px;display:grid;grid-template-columns:200px 1fr 80px 80px 80px 80px 80px 100px;gap:8px;align-items:center;min-width:800px;">
          @foreach(['Class','Teacher','Students','Present','Absent','Late','At Risk','Avg %'] as $h)
            <div style="font-size:10.5px;font-weight:700;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.7px;">{{ $h }}</div>
          @endforeach
        </div>
        @foreach($classSummaries as $i => $cs)
        @php
          $pct = $cs['total_students'] && $days->count()
                 ? round($cs['total_present'] / ($cs['total_students'] * $days->count()) * 100)
                 : 0;
        @endphp
        <div style="display:grid;grid-template-columns:200px 1fr 80px 80px 80px 80px 80px 100px;gap:8px;align-items:center;padding:14px 20px;background:{{ $i%2==0?'white':'#fafbff' }};border-bottom:1px solid var(--border);cursor:pointer;transition:background .15s;min-width:800px;"
             onclick="switchToTab('{{ $cs['class_name'] }}')"
             onmouseover="this.style.background='#f0f5ff'"
             onmouseout="this.style.background='{{ $i%2==0 ? 'white' : '#fafbff' }}'">
          <div>
            <div style="font-weight:700;color:var(--navy);font-size:13px;">{{ $cs['class_name'] }}</div>
            <span class="ar-stream-label {{ $cs['stream'] == 'technical' ? 'stream-tech' : 'stream-gen' }}">
              {{ $cs['stream'] }}
            </span>
          </div>
          <div style="font-size:12px;color:var(--slate);">{{ $cs['teacher'] ?? '—' }}</div>
          <div style="font-weight:700;color:var(--navy);">{{ $cs['total_students'] }}</div>
          <div style="font-weight:700;color:var(--green);">{{ $cs['total_present'] }}</div>
          <div style="font-weight:700;color:var(--red);">{{ $cs['total_absent'] }}</div>
          <div style="font-weight:700;color:var(--amber);">{{ $cs['total_late'] }}</div>
          <div style="font-weight:700;color:var(--red);">{{ $cs['at_risk_count'] }}</div>
          <div>
            <span class="pct-badge {{ $pct >= 90 ? 'pct-ok' : ($pct >= 75 ? 'pct-mid' : 'pct-warn') }}">
              {{ $pct }}%
            </span>
          </div>
        </div>
        @endforeach
      </div>
    </div>

    {{-- ── Tabs (one per class) ── --}}
    <div class="ar-tabs-bar" id="tabsBar">
      @foreach($allClasses as $idx => $cls)
      @php
        $cs = $classSummaries->firstWhere('class_name', $cls);
        $warnTab = $cs && $cs['at_risk_count'] > 0;
        $tabId = 'tab-' . Str::slug($cls);
      @endphp
      <button class="ar-tab-btn {{ $idx === 0 ? 'active' : '' }}"
              id="tabBtn-{{ $tabId }}"
              data-tab="{{ $tabId }}"
              onclick="switchTab('{{ $tabId }}')">
        <span class="ar-stream-label {{ Str::startsWith($cls,'Technical') ? 'stream-tech' : 'stream-gen' }}" style="padding:2px 7px;font-size:9px;">
          {{ Str::startsWith($cls,'Technical') ? 'Tech' : 'Gen' }}
        </span>
        {{ $cls }}
        @if($warnTab)
          <span class="tab-badge tab-badge-warn">{{ $cs['at_risk_count'] }}</span>
        @else
          <span class="tab-badge tab-badge-ok">✓</span>
        @endif
      </button>
      @endforeach
    </div>

    {{-- ── Content panels ── --}}
    <div class="ar-content" id="tabContent">
      @foreach($allClasses as $idx => $cls)
      @php
        $students   = $allStudents[$cls] ?? [];
        $classRecs  = $records->where('class_name', $cls);
        $cs         = $classSummaries->firstWhere('class_name', $cls) ?? [];
        $tabId      = 'tab-' . Str::slug($cls);
        $isFirst    = $idx === 0;
        $pctOverall = ($cs['total_students'] ?? 0) && $days->count()
                      ? round(($cs['total_present'] ?? 0) / (($cs['total_students'] ?? 1) * $days->count()) * 100)
                      : 0;
      @endphp

      <div class="ar-panel {{ $isFirst ? 'active' : '' }}" id="panel-{{ $tabId }}">

        {{-- class header --}}
        <div class="ar-class-header">
          <div>
            <h2>{{ $cls }}</h2>
            <p>
              <span class="ar-stream-label {{ Str::startsWith($cls,'Technical') ? 'stream-tech' : 'stream-gen' }}" style="padding:2px 8px;">
                {{ Str::startsWith($cls,'Technical') ? 'Technical Stream' : 'General Stream' }}
              </span>
              &nbsp;·&nbsp; {{ count($students) }} Students
              &nbsp;·&nbsp; {{ \Carbon\Carbon::parse($month.'-01')->format('F Y') }}
              &nbsp;·&nbsp; {{ $days->count() }} Working Days
            </p>
          </div>
          <div class="ar-class-summary" style="color:white;">
            <div class="ar-cs-item">
              <div class="cv" style="color:#4ade80;">{{ $cs['total_present'] ?? 0 }}</div>
              <div class="cl">Present</div>
            </div>
            <div class="ar-cs-item">
              <div class="cv" style="color:#f87171;">{{ $cs['total_absent'] ?? 0 }}</div>
              <div class="cl">Absent</div>
            </div>
            <div class="ar-cs-item">
              <div class="cv" style="color:#fbbf24;">{{ $cs['total_late'] ?? 0 }}</div>
              <div class="cl">Late</div>
            </div>
            <div class="ar-cs-item">
              <div class="cv" style="color:{{ $pctOverall >= 75 ? '#4ade80' : '#f87171' }};">{{ $pctOverall }}%</div>
              <div class="cl">Avg</div>
            </div>
            <div class="ar-cs-item">
              <div class="cv" style="color:#f87171;">{{ $cs['at_risk_count'] ?? 0 }}</div>
              <div class="cl">At Risk</div>
            </div>
          </div>
        </div>

        {{-- search + filter row --}}
        <div class="ar-search-row">
          <input type="text" placeholder="🔍 Search student..." data-tab="{{ $tabId }}" oninput="filterStudents('{{ $tabId }}', this.value)">
          <button type="button" class="at-risk-filter" data-tab="{{ $tabId }}" onclick="toggleRiskFilter('{{ $tabId }}')">
            ⚠️ At Risk Only
          </button>
          <span class="count-chip" id="countChip-{{ $tabId }}">
            Showing {{ count($students) }} of {{ count($students) }} students
          </span>
        </div>

        @if(count($students) === 0)
          <div class="ar-empty">
            <div class="icon">📭</div>
            <p>No students found in {{ $cls }}</p>
            <small>Check your student records.</small>
          </div>
        @else
        <div class="ar-table-scroll">
          <table class="ar-table" data-tab="{{ $tabId }}">
            <thead>
              <tr>
                <th class="sticky-col" style="text-align:left;">STUDENT</th>
                @foreach($days as $day)
                @php
                  $dt      = \Carbon\Carbon::parse($day);
                  $isSun   = $dt->isSunday();
                  $isHol   = $classRecs->where('date', $day)->where('is_holiday', true)->count() > 0;
                  $dayClass = ($isSun || $isHol) ? 'day-hol' : '';
                @endphp
                <th class="{{ $dayClass }}">
                  <span class="day-num">{{ $dt->format('d') }}</span>
                  <span class="day-name">{{ $dt->format('D') }}</span>
                  @if($isHol)<span class="hol-label">HOL</span>@endif
                  @if($isSun && !$isHol)<span class="hol-label" style="color:rgba(251,191,36,.6)">SUN</span>@endif
                </th>
                @endforeach
                <th class="sum-col" style="color:rgba(255,255,255,.7)">P</th>
                <th class="sum-col" style="color:rgba(255,255,255,.7)">A</th>
                <th class="sum-col" style="color:rgba(255,255,255,.7)">L</th>
                <th class="sum-col" style="min-width:64px;color:rgba(255,255,255,.7)">%</th>
              </tr>
            </thead>
            <tbody id="tbody-{{ $tabId }}">
              @foreach($students as $si => $student)
              @php
                $sName    = $student['name'];
                $sRecs    = $classRecs->where('student_name', $sName);
                $workDays = $days->filter(function ($d) use ($classRecs){
                              $dt2 = \Carbon\Carbon::parse($d);
                              if ($dt2->isSunday()) return false;
                              return !$classRecs->where('date',$d)->where('is_holiday',true)->count();
                            });
                $p  = $sRecs->where('status','P')->count();
                $a  = $sRecs->where('status','A')->count();
                $l  = $sRecs->where('status','L')->count();
                $wd = $workDays->count();
                $pct = ($p + $a + $l) > 0 ? round(($p / max($wd, 1)) * 100) : null;
                $atRisk = $pct !== null && $pct < 75 && $wd > 0 && ($p + $a + $l) > 0;
              @endphp
              <tr class="{{ $atRisk ? 'at-risk' : '' }}"
                  style="background:{{ $si%2===0?'white':'#fafbff' }}"
                  data-name="{{ strtolower($sName) }}"
                  data-risk="{{ $atRisk ? '1' : '0' }}">

                {{-- sticky name column --}}
                <td class="sticky-col" style="background:{{ $si%2===0?'white':'#fafbff' }}">
                  <div class="student-meta">
                    <div class="student-avatar">
                      {{ mb_strtoupper(mb_substr($sName,0,1)).mb_strtoupper(mb_substr(explode(' ',$sName)[1] ?? $sName,0,1)) }}
                    </div>
                    <div>
                      <div class="student-name">{{ $sName }}</div>
                      <div class="student-num">#{{ $si+1 }}{{ $atRisk ? ' ⚠️' : '' }}</div>
                    </div>
                  </div>
                </td>

                {{-- day cells --}}
                @foreach($days as $day)
                @php
                  $dt2   = \Carbon\Carbon::parse($day);
                  $rec   = $sRecs->where('date', $day)->first();
                  $s     = $rec?->status;
                  $hol   = $rec?->is_holiday || ($classRecs->where('date',$day)->where('is_holiday',true)->count() > 0);
                  $sun   = $dt2->isSunday();
                  if ($hol || $sun) {
                    $cellClass  = 'cell-H';
                    $label      = $sun && !$hol ? 'Su' : 'H';
                    $lblClass   = 'status-H';
                  } elseif ($s === 'P') {
                    $cellClass = 'cell-P'; $label = 'P'; $lblClass = 'status-P';
                  } elseif ($s === 'A') {
                    $cellClass = 'cell-A'; $label = 'A'; $lblClass = 'status-A';
                  } elseif ($s === 'L') {
                    $cellClass = 'cell-L'; $label = 'L'; $lblClass = 'status-L';
                  } else {
                    $cellClass = 'cell-empty'; $label = '–'; $lblClass = 'status-empty';
                  }
                @endphp
                <td class="{{ $cellClass }}">
                  <span class="status-badge {{ $lblClass }}">{{ $label }}</span>
                </td>
                @endforeach

                {{-- summary cols --}}
                <td class="sum-col" style="color:var(--green);">{{ $p }}</td>
                <td class="sum-col" style="color:var(--red);">{{ $a }}</td>
                <td class="sum-col" style="color:var(--amber);">{{ $l }}</td>
                <td class="sum-col">
                  @if($pct !== null && ($p+$a+$l) > 0)
                    <span class="pct-badge {{ $pct >= 90 ? 'pct-ok' : ($pct >= 75 ? 'pct-mid' : 'pct-warn') }}">
                      {{ $pct }}%
                    </span>
                  @else
                    <span class="pct-badge pct-na">—</span>
                  @endif
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @endif

      </div>{{-- end panel --}}
      @endforeach
    </div>{{-- end ar-content --}}

  </main>{{-- end ar-main --}}
</div>{{-- end admin-wrap --}}

{{-- ══════════════════════════════════════════════════════════
     JAVASCRIPT — Clean, organized, and functional
══════════════════════════════════════════════════════════ --}}
<script>
(function() {
    'use strict';

    // ── DOM Ready ──────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        initializeApp();
    });

    // ── Main Initialization ─────────────────────────────────────
    function initializeApp() {
        initializeTabs();
        initializeModeToggle();
        initializeSearchFilters();
        initializeSummaryClick();

        console.log('✅ Attendance Report initialized successfully');
        console.log('📊 Found ' + document.querySelectorAll('.ar-tab-btn').length + ' tabs');
        console.log('📊 Found ' + document.querySelectorAll('.ar-panel').length + ' panels');
    }

    // ── Tab System ──────────────────────────────────────────────
    function initializeTabs() {
        const tabButtons = document.querySelectorAll('.ar-tab-btn');
        const tabPanels = document.querySelectorAll('.ar-panel');

        if (!tabButtons.length || !tabPanels.length) {
            console.warn('No tabs or panels found');
            return;
        }

        // Ensure first tab is active if none are active
        const hasActiveTab = document.querySelector('.ar-tab-btn.active');
        if (!hasActiveTab && tabButtons.length > 0) {
            switchTab(tabButtons[0].dataset.tab);
        }

        // Add click event listeners to all tab buttons
        tabButtons.forEach(function(button) {
            // Remove any existing event listeners to prevent duplicates
            button.removeEventListener('click', handleTabClick);
            button.addEventListener('click', handleTabClick);
        });
    }

    function handleTabClick(event) {
        const button = event.currentTarget;
        const tabId = button.dataset.tab || button.id.replace('tabBtn-', '');
        switchTab(tabId);
    }

    // ── Global tab switching function ───────────────────────────
    window.switchTab = function(tabId) {
        console.log('🔄 Switching to tab:', tabId);

        // Remove active state from all tabs and panels
        document.querySelectorAll('.ar-tab-btn').forEach(function(btn) {
            btn.classList.remove('active');
        });
        document.querySelectorAll('.ar-panel').forEach(function(panel) {
            panel.classList.remove('active');
        });

        // Activate the clicked tab
        const tabButton = document.getElementById('tabBtn-' + tabId);
        if (tabButton) {
            tabButton.classList.add('active');
            console.log('✅ Tab activated:', tabId);
        } else {
            console.warn('⚠️ Tab button not found:', 'tabBtn-' + tabId);
            // Try fallback: find by data-tab attribute
            const fallbackBtn = document.querySelector('.ar-tab-btn[data-tab="' + tabId + '"]');
            if (fallbackBtn) {
                fallbackBtn.classList.add('active');
                console.log('✅ Tab activated via fallback:', tabId);
            }
        }

        // Activate corresponding panel
        const panel = document.getElementById('panel-' + tabId);
        if (panel) {
            panel.classList.add('active');
            console.log('✅ Panel activated:', 'panel-' + tabId);
        } else {
            console.warn('⚠️ Panel not found:', 'panel-' + tabId);
        }

        // Update count chips
        updateCountChip(tabId);
    };

    // ── Mode Toggle ─────────────────────────────────────────────
    function initializeModeToggle() {
        const toggleButtons = document.querySelectorAll('.mode-toggle button');
        const tableView = document.getElementById('tabContent');
        const tabsBar = document.getElementById('tabsBar');
        const summaryView = document.getElementById('view-summary');

        if (!toggleButtons.length) return;

        toggleButtons.forEach(function(button) {
            button.removeEventListener('click', handleModeToggle);
            button.addEventListener('click', handleModeToggle);
        });

        // Set initial mode
        const activeMode = document.querySelector('.mode-toggle button.active');
        if (activeMode) {
            setMode(activeMode.dataset.mode || 'table');
        }
    }

    function handleModeToggle(event) {
        const button = event.currentTarget;
        const mode = button.dataset.mode || 'table';
        setMode(mode);
    }

    function setMode(mode) {
        const tableView = document.getElementById('tabContent');
        const tabsBar = document.getElementById('tabsBar');
        const summaryView = document.getElementById('view-summary');
        const modeButtons = document.querySelectorAll('.mode-toggle button');

        // Update button states
        modeButtons.forEach(function(btn) {
            btn.classList.toggle('active', btn.dataset.mode === mode);
        });

        // Show/hide views
        if (mode === 'table') {
            if (tableView) tableView.style.display = '';
            if (tabsBar) tabsBar.style.display = '';
            if (summaryView) summaryView.style.display = 'none';
        } else {
            if (tableView) tableView.style.display = 'none';
            if (tabsBar) tabsBar.style.display = 'none';
            if (summaryView) summaryView.style.display = '';
        }
    }

    // ── Search & Filter System ──────────────────────────────────
    function initializeSearchFilters() {
        // Search inputs - already have inline oninput handlers
        // Risk filter buttons - already have inline onclick handlers
        console.log('🔍 Search filters initialized');
    }

    // ── Global filter functions ─────────────────────────────────
    window.filterStudents = function(tabId, query) {
        const tbody = document.getElementById('tbody-' + tabId);
        if (!tbody) {
            console.warn('Tbody not found for tab:', tabId);
            return;
        }

        const rows = tbody.querySelectorAll('tr');
        const q = query ? query.toLowerCase().trim() : '';
        const riskBtn = document.querySelector('.at-risk-filter[data-tab="' + tabId + '"]');
        const riskOnly = riskBtn ? riskBtn.classList.contains('active') : false;

        let visible = 0;
        rows.forEach(function(row) {
            const name = row.dataset.name || '';
            const risk = row.dataset.risk === '1';
            const nameMatch = !q || name.includes(q);
            const riskMatch = !riskOnly || risk;
            const show = nameMatch && riskMatch;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        // Update count chip
        updateCountChip(tabId);
    };

    window.toggleRiskFilter = function(tabId) {
        const button = document.querySelector('.at-risk-filter[data-tab="' + tabId + '"]');
        if (button) {
            button.classList.toggle('active');
            console.log('🔄 Risk filter toggled:', tabId, button.classList.contains('active'));
        }

        const searchRow = document.querySelector('.ar-search-row input[data-tab="' + tabId + '"]');
        const searchInput = searchRow ? searchRow : document.querySelector('.ar-search-row input');
        filterStudents(tabId, searchInput ? searchInput.value : '');
    };

    function updateCountChip(tabId) {
        const tbody = document.getElementById('tbody-' + tabId);
        if (!tbody) return;

        const rows = tbody.querySelectorAll('tr');
        let visible = 0;
        rows.forEach(function(row) {
            if (row.style.display !== 'none') visible++;
        });

        const chip = document.getElementById('countChip-' + tabId);
        if (chip) {
            chip.textContent = 'Showing ' + visible + ' of ' + rows.length + ' students';
        }
    }

    // ── Summary Click to Tab ────────────────────────────────────
    function initializeSummaryClick() {
        // The onclick attribute in the HTML handles this
    }

    // ── Global function for summary clicks ─────────────────────
    window.switchToTab = function(className) {
        console.log('🔄 Switching to class tab:', className);

        // Switch to table mode
        setMode('table');

        // Generate tab ID from class name
        var tabId = 'tab-' + className
            .toLowerCase()
            .trim()
            .replace(/\s+/g, '-')
            .replace(/[^\w-]/g, '');

        // Switch to the tab
        switchTab(tabId);

        // Scroll to tabs bar
        var tabsBar = document.getElementById('tabsBar');
        if (tabsBar) {
            tabsBar.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    // ── Keyboard Shortcuts ──────────────────────────────────────
    document.addEventListener('keydown', function(e) {
        // Escape: Reset filters
        if (e.key === 'Escape') {
            document.querySelectorAll('.ar-search-row input[type="text"]').forEach(function(input) {
                input.value = '';
                filterStudents(input.dataset.tab, '');
            });

            document.querySelectorAll('.at-risk-filter.active').forEach(function(button) {
                button.classList.remove('active');
                const tabId = button.dataset.tab;
                if (tabId) {
                    filterStudents(tabId, '');
                }
            });
        }

        // Ctrl+1-9: Switch tabs
        if (e.ctrlKey && e.key >= '1' && e.key <= '9') {
            var tabs = document.querySelectorAll('.ar-tab-btn');
            var idx = parseInt(e.key) - 1;
            if (tabs[idx]) {
                tabs[idx].click();
                e.preventDefault();
            }
        }
    });

    // ── Debug Helper (accessible from console) ─────────────────
    window.debugTabs = function() {
        console.log('=== Tab Debug Info ===');
        console.log('Tab buttons:', document.querySelectorAll('.ar-tab-btn').length);
        console.log('Tab panels:', document.querySelectorAll('.ar-panel').length);

        document.querySelectorAll('.ar-tab-btn').forEach(function(btn) {
            var tabId = btn.dataset.tab || btn.id.replace('tabBtn-', '');
            var panel = document.getElementById('panel-' + tabId);
            console.log('Button:', btn.id, 'Active:', btn.classList.contains('active'));
            console.log('  Panel exists:', !!panel, 'Active:', panel ? panel.classList.contains('active') : false);
            if (panel) {
                console.log('  Panel students:', panel.querySelectorAll('tbody tr').length);
            }
        });
    };

    // ── Auto-select first tab after load ────────────────────────
    setTimeout(function() {
        const firstTab = document.querySelector('.ar-tab-btn');
        if (firstTab && !firstTab.classList.contains('active')) {
            const tabId = firstTab.dataset.tab;
            if (tabId) {
                switchTab(tabId);
            }
        }
    }, 100);

})();
</script>

@endsection
