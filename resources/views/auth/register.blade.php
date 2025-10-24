<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - University Profile Dashboard</title>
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
        
        .profile-preview {
            width: 120px;
            height: 120px;
            border-radius: 8px;
            object-fit: cover;
            border: 3px solid #e2e8f0;
        }
        
        .file-upload-container {
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .file-upload-container:hover {
            border-color: var(--university-navy);
            background: #f8fafc;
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
                <a href="{{ route('login') }}" class="nav-link text-white opacity-75">Student Login</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Page Header -->
                    <div class="text-center mb-5">
                        <h1 class="display-5 fw-bold mb-3">Student Registration</h1>
                        <p class="lead opacity-75">Create your academic profile with photo</p>
                    </div>

                    <div class="row">
                        <!-- Left Column - Form -->
                        <div class="col-lg-8">
                            <div class="academic-card p-4 p-md-5 h-100">
                                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                                    @csrf

                                    <!-- Profile Photo Upload -->
                                    <div class="mb-4">
                                        <label class="form-label">Profile Photo (Optional)</label>
                                        <div class="file-upload-container" onclick="document.getElementById('profile_photo').click()">
                                            <div id="upload-placeholder">
                                                <i class="fas fa-cloud-upload-alt fs-1 text-muted mb-3"></i>
                                                <p class="text-muted mb-1">Click to upload profile photo</p>
                                                <small class="text-muted">JPEG, PNG, JPG, GIF (Max 2MB)</small>
                                            </div>
                                            <div id="image-preview" class="d-none">
                                                <img id="preview-img" class="profile-preview" src="" alt="Preview">
                                                <p class="mt-2 text-success mb-0">
                                                    <i class="fas fa-check me-1"></i>Photo selected
                                                </p>
                                            </div>
                                        </div>
                                        <input id="profile_photo" type="file" name="profile_photo" 
                                               class="d-none" accept="image/*" onchange="previewImage(this)">
                                        @error('profile_photo')
                                            <div class="text-danger mt-2 small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label for="name" class="form-label">Full Name</label>
                                            <input id="name" class="form-control" type="text" name="name" 
                                                   value="{{ old('name') }}" required autofocus autocomplete="name"
                                                   placeholder="Enter your full name">
                                            @error('name')
                                                <div class="text-danger mt-1 small">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label for="nim" class="form-label">Student ID (NIM)</label>
                                            <input id="nim" class="form-control" type="text" name="nim" 
                                                   value="{{ old('nim') }}" required autocomplete="nim"
                                                   placeholder="Enter your NIM">
                                            @error('nim')
                                                <div class="text-danger mt-1 small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label for="tempat_lahir" class="form-label">Place of Birth</label>
                                            <input id="tempat_lahir" class="form-control" type="text" name="tempat_lahir" 
                                                   value="{{ old('tempat_lahir') }}" required
                                                   placeholder="City of birth">
                                            @error('tempat_lahir')
                                                <div class="text-danger mt-1 small">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label for="tanggal_lahir" class="form-label">Date of Birth</label>
                                            <input id="tanggal_lahir" class="form-control" type="date" name="tanggal_lahir" 
                                                   value="{{ old('tanggal_lahir') }}" required>
                                            @error('tanggal_lahir')
                                                <div class="text-danger mt-1 small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="email" class="form-label">University Email</label>
                                        <input id="email" class="form-control" type="email" name="email" 
                                               value="{{ old('email') }}" required autocomplete="username"
                                               placeholder="your.email@university.edu">
                                        @error('email')
                                            <div class="text-danger mt-1 small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label for="password" class="form-label">Password</label>
                                            <input id="password" class="form-control" type="password" name="password" 
                                                   required autocomplete="new-password" placeholder="Create password">
                                            @error('password')
                                                <div class="text-danger mt-1 small">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                                            <input id="password_confirmation" class="form-control" type="password" 
                                                   name="password_confirmation" required autocomplete="new-password" 
                                                   placeholder="Confirm password">
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                                        <a href="{{ route('login') }}" class="text-decoration-none text-university fw-semibold">
                                            Already have an account? Sign in
                                        </a>
                                        <button type="submit" class="btn btn-university">
                                            <i class="fas fa-user-plus me-2"></i>Create Student Account
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Right Column - Features -->
                        <div class="col-lg-4">
                            <div class="academic-card p-4 h-100">
                                <h4 class="fw-bold text-dark mb-4">Why Register?</h4>
                                
                                <div class="mb-4">
                                    <div class="d-flex align-items-start mb-3">
                                        <i class="fas fa-id-card text-emerald mt-1 me-3 fs-5"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">Complete Profile</h6>
                                            <p class="text-muted small mb-0">With photo and personal information</p>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex align-items-start mb-3">
                                        <i class="fas fa-shield-alt text-emerald mt-1 me-3 fs-5"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">Secure Access</h6>
                                            <p class="text-muted small mb-0">Protected university portal</p>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex align-items-start mb-3">
                                        <i class="fas fa-image text-emerald mt-1 me-3 fs-5"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">Photo Profile</h6>
                                            <p class="text-muted small mb-0">Personalized account with photo</p>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-clock text-emerald mt-1 me-3 fs-5"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">24/7 Access</h6>
                                            <p class="text-muted small mb-0">Available anytime</p>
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

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview-img');
            const placeholder = document.getElementById('upload-placeholder');
            const previewContainer = document.getElementById('image-preview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    placeholder.classList.add('d-none');
                    previewContainer.classList.remove('d-none');
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = '';
                previewContainer.classList.add('d-none');
                placeholder.classList.remove('d-none');
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>