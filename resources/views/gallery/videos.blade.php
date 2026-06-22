@extends('layouts.main')

@section('content')

<style>
/* HERO SECTION */
.video-hero {
    background: url('https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/692699720_122320553348065107_1803742853907647414_n.jpg?stp=cp6_dst-jpg_tt6&cstp=mx2020x2020&ctp=s2020x2020&_nc_cat=102&ccb=1-7&_nc_sid=833d8c&_nc_ohc=Cu74bWaSpLYQ7kNvwHbj3mR&_nc_oc=Adp019TpMXf9lw1WVtjQYX3nFA7GDXMLdi_e7CXv-VexHrmo7weSf_Rwk8KrgJruyk4&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=f1p6VTbMi83eIR2z89NuAw&_nc_ss=7b2a8&oh=00_Af-StiCHJqjGf9RI6Ounloa3qpKedl0mqW4bDozMCOn3rw&oe=6A327C78') no-repeat center center;
    background-size: cover;
    color: white;
    padding: 70px 20px;
    text-align: center;
}
.video-hero h1 {
    font-weight: 800;
    font-size: 38px;
}

.video-hero p {
    opacity: 0.9;
    margin-top: 10px;
    font-size: 16px;
}

/* SECTION WRAPPER */
.video-section {
    padding: 50px 0;
    background: #f8f9fa;
}

/* VIDEO CARD */
.video-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    transition: 0.3s ease;
    height: 100%;
}

.video-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

/* VIDEO FRAME */
.video-frame {
    width: 100%;
    height: 240px;
    border: none;
}

/* TITLE */
.video-title {
    padding: 15px;
    text-align: center;
    font-weight: 600;
    font-size: 15px;
    color: #333;
}

/* GRID SPACING */
.video-grid {
    row-gap: 25px;
}
</style>

<!-- HERO -->
<div class="video-hero">
    <h1>🎬 Video Gallery</h1>
    <p>School Programs, Activities, Achievements & Memories</p>
</div>

<!-- CONTENT -->
<div class="video-section">
    <div class="container">

        <div class="row video-grid">

            @foreach($videos as $video)
<div class="col-lg-6 col-md-6 col-12">
    <div class="video-card">

        @php
            $url = $video->file;
            $isYoutube = str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be');
            $isFacebook = str_contains($url, 'facebook.com');

            if ($isYoutube) {
                preg_match('/(?:v=|youtu\.be\/)([^&\s]+)/', $url, $m);
                $embedUrl = isset($m[1])
                    ? 'https://www.youtube.com/embed/'.$m[1]
                    : $url;
            } else {
                $embedUrl = 'https://www.facebook.com/plugins/video.php?href='.urlencode($url).'&show_text=false';
            }
        @endphp

        <iframe class="video-frame" src="{{ $embedUrl }}" allowfullscreen></iframe>

        <div class="video-title">{{ $video->title ?? '' }}</div>
    </div>
</div>
@endforeach
        </div>

    </div>
</div>

@endsection
