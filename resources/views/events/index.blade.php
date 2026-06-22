@extends('layouts.main')

@section('content')

<!-- HERO -->
<div class="events-hero">
    <div class="overlay">
        <h1>School Events</h1>
        <p>Stay updated with our latest school activities</p>
    </div>
</div>

<!-- FILTER -->
<div class="container mt-4">
    <div class="row mb-3 align-items-center">
        <div class="col-md-6 mb-2">
            <input type="text" id="searchInput" class="form-control" placeholder="Search events...">
        </div>

        <div class="col-md-6 text-md-end">
            <select id="sortEvents" class="form-select w-50 d-inline-block">
                <option value="latest">Latest</option>
                <option value="oldest">Oldest</option>
            </select>
        </div>
    </div>
</div>

<!-- EVENTS -->
<div class="container mb-5">
    <div class="row" id="eventContainer">

        @forelse($events as $event)

        <div class="col-md-4 mb-4 event-item"
             data-date="{{ $event->date ?? $event->created_at }}">

            <div class="event-card animate-card">

                <!-- IMAGE -->
                @if($event->image)
                    <img src="{{ $event->image }}" alt="{{ $event->title }}">
                @else
                    <img src="https://via.placeholder.com/600x400?text=School+Event" alt="{{ $event->title }}">
                @endif

                <div class="p-3">
                    <h5>{{ $event->title }}</h5>

                    @if($event->nepali_date)
                        <p class="text-muted mb-2">{{ $event->nepali_date }}</p>
                    @endif

                    <button class="btn btn-primary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#event{{ $event->id }}">
                        View Details
                    </button>
                </div>

            </div>
        </div>

        @empty
        <div class="col-12 text-center">
            <div class="alert alert-info">
                No events available.
            </div>
        </div>
        @endforelse

    </div>
</div>

<!-- MODALS -->
@foreach($events as $event)

<div class="modal fade" id="event{{ $event->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content event-modal">

            <!-- MODAL IMAGE -->
            <div class="modal-img">

                @if($event->image)
                    <img src="{{ $event->image }}" alt="{{ $event->title }}">
                @else
                    <img src="https://via.placeholder.com/1200x600?text=School+Event" alt="{{ $event->title }}">
                @endif

                <div class="modal-overlay">
                    <h3>{{ $event->title }}</h3>

                    @if($event->nepali_date)
                        <span>{{ $event->nepali_date }}</span>
                    @endif
                </div>
            </div>

            <!-- MODAL BODY -->
            <div class="modal-body p-4">

                <h5>Event Details</h5>

                <p>
                    {{ $event->description ?? 'No description available.' }}
                </p>

                <div class="event-meta">
                    <p>
                        <strong>Date:</strong>
                        {{ $event->date ?? $event->created_at->format('Y-m-d') }}
                    </p>

                    <p>
                        <strong>Category:</strong> School Event
                    </p>
                </div>

            </div>

        </div>
    </div>
</div>

@endforeach

<!-- STYLE -->
<style>

.events-hero{
    position: relative;
    background: url('{{ asset('assets/images/slider-1.jpg') }}') center/cover no-repeat;
    color: white;
    text-align: center;
    padding: 90px 20px;
    overflow: hidden;
}

.events-hero::before{
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.55);
}

.events-hero h1,
.events-hero p{
    position: relative;
    z-index: 2;
}

.events-hero h1{
    font-size: 44px;
    font-weight: 800;
}

.events-hero p{
    font-size: 16px;
    opacity: 0.9;
}

.event-card{
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.4s;
}

.event-card:hover{
    transform:translateY(-10px);
}

.event-card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.event-modal{
    border-radius:15px;
    overflow:hidden;
    animation: pop 0.4s ease;
}

.modal-img{
    position:relative;
}

.modal-img img{
    width:100%;
    height:300px;
    object-fit:cover;
}

.modal-overlay{
    position:absolute;
    bottom:0;
    width:100%;
    padding:20px;
    background:linear-gradient(to top, rgba(0,0,0,0.7), transparent);
    color:white;
}

.animate-card{
    opacity:0;
    transform:translateY(40px);
    transition:0.7s ease;
}

.animate-card.show{
    opacity:1;
    transform:translateY(0);
}

@keyframes pop{
    from{ transform:scale(0.8); opacity:0; }
    to{ transform:scale(1); opacity:1; }
}

</style>

<!-- SCRIPT -->
<script>

// SEARCH
document.getElementById("searchInput").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();

    document.querySelectorAll(".event-item").forEach(item => {
        item.style.display =
            item.innerText.toLowerCase().includes(value)
                ? "block"
                : "none";
    });
});

// SORT
document.getElementById("sortEvents").addEventListener("change", function () {
    let container = document.getElementById("eventContainer");
    let items = Array.from(container.querySelectorAll(".event-item"));

    items.sort((a, b) => {
        return this.value === "latest"
            ? new Date(b.dataset.date) - new Date(a.dataset.date)
            : new Date(a.dataset.date) - new Date(b.dataset.date);
    });

    items.forEach(item => container.appendChild(item));
});

// ANIMATION
function animate(){
    const cards = document.querySelectorAll(".animate-card");

    const observer = new IntersectionObserver(entries => {
        entries.forEach((entry, i) => {
            if(entry.isIntersecting){
                setTimeout(() => {
                    entry.target.classList.add("show");
                }, i * 100);
            }
        });
    }, { threshold: 0.2 });

    cards.forEach(c => observer.observe(c));
}

window.addEventListener("load", animate);

</script>

@endsection
