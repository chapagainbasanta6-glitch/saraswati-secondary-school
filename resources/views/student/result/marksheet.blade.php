<!DOCTYPE html>
<html>
<head>
    <title>Grade Sheet - {{ $studentName }}</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial,sans-serif;
            background:#f5f5f5;
            padding:20px;
            color:#111;
        }

        .page{
            width:850px;
            margin:auto;
            background:#fff;
            border:4px double #000;
            padding:25px 35px;
            position:relative;
            overflow:hidden;
        }

        /* WATERMARK */

      /* WATERMARK */
.page::before {
    content: 'SHREE SARASWATI SECONDARY SCHOOL DAMAK-9';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-35deg);
    font-size: 52px;
    font-weight: 900;
    font-family: Arial, sans-serif;
    color: rgba(0, 0, 0, 0.08);
    text-align: center;
    pointer-events: none;
    z-index: 0;
    letter-spacing: 3px;
    width: 950px;
    line-height: 1.4;
    white-space: normal;
    word-break: break-word;
}
        /* All content above watermark */

        .page > *{
            position:relative;
            z-index:1;
        }

        /* HEADER */

        .header{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:20px;
            margin-bottom:15px;
        }

        .logo{
            width:85px;
            height:85px;
            border-radius:50%;
        }

        .school{
            text-align:center;
        }

        .school h1{
            font-size:28px;
            text-transform:uppercase;
            letter-spacing:1px;
        }

        .school p{
            font-size:14px;
            margin-top:3px;
        }

        .title{
            text-align:center;
            font-size:22px;
            margin:20px 0;
            font-weight:bold;
            text-decoration:underline;
            letter-spacing:2px;
        }

        /* STUDENT INFO */

        .info-table{
            width:100%;
            margin-bottom:18px;
        }

        .info-table td{
            padding:6px;
            font-size:14px;
        }

        .line{
            border-bottom:1px solid #000;
            display:inline-block;
            min-width:150px;
            padding-left:5px;
            font-weight:bold;
        }

        /* TABLE */

        .marks-table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        .marks-table th,
        .marks-table td{
            border:1px solid #000;
            padding:8px;
            text-align:center;
            font-size:13px;
        }

        .marks-table th{
            background:#efefef;
        }

        .subject{
            text-align:left !important;
        }

        .summary{
            margin-top:15px;
            display:flex;
            justify-content:space-between;
            gap:20px;
        }

        .summary-box{
            flex:1;
            border:1px solid #000;
            padding:12px;
            text-align:center;
        }

        .summary-box h3{
            font-size:15px;
            margin-bottom:6px;
        }

        .summary-box p{
            font-size:20px;
            font-weight:bold;
        }

        /* SIGNATURE */

        .signature{
            margin-top:50px;
            display:flex;
            justify-content:space-between;
            align-items:flex-end;
        }

        .sign-box{
            text-align:center;
            width:200px;
        }

        .sign-line{
            border-top:1px solid #000;
            margin-top:50px;
            padding-top:6px;
            font-size:13px;
            font-weight:bold;
        }

        /* NOTE */

        .note{
            margin-top:25px;
            border-top:1px solid #000;
            padding-top:10px;
            font-size:12px;
            line-height:1.8;
        }

        .print-btn{
            display:block;
            margin:0 auto 20px;
            background:#0f172a;
            color:#fff;
            border:none;
            padding:12px 25px;
            border-radius:6px;
            cursor:pointer;
            font-size:15px;
        }

        @media print{

            body{
                background:#fff;
                padding:0;
            }

            .print-btn{
                display:none;
            }

            .page{
                border:none;
                width:100%;
            }
        }

    </style>
</head>

<body>

<button class="print-btn" onclick="window.print()">
    🖨 Print Marksheet
</button>

<div class="page">

    {{-- HEADER --}}

    <div class="header">

        <img
            class="logo"
            src="https://www.saraswatidamak.edu.np/assets/icons/logo_for_navbar.png"
        >

        <div class="school">
            <h1>Saraswati Secondary School</h1>
            <p>Damak-9, Jhapa, Nepal</p>
            <p>Secondary Education Examination Result</p>
        </div>

    </div>

    <div class="title">
        GRADE SHEET
    </div>

    {{-- STUDENT INFO --}}

    <table class="info-table">

        <tr>
            <td width="25%">Student Name</td>
            <td width="25%">
                <span class="line">{{ strtoupper($studentName) }}</span>
            </td>

            <td width="20%">Class</td>
            <td width="30%">
                <span class="line">{{ $class }}</span>
            </td>
        </tr>

        <tr>
            <td>Stream</td>
            <td>
                <span class="line">{{ ucfirst($stream) }}</span>
            </td>

            <td>Exam</td>
            <td>
                <span class="line">{{ $examType }}</span>
            </td>
        </tr>

        <tr>
            <td>Year</td>
            <td>
                <span class="line">{{ $year }}</span>
            </td>

            <td>Symbol No.</td>
            <td>
                <span class="line">
                    {{ $results->first()->student_id ?? 'N/A' }}
                </span>
            </td>
        </tr>

    </table>

    {{-- RESULT TABLE --}}

    @php

        $grandTotal = 0;
        $count = 0;
        $grandGp = 0;

    @endphp

    <table class="marks-table">

        <thead>

            <tr>
                <th>S.N</th>
                <th>Subject</th>
                <th>Full Theory</th>
                <th>Full Practical</th>
                <th>Theory</th>
                <th>Practical</th>
                <th>Total</th>
                <th>Grade</th>
                <th>GPA</th>
                <th>Remarks</th>
            </tr>

        </thead>

        <tbody>

        @foreach($results as $key => $r)

            @php

                $grandTotal += $r->total;
                $grandGp += $r->gpa;
                $count++;

            @endphp

            <tr>

                <td>{{ $key + 1 }}</td>

                <td class="subject">
                    {{ $r->subject }}
                </td>

                <td>{{ $r->full_theory ?? '-' }}</td>

                <td>{{ $r->full_practical ?? '-' }}</td>

                <td>{{ $r->theory }}</td>

                <td>{{ $r->practical }}</td>

                <td>
                    <b>{{ $r->total }}</b>
                </td>

                <td>
                    <b>{{ $r->grade }}</b>
                </td>

                <td>
                    {{ number_format($r->gpa,1) }}
                </td>

                <td>
                    {{ $r->remarks }}
                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

    {{-- SUMMARY --}}

    <div class="summary">

        <div class="summary-box">
            <h3>Total Marks</h3>
            <p>{{ $grandTotal }}</p>
        </div>

        <div class="summary-box">
            <h3>Subjects</h3>
            <p>{{ $count }}</p>
        </div>

        <div class="summary-box">
            <h3>Final GPA</h3>
            <p>
                {{ $count ? number_format($grandGp / $count, 2) : 0 }}
            </p>
        </div>

    </div>

    {{-- SIGNATURE --}}

    <div class="signature">

        <div class="sign-box">
            <div class="sign-line">
                Prepared By
            </div>
        </div>

        <div class="sign-box">
            <div class="sign-line">
                Checked By
            </div>
        </div>

        <div class="sign-box">
            <div class="sign-line">
                Principal
            </div>
        </div>

    </div>

    {{-- NOTE --}}

    <div class="note">

        <div>
            NOTE: This is a computer generated marksheet.
        </div>

        <div>
            GPA is calculated according to NEB grading system.
        </div>

        <div>
            ABS = Absent | NG = Not Graded
        </div>

    </div>

</div>

</body>
</html>
