@extends('layouts.main')

@section('content')

<style>

    body{
        background:#f1f5f9;
        overflow-x:hidden;
    }

    /* HERO */

    .hero{
        position:relative;
        background:
        linear-gradient(rgba(15,23,42,.82),rgba(30,58,138,.88)),
        url('https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/695138991_122321201378065107_3542984798679183939_n.jpg?stp=cp6_dst-jpg_tt6&_nc_cat=110&ccb=1-7&_nc_sid=833d8c&_nc_ohc=20PeJNbO8_kQ7kNvwHVBcSU&_nc_oc=AdozRv21qB_A79XuqTd5gOzq5ArQH-XyDdv0xArKPtRcCdLjDGqtb5_qyJ2sYFnjH7Y&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=XwbFDmBOwa8wkMEdaLb_eg&_nc_ss=7b2a8&oh=00_Af6guIPDWtZoJ5_O9MKQRnLGP1jwYO2WsufqxPJhN2EqsA&oe=6A1D970C');
        background-size:cover;
        background-position:center;
        padding:120px 20px;
        color:white;
        text-align:center;
        overflow:hidden;
    }

    .hero::before{
        content:'STUDENTS';
        position:absolute;
        top:50%;
        left:50%;
        transform:translate(-50%,-50%);
        font-size:140px;
        font-weight:900;
        color:rgba(255,255,255,.05);
        letter-spacing:10px;
        white-space:nowrap;
    }

    .hero h1{
        position:relative;
        z-index:2;
        font-size:52px;
        font-weight:900;
        margin-bottom:10px;
    }

    .hero p{
        position:relative;
        z-index:2;
        opacity:.9;
        font-size:18px;
    }

    /* SECTION */

    .student-section{
        max-width:1250px;
        margin:auto;
        padding:60px 15px;
        position:relative;
    }

    /* SEARCH */

    .search-box{
        width:100%;
        border:none;
        padding:16px 20px;
        border-radius:14px;
        margin-bottom:40px;
        box-shadow:0 8px 25px rgba(0,0,0,.08);
        font-size:15px;
    }

    /* IMAGE PLACE */

    .banner-image{
        position:relative;
        height:260px;
        border-radius:24px;
        overflow:hidden;
        margin-bottom:50px;
        background:#0f172a;
        box-shadow:0 15px 35px rgba(0,0,0,.15);
    }

    .banner-image img{
        width:100%;
        height:100%;
        object-fit:cover;
    }

    .banner-overlay{
        position:absolute;
        inset:0;
        background:linear-gradient(to right,rgba(15,23,42,.85),rgba(15,23,42,.2));
        display:flex;
        align-items:center;
        padding:40px;
    }

    .banner-overlay h2{
        color:white;
        font-size:42px;
        font-weight:900;
        max-width:500px;
        line-height:1.2;
    }

    .banner-overlay span{
        display:block;
        color:#93c5fd;
        font-size:18px;
        margin-top:12px;
    }

    /* CLASS */

    .class-wrapper{
        margin-bottom:60px;
        position:relative;
    }

    .class-wrapper::before{
        content:'ACADEMIC';
        position:absolute;
        top:-10px;
        right:10px;
        font-size:70px;
        font-weight:900;
        color:rgba(15,23,42,.04);
        z-index:0;
    }

    .class-title{
        position:relative;
        z-index:2;
        font-size:34px;
        font-weight:900;
        margin-bottom:10px;
        color:#0f172a;
    }

    .stream-badge{
        display:inline-block;
        background:linear-gradient(135deg,#2563eb,#1d4ed8);
        color:white;
        padding:8px 18px;
        border-radius:30px;
        font-size:13px;
        margin-bottom:22px;
        font-weight:700;
    }

    /* CARD */

    .card-box{
        position:relative;
        z-index:2;
        background:white;
        border-radius:22px;
        overflow:hidden;
        box-shadow:0 10px 30px rgba(0,0,0,.08);
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    thead{
        background:#0f172a;
        color:white;
    }

    th{
        padding:18px;
        font-size:15px;
        text-transform:uppercase;
        letter-spacing:1px;
    }

    td{
        padding:16px 18px;
        border-bottom:1px solid #e2e8f0;
        font-size:15px;
    }

    tbody tr{
        transition:.3s;
    }

    tbody tr:hover{
        background:#f8fafc;
        transform:scale(1.002);
    }

    .email{
        color:#2563eb;
        font-size:14px;
        font-weight:600;
    }

    /* SIDE IMAGE AREA */

    .side-image{
        margin-top:25px;
        border-radius:20px;
        overflow:hidden;
        height:220px;
        position:relative;
        box-shadow:0 10px 25px rgba(0,0,0,.12);
    }

    .side-image img{
        width:100%;
        height:100%;
        object-fit:cover;
    }

    .side-image::before{
        content:'Future Leaders';
        position:absolute;
        bottom:20px;
        left:20px;
        color:white;
        font-size:32px;
        font-weight:900;
        z-index:2;
    }

    .side-image::after{
        content:'';
        position:absolute;
        inset:0;
        background:linear-gradient(to top,rgba(0,0,0,.7),transparent);
    }

    @media(max-width:768px){

        .hero h1{
            font-size:38px;
        }

        .hero::before{
            font-size:70px;
        }

        .banner-overlay h2{
            font-size:28px;
        }

        .class-wrapper::before{
            font-size:45px;
        }

    }

</style>

<!-- HERO -->

<div class="hero">
    <h1>All Students</h1>
    <p>Technical & General Stream Student Directory</p>
</div>

<div class="student-section">

    <!-- IMAGE PLACE -->

    <div class="banner-image">
        <img src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/689394391_122320176812065107_4850000281333508433_n.jpg?stp=cp6_dst-jpg_tt6&_nc_cat=103&ccb=1-7&_nc_sid=833d8c&_nc_ohc=ZIJydiu2EUwQ7kNvwEnepS2&_nc_oc=AdrbmIMEoK0HdSBVWTUHj-hcUK_ahk890NtOUmwsOf_EWwQK3XdOLBaCtVhiWup8BIE&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=H3Em6FpqwfyR1xgbJkqWRg&_nc_ss=7b2a8&oh=00_Af55WobjVrKQ3avaw_sruMlDfjJb8HCVvED9YG7lrSObyQ&oe=6A1DA523">

        <div class="banner-overlay">
            <div>
                <h2>Empowering Students For A Better Tomorrow</h2>
                <span>Education • Technology • Innovation</span>
            </div>
        </div>
    </div>

    <!-- SEARCH -->

    <input
        type="text"
        id="searchInput"
        class="search-box"
        placeholder="Search student name..."
    >

    <!-- CLASS 9 -->

    <div class="class-wrapper">

        <div class="class-title">Class 9</div>
        <div class="stream-badge">Technical Stream</div>

        <div class="card-box mb-4">

            <table>

                <thead>
                    <tr>
                        <th>Roll</th>
                        <th>Name</th>
                        <th>Email</th>
                    </tr>
                </thead>

                <tbody>

                    <tr><td>1</td><td>Aasadnya Karsol</td><td class="email">aasadnyakarsol@9.com</td></tr>
                    <tr><td>2</td><td>Achyut Parajuli</td><td class="email">achyutparajuli@9.com</td></tr>
                    <tr><td>3</td><td>Agrosh Dahal</td><td class="email">agroshdahal@9.com</td></tr>
                    <tr><td>4</td><td>Alina Ala Magar</td><td class="email">alinaalamagar@9.com</td></tr>
                    <tr><td>5</td><td>Anrit Karki</td><td class="email">anritkarki@9.com</td></tr>
                    <tr><td>6</td><td>Anubhav Bhattarai</td><td class="email">anubhavbhattarai@9.com</td></tr>
                    <tr><td>7</td><td>Anushra Nepal</td><td class="email">anushranepal@9.com</td></tr>
                    <tr><td>8</td><td>Apekshya Dongi</td><td class="email">apekshyadongi@9.com</td></tr>
                    <tr><td>9</td><td>Basanta Ghimire</td><td class="email">basantaghimire@9.com</td></tr>
                    <tr><td>10</td><td>Bidhou Dimal Bairagi</td><td class="email">bidhoudimalbairagi@9.com</td></tr>

                </tbody>

            </table>

        </div>

        <!-- EXTRA IMAGE PLACE -->

        <div class="side-image">
            <img src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/696850057_122321171312065107_4324962491530800549_n.jpg?stp=cp6_dst-jpg_tt6&_nc_cat=104&ccb=1-7&_nc_sid=833d8c&_nc_ohc=XmWLGxtITHsQ7kNvwE5GYdr&_nc_oc=AdrwuZZVcSxaDgLtZIzkyvQW-s776wOf4R9AK2_kFbxUD_hfXq-SD9dOLanCTnHzwhM&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=2NuS_x2IfQINrq8gIoC22w&_nc_ss=7b2a8&oh=00_Af7KkMWdyvnMZRTdM-fC9Gv3nlplW-0C8AaF453FbTg_2g&oe=6A1DB4E9">
        </div>

    </div>

    <!-- CLASS 10 -->

    <div class="class-wrapper">

        <div class="class-title">Class 10</div>
        <div class="stream-badge">Technical Stream</div>

        <div class="card-box">

            <table>

                <thead>
                    <tr>
                        <th>Roll</th>
                        <th>Name</th>
                        <th>Email</th>
                    </tr>
                </thead>

                <tbody>

                    <tr><td>1</td><td>Aasha Pokhrel</td><td class="email">aashapokhrel@10.com</td></tr>
                    <tr><td>2</td><td>Aayusha Bhungana</td><td class="email">aayushabhungana@10.com</td></tr>
                    <tr><td>3</td><td>Abhisekh Lasota</td><td class="email">abhisekhlasot@10.com</td></tr>
                    <tr><td>4</td><td>Aditi Thapa</td><td class="email">aditithapa@10.com</td></tr>
                    <tr><td>5</td><td>Admond Dhungel</td><td class="email">admonddhungel@10.com</td></tr>
                    <tr><td>6</td><td>Agram Rijal</td><td class="email">agramrijal@10.com</td></tr>
                    <tr><td>7</td><td>Anil Thakur</td><td class="email">anilthakur@10.com</td></tr>
                    <tr><td>8</td><td>Anish Chambagam</td><td class="email">anishchambagam@10.com</td></tr>
                    <tr><td>9</td><td>Ansal Tamang</td><td class="email">ansaltamang@10.com</td></tr>
                    <tr><td>10</td><td>Anjila Basnet</td><td class="email">anjilabasnet@10.com</td></tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

    const searchInput = document.getElementById('searchInput');

    searchInput.addEventListener('keyup', function () {

        let filter = searchInput.value.toLowerCase();

        let rows = document.querySelectorAll('tbody tr');

        rows.forEach(row => {

            let text = row.innerText.toLowerCase();

            row.style.display = text.includes(filter)
                ? ''
                : 'none';
        });

    });

</script>

@endsection
