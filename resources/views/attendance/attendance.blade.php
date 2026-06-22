<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIMS — Class Attendance Roster</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --navy: #0f1f3d; --navy-mid: #1a3260; --teal: #0ea5b0; --teal-light: #e0f7f9;
    --border: #e4e8ef; --text: #1e293b; --text-muted: #64748b; --slate-light: #f7f8fb;
    --success: #10b981; --success-bg: #ecfdf5;
    --danger: #f43f5e;  --danger-bg: #fff1f3;
    --amber: #f59e0b;   --amber-bg: #fffbeb;
    --radius: 10px; --radius-sm: 6px;
  }
  body { font-family: 'Inter', system-ui, sans-serif; background: var(--slate-light); color: var(--text); min-height: 100vh; font-size: 14px; line-height: 1.5; }

  /* Topbar */
  .topbar { background: var(--navy); padding: 0 2rem; height: 58px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 100; }
  .topbar-brand { display: flex; align-items: center; gap: 10px; color: #fff; font-size: 15px; font-weight: 700; }
  .brand-icon { width: 32px; height: 32px; background: var(--teal); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: #fff; }
  .topbar-right { display: flex; align-items: center; gap: 16px; }
  .topbar-user { color: #94a3b8; font-size: 13px; }
  .topbar-user strong { color: #fff; }
  .btn-logout { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); color: #fff; border-radius: var(--radius-sm); padding: 6px 14px; font-size: 13px; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 6px; text-decoration: none; transition: background 0.15s; }
  .btn-logout:hover { background: rgba(255,255,255,0.15); }
  .btn-logout i { color: #f87171; }

  .page { max-width: 1100px; margin: 0 auto; padding: 2rem 1.5rem 4rem; }

  /* Alert */
  .alert { display: flex; align-items: center; gap: 10px; background: var(--success-bg); border: 1px solid #a7f3d0; color: #065f46; border-radius: var(--radius); padding: 12px 16px; margin-bottom: 1.5rem; font-size: 13px; font-weight: 500; }

  /* Filter Bar */
  .filter-bar { background: #fff; border: 1px solid var(--border); border-radius: 12px; padding: 1.25rem 1.5rem; display: flex; gap: 1rem; align-items: flex-end; margin-bottom: 1.5rem; flex-wrap: wrap; }
  .filter-group { display: flex; flex-direction: column; gap: 5px; flex: 1; min-width: 180px; }
  .filter-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; color: var(--text-muted); display: flex; align-items: center; gap: 5px; }
  .filter-label i { color: var(--teal); font-size: 12px; }
  .filter-bar select, .filter-bar input[type="date"] { border: 1.5px solid var(--border); border-radius: var(--radius-sm); padding: 9px 12px; font-size: 14px; font-weight: 500; color: var(--text); background: #fff; width: 100%; outline: none; transition: border-color 0.15s; font-family: 'Inter', sans-serif; }
  .filter-bar select:focus, .filter-bar input[type="date"]:focus { border-color: var(--teal); }
  .btn-print { background: var(--navy); color: #fff; border: none; border-radius: var(--radius-sm); padding: 10px 20px; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; white-space: nowrap; height: 40px; transition: background 0.15s; }
  .btn-print:hover { background: var(--navy-mid); }
  .btn-print i { color: #fbbf24; }

  /* Main Card */
  .main-card { background: #fff; border: 1px solid var(--border); border-radius: 14px; overflow: hidden; }
  .card-head { padding: 1rem 1.5rem; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border); flex-wrap: wrap; gap: 10px; }
  .card-head-left h2 { font-size: 15px; font-weight: 700; color: var(--text); display: flex; align-items: center; gap: 8px; }
  .card-head-left h2 i { color: var(--teal); }
  .card-head-left p { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

  /* Holiday Toggle */
  .holiday-toggle { display: flex; align-items: center; gap: 10px; background: #fff5f5; border: 1.5px solid #fecaca; border-radius: 8px; padding: 8px 14px; cursor: pointer; transition: background 0.15s; }
  .holiday-toggle input[type="checkbox"] { display: none; }
  .toggle-track { width: 36px; height: 20px; border-radius: 10px; background: #e2e8f0; position: relative; transition: background 0.2s; flex-shrink: 0; }
  .toggle-track::after { content: ''; position: absolute; top: 2px; left: 2px; width: 16px; height: 16px; border-radius: 50%; background: #fff; transition: left 0.2s; }
  .toggle-checked .toggle-track { background: var(--danger); }
  .toggle-checked .toggle-track::after { left: 18px; }
  .holiday-label { font-size: 12px; font-weight: 600; color: #dc2626; white-space: nowrap; }

  /* Holiday Reason Box */
  .holiday-reason-wrap {
    display: none;
    padding: 14px 20px;
    background: #fff5f5;
    border-bottom: 1px solid #fecaca;
    gap: 10px;
    align-items: flex-start;
  }
  .holiday-reason-wrap.visible { display: flex; }
  .holiday-reason-icon { color: #dc2626; font-size: 18px; margin-top: 2px; flex-shrink: 0; }
  .holiday-reason-inner { flex: 1; }
  .holiday-reason-inner label { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #dc2626; margin-bottom: 6px; }
  .holiday-reason-inner input[type="text"] {
    width: 100%; border: 1.5px solid #fecaca; border-radius: var(--radius-sm);
    padding: 9px 14px; font-size: 13px; font-weight: 500;
    color: var(--text); background: #fff; outline: none;
    font-family: 'Inter', sans-serif; transition: border-color 0.15s;
  }
  .holiday-reason-inner input[type="text"]:focus { border-color: var(--danger); }
  .holiday-reason-inner input[type="text"]::placeholder { color: #f87171; font-weight: 400; }
  .holiday-reason-hint { font-size: 11px; color: #f87171; margin-top: 5px; }

  /* Table */
  .roster-table { width: 100%; border-collapse: collapse; }
  .roster-table thead tr { background: #f8fafc; border-bottom: 1px solid var(--border); }
  .roster-table th { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); padding: 10px 16px; text-align: left; }
  .roster-table th:last-child { text-align: center; }
  .roster-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background 0.1s; }
  .roster-table tbody tr:last-child { border-bottom: none; }
  .roster-table tbody tr:hover { background: #fafcff; }
  .roster-table td { padding: 14px 16px; vertical-align: middle; }

  .roll-badge { display: inline-block; font-family: 'Courier New', monospace; font-weight: 700; font-size: 13px; color: var(--navy); background: #f1f5f9; border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 5px 10px; letter-spacing: 0.5px; }
  .student-name { font-size: 14px; font-weight: 600; color: var(--text); }
  .student-phone { font-size: 12px; color: var(--text-muted); margin-top: 2px; display: flex; align-items: center; gap: 5px; }
  .student-phone i { color: #25D366; }

  /* Status Radios */
  .status-group { display: flex; gap: 6px; justify-content: center; flex-wrap: wrap; }
  .status-group input[type="radio"] { display: none; }
  .status-btn { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border: 1.5px solid var(--border); border-radius: var(--radius-sm); font-size: 12px; font-weight: 600; cursor: pointer; color: var(--text-muted); background: #f8fafc; transition: all 0.15s; user-select: none; }
  .status-btn:hover { border-color: #94a3b8; color: var(--text); }
  input[type="radio"].r-present:checked + .status-btn { background: var(--success-bg); border-color: var(--success); color: #065f46; }
  input[type="radio"].r-absent:checked  + .status-btn { background: var(--danger-bg);  border-color: var(--danger);  color: #9f1239; }
  input[type="radio"].r-late:checked    + .status-btn { background: var(--amber-bg);   border-color: var(--amber);   color: #92400e; }

  .holiday-dimmed { opacity: 0.4; pointer-events: none; user-select: none; }

  /* Footer */
  .card-foot { background: #f8fafc; border-top: 1px solid var(--border); padding: 1rem 1.5rem; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
  .foot-note { font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 6px; }
  .foot-note i { color: var(--teal); }
  .btn-save { background: var(--teal); color: #fff; border: none; border-radius: var(--radius-sm); padding: 11px 28px; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: background 0.15s; }
  .btn-save:hover { background: #0892a0; }

  /* Print */
  @media screen { .print-only { display: none !important; } }
  @media print {
    body * { visibility: hidden; }
    .print-only, .print-only * { visibility: visible; }
    .print-only { position: absolute; top: 0; left: 0; width: 100%; display: block !important; }
    .print-table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 10px; }
    .print-table th, .print-table td { border: 1px solid #000 !important; padding: 5px !important; color: #000 !important; }
    @page { size: A4 landscape; margin: 12mm; }
  }
</style>
</head>
<body>

<nav class="topbar">
  <div class="topbar-brand">
    <div class="brand-icon"><i class="fas fa-graduation-cap"></i></div>
    Saraswati SIMS
  </div>
  <div class="topbar-right">
    <span class="topbar-user"><i class="fas fa-circle-user" style="margin-right:5px"></i>Teacher: <strong>{{ Auth::user()->name }}</strong></span>
    <form action="{{ route('sims.logout') }}" method="POST" style="margin:0">
      @csrf
      <button type="submit" class="btn-logout"><i class="fas fa-right-from-bracket"></i> Sign out</button>
    </form>
  </div>
</nav>

<div class="page">

  @if(session('success'))
  <div class="alert">
    <i class="fas fa-circle-check" style="font-size:16px"></i>
    <strong>Saved —</strong> {{ session('success') }}
    <button onclick="this.parentElement.remove()" style="margin-left:auto;background:none;border:none;cursor:pointer;color:#065f46;font-size:16px">×</button>
  </div>
  @endif

  <!-- Filter Bar -->
  <div class="filter-bar">
    <form action="{{ route('sims.attendance.index') }}" method="GET" id="wsForm" style="display:contents">
      <div class="filter-group">
        <span class="filter-label"><i class="fas fa-layer-group"></i> Class</span>
        <select name="class" onchange="document.getElementById('wsForm').submit()">
          @foreach($assignedClasses as $cls)
            <option value="{{ $cls }}" {{ $currentClass == $cls ? 'selected' : '' }}>{{ $cls }}</option>
          @endforeach
        </select>
      </div>
      <div class="filter-group">
        <span class="filter-label"><i class="fas fa-calendar"></i> Date</span>
        <input type="date" name="date" value="{{ $date ?? date('Y-m-d') }}" onchange="document.getElementById('wsForm').submit()">
      </div>
    </form>
    <div style="flex-shrink:0">
      <span class="filter-label" style="margin-bottom:5px;display:block">&nbsp;</span>
      <button class="btn-print" onclick="window.print()"><i class="fas fa-print"></i> Print Monthly Ledger</button>
    </div>
  </div>

  @if(count($students) > 0)
  <form method="POST" action="{{ route('sims.attendance.store') }}">
    @csrf
    <input type="hidden" name="class" value="{{ $currentClass }}">
    <input type="hidden" name="date" value="{{ $date }}">

    <div class="main-card">

      <!-- Card Header -->
      <div class="card-head">
        <div class="card-head-left">
          <h2><i class="fas fa-users"></i> Student Roster — {{ $currentClass }}</h2>
          <p>Sorted by roll number · {{ $date }}</p>
        </div>
        <label class="holiday-toggle" id="holidayLabel">
          <input type="checkbox" name="is_holiday" value="1" id="holidayToggle" onchange="toggleHoliday(this)">
          <div class="toggle-track" id="toggleTrack"></div>
          <span class="holiday-label"><i class="fas fa-umbrella-beach" style="margin-right:5px"></i>Mark as Holiday</span>
        </label>
      </div>

      <!-- Holiday Reason (shown when toggle is on) -->
      <div class="holiday-reason-wrap" id="holidayReasonWrap">
        <div class="holiday-reason-icon"><i class="fas fa-circle-exclamation"></i></div>
        <div class="holiday-reason-inner">
          <label for="holidayReason">Holiday Reason <span style="color:#f87171;font-weight:400;text-transform:none;letter-spacing:0">(required)</span></label>
          <input type="text" name="holiday_reason" id="holidayReason" placeholder="e.g. Dashain Festival, National Holiday, School Function…" maxlength="200">
          <div class="holiday-reason-hint"><i class="fas fa-info-circle" style="margin-right:3px"></i>This reason will be stored with the holiday record.</div>
        </div>
      </div>

      <!-- Roster Table -->
      <div id="rosterWrap">
        <table class="roster-table">
          <thead>
            <tr>
              <th style="width:12%">Roll No.</th>
              <th style="width:40%">Student</th>
              <th style="width:48%;text-align:center">Attendance</th>
            </tr>
          </thead>
          <tbody>
            @foreach($students as $student)
            @php $saved = $existingAttendance[$student->id] ?? null; @endphp
            <tr>
              <td><span class="roll-badge">#{{ str_pad($student->roll_no, 2, '0', STR_PAD_LEFT) }}</span></td>
              <td>
                <div class="student-name">{{ $student->name }}</div>
                <div class="student-phone">
                  <i class="fab fa-whatsapp"></i>
                  {{ $student->parent_phone ?? 'No contact on file' }}
                </div>
              </td>
              <td>
                <div class="status-group">
                  <input type="radio" class="r-present" name="attendance[{{ $student->id }}]" id="P_{{ $student->id }}" value="P" {{ $saved === 'P' ? 'checked' : '' }}>
                  <label class="status-btn" for="P_{{ $student->id }}"><i class="fas fa-check"></i> Present</label>

                  <input type="radio" class="r-absent" name="attendance[{{ $student->id }}]" id="A_{{ $student->id }}" value="A" {{ $saved === 'A' ? 'checked' : '' }}>
                  <label class="status-btn" for="A_{{ $student->id }}"><i class="fas fa-xmark"></i> Absent</label>

                  <input type="radio" class="r-late" name="attendance[{{ $student->id }}]" id="L_{{ $student->id }}" value="L" {{ $saved === 'L' ? 'checked' : '' }}>
                  <label class="status-btn" for="L_{{ $student->id }}"><i class="fas fa-clock"></i> Late</label>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Footer -->
      <div class="card-foot">
        <span class="foot-note" id="footNote">
          <i class="fas fa-circle-info"></i>
          Unmarked students will not be recorded. Absent &amp; late entries trigger parent alerts.
        </span>
        <button type="submit" class="btn-save" id="saveBtn">
          <i class="fas fa-cloud-arrow-up"></i> Save Records
        </button>
      </div>

    </div>
  </form>
  @endif

</div>

<!-- Print Template -->
<div class="print-only">
  <div style="text-align:center;border-bottom:3px double #000;padding-bottom:12px;margin-bottom:20px">
    <h2 style="font-size:20px;text-transform:uppercase;font-weight:700;margin:0">Saraswati Secondary School</h2>
    <h4 style="font-size:13px;margin:4px 0 0;text-transform:uppercase;color:#333">Monthly Attendance Ledger</h4>
    <p style="font-size:12px;font-weight:600;margin-top:8px">Class: {{ $currentClass }} &nbsp;|&nbsp; Month: {{ date('F Y') }}</p>
  </div>
  <table class="print-table">
    <thead>
      <tr>
        <th style="width:6%">Roll</th>
        <th style="width:22%;text-align:left">Student Name</th>
        @for($d=1;$d<=31;$d++)
          <th style="width:1.8%;text-align:center;font-size:8px">{{ str_pad($d,2,'0',STR_PAD_LEFT) }}</th>
        @endfor
        <th style="width:4%;text-align:center">P</th>
        <th style="width:4%;text-align:center">A</th>
      </tr>
    </thead>
    <tbody>
      @foreach($students as $student)
      <tr>
        <td style="text-align:center;font-weight:700">#{{ str_pad($student->roll_no,2,'0',STR_PAD_LEFT) }}</td>
        <td style="font-weight:600">{{ $student->name }}</td>
        @for($d=1;$d<=31;$d++)
          <td style="text-align:center;font-family:monospace">{{ $monthlyMatrix[$student->id][$d] ?? '-' }}</td>
        @endfor
        <td style="text-align:center;font-weight:700;background:#f1f5f9">{{ $attendanceTotals[$student->id]['P'] ?? 0 }}</td>
        <td style="text-align:center;font-weight:700;background:#f1f5f9">{{ $attendanceTotals[$student->id]['A'] ?? 0 }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <div style="margin-top:70px;display:flex;justify-content:space-between;padding:0 20px">
    <div style="width:180px;text-align:center;border-top:1px solid #000;font-size:11px;font-weight:600;padding-top:4px">Class Teacher</div>
    <div style="width:180px;text-align:center;border-top:1px solid #000;font-size:11px;font-weight:600;padding-top:4px">Coordinator</div>
    <div style="width:180px;text-align:center;border-top:1px solid #000;font-size:11px;font-weight:600;padding-top:4px">Principal / Date</div>
  </div>
</div>

<script>
function toggleHoliday(cb) {
  const wrap       = document.getElementById('rosterWrap');
  const label      = document.getElementById('holidayLabel');
  const note       = document.getElementById('footNote');
  const reasonWrap = document.getElementById('holidayReasonWrap');
  const reasonInput = document.getElementById('holidayReason');

  if (cb.checked) {
    wrap.classList.add('holiday-dimmed');
    label.classList.add('toggle-checked');
    reasonWrap.classList.add('visible');
    reasonInput.focus();
    document.querySelectorAll('input[type="radio"]').forEach(r => r.checked = false);
    note.innerHTML = '<i class="fas fa-umbrella-beach" style="color:#dc2626"></i> Holiday mode — enter a reason, then save. No alerts will be sent.';
  } else {
    wrap.classList.remove('holiday-dimmed');
    label.classList.remove('toggle-checked');
    reasonWrap.classList.remove('visible');
    reasonInput.value = '';
    note.innerHTML = '<i class="fas fa-circle-info" style="color:#0ea5b0"></i> Unmarked students will not be recorded. Absent &amp; late entries trigger parent alerts.';
  }
}

// Validate reason is filled before submitting holiday
document.getElementById('saveBtn').addEventListener('click', function(e) {
  const cb = document.getElementById('holidayToggle');
  const reason = document.getElementById('holidayReason').value.trim();
  if (cb.checked && reason === '') {
    e.preventDefault();
    document.getElementById('holidayReason').focus();
    document.getElementById('holidayReason').style.borderColor = 'var(--danger)';
    document.getElementById('holidayReason').placeholder = 'Please enter a reason before saving…';
    setTimeout(() => {
      document.getElementById('holidayReason').style.borderColor = '';
      document.getElementById('holidayReason').placeholder = 'e.g. Dashain Festival, National Holiday, School Function…';
    }, 2500);
  }
});
</script>
</body>
</html>
