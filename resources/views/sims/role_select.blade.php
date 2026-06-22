<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMS Portal</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Poppins', sans-serif;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:
                linear-gradient(rgba(15,23,42,0.82), rgba(30,64,175,0.88)),
                url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=1920&auto=format&fit=crop');
            background-size:cover;
            background-position:center;
            overflow:hidden;
            padding:20px;
        }

        .container{
            width:100%;
            max-width:460px;
        }

        .card{
            position:relative;
            background:rgba(255,255,255,0.12);
            backdrop-filter:blur(18px);
            -webkit-backdrop-filter:blur(18px);
            border:1px solid rgba(255,255,255,0.18);
            border-radius:30px;
            padding:45px 35px;
            text-align:center;
            box-shadow:0 25px 60px rgba(0,0,0,0.35);
            animation:fadeIn 0.7s ease;
        }

        .top-badge{
            position:absolute;
            top:-14px;
            left:50%;
            transform:translateX(-50%);
            background:#2563eb;
            color:white;
            padding:7px 20px;
            border-radius:50px;
            font-size:13px;
            font-weight:600;
            letter-spacing:1px;
            box-shadow:0 8px 20px rgba(37,99,235,0.35);
        }

        .logo-wrapper{
            width:120px;
            height:120px;
            margin:auto;
            margin-bottom:20px;
            border-radius:50%;
            background:white;
            display:flex;
            justify-content:center;
            align-items:center;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
            overflow:hidden;
        }

        .logo-wrapper img{
            width:95px;
            height:95px;
            object-fit:contain;
        }

        h1{
            color:white;
            font-size:34px;
            font-weight:700;
            margin-bottom:10px;
            letter-spacing:1px;
        }

        .subtitle{
            color:#dbeafe;
            margin-bottom:35px;
            font-size:15px;
            line-height:1.7;
        }

        .btn{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:12px;
            width:100%;
            padding:16px;
            margin-bottom:18px;
            border-radius:16px;
            text-decoration:none;
            font-size:17px;
            font-weight:600;
            transition:0.35s ease;
            position:relative;
            overflow:hidden;
        }

        .btn::before{
            content:'';
            position:absolute;
            top:0;
            left:-100%;
            width:100%;
            height:100%;
            background:rgba(255,255,255,0.15);
            transition:0.5s;
        }

        .btn:hover::before{
            left:100%;
        }

        .teacher{
            background:linear-gradient(135deg,#2563eb,#1d4ed8);
            color:white;
            box-shadow:0 12px 25px rgba(37,99,235,0.35);
        }

        .teacher:hover{
            transform:translateY(-4px) scale(1.02);
        }

        .student{
            background:linear-gradient(135deg,#0f766e,#115e59);
            color:white;
            box-shadow:0 12px 25px rgba(15,118,110,0.35);
        }

        .student:hover{
            transform:translateY(-4px) scale(1.02);
        }

        .footer{
            margin-top:25px;
            color:#cbd5e1;
            font-size:13px;
            line-height:1.8;
        }

        .footer strong{
            color:white;
        }

        @keyframes fadeIn{

            from{
                opacity:0;
                transform:translateY(25px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        @media(max-width:500px){

            .card{
                padding:40px 25px;
            }

            h1{
                font-size:28px;
            }

            .btn{
                font-size:15px;
                padding:14px;
            }
        }

    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="top-badge">
            SCHOOL ERP SYSTEM
        </div>

        <div class="logo-wrapper">
            <img src="https://saraswatidamak.edu.np/assets/icons/logo_for_navbar.png"
                 alt="School Logo">
        </div>

        <h1>SIMS Portal</h1>

        <p class="subtitle">
            Saraswati Integrated Management System <br>
            Smart Digital Platform for Teachers & Students
        </p>

        <a href="/teacher/login" class="btn teacher">
            👨‍🏫 Teacher Panel
        </a>

        <a href="/student/dashboard" class="btn student">
            🎓 Student Panel
        </a>

        <div class="footer">
            <strong>Shree Saraswati Secondary School</strong><br>
            Digital Academic Management Portal
        </div>

    </div>

</div>

</body>
</html>
