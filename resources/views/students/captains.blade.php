@extends('layouts.main')

@section('content')

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<style>

body{
    background:#f1f5f9;
}

/* HERO */
.captain-hero{
    padding:120px 20px;
    text-align:center;
    color:white;
    background:linear-gradient(rgba(15,23,42,.85),rgba(30,58,138,.85)),
  url('{{ asset('assets/images/captains.jpg') }}');
    background-size:cover;
    background-position:center;
}

.captain-hero h1{
    font-size:52px;
    font-weight:900;
}

.captain-hero p{
    font-size:18px;
}

/* LAYOUT */
.container-custom{
    max-width:1200px;
    margin:auto;
    padding:80px 15px;
}

.section-title{
    text-align:center;
    font-size:34px;
    font-weight:900;
    margin-bottom:40px;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;
}

/* CARD */
.card{
    background:#fff;
    border-radius:24px;
    padding:28px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
    transition:.3s;
}

.card:hover{
    transform:translateY(-10px);
}

img.profile{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #e2e8f0;
}

.role{
    font-size:12px;
    font-weight:800;
    color:#64748b;
    margin-top:10px;
}

.name{
    font-size:20px;
    font-weight:900;
    margin-top:8px;
}

.post{
    font-size:14px;
    color:#475569;
    margin-bottom:10px;
}

.fb{
    display:inline-block;
    margin-top:10px;
    padding:10px 16px;
    border-radius:10px;
    background:#1877f2;
    color:white;
    text-decoration:none;
    font-weight:700;
}

.house{
    display:inline-block;
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    color:white;
    margin-bottom:10px;
}

