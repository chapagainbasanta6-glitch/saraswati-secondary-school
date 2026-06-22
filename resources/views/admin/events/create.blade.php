@extends('layouts.main')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@400;500;600;700&display=swap');

:root {
    --ink:     #0d1117;
    --ink2:    #1c2333;
    --paper:   #f7f6f3;
    --gold:    #c9820a;
    --gold-lt: #f5e6c8;
    --red:     #c0392b;
    --red-lt:  #fdecea;
    --green:   #1a7f4b;
    --green-lt:#e6f4ed;
    --border:  #e2e0db;
    --muted:   #6b7280;
    --card:    #ffffff;
    --shadow:  0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.06);
    --shadow-lg: 0 8px 32px rgba(0,0,0,0.12);
}

* { box-sizing: border-box; margin: 0; padding: 0; }

.adm-wrap {
    font-family: 'DM Sans', sans-serif;
    background: var(--paper);
    min-height: 100vh;
    padding: 0 0 80px;
}

.adm-header {
    background: var(--ink);
    padding: 32px 40px 28px;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    border-bottom: 3px solid var(--gold);
}

.adm-header-left h1 {
    font-family: 'Instrument Serif', serif;
    font-size: 32px;
    color: #fff;
    line-height: 1.1;
    letter-spacing: -0.3px;
}

.adm-header-left h1 em { color: var(--gold); font-style: italic; }
.adm-header-left p { color: rgba(255,255,255,0.45); font-size: 13px; margin-top: 5px; }

.adm-count-pill {
    background: rgba(201,130,10,0.2);
    border: 1px solid rgba(201,130,10,0.4);
    color: #f5c842;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 14px;
    border-radius: 20px;
    letter-spacing: 0.06em;
}

.adm-alert {
    margin: 20px 40px 0;
    padding: 14px 20px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideIn 0.3s ease;
}
@keyframes slideIn { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }
.adm-alert-success { background: var(--green-lt); color: var(--green); border: 1px solid #a7d9bc; }
.adm-alert-error   { background: var(--red-lt);   color: var(--red);   border: 1px solid #f5b7b1; }

.adm-body {
    display: grid;
    grid-template-columns: 400px 1fr;
    gap: 28px;
    padding: 32px 40px 0;
    align-items: start;
}

@media(max-width:900px) {
    .adm-body { grid-template-columns: 1fr; padding: 20px 20px 0; }
    .adm-header { padding: 24px 20px 20px; }
    .adm-alert { margin: 16px 20px 0; }
}

.adm-form-panel {
    background: var(--card);
    border-radius: 16px;
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    overflow: hidden;
    position: sticky;
    top: 20px;
}

.adm-form-head {
    background: var(--ink2);
    padding: 20px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.adm-form-head h3 { font-family: 'Instrument Serif', serif; font-size: 18px; color: #fff; }
.adm-form-head span { font-size: 20px; }
.adm-form-body { padding: 24px; }

.adm-field { margin-bottom: 18px; }

.adm-field label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--muted);
    margin-bottom: 7px;
}

.adm-field input,
.adm-field textarea {
    width: 100%;
    padding: 11px 14px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-size: 14px;
    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
    background: var(--paper);
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
}

.adm-field input:focus,
.adm-field textarea:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(201,130,10,0.12);
    background: #fff;
}

.adm-field textarea { resize: vertical; min-height: 90px; }

.img-preview {
    margin-top: 10px;
    border-radius: 10px;
    overflow: hidden;
    height: 140px;
    background: var(--paper);
    border: 1.5px dashed var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    color: var(--muted);
    transition: 0.3s;
}

.img-preview img { width: 100%; height: 100%; object-fit: cover; display: none; }
.img-preview img.loaded { display: block; }

.adm-form-actions { display: flex; gap: 10px; margin-top: 4px; }

.btn-adm-submit {
    flex: 1;
    padding: 13px;
    background: var(--ink);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    transition: background 0.2s, transform 0.1s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
}

.btn-adm-submit:hover { background: var(--gold); }
.btn-adm-submit:active { transform: scale(0.98); }

.btn-adm-cancel {
    padding: 13px 18px;
    background: var(--paper);
    color: var(--muted);
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    transition: 0.2s;
    display: none;
}

.btn-adm-cancel.visible { display: block; }
.btn-adm-cancel:hover { border-color: var(--red); color: var(--red); }

.mode-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    margin-bottom: 18px;
    background: var(--green-lt);
    color: var(--green);
    border: 1px solid #a7d9bc;
    transition: 0.2s;
}

