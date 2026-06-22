@extends('layouts.main')

@section('content')

<div class="container py-5">

    <h1>{{ $notice->title }}</h1>

    <p class="text-muted">📅 {{ $notice->date }}</p>

    <hr>

    <p>{{ $notice->description }}</p>

    <a href="/notices" class="btn btn-secondary mt-3">
        Back to Notices
    </a>

</div>

@endsection
