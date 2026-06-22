@extends('layouts.main')

@section('content')

{{-- ════════════════════════════════════════════════════════════════
     FONTS
════════════════════════════════════════════════════════════════ --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

{{-- ════════════════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════════════ --}}
<section class="p-hero" aria-label="Hero">
    <div class="p-hero__photo">
        <img src="{{ asset('assets/images/school-building.jpg') }}"
             alt="Shree Saraswati Secondary School" loading="eager">
        <div class="p-hero__film"></div>
    </div>

    <div class="p-hero__content">
        <div class="p-hero__lockup">
            <div class="p-hero__crest" aria-hidden="true">
                <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <polygon points="26,5 30,19 46,19 33.5,28 38,43 26,34.5 14,43 18.5,28 6,19 22,19"
                             stroke="#d4a84b" stroke-width="1.4" stroke-linejoin="round" fill="none"/>
                    <circle cx="26" cy="26" r="24" stroke="#d4a84b" stroke-width=".6" opacity=".4"/>
                </svg>
            </div>
            <p class="p-hero__eyebrow">Established 1999 &nbsp;·&nbsp; Damak, Jhapa, Nepal</p>
            <h1 class="p-hero__title">Shree Saraswati<br><em>Secondary School</em></h1>
            <p class="p-hero__tagline">Empowering generations through knowledge, discipline, and excellence.</p>
            <div class="p-hero__btns">
                <a href="#about" class="p-btn p-btn--primary">About the School</a>
                <a href="#principal" class="p-btn p-btn--outline">Principal's Message</a>
            </div>
        </div>
    </div>

    <div class="p-hero__indicator" aria-hidden="true">
        <span class="p-hero__indicator-line"></span>
        <span class="p-hero__indicator-text">Scroll</span>
    </div>
</section>

{{-- ════════════════════════════════════════════════════════════════
     BREADCRUMB
════════════════════════════════════════════════════════════════ --}}
<nav class="p-crumb" aria-label="Breadcrumb">
    <div class="p-wrap p-crumb__inner">
        <a href="/" class="p-crumb__link">Home</a>
        <svg width="10" height="10" viewBox="0 0 10 10" aria-hidden="true"><path d="M3 2l4 3-4 3" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" fill="none"/></svg>
        <span class="p-crumb__current" aria-current="page">About Us</span>
    </div>
</nav>

{{-- ════════════════════════════════════════════════════════════════
     ABOUT
════════════════════════════════════════════════════════════════ --}}
<section id="about" class="p-section">
    <div class="p-wrap p-about">
        <div class="p-about__text p-fade">
            <span class="p-overline">Who We Are</span>
            <h2 class="p-h2">Shaping Young Minds<br>for a Better Tomorrow</h2>
            <div class="p-divider"></div>
            <p class="p-body">
                Shree Saraswati Secondary School stands as one of Damak's most respected educational
                institutions. For more than two and a half decades, we have been committed to delivering
                holistic education — from foundational years through secondary level — grounded in academic
                rigour, strong moral values, and a nurturing environment.
            </p>
            <p class="p-body">
                We believe education reaches far beyond the classroom. It builds character, fosters creativity,
                and instils in every student a sense of civic responsibility and a lifelong love of learning.
            </p>
            <a href="#" class="p-text-link">Explore Academic Programmes &rarr;</a>
        </div>
        <div class="p-about__visual p-fade p-fade--right">
            <div class="p-about__frame">
                <img src="{{ asset('assets/images/school-building.jpg') }}"
                     alt="School campus" class="p-about__img" loading="lazy">
                <div class="p-about__badge">
                    <span class="p-about__badge-num">25<sup>+</sup></span>
                    <span class="p-about__badge-lbl">Years of<br>Excellence</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════════════════════════════════════════════════
     STATISTICS BAR
════════════════════════════════════════════════════════════════ --}}
<section class="p-stats" aria-label="School statistics">
    <div class="p-wrap">
        <div class="p-stats__grid">

            <div class="p-stat p-fade">
                <svg class="p-stat__ico" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                    <circle cx="18" cy="11" r="6" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M5 33c0-7.18 5.82-13 13-13s13 5.82 13 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <div>
                    <strong class="p-stat__num">800<sup>+</sup></strong>
                    <span class="p-stat__lbl">Students Enrolled</span>
                </div>
            </div>

            <div class="p-stat__sep" aria-hidden="true"></div>

            <div class="p-stat p-fade">
                <svg class="p-stat__ico" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                    <path d="M18 4L31 11v7c0 8.28-6.3 15.62-13 17C11.3 33.62 5 26.28 5 18v-7L18 4z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="M12 18l4 4 8-8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div>
                    <strong class="p-stat__num">57<sup>+</sup></strong>
                    <span class="p-stat__lbl">Qualified Educators</span>
                </div>
            </div>

            <div class="p-stat__sep" aria-hidden="true"></div>

            <div class="p-stat p-fade">
                <svg class="p-stat__ico" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                    <rect x="4" y="12" width="28" height="20" rx="2" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M12 12V9A6 6 0 0124 9v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="18" cy="21" r="3" stroke="currentColor" stroke-width="1.5"/>
                </svg>
                <div>
                    <strong class="p-stat__num">25<sup>+</sup></strong>
                    <span class="p-stat__lbl">Years of Service</span>
                </div>
            </div>

            <div class="p-stat__sep" aria-hidden="true"></div>

            <div class="p-stat p-fade">
                <svg class="p-stat__ico" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                    <path d="M18 5l2.8 8.6H30L22 19.1l3 9.2L18 23l-7 5.3 3-9.2L6 13.6h9.2L18 5z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                </svg>
                <div>
                    <strong class="p-stat__num">100<sup>%</sup></strong>
                    <span class="p-stat__lbl">Committed to Students</span>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ════════════════════════════════════════════════════════════════
     MISSION / VISION / VALUES
