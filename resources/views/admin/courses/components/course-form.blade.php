{{-- Course Form Component --}}
@props(['course' => null, 'action' => '', 'method' => 'POST'])

<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif
    
    <div class="form-group">
        <label for="name">Course Name <span class="text-danger">*</span></label>
        <input type="text" 
               class="form-control @error('name') is-invalid @enderror" 
               id="name" 
               name="name" 
               value="{{ old('name', $course->name ?? '') }}" 
               placeholder="Enter course name"
               required>
        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="price">Price <span class="text-danger">*</span></label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">$</span>
                    </div>
                    <input type="number" 
                           class="form-control @error('price') is-invalid @enderror" 
                           id="price" 
                           name="price" 
                           value="{{ old('price', $course->price ?? '') }}" 
                           step="0.01"
                           min="0"
                           placeholder="0.00"
                           required>
                </div>
                @error('price')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="instructor_id">Instructor <span class="text-danger">*</span></label>
                <select class="form-control @error('instructor_id') is-invalid @enderror" 
                        id="instructor_id" 
                        name="instructor_id" 
                        required>
                    <option value="">Select Instructor</option>
                    @foreach($instructors as $instructor)
                        <option value="{{ $instructor->id }}" {{ old('instructor_id', $course->instructor_id ?? '') == $instructor->id ? 'selected' : '' }}>
                            {{ $instructor->firstName }} {{ $instructor->lastName }}
                        </option>
                    @endforeach
                </select>
                @error('instructor_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="category_id">Category <span class="text-danger">*</span></label>
                <select class="form-control @error('category_id') is-invalid @enderror" 
                        id="category_id" 
                        name="category_id" 
                        required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $course->category_id ?? '') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="status">Status <span class="text-danger">*</span></label>
                <select class="form-control @error('status') is-invalid @enderror" 
                        id="status" 
                        name="status" 
                        required>
                    <option value="">Select Status</option>
                    <option value="1" {{ old('status', $course->status ?? '') == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status', $course->status ?? '') == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea class="form-control @error('description') is-invalid @enderror" 
                  id="description" 
                  name="description" 
                  rows="4" 
                  placeholder="Enter course description">{{ old('description', $course->description ?? '') }}</textarea>
        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="form-group">
        <label for="image">Course Image</label>
        <div class="custom-file">
            <input type="file" 
                   class="custom-file-input @error('image') is-invalid @enderror" 
                   id="image" 
                   name="image" 
                   accept="image/*">
            <label class="custom-file-label" for="image">Choose file</label>
        </div>
        @error('image')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        <small class="form-text text-muted">
            Supported formats: JPG, PNG, GIF. Max size: 2MB
        </small>
        
        @if($course && $course->image)
            <div class="mt-2">
                <p class="mb-1">Current Image:</p>
                <img src="{{ asset('storage/' . $course->image) }}" 
                     alt="{{ $course->name }}" 
                     class="img-thumbnail" 
                     style="width: 100px; height: 100px; object-fit: cover;">
            </div>
        @endif
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="rating">Rating</label>
                <input type="number" 
                       class="form-control @error('rating') is-invalid @enderror" 
                       id="rating" 
                       name="rating" 
                       value="{{ old('rating', $course->rating ?? 0) }}" 
                       step="0.1"
                       min="0"
                       max="5"
                       placeholder="0.0">
                @error('rating')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="number_of_users">Number of Users</label>
                <input type="number" 
                       class="form-control @error('number_of_users') is-invalid @enderror" 
                       id="number_of_users" 
                       name="number_of_users" 
                       value="{{ old('number_of_users', $course->number_of_users ?? 0) }}" 
                       min="0"
                       placeholder="0">
                @error('number_of_users')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="status">Status <span class="text-danger">*</span></label>
        <select class="form-control @error('status') is-invalid @enderror" 
                id="status" 
                name="status" 
                required>
            <option value="">Select Status</option>
            <option value="1" {{ old('status', $course->status ?? '') == '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ old('status', $course->status ?? '') == '0' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> 
            {{ $course ? 'Update Course' : 'Create Course' }}
        </button>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Courses
        </a>
    </div>
</form>