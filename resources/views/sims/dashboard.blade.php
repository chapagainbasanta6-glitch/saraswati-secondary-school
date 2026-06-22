<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SIMS Portal - Shree Saraswati Secondary School</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root{
    --bg1:#0f172a;
    --bg2:#1e3a8a;
    --accent:#3b82f6;
    --success:#10b981;
    --text:#ffffff;
    --muted:rgba(255,255,255,0.65);
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: radial-gradient(circle at top, var(--bg2), var(--bg1));
    overflow:hidden;
}

/* FLOATING BACKGROUND PARTICLES */
.particles{
    position:absolute;
    width:100%;
    height:100%;
    overflow:hidden;
    z-index:0;
}

.particles span{
    position:absolute;
    display:block;
    width:8px;
    height:8px;
    background:rgba(255,255,255,0.15);
    animation: floatUp 12s linear infinite;
    border-radius:50%;
}

@keyframes floatUp{
    0%{
        transform:translateY(100vh) scale(0.5);
        opacity:0;
    }
    50%{opacity:1;}
    100%{
        transform:translateY(-10vh) scale(1);
        opacity:0;
    }
}

/* CARD */
.card{
    width:440px;
    padding:42px;
    border-radius:22px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(20px);
    border:1px solid rgba(255,255,255,0.15);
    box-shadow:0 25px 80px rgba(0,0,0,0.5);
    text-align:center;
    z-index:2;
    animation: fadeIn 1s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px) scale(0.95);}
    to{opacity:1; transform:translateY(0) scale(1);}
}

/* SCHOOL HEADER */
.logo{
    width:78px;
    height:78px;
    border-radius:50%;
    border:2px solid rgba(255,255,255,0.3);
    margin-bottom:12px;
    animation: pulse 2.5s infinite;
}

@keyframes pulse{
    0%,100%{transform:scale(1);}
    50%{transform:scale(1.08);}
}

h1{
    font-size:20px;
    font-weight:700;
    color:white;
    margin-bottom:5px;
}

.sub{
    font-size:12px;
    color:var(--muted);
    margin-bottom:24px;
}

/* ROLE CARDS */
.roles{
    display:flex;
    flex-direction:column;
    gap:14px;
}

/* BUTTON */
.btn{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    padding:15px;
    border-radius:14px;
    text-decoration:none;
    font-weight:600;
    font-size:15px;
    transition:0.3s ease;
    position:relative;
    overflow:hidden;
}

/* TEACHER */
.teacher{
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color:white;
}

/* STUDENT */
.student{
    background: linear-gradient(135deg, #10b981, #059669);
    color:white;
}

/* HOVER EFFECT */
.btn:hover{
    transform:translateY(-4px);
    box-shadow:0 15px 30px rgba(0,0,0,0.4);
}

/* SHINE EFFECT */
.btn::before{
    content:'';
    position:absolute;
    top:0;
    left:-120%;
    width:120%;
    height:100%;
    background:linear-gradient(120deg, transparent, rgba(255,255,255,0.25), transparent);
    transition:0.6s;
}

.btn:hover::before{
    left:120%;
}

/* FOOTER */
.footer{
    margin-top:20px;
    font-size:11px;
    color:rgba(255,255,255,0.5);
}

/* RESPONSIVE */
@media(max-width:480px){
    .card{
        width:92%;
        padding:30px;
    }
}
</style>
</head>

<body>

<!-- BACKGROUND PARTICLES -->
<div class="particles">
    <span style="left:10%; animation-delay:0s;"></span>
    <span style="left:20%; animation-delay:2s;"></span>
    <span style="left:40%; animation-delay:4s;"></span>
    <span style="left:60%; animation-delay:1s;"></span>
    <span style="left:80%; animation-delay:3s;"></span>
</div>

<!-- MAIN CARD -->
<div class="card">

    <!-- SCHOOL LOGO -->
    <img src="https://www.saraswatidamak.edu.np/assets/icons/logo_for_navbar.png" class="logo" alt="School Logo">

    <!-- SCHOOL NAME -->
    <h1>Shree Saraswati Secondary School</h1>
    <div class="sub">School Information Management System (SIMS)</div>

    <!-- ROLE SELECTION -->
    <div class="roles">

        <a href="{{ route('sims.role', ['role' => 'teacher']) }}" class="btn teacher">
            👨‍🏫 Teacher Portal
        </a>

        <a href="{{ route('sims.role', ['role' => 'student']) }}" class="btn student">
            🎓 Student Portal
        </a>

    </div>

    <div class="footer">
        © {{ date('Y') }} Shree Saraswati Secondary School • SIMS Portal
    </div>

</div>

</body>
</html>
