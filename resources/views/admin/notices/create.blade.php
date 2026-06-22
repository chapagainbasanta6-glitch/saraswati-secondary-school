@extends('layouts.main')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@400;500;600;700&display=swap');

:root {
    --ink:      #0d1117;
    --ink2:     #1c2333;
    --paper:    #f7f6f3;
    --gold:     #c9820a;
    --gold-lt:  #f5e6c8;
    --red:      #c0392b;
    --red-lt:   #fdecea;
    --green:    #1a7f4b;
    --green-lt: #e6f4ed;
    --urgent:   #dc2626;
    --urgent-lt:#fef2f2;
    --border:   #e2e0db;
    --muted:    #6b7280;
    --card:     #ffffff;
    --shadow:   0 1px 3px rgba(0,0,0,.06),0 4px 16px rgba(0,0,0,.06);
    --shadow-lg:0 8px 32px rgba(0,0,0,.12);
}
* { box-sizing:border-box; margin:0; padding:0; }

.adm-wrap { font-family:'DM Sans',sans-serif; background:var(--paper); min-height:100vh; padding:0 0 80px; }

/* ── HEADER ── */
.adm-header {
    background:var(--ink); padding:32px 40px 28px;
    display:flex; align-items:flex-end; justify-content:space-between;
    gap:20px; flex-wrap:wrap; border-bottom:3px solid var(--gold);
}
.adm-header-left h1 { font-family:'Instrument Serif',serif; font-size:32px; color:#fff; line-height:1.1; }
.adm-header-left h1 em { color:var(--gold); font-style:italic; }
.adm-header-left p  { color:rgba(255,255,255,.45); font-size:13px; margin-top:5px; }

/* ── ALERTS ── */
.adm-alert { margin:20px 40px 0; padding:14px 20px; border-radius:10px; font-size:13.5px; font-weight:600; display:flex; align-items:center; gap:10px; }
.adm-alert-success { background:var(--green-lt); color:var(--green); border:1px solid #a7d9bc; }
.adm-alert-error   { background:var(--red-lt);   color:var(--red);   border:1px solid #f5b7b1; }

/* ── TABS ── */
.tabs-bar {
    display:flex; gap:0; margin:28px 40px 0; border-bottom:2px solid var(--border);
}
.tab-btn {
    padding:12px 24px; font-size:14px; font-weight:700; font-family:'DM Sans',sans-serif;
    background:none; border:none; border-bottom:3px solid transparent;
    cursor:pointer; color:var(--muted); transition:all .2s; margin-bottom:-2px;
}
.tab-btn.active       { color:var(--ink); border-bottom-color:var(--gold); }
.tab-btn.urgent-tab   { color:var(--urgent); }
.tab-btn.urgent-tab.active { border-bottom-color:var(--urgent); }
.tab-btn .tab-count   { display:inline-block; background:var(--urgent); color:#fff; font-size:11px; padding:1px 7px; border-radius:20px; margin-left:6px; }

/* ── BODY LAYOUT ── */
.adm-body { display:grid; grid-template-columns:420px 1fr; gap:28px; padding:28px 40px 0; align-items:start; }
@media(max-width:900px) { .adm-body { grid-template-columns:1fr; padding:20px 20px 0; } .adm-header,.tabs-bar { padding-left:20px; padding-right:20px; } }

/* ── FORM PANEL ── */
.adm-form-panel { background:var(--card); border-radius:16px; box-shadow:var(--shadow); border:1px solid var(--border); overflow:hidden; position:sticky; top:20px; }
.adm-form-head  { background:var(--ink2); padding:20px 24px; display:flex; align-items:center; justify-content:space-between; }
.adm-form-head h3 { font-family:'Instrument Serif',serif; font-size:18px; color:#fff; }
.adm-form-head.urgent-head { background:var(--urgent); }
.adm-form-body  { padding:24px; }

.adm-field       { margin-bottom:16px; }
.adm-field label { display:block; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:var(--muted); margin-bottom:6px; }
.adm-field input,.adm-field select,.adm-field textarea {
    width:100%; padding:10px 14px; border:1.5px solid var(--border);
    border-radius:10px; font-size:14px; font-family:'DM Sans',sans-serif;
    color:var(--ink); background:var(--paper); outline:none; transition:border-color .2s;
}
.adm-field input:focus,.adm-field select:focus,.adm-field textarea:focus { border-color:var(--gold); background:#fff; }
.adm-field textarea { resize:vertical; min-height:90px; }

/* Urgent toggle switch */
.toggle-row { display:flex; align-items:center; justify-content:space-between; padding:12px 14px; background:var(--urgent-lt); border-radius:10px; border:1.5px solid #fca5a5; margin-bottom:16px; }
.toggle-row label { font-size:13px; font-weight:700; color:var(--urgent); }
.toggle-row small  { font-size:11px; color:#9b1c1c; display:block; margin-top:2px; }
.toggle-switch { position:relative; width:44px; height:24px; flex-shrink:0; }
.toggle-switch input { opacity:0; width:0; height:0; }
.toggle-slider {
    position:absolute; inset:0; background:#d1d5db; border-radius:24px; cursor:pointer; transition:.3s;
}
.toggle-slider::before {
    content:''; position:absolute; width:18px; height:18px; left:3px; bottom:3px;
    background:#fff; border-radius:50%; transition:.3s;
}
.toggle-switch input:checked + .toggle-slider { background:var(--urgent); }
.toggle-switch input:checked + .toggle-slider::before { transform:translateX(20px); }

.mode-badge { display:inline-flex; align-items:center; gap:6px; padding:5px 12px; border-radius:20px; font-size:11px; font-weight:700; letter-spacing:.06em; margin-bottom:16px; background:var(--green-lt); color:var(--green); border:1px solid #a7d9bc; }
.mode-badge.editing { background:var(--gold-lt); color:var(--gold); border-color:#e6c96a; }
.mode-badge.urgent-mode { background:var(--urgent-lt); color:var(--urgent); border-color:#fca5a5; }

.adm-form-actions { display:flex; gap:10px; margin-top:4px; }
.btn-adm-submit { flex:1; padding:12px; background:var(--ink); color:#fff; border:none; border-radius:10px; font-size:14px; font-weight:700; font-family:'DM Sans',sans-serif; cursor:pointer; transition:background .2s; }
.btn-adm-submit:hover    { background:var(--gold); }
.btn-adm-submit.urgent-submit { background:var(--urgent); }
.btn-adm-submit.urgent-submit:hover { background:#b91c1c; }
.btn-adm-cancel { padding:12px 18px; background:var(--paper); color:var(--muted); border:1.5px solid var(--border); border-radius:10px; font-size:13px; font-weight:600; font-family:'DM Sans',sans-serif; cursor:pointer; text-decoration:none; display:flex; align-items:center; }
.btn-adm-cancel:hover { border-color:var(--red); color:var(--red); }

/* ── NOTICE LIST ── */
.adm-list-panel   { display:flex; flex-direction:column; gap:16px; }
.adm-list-header h3 { font-family:'Instrument Serif',serif; font-size:22px; color:var(--ink); margin-bottom:16px; }

.notice-row { background:var(--card); border-radius:14px; border:1.5px solid var(--border); box-shadow:var(--shadow); padding:18px 20px; display:flex; justify-content:space-between; align-items:flex-start; gap:16px; transition:transform .2s; }
.notice-row:hover     { transform:translateY(-2px); box-shadow:var(--shadow-lg); }
.notice-row.highlight { border-color:var(--gold); }
.notice-row.hardcoded { border-left:3px solid var(--gold); }
.notice-row.is-urgent { border-left:3px solid var(--urgent); background:#fffafa; }

.notice-row-body  { flex:1; min-width:0; }
.notice-row-title { font-size:15px; font-weight:700; color:var(--ink); margin-bottom:4px; }
.notice-row-meta  { font-size:12px; color:var(--muted); display:flex; gap:10px; flex-wrap:wrap; }

.cat-badge { padding:2px 10px; border-radius:20px; font-size:11px; font-weight:700; text-transform:uppercase; }
.cat-badge.exam      { background:#fee2e2; color:#991b1b; }
.cat-badge.admission { background:#d1fae5; color:#065f46; }
.cat-badge.events    { background:#fef9c3; color:#854d0e; }
.cat-badge.holiday   { background:#e0e7ff; color:#3730a3; }
.cat-badge.general   { background:#f3f4f6; color:#374151; }
.urgent-badge { background:var(--urgent-lt); color:var(--urgent); padding:2px 10px; border-radius:20px; font-size:11px; font-weight:700; }

.notice-row-actions { display:flex; flex-direction:column; gap:8px; flex-shrink:0; }
.btn-edit   { padding:7px 16px; border-radius:8px; font-size:12px; font-weight:700; font-family:'DM Sans',sans-serif; cursor:pointer; border:1.5px solid #e6c96a; background:var(--gold-lt); color:var(--gold); transition:all .18s; }
.btn-edit:hover { background:var(--gold); color:#fff; }
.btn-delete { padding:7px 16px; border-radius:8px; font-size:12px; font-weight:700; font-family:'DM Sans',sans-serif; cursor:pointer; border:1.5px solid #f5b7b1; background:var(--red-lt); color:var(--red); transition:all .18s; }
.btn-delete:hover { background:var(--red); color:#fff; }
.btn-toggle-urgent {
    padding:7px 12px; border-radius:8px; font-size:11px; font-weight:700; font-family:'DM Sans',sans-serif;
    cursor:pointer; border:1.5px solid #fca5a5; background:var(--urgent-lt); color:var(--urgent); transition:all .18s;
}
.btn-toggle-urgent:hover { background:var(--urgent); color:#fff; }
.btn-toggle-urgent.is-urgent { background:var(--urgent); color:#fff; border-color:var(--urgent); }
.btn-toggle-urgent.is-urgent:hover { background:#b91c1c; }
.btn-hardcoded { padding:7px 16px; border-radius:8px; font-size:12px; font-weight:700; font-family:'DM Sans',sans-serif; border:1.5px solid var(--border); background:var(--paper); color:var(--muted); cursor:default; }

/* ── URGENT SECTION HEADER ── */
.urgent-section-head {
    background:var(--urgent); color:#fff; border-radius:12px;
    padding:14px 20px; display:flex; align-items:center; gap:10px;
    font-size:14px; font-weight:700;
}
.urgent-section-head span { font-size:13px; opacity:.8; margin-left:auto; }

/* ── POPUP PREVIEW ── */
.popup-preview-wrap {
    background:#1e293b; border-radius:14px; padding:16px;
    margin-bottom:8px;
}
.popup-preview-label { font-size:11px; font-weight:700; color:rgba(255,255,255,.5); text-transform:uppercase; letter-spacing:1px; margin-bottom:10px; }
.popup-preview-inner {
    background:#fff; border-radius:10px; overflow:hidden;
}
.popup-preview-header { background:linear-gradient(135deg,#0b1f5e,#1a3a9c); padding:10px 14px; }
.popup-preview-header p { color:#f5a623; font-size:11px; font-weight:700; }
.popup-preview-grid { display:grid; gap:1px; background:#fff; }
.popup-preview-item { position:relative; overflow:hidden; }
.popup-preview-item img { width:100%; height:100px; object-fit:cover; display:block; }
.popup-preview-caption { position:absolute; bottom:0; left:0; right:0; background:linear-gradient(transparent,rgba(11,31,94,.85)); padding:8px 10px 6px; }
.popup-preview-caption small { color:#f5a623; font-size:.6rem; font-weight:700; text-transform:uppercase; display:block; }
.popup-preview-caption p { color:#fff; font-size:.72rem; font-weight:700; }

.adm-empty { text-align:center; padding:40px 20px; background:var(--card); border-radius:14px; border:1.5px dashed var(--border); color:var(--muted); font-size:14px; }

/* ── DELETE MODAL ── */
.adm-modal-backdrop { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); backdrop-filter:blur(3px); z-index:1000; align-items:center; justify-content:center; padding:20px; }
.adm-modal-backdrop.open { display:flex; }
.adm-modal { background:var(--card); border-radius:20px; padding:36px 32px; max-width:400px; width:100%; box-shadow:var(--shadow-lg); text-align:center; }
.adm-modal .icon { font-size:44px; margin-bottom:12px; }
.adm-modal h4 { font-family:'Instrument Serif',serif; font-size:22px; color:var(--ink); margin-bottom:8px; }
.adm-modal p  { color:var(--muted); font-size:13.5px; margin-bottom:24px; }
.adm-modal-actions { display:flex; gap:12px; justify-content:center; }
.btn-modal-cancel { padding:11px 24px; background:var(--paper); border:1.5px solid var(--border); border-radius:10px; font-size:14px; font-weight:600; font-family:'DM Sans',sans-serif; cursor:pointer; }
.btn-modal-delete { padding:11px 24px; background:var(--red); border:none; border-radius:10px; font-size:14px; font-weight:700; font-family:'DM Sans',sans-serif; color:#fff; cursor:pointer; }
.btn-modal-delete:hover { background:#a93226; }
</style>

@php
    $urgentCount = isset($urgentNotices) ? $urgentNotices->count() : 0;
@endphp

<div class="adm-wrap">

    <div class="adm-header">
        <div class="adm-header-left">
            <h1>Notices <em>Management</em></h1>
            <p>Create, edit and delete school notices · Mark notices as urgent popup</p>
        </div>
    </div>

    @if(session('success'))
    <div class="adm-alert adm-alert-success">✅ {{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div class="adm-alert adm-alert-error">⚠ {{ $errors->first() }}</div>
    @endif

    {{-- TABS --}}
    <div class="tabs-bar">
        <button class="tab-btn active" id="tab-all"    onclick="switchTab('all')">📋 All Notices</button>
        <button class="tab-btn urgent-tab" id="tab-urgent" onclick="switchTab('urgent')">
            🚨 Urgent Popup Notices
            @if($urgentCount > 0)
                <span class="tab-count">{{ $urgentCount }}</span>
            @endif
        </button>
    </div>

    <div class="adm-body">

        {{-- ══════ FORM PANEL ══════ --}}
        <div class="adm-form-panel" id="formPanel">
            <div class="adm-form-head" id="formHead">
                <h3 id="formPanelTitle">Add New Notice</h3>
                <span>📢</span>
            </div>
            <div class="adm-form-body">

                <div class="mode-badge" id="modeBadge"><span>●</span> CREATE MODE</div>

                {{-- CREATE FORM --}}
                <form id="createForm" action="{{ route('admin.notices.store') }}" method="POST">
                    @csrf
                    <div class="adm-field">
                        <label>Title *</label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Monthly Exam Routine" required>
                    </div>
                    <div class="adm-field">
                        <label>Category *</label>
                        <select name="category" required>
                            <option value="">Select Category</option>
                            <option value="exam"      {{ old('category')=='exam'      ? 'selected':'' }}>📝 Exam</option>
                            <option value="admission" {{ old('category')=='admission' ? 'selected':'' }}>🎓 Admission</option>
                            <option value="events"    {{ old('category')=='events'    ? 'selected':'' }}>📅 Events</option>
                            <option value="holiday"   {{ old('category')=='holiday'   ? 'selected':'' }}>🏖 Holiday</option>
                            <option value="general"   {{ old('category')=='general'   ? 'selected':'' }}>📌 General</option>
                        </select>
                    </div>
                    <div class="adm-field">
                        <label>Date *</label>
                        <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="adm-field">
                        <label>Short Description *</label>
                        <input type="text" name="short" value="{{ old('short') }}" placeholder="Brief one-line summary..." required>
                    </div>
                    <div class="adm-field">
                        <label>Full Details *</label>
                        <textarea name="details" required>{{ old('details') }}</textarea>
                    </div>
                    <div class="adm-field">
                        <label>Image URL (optional)</label>
                        <input type="url" name="image" value="{{ old('image') }}" placeholder="https://example.com/image.jpg">
                    </div>

                    {{-- URGENT TOGGLE --}}
                    <div class="toggle-row">
                        <div>
                            <label>🚨 Mark as Urgent Popup</label>
                            <small>This notice will appear as a popup on the home page</small>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="is_urgent" value="1" id="createUrgentToggle" {{ old('is_urgent') ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="adm-form-actions">
                        <button type="submit" class="btn-adm-submit" id="createSubmitBtn">＋ Post Notice</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn-adm-cancel">← Back</a>
                    </div>
                </form>

                {{-- EDIT FORM --}}
                <form id="editForm" action="" method="POST" style="display:none;">
                    @csrf
                    @method('PUT')
                    <div class="adm-field">
                        <label>Title *</label>
                        <input type="text" name="title" id="editTitle" required>
                    </div>
                    <div class="adm-field">
                        <label>Category *</label>
                        <select name="category" id="editCategory" required>
                            <option value="exam">📝 Exam</option>
                            <option value="admission">🎓 Admission</option>
                            <option value="events">📅 Events</option>
                            <option value="holiday">🏖 Holiday</option>
                            <option value="general">📌 General</option>
                        </select>
                    </div>
                    <div class="adm-field">
                        <label>Date *</label>
                        <input type="date" name="date" id="editDate" required>
                    </div>
                    <div class="adm-field">
                        <label>Short Description *</label>
                        <input type="text" name="short" id="editShort" required>
                    </div>
                    <div class="adm-field">
                        <label>Full Details *</label>
                        <textarea name="details" id="editDetails" required></textarea>
                    </div>
                    <div class="adm-field">
                        <label>Image URL (optional)</label>
                        <input type="url" name="image" id="editImage">
                    </div>

                    {{-- URGENT TOGGLE --}}
                    <div class="toggle-row">
                        <div>
                            <label>🚨 Mark as Urgent Popup</label>
                            <small>This notice will appear as a popup on the home page</small>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="is_urgent" value="1" id="editUrgentToggle">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="adm-form-actions">
                        <button type="submit" class="btn-adm-submit" style="background:var(--gold);" id="editSubmitBtn">✎ Save Changes</button>
                        <button type="button" class="btn-adm-cancel" onclick="cancelEdit()">Cancel</button>
                    </div>
                </form>

            </div>
        </div>

        {{-- ══════ RIGHT PANEL ══════ --}}
        <div class="adm-list-panel">

            {{-- ALL NOTICES TAB --}}
            <div id="panel-all">
                <div class="adm-list-header">
                    <h3>All Notices</h3>
                </div>

                @forelse($notices as $notice)
                @php $isHardcoded = str_starts_with((string)$notice->id, 'h'); @endphp

                <div class="notice-row {{ $isHardcoded ? 'hardcoded' : '' }} {{ !$isHardcoded && $notice->is_urgent ? 'is-urgent' : '' }}" id="row-{{ $notice->id }}">
                    <div class="notice-row-body">
                        <div class="notice-row-title">{{ $notice->title }}</div>
                        <div class="notice-row-meta">
                            <span class="cat-badge {{ $notice->category }}">{{ $notice->category }}</span>
                            <span>📅 {{ $notice->date ?? $notice->created_at->toDateString() }}</span>
                            <span>{{ Str::limit($notice->short, 60) }}</span>
                            @if(!$isHardcoded && $notice->is_urgent)
                                <span class="urgent-badge">🚨 Urgent Popup</span>
                            @endif
                            @if($isHardcoded)
                                <span style="color:var(--gold);font-weight:700;">● Built-in</span>
                            @endif
                        </div>
                    </div>
                    <div class="notice-row-actions">
                        @if($isHardcoded)
                            <span class="btn-hardcoded">🔒 Built-in</span>
                        @else
                            <button class="btn-edit" onclick="loadEdit(
                                {{ $notice->id }},
                                '{{ addslashes($notice->title) }}',
                                '{{ $notice->category }}',
                                '{{ $notice->date ?? $notice->created_at->toDateString() }}',
                                '{{ addslashes($notice->short) }}',
                                '{{ addslashes($notice->details) }}',
                                '{{ addslashes($notice->image ?? '') }}',
                                {{ $notice->is_urgent ? 'true' : 'false' }}
                            )">✎ Edit</button>

                            <form method="POST" action="{{ route('admin.notices.toggleUrgent', $notice->id) }}" style="margin:0;">
                                @csrf
                                <button type="submit" class="btn-toggle-urgent {{ $notice->is_urgent ? 'is-urgent' : '' }}">
                                    {{ $notice->is_urgent ? '🚨 Remove Popup' : '🚨 Set Popup' }}
                                </button>
                            </form>

                            <button class="btn-delete" onclick="confirmDelete({{ $notice->id }}, '{{ addslashes($notice->title) }}')">🗑 Delete</button>
                        @endif
                    </div>
                </div>
                @empty
                <div class="adm-empty">📭 No notices yet. Use the form to post your first notice.</div>
                @endforelse
            </div>

            {{-- URGENT POPUP TAB --}}
            <div id="panel-urgent" style="display:none;">

                {{-- Live popup preview --}}
                @if($urgentNotices->count() > 0)
                <div class="popup-preview-wrap">
                    <div class="popup-preview-label">🔍 Live Popup Preview</div>
                    <div class="popup-preview-inner">
                        <div class="popup-preview-header">
                            <p>📢 Important Notices — Home Page Popup</p>
                        </div>
                        <div class="popup-preview-grid" style="grid-template-columns:repeat({{ min($urgentNotices->count(),2) }},1fr);">
                            @foreach($urgentNotices->take(4) as $un)
                            <div class="popup-preview-item">
                                @if($un->image)
                                    <img src="{{ $un->image }}" alt="{{ $un->title }}">
                                @else
                                    <div style="height:100px;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-size:24px;">📢</div>
                                @endif
                                <div class="popup-preview-caption">
                                    <small>{{ strtoupper($un->category) }}</small>
                                    <p>{{ Str::limit($un->title, 40) }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <div class="adm-list-header">
                    <h3>🚨 Urgent Popup Notices</h3>
                </div>

                @if($urgentNotices->count() === 0)
                <div class="adm-empty">
                    🔕 No urgent popup notices set.<br>
                    <span style="font-size:12px;margin-top:6px;display:block;">Use the "Set Popup" button on any notice, or check "Mark as Urgent Popup" when creating a notice.</span>
                </div>
                @else
                @foreach($urgentNotices as $un)
                <div class="notice-row is-urgent" id="urgent-row-{{ $un->id }}">
                    <div class="notice-row-body">
                        <div class="notice-row-title">{{ $un->title }}</div>
                        <div class="notice-row-meta">
                            <span class="cat-badge {{ $un->category }}">{{ $un->category }}</span>
                            <span>📅 {{ $un->date ?? $un->created_at->toDateString() }}</span>
                            <span class="urgent-badge">🚨 Active Popup</span>
                        </div>
                        @if($un->image)
                        <div style="margin-top:8px;">
                            <img src="{{ $un->image }}" style="height:60px;width:auto;border-radius:6px;object-fit:cover;" alt="{{ $un->title }}">
                        </div>
                        @endif
                    </div>
                    <div class="notice-row-actions">
                        <button class="btn-edit" onclick="loadEdit(
                            {{ $un->id }},
                            '{{ addslashes($un->title) }}',
                            '{{ $un->category }}',
                            '{{ $un->date ?? $un->created_at->toDateString() }}',
                            '{{ addslashes($un->short) }}',
                            '{{ addslashes($un->details) }}',
                            '{{ addslashes($un->image ?? '') }}',
                            true
                        )">✎ Edit</button>

                        <form method="POST" action="{{ route('admin.notices.toggleUrgent', $un->id) }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn-toggle-urgent is-urgent">🚨 Remove Popup</button>
                        </form>

                        <button class="btn-delete" onclick="confirmDelete({{ $un->id }}, '{{ addslashes($un->title) }}')">🗑 Delete</button>
                    </div>
                </div>
                @endforeach
                @endif
            </div>

        </div>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="adm-modal-backdrop" id="deleteModal">
    <div class="adm-modal">
        <div class="icon">🗑</div>
        <h4>Delete Notice?</h4>
        <p id="deleteModalMsg">This action cannot be undone.</p>
        <div class="adm-modal-actions">
            <button class="btn-modal-cancel" onclick="closeDeleteModal()">Cancel</button>
            <button class="btn-modal-delete" id="confirmDeleteBtn">Yes, Delete</button>
        </div>
    </div>
</div>

@foreach($notices as $notice)
    @if(!str_starts_with((string)$notice->id, 'h'))
    <form id="deleteForm-{{ $notice->id }}" action="{{ route('admin.notices.destroy', $notice->id) }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    @endif
@endforeach

<script>
/* ── TABS ── */
function switchTab(tab) {
    document.getElementById('panel-all').style.display    = tab === 'all'    ? '' : 'none';
    document.getElementById('panel-urgent').style.display = tab === 'urgent' ? '' : 'none';
    document.getElementById('tab-all').classList.toggle('active',    tab === 'all');
    document.getElementById('tab-urgent').classList.toggle('active', tab === 'urgent');
}

/* ── URGENT TOGGLE LIVE FEEDBACK IN FORM ── */
document.getElementById('createUrgentToggle').addEventListener('change', function() {
    const btn  = document.getElementById('createSubmitBtn');
    const head = document.getElementById('formHead');
    const badge = document.getElementById('modeBadge');
    if (this.checked) {
        btn.classList.add('urgent-submit');
        btn.textContent = '🚨 Post Urgent Notice';
        head.classList.add('urgent-head');
        badge.classList.add('urgent-mode');
        badge.innerHTML = '<span>🚨</span> URGENT MODE';
    } else {
        btn.classList.remove('urgent-submit');
        btn.textContent = '＋ Post Notice';
        head.classList.remove('urgent-head');
        badge.classList.remove('urgent-mode');
        badge.innerHTML = '<span>●</span> CREATE MODE';
    }
});

/* ── EDIT FORM ── */
function loadEdit(id, title, category, date, short, details, image, isUrgent) {
    document.getElementById('createForm').style.display = 'none';
    document.getElementById('editForm').style.display   = '';

    const badge = document.getElementById('modeBadge');
    const head  = document.getElementById('formHead');
    badge.classList.remove('urgent-mode');
    badge.classList.add('editing');
    badge.innerHTML = '<span>✎</span> EDIT MODE';
    document.getElementById('formPanelTitle').textContent = 'Edit Notice';
    head.classList.remove('urgent-head');

    document.getElementById('editForm').action      = `/admin/notices/${id}`;
    document.getElementById('editTitle').value      = title;
    document.getElementById('editCategory').value   = category;
    document.getElementById('editDate').value       = date;
    document.getElementById('editShort').value      = short;
    document.getElementById('editDetails').value    = details;
    document.getElementById('editImage').value      = image;
    document.getElementById('editUrgentToggle').checked = isUrgent;

    if (isUrgent) {
        document.getElementById('editSubmitBtn').style.background = 'var(--urgent)';
        head.classList.add('urgent-head');
    } else {
        document.getElementById('editSubmitBtn').style.background = 'var(--gold)';
    }

    document.querySelectorAll('.notice-row').forEach(r => r.classList.remove('highlight'));
    const row = document.getElementById('row-' + id) || document.getElementById('urgent-row-' + id);
    if (row) row.classList.add('highlight');

    document.getElementById('formPanel').scrollIntoView({ behavior:'smooth', block:'start' });
}

function cancelEdit() {
    document.getElementById('createForm').style.display = '';
    document.getElementById('editForm').style.display   = 'none';
    const badge = document.getElementById('modeBadge');
    const head  = document.getElementById('formHead');
    badge.classList.remove('editing','urgent-mode');
    badge.innerHTML = '<span>●</span> CREATE MODE';
    document.getElementById('formPanelTitle').textContent = 'Add New Notice';
    head.classList.remove('urgent-head');
    document.querySelectorAll('.notice-row').forEach(r => r.classList.remove('highlight'));
}

/* ── DELETE MODAL ── */
let pendingDeleteId = null;

function confirmDelete(id, title) {
    pendingDeleteId = id;
    document.getElementById('deleteModalMsg').textContent = `"${title}" will be permanently removed.`;
    document.getElementById('deleteModal').classList.add('open');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
    pendingDeleteId = null;
}
document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
    if (pendingDeleteId) document.getElementById('deleteForm-' + pendingDeleteId).submit();
});
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeDeleteModal(); cancelEdit(); }
});
</script>

@endsection
