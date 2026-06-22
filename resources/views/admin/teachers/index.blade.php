@extends('layouts.main')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
:root {
    --navy:  #0a1628;
    --navy2: #112240;
    --navy3: #1a3358;
    --gold:  #f0a500;
    --gold2: #ffc233;
    --red:   #e74c3c;
    --green: #2ecc71;
    --text:  #ccd6f6;
    --muted: #8892b0;
}
* { box-sizing: border-box; margin: 0; padding: 0; }
body { background: var(--navy); font-family: 'Syne', sans-serif; color: var(--text); }

/* ── PAGE HEADER ── */
.page-header {
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;
    padding: 2rem 2.5rem 1.2rem;
    border-bottom: 1px solid rgba(240,165,0,.15);
}
.page-header h1 { font-size: 1.7rem; font-weight: 800; color: #fff; }
.page-header h1 span { color: var(--gold); }
.page-header-sub { font-size: .78rem; color: var(--muted); margin-top: .3rem; font-family: 'DM Mono', monospace; }
.header-actions { display: flex; gap: .7rem; flex-wrap: wrap; align-items: center; }

/* ── BUTTONS ── */
.btn {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .6rem 1.2rem; border-radius: 8px;
    font-family: 'Syne', sans-serif; font-weight: 700; font-size: .82rem;
    border: none; cursor: pointer; text-decoration: none; transition: all .2s; white-space: nowrap;
}
.btn-gold    { background: var(--gold); color: var(--navy); }
.btn-gold:hover  { background: var(--gold2); transform: translateY(-1px); }
.btn-outline { background: transparent; border: 1.5px solid rgba(240,165,0,.4); color: var(--gold); }
.btn-outline:hover { background: rgba(240,165,0,.12); }
.btn-navy    { background: var(--navy2); color: var(--text); border: 1px solid rgba(255,255,255,.1); }
.btn-navy:hover  { background: var(--navy3); }
.btn-red     { background: rgba(231,76,60,.12); color: var(--red); border: 1px solid rgba(231,76,60,.3); }
.btn-red:hover   { background: rgba(231,76,60,.25); }
.btn-sm      { padding: .35rem .7rem; font-size: .72rem; }

/* ── ALERTS ── */
.alert { margin: .8rem 2.5rem; padding: .9rem 1.2rem; border-radius: 10px; font-size: .88rem; }
.alert-success { background: rgba(46,204,113,.12); border: 1px solid rgba(46,204,113,.3); color: var(--green); }

/* ── FILTERS BAR ── */
.filters-bar {
    display: flex; gap: .7rem; flex-wrap: wrap; align-items: center;
    padding: 1rem 2.5rem;
    background: rgba(255,255,255,.02);
    border-bottom: 1px solid rgba(255,255,255,.05);
}
.filters-bar form { display: flex; gap: .7rem; flex-wrap: wrap; align-items: center; flex: 1; }
.filters-bar select,
.filters-bar input[type="text"] {
    background: var(--navy2); border: 1px solid rgba(255,255,255,.1);
    color: var(--text); font-family: 'Syne', sans-serif; font-size: .82rem;
    padding: .5rem .9rem; border-radius: 8px; outline: none; transition: border-color .2s;
}
.filters-bar select:focus,
.filters-bar input[type="text"]:focus { border-color: var(--gold); }
.filters-bar select option { background: var(--navy2); }
.filters-bar input[type="text"] { min-width: 260px; }

/* ── STATS CHIPS ── */
.stats-bar {
    display: flex; gap: 1.5rem; flex-wrap: wrap;
    padding: .8rem 2.5rem;
    border-bottom: 1px solid rgba(255,255,255,.05);
}
.stat-chip { display: flex; align-items: center; gap: .5rem; font-size: .78rem; color: var(--muted); }
.stat-chip strong { color: var(--gold); font-family: 'DM Mono', monospace; font-size: .95rem; }

/* ── TABLE WRAPPER ── */
.table-wrap {
    padding: 1.5rem 2.5rem;
    overflow-x: auto;
}

table {
    width: 100%; border-collapse: collapse;
    font-size: .83rem;
}
thead th {
    text-align: left; padding: .65rem 1rem;
    font-size: .7rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .07em; color: var(--muted);
    border-bottom: 1px solid rgba(255,255,255,.08);
    white-space: nowrap;
}
tbody tr {
    border-bottom: 1px solid rgba(255,255,255,.04);
    transition: background .15s;
}
tbody tr:hover { background: rgba(255,255,255,.03); }
tbody td { padding: .7rem 1rem; vertical-align: middle; }

/* ── AVATAR ── */
.avatar {
    width: 36px; height: 36px; border-radius: 8px;
    object-fit: cover; background: var(--navy3);
    border: 1.5px solid rgba(240,165,0,.2);
    display: inline-flex; align-items: center; justify-content: center;
    overflow: hidden; flex-shrink: 0; font-size: 1rem;
}
.avatar img { width: 100%; height: 100%; object-fit: cover; }

.name-cell { display: flex; align-items: center; gap: .75rem; }
.name-text  { font-weight: 700; color: #fff; line-height: 1.3; }
.name-email { font-size: .72rem; color: var(--muted); }

/* ── BADGES ── */
.badge {
    display: inline-block; padding: .2rem .65rem; border-radius: 50px;
    font-size: .7rem; font-weight: 700; letter-spacing: .04em;
}
.badge-gold    { background: rgba(240,165,0,.15); color: var(--gold);  border: 1px solid rgba(240,165,0,.3); }
.badge-green   { background: rgba(46,204,113,.1);  color: var(--green); border: 1px solid rgba(46,204,113,.25); }
.badge-inactive { background: rgba(231,76,60,.1); color: var(--red); border: 1px solid rgba(231,76,60,.25); }

.roll-mono { font-family: 'DM Mono', monospace; font-size: .78rem; color: var(--muted); }
.code-mono { font-family: 'DM Mono', monospace; font-size: .75rem; color: var(--text); }

/* ── ACTIONS ── */
.row-actions { display: flex; gap: .4rem; align-items: center; }

/* ── EMPTY ── */
.empty-state {
    text-align: center; padding: 4rem 2rem; color: var(--muted);
}
.empty-state .empty-icon { font-size: 3rem; margin-bottom: .8rem; }
.empty-state p { font-size: .9rem; }

/* ── PAGINATION ── */
.pagination-wrap {
    display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;
    padding: 1rem 2.5rem 2.5rem;
    font-size: .8rem; color: var(--muted);
}
.pagination-wrap .page-links { display: flex; gap: .35rem; flex-wrap: wrap; }
.pagination-wrap a,
.pagination-wrap span {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 32px; height: 32px; padding: 0 .5rem;
    border-radius: 7px; font-size: .78rem; font-weight: 700;
    border: 1px solid rgba(255,255,255,.08); color: var(--muted);
    text-decoration: none; transition: all .15s;
}
.pagination-wrap a:hover { border-color: rgba(240,165,0,.4); color: var(--gold); }
.pagination-wrap span[aria-current="page"] {
    background: var(--gold); color: var(--navy); border-color: var(--gold);
}

@media(max-width: 700px) {
    .page-header, .filters-bar, .stats-bar, .table-wrap, .pagination-wrap {
        padding-left: 1rem; padding-right: 1rem;
    }
    .filters-bar input[type="text"] { min-width: 160px; }
}
</style>

{{-- ── ALERTS ── --}}
@if(session('success'))
<div class="alert alert-success">✔ {{ session('success') }}</div>
@endif

{{-- ── PAGE HEADER ── --}}
<div class="page-header">
    <div>
        <h1>All <span>Teachers</span></h1>
        <div class="page-header-sub">
            {{ $teachers->total() }} teacher{{ $teachers->total() !== 1 ? 's' : '' }} registered
        </div>
    </div>
    <div class="header-actions">
        <a href="{{ route('admin.teachers.create') }}" class="btn btn-gold">
            ＋ Add Teacher
        </a>
    </div>
</div>

{{-- ── FILTERS ── --}}
<div class="filters-bar">
    <form method="GET" action="{{ route('admin.teachers.index') }}">
        <input type="text" name="search" placeholder="Search name, email, code or subject…"
               value="{{ request('search') }}">
        <select name="whatsapp_status" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <option value="active" {{ request('whatsapp_status') === 'active' ? 'selected' : '' }}>WhatsApp Active</option>
            <option value="inactive" {{ request('whatsapp_status') === 'inactive' ? 'selected' : '' }}>WhatsApp Inactive</option>
        </select>
        <button type="submit" class="btn btn-outline">🔍 Search</button>
        @if(request()->hasAny(['search','whatsapp_status']))
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-navy">✕ Clear</a>
        @endif
    </form>
</div>

{{-- ── STATS ── --}}
<div class="stats-bar">
    <div class="stat-chip">👨‍🏫 Total Faculty: <strong>{{ $teachers->total() }}</strong></div>
    <div class="stat-chip">📄 Page: <strong>{{ $teachers->currentPage() }} / {{ $teachers->lastPage() }}</strong></div>
    @if(request('search'))
        <div class="stat-chip">🔍 Query: <strong>"{{ request('search') }}"</strong></div>
    @endif
</div>

{{-- ── TABLE ── --}}
<div class="table-wrap">
    @if($teachers->count())
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Teacher Profile</th>
                <th>System Code</th>
                <th>Specialization / Subject</th>
                <th>Phone Number</th>
                <th>WhatsApp Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teachers as $i => $teacher)
            <tr>
                {{-- Row number --}}
                <td class="roll-mono">{{ $teachers->firstItem() + $i }}</td>

                {{-- Name + email --}}
                <td>
                    <div class="name-cell">
                        <div class="avatar">
                            @if($teacher->photo)
                                <img src="{{ asset('storage/' . $teacher->photo) }}" alt="{{ $teacher->name }}">
                            @else
                                👤
                            @endif
                        </div>
                        <div>
                            <div class="name-text">{{ $teacher->name }}</div>
                            <div class="name-email">{{ $teacher->email }}</div>
                        </div>
                    </div>
                </td>

                {{-- Teacher code --}}
                <td class="code-mono">{{ $teacher->teacher_code ?? '—' }}</td>

                {{-- Subject --}}
                <td>
                    <span class="badge badge-gold">{{ $teacher->subject ?? 'General' }}</span>
                </td>

                {{-- Phone --}}
                <td class="roll-mono">{{ $teacher->phone ?? '—' }}</td>

                {{-- WhatsApp Status Badge --}}
                <td>
                    <span class="badge {{ $teacher->whatsapp_status === 'active' ? 'badge-green' : 'badge-inactive' }}">
                        {{ ucfirst($teacher->whatsapp_status ?? 'inactive') }}
                    </span>
                </td>

                {{-- Actions --}}
                <td>
                    <div class="row-actions">
                        {{-- After (Using your explicit structural paths) --}}
<a href="{{ url('/admin/teachers/' . $teacher->id) }}" class="btn btn-navy btn-sm">👁 View Profile</a>
                        <form method="POST"
                              action="{{ route('admin.teachers.destroy', $teacher->id) }}"
                              onsubmit="return confirm('Completely delete account for {{ addslashes($teacher->name) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-red btn-sm">✕</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="empty-state">
        <div class="empty-icon">👨‍🏫</div>
        <p>No teachers found{{ request()->hasAny(['search','whatsapp_status']) ? ' matching your filters.' : '.' }}</p>
        @if(request()->hasAny(['search','whatsapp_status']))
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-gold" style="margin-top:1rem">Clear Filters</a>
        @else
            <a href="{{ route('admin.teachers.create') }}" class="btn btn-gold" style="margin-top:1rem">＋ Add First Teacher</a>
        @endif
    </div>
    @endif
</div>

{{-- ── PAGINATION ── --}}
@if($teachers->hasPages())
<div class="pagination-wrap">
    <span>
        Showing {{ $teachers->firstItem() }}–{{ $teachers->lastItem() }} of {{ $teachers->total() }}
    </span>
    <div class="page-links">
        {{ $teachers->withQueryString()->links() }}
    </div>
</div>
@endif

@endsection
