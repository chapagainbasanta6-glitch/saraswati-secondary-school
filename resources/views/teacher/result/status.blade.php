@extends('layouts.main')
@section('content')
<div class="container py-5">
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Result Publish Status — Class {{ $class }} ({{ ucfirst($stream) }})</h4>
        </div>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr><th>Subject</th><th>Status</th></tr>
                </thead>
                <tbody>
                @foreach($subjects as $subject)
                    <tr>
                        <td>{{ $subject }}</td>
                        <td>
                            @if(in_array($subject, $uploadedSubjects))
                                <span class="badge bg-success">✅ Uploaded</span>
                            @else
                                <span class="badge bg-danger">❌ Not Uploaded</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            @if($isPublished)
                <div class="alert alert-success fw-bold">
                    ✅ Results are already published for this class.
                </div>
            @elseif($allUploaded)
                <form method="POST" action="{{ route('teacher.result.publish', [$stream, $class]) }}">
                    @csrf
                    <button class="btn btn-success btn-lg">
                        🚀 Publish Results to Students
                    </button>
                </form>
            @else
                <div class="alert alert-warning">
                    ⚠️ Cannot publish yet. All {{ count($subjects) }} subjects must be uploaded first.
                    ({{ count($uploadedSubjects) }}/{{ count($subjects) }} uploaded)
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
