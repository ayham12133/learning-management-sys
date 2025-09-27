@extends('layouts.app')

@section('title', 'Sign in to your account - Byway')

@section('content')
<div class="login-page">
    <div class="container-fluid">
        <div class="row min-vh-100">
            <!-- Left Section - Form -->
            <div class="col-lg-5 login-form-section">
                <div class="login-form-container">
                    <div class="login-form-wrapper">
                        <h1 class="login-title">Sign in to your account</h1>
                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" class="login-form">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Username or Email ID" required>
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" required>
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <button type="submit" class="btn btn-sign-in">
                                Sign In <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </form>
                        
                        <div class="social-signin">
                            <div class="divider">
                                <span>Sign in with</span>
                            </div>
                            
                            <div class="social-buttons">
                                <button class="btn btn-social btn-facebook">
                                    <i class="fab fa-facebook-f"></i>
                                    Facebook
                                </button>
                                <button class="btn btn-social btn-google">
                                    <i class="fab fa-google"></i>
                                    Google
                                </button>
                                <button class="btn btn-social btn-microsoft">
                                    <i class="fab fa-microsoft"></i>
                                    Microsoft
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Section - Image -->
            <div class="col-lg-7 login-image-section">
                <div class="login-image-container">
                    <img src="{{ asset('images/login-image.png') }}" alt="Login Background" class="login-image">
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
