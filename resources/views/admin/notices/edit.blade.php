@extends('admin.layout')

@section('content')

<h3>Edit Notice</h3>

<form method="POST" action="/admin/notices/update/{{ $notice->id }}">
    @csrf

    <input type="text" name="title" value="{{ $notice->title }}" class="form-control mb-2">

    <textarea name="description" class="form-control mb-2">{{ $notice->description }}</textarea>

    <button class="btn btn-primary">Update Notice</button>
</form>

@endsection
