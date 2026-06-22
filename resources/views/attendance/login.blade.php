<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMS - Class Teacher Portal Gateway</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.98);
            border: none;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }
        .btn-portal {
            background: #1e3c72;
            color: white;
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-portal:hover {
            background: #2a5298;
            color: white;
            transform: translateY(-1px);
        }
        .input-group-text {
            background-color: #f8f9fa;
            color: #6c757d;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">

            <div class="text-center text-white mb-4">
                <h2 class="fw-bold"><i class="fas fa-graduation-cap text-warning me-2"></i> SARASWATI SIMS</h2>
                <p class="text-white-50">School Information Management System</p>
            </div>

            <div class="card login-card p-4">
                <div class="card-body">
                    <h4 class="text-center mb-4 fw-bold text-dark">Teacher Sign-In</h4>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 py-2 mb-3">
                            <ul class="mb-0 px-3 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('sims.login') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Registered Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="teacher@school.edu.np" value="{{ old('email') }}" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Portal Access Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="rememberMe">
                                <label class="form-check-label small text-muted" for="rememberMe">Remember this device</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-portal btn-lg w-100 py-2 shadow-sm">
                            Access Portal <i class="fas fa-sign-in-alt ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4 text-white-50 small">
                &copy; {{ date('Y') }} Saraswati Secondary School Gateway
            </div>

        </div>
    </div>
</div>

</body>
</html>
