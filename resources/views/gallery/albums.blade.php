@extends('layouts.main')

@section('content')

<style>

/* HERO SECTION */
.gallery-hero{
    background: #f8f9fa;
    padding: 70px 20px 40px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

.gallery-hero h1{
    font-size: 42px;
    font-weight: 700;
    color: #0d1b2a;
    margin-bottom: 10px;
}

.gallery-hero p{
    color: #6c757d;
    font-size: 18px;
    margin-bottom: 0;
}

/* SUB NAVIGATION */
.gallery-nav{
    background: white;
    padding: 18px 0;
    border-bottom: 1px solid #eee;
    text-align: center;
}

.gallery-nav a{
    text-decoration: none;
    margin: 0 15px;
    padding: 10px 24px;
    border-radius: 30px;
    font-weight: 600;
    color: #0d6efd;
    transition: 0.3s;
    border: 1px solid #0d6efd;
}

.gallery-nav a:hover,
.gallery-nav .active{
    background: #0d6efd;
    color: white;
}

/* SECTION */
.gallery-section{
    padding: 60px 0;
    background: #ffffff;
}

/* ALBUM CARD */
.album-card{
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    height: 260px;
    transition: 0.4s;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}

.album-card img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.5s;
}

.album-card:hover img{
    transform: scale(1.08);
}

.album-card:hover{
    transform: translateY(-5px);
}

/* DARK OVERLAY */
.album-overlay{
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to top,
        rgba(0,0,0,0.85),
        rgba(0,0,0,0.2),
        transparent
    );
    display: flex;
    align-items: flex-end;
    padding: 22px;
}

/* TEXT INSIDE IMAGE */
.album-content h3{
    color: white;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 5px;
}

.album-content p{
    color: #f1f1f1;
    margin: 0;
    font-size: 14px;
    letter-spacing: 0.5px;
}

/* REMOVE LINK STYLE */
.album-link{
    text-decoration: none;
}

</style>

<!-- HERO -->
<div class="gallery-hero">

    <h1>Photo Gallery</h1>

    <p>
        Memories, Achievements, and School Activities
    </p>

</div>

<!-- SUB NAVBAR -->
<div class="gallery-nav">

    <a href="{{ url('/gallery/albums') }}" class="active">
        📸 Photos
    </a>

    <a href="{{ url('/gallery/videos') }}">
        🎥 Videos
    </a>

</div>

<!-- ALBUM SECTION -->
<div class="gallery-section">

    <div class="container">

        <div class="row g-4">

            @foreach($albums as $id => $album)

            <div class="col-lg-4 col-md-6">

                <a href="{{ url('/gallery/album/'.urlencode($album['name'])) }}"
                   class="album-link">

                    <div class="album-card">

                        <img src="{{ $album['cover'] }}" alt="">

                        <div class="album-overlay">

                            <div class="album-content">

                                <h3>
                                    {{ $album['name'] }}
                                </h3>

                                <p>
                                    {{ $album['photos'] }} Photos
                                </p>

                            </div>

                        </div>

                    </div>

                </a>

            </div>

            @endforeach

        </div>

    </div>

</div>

@endsection
