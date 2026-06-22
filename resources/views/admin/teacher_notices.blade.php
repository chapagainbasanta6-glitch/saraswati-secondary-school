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
}
.back-link:hover { opacity:.85; }

/* FILTER TABS */
.filter-tabs { display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap; }
.filter-tab {
    padding:8px 18px; border-radius:50px; font-size:.8rem; font-weight:700;
    cursor:pointer; border:2px solid var(--border); background:white;
    color:var(--slate); transition:.2s; text-decoration:none;
}
.filter-tab:hover { border-color:var(--gold); color:var(--navy); }
.filter-tab.active { background:var(--navy); color:var(--gold); border-color:var(--navy); }

/* CARD */
.card { background:white; border-radius:18px; border:1px solid var(--border); overflow:hidden; margin-bottom:24px; }
.card-header { background:var(--navy); color:white; padding:16px 22px; display:flex; align-items:center; justify-content:space-between; }
.card-header h3 { font-size:.95rem; font-weight:700; }
.count-pill { background:var(--gold); color:var(--navy); padding:3px 12px; border-radius:50px; font-size:.8rem; font-weight:800; }

/* NOTICE ROWS */
.notice-row {
    border-bottom:1px solid var(--border); padding:20px 24px;
    transition:.15s;
}
.notice-row:last-child { border-bottom:none; }
.notice-row:hover { background:#f8faff; }

.notice-top { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; margin-bottom:10px; }
.notice-title { font-size:1rem; font-weight:700; color:var(--navy); }
.notice-meta  { font-size:.78rem; color:var(--slate); margin-top:4px; font-family:'DM Mono',monospace; }
.notice-body  {
    background:#f8fafc; border-radius:10px; padding:14px 16px;
    font-size:.88rem; color:#374151; line-height:1.6;
    border-left:3px solid var(--gold); margin-bottom:14px;
}

/* BADGES */
.badge-status { display:inline-block; padding:4px 12px; border-radius:50px; font-size:.72rem; font-weight:700; white-space:nowrap; }
.badge-pending   { background:#fef9c3; color:#92400e; }
.badge-approved  { background:#d1fae5; color:#065f46; }
.badge-cancelled { background:#fee2e2; color:#991b1b; }

.cat-tag { display:inline-block; padding:3px 10px; border-radius:50px; font-size:.72rem; font-weight:700; background:#e0f2fe; color:#0369a1; }
.cat-tag.Urgent   { background:#fee2e2; color:#991b1b; }
.cat-tag.Academic { background:#ede9fe; color:#5b21b6; }
.cat-tag.Event    { background:#d1fae5; color:#065f46; }
.cat-tag.Holiday  { background:#fef9c3; color:#92400e; }

/* ACTION FORMS */
.action-row { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
.note-input {
    padding:7px 12px; border:1.5px solid var(--border); border-radius:8px;
    font-size:.8rem; font-family:'Syne',sans-serif; width:200px; background:#f8fafc;
}
.note-input:focus { outline:none; border-color:var(--gold); }
.btn-approve {
    background:#06d6a0; color:#064e3b; border:none;
    padding:7px 16px; border-radius:8px; font-weight:700;
    font-size:.8rem; cursor:pointer; font-family:'Syne',sans-serif;
    white-space:nowrap; transition:.2s;
}
.btn-approve:hover { opacity:.8; }
.btn-cancel {
    background:#fee2e2; color:#991b1b; border:none;
    padding:7px 16px; border-radius:8px; font-weight:700;
    font-size:.8rem; cursor:pointer; font-family:'Syne',sans-serif;
    white-space:nowrap; transition:.2s;
}
.btn-cancel:hover { background:#fca5a5; }

/* ALERT */
.alert-success {
    background:#d1fae5; color:#065f46; padding:13px 20px;
    border-radius:12px; margin-bottom:18px; font-weight:600; font-size:.88rem;
    display:flex; align-items:center; gap:8px;
}
.empty-msg { text-align:center; color:var(--slate); padding:36px; font-size:.9rem; }
.resolved-note { font-size:.8rem; color:var(--slate); font-style:italic; }
.admin-note-display {
    margin-top:8px; font-size:.8rem; background:#f1f5f9;
    border-radius:8px; padding:8px 12px; color:var(--slate);
}
</style>

<div class="page-wrap">

    {{-- TOPBAR --}}
    <div class="topbar-row">
        <div>
            <h1>📢 Teacher Notice Requests</h1>
            <p>Admin Portal › Notice Approval · {{ now()->format('D, d M Y') }}</p>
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
        <a href="?status=all"       class="filter-tab {{ $filter==='all'       ? 'active':'' }}">All ({{ $counts['all'] }})</a>
        <a href="?status=pending"   class="filter-tab {{ $filter==='pending'   ? 'active':'' }}">⏳ Pending ({{ $counts['pending'] }})</a>
        <a href="?status=approved"  class="filter-tab {{ $filter==='approved'  ? 'active':'' }}">✅ Approved ({{ $counts['approved'] }})</a>
        <a href="?status=cancelled" class="filter-tab {{ $filter==='cancelled' ? 'active':'' }}">❌ Cancelled ({{ $counts['cancelled'] }})</a>
    </div>

    {{-- NOTICES LIST --}}
    <div class="card">
        <div class="card-header">
            <h3>Notice Requests</h3>
            <span class="count-pill">{{ $notices->total() }} records</span>
        </div>

        @forelse($notices as $notice)
        <div class="notice-row">
            <div class="notice-top">
                <div>
                    <div class="notice-title">{{ $notice->title }}</div>
                    <div class="notice-meta">
                        👤 {{ $notice->teacher->name ?? '—' }}
                        &nbsp;·&nbsp;
                        {{ $notice->teacher->subject ?? '' }}
                        &nbsp;·&nbsp;
                        🕐 {{ $notice->created_at->format('d M Y, h:i A') }}
                    </div>
                </div>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <span class="cat-tag {{ $notice->category }}">{{ $notice->category }}</span>
                    <span class="badge-status badge-{{ $notice->status }}">
                        @if($notice->status==='approved')    ✅ Approved
                        @elseif($notice->status==='cancelled') ❌ Cancelled
                        @else ⏳ Pending @endif
                    </span>
                </div>
            </div>

            {{-- NOTICE BODY PREVIEW --}}
            <div class="notice-body">{{ $notice->body }}</div>

            {{-- ADMIN NOTE IF ALREADY RESOLVED --}}
            @if($notice->admin_note && $notice->status !== 'pending')
                <div class="admin-note-display">📝 Admin note: {{ $notice->admin_note }}</div>
            @endif

            {{-- ACTION BUTTONS (only for pending) --}}
            @if($notice->status === 'pending')
            <div style="display:flex;flex-direction:column;gap:8px;margin-top:4px;">

                {{-- APPROVE --}}
                <form method="POST" action="{{ route('admin.teacher.notice.approve', $notice->id) }}">
                    @csrf
                    <div class="action-row">
                        <input class="note-input" type="text" name="admin_note"
                               placeholder="Approval note (optional)">
                        <button type="submit" class="btn-approve"
                                onclick="return confirm('Approve this notice? It will go live on the notices page immediately.')">
                            ✅ Approve & Publish
                        </button>
                    </div>
                </form>

                {{-- CANCEL --}}
                <form method="POST" action="{{ route('admin.teacher.notice.cancel', $notice->id) }}">
                    @csrf
                    <div class="action-row">
                        <input class="note-input" type="text" name="admin_note"
                               placeholder="Reason for cancellation">
                        <button type="submit" class="btn-cancel"
                                onclick="return confirm('Cancel this notice request?')">
                            ❌ Cancel Notice
                        </button>
                    </div>
                </form>

            </div>
            @else
                <p class="resolved-note" style="margin-top:6px;">
                    @if($notice->status==='approved')
                        ✅ Published on {{ $notice->approved_at?->format('d M Y, h:i A') }}
                    @else
                        ❌ Cancelled — not visible on notices page.
                    @endif
                </p>
            @endif
        </div>
        @empty
            <p class="empty-msg">No notice requests found.</p>
        @endforelse

        {{-- PAGINATION --}}
        @if($notices->hasPages())
        <div style="padding:16px 20px; border-top:1px solid var(--border);">
            {{ $notices->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
