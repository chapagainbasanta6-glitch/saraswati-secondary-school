@extends('layouts.main')

@section('title', 'Grievance #' . $grievance->id)

@section('content')
<div class="container-fluid py-4">

    {{-- Back --}}
    <div class="mb-3">
        <a href="{{ route('admin.grievances.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Grievances
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- Left: Grievance Details --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                    <h6 class="fw-bold mb-0"><i class="fas fa-file-lines text-danger me-2"></i>Grievance #{{ $grievance->id }}</h6>
                    <span class="badge bg-{{ $grievance->statusColor() }} text-capitalize">
                        {{ str_replace('_', ' ', $grievance->status) }}
                    </span>
                </div>
                <div class="card-body p-4">

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">Parent / Guardian</div>
                            <div class="fw-semibold">{{ $grievance->parent_name }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">Student Name</div>
                            <div class="fw-semibold">{{ $grievance->student_name }}</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted small mb-1">Class</div>
                            <div class="fw-semibold">{{ $grievance->class }}</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted small mb-1">Contact</div>
                            <div class="fw-semibold">{{ $grievance->contact_number }}</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted small mb-1">Email</div>
                            <div class="fw-semibold">{{ $grievance->email ?? '—' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">Category</div>
                            <span class="badge bg-secondary-subtle text-secondary fs-6">{{ $grievance->categoryLabel() }}</span>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">Submitted On</div>
                            <div class="fw-semibold">{{ $grievance->created_at->format('d M Y, h:i A') }}</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="text-muted small mb-2 fw-semibold text-uppercase tracking-wide">Grievance Message</div>
                        <div class="bg-light rounded-3 p-3" style="white-space: pre-wrap;">{{ $grievance->message }}</div>
                    </div>

                    @if($grievance->attachment)
                    <div>
                        <div class="text-muted small mb-2 fw-semibold text-uppercase">Attachment</div>
                        <a href="{{ Storage::url($grievance->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-paperclip me-1"></i> View Attachment
                        </a>
                    </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- Right: Admin Response --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0"><i class="fas fa-reply text-primary me-2"></i>Admin Response</h6>
                </div>
                <div class="card-body p-4">

                    @if($grievance->admin_response)
                    <div class="alert alert-info mb-4">
                        <div class="small text-muted mb-1">Previous Response ({{ $grievance->responded_at?->format('d M Y') }})</div>
                        <div style="white-space: pre-wrap;">{{ $grievance->admin_response }}</div>
                    </div>
                    @endif

                    <form action="{{ route('admin.grievances.respond', $grievance) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Update Status</label>
                            <select name="status" class="form-select" required>
                                <option value="pending"   {{ $grievance->status == 'pending'   ? 'selected' : '' }}>⏳ Pending</option>
                                <option value="in_review" {{ $grievance->status == 'in_review' ? 'selected' : '' }}>🔍 In Review</option>
                                <option value="resolved"  {{ $grievance->status == 'resolved'  ? 'selected' : '' }}>✅ Resolved</option>
                                <option value="closed"    {{ $grievance->status == 'closed'    ? 'selected' : '' }}>🔒 Closed</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Response / Note</label>
                            <textarea name="admin_response" rows="5" class="form-control"
                                      placeholder="Write a response or internal note...">{{ old('admin_response', $grievance->admin_response) }}</textarea>
                            <div class="form-text">This is for internal record. Contact the parent directly by phone/email.</div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary fw-semibold">
                                <i class="fas fa-save me-1"></i> Save Response
                            </button>
                        </div>
                    </form>

                    {{-- Delete --}}
                    <hr class="my-4">
                    <form action="{{ route('admin.grievances.destroy', $grievance) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this grievance? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="fas fa-trash me-1"></i> Delete Grievance
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
