<!DOCTYPE html>
<html>
<head>
    <title>Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>All Results</h2>

<a href="/admin/results/create" class="btn btn-success mb-3">Add Result</a>

@foreach($results as $result)
    <div class="border p-2 mb-2">
        <b>{{ $result->student_name }}</b> |
        Roll: {{ $result->roll_no }} |
        Class: {{ $result->class }} |
        Grade: {{ $result->grade }}
    </div>
@endforeach

</div>

</body>
</html>
