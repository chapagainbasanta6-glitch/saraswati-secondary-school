@extends('layouts.main')

@section('content')

<div class="container mt-5">

    <div class="card shadow p-4">

        <h3 class="mb-4">👨‍🎓 Create Student Profile</h3>

        <form method="POST" action="/student-profile/store">
            @csrf

            <!-- USER ID -->
            <label>User ID</label>
            <input type="number"
                   name="user_id"
                   class="form-control mb-3"
                   placeholder="Enter User ID"
                   required>

            <!-- CLASS -->
            <label>Class</label>
            <select name="class" class="form-control mb-3" required>
                <option value="">Select Class</option>
                <option value="9">Class 9</option>
                <option value="10">Class 10</option>
                <option value="11">Class 11</option>
                <option value="12">Class 12</option>
            </select>

            <!-- STREAM -->
            <label>Stream</label>
            <select name="stream" class="form-control mb-3" required>
                <option value="">Select Stream</option>
                <option value="general">General</option>
                <option value="technical">Technical</option>
            </select>

            <!-- ROLL NUMBER -->
            <label>Roll Number</label>
            <input type="number"
                   name="roll_number"
                   class="form-control mb-3"
                   placeholder="Enter Roll Number"
                   required>

            <button class="btn btn-primary w-100">
                Save Profile
            </button>

        </form>

    </div>

</div>

@endsection