════════════════════════════════════════════════════════════════ --}}
<section class="p-section p-section--light" aria-labelledby="mvv-title">
    <div class="p-wrap">
        <header class="p-section-hdr p-fade">
            <span class="p-overline">Our Foundation</span>
            <h2 id="mvv-title" class="p-h2 p-h2--center">Mission, Vision &amp; Values</h2>
            <div class="p-divider p-divider--center"></div>
        </header>

        <div class="p-mvv">

            <article class="p-mvv-card p-fade" aria-label="Mission">
                <div class="p-mvv-card__stripe p-mvv-card__stripe--blue"></div>
                <div class="p-mvv-card__head">
                    <div class="p-mvv-card__ico p-mvv-card__ico--blue" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none">
                            <circle cx="11" cy="11" r="9" stroke="currentColor" stroke-width="1.3"/>
                            <circle cx="11" cy="11" r="5" stroke="currentColor" stroke-width="1.3"/>
                            <circle cx="11" cy="11" r="1.8" fill="currentColor"/>
                            <line x1="11" y1="2" x2="11" y2="4.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                            <line x1="20" y1="11" x2="17.5" y2="11" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="p-mvv-card__title">Mission</h3>
                </div>
                <p class="p-mvv-card__body">
                    To provide inclusive, quality education that nurtures intellectual growth, discipline,
                    and ethical values — preparing every student for a purposeful and impactful life in society.
                </p>
            </article>

            <article class="p-mvv-card p-fade" aria-label="Vision">
                <div class="p-mvv-card__stripe p-mvv-card__stripe--gold"></div>
                <div class="p-mvv-card__head">
                    <div class="p-mvv-card__ico p-mvv-card__ico--gold" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none">
                            <path d="M2 11s3.5-6 9-6 9 6 9 6-3.5 6-9 6-9-6-9-6z" stroke="currentColor" stroke-width="1.3"/>
                            <circle cx="11" cy="11" r="3" stroke="currentColor" stroke-width="1.3"/>
                            <circle cx="11" cy="11" r="1" fill="currentColor"/>
                        </svg>
                    </div>
                    <h3 class="p-mvv-card__title">Vision</h3>
                </div>
                <p class="p-mvv-card__body">
                    To become a nationally recognised model school — cultivating confident, skilled,
                    and responsible citizens who contribute meaningfully to Nepal and the wider world.
                </p>
            </article>

            <article class="p-mvv-card p-fade" aria-label="Values">
                <div class="p-mvv-card__stripe p-mvv-card__stripe--teal"></div>
                <div class="p-mvv-card__head">
                    <div class="p-mvv-card__ico p-mvv-card__ico--teal" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none">
                            <path d="M11 2l2.2 6.8H20l-5.8 4.2 2.2 6.8L11 15.5 5.6 19.8l2.2-6.8L2 8.8h6.8L11 2z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 class="p-mvv-card__title">Values</h3>
                </div>
                <p class="p-mvv-card__body">
                    Integrity, compassion, academic rigour, community service, and respect for diversity
                    form the bedrock of every programme, interaction, and decision we make.
                </p>
            </article>

        </div>
    </div>
