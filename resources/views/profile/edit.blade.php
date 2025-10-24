<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - University Profile Dashboard</title>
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
        
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        body {
            background: linear-gradient(135deg, var(--university-navy) 0%, var(--dark-navy) 100%);
            color: white;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .main-content {
            flex: 1;
            padding: 40px 0;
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
        
        .footer {
            background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
            color: white;
            padding: 30px;
            text-align: center;
            font-family: Arial, sans-serif;
            margin-top: auto;
            border-top: 3px solid #d4af37;
        }
        /* Tambahan untuk memastikan footer selalu di bawah */
        .wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Header Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark py-3">
            <div class="container">
                <a class="nav-brand d-flex align-items-center" href="{{ url('/') }}">
                    <i class="fas fa-graduation-cap me-2 fs-4"></i>
                    University Profile Dashboard
                </a>
                <div class="navbar-nav">
                    <a href="{{ route('profile') }}" class="nav-link text-white opacity-75">Back to Profile</a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <section class="main-content">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <!-- Page Header -->
                        <div class="text-center mb-5">
                            <h1 class="display-5 fw-bold mb-3">Edit Profile</h1>
                            <p class="lead opacity-75">Update your academic profile information</p>
                        </div>

                        <div class="row">
                            <!-- Left Column - Form -->
                            <div class="col-lg-8">
                                <div class="academic-card p-4 p-md-5 h-100">
                                    <form method="POST" action="{{ route('profile.update') }}">
                                        @csrf
                                        @method('PATCH')

                                        <!-- Name -->
                                        <div class="mb-4">
                                            <label for="name" class="form-label">Full Name</label>
                                            <input id="name" class="form-control" type="text" name="name" 
                                                   value="Sherry Chen" required autofocus autocomplete="name"
                                                   placeholder="Enter your full name">
                                        </div>

                                        <!-- Email Address -->
                                        <div class="mb-4">
                                            <label for="email" class="form-label">University Email</label>
                                            <input id="email" class="form-control" type="email" name="email" 
                                                   value="chenydaa@gmail.com" required autocomplete="username"
                                                   placeholder="your.email@university.edu">
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                            <a href="{{ route('profile') }}" class="text-decoration-none text-university fw-semibold">
                                                <i class="fas fa-arrow-left me-2"></i>Back to Profile
                                            </a>
                                            <button type="submit" class="btn btn-university">
                                                <i class="fas fa-save me-2"></i>Update Profile
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Right Column - Features -->
                            <div class="col-lg-4">
                                <div class="academic-card p-4 h-100">
                                    <h4 class="fw-bold text-dark mb-4">Profile Management</h4>
                                    
                                    <div class="mb-4">
                                        <div class="d-flex align-items-start mb-3">
                                            <i class="fas fa-user-edit text-emerald mt-1 me-3 fs-5"></i>
                                            <div>
                                                <h6 class="fw-bold mb-1">Update Information</h6>
                                                <p class="text-muted small mb-0">Keep your profile current</p>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex align-items-start mb-3">
                                            <i class="fas fa-shield-alt text-emerald mt-1 me-3 fs-5"></i>
                                            <div>
                                                <h6 class="fw-bold mb-1">Secure Updates</h6>
                                                <p class="text-muted small mb-0">Protected changes</p>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex align-items-start mb-3">
                                            <i class="fas fa-sync-alt text-emerald mt-1 me-3 fs-5"></i>
                                            <div>
                                                <h6 class="fw-bold mb-1">Instant Changes</h6>
                                                <p class="text-muted small mb-0">Updates apply immediately</p>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex align-items-start">
                                            <i class="fas fa-history text-emerald mt-1 me-3 fs-5"></i>
                                            <div>
                                                <h6 class="fw-bold mb-1">Edit Anytime</h6>
                                                <p class="text-muted small mb-0">Update when needed</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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