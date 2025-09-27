<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Byway'))</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite CSS -->
    @vite(['resources/css/main-style.css'])

    @stack('styles')
</head>

<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('welcome') }}">
                <img src="{{ asset('images/navbar-logo.png') }}" alt="Byway Logo" class="navbar-logo">
                <span class="navbar-brand-text">Byway</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Categories</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center">
                    <div class="position-relative me-3">
                        <input type="text" class="search-bar" placeholder="Search courses">
                        <i class="fas fa-search position-absolute"
                            style="right: 16px; top: 50%; transform: translateY(-50%); color: #9ca3af;"></i>
                    </div>

                    <a href="#" class="btn btn-link text-decoration-none me-3">Teach on Byway</a>
                    @auth
                        <a href="#" class="btn btn-link text-decoration-none me-3">
                            <i class="far fa-heart"></i>
                        </a>
                    @endauth
                    <a href="#" class="btn btn-link text-decoration-none me-3">
                        <i class="fas fa-shopping-cart"></i>
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-custom me-2">Log In</a>
                        <a href="{{ route('register') }}" class="btn btn-primary-custom">Sign Up</a>
                    @endguest

                    @auth

                        <a href="#" class="btn btn-link text-decoration-none me-3">
                            <i class="far fa-bell"></i>
                        </a>
                        <div class="user-avatar me-3 dropdown">
                            <div class="avatar-circle" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ strtoupper(substr(Auth::user()->firstName ?? (Auth::user()->name ?? 'U'), 0, 1)) }}
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile') }}">
                                        <i class="fas fa-user me-2"></i>
                                        Profile
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth

                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-brand">
                        <div class="footer-logo">
                            <img src="{{ asset('images/logo.png') }}" alt="Byway Logo" class="logo-img">
                        </div>
                        <p class="footer-description">
                            Empowering learners through accessible and engaging online education.
                        </p>
                        <p class="footer-description">
                            Byway is a leading online learning platform dedicated to providing high-quality, flexible,
                            and affordable educational experiences.
                        </p>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h6 class="footer-title">Get Help</h6>
                        <ul class="footer-list">
                            <li><a href="#" class="footer-link">Contact Us</a></li>
                            <li><a href="#" class="footer-link">Latest Articles</a></li>
                            <li><a href="#" class="footer-link">FAQ</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h6 class="footer-title">Programs</h6>
                        <ul class="footer-list">
                            <li><a href="#" class="footer-link">Art & Design</a></li>
                            <li><a href="#" class="footer-link">Business</a></li>
                            <li><a href="#" class="footer-link">IT & Software</a></li>
                            <li><a href="#" class="footer-link">Languages</a></li>
                            <li><a href="#" class="footer-link">Programming</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="footer-contact">
                        <h6 class="footer-title">Contact Us</h6>
                        <div class="contact-info">
                            <p class="contact-item">
                                <span class="contact-label">Address:</span> 123 Main Street, Anytown, CA 12345
                            </p>
                            <p class="contact-item">
                                <span class="contact-label">Tel:</span> +(123) 456-7890
                            </p>
                            <p class="contact-item">
                                <span class="contact-label">Mail:</span> bywayedu@webkul.in
                            </p>
                        </div>
                        <div class="social-links">
                            <a href="#" class="social-link facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-link github">
                                <i class="fab fa-github"></i>
                            </a>
                            <a href="#" class="social-link google">
                                <i class="fab fa-google"></i>
                            </a>
                            <a href="#" class="social-link twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="social-link microsoft">
                                <i class="fab fa-microsoft"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>
