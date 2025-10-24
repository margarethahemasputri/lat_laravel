<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Profile Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --university-blue: #1e3a8a;
            --academic-gold: #d4af37;
            --dark-navy: #0f172a;
            --light-gray: #f8fafc;
        }
        
        .university-bg {
            background: linear-gradient(135deg, var(--university-blue) 0%, var(--dark-navy) 100%);
        }
        
        .academic-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            border: none;
            transition: all 0.4s ease;
            overflow: hidden;
            position: relative;
        }
        
        .academic-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--university-blue), var(--academic-gold));
        }
        
        .academic-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        }
        
        .get-started-card {
            background: linear-gradient(145deg, #ffffff, #f8fafc);
            border: 1px solid rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(45deg, var(--university-blue), var(--academic-gold));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 5px 15px rgba(30, 58, 138, 0.3);
        }
        
        .btn-university {
            background: linear-gradient(135deg, var(--university-blue), var(--dark-navy));
            border: none;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(30, 58, 138, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-university::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-university:hover::before {
            left: 100%;
        }
        
        .btn-university:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(30, 58, 138, 0.4);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, var(--academic-gold), #e6b800);
            border: none;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 700;
            color: var(--dark-navy);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        }
        
        .btn-warning:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
            color: var(--dark-navy);
        }
        
        .btn-outline-dark {
            border: 2px solid var(--dark-navy);
            color: var(--dark-navy);
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: transparent;
        }
        
        .btn-outline-dark:hover {
            background: var(--dark-navy);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.2);
        }
        
        .card-title {
            background: linear-gradient(135deg, var(--university-blue), var(--dark-navy));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .nav-pill {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 5px;
        }
        
        .stats-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .stats-box:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="university-bg text-white">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="#">
                <i class="fas fa-graduation-cap me-2"></i>
                University Profile Dashboard
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">
                        Welcome to Your <span class="text-warning">Academic Portal</span>
                    </h1>
                    <p class="lead mb-4 opacity-75">
                        Manage your student profile, academic data, and personal information 
                        in one secure platform designed for modern university students.
                    </p>
                    
                    <!-- Stats -->
                    <div class="row mb-4">
                        <div class="col-4">
                            <div class="stats-box text-center">
                                <h3 class="fw-bold text-warning mb-2">100%</h3>
                                <small class="opacity-75">Secure</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stats-box text-center">
                                <h3 class="fw-bold text-warning mb-2">24/7</h3>
                                <small class="opacity-75">Access</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stats-box text-center">
                                <h3 class="fw-bold text-warning mb-2">Easy</h3>
                                <small class="opacity-75">Management</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="academic-card get-started-card p-5 text-dark position-relative">
                       
                        
                    
                        <!-- Action Buttons -->
                        <div class="d-grid gap-3">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="btn btn-warning btn-lg fw-bold">
                                        <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-dark btn-lg fw-bold">
                                        <i class="fas fa-sign-in-alt me-2"></i>Student Login
                                    </a>
                                    
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn btn-warning btn-lg fw-bold">
                                            <i class="fas fa-user-plus me-2"></i>Create Student Account
                                        </a>
                                    @endif
                                @endauth
                            @endif
                        </div>
                        
                        <!-- Additional Info -->
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt text-success me-1"></i>
                                Secure & encrypted platform
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="fw-bold text-dark mb-3">Platform Features</h2>
                    <p class="text-muted">Everything you need to manage your academic profile</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="academic-card p-4 text-center h-100">
                        <div class="feature-icon">
                            <i class="fas fa-user-graduate text-white fs-4"></i>
                        </div>
                        <h5 class="fw-bold">Student Profile</h5>
                        <p class="text-muted">Complete academic profile with personal information and student data</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="academic-card p-4 text-center h-100">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt text-white fs-4"></i>
                        </div>
                        <h5 class="fw-bold">Secure Access</h5>
                        <p class="text-muted">Protected login system ensuring your data remains safe and private</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="academic-card p-4 text-center h-100">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line text-white fs-4"></i>
                        </div>
                        <h5 class="fw-bold">Dashboard Analytics</h5>
                        <p class="text-muted">Clean overview of your academic information and personal data</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0 opacity-75">
                        <i class="fas fa-graduation-cap text-warning me-2"></i>
                        University Profile Dashboard © 2024 - Academic Management System
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>