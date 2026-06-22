@extends('layouts.main')

{{-- ── ANNOUNCEMENT BAR ── --}}
<div class="ann-bar">
    <marquee scrollamount="5">
        📢 SLC परीक्षामा उत्कृष्ट नतिजा हासिल गर्नुहुने सम्पूर्ण विद्यार्थीहरूलाई हार्दिक बधाई! 🎉 &nbsp;&nbsp;&nbsp;
        <a href="" onclick="openAdmission()">📚 Technical &amp; General Stream Admission Open for 2083 B.S. — Apply Now!</a> &nbsp;&nbsp;&nbsp;
        🏫 Regular classes Monday–Friday | 10:00 AM – 4:00 PM
    </marquee>
</div>
@section('content')

{{-- ============================================================
 SARASWATI SECONDARY SCHOOL — home.blade.php
 Premium redesign: Navy/Gold editorial theme
 ============================================================ --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
{{-- ══ URGENT NOTICES POPUP — dynamic from DB ══ --}}
@if(isset($urgentNotices) && $urgentNotices->count() > 0)
<div id="welcomePopup" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.75);z-index:99999;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#fff;border-radius:20px;max-width:860px;width:100%;position:relative;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,.4);animation:popupSlideUp .4s ease;">

        {{-- Close button --}}
        <button onclick="closeWelcomePopup()" style="position:absolute;top:14px;right:16px;background:rgba(0,0,0,.55);color:#fff;border:none;width:36px;height:36px;border-radius:50%;font-size:20px;cursor:pointer;z-index:10;line-height:1;">×</button>

        {{-- Header --}}
        <div style="background:linear-gradient(135deg,#0b1f5e,#1a3a9c);padding:18px 28px;display:flex;align-items:center;gap:14px;">
            <img src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/382739024_122093878028065107_4670015633976527_n.jpg?stp=dst-jpg_tt6&cstp=mx798x799&ctp=s798x799&_nc_cat=105&ccb=1-7&_nc_sid=6ee11a&_nc_ohc=dAmkFjfXD_MQ7kNvwETAENu&_nc_oc=AdobiKNxHBdrucxQN8w8S_4q5QrS6v2B1apE1REPNn7i3NiLNLA6qPmkPcuXJ2chsfM&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=WCNPCu5bd98w8AaCJM47Fg&_nc_ss=7b2a8&oh=00_Af_S9Z3vdoN-arTURzCTmG3N67IhEhWujDPKR2OFrNfU3w&oe=6A352CDD"
                 style="width:46px;height:46px;border-radius:50%;border:2px solid #f5a623;" alt="Logo">
            <div>
                <div style="color:#f5a623;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;">Saraswati Secondary School</div>
                <div style="color:#fff;font-size:1.1rem;font-weight:800;">📢 Important Notices</div>
            </div>
        </div>

        {{-- Dynamic images grid --}}
        <div style="display:grid;grid-template-columns:repeat({{ min($urgentNotices->count(), 2) }},1fr);gap:0;">
            @foreach($urgentNotices->take(4) as $i => $un)
            <div style="position:relative;overflow:hidden;cursor:pointer;{{ $i > 0 ? 'border-left:2px solid #fff;' : '' }}"
                 @if($un->image) onclick="openLightbox('{{ $un->image }}')" @endif>

                @if($un->image)
                    <img src="{{ $un->image }}"
                         style="width:100%;height:320px;object-fit:cover;display:block;transition:transform .3s;"
                         onmouseover="this.style.transform='scale(1.04)'"
                         onmouseout="this.style.transform='scale(1)'"
                         alt="{{ $un->title }}">
                @else
                    <div style="width:100%;height:320px;background:linear-gradient(135deg,#0b1f5e,#1a3a9c);display:flex;align-items:center;justify-content:center;font-size:48px;">📢</div>
                @endif

                <div style="position:absolute;bottom:0;left:0;right:0;background:linear-gradient(transparent,rgba(11,31,94,.85));padding:18px 16px 14px;">
                    <div style="color:#f5a623;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">{{ ucfirst($un->category) }}</div>
                    <div style="color:#fff;font-size:.92rem;font-weight:700;margin-top:3px;">{{ $un->title }}</div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Footer --}}
        <div style="padding:14px 24px;background:#f8f9fb;display:flex;justify-content:space-between;align-items:center;border-top:1px solid #eee;">
            <label style="display:flex;align-items:center;gap:8px;font-size:.83rem;color:#64748b;cursor:pointer;">
                <input type="checkbox" id="dontShowAgain" onchange="handleDontShow(this)">
                Don't show again today
            </label>
            <div style="display:flex;gap:10px;">
                <a href="/notices" style="background:#0b1f5e;color:#fff;padding:8px 20px;border-radius:8px;font-size:.85rem;font-weight:700;text-decoration:none;">View All Notices →</a>
                <button onclick="closeWelcomePopup()" style="background:#f1f3f5;color:#333;padding:8px 20px;border-radius:8px;font-size:.85rem;font-weight:700;border:none;cursor:pointer;">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes popupSlideUp {
    from { opacity:0; transform:translateY(30px) scale(.97); }
    to   { opacity:1; transform:translateY(0) scale(1); }
}
@media(max-width:600px) {
    #welcomePopup > div > div:nth-child(3) { grid-template-columns:1fr !important; }
    #welcomePopup > div > div:nth-child(3) img { height:200px !important; }
}
</style>

<script>
(function() {
    var today  = new Date().toDateString();
    var hidden = localStorage.getItem('popupHiddenDate');
    if (hidden !== today) {
        document.getElementById('welcomePopup').style.display = 'flex';
    }
})();
function closeWelcomePopup() {
    document.getElementById('welcomePopup').style.display = 'none';
}
function handleDontShow(checkbox) {
    if (checkbox.checked) {
        localStorage.setItem('popupHiddenDate', new Date().toDateString());
    } else {
        localStorage.removeItem('popupHiddenDate');
    }
}
document.getElementById('welcomePopup').addEventListener('click', function(e) {
    if (e.target === this) closeWelcomePopup();
});
</script>
@endif
{{-- ══ END POPUP ══ --}}

{{-- ── HERO SLIDER ── --}}
<div class="hero-wrap">
    <div class="slides" id="slides">

        {{-- SLIDE 1 --}}
        <div class="slide">
            <img src="{{ asset('assets/images/slider-1.jpg') }}" alt="School Building">
            <div class="slide-overlay" style="background:linear-gradient(135deg,rgba(11,31,94,.82),rgba(11,31,94,.28))">
                <div class="slide-text">
                    <span class="slide-eyebrow">Welcome to</span>
                    <h1>Saraswati Secondary School</h1>
                    <p>Quality Education · Discipline · Innovation</p>
                    <div class="slide-btns">
                        <a href="#about" class="btn-hero gold">Discover More</a>
                        <a href="#contact" class="btn-hero outline">Contact uss.</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- SLIDE 2 --}}
        <div class="slide">
            <img src="{{ asset('assets/images/slider-2.jpg') }}" alt="Technical education">
            <div class="slide-overlay" style="background:linear-gradient(135deg,rgba(38, 132, 142, 0.8),rgba(26,107,58,.28))">
                <div class="slide-text">
                    <span class="slide-eyebrow">Explore Programs</span>
                    <h1>Technical &amp; General Education</h1>
                    <p>Preparing students for a future of excellence</p>
                    <div class="slide-btns">
                        <a href="#streams" class="btn-hero gold">Explore Streams</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- SLIDE 3 --}}
        <div class="slide">
            <img src="{{ asset('assets/images/slider-3.jpg') }}" alt="Admission open">
            <div class="slide-overlay" style="background:linear-gradient(135deg,rgba(223, 155, 148, 0.8),rgba(192,57,43,.28))">
                <div class="slide-text">
                    <span class="slide-eyebrow">Now Open</span>
                    <div class="slide-btns">
                        <a href="#" onclick="openAdmission()" class="btn-hero gold">Apply Now</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- SLIDE 4 --}}
        <div class="slide">
            <img src="{{ asset('assets/images/autisim.jpg') }}" alt="Autism Centre">
            <div class="slide-overlay" style="background:linear-gradient(135deg,rgba(99,62,58,0.8),rgba(253,158,147,0.28))">
                <div class="slide-text">
                    <span class="slide-eyebrow">We Facilitate:</span>
                    <h1>Koshi Province's Best Autism Support Centre</h1>
                    <p>
                        Specialized education and therapy support for
                        Autism Spectrum Disorder (ASD),
                        Blindness / Visual Impairment,
                        Hearing Impairment,
                        and Inclusive Learning.
                    </p>
                    <div class="slide-btns">
               <a href="{{ url('/autism-centre') }}" class="btn-hero gold">See Centre</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <button class="hero-prev" onclick="changeSlide(-1)" aria-label="Previous slide">
        <i class="fa fa-chevron-left"></i>
    </button>
    <button class="hero-next" onclick="changeSlide(1)" aria-label="Next slide">
        <i class="fa fa-chevron-right"></i>
    </button>
    <div class="hero-dots" id="heroDots"></div>
</div>