.red{background:#ef4444;}
.blue{background:#3b82f6;}
.green{background:#22c55e;}
.yellow{background:#eab308;color:#111;}

hr{
    margin:18px 0;
    opacity:.2;
}
/* ===== EXTRA ANIMATIONS (NO STRUCTURE CHANGE) ===== */

/* smooth page entry */
body {
    animation: pageFade 0.8s ease-in-out;
}

@keyframes pageFade {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* soft floating hero glow */
.captain-hero::after {
    content:'';
    position:absolute;
    inset:0;
    background: radial-gradient(circle at top, rgba(255,255,255,0.08), transparent 60%);
    animation: floatGlow 6s ease-in-out infinite alternate;
}

@keyframes floatGlow {
    from { transform: scale(1); opacity: 0.4; }
    to { transform: scale(1.05); opacity: 0.7; }
}

/* card entrance animation */
.card {
    opacity: 0;
    transform: translateY(30px);
    animation: cardFade 0.8s ease forwards;
}

.card:nth-child(1){ animation-delay: 0.1s; }
.card:nth-child(2){ animation-delay: 0.2s; }
.card:nth-child(3){ animation-delay: 0.3s; }
.card:nth-child(4){ animation-delay: 0.4s; }
.card:nth-child(5){ animation-delay: 0.5s; }

@keyframes cardFade {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* smoother hover */
.card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 25px 60px rgba(0,0,0,0.18);
}

/* image pop effect */
.card:hover .profile {
    transform: scale(1.08);
    transition: 0.4s ease;
}
</style>

<!-- HERO -->
<div class="captain-hero">
    <h1 data-aos="fade-up">School Leadership Team</h1>
    <p data-aos="fade-up" data-aos-delay="100">
        Meet our student leaders according to their official posts
    </p>
</div>

<div class="container-custom">

<!-- ================= SCHOOL CAPTAINS ================= -->

<h2 class="section-title">School Captains</h2>

<div class="grid">

    <!-- SCHOOL CAPTAIN -->
    <div class="card" data-aos="zoom-in">
        <img class="profile" src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t51.82787-15/610648201_18445331470102975_1375783332683487733_n.jpg?_nc_cat=107&ccb=1-7&_nc_sid=127cfc&_nc_ohc=qYoLnYc6_4gQ7kNvwG5kD_b&_nc_oc=AdorcJ6NLtEBDFrzdaw-ztNGV4F61TE3Y9QDUUK5Zc6RPCBG2GoO7d-QkBUqBg0uZTA&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=0UjCphlkFPTXwynZyUXFMQ&_nc_ss=7b2a8&oh=00_Af9l5PH7xHX9vhMYWia4hUXqmSIEpxhj0IHy4of9ryqUPg&oe=6A218BF6">
        <div class="role">School Captain</div>
        <div class="name">Apson Khanal</div>
        <div class="post">Leading the entire student body</div>
        <a class="fb" href="https://www.facebook.com/apsonkhanal07" target="_blank">Facebook</a>
    </div>

    <!-- VICE CAPTAIN -->
    <div class="card" data-aos="zoom-in">
        <img class="profile" src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/487727695_1606151557454150_2906170228402310750_n.jpg?_nc_cat=106&ccb=1-7&_nc_sid=127cfc&_nc_ohc=1yseaMlOkI8Q7kNvwG0stCZ&_nc_oc=AdqTVLTriIO9i-f-9y5V7m2BBQLXhd3csTJSkc8JyZiWNybyPBxe0_66dVV5CTpRS8g&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=Ag68ScTyuZsM_uYL6pNQPQ&_nc_ss=7b2a8&oh=00_Af5mEQp5x73tw5CHTPCH36sVaCZUxzfujpyL-IPGfoBq9Q&oe=6A1DA8C0">
        <div class="role">School Vice Captain</div>
        <div class="name">Basanta Chapagain</div>
        <div class="post">Supporting school leadership activities</div>
        <a class="fb" href="https://www.facebook.com/basanta.capaga.im" target="_blank">Facebook</a>
    </div>

</div>

<!-- ================= RED HOUSE ================= -->

<h2 class="section-title">House Captains</h2>

<div class="grid">

    <div class="card" data-aos="fade-up">
        <div class="house red">Red House</div>
<div>
        <img class="profile" src="blob:https://www.facebook.com/4f82a4a0-a44a-48c5-aaec-3e51e174bf9e">
        <div class="role">House Captain</div>
        <div class="name">Darpan Shrestha</div>
        <div class="post">Leading Red House with discipline & teamwork</div>
        <a class="fb" href="https://www.facebook.com/darpan.shrestha.340098">Facebook</a>
</div>
        <br><br>
<div>
        <img class="profile" src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/481473146_976669204564750_6820611817835696820_n.jpg?_nc_cat=108&ccb=1-7&_nc_sid=86c6b0&_nc_ohc=RPviTT7yz8sQ7kNvwGtYbQE&_nc_oc=AdpUMSPa8mHqhZnUIyUYW4rwYPLTSoAMv639EMIJMUBo3NZ4f4gzVJn8IchV7K6zO0o&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=8ulcwdxOFDkXHhQGB0RLDg&_nc_ss=7b2a8&oh=00_Af692HiXHoTKQx4BxS1K2738069vbRQZj_Fhra7RaRt4vQ&oe=6A1DAE18">
        <div class="role">Vice Captain</div>
        <div class="name">Manisha Upreti</div>
        <div class="post">Supporting Red House activities</div>
        <a class="fb" href="https://www.facebook.com/manisha.upretip">Facebook</a>
</div>>  </div>

<!-- ================= BLUE HOUSE ================= -->

    <div class="card" data-aos="fade-up">
        <div class="house blue">Blue House</div>

        <img class="profile" src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t1.6435-9/38936134_1923497491044991_1196227406449344512_n.jpg?_nc_cat=100&ccb=1-7&_nc_sid=833d8c&_nc_ohc=ci2PZMal_5kQ7kNvwH06Sah&_nc_oc=Adq98HiddF1kyajDWlDkGul4ZE9q9pPWb0F5tIhN9JHlyvr5Bwptmym70mW1kv-wunA&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=X5X2eHfGvkp5KrwYhNoi1Q&_nc_ss=7b2a8&oh=00_Af6UpV4T2gfOwia3Ydy1g1rOnrFUYkoAZrLHTb-Tis3pVQ&oe=6A3F61D9">
        <div class="role">House Captain</div>
        <div class="name">Agrim Rijal</div>
        <div class="post">Leading Blue House with excellence</div>
        <a class="fb" href="https://www.facebook.com/agrim.rijal">Facebook</a>

        <br><br>

        <img class="profile" src="/images/gaurav.jpg">
        <div class="role">Vice Captain</div>
        <div class="name">Gaurav Pokhrel</div>
        <div class="post">Supporting Blue House coordination</div>
        <a class="fb" href="FACEBOOK_URL_GAURAV">Facebook</a>
    </div>

<!-- ================= GREEN HOUSE ================= -->

    <div class="card" data-aos="fade-up">
        <div class="house green">Green House</div>

        <img class="profile" src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/615405570_122102139429208748_8435897813726451180_n.jpg?_nc_cat=104&ccb=1-7&_nc_sid=a5f93a&_nc_ohc=BlqzylxghUoQ7kNvwFDbOCN&_nc_oc=AdoBTfJ-vx6qeOWm5hF5m1avktWP1bnP94M-_ikX8M6lTJ-iwb8Ipdai89xsMODpkAk&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=LmIOIvsKdZZX2-5M9n8bvg&_nc_ss=7b2a8&oh=00_Af6ZjK2ouJCKaHwhvz__pmHIvoAAIQTcRqoVk3f2v4tmmQ&oe=6A1DD069">
        <div class="role">House Captain</div>
        <div class="name">Anjila Tamang</div>
        <div class="post">Promoting unity and leadership</div>
        <a class="fb" href="https://www.facebook.com/profile.php?id=61586262462751">Facebook</a>

        <br><br>

        <img class="profile" src="/images/sushil.jpg">
        <div class="role">Vice Captain</div>
        <div class="name">Sushil Kharel</div>
        <div class="post">Supporting Green House activities</div>
        <a class="fb" href="https://www.facebook.com/susil.kharel.571149">Facebook</a>
    </div>

<!-- ================= YELLOW HOUSE ================= -->

    <div class="card" data-aos="fade-up">
        <div class="house yellow">Yellow House</div>

        <img class="profile" src="/images/sadikshya.jpg">
        <div class="role">House Captain</div>
        <div class="name">Sadikshya Khadka</div>
        <div class="post">Leading Yellow House with enthusiasm</div>
        <a class="fb" href="https://www.facebook.com/sadikshya.khadka.315">Facebook</a>

        <Br><br>

        <img class="profile" src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t1.15752-9/706547439_1013712864559668_8103460517429860797_n.jpg?_nc_cat=106&ccb=1-7&_nc_sid=fc17b8&_nc_ohc=JltDYA716pIQ7kNvwFlLmdt&_nc_oc=AdolhCEdyFy67dEZpSKiKwIrh44mtTI0gEqFuNECFXB67IlM30mV3crDA_5idwzJaLU&_nc_ad=z-m&_nc_cid=0&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_ss=7a22e&oh=03_Q7cD5QGxOi9dMcFeZjcnujFohMYNe_SBCMCFas0a9iUaoh_3kQ&oe=6A3F7387">
        <div class="role">Vice Captain</div>
        <div class="name">Bipin Kumar Das</div>
        <div class="post">Supporting Yellow House teamwork</div>
        <a class="fb" href="https://www.facebook.com/bruda.bipin">Facebook</a>
    </div>

</div>

</div>

<script>
AOS.init({
    duration: 1000,
    once: true,
    offset: 120,
    easing: "ease-out-cubic"
});
</script>

@endsection
