<h2>Create User</h2>

<form method="POST" action="{{ route('admin.users.store') }}">
@csrf

<input name="name" placeholder="Name"><br>
<input name="email" placeholder="Email"><br>
<input name="password" placeholder="Password"><br>

<select name="role">
    <option value="teacher">Teacher</option>
    <option value="student">Student</option>
    <option value="admin">Admin</option>
</select><br>

<input name="class" placeholder="Class"><br>
<input name="stream" placeholder="Stream"><br>
<input name="subject" placeholder="Subject"><br>

<button type="submit">Create</button>
</form>
