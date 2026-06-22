<!DOCTYPE html>
<html>
<head>
    <title>Add Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Add Result</h2>

<form method="POST" action="/admin/results/store">
    @csrf

    <input name="student_name" class="form-control mb-2" placeholder="Student Name">
    <input name="roll_no" class="form-control mb-2" placeholder="Roll No">
    <input name="class" class="form-control mb-2" placeholder="Class">
    <input name="grade" class="form-control mb-2" placeholder="Grade">

    <button class="btn btn-primary">Save</button>
</form>

</div>

</body>
</html>
