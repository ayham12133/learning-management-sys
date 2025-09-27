{{-- User Form Component --}}
@props(['user' => null, 'action' => '', 'method' => 'POST'])

<form action="{{ $action }}" method="POST">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif
    
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="firstName">First Name <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('firstName') is-invalid @enderror" 
                       id="firstName" 
                       name="firstName" 
                       value="{{ old('firstName', $user->firstName ?? '') }}" 
                       required>
                @error('firstName')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="lastName">Last Name <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('lastName') is-invalid @enderror" 
                       id="lastName" 
                       name="lastName" 
                       value="{{ old('lastName', $user->lastName ?? '') }}" 
                       required>
                @error('lastName')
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
                <label for="username">Username <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('username') is-invalid @enderror" 
                       id="username" 
                       name="username" 
                       value="{{ old('username', $user->username ?? '') }}" 
                       required>
                @error('username')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="email">Email Address <span class="text-danger">*</span></label>
                <input type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       id="email" 
                       name="email" 
                       value="{{ old('email', $user->email ?? '') }}" 
                       required>
                @error('email')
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
                <label for="role">Role <span class="text-danger">*</span></label>
                <select class="form-control @error('role') is-invalid @enderror" 
                        id="user_role" 
                        name="role" 
                        required>
                    <option value="">Select Role</option>
                    <option value="0" {{ old('role', $user->role ?? '') == '0' ? 'selected' : '' }}>User</option>
                    <option value="1" {{ old('role', $user->role ?? '') == '1' ? 'selected' : '' }}>Admin</option>
                    <option value="2" {{ old('role', $user->role ?? '') == '2' ? 'selected' : '' }}>Instructor</option>
                </select>
                @error('role')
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
                <label for="password">
                    Password 
                    @if(!$user)
                        <span class="text-danger">*</span>
                    @else
                        <small class="text-muted">(Leave blank to keep current password)</small>
                    @endif
                </label>
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password" 
                       {{ !$user ? 'required' : '' }}>
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
                @if(!$user)
                    <small class="form-text text-muted">
                        Password must be at least 8 characters with letters, numbers, and symbols.
                    </small>
                @endif
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="password_confirmation">
                    Confirm Password 
                    @if(!$user)
                        <span class="text-danger">*</span>
                    @endif
                </label>
                <input type="password" 
                       class="form-control" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       {{ !$user ? 'required' : '' }}>
            </div>
        </div>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> 
            {{ $user ? 'Update User' : 'Create User' }}
        </button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
    </div>
</form>
