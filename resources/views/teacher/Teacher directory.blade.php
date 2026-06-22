<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Reference – SIMS</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--navy:#0f1e3c;--gold:#f0a500;--cream:#fdf8f0;--slate:#4a5568;--card:#fff;--green:#276749;}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--navy);padding:36px 24px;}
.page{max-width:1100px;margin:0 auto;}

.top{display:flex;align-items:center;gap:16px;margin-bottom:36px;}
.logo{width:60px;height:60px;border-radius:50%;border:2px solid var(--gold);}
.school-info h1{font-family:'Playfair Display',serif;font-size:1.6rem;}
.school-info p{font-size:.85rem;color:var(--slate);}

h2{font-family:'Playfair Display',serif;font-size:1.25rem;margin-bottom:14px;
   display:flex;align-items:center;gap:10px;}
.class-block{margin-bottom:40px;}

table{width:100%;border-collapse:collapse;background:var(--card);
      border-radius:14px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.05);}
thead tr{background:var(--navy);color:white;}
th{padding:12px 16px;font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;text-align:left;}
td{padding:11px 16px;font-size:.9rem;border-bottom:1px solid rgba(15,30,60,.06);}
tr:last-child td{border-bottom:none;}
tr:hover td{background:rgba(240,165,0,.04);}

.sn{color:var(--slate);font-size:.82rem;width:36px;}
.subject{font-weight:600;}
.email{font-size:.8rem;color:var(--slate);font-family:monospace;}
.password{font-size:.78rem;color:#c05621;font-family:monospace;background:rgba(192,86,33,.07);padding:2px 7px;border-radius:5px;}

.badge{display:inline-block;font-size:.7rem;font-weight:700;padding:2px 9px;border-radius:20px;
       text-transform:uppercase;letter-spacing:.4px;margin-left:8px;}
.b9{background:rgba(240,165,0,.15);color:#8a5f00;}
.b10{background:rgba(39,103,73,.12);color:var(--green);}
.b11{background:rgba(15,30,60,.1);color:var(--navy);}
.b12{background:rgba(192,86,33,.12);color:#c05621;}

.print-btn{position:fixed;bottom:28px;right:28px;padding:12px 22px;background:var(--navy);
           color:white;border:none;border-radius:12px;font-size:.9rem;font-weight:700;
           cursor:pointer;font-family:'DM Sans',sans-serif;box-shadow:0 4px 18px rgba(15,30,60,.25);}
@media print{.print-btn{display:none;}body{padding:16px;}table{box-shadow:none;}}
</style>
</head>
<body>
<div class="page">

  <div class="top">
    <img src="https://www.saraswatidamak.edu.np/assets/icons/logo_for_navbar.png" class="logo" alt="Logo">
    <div class="school-info">
      <h1>Saraswati Secondary School</h1>
      <p>Teacher Directory — Technical Stream · Classes 9 to 12</p>
    </div>
  </div>

  <!-- CLASS 9 -->
  <div class="class-block">
    <h2>📘 Class 9 <span class="badge b9">Technical</span></h2>
    <table>
      <thead><tr><th class="sn">#</th><th>Teacher Name</th><th>Subject</th><th>Email</th><th>Password</th></tr></thead>
      <tbody>
        <tr><td class="sn">1</td><td>Yubraj Nepal</td><td class="subject">Mathematics</td><td class="email">yubraj9@gmail.com</td><td class="password">yubraj@9</td></tr>
        <tr><td class="sn">2</td><td>Santosh Thakur</td><td class="subject">English</td><td class="email">santosh9@gmail.com</td><td class="password">santosh@9</td></tr>
        <tr><td class="sn">3</td><td>Shiva Pranav Regmi</td><td class="subject">Nepali</td><td class="email">shiva9@gmail.com</td><td class="password">shiva@9</td></tr>
        <tr><td class="sn">4</td><td>Deepak Bhattarai</td><td class="subject">Science</td><td class="email">deepak9@gmail.com</td><td class="password">deepak@9</td></tr>
        <tr><td class="sn">5</td><td>Kulraj Poudel</td><td class="subject">Optional Mathematics</td><td class="email">kulraj9@gmail.com</td><td class="password">kulraj@9</td></tr>
        <tr><td class="sn">6</td><td>Laxman Pandey</td><td class="subject">C Programming</td><td class="email">laxman9@gmail.com</td><td class="password">laxman@9</td></tr>
        <tr><td class="sn">7</td><td>Aniel Gurung</td><td class="subject">Electro-System</td><td class="email">aniel9@gmail.com</td><td class="password">aniel@9</td></tr>
        <tr><td class="sn">8</td><td>Sanjay Chettri</td><td class="subject">Computer Fundamentals &amp; Applications</td><td class="email">sanjay9@gmail.com</td><td class="password">sanjay@9</td></tr>
        <tr><td class="sn">9</td><td>Prakash Pokhrel</td><td class="subject">Website Design</td><td class="email">prakash9@gmail.com</td><td class="password">prakash@9</td></tr>
      </tbody>
    </table>
  </div>

  <!-- CLASS 10 -->
  <div class="class-block">
    <h2>📗 Class 10 <span class="badge b10">Technical</span></h2>
    <table>
      <thead><tr><th class="sn">#</th><th>Teacher Name</th><th>Subject</th><th>Email</th><th>Password</th></tr></thead>
      <tbody>
        <tr><td class="sn">1</td><td>Aniel Gurung</td><td class="subject">Mathematics</td><td class="email">aniel10@gmail.com</td><td class="password">aniel@10</td></tr>
        <tr><td class="sn">2</td><td>Santosh Thakur</td><td class="subject">English</td><td class="email">santosh10@gmail.com</td><td class="password">santosh@10</td></tr>
        <tr><td class="sn">3</td><td>Shiva Dhakal</td><td class="subject">Nepali</td><td class="email">shiva10@gmail.com</td><td class="password">shiva@10</td></tr>
        <tr><td class="sn">4</td><td>Manoj Gajurel</td><td class="subject">Optional Mathematics</td><td class="email">manoj10@gmail.com</td><td class="password">manoj@10</td></tr>
        <tr><td class="sn">5</td><td>Yogendra Acharya</td><td class="subject">Science</td><td class="email">yogendra10@gmail.com</td><td class="password">yogendra@10</td></tr>
        <tr><td class="sn">6</td><td>Laxman Pandey</td><td class="subject">C++</td><td class="email">laxman10@gmail.com</td><td class="password">laxman@10</td></tr>
        <tr><td class="sn">7</td><td>Prakash Pokhrel</td><td class="subject">Database Management System (DBMS)</td><td class="email">prakash10@gmail.com</td><td class="password">prakash@10</td></tr>
        <tr><td class="sn">8</td><td>Aniel Tech</td><td class="subject">Electronics Repair &amp; Maintenance</td><td class="email">anieltech10@gmail.com</td><td class="password">anieltech@10</td></tr>
        <tr><td class="sn">9</td><td>Sanjay Chettri</td><td class="subject">Computer Hardware</td><td class="email">sanjay10@gmail.com</td><td class="password">sanjay@10</td></tr>
      </tbody>
    </table>
  </div>

  <!-- CLASS 11 -->
  <div class="class-block">
    <h2>📙 Class 11 <span class="badge b11">Technical</span></h2>
    <table>
      <thead><tr><th class="sn">#</th><th>Teacher Name</th><th>Subject</th><th>Email</th><th>Password</th></tr></thead>
      <tbody>
        <tr><td class="sn">1</td><td>Tika Dahal</td><td class="subject">Programming in Java</td><td class="email">tika11java@gmail.com</td><td class="password">tika@11java</td></tr>
        <tr><td class="sn">2</td><td>Tika Dahal</td><td class="subject">Operating System</td><td class="email">tika11os@gmail.com</td><td class="password">tika@11os</td></tr>
        <tr><td class="sn">3</td><td>Santosh Thakur</td><td class="subject">English</td><td class="email">santosh11@gmail.com</td><td class="password">santosh@11</td></tr>
        <tr><td class="sn">4</td><td>Shiva Dhakal</td><td class="subject">Nepali</td><td class="email">shiva11@gmail.com</td><td class="password">shiva@11</td></tr>
        <tr><td class="sn">5</td><td>Deepak Bhattarai</td><td class="subject">Chemistry</td><td class="email">deepak11@gmail.com</td><td class="password">deepak@11</td></tr>
        <tr><td class="sn">6</td><td>Yogendra Acharya</td><td class="subject">Physics</td><td class="email">yogendra11@gmail.com</td><td class="password">yogendra@11</td></tr>
        <tr><td class="sn">7</td><td>Sumit Shah</td><td class="subject">Computer Organization and Architecture</td><td class="email">sumit11coa@gmail.com</td><td class="password">sumit@11coa</td></tr>
        <tr><td class="sn">8</td><td>Yubraj Nepal</td><td class="subject">Mathematics</td><td class="email">yubraj11@gmail.com</td><td class="password">yubraj@11</td></tr>
        <tr><td class="sn">9</td><td>Sumit Shah</td><td class="subject">Web and Mobile Application Development</td><td class="email">sumit11web@gmail.com</td><td class="password">sumit@11web</td></tr>
      </tbody>
    </table>
  </div>

  <!-- CLASS 12 -->
  <div class="class-block">
    <h2>📕 Class 12 <span class="badge b12">Technical</span></h2>
    <table>
      <thead><tr><th class="sn">#</th><th>Teacher Name</th><th>Subject</th><th>Email</th><th>Password</th></tr></thead>
      <tbody>
        <tr><td class="sn">1</td><td>Tika Dahal</td><td class="subject">Visual Programming</td><td class="email">tika12@gmail.com</td><td class="password">tika@12</td></tr>
        <tr><td class="sn">2</td><td>Prakash Pokhrel</td><td class="subject">Computer Network</td><td class="email">prakash12@gmail.com</td><td class="password">prakash@12</td></tr>
        <tr><td class="sn">3</td><td>Sumit Shah</td><td class="subject">Contemporary Technology</td><td class="email">sumit12ct@gmail.com</td><td class="password">sumit@12ct</td></tr>
        <tr><td class="sn">4</td><td>Aniel Gurung</td><td class="subject">Software Engineering and Project</td><td class="email">aniel12@gmail.com</td><td class="password">aniel@12</td></tr>
        <tr><td class="sn">5</td><td>Santosh Thakur</td><td class="subject">English</td><td class="email">santosh12@gmail.com</td><td class="password">santosh@12</td></tr>
        <tr><td class="sn">6</td><td>Bimala Mishra</td><td class="subject">Social</td><td class="email">bimala12@gmail.com</td><td class="password">bimala@12</td></tr>
        <tr><td class="sn">7</td><td>Yogendra Acharya</td><td class="subject">Mathematics</td><td class="email">yogendra12math@gmail.com</td><td class="password">yogendra@12math</td></tr>
        <tr><td class="sn">8</td><td>Deepak Bhattarai</td><td class="subject">Chemistry</td><td class="email">deepak12@gmail.com</td><td class="password">deepak@12</td></tr>
        <tr><td class="sn">9</td><td>Yogendra Acharya</td><td class="subject">Physics</td><td class="email">yogendra12phy@gmail.com</td><td class="password">yogendra@12phy</td></tr>
      </tbody>
    </table>
  </div>

</div>
<button class="print-btn" onclick="window.print()">🖨️ Print Directory</button>
</body>
</html>
