/**
 * Admin Panel JavaScript
 * Handles search, filter, and AJAX functionality for admin pages
 * 
 * @author Admin Panel
 * @version 1.0.0
 */

// Global variables
let searchTimeout;
let currentPage = 'users'; // Track current page type

$(document).ready(function() {
    initializePage();
    bindEvents();
});

/**
 * Initialize page based on current route
 */
function initializePage() {
    const currentPath = window.location.pathname;
    
    if (currentPath.includes('/users')) {
        currentPage = 'users';
        initializeUsersPage();
    } else if (currentPath.includes('/courses')) {
        currentPage = 'courses';
        initializeCoursesPage();
    }
}

/**
 * Initialize users page functionality
 */
function initializeUsersPage() {
    bindSearchEvents('#search', '#role');
    bindPaginationEvents();
}

/**
 * Initialize courses page functionality
 */
function initializeCoursesPage() {
    bindSearchEvents('#search-courses', '#course-status', '#course-instructor', '#course-category');
    bindPaginationEvents();
}

/**
 * Bind search and filter events
 */
function bindSearchEvents(searchSelector, ...filterSelectors) {
    // Search functionality with debouncing
    $(searchSelector).on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            performSearch();
        }, 500);
    });
    
    // Filter functionality
    filterSelectors.forEach(selector => {
        $(selector).on('change', function() {
            performSearch();
        });
    });
}

/**
 * Bind pagination events
 */
function bindPaginationEvents() {
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        loadData(url);
    });
}

/**
 * Bind all common events
 */
function bindEvents() {
    // Common events can be added here
}

/**
 * Perform search based on current page
 */
function performSearch() {
    const params = new URLSearchParams();
    
    if (currentPage === 'users') {
        const search = $('#search').val();
        const role = $('#role').val();
        
        if (search) params.append('search', search);
        if (role) params.append('role', role);
        
        const url = getUsersRoute() + (params.toString() ? '?' + params.toString() : '');
        loadData(url);
        
    } else if (currentPage === 'courses') {
        const search = $('#search-courses').val();
        const status = $('#course-status').val();
        const instructor = $('#course-instructor').val();
        const category = $('#course-category').val();
        
        if (search) params.append('search', search);
        if (status) params.append('status', status);
        if (instructor) params.append('instructor', instructor);
        if (category) params.append('category', category);
        
        const url = getCoursesRoute() + (params.toString() ? '?' + params.toString() : '');
        loadData(url);
    }
}

/**
 * Load data via AJAX
 */
function loadData(url) {
    showLoading();
    
    $.ajax({
        url: url,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (currentPage === 'users') {
                updateUsersTable(response);
            } else if (currentPage === 'courses') {
                updateCoursesTable(response);
            }
            updatePagination(response.pagination);
            hideLoading();
        },
        error: function(xhr, status, error) {
            console.error('Error loading data:', error);
            showError('Failed to load data. Please try again.');
            hideLoading();
        }
    });
}

// ==================== USERS FUNCTIONALITY ====================

/**
 * Update users table with new data
 */
function updateUsersTable(response) {
    const tbody = $('#usersTableBody');
    tbody.empty();
    
    if (response.users.data && response.users.data.length > 0) {
        response.users.data.forEach(function(user) {
            const row = createUserRow(user);
            tbody.append(row);
        });
        
        // Update total count
        $('.card-title').html(`All Users (${response.users.total} total)`);
    } else {
        tbody.append(`
            <tr>
                <td colspan="8" class="text-center py-4">
                    <div class="text-muted">
                        <i class="fas fa-users fa-3x mb-3"></i>
                        <h5>No users found</h5>
                        <p>Try adjusting your search criteria or add new users.</p>
                    </div>
                </td>
            </tr>
        `);
    }
}

/**
 * Create user table row
 */
function createUserRow(user) {
    const profileImageHtml = createUserProfileImage(user);
    const roleName = getUserRoleName(user.role);
    const badgeClass = getUserBadgeClass(user.role);
    const headline = user.headline ? `<br><small class="text-muted">${user.headline}</small>` : '';
    const createdDate = new Date(user.created_at).toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric', 
        year: 'numeric' 
    });
    
    return `
        <tr>
            <td>${user.id}</td>
            <td>
                <div class="d-flex align-items-center">
                    ${profileImageHtml}
                    <div>
                        <strong>${user.firstName} ${user.lastName}</strong>
                        ${headline}
                    </div>
                </div>
            </td>
            <td>${user.email}</td>
            <td>${user.username}</td>
            <td><span class="badge ${badgeClass}">${roleName}</span></td>
            <td>${createdDate}</td>
            <td>
                <div class="btn-group" role="group">
                    <a href="/admin/users/${user.id}/edit" class="btn btn-sm btn-warning" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" class="btn btn-sm btn-danger" title="Delete" onclick="confirmDeleteUser(${user.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `;
}

/**
 * Create user profile image HTML
 */
function createUserProfileImage(user) {
    if (user.profile_image && user.profile_image !== '') {
        return `<img src="/storage/${user.profile_image}" alt="${user.firstName} ${user.lastName}" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">`;
    } else {
        const initial = (user.firstName ? user.firstName.charAt(0).toUpperCase() : '') + 
                      (user.lastName ? user.lastName.charAt(0).toUpperCase() : '');
        return `<div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                    <span class="text-white fw-bold">${initial || 'U'}</span>
                </div>`;
    }
}