{{-- ── STATS BAR ── --}}
<div class="stats-bar">
    <div class="container">
        <div class="stats-grid">

            <div class="stat-item">
                <div class="stat-num" id="cnt1">0</div>
                <div class="stat-label">Students Enrolled</div>
            </div>

            <div class="stat-item">
                <div class="stat-num" id="cnt2">0</div>
                <div class="stat-label">Teachers</div>
            </div>

            <div class="stat-item">
                <div class="stat-num" id="cnt3">0</div>
                <div class="stat-label">Years of Excellence</div>
            </div>

            <div class="stat-item">
                <div class="stat-num" id="cnt4">0</div>
                <div class="stat-label">SEE Pass Rate</div>
            </div>

            <div class="stat-item">
                <div class="stat-num" id="cnt5">0</div>
                <div class="stat-label">SLC Pass Rate</div>
            </div>

        </div>
    </div>
</div>

{{-- ── QUICK ACCESS TILES ── --}}
<div class="qa-section">
    <div class="container">
        <div class="qa-grid">

            <a href="/notices" class="qa-tile">
                <i class="fa fa-bell"></i>
                <span>Notices</span>
            </a>

            <a href="https://www.instagram.com/sssengineeringdamak/" class="qa-tile"><br>
                <i class="fa-brands fa-instagram fa-lg"></i>
                <span>instagram</span>
            </a>

            <a href="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/715810342_122324259944065107_7584994657376475330_n.jpg?stp=cp6_dst-jpg_tt6&cstp=mx1179x1078&ctp=s1179x1078&_nc_cat=109&ccb=1-7&_nc_sid=833d8c&_nc_ohc=Ui49ee7IHaIQ7kNvwH2v_Yu&_nc_oc=AdpGV_G-BhIei6P1CPX0SRk7XxikvwO7GyNMMUG1sTzvmUFqw3esoAv0j13hJXQXOxM&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=X3AlrtBnUr_AbKa4qT7Oeg&_nc_ss=7b2a8&oh=00_Af-Ykirn5SoxrvS4Rb5A3TWUM2uoaIQBnH6Y6bxCk2-95g&oe=6A30018C" class="qa-tile">
                <i class="fa fa-calendar"></i>
                <span>Routines</span>
            </a>

            <a href="#gallery" class="qa-tile">
                <i class="fa fa-images"></i>
                <span>Gallery</span>
            </a>

            <a href="/admission" class="qa-tile highlight">
                <i class="fa fa-file-pen"></i>
                <span>Admission</span>
            </a>

            <a href="mailto:saraswatitechschool@gmail.com" class="qa-tile">
                <i class="fa fa-envelope"></i>
                <span>Contact</span>
            </a>

        </div>
    </div>
</div>

{{-- ── ABOUT SECTION ── --}}
<section id="about" class="section-about">
    <div class="container">
        <div class="about-grid">

            <div class="about-img-col" data-animate="fade-left">
                <div class="about-img-wrap">
 <img src="{{ asset('assets/images/school-building.jpg') }}" alt="School Building">
                    <div class="about-badge">
                        <span class="badge-year">2024</span>
                        <span class="badge-sub">B.S. Founded</span>
                    </div>
                </div>
            </div>

            <div class="about-content-col" data-animate="fade-right">
                <div class="section-eyebrow">About Our School</div>
                <h2 class="section-title">श्री सरस्वती माध्यमिक विद्यालय</h2>
                <p class="about-lead">
                    Saraswati Secondary School, located in Damak-9, Jhapa, is one of the
                    leading community schools dedicated to providing quality education with
                    discipline, innovation, and practical learning.
                </p>
                <p class="about-body">
                    The school offers both <strong>General Stream</strong> and
                    <strong>Technical Stream</strong> programs under Nepal Government
                    curriculum, with state-of-the-art facilities including an AC Computer
                    Lab, High-Speed Internet, and Interactive Panel Boards.
                </p>

                <div class="feature-grid">
                    <div class="feature-item"><i class="fa-solid fa-circle-check" style="color:#22c55e;"></i> Government Approved</div>
                    <div class="feature-item"><i class="fa-solid fa-circle-check" style="color:#22c55e;"></i> AC Computer Lab</div>
                    <div class="feature-item"><i class="fa-solid fa-circle-check" style="color:#22c55e;"></i> Skilled Faculty</div>
                    <div class="feature-item"><i class="fa-solid fa-circle-check" style="color:#22c55e;"></i> High Speed Internet</div>
                    <div class="feature-item"><i class="fa-solid fa-circle-check" style="color:#22c55e;"></i> Interactive Panels</div>
                    <div class="feature-item"><i class="fa-solid fa-circle-check" style="color:#22c55e;"></i> SEE Preparation</div>
                </div>

                <div class="about-boxes">
                    <div class="about-box mission">
                        <h5>🎯 Our Mission</h5>
                        <p>To provide quality, practical and technology-based education for every student.</p>
                    </div>
                    <div class="about-box vision">
                        <h5>🌟 Our Vision</h5>
                        <p>To produce skilled, disciplined and responsible citizens for the nation.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── PRINCIPAL MESSAGE ── --}}
<section id="principal-message" class="section-principal">
    <div class="container">
        <div class="section-head">
            <div class="section-eyebrow">Leadership</div>
            <h2 class="section-title">Principal's Message</h2>
            <div class="gold-line"></div>
        </div>

        <div class="principal-grid">

            <div class="principal-img-col" data-animate="fade-left">
                <div class="principal-img-wrap">
                   <img src="{{ asset('assets/images/principal.jpg') }}" alt="Principal Sitaram Dhakal">
                    <div class="principal-name-card">
                        <h3>Sitaram Dhakal</h3>
                        <p>Principal</p>
                    </div>
                </div>
            </div>

            <div class="principal-msg-col" data-animate="fade-right">
                <div class="principal-card">
                    <i class="fa fa-quote-left quote-icon"></i>
                    <p class="english-text">
                       Welcome to Saraswati Secondary School. We are dedicated to providing quality education that nurtures the intellectual, physical, and moral growth of our students. Our commitment is to foster an environment where every child can thrive and achieve their full potential.
                    </p>
                        <p class="english-text">
                            We believe in a holistic approach to education, balancing academic rigor with extracurricular activities to prepare our students for the challenges of the modern world.


                        </p >




                    <a href="https://www.facebook.com/sitaram.dhakal.79" target="_blank" class="btn-facebook">
                        <i class="fab fa-facebook"></i> Contact Principal
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
{{-- ── STREAMS SECTION ── --}}
<section id="streams" class="section-streams">
    <div class="container">
        <div class="section-head">
            <div class="section-eyebrow">Programs Offered</div>
            <h2 class="section-title">Our Academic Streams</h2>
            <p class="section-sub">Technical and General Education Programs</p>
            <div class="gold-line"></div>
        </div>

        <div class="streams-grid">

            {{-- TECHNICAL --}}
            <div class="stream-card tech-stream" data-animate="fade-up">
                <div class="stream-head tech-head">
                    <i class="fa fa-computer"></i>
                    <h3>Technical Stream</h3>
                    <p>Computer Engineering Program</p>
                </div>

                <div class="stream-body">
                    <h5>Core Subjects</h5>
                    <ul class="subject-list">
                        <li><i class="fa-solid fa-circle-check check-green"></i> Web Designing</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> DBMS</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Electro System</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Microprocessor</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Fundamentals of Computer</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Hardware &amp; Networking</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> C Programming</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> OOP</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Computer Repairing</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Practical Lab</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Project Work</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Viva Voce</li>
                    </ul>

                    <h5 class="mt-3">Facilities</h5>
                    <ul class="subject-list">
                        <li><i class="fa-solid fa-circle-check check-green"></i> AC Computer Lab</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> High Speed Internet</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> High Speed PCs</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Interactive Panel Board</li>
                    </ul>
                </div>

                <div class="stream-actions">
                    <a href="{{ url('/streams/technical') }}" class="btn-stream tech-btn">View Technical Stream</a>
                    <a href="{{ url('/admission?stream=technical') }}" class="btn-stream outline-btn">Apply Now</a>
                </div>
            </div>

            {{-- GENERAL --}}
            <div class="stream-card general-stream" data-animate="fade-up" style="--delay:.15s">
                <div class="stream-head gen-head">
                    <i class="fa fa-book-open"></i>
                    <h3>General Stream</h3>
                    <p>Humanities, Science &amp; Management</p>
                </div>

                <div class="stream-body">
                    <h5>Core Subjects</h5>
                    <ul class="subject-list">
                        <li><i class="fa-solid fa-circle-check check-green"></i> Compulsory English</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Compulsory Nepali</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Mathematics</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Optional Mathematics</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Science</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Social Studies</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Health &amp; Population</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Accountancy</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Economics</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Business Studies</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Computer Education</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Moral Education</li>
                    </ul>

                    <h5 class="mt-3">Facilities</h5>
                    <ul class="subject-list">
                        <li><i class="fa-solid fa-circle-check check-green"></i> High Speed Internet</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> High Speed PCs</li>
                        <li><i class="fa-solid fa-circle-check check-green"></i> Interactive Panel Board</li>
                    </ul>

                    <div class="stream-actions">
                        <a href="{{ url('/streams/general') }}" class="btn-stream gen-btn">View General Stream</a>
                        <a href="{{ url('/admission?stream=general') }}" class="btn-stream outline-btn">Apply Now</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ── NOTICE SECTION ── --}}
