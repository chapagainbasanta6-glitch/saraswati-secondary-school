<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Saraswati School</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #1e3c72;
            color: white;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #2a5298;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
        }

        .topbar {
            background: white;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center">Admin Panel</h4>
    <hr>

    <a href="/admin/dashboard">🏠 Dashboard</a>
    <a href="/admin/notices">📢 Notices</a>
    <a href="#">🎓 Students</a>
    <a href="#">📊 Results</a>
    <a href="#">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h5>Welcome Admin</h5>
        <span class="text-muted"> Saraswati Secondary School</span>
    </div>

    @yield('content')

</div>

</body>
</html>
