<h2>All Users</h2>

<a href="{{ route('admin.users.create') }}">+ Add User</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Class</th>
        <th>Subject</th>
        <th>Action</th>
    </tr>

    @foreach($users as $user)
    <tr>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->role }}</td>
        <td>{{ $user->class }}</td>
        <td>{{ $user->subject }}</td>
        <td>
            <a href="{{ route('admin.users.edit', $user->id) }}">Edit</a>

            <form method="POST" action="{{ route('admin.users.delete', $user->id) }}">
                @csrf
                @method('DELETE')
                <button>Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