/**
 * Get user role name
 */
function getUserRoleName(role) {
    switch(parseInt(role)) {
        case 1: return 'Admin';
        case 2: return 'Instructor';
        default: return 'User';
    }
}

/**
 * Get user badge class
 */
function getUserBadgeClass(role) {
    switch(parseInt(role)) {
        case 1: return 'badge-danger';
        case 2: return 'badge-warning';
        default: return 'badge-info';
    }
}

// ==================== COURSES FUNCTIONALITY ====================

/**
 * Update courses table with new data
 */
function updateCoursesTable(response) {
    const tbody = $('#coursesTableBody');
    tbody.empty();
    
    if (response.courses.data && response.courses.data.length > 0) {
        response.courses.data.forEach(function(course) {
            const row = createCourseRow(course);
            tbody.append(row);
        });
        
        // Update total count
        $('.card-title').html(`All Courses (${response.courses.total} total)`);
    } else {
        tbody.append(`
            <tr>
                <td colspan="10" class="text-center py-4">
                    <div class="text-muted">
                        <i class="fas fa-graduation-cap fa-3x mb-3"></i>
                        <h5>No courses found</h5>
                        <p>Try adjusting your search criteria or add new courses.</p>
                    </div>
                </td>
            </tr>
        `);
    }
}

/**
 * Create course table row
 */
function createCourseRow(course) {
    const imageHtml = createCourseImage(course);
    const instructorName = course.instructor ? `${course.instructor.firstName} ${course.instructor.lastName}` : 'No Instructor';
    const categoryHtml = course.category ? `<span class="badge" style="background-color: ${course.category.color}; color: white;">${course.category.name}</span>` : '<span class="text-muted">No Category</span>';
    const statusBadge = course.status == '1' ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-secondary">Inactive</span>';
    const starsHtml = createStarsHtml(course.rating);
    const description = course.description ? `<br><small class="text-muted">${course.description.substring(0, 50)}...</small>` : '';
    const createdDate = new Date(course.created_at).toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric', 
        year: 'numeric' 
    });
    
    return `
        <tr>
            <td>${course.id}</td>
            <td>${imageHtml}</td>
            <td>
                <strong>${course.name}</strong>
                ${description}
            </td>
            <td>${categoryHtml}</td>
            <td>${instructorName}</td>
            <td><span class="badge badge-success">$${parseFloat(course.price).toFixed(2)}</span></td>
            <td>
                <div class="d-flex align-items-center">
                    <span class="mr-1">${parseFloat(course.rating).toFixed(1)}</span>
                    <div class="text-warning">${starsHtml}</div>
                </div>
            </td>
            <td><span class="badge badge-info">${course.number_of_users}</span></td>
            <td>${statusBadge}</td>
            <td>${createdDate}</td>
            <td>
                <div class="btn-group" role="group">
                    <a href="/admin/courses/${course.id}/edit" class="btn btn-sm btn-warning" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" class="btn btn-sm btn-danger" title="Delete" onclick="confirmDeleteCourse(${course.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `;
}

/**
 * Create course image HTML
 */
function createCourseImage(course) {
    if (course.image) {
        return `<img src="/storage/${course.image}" alt="${course.name}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">`;
    } else {
        return `<div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border-radius: 4px;"><i class="fas fa-image text-muted"></i></div>`;
    }
}

/**
 * Create stars HTML for rating
 */
function createStarsHtml(rating) {
    let starsHtml = '';
    for (let i = 1; i <= 5; i++) {
        starsHtml += `<i class="fas fa-star${i <= rating ? '' : '-o'}"></i>`;
    }
    return starsHtml;
}

// ==================== UTILITY FUNCTIONS ====================

/**
 * Update pagination
 */
function updatePagination(paginationHtml) {
    $('.pagination').parent().html(paginationHtml);
}

/**
 * Show loading spinner
 */
function showLoading() {
    $('#loadingSpinner').show();
}

/**
 * Hide loading spinner
 */
function hideLoading() {
    $('#loadingSpinner').hide();
}

/**
 * Show error message
 */
function showError(message) {
    // You can replace this with a better notification system
    alert(message);
}

/**
 * Get users route
 */
function getUsersRoute() {
    return '/admin/users';
}

/**
 * Get courses route
 */
function getCoursesRoute() {
    return '/admin/courses';
}

// ==================== DELETE CONFIRMATIONS ====================

/**
 * Confirm user deletion
 */
function confirmDeleteUser(userId) {
    if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        // Add delete functionality here
        console.log('Delete user:', userId);
    }
}

/**
 * Confirm course deletion
 */
function confirmDeleteCourse(courseId) {
    if (confirm('Are you sure you want to delete this course? This action cannot be undone.')) {
        // Add delete functionality here
        console.log('Delete course:', courseId);
    }
}

// Legacy function for backward compatibility
function confirmDelete(id) {
    if (currentPage === 'users') {
        confirmDeleteUser(id);
    } else if (currentPage === 'courses') {
        confirmDeleteCourse(id);
    }
}