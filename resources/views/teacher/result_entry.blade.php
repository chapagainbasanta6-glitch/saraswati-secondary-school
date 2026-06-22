<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result Entry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <style>

        :root{
            --navy:#0f1e3c;
            --gold:#f0a500;
            --bg:#f8fafc;
            --white:#ffffff;
            --border:#e2e8f0;
            --muted:#64748b;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:var(--bg);
            font-family:'DM Sans',sans-serif;
            color:var(--navy);
        }

        .container{
            max-width:1200px;
            margin:auto;
            padding:40px 20px;
        }

        .header{
            margin-bottom:30px;
        }

        .header h1{
            font-family:'Playfair Display',serif;
            font-size:38px;
            margin-bottom:10px;
        }

        .header p{
            color:var(--muted);
        }

        .card{
            background:white;
            border-radius:16px;
            border:1px solid var(--border);
            overflow:hidden;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:var(--navy);
            color:white;
            padding:16px;
            text-align:left;
            font-size:14px;
        }

        td{
            padding:16px;
            border-bottom:1px solid #edf2f7;
        }

        input{
            width:100%;
            padding:10px;
            border:1px solid #dbe2ea;
            border-radius:8px;
            outline:none;
        }

        input:focus{
            border-color:var(--gold);
        }

        .submit{
            margin-top:25px;
            background:var(--gold);
            color:var(--navy);
            border:none;
            padding:14px 24px;
            border-radius:10px;
            font-weight:700;
            cursor:pointer;
        }

        .submit:hover{
            opacity:.9;
        }

        .empty{
            padding:40px;
            text-align:center;
            color:var(--muted);
        }

    </style>
</head>
<body>

<div class="container">

    <div class="header">
@if(session('success'))

<div style="
    background:#dcfce7;
    color:#166534;
    padding:14px;
    border-radius:10px;
    margin-bottom:20px;
">
    {{ session('success') }}
</div>

@endif
        <h1>
            Result Entry
        </h1>

        <p>
            Stream:
            <strong>{{ ucfirst($stream) }}</strong>

            |

            Class:
            <strong>{{ $class }}</strong>
        </p>

    </div>

    <div class="card">

        @if($students->count() > 0)

        <form action="{{ route('teacher.result.save', [$stream, $class]) }}" method="POST">

            @csrf

            <table>

                <thead>

                    <tr>
                        <th>Student</th>
                        <th>Roll</th>
                        <th>Marks</th>
                        <th>Grade</th>
                        <th>Remarks</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($students as $student)

                    <tr>

                        <td>
                            {{ $student->name }}
                        </td>

                        <td>
                            {{ $student->roll_no ?? '-' }}
                        </td>

                        <td>
                            <input type="number"
                                   name="marks[{{ $student->id }}]"
                                   placeholder="Enter marks">
                        </td>

                        <td>
                            <input type="text"
                                   name="grade[{{ $student->id }}]"
                                   placeholder="A+">
                        </td>

                        <td>
                            <input type="text"
                                   name="remarks[{{ $student->id }}]"
                                   placeholder="Excellent">
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

            <div style="padding:20px;">

                <button class="submit">
                    Save Results
                </button>

            </div>

        </form>

        @else

            <div class="empty">

                No students found in this class and stream.

            </div>

        @endif

    </div>

</div>

</body>
</html>
