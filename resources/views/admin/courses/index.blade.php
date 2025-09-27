@extends('adminlte::page')

@section('title', 'Courses Management')

@section('content_header')
    <h1>Courses Management</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Courses</h3>
                    <div class="card-tools">
                        <a href="{{ route('courses.create') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i> Add New Course
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Search and Filter Section -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="search">Search Courses</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="search-courses" 
                                       placeholder="Search by name, instructor...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="course-status">
                                    <option value="">All Status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="instructor">Instructor</label>
                                <select class="form-control" id="course-instructor">
                                    <option value="">All Instructors</option>
                                    @foreach($instructors as $instructor)
                                        <option value="{{ $instructor->id }}">{{ $instructor->firstName }} {{ $instructor->lastName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="category">Category</label>
                                <select class="form-control" id="course-category">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div id="loadingSpinner" class="text-center" style="display: none;">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Courses Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Course Name</th>
                                    <th>Category</th>
                                    <th>Instructor</th>
                                    <th>Price</th>
                                    <th>Rating</th>
                                    <th>Students</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="coursesTableBody">
                                @foreach($courses as $course)
                                    <tr>
                                        <td>{{ $course->id }}</td>
                                        <td>
                                            @if($course->image && file_exists(public_path('storage/' . $course->image)))
                                                <img src="{{ asset('storage/' . $course->image) }}" 
                                                     alt="{{ $course->name }}" 
                                                     class="img-thumbnail" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px; border-radius: 4px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $course->name }}</strong>
                                            @if($course->description)
                                                <br><small class="text-muted">{{ Str::limit($course->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($course->category)
                                                <span class="badge" style="background-color: {{ $course->category->color }}; color: white;">
                                                    {{ $course->category->name }}
                                                </span>
                                            @else
                                                <span class="text-muted">No Category</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($course->instructor)
                                                {{ $course->instructor->firstName }} {{ $course->instructor->lastName }}
                                            @else
                                                <span class="text-muted">No Instructor</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-success">${{ number_format($course->price, 2) }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="mr-1">{{ number_format($course->rating, 1) }}</span>
                                                <div class="text-warning">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="fas fa-star{{ $i <= $course->rating ? '' : '-o' }}"></i>
                                                    @endfor
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">{{ $course->number_of_users }}</span>
                                        </td>
                                        <td>
                                            @if($course->status == '1')
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $course->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('courses.edit',$course) }}" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" title="Delete" onclick="confirmDelete({{ $course->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $courses->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        .img-thumbnail {
            border-radius: 4px;
        }
        .badge {
            font-size: 0.8em;
        }
        .text-warning {
            font-size: 0.9em;
        }
        .btn-group .btn {
            margin-right: 2px;
        }
        .btn-group .btn:last-child {
            margin-right: 0;
        }
    </style>
@stop

@section('js')
    @vite('resources/js/admin.js')
    <script>
        // Course-specific JavaScript
        $(document).ready(function() {
            let searchTimeout;
            
            // Search functionality
            $('#search').on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    performSearch();
                }, 500);
            });
            
            // Filter functionality
            $('#status, #instructor').on('change', function() {
                performSearch();
            });
            
            // Pagination links
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');
                loadCourses(url);
            });
        });
        
        function performSearch() {
            var search = $('#search').val();
            var status = $('#status').val();
            var instructor = $('#instructor').val();
            
            var params = new URLSearchParams();
            if (search) params.append('search', search);
            if (status) params.append('status', status);
            if (instructor) params.append('instructor', instructor);
            
            var url = '{{ route("courses.index") }}' + (params.toString() ? '?' + params.toString() : '');
            loadCourses(url);
        }
        
        function loadCourses(url) {
            showLoading();
            
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    updateTable(response.courses);
                    updatePagination(response.pagination);
                    hideLoading();
                },
                error: function() {
                    showError('Error loading courses');
                    hideLoading();
                }
            });
        }
        
        function updateTable(courses) {
            var tbody = $('#coursesTableBody');
            tbody.empty();
            
            if (courses.data && courses.data.length > 0) {
                courses.data.forEach(function(course) {
                    var row = createCourseRow(course);
                    tbody.append(row);
                });
            } else {
                tbody.append('<tr><td colspan="10" class="text-center">No courses found</td></tr>');
            }
        }
        
        function createCourseRow(course) {
            var imageHtml = '';
            if (course.image) {
                imageHtml = '<img src="/storage/' + course.image + '" alt="' + course.name + '" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">';
            } else {
                imageHtml = '<div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border-radius: 4px;"><i class="fas fa-image text-muted"></i></div>';
            }
            
            var instructorName = course.instructor ? course.instructor.firstName + ' ' + course.instructor.lastName : 'No Instructor';
            var statusBadge = course.status == '1' ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-secondary">Inactive</span>';
            
            var starsHtml = '';
            for (var i = 1; i <= 5; i++) {
                starsHtml += '<i class="fas fa-star' + (i <= course.rating ? '' : '-o') + '"></i>';
            }
            
            return '<tr>' +
                '<td>' + course.id + '</td>' +
                '<td>' + imageHtml + '</td>' +
                '<td><strong>' + course.name + '</strong>' + 
                    (course.description ? '<br><small class="text-muted">' + course.description.substring(0, 50) + '...</small>' : '') + 
                '</td>' +
                '<td>' + instructorName + '</td>' +
                '<td><span class="badge badge-success">$' + parseFloat(course.price).toFixed(2) + '</span></td>' +
                '<td><div class="d-flex align-items-center"><span class="mr-1">' + parseFloat(course.rating).toFixed(1) + '</span><div class="text-warning">' + starsHtml + '</div></div></td>' +
                '<td><span class="badge badge-info">' + course.number_of_users + '</span></td>' +
                '<td>' + statusBadge + '</td>' +
                '<td>' + new Date(course.created_at).toLocaleDateString() + '</td>' +
                '<td>' +
                    '<div class="btn-group" role="group">' +
                        '<a href="/admin/courses/' + course.id + '/edit" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>' +
                        '<button type="button" class="btn btn-sm btn-danger" title="Delete" onclick="confirmDelete(' + course.id + ')"><i class="fas fa-trash"></i></button>' +
                    '</div>' +
                '</td>' +
            '</tr>';
        }
        
        function updatePagination(paginationHtml) {
            $('.pagination').parent().html(paginationHtml);
        }
        
        function showLoading() {
            $('#loadingSpinner').show();
        }
        
        function hideLoading() {
            $('#loadingSpinner').hide();
        }
        
        function showError(message) {
            alert(message);
        }
        
        function confirmDelete(courseId) {
            if (confirm('Are you sure you want to delete this course?')) {
                // Add delete functionality here
                console.log('Delete course:', courseId);
            }
        }
    </script>
@stop
