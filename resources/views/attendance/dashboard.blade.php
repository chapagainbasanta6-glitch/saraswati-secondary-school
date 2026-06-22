<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SIMS Core — Attendance Logging Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; color: #1e293b; padding: 30px; margin: 0; }
        .wrapper { max-width: 900px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .header-bar { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 25px; }
        .controls-row { display: flex; gap: 15px; margin-bottom: 25px; background: #f1f5f9; padding: 15px; border-radius: 8px; }
        .select-input { padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; font-weight: 500; }
        .student-row { display: flex; justify-content: space-between; align-items: center; padding: 14px; border-bottom: 1px solid #f1f5f9; }
        .status-options label { margin-left: 15px; font-weight: 600; cursor: pointer; padding: 6px 12px; border-radius: 4px; }
        .btn-commit { background: #059669; color: #fff; padding: 12px 28px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer; transition: background 0.2s; }
        .btn-commit:hover { background: #047857; }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="header-bar">
        <div>
            <h2 style="margin: 0;">Saraswati Secondary School</h2>
            <p style="color: #64748b; margin: 4px 0 0 0;">Teacher Portal Context: <strong>{{ $teacher->name }}</strong> ({{ $teacher->stream }} Stream)</p>
        </div>
        <a href="{{ route('attendance.logout') }}" style="color: #dc2626; font-weight: 600; text-decoration: none;">Secure Sign Out</a>
    </div>

    @if(session('status'))
        <div style="background: #d1fae5; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: 500;">{{ session('status') }}</div>
    @endif

    <form method="GET" action="{{ route('attendance.dashboard') }}" class="controls-row">
        <div>
            <label style="font-weight: 600; margin-right: 5px;">Class Assignment:</label>
            <select name="class" class="select-input" onchange="this.form.submit()">
                @foreach($teacher->classes as $class)
                    <option value="{{ $class }}" {{ $selectedClass == $class ? 'selected' : '' }}>Class {{ $class }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="font-weight: 600; margin-right: 5px;">Log Date Target:</label>
            <input type="date" name="date" class="select-input" value="{{ $date }}" onchange="this.form.submit()">
        </div>
    </form>

    @if($isHoliday)
        <div style="background: #fef3c7; color: #92400e; padding: 20px; border-radius: 8px; font-weight: 500; text-align: center;">⚠️ Core log systems offline. The selected calendar coordinate matches an active institutional holiday record.</div>
    @else
        <form method="POST" action="{{ route('attendance.store') }}">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">

            <div style="margin-bottom: 25px;">
                @forelse($students as $student)
                    <div class="student-row">
                        <span>Roll No #{{ str_pad($student->roll_no, 2, '0', STR_PAD_LEFT) }} — <strong style="font-size: 16px;">{{ $student->name }}</strong></span>

                        <div class="status-options">
                            @php $status = $existingRecords[$student->id] ?? 'P'; @endphp

                            <label style="background: {{ $status == 'P' ? '#ecfdf5; color: #047857;' : '#f8fafc;' }}">
                                <input type="radio" name="attendance[{{ $student->id }}]" value="P" {{ $status == 'P' ? 'checked' : '' }}> Present
                            </label>

                            <label style="background: {{ $status == 'A' ? '#fef2f2; color: #b91c1c;' : '#f8fafc;' }}">
                                <input type="radio" name="attendance[{{ $student->id }}]" value="A" {{ $status == 'A' ? 'checked' : '' }}> Absent
                            </label>

                            <label style="background: {{ $status == 'L' ? '#eff6ff; color: #1d4ed8;' : '#f8fafc;' }}">
                                <input type="radio" name="attendance[{{ $student->id }}]" value="L" {{ $status == 'L' ? 'checked' : '' }}> Leave
                            </label>
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 30px; color: #94a3b8;">No matching student profiles found inside your designated stream assignments.</div>
                @endforelse
            </div>

            @if(count($students) > 0)
                <div style="text-align: right;">
                    <button type="submit" class="btn-commit">Submit & Sync Records</button>
                </div>
            @endif
        </form>
    @endif
</div>

<script>
    // Pure Javascript Visual Highlight Engine
    document.querySelectorAll('.status-options input').forEach(radio => {
        radio.addEventListener('change', (e) => {
            const group = e.target.closest('.status-options');
            group.querySelectorAll('label').forEach(lbl => lbl.style = 'background: #f8fafc; color: #1e293b;');

            const label = e.target.closest('label');
            if(e.target.value === 'P') label.style = 'background: #ecfdf5; color: #047857;';
            if(e.target.value === 'A') label.style = 'background: #fef2f2; color: #b91c1c;';
            if(e.target.value === 'L') label.style = 'background: #eff6ff; color: #1d4ed8;';
        });
    });
</script>
</body>
</html>
