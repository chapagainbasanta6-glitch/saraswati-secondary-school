@extends('layouts.main')

@section('content')

<style>

.album-hero{
    background:#f8f9fa;
    padding:50px 0 30px;
    text-align:center;
    margin-bottom:40px;
}

.album-hero h1{
    font-weight:700;
    color:#0d6efd;
}

.album-hero p{
    color:#666;
    margin-top:10px;
}

.gallery-card{
    border:none;
    border-radius:15px;
    overflow:hidden;
    transition:0.3s;
    background:#fff;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    cursor:pointer;
}

.gallery-card:hover{
    transform:translateY(-6px);
}

.gallery-card img{
    width:100%;
    height:260px;
    object-fit:cover;
}

.photo-title{
    padding:15px;
    font-size:15px;
    font-weight:600;
    color:#333;
    text-align:center;
}

/* IMAGE MODAL */
.image-modal{
    display:none;
    position:fixed;
    z-index:9999;
    padding-top:40px;
    left:0;
    top:0;
    width:100%;
    height:100%;
    overflow:auto;
    background:rgba(0,0,0,0.95);
    user-select: none;
}

.image-modal-content{
    display:block;
    margin:auto;
    max-width:90%;
    max-height:80vh;
    border-radius:10px;
}

.close-modal{
    position:absolute;
    top:20px;
    right:35px;
    color:white;
    font-size:40px;
    cursor:pointer;
    font-weight:bold;
    z-index: 10001;
}

.modal-caption{
    text-align:center;
    color:white;
    margin-top:15px;
    font-size:18px;
}

/* SLIDE ARROWS */
.modal-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    color: white;
    font-size: 50px;
    font-weight: bold;
    cursor: pointer;
    padding: 15px;
    background: rgba(0,0,0,0.3);
    border-radius: 5px;
    transition: 0.2s;
    z-index: 10000;
}

.modal-arrow:hover {
    background: rgba(255,255,255,0.2);
}

.arrow-left {
    left: 20px;
}

.arrow-right {
    right: 20px;
}

/* Hide navigation arrows if there is only 1 photo */
.hide-nav {
    display: none !important;
}

</style>

<div class="album-hero">
    <h1>Photo Gallery</h1>
    <p>Memories, Achievements, and School Activities</p>
</div>

<div class="container mb-5">

    <div class="row g-4">

        @forelse($images as $index => $img)

        <div class="col-lg-4 col-md-6">

            <div class="gallery-card" onclick="openImage({{ $index }})">

                <img src="{{ asset('storage/'.$img->file) }}" alt="{{ $img->title }}">

                <div class="photo-title">
                    {{ $img->title ?? $img->album ?? 'School Gallery' }}
                </div>

            </div>

        </div>

        @empty

        <div class="col-12 text-center">
            <h5>No images available.</h5>
        </div>

        @endforelse

    </div>

</div>

<div id="imageModal" class="image-modal">

    <span class="close-modal" onclick="closeImage()">&times;</span>

    <span class="modal-arrow arrow-left" id="prevArrow" onclick="changeImage(-1)">&#10094;</span>
    <span class="modal-arrow arrow-right" id="nextArrow" onclick="changeImage(1)">&#10095;</span>

    <img class="image-modal-content" id="modalImage">

    <div class="modal-caption" id="modalCaption"></div>

</div>

<script>
// Parse server side PHP collection into clean JavaScript array
const galleryItems = [
    @foreach($images as $img)
    {
        src: "{{ asset('storage/'.$img->file) }}",
        title: "{{ $img->title ?? $img->album ?? 'School Gallery' }}"
    },
    @endforeach
];

let currentIndex = 0;

function openImage(index)
{
    currentIndex = index;
    updateModalContent();
    document.getElementById('imageModal').style.display = "block";

    // Hide navigation arrows if there is only one photo in the album
    if(galleryItems.length <= 1) {
        document.getElementById('prevArrow').classList.add('hide-nav');
        document.getElementById('nextArrow').classList.add('hide-nav');
    } else {
        document.getElementById('prevArrow').classList.remove('hide-nav');
        document.getElementById('nextArrow').classList.remove('hide-nav');
    }
}

function updateModalContent()
{
    const item = galleryItems[currentIndex];
    document.getElementById('modalImage').src = item.src;
    document.getElementById('modalCaption').innerHTML = item.title;
}

// Moves to next (+1) or previous (-1) image looping around smoothly
function changeImage(direction)
{
    if (galleryItems.length <= 1) return;

    currentIndex += direction;

    if (currentIndex >= galleryItems.length) {
        currentIndex = 0; // Loop back to the first image
    } else if (currentIndex < 0) {
        currentIndex = galleryItems.length - 1; // Loop back to the last image
    }

    updateModalContent();
}

function closeImage()
{
    document.getElementById('imageModal').style.display = "none";
}

// Close when clicking outside of the image layout container
window.onclick = function(event)
{
    let modal = document.getElementById('imageModal');
    if(event.target == modal)
    {
        modal.style.display = "none";
    }
}

// Arrow Key Navigation support (Left & Right keyboard strokes)
document.addEventListener('keydown', function(event) {
    let modal = document.getElementById('imageModal');
    if (modal.style.display === "block") {
        if (event.key === "ArrowLeft") {
            changeImage(-1);
        } else if (event.key === "ArrowRight") {
            changeImage(1);
        } else if (event.key === "Escape") {
            closeImage();
        }
    }
});

</script>

@endsection
