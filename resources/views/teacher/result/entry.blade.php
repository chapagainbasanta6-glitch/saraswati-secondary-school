@extends('layouts.main')

@section('content')

<div class="container py-5">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-lg border-0">

        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-0">Result Entry Panel</h3>
            </div>
            <div class="text-end">
                <small>Teacher: {{ auth()->user()->name }}</small><br>
                <small>Subject: {{ $subject }}</small>
            </div>
        </div>

        <div class="card-body">

            {{-- TOP MARKS SETTINGS --}}
            <div class="row mb-4">

                <div class="col-md-3">
                    <label class="form-label fw-bold">Total Theory Marks</label>
                    <input type="number" id="totalTheory" class="form-control" value="75">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">Total Practical Marks</label>
                    <input type="number" id="totalPractical" class="form-control" value="25">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">Pass Marks</label>
                    <input type="number" id="passMarks" class="form-control" value="40">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">Exam Type</label>
                    <input type="text" name="exam_type" form="resultForm" class="form-control" placeholder="First Term / Final">
                </div>

            </div>

            {{-- STREAM CLASS SUBJECT INFO --}}
            <div class="mb-4">
                <h5>Stream: <span class="badge bg-primary">{{ ucfirst($stream) }}</span></h5>
                <h5>Class: <span class="badge bg-success">{{ $class }}</span></h5>
                <h5>Subject: <span class="badge bg-dark">{{ $subject }}</span></h5>
            </div>

            {{-- RESULT FORM --}}
            <form method="POST" action="{{ route('teacher.result.store') }}" id="resultForm">

                @csrf

                <input type="hidden" name="class" value="{{ $class }}">
                <input type="hidden" name="stream" value="{{ $stream }}">
                <input type="hidden" name="subject" value="{{ $subject }}">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th width="5%">#</th>
                                <th width="25%">Student Name</th>
                                <th width="15%">Theory</th>
                                <th width="15%">Practical</th>
                                <th width="15%">Total</th>
                                <th width="10%">Grade</th>
                                <th width="15%">Result</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($students as $index => $student)

                            <tr>

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>{{ $student->name }}</strong>
                                </td>

                                {{-- THEORY — prefilled if exists --}}
                                <td>
                                    <input type="number"
                                           name="marks[{{ $student->id }}][theory]"
                                           class="form-control theory"
                                           min="0"
                                           value="{{ $existingResults[$student->id] ?? '' }}"
                                           required>
                                </td>

                                {{-- PRACTICAL — prefilled if exists --}}
                                <td>
                                    <input type="number"
                                           name="marks[{{ $student->id }}][practical]"
                                           class="form-control practical"
                                           min="0"
                                           value="{{ $existingPractical[$student->id] ?? '' }}"
                                           required>
                                </td>

                                {{-- TOTAL (auto calculated) --}}
                                <td>
                                    <input type="text" class="form-control total" readonly>
                                </td>

                                {{-- GRADE (auto calculated) --}}
                                <td>
                                    <input type="text" class="form-control grade" readonly>
                                </td>

                                {{-- RESULT STATUS (auto calculated) --}}
                                <td>
                                    <input type="text" class="form-control resultStatus" readonly>
                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="7" class="text-center text-danger">
                                    No students found.
                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-success px-5">
                        Save Results
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

{{-- AUTO CALCULATION SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    function calculateRow(row) {
        let theory    = parseFloat(row.querySelector('.theory').value)    || 0;
        let practical = parseFloat(row.querySelector('.practical').value) || 0;
        let total     = theory + practical;

        row.querySelector('.total').value = total;

        let grade;
        if      (total >= 90) grade = 'A+';
        else if (total >= 80) grade = 'A';
        else if (total >= 70) grade = 'B+';
        else if (total >= 60) grade = 'B';
        else if (total >= 50) grade = 'C+';
        else if (total >= 40) grade = 'C';
        else if (total >= 35) grade = 'D';
        else                  grade = 'NG';

        let passMarks = parseFloat(document.getElementById('passMarks').value) || 40;
        let result    = total >= passMarks ? 'PASS' : 'FAIL';

        row.querySelector('.grade').value        = grade;
        row.querySelector('.resultStatus').value = result;
    }

    // Listen for input changes
    document.querySelectorAll('tbody tr').forEach(function(row) {
        row.querySelectorAll('.theory, .practical').forEach(function(input) {
            input.addEventListener('input', function() {
                calculateRow(row);
            });
        });
    });

    // Auto-calculate prefilled rows on page load
    document.querySelectorAll('tbody tr').forEach(function(row) {
        let theory    = parseFloat(row.querySelector('.theory').value)    || 0;
        let practical = parseFloat(row.querySelector('.practical').value) || 0;
        if (theory > 0 || practical > 0) {
            calculateRow(row);
        }
    });

});
</script>

@endsection
