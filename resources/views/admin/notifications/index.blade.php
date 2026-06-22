{{-- resources/views/admin/notifications/index.blade.php --}}
@extends('layouts.main')

@section('title', 'Popup Notifications')

@section('content')
<div class="container-fluid py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- ── Left: Compose form ─────────────────────────────── --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fa fa-bell me-2 text-primary"></i>Send New Notification
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.notifications.store') }}" method="POST" id="notifForm">
                        @csrf

                        {{-- Type picker --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Notification Type</label>
                            <div class="row g-2" id="typePicker">
                                @foreach([
                                    ['holiday', 'fa-calendar-times', 'Holiday',      'School closed',      'primary'],
                                    ['event',   'fa-star',           'Event',         'Functions & fests',  'danger'],
                                    ['exam',    'fa-pencil',         'Exam Notice',   'Tests & schedules',  'success'],
                                    ['general', 'fa-bullhorn',       'General',       'Any announcement',   'purple'],
                                ] as [$val, $icon, $name, $sub, $color])
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="type" id="type_{{ $val }}"
                                           value="{{ $val }}" {{ old('type', 'holiday') === $val ? 'checked' : '' }}
                                           onchange="handleTypeChange(this)">
                                    <label class="btn btn-outline-{{ $color }} w-100 text-start py-2 px-3 type-label" for="type_{{ $val }}">
                                        <i class="fa {{ $icon }} mb-1 d-block" style="font-size:1.1rem"></i>
                                        <span class="fw-semibold d-block" style="font-size:.85rem">{{ $name }}</span>
                                        <span class="text-muted d-block" style="font-size:.72rem">{{ $sub }}</span>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            @error('type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        {{-- Holiday kind (shown only when type = holiday) --}}
                        <div class="mb-3" id="holidayKindSection" style="{{ old('type','holiday') !== 'holiday' ? 'display:none' : '' }}">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Holiday Category</label>
                            <div class="d-flex flex-column gap-2">
                                <div class="form-check border rounded p-3 {{ old('holiday_kind','full') === 'full' ? 'border-primary bg-primary bg-opacity-10' : '' }}" id="kindFullWrap">
                                    <input class="form-check-input" type="radio" name="holiday_kind"
                                           id="kind_full" value="full"
                                           {{ old('holiday_kind','full') === 'full' ? 'checked' : '' }}
                                           onchange="highlightKind(this)">
                                    <label class="form-check-label w-100" for="kind_full">
                                        <span class="fw-semibold d-block" style="font-size:.85rem">
                                            <i class="fa fa-building me-1 text-danger"></i>Full Administrative Holiday
                                        </span>
                                        <span class="text-muted" style="font-size:.75rem">
                                            School <strong>and</strong> admin office both closed — live status shows <span class="badge bg-danger">Closed Today</span>
                                        </span>
                                    </label>
                                </div>
                                <div class="form-check border rounded p-3 {{ old('holiday_kind') === 'partial' ? 'border-warning bg-warning bg-opacity-10' : '' }}" id="kindPartialWrap">
                                    <input class="form-check-input" type="radio" name="holiday_kind"
                                           id="kind_partial" value="partial"
                                           {{ old('holiday_kind') === 'partial' ? 'checked' : '' }}
                                           onchange="highlightKind(this)">
                                    <label class="form-check-label w-100" for="kind_partial">
                                        <span class="fw-semibold d-block" style="font-size:.85rem">
                                            <i class="fa fa-user-circle me-1 text-warning"></i>Admin Open, School Closed
                                        </span>
                                        <span class="text-muted" style="font-size:.75rem">
                                            Students off, office operational — live status shows <span class="badge bg-warning text-dark">Admin Open</span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                            @error('holiday_kind')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        {{-- Title --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   placeholder="e.g. Dashain Holiday Notice"
                                   value="{{ old('title') }}" maxlength="100">
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Message --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Message</label>
                            <textarea name="message" rows="3"
                                      class="form-control @error('message') is-invalid @enderror"
                                      placeholder="Write your announcement here…"
                                      maxlength="500">{{ old('message') }}</textarea>
                            <div class="text-end text-muted" style="font-size:.75rem">
                                <span id="charCount">0</span> / 500
                            </div>
                            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Dates --}}
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold small text-muted text-uppercase">From Date</label>
                                <input type="date" name="date_from" class="form-control"
                                       value="{{ old('date_from', now()->toDateString()) }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold small text-muted text-uppercase">
                                    To Date <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <input type="date" name="date_to" class="form-control"
                                       value="{{ old('date_to') }}">
                            </div>
                        </div>

                        {{-- Active toggle --}}
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active"
                                       id="isActive" value="1" checked>
                                <label class="form-check-label" for="isActive">
                                    Show immediately on homepage
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="fa fa-send me-2"></i>Send Popup to Homepage
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ── Right: Notification list ───────────────────────── --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fa fa-list me-2 text-secondary"></i>All Notifications
                    </h5>
                    <span class="badge bg-secondary">{{ $notifications->total() }} total</span>
                </div>
                <div class="card-body p-0">
                    @forelse($notifications as $notif)
                    <div class="d-flex align-items-start gap-3 px-4 py-3 border-bottom {{ !$notif->is_active ? 'bg-light opacity-75' : '' }}">
                        {{-- Color dot --}}
                        <div class="mt-1 flex-shrink-0" style="
                            width:10px;height:10px;border-radius:50%;margin-top:6px;
                            background:{{ $notif->type_color }}">
                        </div>

                        {{-- Body --}}
                        <div class="flex-grow-1 min-width-0">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="fw-semibold">{{ $notif->title }}</span>
                                <span class="badge" style="background:{{ $notif->type_color }};font-size:.7rem">
                                    {{ $notif->type_label }}
                                </span>
                                @if(!$notif->is_active)
                                    <span class="badge bg-secondary" style="font-size:.7rem">Inactive</span>
                                @endif
                            </div>
                            <p class="mb-1 text-muted small mt-1">{{ Str::limit($notif->message, 90) }}</p>
                            <div class="text-muted" style="font-size:.75rem">
                                @if($notif->date_from)
                                    <i class="fa fa-calendar me-1"></i>
                                    {{ $notif->date_from->format('d M Y') }}
                                    @if($notif->date_to && $notif->date_to != $notif->date_from)
                                        – {{ $notif->date_to->format('d M Y') }}
                                    @endif
                                    &nbsp;·&nbsp;
                                @endif
                                Sent {{ $notif->created_at->diffForHumans() }}
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="d-flex gap-1 flex-shrink-0">
                            <form action="{{ route('admin.notifications.toggle', $notif) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="btn btn-sm {{ $notif->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                    title="{{ $notif->is_active ? 'Deactivate' : 'Activate' }}">
                                    <i class="fa {{ $notif->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.notifications.destroy', $notif) }}" method="POST"
                                  onsubmit="return confirm('Delete this notification?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-muted">
                        <i class="fa fa-bell-slash" style="font-size:2rem"></i>
                        <p class="mt-2">No notifications yet. Send one using the form.</p>
                    </div>
                    @endforelse
                </div>
                @if($notifications->hasPages())
                <div class="card-footer bg-white">
                    {{ $notifications->links() }}
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

<script>
function handleTypeChange(radio) {
    const section = document.getElementById('holidayKindSection');
    section.style.display = radio.value === 'holiday' ? '' : 'none';
}

function highlightKind(radio) {
    document.getElementById('kindFullWrap').classList.remove('border-primary','bg-primary','bg-opacity-10','border-warning','bg-warning','bg-opacity-10');
    document.getElementById('kindPartialWrap').classList.remove('border-primary','bg-primary','bg-opacity-10','border-warning','bg-warning','bg-opacity-10');
    if (radio.value === 'full') {
        document.getElementById('kindFullWrap').classList.add('border-primary','bg-primary','bg-opacity-10');
    } else {
        document.getElementById('kindPartialWrap').classList.add('border-warning','bg-warning','bg-opacity-10');
    }
}

const msgArea = document.querySelector('textarea[name=message]');
const counter = document.getElementById('charCount');
if (msgArea) {
    counter.textContent = msgArea.value.length;
    msgArea.addEventListener('input', () => counter.textContent = msgArea.value.length);
}
</script>
@endsection
