{{-- ✅ Fix --}}
@extends('layouts.main')

@section('title', 'Grievances')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="fas fa-comment-dots text-danger me-2"></i>Grievances</h4>
            <small class="text-muted">All submitted grievances from parents and students</small>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="fs-2 fw-bold text-dark">{{ $counts['total'] }}</div>
                <div class="text-muted small">Total</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center py-3 border-start border-warning border-3">
                <div class="fs-2 fw-bold text-warning">{{ $counts['pending'] }}</div>
                <div class="text-muted small">Pending</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center py-3 border-start border-info border-3">
                <div class="fs-2 fw-bold text-info">{{ $counts['in_review'] }}</div>
                <div class="text-muted small">In Review</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center py-3 border-start border-success border-3">
                <div class="fs-2 fw-bold text-success">{{ $counts['resolved'] }}</div>
                <div class="text-muted small">Resolved</div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Search</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Parent, student or contact..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <option value="pending"   {{ request('status') == 'pending'   ? 'selected' : '' }}>Pending</option>
                        <option value="in_review" {{ request('status') == 'in_review' ? 'selected' : '' }}>In Review</option>
                        <option value="resolved"  {{ request('status') == 'resolved'  ? 'selected' : '' }}>Resolved</option>
                        <option value="closed"    {{ request('status') == 'closed'    ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Category</label>
                    <select name="category" class="form-select form-select-sm">
                        <option value="">All Categories</option>
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-danger btn-sm w-100">Filter</button>
                    <a href="{{ route('admin.grievances.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Success Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Parent / Student</th>
                            <th>Class</th>
                            <th>Category</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grievances as $g)
                        <tr class="{{ $g->status === 'pending' ? 'table-warning' : '' }}">
                            <td class="ps-4 text-muted small">{{ $g->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $g->parent_name }}</div>
                                <small class="text-muted">{{ $g->student_name }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $g->class }}</span></td>
                            <td><span class="badge bg-secondary-subtle text-secondary">{{ $g->categoryLabel() }}</span></td>
                            <td class="small">{{ $g->contact_number }}</td>
                            <td>
                                <span class="badge bg-{{ $g->statusColor() }}-subtle text-{{ $g->statusColor() }} text-capitalize">
                                    {{ str_replace('_', ' ', $g->status) }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $g->created_at->format('d M Y') }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.grievances.show', $g) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="fas fa-inbox fs-2 d-block mb-2"></i>
                                No grievances found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($grievances->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $grievances->withQueryString()->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
