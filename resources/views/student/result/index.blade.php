<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Results</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Poppins',sans-serif;
            background:#f4f7fb;
            color:#1e293b;
        }

        .topbar{
            background:#0f172a;
            color:white;
            padding:18px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .topbar h2{
            font-size:22px;
        }

        .topbar a{
            color:white;
            text-decoration:none;
            background:#2563eb;
            padding:10px 16px;
            border-radius:8px;
            font-size:14px;
        }

        .container{
            max-width:1100px;
            margin:40px auto;
            padding:0 20px;
        }

        .page-title{
            font-size:30px;
            font-weight:700;
            margin-bottom:8px;
        }

        .subtitle{
            color:#64748b;
            margin-bottom:30px;
        }

        .card{
            background:white;
            border-radius:16px;
            padding:25px;
            margin-bottom:25px;
            box-shadow:0 4px 20px rgba(0,0,0,0.06);
        }

        .card-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
            flex-wrap:wrap;
            gap:10px;
        }

        .card-header h3{
            font-size:20px;
        }

        .badge{
            background:#dbeafe;
            color:#1d4ed8;
            padding:6px 14px;
            border-radius:30px;
            font-size:13px;
            font-weight:600;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#0f172a;
            color:white;
            padding:14px;
            text-align:left;
            font-size:14px;
        }

        table td{
            padding:14px;
            border-bottom:1px solid #e2e8f0;
            font-size:14px;
        }

        .grade{
            font-weight:700;
        }

        .A{ color:#16a34a; }
        .B{ color:#2563eb; }
        .C{ color:#ea580c; }
        .D{ color:#dc2626; }

        .summary{
            margin-top:25px;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:20px;
        }

        .summary-box{
            background:#f8fafc;
            padding:20px;
            border-radius:14px;
            text-align:center;
        }

        .summary-box h4{
            color:#64748b;
            margin-bottom:10px;
            font-size:14px;
        }

        .summary-box .value{
            font-size:26px;
            font-weight:700;
            color:#0f172a;
        }

        .empty{
            text-align:center;
            background:white;
            padding:80px 20px;
            border-radius:16px;
            box-shadow:0 4px 20px rgba(0,0,0,0.06);
        }

        .empty h3{
            margin-bottom:10px;
        }

        .empty p{
            color:#64748b;
        }

    </style>
</head>

<body>

<div class="topbar">

    <h2>Saraswati School</h2>

    <a href="{{ route('student.dashboard') }}">
        Dashboard
    </a>

</div>

<div class="container">

    <div class="page-title">
        My Results
    </div>

    <div class="subtitle">
        {{ $studentName }} |
        Class {{ $class }} |
        {{ ucfirst($stream) }} Stream
    </div>

    {{-- CHECK RESULTS SAFELY --}}
    @if(isset($results) && count($results))

        <div class="card">

            <div class="card-header">

                <h3>Academic Result Sheet</h3>

                <div class="badge">
                    Class {{ $class }} - {{ ucfirst($stream) }}
                </div>

            </div>

            <table>

                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Grade</th>
                        <th>Remarks</th>
                    </tr>
                </thead>

                <tbody>

                    @php
                        $totalMarks = 0;
                        $subjectCount = 0;
                    @endphp

                    @foreach($results as $result)

                        @php
                            $marks = $result->marks ?? 0;
                            $totalMarks += $marks;
                            $subjectCount++;

                            $grade = $result->grade ?? 'D';

                            $gradeClass =
                                str_starts_with($grade, 'A') ? 'A' :
                                (str_starts_with($grade, 'B') ? 'B' :
                                (str_starts_with($grade, 'C') ? 'C' : 'D'));
                        @endphp

                        <tr>

                            <td>{{ $result->subject }}</td>

                            <td>{{ $marks }}</td>

                            <td class="grade {{ $gradeClass }}">
                                {{ $grade }}
                            </td>

                            <td>
                                {{ $result->remarks ?? '-' }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

            @php
                $average = $subjectCount ? round($totalMarks / $subjectCount, 2) : 0;
            @endphp

            <div class="summary">

                <div class="summary-box">
                    <h4>Total Subjects</h4>
                    <div class="value">{{ $subjectCount }}</div>
                </div>

                <div class="summary-box">
                    <h4>Total Marks</h4>
                    <div class="value">{{ $totalMarks }}</div>
                </div>

                <div class="summary-box">
                    <h4>Average Marks</h4>
                    <div class="value">{{ $average }}</div>
                </div>

            </div>

        </div>

    @else

        <div class="empty">
            <h3>No Results Found</h3>
            <p>Your teachers have not uploaded results yet.</p>
        </div>

    @endif

</div>

</body>
</html>
