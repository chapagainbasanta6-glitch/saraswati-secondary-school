@extends('admin.layout')

@section('title', 'Result Publish Scheduler')

@section('content')
<div style="max-width:1100px; margin:auto; padding:24px 16px; font-family:Arial,sans-serif;">

    {{-- Header --}}
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
        <div>
            <h1 style="font-size:22px; font-weight:700; color:#1e293b; margin:0;">📅 Result Publish Scheduler</h1>
            <p style="color:#64748b; margin:4px 0 0; font-size:14px;">Schedule, publish, or stop results per class & stream</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" style="background:#f1f5f9; color:#334155; padding:8px 18px; border-radius:6px; text-decoration:none; font-size:14px; border:1px solid #cbd5e1;">← Back to Dashboard</a>
    </div>

    {{-- Flash message --}}
    @if(session('schedule_success'))
        <div style="background:#dcfce7; border:1px solid #86efac; color:#166534; padding:12px 16px; border-radius:8px; margin-bottom:20px; font-size:14px;">
            ✅ {{ session('schedule_success') }}
        </div>
    @endif

    @foreach($config as $stream => $classes)
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; margin-bottom:32px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,.06);">

        {{-- Stream Header --}}
        <div style="background:{{ $stream === 'technical' ? '#1e3a5f' : '#2d5a27' }}; padding:16px 24px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
            <h2 style="color:#fff; margin:0; font-size:16px; text-transform:uppercase; letter-spacing:1px;">
                {{ ucfirst($stream) }} Stream
            </h2>

            {{-- Apply to all --}}
            <form method="POST" action="{{ route('admin.result.schedule.applyAll') }}" style="display:flex; gap:8px; align-items:center;">
                @csrf
                <input type="hidden" name="stream" value="{{ $stream }}">
                <label style="color:#cbd5e1; font-size:12px; white-space:nowrap;">Apply date to all:</label>
                <input type="date" name="publish_on" required
                    style="padding:6px 10px; border-radius:6px; border:none; font-size:13px; cursor:pointer;"
                    min="{{ date('Y-m-d') }}">
                <button type="submit"
                    style="background:#f59e0b; color:#fff; border:none; padding:7px 14px; border-radius:6px; cursor:pointer; font-size:13px; font-weight:600; white-space:nowrap;">
                    Apply to All
                </button>
            </form>
        </div>

        {{-- Class rows --}}
        <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-size:14px;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:2px solid #e2e8f0;">
                    <th style="padding:12px 16px; text-align:left; color:#475569; font-weight:600; width:130px;">Class</th>
                    <th style="padding:12px 16px; text-align:center; color:#475569; font-weight:600;">Status</th>
                    <th style="padding:12px 16px; text-align:center; color:#475569; font-weight:600;">Upload Progress</th>
                    <th style="padding:12px 16px; text-align:center; color:#475569; font-weight:600; width:200px;">Schedule Date</th>
                    <th style="padding:12px 16px; text-align:center; color:#475569; font-weight:600;">Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($classes as $class => $cfg)
                @php
                    $key      = $stream . '_' . $class;
                    $schedule = $schedules[$key] ?? null;
                    $prog     = $progress[$key] ?? ['uploaded' => 0, 'total' => count($cfg['subjects'])];
                    $pct      = $prog['total'] > 0 ? round(($prog['uploaded'] / $prog['total']) * 100) : 0;
                    $isLive   = $schedule && $schedule->executed && !$schedule->stopped;
                    $isStopped= $schedule && $schedule->stopped;
                    $isScheduled = $schedule && !$schedule->executed && !$schedule->stopped && $schedule->publish_on;
                    $isDue    = $isScheduled && \Carbon\Carbon::parse($schedule->publish_on)->isToday();
                @endphp
                <tr style="border-bottom:1px solid #f1f5f9; {{ $loop->even ? 'background:#fafafa;' : '' }}">

                    {{-- Class name --}}
                    <td style="padding:14px 16px; font-weight:600; color:#1e293b;">
                        Class {{ $class }}
                    </td>

                    {{-- Status badge --}}
                    <td style="padding:14px 16px; text-align:center;">
                        @if($isLive)
                            <span style="background:#dcfce7; color:#166534; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600;">✅ Live</span>
                        @elseif($isStopped)
                            <span style="background:#fee2e2; color:#991b1b; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600;">🚫 Stopped</span>
                        @elseif($isScheduled)
                            <span style="background:#fef9c3; color:#854d0e; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600;">
                                {{ $isDue ? '🚀 Due Today' : '📅 Scheduled' }}
                            </span>
                        @else
                            <span style="background:#f1f5f9; color:#64748b; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600;">⬜ Not Set</span>
                        @endif
                    </td>

                    {{-- Upload progress --}}
                    <td style="padding:14px 16px; text-align:center;">
                        <div style="font-size:12px; color:#64748b; margin-bottom:4px;">{{ $prog['uploaded'] }}/{{ $prog['total'] }} subjects</div>
                        <div style="background:#e2e8f0; border-radius:10px; height:8px; width:120px; margin:auto;">
                            <div style="background:{{ $pct == 100 ? '#22c55e' : ($pct > 0 ? '#f59e0b' : '#cbd5e1') }}; width:{{ $pct }}%; height:8px; border-radius:10px; transition:width .3s;"></div>
                        </div>
                        @if($pct < 100)
                            <div style="font-size:11px; color:#f59e0b; margin-top:3px;">⚠ {{ $prog['total'] - $prog['uploaded'] }} remaining</div>
                        @endif
                    </td>

                    {{-- Schedule date picker --}}
                    <td style="padding:14px 16px; text-align:center;">
                        <form method="POST" action="{{ route('admin.result.schedule.set') }}" style="display:flex; gap:6px; align-items:center; justify-content:center;">
                            @csrf
                            <input type="hidden" name="stream" value="{{ $stream }}">
                            <input type="hidden" name="class"  value="{{ $class }}">
                            <input type="date" name="publish_on"
                                value="{{ $schedule?->publish_on?->format('Y-m-d') ?? '' }}"
                                min="{{ date('Y-m-d') }}"
                                style="padding:6px 8px; border:1px solid #cbd5e1; border-radius:6px; font-size:13px; color:#334155; cursor:pointer;"
                                {{ $isLive ? 'disabled' : '' }}>
                            @if(!$isLive)
                            <button type="submit"
                                style="background:#3b82f6; color:#fff; border:none; padding:6px 12px; border-radius:6px; cursor:pointer; font-size:12px; font-weight:600; white-space:nowrap;">
                                📅 Set
                            </button>
                            @endif
                        </form>
                        @if($isScheduled)
                            <div style="font-size:11px; color:#64748b; margin-top:4px;">
                                Scheduled: {{ \Carbon\Carbon::parse($schedule->publish_on)->format('d M Y') }}
                            </div>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td style="padding:14px 16px; text-align:center;">
                        <div style="display:flex; gap:6px; justify-content:center; flex-wrap:wrap;">

                            {{-- Publish Now --}}
                            @if(!$isLive)
                            <form method="POST" action="{{ route('admin.result.schedule.publishNow', [$stream, $class]) }}"
                                onsubmit="return confirm('Publish Class {{ $class }} results NOW? Students will see them immediately.')">
                                @csrf
                                <button type="submit"
                                    style="background:#22c55e; color:#fff; border:none; padding:7px 13px; border-radius:6px; cursor:pointer; font-size:12px; font-weight:600; white-space:nowrap;">
                                    🚀 Publish Now
                                </button>
                            </form>
                            @endif

                            {{-- Stop / Hide --}}
                            @if($isLive)
                            <form method="POST" action="{{ route('admin.result.stop', [$stream, $class]) }}"
                                onsubmit="return confirm('Hide Class {{ $class }} results from students?')">
                                @csrf
                                <button type="submit"
                                    style="background:#ef4444; color:#fff; border:none; padding:7px 13px; border-radius:6px; cursor:pointer; font-size:12px; font-weight:600; white-space:nowrap;">
                                    🚫 Stop
                                </button>
                            </form>
                            @endif

                            {{-- Re-publish if stopped --}}
                            @if($isStopped)
                            <form method="POST" action="{{ route('admin.result.schedule.publishNow', [$stream, $class]) }}"
                                onsubmit="return confirm('Re-publish Class {{ $class }} results?')">
                                @csrf
                                <button type="submit"
                                    style="background:#8b5cf6; color:#fff; border:none; padding:7px 13px; border-radius:6px; cursor:pointer; font-size:12px; font-weight:600; white-space:nowrap;">
                                    ♻ Re-publish
                                </button>
                            </form>
                            @endif

                            {{-- Clear schedule --}}
                            @if($isScheduled)
                            <form method="POST" action="{{ route('admin.result.clearSchedule', [$stream, $class]) }}"
                                onsubmit="return confirm('Clear the schedule for Class {{ $class }}?')">
                                @csrf
                                <button type="submit"
                                    style="background:#94a3b8; color:#fff; border:none; padding:7px 13px; border-radius:6px; cursor:pointer; font-size:12px; font-weight:600; white-space:nowrap;">
                                    🗑 Clear
                                </button>
                            </form>
                            @endif

                        </div>
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>
    @endforeach

    {{-- Legend --}}
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px 20px; font-size:13px; color:#64748b;">
        <strong style="color:#334155;">Legend:</strong>
        <span style="margin-left:16px;">✅ Live — students can see results</span>
        <span style="margin-left:16px;">📅 Scheduled — will auto-publish on date</span>
        <span style="margin-left:16px;">🚀 Due Today — will publish when command runs</span>
        <span style="margin-left:16px;">🚫 Stopped — hidden from students</span>
        <span style="margin-left:16px;">⬜ Not Set — no schedule</span>
    </div>

    {{-- Auto-publish note --}}
    <div style="margin-top:16px; background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:14px 18px; font-size:13px; color:#1e40af;">
        <strong>⚙ Auto-publish:</strong> Add this to your server cron to auto-publish on scheduled dates:<br>
        <code style="background:#dbeafe; padding:4px 8px; border-radius:4px; font-size:12px; display:inline-block; margin-top:6px;">
            * * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
        </code>
    </div>

</div>
@endsection
