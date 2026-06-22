@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Result Entry</h2>

    <p>Stream: {{ $stream }}</p>
    <p>Class: {{ $class }}</p>

    <form method="POST" action="{{ route('teacher.result.store') }}">
        @csrf

        <table border="1" cellpadding="10">
            <tr>
                <th>Student</th>
                <th>Theory</th>
                <th>Practical</th>
            </tr>

            @foreach($students as $student)
                <tr>
                    <td>
                        {{ $student->name }}
                        <input type="hidden" name="student_id[]" value="{{ $student->id }}">
                    </td>

                    <td>
                        <input type="number" name="theory[]" value="0">
                    </td>

                    <td>
                        <input type="number" name="practical[]" value="0">
                    </td>
                </tr>
            @endforeach
        </table>

        <input type="hidden" name="class" value="{{ $class }}">

        <button type="submit">Save Results</button>
    </form>
</div>
@endsection