</section>

{{-- ════════════════════════════════════════════════════════════════
     WHY CHOOSE US
════════════════════════════════════════════════════════════════ --}}
<section class="p-section" aria-labelledby="why-title">
    <div class="p-wrap">
        <header class="p-section-hdr p-fade">
            <span class="p-overline">Our Strengths</span>
            <h2 id="why-title" class="p-h2 p-h2--center">Why Choose Saraswati?</h2>
            <div class="p-divider p-divider--center"></div>
        </header>
        <div class="p-why">

            <div class="p-why__item p-fade">
                <div class="p-why__num">01</div>
                <div>
                    <h4 class="p-why__title">Experienced Faculty</h4>
                    <p class="p-why__body">Our educators bring decades of combined expertise, employing
                    student-centred methodologies and continuous professional development.</p>
                </div>
            </div>

            <div class="p-why__item p-fade">
                <div class="p-why__num">02</div>
                <div>
                    <h4 class="p-why__title">Holistic Curriculum</h4>
                    <p class="p-why__body">Academic excellence is balanced with co-curricular activities,
                    sports, arts, and community service to develop the whole person.</p>
                </div>
            </div>

            <div class="p-why__item p-fade">
                <div class="p-why__num">03</div>
                <div>
                    <h4 class="p-why__title">Safe & Inclusive Environment</h4>
                    <p class="p-why__body">Every student is welcomed, supported, and challenged in a
                    disciplined yet nurturing community that celebrates individual growth.</p>
                </div>
            </div>

            <div class="p-why__item p-fade">
                <div class="p-why__num">04</div>
                <div>
                    <h4 class="p-why__title">Strong Track Record</h4>
                    <p class="p-why__body">Over 25 years of consistently strong examination results, alumni
                    success stories, and an ever-growing reputation in Jhapa District.</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ════════════════════════════════════════════════════════════════
     PRINCIPAL MESSAGE
════════════════════════════════════════════════════════════════ --}}
<section id="principal" class="p-principal-section" aria-labelledby="principal-title">
    <div class="p-principal-section__bg" aria-hidden="true"></div>
    <div class="p-wrap p-principal p-fade">

        <div class="p-principal__left">
            <div class="p-principal__ring" aria-hidden="true"></div>
            <img src="{{ asset('assets/images/principal.jpg') }}"
                 alt="School Principal" class="p-principal__photo" loading="lazy">
            <div class="p-principal__id">
                <p class="p-principal__name">School Principal</p>
                <p class="p-principal__role">Shree Saraswati Secondary School</p>
            </div>
        </div>

        <div class="p-principal__right">
            <span class="p-overline p-overline--light">A Word from Leadership</span>
            <h2 id="principal-title" class="p-principal__heading">Message from<br>the Principal</h2>
            <div class="p-divider p-divider--gold"></div>
            <span class="p-principal__qmark" aria-hidden="true">&ldquo;</span>
            <blockquote class="p-principal__quote">
                <p>
                    Welcome to Shree Saraswati Secondary School. We are deeply committed to shaping young
                    minds through quality education, discipline, and progressive learning approaches. Every
                    member of our faculty works tirelessly to ensure each student reaches their full potential.
                </p>
                <p>
                    We warmly invite parents, students, and the broader community to partner with us in
                    building a brighter, more prosperous future — together, for every child in our care.
                </p>
            </blockquote>
        </div>

    </div>
</section>

