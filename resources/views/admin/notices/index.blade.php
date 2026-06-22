@extends('admin.layout')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Notices</h3>
    <a href="/admin/notices/create" class="btn btn-primary">+ Add Notice</a>
</div>

@foreach($notices as $notice)
    <div class="bg-white p-3 mb-2 shadow rounded">
        <h5>{{ $notice->title }}</h5>
        <p>{{ $notice->description }}</p>

        <a href="/admin/notices/edit/{{ $notice->id }}" class="btn btn-sm btn-warning">Edit</a>
        <a href="/admin/notices/delete/{{ $notice->id }}" class="btn btn-sm btn-danger"
           onclick="return confirm('Are you sure?')">Delete</a>
    </div>
@endforeach

@endsection
