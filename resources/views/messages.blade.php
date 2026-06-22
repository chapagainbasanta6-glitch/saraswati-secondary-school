@extends('layouts.main')

@section('content')

<div class="container py-5">

    <h2 class="text-center mb-4">School Messages Inbox</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @foreach(App\Models\Message::latest()->get() as $msg)

        <div class="card mb-3 p-3 shadow-sm">
            <h5>{{ $msg->name }}</h5>
            <p><strong>Email:</strong> {{ $msg->email }}</p>
            <p>{{ $msg->message }}</p>
            <small class="text-muted">{{ $msg->created_at }}</small>
        </div>

    @endforeach

</div>

@endsection
