<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - University Profile Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --university-navy: #1e3a8a;
            --dark-navy: #0f172a;
            --slate-gray: #475569;
            --light-gray: #f8fafc;
            --emerald: #10b981;
            --white: #ffffff;
        }
        
        .university-bg {
            background: linear-gradient(135deg, var(--university-navy) 0%, var(--dark-navy) 100%);
            min-height: 100vh;
        }
        
        .academic-card {
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }
        
        .btn-university {
            background: var(--university-navy);
            color: var(--white);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-university:hover {
            background: var(--dark-navy);
            transform: translateY(-2px);
            color: var(--white);
        }
        
        .form-control {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--university-navy);
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.1);
        }
        
        .form-label {
            font-weight: 600;
            color: var(--slate-gray);
            margin-bottom: 8px;
        }
        
        .nav-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white;
            text-decoration: none;
        }
        
        .text-university {
            color: var(--university-navy);
        }
    </style>
</head>
<body class="university-bg text-white">
    <!-- Header Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark py-3">
        <div class="container">
            <a class="nav-brand d-flex align-items-center" href="{{ url('/') }}">
                <i class="fas fa-graduation-cap me-2 fs-4"></i>
                University Profile Dashboard
            </a>
            <div class="navbar-nav">
                <a href="{{ route('register') }}" class="nav-link text-white opacity-75">Student Registration</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Page Header -->
                    <div class="text-center mb-5">
                        <h1 class="display-5 fw-bold mb-3">Student Login</h1>
                        <p class="lead opacity-75">Access your academic profile dashboard</p>
                    </div>

                    <div class="row">
                        <!-- Left Column - Form -->
                        <div class="col-lg-8">
                            <div class="academic-card p-4 p-md-5 h-100">
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    <!-- Email Address -->
                                    <div class="mb-4">
                                        <label for="email" class="form-label">University Email</label>
                                        <input id="email" class="form-control" type="email" name="email" 
                                               value="{{ old('email') }}" required autofocus autocomplete="username"
                                               placeholder="your@email">
                                        @error('email')
                                            <div class="text-danger mt-1 small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Password -->
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label for="password" class="form-label">Password</label>
                                            @if (Route::has('password.request'))
                                                <a href="{{ route('password.request') }}" class="text-decoration-none text-university fw-semibold small">
                                                    Forgot password?
                                                </a>
                                            @endif
                                        </div>
                                        <input id="password" class="form-control" type="password" name="password" 
                                               required autocomplete="current-password" placeholder="Enter your password">
                                        @error('password')
                                            <div class="text-danger mt-1 small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Remember Me -->
                                    <div class="mb-4">
                                        <div class="form-check">
                                            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                                            <label for="remember_me" class="form-check-label text-muted">
                                                Remember me on this device
                                            </label>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                        <a href="{{ route('register') }}" class="text-decoration-none text-university fw-semibold">
                                            Don't have an account? Register
                                        </a>
                                        <button type="submit" class="btn btn-university">
                                            <i class="fas fa-sign-in-alt me-2"></i>Sign In to Portal
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                 <!-- Right Column - Features -->
<div class="col-lg-4">
    <div class="academic-card p-4 h-100">
        <h4 class="fw-bold text-dark mb-4 text-center">Student Benefits</h4>
        
        <div class="mb-4">
            <!-- Simple list dengan icon dan text sejajar -->
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-user-graduate text-university me-3 fs-6"></i>
                <span class="text-dark">Complete student profile management</span>
            </div>
            
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-id-card text-university me-3 fs-6"></i>
                <span class="text-dark">University digital identity</span>
            </div>
            
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-chart-line text-university me-3 fs-6"></i>
                <span class="text-dark">Monitor your academic journey</span>
            </div>
            
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-lock text-university me-3 fs-6"></i>
                <span class="text-dark">Your information is protected</span>
            </div>
        </div>
        
        <!-- Additional Info Box -->
        <div class="bg-light rounded p-3 mt-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-info-circle text-university me-2"></i>
                <small class="text-muted">Secure login with university credentials</small>
            </div>
        </div>
    </div>
</div>

    <!-- Footer -->
    <footer class="py-4 border-top border-slate-200 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 opacity-75">
                        <i class="fas fa-graduation-cap text-emerald me-2"></i>
                        University Profile Dashboard
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 opacity-75">
                        Academic Management System © 2024
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>