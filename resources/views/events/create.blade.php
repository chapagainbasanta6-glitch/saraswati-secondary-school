@extends('layouts.main')

@section('content')

<div class="container mt-5">

    <div class="card p-5 shadow">

        <h2>Create Event 🎉</h2>

        <form>

            <div class="mb-3">
                <label>Event Title</label>
                <input type="text" class="form-control">
            </div>

            <button class="btn btn-primary">
                Create Event
            </button>

        </form>

    </div>

</div>

@endsection