<section id="notice" class="section-notices">
    <div class="container">
        <div class="section-head">
            <div class="section-eyebrow">Announcements</div>
            <h2 class="section-title">Latest Notices</h2>
            <p class="section-sub">Stay updated with school announcements</p>
            <div class="gold-line"></div>
        </div>

        <div class="notices-grid">

            <div class="notice-card" data-animate="fade-up">
                <div class="notice-date-col" style="background:var(--royal)">
                    <div class="notice-day">14</div>
                    <div class="notice-month">May</div>
                </div>
                <div class="notice-content">
                    <h4>Admission Open for Grade 11</h4>
                    <p>Admission is now open for Science, Management and Technical streams for academic year 2083 B.S. Contact the school administration or visit the office.</p>
                    <a href="https://www.facebook.com/saraswatidamak2024" target="_blank" class="notice-btn royal-btn">Contact Now</a>
                </div>
            </div>

            <div class="notice-card" data-animate="fade-up" style="--delay:.1s">
                <div class="notice-date-col" style="background:var(--success)">
                    <div class="notice-day">21</div>
                    <div class="notice-month">Jestha</div>
                </div>
                <div class="notice-content">
                    <h4>Monthly Examination Routine</h4>
                    <p>Monthly test routine published for Class 9, 10, 11 &amp; 12. Please check the notice board or visit the office.</p>
                    <a href="/notices" class="notice-btn green-btn">View Routine</a>
                </div>
            </div>

            <div class="notice-card" data-animate="fade-up" style="--delay:.2s">
                <div class="notice-date-col" style="background:var(--gold)">
                    <div class="notice-day" style="color:var(--navy)">05</div>
                    <div class="notice-month" style="color:var(--navy)">June</div>
                </div>
                <div class="notice-content">
                    <h4>SEE Result Celebration</h4>
                    <p>Congratulations to all students who passed SEE with excellent grades. Special ceremony on June 10 at school premises.</p>
                    <a href="/notices" class="notice-btn gold-btn">Details</a>
                </div>
            </div>

            <div class="notice-card" data-animate="fade-up" style="--delay:.3s">
                <div class="notice-date-col" style="background:var(--crimson)">
                    <div class="notice-day">01</div>
                    <div class="notice-month">July</div>
                </div>
                <div class="notice-content">
                    <h4>Annual Sports Week 2083</h4>
                    <p>Annual sports competition starting July 1st. All students are encouraged to participate in various events.</p>
                    <a href="/notices" class="notice-btn crimson-btn">Learn More</a>
                </div>
            </div>

        </div>

        <div class="notices-footer">
            <a href="/notices" class="btn-primary-outline">View All Notices →</a>
        </div>

        {{-- Entrance CTA --}}
        <div class="entrance-cta">
            <div class="entrance-cta-inner">
                <div>
                    <h5>🎓 Entrance Open for +2 (Technical &amp; General)</h5>
                    <p>Apply now for academic session 2083 B.S.</p>
                </div>
                <a href="/entrance-form" class="btn-entrance">Apply Now</a>
            </div>
        </div>

    </div>
</section>


