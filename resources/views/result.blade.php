
<!DOCTYPE html>
<html>
<head>
    <title>Insert Student Result</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, sans-serif;
        }

        body{
            background:#f4f7fb;
            padding:40px;
        }

        .container{
            max-width:900px;
            margin:auto;
            background:white;
            border-radius:15px;
            padding:40px;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }

        .title{
            text-align:center;
            margin-bottom:30px;
        }

        .title h1{
            color:#1e3a8a;
            margin-bottom:10px;
        }

        .title p{
            color:#666;
        }

        .grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
        }

        .form-group{
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#333;
        }

        input,
        select{
            width:100%;
            padding:14px;
            border:1px solid #ccc;
            border-radius:10px;
            font-size:15px;
            transition:0.3s;
        }

        input:focus,
        select:focus{
            border-color:#2563eb;
            outline:none;
            box-shadow:0 0 10px rgba(37,99,235,0.2);
        }

        .subject-card{
            background:#f9fbff;
            border:1px solid #dbeafe;
            border-radius:12px;
            padding:20px;
            margin-bottom:20px;
        }

        .subject-title{
            color:#1e40af;
            margin-bottom:15px;
            font-size:18px;
        }

        .btn{
            width:100%;
            padding:15px;
            background:#2563eb;
            color:white;
            border:none;
            border-radius:12px;
            font-size:17px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        .btn:hover{
            background:#1d4ed8;
        }

        .stream-box{
            background:#eff6ff;
            padding:20px;
            border-radius:12px;
            margin-bottom:25px;
        }

        @media(max-width:768px){
            .grid{
                grid-template-columns:1fr;
            }

            body{
                padding:15px;
            }

            .container{
                padding:20px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="title">
        <h1>Student Result Entry</h1>
        <p>Professional Result Management System</p>
    </div>

    <form action="{{ route('teacher.result.store') }}" method="POST">
        @csrf

        <div class="stream-box">

            <div class="grid">

                <div class="form-group">
                    <label>Select Stream</label>

                    <select name="stream" id="stream" required>
                        <option value="">Choose Stream</option>
                        <option value="general">General</option>
                        <option value="technical">Technical</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Select Class</label>

                    <select name="class" id="class" required>
                        <option value="">Select Class</option>
                    </select>
                </div>

            </div>

        </div>


        <div class="grid">

            <div class="form-group">
                <label>Student Name</label>
                <input type="text" name="student_name" placeholder="Enter student name" required>
            </div>

            <div class="form-group">
                <label>Roll Number</label>
                <input type="text" name="roll" placeholder="Enter roll number" required>
            </div>

        </div>


        <div class="subject-card">

            <h3 class="subject-title">English</h3>

            <div class="grid">

                <div class="form-group">
                    <label>Theory Marks</label>
                    <input type="number" name="english_theory" required>
                </div>

                <div class="form-group">
                    <label>Practical Marks</label>
                    <input type="number" name="english_practical">
                </div>

            </div>

        </div>


        <div class="subject-card">

            <h3 class="subject-title">Mathematics</h3>

            <div class="grid">

                <div class="form-group">
                    <label>Theory Marks</label>
                    <input type="number" name="math_theory" required>
                </div>

                <div class="form-group">
                    <label>Practical Marks</label>
                    <input type="number" name="math_practical">
                </div>

            </div>

        </div>


        <div class="subject-card">

            <h3 class="subject-title">Science</h3>

            <div class="grid">

                <div class="form-group">
                    <label>Theory Marks</label>
                    <input type="number" name="science_theory" required>
                </div>

                <div class="form-group">
                    <label>Practical Marks</label>
                    <input type="number" name="science_practical">
                </div>

            </div>

        </div>


        <button type="submit" class="btn">
            Save Result
        </button>

    </form>

</div>


<script>

    const stream = document.getElementById('stream');
    const classSelect = document.getElementById('class');

    stream.addEventListener('change', function () {

        classSelect.innerHTML = '<option value="">Select Class</option>';

        if(this.value === 'technical'){

            let technicalClasses = [9,10,11,12];

            technicalClasses.forEach(function(item){
                classSelect.innerHTML += `<option value="${item}">Class ${item}</option>`;
            });

        }

        if(this.value === 'general'){

            let generalClasses = [
                'Nursery',
                'LKG',
                'UKG',
                1,2,3,4,5,6,7,8,9,10,11,12
            ];

            generalClasses.forEach(function(item){
                classSelect.innerHTML += `<option value="${item}">${item}</option>`;
            });

        }

    });

</script>

</body>
</html>