.mode-badge.editing { background: var(--gold-lt); color: var(--gold); border-color: #e6c96a; }

.adm-list-panel { display: flex; flex-direction: column; gap: 16px; }

.adm-list-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.adm-list-header h3 { font-family: 'Instrument Serif', serif; font-size: 22px; color: var(--ink); }

.adm-search { position: relative; flex: 1; max-width: 260px; }

.adm-search input {
    width: 100%;
    padding: 9px 14px 9px 36px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    background: var(--card);
    outline: none;
    transition: border-color 0.2s;
}

.adm-search input:focus { border-color: var(--gold); }

.adm-search::before {
    content: '🔍';
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 13px;
    pointer-events: none;
}

.event-row {
    background: var(--card);
    border-radius: 14px;
    border: 1.5px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
    display: grid;
    grid-template-columns: 120px 1fr auto;
    align-items: stretch;
    transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
    animation: rowIn 0.35s ease both;
}

@keyframes rowIn { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }

.event-row:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); border-color: #c8c4bb; }
.event-row.highlight { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(201,130,10,0.15); }

.event-row-img { width: 120px; height: 100%; min-height: 90px; object-fit: cover; display: block; }

.event-row-img-placeholder {
    width: 120px;
    background: var(--paper);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: var(--border);
}

.event-row-body {
    padding: 14px 18px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 4px;
    min-width: 0;
}

.event-row-title { font-size: 15px; font-weight: 700; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.event-row-date  { font-size: 12px; color: var(--muted); display: flex; align-items: center; gap: 5px; }
.event-row-desc  { font-size: 12.5px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px; }

.event-row-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 14px 16px;
    justify-content: center;
    border-left: 1px solid var(--border);
    background: var(--paper);
}