{{-- ── GALLERY ── --}}
<section id="gallery" class="section-gallery">
    <div class="container">
        <div class="section-head">
            <div class="section-eyebrow">School Life</div>
            <h2 class="section-title">School Gallery</h2>
            <p class="section-sub">Memories, Events &amp; Activities</p>
            <div class="gold-line"></div>
        </div>

        <div class="gallery-albums">

            <div class="album-card" data-animate="fade-up">
                <div class="album-grid">
                     <img src="https://scontent.fmey2-1.fna.fbcdn.net/v/t39.30808-6/710986214_122324130080065107_1899880333533145883_n.jpg?stp=cp6_dst-jpg_tt6&cstp=mx2048x1536&ctp=s2048x1536&_nc_cat=101&ccb=1-7&_nc_sid=833d8c&_nc_ohc=ALrOqFEEKH0Q7kNvwGSM_pm&_nc_oc=AdpjZiOHKOQoTnGC6WlBP9samxZwPy2Hm2YWsRiBLa2ju4FsuWt5U0uBkovOxzMsHGw&_nc_zt=23&_nc_ht=scontent.fmey2-1.fna&_nc_gid=Bil_WNkKBnuV5bZisKsHkg&_nc_ss=7b2a8&oh=00_Af84HqKLdNYtpkNNKzePTwbXx1YlUg4q0KtHu6ifrogqGw&oe=6A33D120" onclick="openLightbox(this.src)" alt="">
                      <img src="https://scontent.fmey1-1.fna.fbcdn.net/v/t39.30808-6/705003242_122323190294065107_5863993479970182125_n.jpg?stp=cp6_dst-jpg_tt6&cstp=mx1536x2048&ctp=s1536x2048&_nc_cat=108&ccb=1-7&_nc_sid=833d8c&_nc_ohc=dwieWDTN96wQ7kNvwHOZfAt&_nc_oc=AdrsRxxH5z7yhVkh1duPGy7htIEmddOprahY9v9SKg2mVqdLZqUuQTt0tZrPPatHqE0&_nc_zt=23&_nc_ht=scontent.fmey1-1.fna&_nc_gid=2D5eCvnK5klWaOZ_QdKWsw&_nc_ss=7b2a8&oh=00_Af8KbYLxxG_GZXeVeDOW2DjdCHK0vuKyBvhAl2Qv0bkVJw&oe=6A33D9B7" onclick="openLightbox(this.src)" alt="">
                       <img src="https://scontent.fmey2-1.fna.fbcdn.net/v/t39.30808-6/703085189_122322323840065107_6444868536525479261_n.jpg?stp=dst-jpg_tt6&cstp=mx480x637&ctp=s480x637&_nc_cat=102&ccb=1-7&_nc_sid=833d8c&_nc_ohc=_R5HfNyWUp8Q7kNvwErZ2Ep&_nc_oc=AdpsjBuOmVjxNZFZNVYgRtsPDBNORdxyHiB4VB7smq1dgvBkfp0J7Ok5TcQH406HnFk&_nc_zt=23&_nc_ht=scontent.fmey2-1.fna&_nc_gid=ft4BrSwtQFMlhWuBAO6f_A&_nc_ss=7b2a8&oh=00_Af_aWe4qe7hN-95be3r_YkFuLPuy-dTW7pAhaNnpaDIulw&oe=6A33D14C" onclick="openLightbox(this.src)" alt="">
                        <img src="https://scontent.fmey1-1.fna.fbcdn.net/v/t39.30808-6/692391491_122321201366065107_2259412214060865745_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1536&ctp=s2048x1536&_nc_cat=106&ccb=1-7&_nc_sid=833d8c&_nc_ohc=XLaxjLP7N1wQ7kNvwGvSZup&_nc_oc=AdrlNBwiHxZMZ0WgnXvOfp7kVGNiF4CcM5qiiDr9hAUo5rWNs1OP-lpVcrgP0DtTBH0&_nc_zt=23&_nc_ht=scontent.fmey1-1.fna&_nc_gid=s1CJT8JDjPTKFu1hcNJrOA&_nc_ss=7b2a8&oh=00_Af8N2wICMFu38AhzaJXGmGT4bHGFGaTfTNUfvHQf1oRHEA&oe=6A33F18E" onclick="openLightbox(this.src)" alt="">
                </div>
                <div class="album-label">School Life</div>
            </div>

            <div class="album-card" data-animate="fade-up" style="--delay:.1s">
                <div class="album-grid">
                   <img src="https://scontent.fmey2-1.fna.fbcdn.net/v/t1.15752-9/717185999_2010375576245642_2034445254120119482_n.jpg?_nc_cat=111&ccb=1-7&_nc_sid=fc17b8&_nc_ohc=B72uv8-EPq0Q7kNvwHF2kOI&_nc_oc=AdpEwucldHWiMHG1GtdVMeZP4kmvaNF1KUz0OJVnR6pif6bqQcpq_hJHWc6TeYX19Q0&_nc_zt=23&_nc_ht=scontent.fmey2-1.fna&_nc_ss=7baaf&oh=03_Q7cD5gF4cxWWKEua2PbqqY4TVBv8UNl84YiFGZq8OJbJpVnYNQ&oe=6A556BD1" onclick="openLightbox(this.src)" alt="">
                      <img src="https://saraswatidamak.edu.np/assets/images/sport/bad1.png" onclick="openLightbox(this.src)" alt="">
                       <img src="https://scontent.fmey1-1.fna.fbcdn.net/v/t39.30808-6/602337982_122198031626471829_162915635585582371_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1152&ctp=s2048x1152&_nc_cat=105&ccb=1-7&_nc_sid=833d8c&_nc_ohc=62rVDRCAN7UQ7kNvwFusHw0&_nc_oc=AdpyOthF5svAI4-Ub5S7KddCUVCu_n6H8rkV3AaE7R6T0nCAtVDMDrwBEJIrImxqp4s&_nc_zt=23&_nc_ht=scontent.fmey1-1.fna&_nc_gid=2ysp3uj4bhd2UVdpkMf77A&_nc_ss=7b2a8&oh=00_Af90ZitL9tx0rklyKijLOoXAhdTQREmnXkJCcbh3WMIgAw&oe=6A33CA4F" onclick="openLightbox(this.src)" alt="">
                        <img src="https://scontent.fmey1-1.fna.fbcdn.net/v/t39.30808-6/601853074_122197985360471829_2279481151822456204_n.jpg?stp=cp6_dst-jpg_tt6&cstp=mx2048x1536&ctp=s2048x1536&_nc_cat=104&ccb=1-7&_nc_sid=833d8c&_nc_ohc=6kr0iQxz2RAQ7kNvwHUyEmq&_nc_oc=AdqpXaRPF7Wy5p5C5lcVohxRF1ELqfACQ2gatSVBlncUaC6O4QMjM4cwxaE-eQIEyvc&_nc_zt=23&_nc_ht=scontent.fmey1-1.fna&_nc_gid=I2TTDMgMN6ylQizFwcRHTw&_nc_ss=7b2a8&oh=00_Af_e8Bn5JWdpG7vh_TiqpzS6beTR77yYt2ydY7PgNFJPbw&oe=6A33E0CD" onclick="openLightbox(this.src)" alt="">
                </div>
                <div class="album-label">Sports Events</div>
            </div>

            <div class="album-card" data-animate="fade-up" style="--delay:.2s">
                <div class="album-grid">
             <img src="" onclick="openLightbox(this.src)" alt="">
                      <img src="" onclick="openLightbox(this.src)" alt="">
                       <img src="https://scontent.fmey1-1.fna.fbcdn.net/v/t39.30808-6/587116098_122194894154471829_8550489878667257831_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1536&ctp=s2048x1536&_nc_cat=108&ccb=1-7&_nc_sid=127cfc&_nc_ohc=umFcrxADb9EQ7kNvwHqOQf4&_nc_oc=AdoVVRu7_rohKYv6MwFWUaHtCbJcrvxmgwFZM9_lcqbdVptADtKk3Gc4h2f1RXqt5v4&_nc_zt=23&_nc_ht=scontent.fmey1-1.fna&_nc_gid=vLpwpv9KqWoLz1RQhqAW_A&_nc_ss=7b2a8&oh=00_Af_c4cOqdaVvbEf7R8w6B2jCxSpoVPo4fnjYHY1MkMDMUg&oe=6A33EDAD" onclick="openLightbox(this.src)" alt="">
                    <img src="https://saraswatidamak.edu.np/assets/images/Computer_Lab.jpeg" onclick="openLightbox(this.src)" alt="">

                </div>
                <div class="album-label">LAB</div>
            </div>

            <div class="album-card" data-animate="fade-up" style="--delay:.3s">
                <div class="album-grid">
                    <img src="https://scontent.fmey2-1.fna.fbcdn.net/v/t1.15752-9/715789873_888225267660814_2272859253035843474_n.jpg?_nc_cat=101&ccb=1-7&_nc_sid=fc17b8&_nc_ohc=KoYPWDr8d5YQ7kNvwFR5225&_nc_oc=AdrZ5n8qNL7E2TQ0Sf7e_BLeCGQ9kSOZ-nVwyNlt6PuGj-avIZ68GT5dl4AiVDPif8E&_nc_zt=23&_nc_ht=scontent.fmey2-1.fna&_nc_ss=7baaf&oh=03_Q7cD5gEBsgM9cAVYSX8k5C-eT-oUTQpRFoxPE_Qr14Lss6UppA&oe=6A556C95" onclick="openLightbox(this.src)" alt="">
                    <img src="https://scontent.fmey1-1.fna.fbcdn.net/v/t39.30808-6/473685507_122144560742471829_792852919456053920_n.jpg?stp=cp6_dst-jpg_tt6&cstp=mx2048x1536&ctp=s2048x1536&_nc_cat=105&ccb=1-7&_nc_sid=833d8c&_nc_ohc=qTMLIbVGOtAQ7kNvwHz84uB&_nc_oc=AdqTMQFniuRj2E3eGKvj5YMiixN2c3P6qbwxBhtzxdf16VfclHWJ6vPbulb1Am_D9_s&_nc_zt=23&_nc_ht=scontent.fmey1-1.fna&_nc_gid=WMks57AtmMzKJlbF1pHEqw&_nc_ss=7b2a8&oh=00_Af-BUdmHi3awrbZFTPOSpq3xM1L9hsLcQDd1EjemiliS0g&oe=6A33DFAD" onclick="openLightbox(this.src)" alt="">
                    <img src="https://scontent.fmey2-1.fna.fbcdn.net/v/t1.15752-9/717993286_4448317478736293_7508629680979098849_n.jpg?_nc_cat=103&ccb=1-7&_nc_sid=fc17b8&_nc_ohc=BnxbnwzG7HIQ7kNvwGJhEL6&_nc_oc=AdoxFA8ie8nHgU02m2X-OCZR21GjrdyNB-pIAh2kav7P0nxkmYYTo4NriHw4VznGyMg&_nc_zt=23&_nc_ht=scontent.fmey2-1.fna&_nc_ss=7baaf&oh=03_Q7cD5gExbpye96SSm08UkrAvscdF59pVbTNN9Nxa-qiL0O21wA&oe=6A556018" onclick="openLightbox(this.src)" alt="">
                    <img src=" https://scontent.fmey2-1.fna.fbcdn.net/v/t39.30808-6/472647323_122141627972471829_1803045500056776781_n.jpg?stp=dst-jpg_tt6&cstp=mx1200x1600&ctp=s1200x1600&_nc_cat=101&ccb=1-7&_nc_sid=833d8c&_nc_ohc=NV2MlENJVRoQ7kNvwGpsKlJ&_nc_oc=Adrz_X-NQWF7-HStZHLJT26Z4fgTom96a0txHxKx6Zz54eCas1IHacCLjQlvmaj3o-Q&_nc_zt=23&_nc_ht=scontent.fmey2-1.fna&_nc_gid=RMAYrxwF0-mMEwpWvro8xQ&_nc_ss=7b2a8&oh=00_Af_etWjBIskAv1gxtyZCs94hvxU6epc7AX720YpG1oP_uA&oe=6A33C4CC" onclick="openLightbox(this.src)" alt="">
                </div>
                <div class="album-label">our achivements</div>
            </div>

        </div>

        <div class="gallery-btn-wrapper" style="text-align:center; margin-top:30px;">
            <a href="{{ url('/gallery/albums') }}" class="see-gallery-btn">See Full Gallery</a>
        </div>
    </div>
</section>


