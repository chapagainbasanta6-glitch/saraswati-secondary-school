@extends('layouts.main')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
:root {
    --navy:#0a1628; --gold:#f0a500; --cream:#fdf8f0; --blue:#2563eb;
    --green:#06d6a0; --red:#ef476f; --slate:#64748b;
    --border:rgba(15,30,60,.09); --bg:#f1f5f9;
}
* { margin:0; padding:0; box-sizing:border-box; }
body { background:var(--bg); font-family:'Syne',sans-serif; }

/* ── reuse admin sidebar styles already in admin dashboard ── */
.page-wrap { max-width:1100px; margin:0 auto; padding:28px; }
.topbar-row {
    background:white; border-radius:18px; padding:20px 28px;
    display:flex; justify-content:space-between; align-items:center;
    box-shadow:0 2px 16px rgba(0,0,0,.05); margin-bottom:28px;
    border:1px solid var(--border);
}
.topbar-row h1 { font-size:1.5rem; font-weight:800; color:var(--navy); }
.topbar-row p  { font-size:.82rem; color:var(--slate); margin-top:2px; font-family:'DM Mono',monospace; }
.back-link {
    display:inline-flex; align-items:center; gap:6px;
    background:var(--navy); color:var(--gold); padding:9px 18px;
    border-radius:10px; font-size:.82rem; font-weight:700; text-decoration:none;
    transition:.2s;
}
.back-link:hover { opacity:.85; }

/* ── FILTER TABS ── */
.filter-tabs { display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap; }
.filter-tab {
    padding:8px 18px; border-radius:50px; font-size:.8rem; font-weight:700;
    cursor:pointer; border:2px solid var(--border); background:white;
    color:var(--slate); transition:.2s; text-decoration:none;
}
.filter-tab:hover  { border-color:var(--gold); color:var(--navy); }
.filter-tab.active { background:var(--navy); color:var(--gold); border-color:var(--navy); }

/* ── CARD TABLE ── */
.card { background:white; border-radius:18px; border:1px solid var(--border); overflow:hidden; margin-bottom:24px; }
.card-header { background:var(--navy); color:white; padding:16px 22px; display:flex; align-items:center; justify-content:space-between; }
.card-header h3 { font-size:.95rem; font-weight:700; }
.count-pill { background:var(--gold); color:var(--navy); padding:3px 12px; border-radius:50px; font-size:.8rem; font-weight:800; }