{{-- ════════════════════════════════════════════════════════════════
     CLOSING CALL TO ACTION
════════════════════════════════════════════════════════════════ --}}
<section class="p-cta" aria-label="Call to action">
    <div class="p-wrap p-cta__inner">
        <div class="p-cta__text p-fade">
            <span class="p-overline">Join Our Community</span>
            <h2 class="p-h2">&ldquo;Education is the key<br>that unlocks every door.&rdquo;</h2>
            <p class="p-cta__attr">— Shree Saraswati Secondary School, Damak</p>
        </div>
        <div class="p-cta__actions p-fade p-fade--right">
            <p class="p-cta__sub">Admissions open for the upcoming academic year.</p>
            <a href="/entrance?stream=general" class="p-btn p-btn--dark">Apply for Admission</a>
    <a class="nav-link" href="{{ url('/') }}#contact">
        <i class="fa fa-envelope" style="margin-right:5px"></i> Contact Us
    </a>

        </div>
    </div>
</section>

{{-- ════════════════════════════════════════════════════════════════
     STYLES
════════════════════════════════════════════════════════════════ --}}
<style>
/* ─── Tokens ───────────────────────────────────────────────────── */
:root {
    --ff-serif:  'Libre Baskerville', Georgia, serif;
    --ff-sans:   'Outfit', system-ui, sans-serif;

    --navy:      #0c1a35;
    --navy-2:    #071229;
    --gold:      #c9973c;
    --gold-l:    #e8c87a;
    --gold-pale: #faf5eb;
    --cream:     #f8f6f1;
    --ink:       #1a1a2e;
    --muted:     #6b7280;
    --border:    rgba(0,0,0,.09);

    --blue-bg:   #eff5fd; --blue-ic:  #1a5fa3;
    --gold-bg:   #fdf6e3; --gold-ic:  #9a7215;
    --teal-bg:   #e8f7f2; --teal-ic:  #0d7a5a;

    --r-sm: 6px; --r-md: 10px; --r-lg: 16px; --r-xl: 24px;
    --sh:   0 2px 16px rgba(0,0,0,.08);
    --sh-lg:0 8px 40px rgba(0,0,0,.15);
}

/* ─── Reset scope ──────────────────────────────────────────────── */
.p-hero,.p-crumb,.p-section,.p-stats,.p-principal-section,.p-cta {
    font-family: var(--ff-sans);
    box-sizing: border-box;
}
.p-hero *,.p-crumb *,.p-section *,.p-stats *,
.p-principal-section *,.p-cta * { box-sizing: border-box; margin: 0; padding: 0; }

/* ─── Wrapper ──────────────────────────────────────────────────── */
.p-wrap { max-width: 1100px; margin: 0 auto; padding: 0 2rem; }

/* ─── Typography helpers ───────────────────────────────────────── */
.p-overline {
    display: block;
    font-size: .72rem;
    font-weight: 600;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: .65rem;
}
.p-overline--light { color: var(--gold-l); }

.p-h2 {
    font-family: var(--ff-serif);
    font-size: clamp(1.65rem, 3vw, 2.3rem);
    font-weight: 700;
    color: var(--ink);
    line-height: 1.25;
    margin-bottom: 1.25rem;
}
.p-h2--center { text-align: center; }

.p-divider {
    width: 40px; height: 3px;
    background: var(--gold);
    border-radius: 2px;
    margin-bottom: 1.75rem;
}
.p-divider--center { margin-left: auto; margin-right: auto; }
.p-divider--gold   { background: var(--gold); }

.p-body {
    font-size: .98rem;
    color: var(--muted);
    line-height: 1.85;
    margin-bottom: .95rem;
}

.p-text-link {
    font-size: .88rem;
    font-weight: 600;
    color: var(--navy);
    text-decoration: none;
    letter-spacing: .02em;
    border-bottom: 1.5px solid var(--gold);
    padding-bottom: 1px;
    transition: color .2s;
    display: inline-block;
    margin-top: .5rem;
}
.p-text-link:hover { color: var(--gold); }

