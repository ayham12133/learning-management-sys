@extends('layouts.app')

@section('title', 'Create Your Account - Byway')

@section('content')
    <div class="register-page">
        <div class="container-fluid">
            <div class="row min-vh-100">
                <!-- Left Section - Image -->
                <div class="col-lg-5 register-image-section">
                    <div class="register-image-container">
                        <img src="{{ asset('images/register-img.png') }}" alt="Register" class="register-image">
                    </div>
                </div>

                <!-- Right Section - Form -->
                <div class="col-lg-7 register-form-section">
                    <div class="register-form-container">
                        <div class="register-form-wrapper">
                            <h1 class="register-title">Create Your Account</h1>

                            <form method="POST" action="{{ route('register') }}" class="register-form">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="firstName" class="form-label">First Name</label>
                                        <input type="text" class="form-control name-input" value="{{ old('firstName') }}" id="firstName" name="firstName" required>

                                        @error('firstName')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="lastName" class="form-label">Last Name</label>
                                        <input type="text" class="form-control name-input" value="{{ old('lastName') }}" id="lastName" name="lastName" required>
                                        @error('lastName')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" value="{{ old('username') }}" name="username" required>
                                    @error('username')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email ID</label>
                                    <input type="email" class="form-control" id="email" value="{{ old('email') }}" name="email" required>
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label">Enter Password</label>
                                        <input type="password" class="form-control password-input" id="password" name="password" required>

                                        @error('password')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control password-input" id="confirmPassword" name="password_confirmation" required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-create-account">
                                    Create Account <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </form>

                            <div class="social-signup">
                                <div class="divider">
                                    <span>Sign up with</span>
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
            </div>
        </div>
    </div>
@endsection