.btn-edit, .btn-delete {
    padding: 7px 16px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    border: 1.5px solid transparent;
    transition: all 0.18s;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn-edit   { background: var(--gold-lt); color: var(--gold); border-color: #e6c96a; }
.btn-edit:hover { background: var(--gold); color: #fff; }
.btn-delete { background: var(--red-lt); color: var(--red); border-color: #f5b7b1; }
.btn-delete:hover { background: var(--red); color: #fff; }

.adm-empty {
    text-align: center;
    padding: 60px 20px;
    background: var(--card);
    border-radius: 14px;
    border: 1.5px dashed var(--border);
}

.adm-empty div { font-size: 48px; margin-bottom: 12px; }
.adm-empty h4  { font-family: 'Instrument Serif', serif; font-size: 20px; color: var(--ink); }
.adm-empty p   { color: var(--muted); font-size: 13px; margin-top: 5px; }

.adm-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(3px);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.adm-modal-backdrop.open { display: flex; }

.adm-modal {
    background: var(--card);
    border-radius: 20px;
    padding: 36px 32px;
    max-width: 400px;
    width: 100%;
    box-shadow: var(--shadow-lg);
    animation: popIn 0.25s cubic-bezier(0.34,1.5,0.64,1);
    text-align: center;
}

@keyframes popIn { from{opacity:0;transform:scale(0.88)} to{opacity:1;transform:scale(1)} }

.adm-modal .icon { font-size: 44px; margin-bottom: 12px; }
.adm-modal h4    { font-family:'Instrument Serif',serif; font-size:22px; color:var(--ink); margin-bottom:8px; }
.adm-modal p     { color:var(--muted); font-size:13.5px; margin-bottom:24px; line-height:1.6; }
.adm-modal-actions { display:flex; gap:12px; justify-content:center; }

.btn-modal-cancel {
    padding: 11px 24px;
    background: var(--paper);
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    transition: 0.2s;
}
.btn-modal-cancel:hover { border-color: var(--ink); }

.btn-modal-delete {
    padding: 11px 24px;
    background: var(--red);
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    font-family: 'DM Sans', sans-serif;
    color: #fff;
    cursor: pointer;
    transition: 0.2s;
}
.btn-modal-delete:hover { background: #a93226; }

::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: var(--paper); }
::-webkit-scrollbar-thumb { background: var(--border); border-radius: 6px; }
</style>

<div class="adm-wrap">

    <div class="adm-header">
        <div class="adm-header-left">
            <h1>Events <em>Management</em></h1>
            <p>Create, edit and delete school events from this panel</p>
        </div>
        <span class="adm-count-pill" id="eventCountPill">
            {{ $events->count() }} {{ Str::plural('Event', $events->count()) }}
        </span>
    </div>

    @if(session('success'))
        <div class="adm-alert adm-alert-success">✅ {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="adm-alert adm-alert-error">⚠ {{ $errors->first() }}</div>
    @endif

    <div class="adm-body">

        {{-- FORM PANEL --}}
        <div class="adm-form-panel" id="formPanel">
            <div class="adm-form-head">
                <h3 id="formPanelTitle">Add New Event</h3>
                <span id="formPanelIcon">✨</span>
            </div>
            <div class="adm-form-body">

                <div class="mode-badge" id="modeBadge">
                    <span>●</span> CREATE MODE
                </div>

                {{-- CREATE FORM --}}
                <form id="createForm" action="{{ route('admin.events.store') }}" method="POST">
                    @csrf
                    <div class="adm-field">
                        <label>Event Title *</label>
                        <input type="text" name="title" placeholder="e.g. Annual Sports Day 2083"
                               value="{{ old('title') }}" required>
                    </div>
                    <div class="adm-field">
                        <label>Nepali Date Label</label>
                        <input type="text" name="nepali_date" placeholder="e.g. 5th Jestha 2083"
                               value="{{ old('nepali_date') }}">
                    </div>
                    <div class="adm-field">
                        <label>English Date *</label>
                        <input type="date" name="event_date" value="{{ old('event_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="adm-field">
                        <label>Description</label>
                        <textarea name="description" placeholder="Brief description of the event...">{{ old('description') }}</textarea>
                    </div>
                    <div class="adm-field">
                        <label>Image URL</label>
                        <input type="url" name="image" id="createImageUrl"
                               placeholder="https://example.com/photo.jpg"
                               value="{{ old('image') }}">
                        <div class="img-preview" id="createPreview">
                            <img id="createPreviewImg" src="" alt="Preview">
                            <span id="createPreviewText">Image preview will appear here</span>
                        </div>
                    </div>
                    <div class="adm-form-actions">
                        <button type="submit" class="btn-adm-submit">
                            <span>＋</span> Create Event
                        </button>
                        <button type="button" class="btn-adm-cancel" id="cancelEditBtn"
                                onclick="cancelEdit()">Cancel</button>
                    </div>
                </form>

                {{-- EDIT FORM --}}
                <form id="editForm" action="" method="POST" style="display:none;">
                    @csrf
                    @method('PUT')
                    <div class="adm-field">
                        <label>Event Title *</label>
                        <input type="text" name="title" id="editTitle" required>
                    </div>
                    <div class="adm-field">
                        <label>Nepali Date Label</label>
                        <input type="text" name="nepali_date" id="editNepaliDate">
                    </div>
                    <div class="adm-field">
                        <label>English Date *</label>
                        <input type="date" name="event_date" id="editDate" required>
                    </div>
                    <div class="adm-field">
                        <label>Description</label>
                        <textarea name="description" id="editDescription"></textarea>
                    </div>
                    <div class="adm-field">
                        <label>Image URL</label>
                        <input type="url" name="image" id="editImageUrl">
                        <div class="img-preview" id="editPreview">
                            <img id="editPreviewImg" src="" alt="Preview">
                            <span id="editPreviewText">Image preview will appear here</span>
                        </div>
                    </div>
                    <div class="adm-form-actions">
                        <button type="submit" class="btn-adm-submit" style="background:var(--gold);">
                            <span>✎</span> Save Changes
                        </button>
                        <button type="button" class="btn-adm-cancel visible"
                                onclick="cancelEdit()">Cancel</button>
                    </div>
                </form>

            </div>
        </div>

        {{-- EVENTS LIST --}}
        <div class="adm-list-panel">
            <div class="adm-list-header">
                <h3>All Events</h3>
                <div class="adm-search">
                    <input type="text" id="adminSearch" placeholder="Search events..." oninput="filterEvents()">
                </div>
            </div>

            <div id="eventsListWrap">
                @forelse($events as $event)
                <div class="event-row" id="row-{{ $event->id }}"
                     data-title="{{ strtolower($event->title) }}"
                     data-desc="{{ strtolower($event->description ?? '') }}">

                    @if($event->image)
                        <img class="event-row-img" src="{{ $event->image }}" alt="{{ $event->title }}"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                        <div class="event-row-img-placeholder" style="display:none;">📷</div>
                    @else
                        <div class="event-row-img-placeholder">📷</div>
                    @endif

                    <div class="event-row-body">
                        <div class="event-row-title">{{ $event->title }}</div>
                        <div class="event-row-date">
                            📅
                            @if($event->nepali_date ?? null)
                                {{ $event->nepali_date }} &nbsp;·&nbsp;
                            @endif
                            {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                        </div>
                        @if($event->description)
                            <div class="event-row-desc">{{ $event->description }}</div>
                        @endif
                    </div>

                    <div class="event-row-actions">
                        <button class="btn-edit" onclick="loadEdit(
                            {{ $event->id }},
                            '{{ addslashes($event->title) }}',
                            '{{ addslashes($event->nepali_date ?? '') }}',
                            '{{ $event->event_date }}',
                            '{{ addslashes($event->description ?? '') }}',
                            '{{ addslashes($event->image ?? '') }}'
                        )">✎ Edit</button>

                        <button class="btn-delete" onclick="confirmDelete({{ $event->id }}, '{{ addslashes($event->title) }}')">
                            🗑 Delete
                        </button>
                    </div>

                </div>
                @empty
                <div class="adm-empty" id="emptyState">
                    <div>🗓</div>
                    <h4>No events yet</h4>
                    <p>Add your first event using the form on the left.</p>
                </div>
                @endforelse
            </div>

            <div id="noResults" style="display:none;" class="adm-empty">
                <div>🔍</div>
                <h4>No events found</h4>
                <p>Try a different search term.</p>
            </div>
        </div>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="adm-modal-backdrop" id="deleteModal">
    <div class="adm-modal">
        <div class="icon">🗑</div>
        <h4>Delete Event?</h4>
        <p id="deleteModalMsg">This action cannot be undone.</p>
        <div class="adm-modal-actions">
            <button class="btn-modal-cancel" onclick="closeDeleteModal()">Cancel</button>
            <button class="btn-modal-delete" id="confirmDeleteBtn">Yes, Delete</button>
        </div>
    </div>
</div>

@foreach($events as $event)
<form id="deleteForm-{{ $event->id }}" action="{{ route('admin.events.destroy', $event->id) }}" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>
@endforeach

<script>
function setupPreview(inputId, imgId, textId) {
    const input = document.getElementById(inputId);
    const img   = document.getElementById(imgId);
    const text  = document.getElementById(textId);
    if (!input) return;
    input.addEventListener('input', () => {
        const url = input.value.trim();
        if (url) {
            img.src = url;
            img.onload  = () => { img.classList.add('loaded'); text.style.display = 'none'; };
            img.onerror = () => { img.classList.remove('loaded'); text.style.display = ''; };
        } else {
            img.classList.remove('loaded');
            img.src = '';
            text.style.display = '';
        }
    });
}

setupPreview('createImageUrl', 'createPreviewImg', 'createPreviewText');
setupPreview('editImageUrl',   'editPreviewImg',   'editPreviewText');

function loadEdit(id, title, nepaliDate, date, description, image) {
    document.getElementById('createForm').style.display = 'none';
    document.getElementById('editForm').style.display   = '';
    document.getElementById('cancelEditBtn').classList.add('visible');

    const badge = document.getElementById('modeBadge');
    badge.classList.add('editing');
    badge.innerHTML = '<span>✎</span> EDIT MODE';
    document.getElementById('formPanelTitle').textContent = 'Edit Event';
    document.getElementById('formPanelIcon').textContent  = '✎';

    document.getElementById('editForm').action = `/admin/events/${id}`;

    document.getElementById('editTitle').value       = title;
    document.getElementById('editNepaliDate').value  = nepaliDate;
    document.getElementById('editDate').value        = date;
    document.getElementById('editDescription').value = description;
    document.getElementById('editImageUrl').value    = image;

    document.getElementById('editImageUrl').dispatchEvent(new Event('input'));

    document.querySelectorAll('.event-row').forEach(r => r.classList.remove('highlight'));
    const row = document.getElementById('row-' + id);
    if (row) row.classList.add('highlight');

    document.getElementById('formPanel').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function cancelEdit() {
    document.getElementById('createForm').style.display = '';
    document.getElementById('editForm').style.display   = 'none';

    const badge = document.getElementById('modeBadge');
    badge.classList.remove('editing');
    badge.innerHTML = '<span>●</span> CREATE MODE';
    document.getElementById('formPanelTitle').textContent = 'Add New Event';
    document.getElementById('formPanelIcon').textContent  = '✨';

    document.querySelectorAll('.event-row').forEach(r => r.classList.remove('highlight'));
}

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
    if (pendingDeleteId) {
        document.getElementById('deleteForm-' + pendingDeleteId).submit();
    }
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

function filterEvents() {
    const q = document.getElementById('adminSearch').value.toLowerCase();
    const rows = document.querySelectorAll('.event-row');
    let visible = 0;

    rows.forEach(row => {
        const match = row.dataset.title.includes(q) || row.dataset.desc.includes(q);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
    });

    document.getElementById('noResults').style.display = visible === 0 ? '' : 'none';
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeDeleteModal();
        cancelEdit();
    }
});
</script>

@endsection