/* ─── Buttons ──────────────────────────────────────────────────── */
.p-btn {
    display: inline-block;
    font-family: var(--ff-sans);
    font-size: .85rem;
    font-weight: 600;
    letter-spacing: .05em;
    padding: .75rem 1.8rem;
    border-radius: var(--r-sm);
    text-decoration: none;
    transition: all .22s;
    cursor: pointer;
}
.p-btn--primary {
    background: var(--gold);
    color: #fff;
    border: 2px solid var(--gold);
}
.p-btn--primary:hover { background: #b5862e; border-color: #b5862e; }
.p-btn--outline {
    background: transparent;
    color: #fff;
    border: 1.5px solid rgba(255,255,255,.5);
}
.p-btn--outline:hover { background: rgba(255,255,255,.1); border-color: #fff; }
.p-btn--dark {
    background: var(--navy);
    color: #fff;
    border: 2px solid var(--navy);
}
.p-btn--dark:hover { background: #162040; border-color: #162040; }
.p-btn--link {
    background: transparent;
    color: var(--navy);
    border: 2px solid var(--border);
    margin-left: .75rem;
}
.p-btn--link:hover { border-color: var(--navy); }

/* ─── Sections ─────────────────────────────────────────────────── */
.p-section        { padding: 6rem 0; }
.p-section--light { background: var(--cream); }

.p-section-hdr { margin-bottom: 3.5rem; }

/* ─── Scroll reveal ────────────────────────────────────────────── */
.p-fade {
    opacity: 0;
    transform: translateY(28px);
    transition: opacity .7s ease, transform .7s ease;
}
.p-fade--right {
    transform: translateX(28px);
}
.p-fade.in-view {
    opacity: 1;
    transform: none;
}

/* ═══════════════════════════════════════════════════════════════
   HERO
═══════════════════════════════════════════════════════════════ */
.p-hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
}
.p-hero__photo {
    position: absolute; inset: 0;
}
.p-hero__photo img {
    width: 100%; height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}
.p-hero__film {
    position: absolute; inset: 0;
    background: linear-gradient(110deg,
        rgba(7,18,41,.94) 0%,
        rgba(7,18,41,.82) 55%,
        rgba(7,18,41,.45) 100%);
}
.p-hero__content {
    position: relative;
    z-index: 1;
    padding: 0 2rem;
    max-width: 1100px;
    margin: 0 auto;
    width: 100%;
}
.p-hero__lockup { max-width: 600px; }
.p-hero__crest {
    display: inline-block;
    margin-bottom: 1.5rem;
    opacity: .9;
}
.p-hero__eyebrow {
    font-size: .72rem;
    font-weight: 600;
    letter-spacing: .2em;
    text-transform: uppercase;
    color: var(--gold-l);
    margin-bottom: 1.1rem;
    display: block;
}
.p-hero__title {
    font-family: var(--ff-serif);
    font-size: clamp(2.5rem, 6vw, 4.4rem);
    font-weight: 700;
    color: #fff;
    line-height: 1.12;
    margin-bottom: 1.25rem;
    letter-spacing: -.02em;
}
.p-hero__title em {
    font-style: italic;
    color: var(--gold-l);
}
.p-hero__tagline {
    font-size: 1.05rem;
    color: rgba(255,255,255,.68);
    line-height: 1.65;
    max-width: 460px;
    margin-bottom: 2.25rem;
}
.p-hero__btns { display: flex; gap: 1rem; flex-wrap: wrap; }
.p-hero__indicator {
    position: absolute;
    bottom: 2.5rem; left: 50%;
    transform: translateX(-50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .5rem;
    z-index: 1;
}
.p-hero__indicator-line {
    display: block;
    width: 1px; height: 50px;
    background: linear-gradient(to bottom, transparent, rgba(255,255,255,.5));
    animation: indPulse 2.2s ease-in-out infinite;
}
.p-hero__indicator-text {
    font-size: .65rem;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: rgba(255,255,255,.4);
}
@keyframes indPulse {
    0%,100% { opacity: .4; }
    50%      { opacity: 1; }
}

/* ═══════════════════════════════════════════════════════════════
   BREADCRUMB
═══════════════════════════════════════════════════════════════ */
.p-crumb {
    background: var(--cream);
    border-bottom: 1px solid var(--border);
}
.p-crumb__inner {
    display: flex;
    align-items: center;
    gap: .6rem;
    padding-top: .9rem;
    padding-bottom: .9rem;
    font-size: .8rem;
    color: var(--muted);
}
.p-crumb__link { color: inherit; text-decoration: none; }
.p-crumb__link:hover { color: var(--navy); }
.p-crumb svg { color: var(--muted); flex-shrink: 0; }
.p-crumb__current { color: var(--navy); font-weight: 500; }

/* ═══════════════════════════════════════════════════════════════
   ABOUT
═══════════════════════════════════════════════════════════════ */
.p-about {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 5rem;
    align-items: center;
}
@media (max-width: 820px) { .p-about { grid-template-columns: 1fr; gap: 3rem; } }

.p-about__frame {
    position: relative;
    border-radius: var(--r-xl);
    overflow: visible;
}
.p-about__img {
    width: 100%;
    display: block;
    border-radius: var(--r-xl);
    box-shadow: var(--sh-lg);
    aspect-ratio: 4/3;
    object-fit: cover;
}
.p-about__badge {
    position: absolute;
    bottom: -1.5rem; left: -1.5rem;
    background: var(--navy);
    color: #fff;
    border-radius: var(--r-lg);
    padding: 1.25rem 1.5rem;
    display: flex;
    align-items: center;
    gap: .85rem;
    box-shadow: var(--sh);
}
.p-about__badge-num {
    font-family: var(--ff-serif);
    font-size: 2.4rem;
    font-weight: 700;
    color: var(--gold-l);
    line-height: 1;
}
.p-about__badge-num sup { font-size: 1rem; vertical-align: super; }
.p-about__badge-lbl { font-size: .78rem; line-height: 1.5; color: rgba(255,255,255,.65); }

/* ═══════════════════════════════════════════════════════════════
   STATS
═══════════════════════════════════════════════════════════════ */
.p-stats {
    background: var(--navy);
    padding: 4.5rem 0;
}
.p-stats__grid {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 0;
}
.p-stat {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem 3rem;
    flex: 1;
    min-width: 200px;
}
.p-stat__sep {
    width: 1px; height: 56px;
    background: rgba(255,255,255,.12);
    flex-shrink: 0;
}
@media (max-width: 640px) {
    .p-stat { padding: 1.25rem 1.5rem; min-width: 45%; }
    .p-stat__sep { display: none; }
}
.p-stat__ico {
    width: 36px; height: 36px;
    stroke: var(--gold);
    flex-shrink: 0;
    opacity: .85;
}
.p-stat__num {
    display: block;
    font-family: var(--ff-serif);
    font-size: 2rem;
    font-weight: 700;
    color: #fff;
    line-height: 1;
}
.p-stat__num sup { font-size: .85rem; vertical-align: super; color: var(--gold-l); }
.p-stat__lbl {
    display: block;
    font-size: .78rem;
    color: rgba(255,255,255,.5);
    margin-top: .3rem;
    letter-spacing: .03em;
}

/* ═══════════════════════════════════════════════════════════════
   MISSION / VISION / VALUES
═══════════════════════════════════════════════════════════════ */
.p-mvv {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.75rem;
}
@media (max-width: 820px) { .p-mvv { grid-template-columns: 1fr; } }

.p-mvv-card {
    background: #fff;
    border-radius: var(--r-lg);
    overflow: hidden;
    box-shadow: var(--sh);
    display: flex;
    flex-direction: column;
}
.p-mvv-card__stripe {
    height: 4px; flex-shrink: 0;
}
.p-mvv-card__stripe--blue { background: #1a5fa3; }
.p-mvv-card__stripe--gold { background: var(--gold); }
.p-mvv-card__stripe--teal { background: #0d7a5a; }

.p-mvv-card__head {
    display: flex;
    align-items: center;
    gap: .85rem;
    padding: 1.75rem 1.75rem .75rem;
}
.p-mvv-card__ico {
    width: 42px; height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.p-mvv-card__ico--blue { background: var(--blue-bg); color: var(--blue-ic); }
.p-mvv-card__ico--gold { background: var(--gold-bg); color: var(--gold-ic); }
.p-mvv-card__ico--teal { background: var(--teal-bg); color: var(--teal-ic); }

.p-mvv-card__title {
    font-family: var(--ff-serif);
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--ink);
}
.p-mvv-card__body {
    font-size: .92rem;
    color: var(--muted);
    line-height: 1.8;
    padding: 0 1.75rem 1.75rem;
    flex: 1;
}

/* ═══════════════════════════════════════════════════════════════
   WHY CHOOSE US
═══════════════════════════════════════════════════════════════ */
.p-why {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 2.5rem 4rem;
}
@media (max-width: 640px) { .p-why { grid-template-columns: 1fr; } }

.p-why__item {
    display: flex;
    align-items: flex-start;
    gap: 1.5rem;
    padding-bottom: 2.5rem;
    border-bottom: 1px solid var(--border);
}
.p-why__num {
    font-family: var(--ff-serif);
    font-size: 2.2rem;
    font-weight: 700;
    color: var(--gold);
    opacity: .35;
    line-height: 1;
    flex-shrink: 0;
    min-width: 40px;
}
.p-why__title {
    font-family: var(--ff-serif);
    font-size: 1rem;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: .55rem;
}
.p-why__body { font-size: .9rem; color: var(--muted); line-height: 1.75; }

/* ═══════════════════════════════════════════════════════════════
   PRINCIPAL
═══════════════════════════════════════════════════════════════ */
.p-principal-section {
    position: relative;
    padding: 7rem 0;
    overflow: hidden;
}
.p-principal-section__bg {
    position: absolute; inset: 0;
    background: var(--navy-2);
}
.p-principal-section__bg::after {
    content: '';
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 70% 90% at 0% 50%, rgba(201,151,60,.07) 0%, transparent 55%),
        repeating-linear-gradient(130deg,
            rgba(255,255,255,.012) 0px, rgba(255,255,255,.012) 1px,
            transparent 1px, transparent 52px);
}
.p-principal {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: 250px 1fr;
    gap: 5rem;
    align-items: start;
}
@media (max-width: 820px) { .p-principal { grid-template-columns: 1fr; gap: 3rem; text-align: center; } }

.p-principal__left { text-align: center; }
.p-principal__ring {
    position: absolute;
    width: 220px; height: 220px;
    border: 1px solid rgba(201,151,60,.3);
    border-radius: 50%;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
}
.p-principal__left { position: relative; }
.p-principal__photo {
    width: 190px; height: 190px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--gold);
    display: block;
    margin: 0 auto;
}
.p-principal__id { margin-top: 1.5rem; }
.p-principal__name {
    font-family: var(--ff-serif);
    font-size: 1rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: .3rem;
}
.p-principal__role {
    font-size: .75rem;
    font-weight: 500;
    letter-spacing: .07em;
    text-transform: uppercase;
    color: var(--gold-l);
    opacity: .75;
}

.p-principal__heading {
    font-family: var(--ff-serif);
    font-size: clamp(1.5rem, 3vw, 2.1rem);
    font-weight: 700;
    color: #fff;
    line-height: 1.25;
    margin-bottom: 1.25rem;
}
.p-principal__qmark {
    font-family: var(--ff-serif);
    font-size: 5rem;
    color: var(--gold);
    opacity: .25;
    line-height: .5;
    margin-bottom: .75rem;
    display: block;
}
.p-principal__quote p {
    font-size: .98rem;
    color: rgba(255,255,255,.65);
    line-height: 1.9;
    margin-bottom: 1rem;
}
.p-principal__quote p:last-child { margin-bottom: 0; }

/* ═══════════════════════════════════════════════════════════════
   CTA BANNER
═══════════════════════════════════════════════════════════════ */
.p-cta {
    background: var(--gold-pale);
    border-top: 1px solid rgba(201,151,60,.2);
    padding: 6rem 0;
}
.p-cta__inner {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 3rem;
    align-items: center;
}
@media (max-width: 768px) {
    .p-cta__inner { grid-template-columns: 1fr; }
    .p-cta .p-h2 { text-align: center; }
    .p-cta__actions { text-align: center; }
}
.p-cta .p-h2 { font-size: clamp(1.3rem, 2.5vw, 1.85rem); color: var(--navy); }
.p-cta__attr { font-size: .8rem; color: var(--muted); letter-spacing: .04em; margin-top: .5rem; }
.p-cta__sub { font-size: .88rem; color: var(--muted); margin-bottom: 1.1rem; }
.p-cta__actions { flex-shrink: 0; }
</style>

{{-- ════════════════════════════════════════════════════════════════
     SCROLL REVEAL
════════════════════════════════════════════════════════════════ --}}
<script>
(function () {
    var obs = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (e.isIntersecting) {
                e.target.classList.add('in-view');
                obs.unobserve(e.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.p-fade').forEach(function (el, i) {
        el.style.transitionDelay = (i % 4 * 0.1) + 's';
        obs.observe(el);
    });
})();
</script>

@endsection
