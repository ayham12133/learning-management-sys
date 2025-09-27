@extends('layouts.app')

@section('title', 'Design Courses - Byway')

@section('content')
<div class="courses-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="page-title">Design Courses</h1>
                    <p class="page-subtitle">All Development Courses</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="row">
            <!-- Left Sidebar - Filters -->
            <div class="col-lg-3 col-md-4">
                <div class="filters-sidebar">
                    <!-- Filter Button -->
                    <button class="filter-toggle-btn d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#filtersCollapse">
                        <i class="fas fa-bars"></i>
                        Filter
                    </button>

                    <div class="collapse d-lg-block" id="filtersCollapse">
                        <div class="filters-card">
                            <!-- Rating Filter -->
                            <div class="filter-section">
                                <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#ratingCollapse">
                                    <h6>Rating</h6>
                                    <i class="fas fa-chevron-up"></i>
                                </div>
                                <div class="collapse show" id="ratingCollapse">
                                    <div class="filter-content">
                                        @for($i = 5; $i >= 1; $i--)
                                            <div class="filter-item">
                                                <label class="filter-checkbox">
                                                    <input type="checkbox" name="rating" value="{{ $i }}" {{ request('rating') == $i ? 'checked' : '' }}>
                                                    <span class="checkmark"></span>
                                                    <div class="stars">
                                                        @for($j = 1; $j <= 5; $j++)
                                                            <i class="fas fa-star{{ $j <= $i ? '' : '-o' }}"></i>
                                                        @endfor
                                                    </div>
                                                </label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>

                            <!-- Number of Chapters Filter -->
                            <div class="filter-section">
                                <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#chaptersCollapse">
                                    <h6>Number of Chapters</h6>
                                    <i class="fas fa-chevron-up"></i>
                                </div>
                                <div class="collapse show" id="chaptersCollapse">
                                    <div class="filter-content">
                                        <div class="filter-item">
                                            <label class="filter-checkbox">
                                                <input type="checkbox" name="chapters" value="1-10">
                                                <span class="checkmark"></span>
                                                1-10
                                            </label>
                                        </div>
                                        <div class="filter-item">
                                            <label class="filter-checkbox">
                                                <input type="checkbox" name="chapters" value="10-15">
                                                <span class="checkmark"></span>
                                                10-15
                                            </label>
                                        </div>
                                        <div class="filter-item">
                                            <label class="filter-checkbox">
                                                <input type="checkbox" name="chapters" value="15-20" checked>
                                                <span class="checkmark"></span>
                                                15-20
                                            </label>
                                        </div>
                                        <div class="filter-item">
                                            <label class="filter-checkbox">
                                                <input type="checkbox" name="chapters" value="20-25">
                                                <span class="checkmark"></span>
                                                20-25
                                            </label>
                                        </div>
                                        <a href="#" class="see-more-link">
                                            See More <i class="fas fa-chevron-down"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Price Filter -->
                            <div class="filter-section">
                                <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#priceCollapse">
                                    <h6>Price</h6>
                                    <i class="fas fa-chevron-up"></i>
                                </div>
                                <div class="collapse show" id="priceCollapse">
                                    <div class="filter-content">
                                        <div class="price-range">
                                            <div class="row">
                                                <div class="col-6">
                                                    <input type="number" class="form-control" placeholder="Min" name="price_min" value="{{ request('price_min') }}">
                                                </div>
                                                <div class="col-6">
                                                    <input type="number" class="form-control" placeholder="Max" name="price_max" value="{{ request('price_max') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Category Filter -->
                            <div class="filter-section">
                                <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#categoryCollapse">
                                    <h6>Category</h6>
                                    <i class="fas fa-chevron-up"></i>
                                </div>
                                <div class="collapse show" id="categoryCollapse">
                                    <div class="filter-content">
                                        @foreach($categories as $category)
                                            <div class="filter-item">
                                                <label class="filter-checkbox">
                                                    <input type="checkbox" name="category" value="{{ $category->id }}" {{ request('category') == $category->id ? 'checked' : '' }}>
                                                    <span class="checkmark"></span>
                                                    {{ $category->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Course Listing -->
            <div class="col-lg-9 col-md-8">
                <div class="courses-content">
                    <!-- Sort Options -->
                    <div class="courses-header">
                        <div class="sort-section">
                            <label for="sortSelect">Sort By:</label>
                            <select class="form-select" id="sortSelect" name="sort">
                                <option value="relevance" {{ request('sort') == 'relevance' ? 'selected' : '' }}>Relevance</option>
                                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Rating</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                            </select>
                        </div>
                    </div>

                    <!-- Courses Grid -->
                    <div class="courses-grid">
                        @forelse($courses as $course)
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
                                    <p class="instructor-name">By {{ $course->instructor ? $course->instructor->firstName . ' ' . $course->instructor->lastName : 'Unknown Instructor' }}</p>
                                    <div class="rating">
                                        <div class="stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star{{ $i <= $course->rating ? '' : '-o' }}"></i>
                                            @endfor
                                        </div>
                                        <span class="rating-count">({{ $course->number_of_users }} Ratings)</span>
                                    </div>
                                    <p class="course-details">22 Total Hours. 155 Lectures. Beginner</p>
                                    <div class="course-price">${{ number_format($course->price, 1) }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <h4>No courses found</h4>
                                    <p class="text-muted">Try adjusting your filters or search terms.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-wrapper">
                        {{ $courses->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Handle filter form submission
    $('.filter-checkbox input, .form-control, .form-select').on('change', function() {
        submitFilters();
    });
    
    function submitFilters() {
        const form = $('<form method="GET" action="{{ route("courses") }}"></form>');
        
        // Add search parameter if exists
        const urlParams = new URLSearchParams(window.location.search);
        const search = urlParams.get('search');
        if (search) {
            form.append(`<input type="hidden" name="search" value="${search}">`);
        }
        
        // Add checked filters
        $('.filter-checkbox input:checked').each(function() {
            form.append(`<input type="hidden" name="${this.name}" value="${this.value}">`);
        });
        
        // Add price range
        const priceMin = $('input[name="price_min"]').val();
        const priceMax = $('input[name="price_max"]').val();
        if (priceMin) form.append(`<input type="hidden" name="price_min" value="${priceMin}">`);
        if (priceMax) form.append(`<input type="hidden" name="price_max" value="${priceMax}">`);
        
        // Add sort
        const sort = $('#sortSelect').val();
        if (sort) form.append(`<input type="hidden" name="sort" value="${sort}">`);
        
        form.appendTo('body').submit();
    }
});
</script>
@endpush
