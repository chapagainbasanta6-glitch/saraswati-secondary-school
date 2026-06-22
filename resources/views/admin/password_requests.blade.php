@extends('layouts.admin') {{-- change to your admin layout --}}

@section('content')
<div style="padding: 2rem;">
    <h2>Password Reset Requests</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @forelse($requests as $req)
        <div style="border: 1px solid #333; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
            <p><strong>Email:</strong> {{ $req->email }}</p>
            <p><strong>Requested:</strong> {{ $req->created_at->diffForHumans() }}</p>

            <form method="POST" action="{{ route('admin.password.resolve', $req->id) }}" style="margin-top: 1rem;">
                @csrf
                <input type="password" name="new_password" placeholder="New password" required style="padding: .5rem; margin-right: .5rem;" />
                <input type="password" name="new_password_confirmation" placeholder="Confirm password" required style="padding: .5rem; margin-right: .5rem;" />
                <button type="submit">Reset Password</button>
            </form>
        </div>
    @empty
        <p>No pending reset requests.</p>
    @endforelse
</div>
@endsection