{{-- ── CONTACT ── --}}
<section id="contact" class="section-contact">
    <div class="container">
        <div class="section-head">
            <div class="section-eyebrow">Get in Touch</div>
            <h2 class="section-title">Contact Our School</h2>
            <div class="gold-line"></div>
        </div>

        <div class="contact-grid">

            {{-- LEFT: Contact Info --}}
            <div class="contact-info" data-animate="fade-left">

                <div class="contact-card-item">
                    <div class="cc-icon"><i class="fa fa-phone"></i></div>
                    <div>
                        <h5>Phone</h5>
                        <p>
                            <a href="tel:023570620">023-570620</a>
                            &nbsp;|&nbsp;
                            <a href="tel:9852675320">9852675320</a>
                        </p>
                    </div>
                </div>

                <div class="contact-card-item">
                    <div class="cc-icon"><i class="fa fa-envelope"></i></div>
                    <div>
                        <h5>Email</h5>
                        <p><a href="mailto:saraswatitechschool@gmail.com">saraswatitechschool@gmail.com</a></p>
                    </div>
                </div>

                <div class="contact-card-item">
                    <div class="cc-icon"><i class="fa fa-location-dot"></i></div>
                    <div>
                        <h5>Address</h5>
                        <p>Damak-9, Itabhatta, Jhapa, Nepal</p>
                    </div>
                </div>

                <div class="contact-card-item">
                    <div class="cc-icon"><i class="fa fa-clock"></i></div>
                    <div>
                        <h5>Office Hours</h5>
                        <p>Mon – Fri: 10:00 AM – 4:00 PM</p>
                        <div id="liveStatusInline"></div>
                    </div>
                </div>

                <div class="social-row">
                    <a href="https://facebook.com/saraswatidamak2024" target="_blank" class="social-btn fb">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="mailto:saraswatitechschool@gmail.com" class="social-btn mail">
                        <i class="fa fa-envelope"></i>
                    </a>
                </div>

            </div>
            {{-- END LEFT --}}

            {{-- RIGHT: Grievance Form --}}
            <div class="contact-form-col" data-animate="fade-right" id="grievance">

                {{-- Success Alert --}}
                @if(session('grievance_success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-start gap-2 mb-3 shadow-sm" role="alert">
                        <i class="fas fa-circle-check fs-5 text-success mt-1"></i>
                        <div>
                            <strong>Submitted!</strong><br>
                            <small>{{ session('grievance_success') }}</small>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Form Card --}}
                <div class="card shadow-sm border-0 rounded-4 h-100">

                    <div class="card-header bg-danger text-white rounded-top-4 py-3 px-4">
                        <h5 class="mb-0 fw-semibold">
                            <i class="fas fa-file-pen me-2"></i> Submit a Grievance
                        </h5>
                        <small class="opacity-75">Reviewed within 2–3 working days</small>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('grievance.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf

                            {{-- Parent & Student Name --}}
                            <div class="row g-2 mb-2">
                                <div class="col-sm-6">
                                    <label class="form-label fw-semibold small">Parent / Guardian Name <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                                        <input type="text" name="parent_name"
                                               class="form-control @error('parent_name') is-invalid @enderror"
                                               placeholder="Full name" value="{{ old('parent_name') }}" required>
                                        @error('parent_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-semibold small">Student Name <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="fas fa-user-graduate text-muted"></i></span>
                                        <input type="text" name="student_name"
                                               class="form-control @error('student_name') is-invalid @enderror"
                                               placeholder="Student's full name" value="{{ old('student_name') }}" required>
                                        @error('student_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Class, Contact, Email --}}
                            <div class="row g-2 mb-2">
                                <div class="col-sm-4">
                                    <label class="form-label fw-semibold small">Class <span class="text-danger">*</span></label>
                                    <select name="class" class="form-select form-select-sm @error('class') is-invalid @enderror" required>
                                        <option value="">Select</option>
                                        @foreach(['Nursery','LKG','UKG','Class 1','Class 2','Class 3','Class 4','Class 5','Class 6','Class 7','Class 8','Class 9','Class 10','Class 11','Class 12'] as $cls)
                                            <option value="{{ $cls }}" {{ old('class') == $cls ? 'selected' : '' }}>{{ $cls }}</option>
                                        @endforeach
                                    </select>
                                    @error('class')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-4">
                                    <label class="form-label fw-semibold small">Contact <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="fas fa-phone text-muted"></i></span>
                                        <input type="text" name="contact_number"
                                               class="form-control @error('contact_number') is-invalid @enderror"
                                               placeholder="98XXXXXXXX" value="{{ old('contact_number') }}" required>
                                        @error('contact_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <label class="form-label fw-semibold small">Email <span class="text-muted fw-normal">(Optional)</span></label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
                                        <input type="email" name="email"
                                               class="form-control @error('email') is-invalid @enderror"
                                               placeholder="optional" value="{{ old('email') }}">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Category --}}
                            <div class="mb-2">
                                <label class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                                <select name="category" class="form-select form-select-sm @error('category') is-invalid @enderror" required>
                                    <option value="">— Select a Category —</option>
                                    <optgroup label="Academic">
                                        <option value="academic"       {{ old('category') == 'academic'       ? 'selected' : '' }}>Academic</option>
                                        <option value="exam_result"    {{ old('category') == 'exam_result'    ? 'selected' : '' }}>Exam / Result</option>
                                        <option value="library"        {{ old('category') == 'library'        ? 'selected' : '' }}>Library</option>
                                    </optgroup>
                                    <optgroup label="Conduct &amp; Safety">
                                        <option value="discipline"     {{ old('category') == 'discipline'     ? 'selected' : '' }}>Discipline</option>
                                        <option value="bullying"       {{ old('category') == 'bullying'       ? 'selected' : '' }}>Bullying / Harassment</option>
                                        <option value="health_safety"  {{ old('category') == 'health_safety'  ? 'selected' : '' }}>Health &amp; Safety</option>
                                        <option value="teacher"        {{ old('category') == 'teacher'        ? 'selected' : '' }}>Teacher Conduct</option>
                                        <option value="staff"          {{ old('category') == 'staff'          ? 'selected' : '' }}>Non-Teaching Staff</option>
                                    </optgroup>
                                    <optgroup label="Facilities &amp; Services">
                                        <option value="fee_accounts"   {{ old('category') == 'fee_accounts'   ? 'selected' : '' }}>Fee / Accounts</option>
                                        <option value="transport"      {{ old('category') == 'transport'      ? 'selected' : '' }}>Transport</option>
                                        <option value="hostel"         {{ old('category') == 'hostel'         ? 'selected' : '' }}>Hostel</option>
                                        <option value="infrastructure"  {{ old('category') == 'infrastructure'  ? 'selected' : '' }}>Infrastructure / Facilities</option>
                                        <option value="canteen"        {{ old('category') == 'canteen'        ? 'selected' : '' }}>Canteen / Food</option>
                                    </optgroup>
                                    <option value="other"              {{ old('category') == 'other'          ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Message --}}
                            <div class="mb-2">
                                <label class="form-label fw-semibold small">Grievance Message <span class="text-danger">*</span></label>
                                <textarea name="message" rows="4"
                                          class="form-control form-control-sm @error('message') is-invalid @enderror"
                                          placeholder="Describe your concern in detail (min. 20 characters)..."
                                          required minlength="20">{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Attachment --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">
                                    Attachment <span class="text-muted fw-normal">(Optional — JPG, PNG, PDF, DOC · Max 2MB)</span>
                                </label>
                                <input type="file" name="attachment"
                                       class="form-control form-control-sm @error('attachment') is-invalid @enderror"
                                       accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                @error('attachment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Privacy Note --}}
                            <div class="d-flex gap-2 align-items-start mb-3">
                                <i class="fas fa-lock text-muted mt-1 small"></i>
                                <small class="text-muted">
                                    Your grievance is <strong>confidential</strong> — only seen by school administration.
                                </small>
                            </div>

                            {{-- Submit --}}
                            <div class="d-grid">
                                <button type="submit" class="btn btn-danger fw-semibold">
                                    <i class="fas fa-paper-plane me-2"></i> Submit Grievance
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
                {{-- End Form Card --}}

            </div>
            {{-- END RIGHT --}}

        </div>
    </div>

    {{-- Grievance Success Popup --}}
@if(session('grievance_success'))
<div class="modal fade" id="grievanceSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-body text-center p-5">

                {{-- Animated Check Icon --}}
                <div class="mb-4">
                    <div style="width:80px;height:80px;background:#d1fae5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                        <i class="fas fa-circle-check text-success" style="font-size:2.5rem;"></i>
                    </div>
                </div>

                <h4 class="fw-bold text-success mb-2">Submitted!</h4>
                <p class="text-muted mb-4">
                    Your grievance has been submitted successfully.<br>
                    We will contact you within <strong>2–3 working days</strong>.
                </p>

                <button type="button" class="btn btn-success px-5 fw-semibold rounded-pill"
                        data-bs-dismiss="modal">
                    OK, Got it!
                </button>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = new bootstrap.Modal(document.getElementById('grievanceSuccessModal'));
        modal.show();
    });
</script>
@endif
</section>
{{-- ── END CONTACT ── --}}

{{-- ── LIGHTBOX ── --}}
<div id="lightbox" class="lightbox-overlay" onclick="closeLightbox()">
    <button class="lightbox-close-btn" onclick="closeLightbox()">×</button>
    <img id="lightboxImg" src="" alt="Preview">
</div>

{{-- ── ADMISSION MODAL ── --}}
<div id="admissionModal" class="modal-overlay">
    <div class="modal-box">
        <button class="modal-close-btn" onclick="closeAdmission()">×</button>
        <h3>📚 Admission Open 2083 B.S.</h3>
        <p class="modal-sub">Technical &amp; General Stream</p>
        <div class="modal-info">
            <p><strong>Streams Available:</strong></p>
            <p>• Technical Stream (Computer Engineering)</p>
            <p>• General Stream (Science / Management)</p>
            <br>
            <p><strong>Documents Required:</strong></p>
            <p>• SEE Marksheet / Character Certificate</p>
            <p>• Citizenship / Birth Certificate</p>
            <p>• 2 passport-size photos</p>
        </div>
        <a href="https://facebook.com/saraswatidamak2024" target="_blank" class="modal-cta-btn">
            Contact Admissions Office
        </a>
    </div>
</div>

{{-- ALL ORIGINAL STYLES — UNCHANGED --}}
<style>
    :root {
        --navy: #0b1f5e;
        --royal: #1a3a9c;
        --gold: #f5a623;
        --gold-dk: #d4870a;
        --crimson: #c0392b;
        --success: #27ae60;
        --light: #f7f9fc;
        --white: #ffffff;
        --text: #2c3e50;
        --muted: #7f8c8d;
        --shadow: 0 20px 60px rgba(11,31,94,.12);
        --shadow-sm: 0 8px 30px rgba(11,31,94,.08);
        --radius: 16px;
        --transition: all .3s cubic-bezier(.25,.46,.45,.94);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { margin: 0; padding: 0; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

    .subject-list { list-style: none; padding-left: 0; }
    .subject-list li { display: flex; align-items: center; margin-bottom: 8px; }
    .check-green { color: #22c55e; margin-right: 10px; font-size: 16px; }

    .tech-head, .gen-head { position: relative; overflow: hidden; padding: 25px 20px; border-radius: 18px; color: white; }
    .tech-head {
        background: url('{{ asset('assets/images/technical-student.jpg') }}') center/cover no-repeat;
    }
    .gen-head {
        background: url('{{ asset('assets/images/slider-1.jpg') }}') center/cover no-repeat;
    }
    .tech-head::before, .gen-head::before { content: ""; position: absolute; inset: 0; background: rgba(0,0,0,0.65); }
    .tech-head > *, .gen-head > * { position: relative; z-index: 2; }
    .tech-head i, .gen-head i { font-size: 28px; margin-bottom: 8px; display: inline-block; color: #fff; }

    .stream-card.tech-stream { position: relative; overflow: hidden; }
    .stream-card.tech-stream::before { content: ""; position: absolute; inset: 0; background: url('https://scontent.fbwa3-1.fna.fbcdn.net/v/t1.15752-9/691444617_1313606434218276_6153231297421598006_n.jpg?_nc_cat=104&ccb=1-7&_nc_sid=fc17b8&_nc_ohc=A-d42CNNF3cQ7kNvwEVh62L&_nc_oc=Adqqr72CfzKbGECWYC3jZPt5f0lllTxNEu27iOVci9cTK5yhbC6wgugh-cPfNDzeojY&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_ss=7baaf&oh=03_Q7cD5QHfJFY7I1LkMz8C_E7naMOsgMsG4KOhNbRo0xgngkPtdQ&oe=6A3F5B1E') center/cover no-repeat; opacity: 0.09; z-index: 0; }
    .stream-card.general-stream { position: relative; overflow: hidden; }
    .stream-card.general-stream::before { content: ""; position: absolute; inset: 0; background: url('https://scontent.fbwa3-1.fna.fbcdn.net/v/t1.15752-9/703096963_827247110078533_2224236877879958168_n.jpg?_nc_cat=111&ccb=1-7&_nc_sid=fc17b8&_nc_ohc=XtLGczoIgskQ7kNvwGUvxPc&_nc_oc=AdquAneyczZN3eX5pn8-vQPK9lpnf8geZ2bPdSEUduj_Zqr0X1BpXqOP1RyLVHWlK-Y&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_ss=7baaf&oh=03_Q7cD5QGeIJeXdiUDJdBSN_mZdfXZKsXoytwOg7QcCufr1cEgjQ&oe=6A3F513B') center/cover no-repeat; opacity: 0.08; z-index: 0; }
    .stream-card.tech-stream > *, .stream-card.general-stream > * { position: relative; z-index: 1; }

    .ann-bar { position: sticky; top: 0; z-index: 9999; background: linear-gradient(135deg, #09143f 0%, #0b1f5e 40%, #1a3a9c 100%); color: #fff; padding: 14px 0; border-bottom: 3px solid #f5a623; box-shadow: 0 6px 20px rgba(0,0,0,.18), 0 0 18px rgba(245,166,35,.18); overflow: hidden; }
    .ann-bar::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 2px; background: linear-gradient(90deg, transparent, #f5a623, transparent); animation: shine 4s linear infinite; }
    @keyframes shine { 100% { left: 100%; } }
    .ann-bar marquee { font-size: 15px; font-weight: 600; letter-spacing: .3px; }
    .ann-bar a { color: #ffe082; text-decoration: none; font-weight: 700; transition: all .25s ease; }
    .ann-bar a:hover { color: #fff; text-shadow: 0 0 10px rgba(255,255,255,.8); }

    .hero-wrap { position: relative; height: 600px; overflow: hidden; }
    .slides { display: flex; height: 100%; transition: transform .85s cubic-bezier(.77,0,.175,1); will-change: transform; }
    .slide { min-width: 100%; height: 100%; position: relative; }
    .slide img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .slide-overlay { position: absolute; inset: 0; display: flex; align-items: center; padding: 0 80px; }
    .slide-text { max-width: 640px; }
    .slide-eyebrow { display: inline-block; text-transform: uppercase; letter-spacing: 2px; font-size: 13px; color: var(--gold); font-weight: 700; margin-bottom: 14px; }
    .slide-text h1 { font-family: 'Playfair Display', serif; font-size: 56px; font-weight: 900; color: #fff; line-height: 1.08; margin-bottom: 16px; text-shadow: 0 4px 20px rgba(0,0,0,.35); }
    .slide-text p { font-size: 19px; color: rgba(255,255,255,.85); margin-bottom: 30px; }
    .slide-btns { display: flex; gap: 12px; flex-wrap: wrap; }
    .btn-hero { display: inline-flex; align-items: center; padding: 14px 30px; border-radius: 10px; font-weight: 700; font-size: 15px; text-decoration: none; transition: var(--transition); cursor: pointer; border: 2px solid transparent; }
    .btn-hero.gold { background: var(--gold); color: var(--navy); }
    .btn-hero.gold:hover { background: var(--gold-dk); transform: translateY(-3px); box-shadow: 0 12px 30px rgba(245,166,35,.45); }
    .btn-hero.outline { border-color: rgba(255,255,255,.7); color: #fff; background: transparent; }
    .btn-hero.outline:hover { background: rgba(255,255,255,.15); transform: translateY(-3px); }
    .hero-prev, .hero-next { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,.18); backdrop-filter: blur(6px); border: none; color: #fff; width: 52px; height: 52px; border-radius: 50%; cursor: pointer; font-size: 18px; transition: var(--transition); z-index: 10; }
    .hero-prev { left: 20px; } .hero-next { right: 20px; }
    .hero-prev:hover, .hero-next:hover { background: rgba(255,255,255,.32); }
    .hero-dots { position: absolute; bottom: 22px; left: 50%; transform: translateX(-50%); display: flex; gap: 8px; z-index: 10; }
    .hero-dot { width: 10px; height: 10px; border-radius: 5px; background: rgba(255,255,255,.45); cursor: pointer; transition: var(--transition); border: none; padding: 0; }
    .hero-dot.active { background: var(--gold); width: 28px; }

    .stats-bar { background: var(--navy); padding: 30px 0; }
    .stats-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; text-align: center; }
    .stat-item { position: relative; padding: 10px; }
    .stat-item + .stat-item::before { content: ''; position: absolute; left: 0; top: 15%; bottom: 15%; width: 1px; background: rgba(255,255,255,.15); }
    .stat-num { font-family: 'Playfair Display', serif; font-size: 42px; font-weight: 900; color: var(--gold); line-height: 1; }
    .stat-label { color: rgba(255,255,255,.65); font-size: 13px; margin-top: 6px; text-transform: uppercase; letter-spacing: .5px; }

    .qa-section { background: linear-gradient(180deg, var(--navy) 0%, #122769 100%); padding: 30px 0; border-bottom: 3px solid rgba(245,166,35,.3); }
    .qa-grid { display: grid; grid-template-columns: repeat(6, 1fr); gap: 12px; }
    .qa-tile { background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1); border-radius: 12px; padding: 22px 12px; text-align: center; text-decoration: none; color: rgba(255,255,255,.85); transition: var(--transition); display: block; }
    .qa-tile i { font-size: 26px; display: block; margin-bottom: 8px; }
    .qa-tile span { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
    .qa-tile:hover { background: rgba(255,255,255,.16); transform: translateY(-4px); color: var(--gold); border-color: rgba(245,166,35,.4); }
    .qa-tile.highlight { background: rgba(245,166,35,.15); border-color: rgba(245,166,35,.4); color: var(--gold); }
    .qa-tile.highlight:hover { background: rgba(245,166,35,.28); }

    .section-eyebrow { display: inline-block; text-transform: uppercase; letter-spacing: 2px; font-size: 12px; font-weight: 700; color: var(--gold); margin-bottom: 10px; }
    .section-title { font-family: 'Playfair Display', serif; font-size: 38px; font-weight: 900; color: var(--navy); margin: 0 0 10px; line-height: 1.15; }
    .section-sub { color: var(--muted); font-size: 16px; }
    .section-head { text-align: center; margin-bottom: 52px; }
    .gold-line { display: inline-block; width: 56px; height: 3px; background: var(--gold); border-radius: 2px; margin-top: 14px; }

    .section-about { padding: 90px 0; background: #fff; }
    .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center; }
    .about-img-wrap { position: relative; }
    .about-img-wrap img { width: 100%; border-radius: var(--radius); box-shadow: var(--shadow); display: block; }
    .about-badge { position: absolute; bottom: -20px; right: -18px; background: var(--gold); color: var(--navy); padding: 20px 24px; border-radius: 14px; text-align: center; box-shadow: 0 12px 35px rgba(245,166,35,.45); }
    .badge-year { font-family: 'Playfair Display', serif; font-size: 34px; font-weight: 900; display: block; line-height: 1; }
    .badge-sub { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
    .about-lead { color: var(--crimson); font-weight: 700; font-size: 18px; margin-bottom: 14px; line-height: 1.5; }
    .about-body { color: var(--muted); line-height: 1.85; font-size: 15.5px; margin-bottom: 24px; }
    .feature-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 28px; }
    .feature-item { display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: var(--text); }
    .about-boxes { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .about-box { padding: 20px; border-radius: 12px; border-left: 4px solid; }
    .about-box.mission { background: #eef2ff; border-color: var(--royal); }
    .about-box.vision { background: #edfbf3; border-color: var(--success); }
    .about-box h5 { font-weight: 700; margin-bottom: 6px; font-size: 15px; }
    .about-box p { color: var(--muted); font-size: 14px; line-height: 1.6; margin: 0; }

    .section-streams { padding: 90px 0; background: var(--light); }
    .streams-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; }
    .stream-card { border-radius: 20px; overflow: hidden; box-shadow: var(--shadow); transition: var(--transition); background: #fff; animation: fadeUp .6s ease both; animation-delay: var(--delay, 0s); }
    .stream-card:hover { transform: translateY(-8px); }
    .stream-head { padding: 38px 36px; text-align: center; color: #fff; }
    .stream-head h3 { font-family: 'Playfair Display', serif; font-size: 26px; margin-bottom: 6px; }
    .stream-head p { opacity: .8; font-size: 14px; margin: 0; }
    .stream-body { padding: 30px 32px; }
    .stream-body h5 { font-weight: 700; color: var(--crimson); margin-bottom: 14px; font-size: 14px; text-transform: uppercase; letter-spacing: .5px; }
    .stream-body h5.mt-3 { margin-top: 22px; }
    .subject-list { list-style: none; display: grid; grid-template-columns: 1fr 1fr; gap: 8px; padding: 0; margin: 0; }
    .subject-list li { display: flex; align-items: center; gap: 7px; font-size: 14px; color: var(--text); }
    .stream-actions { display: flex; gap: 10px; margin-top: 20px; flex-wrap: wrap; padding: 0 32px 24px; }
    .btn-stream { padding: 10px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; transition: .3s ease; }
    .tech-btn { background: #1e3a8a; color: #fff; }
    .gen-btn { background: #f59e0b; color: #fff; }
    .outline-btn { border: 2px solid #22c55e; color: #22c55e; background: transparent; }
    .btn-stream:hover { transform: translateY(-2px); opacity: .9; }

    .section-notices { padding: 90px 0; background: #fff; }
    .notices-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 34px; }
    .notice-card { display: flex; border-radius: 14px; overflow: hidden; box-shadow: var(--shadow-sm); border: 1px solid #eee; transition: var(--transition); animation: fadeUp .6s ease both; animation-delay: var(--delay, 0s); }
    .notice-card:hover { transform: translateY(-4px); box-shadow: var(--shadow); }
    .notice-date-col { min-width: 90px; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 18px 10px; text-align: center; color: #fff; }
    .notice-day { font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 900; line-height: 1; }
    .notice-month { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; margin-top: 3px; }
    .notice-content { padding: 18px 20px; flex: 1; }
    .notice-content h4 { font-weight: 700; color: var(--navy); font-size: 16px; margin-bottom: 8px; }
    .notice-content p { color: var(--muted); font-size: 14px; line-height: 1.6; margin-bottom: 14px; }
    .notice-btn { display: inline-block; padding: 6px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none; transition: var(--transition); }
    .royal-btn { background: var(--royal); color: #fff; }
    .green-btn { background: var(--success); color: #fff; }
    .gold-btn { background: var(--gold); color: var(--navy); }
    .crimson-btn { background: var(--crimson); color: #fff; }
    .notice-btn:hover { opacity: .85; transform: translateY(-1px); }
    .notices-footer { text-align: center; margin-bottom: 40px; }
    .btn-primary-outline { display: inline-block; padding: 12px 32px; background: var(--navy); color: #fff; border-radius: 8px; text-decoration: none; font-weight: 600; transition: var(--transition); }
    .btn-primary-outline:hover { background: var(--royal); transform: translateY(-2px); }
    .entrance-cta { margin-top: 20px; border-radius: 14px; overflow: hidden; }
    .entrance-cta-inner { background: linear-gradient(135deg, var(--navy), var(--royal)); padding: 26px 32px; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
    .entrance-cta-inner h5 { color: #fff; font-size: 18px; font-weight: 700; margin-bottom: 4px; }
    .entrance-cta-inner p { color: rgba(255,255,255,.72); font-size: 14px; margin: 0; }
    .btn-entrance { background: var(--gold); color: var(--navy); padding: 12px 28px; border-radius: 8px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: var(--transition); flex-shrink: 0; }
    .btn-entrance:hover { background: var(--gold-dk); transform: translateY(-2px); }

    .section-principal { padding: 90px 0; background: var(--light); }
    .principal-grid { display: grid; grid-template-columns: 380px 1fr; gap: 56px; align-items: start; }
    .principal-img-wrap { position: relative; }
    .principal-img-wrap img { width: 100%; border-radius: 20px; box-shadow: var(--shadow); display: block; aspect-ratio: 3/4; object-fit: cover; }
    .principal-name-card { position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); background: rgba(11,31,94,.9); backdrop-filter: blur(8px); padding: 16px 28px; border-radius: 12px; text-align: center; border: 1px solid rgba(245,166,35,.3); white-space: nowrap; }
    .principal-name-card h3 { color: var(--gold); font-family: 'Playfair Display', serif; font-size: 20px; margin-bottom: 2px; }
    .principal-name-card p { color: rgba(255,255,255,.7); font-size: 14px; margin: 0; }
    .principal-card { background: #fff; border-radius: 20px; padding: 44px; box-shadow: var(--shadow); }
    .quote-icon { font-size: 40px; color: var(--gold); margin-bottom: 24px; display: block; }
    .nepali-text { font-size: 16.5px; color: var(--muted); line-height: 2; margin-bottom: 18px; }
    .result-boxes { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin: 32px 0; }
    .result-box { padding: 22px 16px; border-radius: 14px; text-align: center; transition: var(--transition); }
    .result-box:hover { transform: translateY(-4px); }
    .r-navy { background: var(--navy); color: #fff; }
    .r-green { background: var(--success); color: #fff; }
    .r-crimson { background: var(--crimson); color: #fff; }
    .r-num { display: block; font-family: 'Playfair Display', serif; font-size: 36px; font-weight: 900; line-height: 1; }
    .r-label { display: block; font-size: 13px; margin-top: 6px; opacity: .85; }
    .btn-facebook { display: inline-flex; align-items: center; gap: 10px; background: #1877f2; color: #fff; padding: 13px 26px; border-radius: 10px; font-weight: 700; text-decoration: none; font-size: 15px; transition: var(--transition); }
    .btn-facebook:hover { background: #1266d6; transform: translateY(-2px); }

    .section-gallery { padding: 90px 0; background: #fff; }
    .gallery-albums { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .album-card { border-radius: 14px; overflow: hidden; box-shadow: var(--shadow-sm); cursor: pointer; transition: var(--transition); background: #fff; animation: fadeUp .6s ease both; animation-delay: var(--delay, 0s); }
    .album-card:hover { transform: translateY(-6px); box-shadow: var(--shadow); }
    .album-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3px; }
    .album-grid img { width: 100%; height: 100px; object-fit: cover; display: block; cursor: pointer; transition: var(--transition); }
    .album-grid img:hover { transform: scale(1.08); z-index: 1; }
    .album-label { padding: 12px 14px; font-weight: 700; font-size: 14px; color: var(--navy); text-align: center; background: #fff; border-top: 2px solid var(--gold); }
    .see-gallery-btn { display: inline-block; padding: 12px 28px; background: #d4af37; color: #0b1b3a; font-weight: 600; text-decoration: none; border-radius: 30px; transition: .3s ease; box-shadow: 0 6px 15px rgba(0,0,0,.15); }
    .see-gallery-btn:hover { background: #0b1b3a; color: #fff; transform: translateY(-2px); }

    .section-contact { padding: 90px 0; background: var(--light); }
    .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 52px; align-items: start; }
    .contact-card-item { display: flex; align-items: flex-start; gap: 16px; padding: 16px; border-radius: 12px; background: #fff; margin-bottom: 12px; box-shadow: 0 4px 15px rgba(0,0,0,.05); }
    .cc-icon { width: 42px; height: 42px; background: var(--royal); color: #fff; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
    .contact-card-item h5 { font-size: 12px; color: var(--muted); margin-bottom: 2px; text-transform: uppercase; letter-spacing: .5px; }
    .contact-card-item p { font-weight: 600; color: var(--text); font-size: 15px; margin: 0; }
    .contact-card-item a { color: var(--royal); text-decoration: none; }
    .contact-card-item a:hover { color: var(--navy); text-decoration: underline; }
    .social-row { display: flex; gap: 10px; margin-top: 18px; }
    .social-btn { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 18px; text-decoration: none; transition: var(--transition); }
    .social-btn:hover { transform: translateY(-3px); opacity: .9; }
    .social-btn.fb { background: #1877f2; }
    .social-btn.mail { background: var(--crimson); }
    .contact-form-card { background: #fff; border-radius: 20px; padding: 38px; box-shadow: var(--shadow-sm); }
    .contact-form-card h4 { font-family: 'Playfair Display', serif; font-size: 24px; color: var(--navy); margin-bottom: 24px; }
    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 7px; text-transform: uppercase; letter-spacing: .4px; }
    .form-group input, .form-group textarea { width: 100%; padding: 12px 16px; border: 1.5px solid #dde3ec; border-radius: 8px; font-size: 15px; color: var(--text); transition: border-color .2s; outline: none; font-family: inherit; background: #fff; }
    .form-group input:focus, .form-group textarea:focus { border-color: var(--royal); }
    .form-group textarea { resize: vertical; }
    .form-submit { width: 100%; padding: 14px; background: linear-gradient(135deg, var(--navy), var(--royal)); color: #fff; border: none; border-radius: 10px; font-size: 16px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: var(--transition); }
    .form-submit:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(11,31,94,.3); }

    #liveStatusInline { display: inline-flex; align-items: center; gap: 6px; margin-top: 5px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    #liveStatusInline.open { background: #e8f8f0; color: var(--success); }
    #liveStatusInline.closed { background: #fdecea; color: var(--crimson); }
    .status-dot-inline { width: 7px; height: 7px; border-radius: 50%; animation: pulse 1.5s infinite; }
    .open .status-dot-inline { background: var(--success); }
    .closed .status-dot-inline { background: var(--crimson); }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .35; } }

    .lightbox-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.92); z-index: 9999; display: none; align-items: center; justify-content: center; }
    .lightbox-overlay.open { display: flex; }
    .lightbox-overlay img { max-width: 90vw; max-height: 90vh; border-radius: 10px; box-shadow: 0 0 80px rgba(0,0,0,.5); }
    .lightbox-close-btn { position: absolute; top: 20px; right: 24px; color: #fff; font-size: 36px; cursor: pointer; background: none; border: none; line-height: 1; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.65); z-index: 8888; display: none; align-items: center; justify-content: center; padding: 20px; }
    .modal-overlay.open { display: flex; animation: fadeIn .25s ease; }
    .modal-box { background: #fff; border-radius: 20px; padding: 44px; max-width: 480px; width: 100%; position: relative; animation: slideUp .3s ease; }
    .modal-close-btn { position: absolute; top: 18px; right: 20px; font-size: 24px; cursor: pointer; background: none; border: none; color: var(--muted); line-height: 1; }
    .modal-box h3 { font-family: 'Playfair Display', serif; font-size: 26px; color: var(--navy); margin-bottom: 6px; }
    .modal-sub { color: var(--muted); font-size: 15px; margin-bottom: 18px; }
    .modal-info { background: var(--light); border-radius: 10px; padding: 20px; margin-bottom: 24px; font-size: 14px; color: var(--text); line-height: 1.7; }
    .modal-info strong { color: var(--navy); }
    .modal-cta-btn { display: inline-block; width: 100%; text-align: center; padding: 14px; background: var(--royal); color: #fff; border-radius: 10px; font-weight: 700; font-size: 15px; text-decoration: none; transition: var(--transition); }
    .modal-cta-btn:hover { background: var(--navy); }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
    [data-animate] { opacity: 0; transform: translateY(28px); transition: opacity .65s ease, transform .65s ease; }
    [data-animate="fade-left"] { transform: translateX(-30px); }
    [data-animate="fade-right"] { transform: translateX(30px); }
    [data-animate].in-view { opacity: 1; transform: translate(0,0); }

    #mainNavbar { transition: all .4s ease; }
    #mainNavbar.scrolled { background: #0f172a; box-shadow: 0 8px 25px rgba(0,0,0,.15); }

    @media (max-width: 992px) {
        .about-grid, .contact-grid, .streams-grid, .principal-grid { grid-template-columns: 1fr; }
        .principal-grid { gap: 32px; }
        .gallery-albums { grid-template-columns: repeat(2, 1fr); }
        .stats-grid { grid-template-columns: repeat(3, 1fr); }
        .qa-grid { grid-template-columns: repeat(3, 1fr); }
        .notices-grid { grid-template-columns: 1fr; }
        .slide-text h1 { font-size: 38px; }
        .hero-wrap { height: 480px; }
        .slide-overlay { padding: 0 32px; }
        .about-badge { right: 10px; bottom: -10px; }
    }
    @media (max-width: 600px) {
        .gallery-albums { grid-template-columns: 1fr; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .qa-grid { grid-template-columns: repeat(2, 1fr); }
        .slide-text h1 { font-size: 28px; }
        .hero-wrap { height: 380px; }
        .slide-overlay { padding: 0 18px; }
        .result-boxes { grid-template-columns: 1fr; }
        .about-boxes { grid-template-columns: 1fr; }
        .feature-grid { grid-template-columns: 1fr; }
        .section-title { font-size: 28px; }
    }
</style>

{{-- ALL ORIGINAL SCRIPTS — UNCHANGED --}}
<script>
    (function () {
        var current = 0;
        var slideEls = document.querySelectorAll('.slide');
        var count = slideEls.length;
        var dotsEl = document.getElementById('heroDots');

        slideEls.forEach(function (_, i) {
            var d = document.createElement('button');
            d.className = 'hero-dot' + (i === 0 ? ' active' : '');
            d.setAttribute('aria-label', 'Go to slide ' + (i + 1));
            d.addEventListener('click', function () { goTo(i); });
            dotsEl.appendChild(d);
        });

        function goTo(n) {
            current = (n + count) % count;
            document.getElementById('slides').style.transform = 'translateX(-' + (current * 100) + '%)';
            document.querySelectorAll('.hero-dot').forEach(function (d, i) {
                d.className = 'hero-dot' + (i === current ? ' active' : '');
            });
        }

        window.changeSlide = function (dir) { goTo(current + dir); };
        setInterval(function () { goTo(current + 1); }, 5500);
    })();

    function updateStatus() {
        var now = new Date();
        var d = now.getDay();
        var h = now.getHours();
        var el = document.getElementById('liveStatusInline');
        if (!el) return;
        var isOpen = (d >= 1 && d <= 5 && h >= 10 && h < 16);
        var isWeekend = (d === 0 || d === 6);
        var txt = isWeekend ? 'Weekend' : (isOpen ? 'Open Now' : 'Closed');
        var cls = isOpen ? 'open' : 'closed';
        el.className = cls;
        el.innerHTML = '<span class="status-dot-inline"></span><span>' + txt + ' &nbsp;⏰ ' + now.toLocaleTimeString() + '</span>';
    }
    setInterval(updateStatus, 1000);
    updateStatus();

    (function () {
        var targets  = [800, 57, 25, 98, 100];
        var ids      = ['cnt1', 'cnt2', 'cnt3', 'cnt4', 'cnt5'];
        var suffixes = ['+', '+', '+', '%', '%'];
        var animated = false;

        function animateCounters() {
            if (animated) return;
            animated = true;
            ids.forEach(function (id, i) {
                var el = document.getElementById(id);
                if (!el) return;
                var c = 0, target = targets[i], step = Math.ceil(target / 60);
                var timer = setInterval(function () {
                    c = Math.min(c + step, target);
                    el.textContent = c + suffixes[i];
                    if (c >= target) clearInterval(timer);
                }, 20);
            });
        }

        var obs = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) animateCounters();
        }, { threshold: 0.4 });

        var bar = document.querySelector('.stats-bar');
        if (bar) obs.observe(bar);
    })();

    (function () {
        var els = document.querySelectorAll('[data-animate]');
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    var delay = e.target.style.getPropertyValue('--delay') || '0s';
                    setTimeout(function () {
                        e.target.classList.add('in-view');
                    }, parseFloat(delay) * 1000);
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        els.forEach(function (el) { io.observe(el); });
    })();

    function openLightbox(src) {
        document.getElementById('lightboxImg').src = src;
        document.getElementById('lightbox').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeLightbox() {
        document.getElementById('lightbox').classList.remove('open');
        document.body.style.overflow = '';
    }

    function openAdmission() {
        document.getElementById('admissionModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeAdmission() {
        document.getElementById('admissionModal').classList.remove('open');
        document.body.style.overflow = '';
    }
    document.getElementById('admissionModal').addEventListener('click', function (e) {
        if (e.target === this) closeAdmission();
    });

    function toggleFab() {
        document.getElementById('fabPopup').classList.toggle('open');
    }

    document.getElementById('messengerForm').addEventListener('submit', function (e) {
        e.preventDefault();
        var name    = document.getElementById('name').value;
        var email   = document.getElementById('email').value;
        var message = document.getElementById('message').value;
        var text = 'Hello Saraswati Secondary School\n\nName: ' + name + '\nEmail: ' + email + '\n\nMessage:\n' + message;
        navigator.clipboard.writeText(text);
        window.open('https://m.me/saraswatidamak2024', '_blank');
        alert('Your message has been copied automatically.\n\nPaste it in Messenger and send.');
    });

    window.addEventListener('scroll', function () {
        var navbar = document.getElementById('mainNavbar');
        if (!navbar) return;
        if (window.scrollY > 80) { navbar.classList.add('scrolled'); }
        else { navbar.classList.remove('scrolled'); }
    });
</script>

@endsection
