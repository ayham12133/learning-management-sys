@extends('layouts.app')

@section('title', 'Welcome to Byway')

@section('content')
<!-- Hero Section -->
    <section class="hero-section">
        <div class="container"> 
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Unlock Your Potential with Byway</h1>
                    <p class="hero-description">
                        Welcome to Byway, where learning knows no bounds. We believe that education is the key to personal and professional growth, and we're here to guide you on your journey to success.
                    </p>
                    <a href="#" class="cta-button">Start your instructor journey</a>
                </div>
                
                <div class="col-lg-6 position-relative">
                    <div class="d-flex justify-content-center align-items-center" style="min-height: 500px;">
                        <!-- Background Patterns -->
                        <div class="dotted-pattern-top-left"></div>
                        <div class="dotted-pattern-top-right"></div>
                        
                        <!-- Profile Images Container -->
                        <div class="position-relative" style="width: 350px; height: 350px;">
                            <!-- Top Left - Green Circle (Graduate) -->
                            <img src="{{ asset('images/green-circle.png') }}" alt="Graduate" class="profile-circle profile-green position-absolute" style="top: 90px; left: 30px; z-index: 3;">
                            
                            <!-- Top Right - Blue Circle (Student) -->
                            <img src="{{ asset('images/blue-circle.png') }}" alt="Student" class="profile-circle profile-blue position-absolute" style="top: 0px; right: 0; z-index: 2;">
                            
                            <!-- Bottom Right - Yellow Circle (Learner) -->
                            <img src="{{ asset('images/yellow-circle.png') }}" alt="Learner" class="profile-circle profile-yellow position-absolute" style="bottom: 10px; right: 0; z-index: 1;">
                            
                        </div>
                        
                        <!-- Community Card -->
                        <div class="community-card" style="position: absolute; bottom: 20px; left: 185px; z-index: 5;">
                            <div class="community-avatars">
                                <img src="{{ asset('images/blue-circle.png') }}" alt="Student 1" class="community-avatar">
                                <img src="{{ asset('images/green-circle.png') }}" alt="Student 2" class="community-avatar">
                                <img src="{{ asset('images/yellow-circle.png') }}" alt="Student 3" class="community-avatar">
                                <img src="{{ asset('images/blue-circle.png') }}" alt="Student 4" class="community-avatar">
                                <img src="{{ asset('images/green-circle.png') }}" alt="Student 5" class="community-avatar">
                            </div>
                            <p class="mb-0 fw-medium">Join our community of 1200+ Students</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="stat-item">
                        <div class="stat-number">250+</div>
                        <div class="stat-text">Courses by our best mentors</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="stat-item">
                        <div class="stat-number">1000+</div>
                        <div class="stat-text">Courses by our best mentors</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="stat-item">
                        <div class="stat-number">15+</div>
                        <div class="stat-text">Courses by our best mentors</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <div class="stat-number">2400+</div>
                        <div class="stat-text">Courses by our best mentors</div>
                    </div>
                </div>
                </div>
        </div>
    </section>

    <!-- Top Categories Section -->
    <section class="categories-section py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title">Top Categories</h2>
                <a href="#" class="see-all-link">See All</a>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-telescope"></i>
                        </div>
                        <h5 class="category-name">Astrology</h5>
                        <p class="category-count">11 Courses</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-code"></i>
                        </div>
                        <h5 class="category-name">Development</h5>
                        <p class="category-count">12 Courses</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <h5 class="category-name">Marketing</h5>
                        <p class="category-count">12 Courses</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-atom"></i>
                        </div>
                        <h5 class="category-name">Physics</h5>
                        <p class="category-count">14 Courses</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Top Courses Section -->
    <section class="courses-section py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title">Top Courses</h2>
                <a href="#" class="see-all-link">See All</a>
            </div>
            <div class="row">
                @forelse($topCourses as $course)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="course-card">
                            <div class="course-image">
                                @if($course->image && file_exists(public_path('storage/' . $course->image)))
                                    <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}" class="img-fluid">
                                @else
                                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=300&h=200&fit=crop" alt="{{ $course->name }}" class="img-fluid">
                                @endif
                            </div>
                            <div class="course-content">
                                <h5 class="course-title">{{ $course->name }}</h5>
                                <p class="instructor-name">
                                    By {{ $course->instructor ? $course->instructor->firstName . ' ' . $course->instructor->lastName : 'Unknown Instructor' }}
                                </p>
                                <div class="rating">
                                    <div class="stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star{{ $i <= $course->rating ? '' : '-o' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="rating-count">({{ $course->number_of_users }} Students)</span>
                                </div>
                                @if($course->description)
                                    <p class="course-details">{{ Str::limit($course->description, 50) }}</p>
                                @endif
                                <div class="course-price">${{ number_format($course->price, 2) }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <h4>No courses available yet</h4>
                            <p class="text-muted">Check back soon for amazing courses!</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Top Instructors Section -->
    <section class="instructors-section py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title">Top Instructors</h2>
                <a href="#" class="see-all-link">See All</a>
            </div>
            <div class="row">
                @forelse($instructors as $instructor)
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                        <div class="instructor-card">
                            <div class="instructor-profile-image">
                                @if($instructor->profile_image && file_exists(public_path('storage/' . $instructor->profile_image)))
                                    <img src="{{ asset('storage/' . $instructor->profile_image) }}" alt="{{ $instructor->firstName }} {{ $instructor->lastName }}" class="img-fluid">
                                @else
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop&crop=face" alt="{{ $instructor->firstName }} {{ $instructor->lastName }}" class="img-fluid">
                                @endif
                            </div>
                            <div class="instructor-content">
                                <h5 class="instructor-name">{{ $instructor->firstName }} {{ $instructor->lastName }}</h5>
                                <p class="instructor-title">
                                    @if($instructor->headline)
                                        {{ $instructor->headline }}
                                    @else
                                        Professional Instructor
                                    @endif
                                </p>
                                <div class="instructor-rating">
                                    <i class="fas fa-star"></i>
                                    <span class="rating-value">4.9</span>
                                    <span class="student-count">{{ $instructor->courses_count }} Courses</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <h4>No instructors available yet</h4>
                            <p class="text-muted">Check back soon for amazing instructors!</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h2 class="testimonials-title">What Our Customer<br>Say About Us</h2>
                <div class="testimonials-navigation">
                    <button class="nav-btn nav-btn-prev">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="nav-btn nav-btn-next">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <div class="quote-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p class="testimonial-text">
                            Byway's tech courses are top-notch! As someone who's always looking to stay ahead in the rapidly evolving tech world, I appreciate the up-to-date content and engaging multimedia.
                        </p>
                        <div class="customer-profile">
                            <div class="customer-image">
                                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=60&h=60&fit=crop&crop=face" alt="Customer" class="img-fluid">
                            </div>
                            <div class="customer-info">
                                <h6 class="customer-name">Jane Doe</h6>
                                <p class="customer-title">Designer</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <div class="quote-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p class="testimonial-text">
                            Byway's tech courses are top-notch! As someone who's always looking to stay ahead in the rapidly evolving tech world, I appreciate the up-to-date content and engaging multimedia.
                        </p>
                        <div class="customer-profile">
                            <div class="customer-image">
                                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=60&h=60&fit=crop&crop=face" alt="Customer" class="img-fluid">
                            </div>
                            <div class="customer-info">
                                <h6 class="customer-name">Jane Doe</h6>
                                <p class="customer-title">Designer</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <div class="quote-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p class="testimonial-text">
                            Byway's tech courses are top-notch! As someone who's always looking to stay ahead in the rapidly evolving tech world, I appreciate the up-to-date content and engaging multimedia.
                        </p>
                        <div class="customer-profile">
                            <div class="customer-image">
                                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=60&h=60&fit=crop&crop=face" alt="Customer" class="img-fluid">
                            </div>
                            <div class="customer-info">
                                <h6 class="customer-name">Jane Doe</h6>
                                <p class="customer-title">Designer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Become an Instructor Section -->
    <section class="instructor-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="instructor-image-container">
                        <img src="{{ asset('images/become-an-instructor.png') }}" alt="Become an Instructor" class="img-fluid instructor-image">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="instructor-content">
                        <h2 class="instructor-title">Become an Instructor</h2>
                        <p class="instructor-description">
                            Instructors from around the world teach millions of students on Byway. We provide the tools and skills to teach what you love.
                        </p>
                        <button class="cta-button">
                            Start Your Instructor Journey
                            <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Transform Your Life Section -->
    <section class="transform-section py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="transform-content">
                        <h2 class="transform-title">Transform your life through education</h2>
                        <p class="transform-description">
                            Learners around the world are launching new careers, advancing in their fields, and enriching their lives.
                        </p>
                        <button class="cta-button">
                            Checkout Courses
                            <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="transform-image-container">
                        <img src="{{ asset('images/transform-your-life.png') }}" alt="Transform your life through education" class="img-fluid transform-image">
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
