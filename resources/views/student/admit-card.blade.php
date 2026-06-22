<!DOCTYPE html>
<html>
<head>
    <title>Admit Card</title>
    <style>
        body { font-family: Arial; }

        .card {
            width: 700px;
            border: 2px solid black;
            padding: 20px;
            margin: auto;
        }

        .header {
            text-align: center;
        }

        .qr {
            float: right;
        }
    </style>
</head>
<body>

<div class="card">

    <div class="header">
        <img src="https://saraswatidamak.edu.np/assets/icons/logo_for_navbar.png" width="80">
        <h2>Exam Admit Card</h2>
    </div>

    <p><b>Name:</b> {{ $student->student_name }}</p>
    <p><b>Student ID:</b> {{ $student->student_id }}</p>
    <p><b>Class:</b> {{ $student->class }}</p>
    <p><b>Stream:</b> {{ $student->stream }}</p>

    <div class="qr">
        {!! QrCode::size(120)->generate($qrData) !!}
    </div>

    <br><br>

    <p>__________________<br>Principal Signature</p>

</div>

</body>
</html>
