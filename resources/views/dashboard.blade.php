<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - University Profile Dashboard</title>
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
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-university:hover {
            background: var(--dark-navy);
            color: var(--white);
        }
        
        .profile-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e2e8f0;
        }
        
        .nav-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white;
            text-decoration: none;
        }
        
        .text-emerald {
            color: var(--emerald);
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
            <div class="navbar-nav ms-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <!-- Welcome Alert -->
            <div class="academic-card p-4 mb-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle text-success me-3 fs-4"></i>
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Welcome to Your Dashboard!</h4>
                        <p class="text-muted mb-0">You're successfully logged in to University Profile Dashboard</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Main Profile Card -->
                <div class="col-lg-8">
                    <div class="academic-card p-4 mb-4">
                        <h3 class="fw-bold text-dark mb-4">
                            <i class="fas fa-id-card text-university me-2"></i>
                            Student Profile Information
                        </h3>
                        
                        <!-- Profile Header with Photo -->
                        <div class="row align-items-center mb-4 pb-3 border-bottom">
                            <div class="col-auto">
                                @if(Auth::user()->profile_photo)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                                         alt="Profile Photo" class="profile-preview">
                                @else
                                    <div class="profile-preview bg-light d-flex align-items-center justify-content-center">
                                        <i class="fas fa-user-graduate fs-2 text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col">
                                <h4 class="fw-bold text-dark mb-1">{{ Auth::user()->name }}</h4>
                                <p class="text-muted mb-0">{{ Auth::user()->nim }} • {{ Auth::user()->email }}</p>
                                <span class="badge bg-success mt-1">Active</span>
                            </div>
                        </div>
                        
                        <!-- Profile Details -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted mb-1">Student ID</label>
                                    <p class="fs-5 fw-bold text-dark">{{ Auth::user()->nim }}</p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted mb-1">Full Name</label>
                                    <p class="fs-5 fw-bold text-dark">{{ Auth::user()->name }}</p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted mb-1">Email</label>
                                    <p class="fs-6 text-dark">{{ Auth::user()->email }}</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted mb-1">Place of Birth</label>
                                    <p class="fs-6 text-dark">{{ Auth::user()->tempat_lahir }}</p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted mb-1">Date of Birth</label>
                                    <p class="fs-6 text-dark">
                                        {{ \Carbon\Carbon::parse(Auth::user()->tanggal_lahir)->format('F d, Y') }}
                                    </p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted mb-1">Account Status</label>
                                    <p class="fs-6">
                                        <span class="badge bg-success">Verified</span>
                                        <small class="text-muted ms-2">Active Student</small>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Stats -->
                <div class="col-lg-4">
                    

     <!-- Simple Stats -->
<div class="academic-card p-4 mb-4">
    <h5 class="fw-bold text-dark mb-3">Student Info</h5>
    <div class="row">
        <div class="col-12 mb-2">
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Member Since</span>
                <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse(Auth::user()->created_at)->format('M Y') }}</span>
            </div>
        </div>
        <div class="col-12 mb-2">
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Status</span>
                <span class="badge bg-success">Active</span>
            </div>
        </div>
        <div class="col-12">
            <div class="d-flex justify-content-between py-2">
                <span class="text-muted">Profile</span>
                <span class="fw-bold text-dark">Complete</span>
            </div>
        </div>
    </div>
</div>

<!-- Profile Menu -->
<div class="academic-card p-4">
    <h4 class="fw-bold text-dark mb-3 text-center">Profile Menu</h4>
    <div class="d-grid gap-2">
        <a href="{{ url('/') }}" class="btn btn-outline-university">
            <i class="fas fa-home me-2"></i>Back to Home
        </a>
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-university">
            <i class="fas fa-edit me-2"></i>Edit Profile
        </a>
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