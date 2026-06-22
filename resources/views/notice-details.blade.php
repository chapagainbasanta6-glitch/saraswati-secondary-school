@extends('layouts.main')

@section('content')

<div class="container mt-5">

    <div class="card shadow-sm">

        <div class="card-body">

            <h2>{{ $notice['title'] }}</h2>

            <p class="text-muted">📅 {{ $notice['date'] }}</p>

            <hr>

            <!-- IMAGE SECTION -->
            @if (!empty($notice['image']))
                <img src="{{ asset($notice['image']) }}"
                     class="img-fluid rounded mb-4"
                     style="max-height:400px; object-fit:cover;">
            @endif

            <p>{{ $notice['details'] }}</p>

            <a href="/notices" class="btn btn-primary mt-3">
                ← Back to Notices
            </a>

        </div>

    </div>

</div>

@endsection
