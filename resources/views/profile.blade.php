@extends('layouts.app')

@section('title', 'Profile - Byway')

@push('styles')
    @vite(['resources/css/profile-style.css'])
@endpush

@section('content')
<div class="profile-page">
    <div class="container-fluid">
        <div class="row">
            <!-- Left Sidebar -->
            <div class="col-lg-3 col-md-4">
                <div class="profile-sidebar">
                    <!-- Profile Card -->
                    <div class="profile-card">
                        <div class="profile-image-container">
                            @if(Auth::user()->profile_image && file_exists(public_path('storage/' . Auth::user()->profile_image)))
                                <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="Profile Image" class="profile-image">
                            @else
                                <div class="profile-image-fallback">
                                    {{ strtoupper(substr(Auth::user()->firstName ?? Auth::user()->name ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <h4 class="profile-name">{{ Auth::user()->firstName ?? Auth::user()->name ?? 'User' }} {{ Auth::user()->lastName ?? '' }}</h4>
                        <button class="btn btn-share-profile">
                            <i class="fas fa-share-alt me-2"></i>
                            Share Profile
                        </button>
                    </div>

                    <!-- Navigation Menu -->
                    <div class="profile-navigation">
                        <ul class="nav-list">
                            <li class="nav-item active">
                                <a href="#" class="nav-link">
                                    <i class="fas fa-user me-2"></i>
                                    Profile
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="fas fa-book me-2"></i>
                                    My Courses
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="fas fa-chalkboard-teacher me-2"></i>
                                    Teachers
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="fas fa-envelope me-2"></i>
                                    Message
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="fas fa-star me-2"></i>
                                    My Reviews
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9 col-md-8">
                <div class="profile-content">
                    <!-- Profile Information Card -->
                    <div class="profile-card-main">
                        <h5 class="card-title">Profile Information</h5>
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="profile-form">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstName" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="firstName" name="firstName" value="{{ old('firstName', Auth::user()->firstName ?? '') }}" placeholder="Label">
                                    @error('firstName')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="lastName" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="lastName" name="lastName" value="{{ old('lastName', Auth::user()->lastName ?? '') }}" placeholder="Label">
                                    @error('lastName')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="headline" class="form-label">Headline</label>
                                <input type="text" class="form-control" id="headline" name="headline" value="{{ old('headline', Auth::user()->headline ?? '') }}" placeholder="Label">
                                @error('headline')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Label">{{ old('description', Auth::user()->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="language" class="form-label">Language</label>
                                <select class="form-select" id="language" name="language">
                                    <option value="">Label</option>
                                    <option value="en" {{ old('language', Auth::user()->language ?? '') == 'en' ? 'selected' : '' }}>English</option>
                                    <option value="es" {{ old('language', Auth::user()->language ?? '') == 'es' ? 'selected' : '' }}>Spanish</option>
                                    <option value="fr" {{ old('language', Auth::user()->language ?? '') == 'fr' ? 'selected' : '' }}>French</option>
                                    <option value="de" {{ old('language', Auth::user()->language ?? '') == 'de' ? 'selected' : '' }}>German</option>
                                </select>
                                @error('language')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Image Preview Card -->
                            <div class="mb-4">
                                <h6 class="mb-3">Image Preview</h6>
                                <div class="image-preview-container">
                                    <div class="image-preview" id="imagePreview">
                                        @if(Auth::user()->profile_image && file_exists(public_path('storage/' . Auth::user()->profile_image)))
                                            <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="Profile Image" id="previewImg">
                                        @else
                                            <div class="preview-placeholder">
                                                <i class="fas fa-user"></i>
                                                <span>Profile Image</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Add/Change Image -->
                            <div class="mb-4">
                                <h6 class="mb-3">Add/Change Image</h6>
                                <div class="image-upload-section">
                                    <div class="mb-3">
                                        <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                                        @error('profile_image')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3" id="previewActions" style="display: none;">
                                        <button type="button" class="btn btn-sm btn-outline-danger" id="removePreview">
                                            <i class="fas fa-times me-1"></i>Remove Preview
                                        </button>
                                    </div>
                                    @if(Auth::user()->profile_image)
                                        <div class="mb-3">
                                            <button type="button" class="btn btn-danger" onclick="deleteImage()">
                                                <i class="fas fa-trash me-1"></i>Delete Image
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Links Section -->
                            <div class="mb-4">
                                <h6 class="mb-3">Links</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="website" class="form-label">Website</label>
                                        <input type="url" class="form-control" id="website" name="website" value="{{ old('website', Auth::user()->website ?? '') }}" placeholder="Label">
                                        @error('website')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="twitter" class="form-label">X (Formerly Twitter)</label>
                                        <input type="url" class="form-control" id="twitter" name="twitter" value="{{ old('twitter', Auth::user()->twitter ?? '') }}" placeholder="Label">
                                        @error('twitter')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="linkedin" class="form-label">LinkedIn</label>
                                        <input type="url" class="form-control" id="linkedin" name="linkedin" value="{{ old('linkedin', Auth::user()->linkedin ?? '') }}" placeholder="Label">
                                        @error('linkedin')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="youtube" class="form-label">Youtube</label>
                                        <input type="url" class="form-control" id="youtube" name="youtube" value="{{ old('youtube', Auth::user()->youtube ?? '') }}" placeholder="Label">
                                        @error('youtube')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="facebook" class="form-label">Facebook</label>
                                    <input type="url" class="form-control" id="facebook" name="facebook" value="{{ old('facebook', Auth::user()->facebook ?? '') }}" placeholder="Label">
                                    @error('facebook')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="button-group">
                                <button type="submit" class="btn btn-primary">Save Profile</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        // Image preview functionality
        $('#profile_image').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#imagePreview').html(`
                        <img src="${e.target.result}" alt="Profile Image Preview">
                    `);
                    
                    // Show remove preview button
                    $('#previewActions').show();
                };
                reader.readAsDataURL(file);
            }
        });

        // Remove preview functionality
        $('#removePreview').on('click', function() {
            // Reset to original state
            if ($('#imagePreview img').length > 0) {
                // If there was an original image, show it
                @if(Auth::user()->profile_image && file_exists(public_path('storage/' . Auth::user()->profile_image)))
                    $('#imagePreview').html(`
                        <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="Profile Image">
                    `);
                @else
                    $('#imagePreview').html(`
                        <div class="preview-placeholder">
                            <i class="fas fa-user"></i>
                            <span>Profile Image</span>
                        </div>
                    `);
                @endif
            }
            
            // Clear file input
            $('#profile_image').val('');
            
            // Hide remove preview button
            $('#previewActions').hide();
            
            // Show success message
            showAlert('Preview removed', 'success');
        });

        // Delete image functionality
        window.deleteImage = function() {
            if (confirm('Are you sure you want to delete your profile image?')) {
                $.ajax({
                    url: '{{ route("profile.image.delete") }}',
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Content-Type': 'application/json',
                    },
                    success: function(data) {
                        if (data.success) {
                            // Remove image preview and show placeholder
                            $('#imagePreview').html(`
                                <div class="preview-placeholder">
                                    <i class="fas fa-mountain"></i>
                                    <i class="fas fa-sun"></i>
                                </div>
                            `);
                            
                            // Hide delete button
                            $('.btn-danger').hide();
                            
                            // Clear file input
                            $('#profile_image').val('');
                            
                            // Show success message
                            showAlert('Profile image deleted successfully!', 'success');
                        } else {
                            showAlert('Error deleting image', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        showAlert('Error deleting image', 'error');
                    }
                });
            }
        };

        // Helper function to show alerts
        function showAlert(message, type) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const alertHtml = `
                <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            // Remove existing alerts
            $('.alert').remove();
            
            // Add new alert at the top of the form
            $('.profile-form').prepend(alertHtml);
            
            // Auto-hide after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 5000);
        }
    });
</script>
@endpush