.table-wrap { overflow-x:auto; }
table { width:100%; border-collapse:collapse; min-width:700px; }
thead tr { background:#f8fafc; }
thead th {
    padding:12px 16px; font-size:.72rem; font-weight:700;
    color:var(--slate); text-transform:uppercase; letter-spacing:.6px;
    border-bottom:1px solid var(--border); text-align:left;
}
tbody tr { border-bottom:1px solid var(--border); transition:.15s; }
tbody tr:last-child { border-bottom:none; }
tbody tr:hover { background:#f8faff; }
td { padding:13px 16px; vertical-align:middle; font-size:.88rem; }

/* ── STATUS ── */
.badge-status { display:inline-block; padding:4px 12px; border-radius:50px; font-size:.72rem; font-weight:700; white-space:nowrap; }
.badge-pending   { background:#fef9c3; color:#92400e; }
.badge-approved  { background:#d1fae5; color:#065f46; }
.badge-declined,
.badge-cancelled { background:#fee2e2; color:#991b1b; }

/* ── ACTION INLINE FORM ── */
.action-inline {
    display:flex; gap:6px; align-items:center; flex-wrap:wrap;
}
.note-input {
    padding:6px 10px; border:1.5px solid var(--border); border-radius:8px;
    font-size:.78rem; font-family:'Syne',sans-serif; width:160px;
    background:#f8fafc;
}
.note-input:focus { outline:none; border-color:var(--gold); }
.btn-approve {
    background:#06d6a0; color:#064e3b; border:none;
    padding:6px 14px; border-radius:8px; font-weight:700;
    font-size:.78rem; cursor:pointer; font-family:'Syne',sans-serif; white-space:nowrap;
    transition:.2s;
}
.btn-approve:hover { opacity:.8; }
.btn-decline {
    background:#fee2e2; color:#991b1b; border:none;
    padding:6px 14px; border-radius:8px; font-weight:700;
    font-size:.78rem; cursor:pointer; font-family:'Syne',sans-serif; white-space:nowrap;
    transition:.2s;
}
.btn-decline:hover { background:#fca5a5; }

/* ── ALERT ── */
.alert-success {
    background:#d1fae5; color:#065f46; padding:13px 20px;
    border-radius:12px; margin-bottom:18px; font-weight:600; font-size:.88rem;
    display:flex; align-items:center; gap:8px;
}
.empty-msg { text-align:center; color:var(--slate); padding:30px; font-size:.9rem; }
</style>

<div class="page-wrap">

    {{-- TOPBAR --}}
    <div class="topbar-row">
        <div>
            <h1>📅 Teacher Leave Requests</h1>
            <p>Admin Portal › Teacher Leave Management · {{ now()->format('D, d M Y') }}</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="back-link">← Back to Dashboard</a>
    </div>

    {{-- ALERT --}}
    @if(session('req_success'))
        <div class="alert-success">✅ {{ session('req_success') }}</div>
    @endif

    {{-- FILTER TABS --}}
    @php $filter = request('status','all'); @endphp
    <div class="filter-tabs">
        <a href="?status=all"      class="filter-tab {{ $filter==='all'      ? 'active':'' }}">All ({{ $counts['all'] }})</a>
        <a href="?status=pending"  class="filter-tab {{ $filter==='pending'  ? 'active':'' }}">⏳ Pending ({{ $counts['pending'] }})</a>
        <a href="?status=approved" class="filter-tab {{ $filter==='approved' ? 'active':'' }}">✅ Approved ({{ $counts['approved'] }})</a>
        <a href="?status=declined" class="filter-tab {{ $filter==='declined' ? 'active':'' }}">❌ Declined ({{ $counts['declined'] }})</a>
    </div>

    {{-- TABLE --}}
    <div class="card">
        <div class="card-header">
            <h3>Leave Applications</h3>
            <span class="count-pill">{{ $leaves->total() }} records</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Teacher</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Admin Note</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $i => $leave)
                    <tr>
                        <td>{{ $leaves->firstItem() + $i }}</td>
                        <td>
                            <strong>{{ $leave->teacher->name ?? '—' }}</strong><br>
                            <span style="font-size:.75rem;color:var(--slate);">{{ $leave->teacher->subject ?? '' }}</span>
                        </td>
                        <td>{{ $leave->from_date->format('d M Y') }}</td>
                        <td>{{ $leave->to_date->format('d M Y') }}</td>
                        <td style="font-weight:700;">{{ $leave->days }}</td>
                        <td>{{ $leave->reason }}</td>
                        <td>
                            <span class="badge-status badge-{{ $leave->status }}">
                                @if($leave->status==='approved') ✅ Approved
                                @elseif($leave->status==='declined') ❌ Declined
                                @else ⏳ Pending @endif
                            </span>
                        </td>
                        <td style="font-size:.8rem;color:var(--slate);max-width:160px;">
                            {{ $leave->admin_note ?? '—' }}
                        </td>
                        <td>
                            @if($leave->status === 'pending')
                                {{-- APPROVE --}}
                                <div class="action-inline" style="margin-bottom:6px;">
                                    <form method="POST"
                                          action="{{ route('admin.teacher.leave.approve', $leave->id) }}"
                                          style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
                                        @csrf
                                        <input class="note-input" type="text" name="admin_note"
                                               placeholder="Note (optional)">
                                        <button type="submit" class="btn-approve"
                                                onclick="return confirm('Approve leave for {{ $leave->teacher->name }}?')">
                                            ✅ Approve
                                        </button>
                                    </form>
                                </div>
                                {{-- DECLINE --}}
                                <div class="action-inline">
                                    <form method="POST"
                                          action="{{ route('admin.teacher.leave.decline', $leave->id) }}"
                                          style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
                                        @csrf
                                        <input class="note-input" type="text" name="admin_note"
                                               placeholder="Reason for decline">
                                        <button type="submit" class="btn-decline"
                                                onclick="return confirm('Decline leave for {{ $leave->teacher->name }}?')">
                                            ❌ Decline
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span style="color:var(--slate);font-size:.78rem;">Resolved</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="9" class="empty-msg">No leave requests found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- PAGINATION --}}
        @if($leaves->hasPages())
        <div style="padding:16px 20px; border-top:1px solid var(--border);">
            {{ $leaves->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
