@extends('admin.admin_dashboard')
@section('title')
    Edit User
@endsection

@section('admin')

        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="card-title">Edit User</h1>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Users
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit User Information</h3>
                    </div>

                    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="card-body">
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <!-- Name -->
                                    <div class="form-group">
                                        <label for="name">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                               id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                        @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Username -->
                                    <div class="form-group">
                                        <label for="username">Username</label>
                                        <input type="text" class="form-control @error('username') is-invalid @enderror"
                                               id="username" name="username" value="{{ old('username', $user->username) }}">
                                        @error('username')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Email -->
                                    <div class="form-group">
                                        <label for="email">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                               id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                        @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Password -->
                                    <div class="form-group">
                                        <label for="password">New Password</label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                                               id="password" name="password">
                                        <small class="form-text text-muted">Leave blank to keep current password</small>
                                        @error('password')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="form-group">
                                        <label for="password_confirmation">Confirm New Password</label>
                                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                                    </div>

                                    <!-- Phone -->
                                    <div class="form-group">
                                        <label for="phone">Phone Number</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                               id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                        @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <!-- Role -->
                                    <div class="form-group">
                                        <label for="role">Role <span class="text-danger">*</span></label>
                                        <select class="form-control @error('role') is-invalid @enderror"
                                                id="role" name="role" required>
                                            <option value="">Select Role</option>
                                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                            <option value="agent" {{ old('role', $user->role) == 'agent' ? 'selected' : '' }}>Agent</option>
                                            <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                                        </select>
                                        @error('role')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Status -->
                                    <div class="form-group">
                                        <label for="status">Status <span class="text-danger">*</span></label>
                                        <select class="form-control @error('status') is-invalid @enderror"
                                                id="status" name="status" required>
                                            <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status', $user->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Current Photo -->
                                    <div class="form-group">
                                        <label>Current Photo</label>
                                        <div class="text-center mb-3">
                                            @php
                                                $userPhoto = $user && $user->photo ? asset('storage/' . $user->photo) : null;
                                                $firstLetter = $user ? strtoupper(substr($user->name, 0, 1)) : 'U';
                                            @endphp

                                            @if($userPhoto && file_exists(public_path(str_replace('/storage/', '/storage/', parse_url($userPhoto, PHP_URL_PATH)))))
                                                <div class="circular-frame mx-auto mb-2">
                                                    <img src="{{ $userPhoto }}" alt="{{ $user->name }}" style="width: 100px; height: 100px; object-fit: cover;">
                                                </div>
                                                <div class="text-muted small">Current photo</div>
                                            @else
                                                <div class="letter-avatar mx-auto mb-2">
                                                    {{ $firstLetter }}
                                                </div>
                                                <div class="text-muted small">No photo uploaded</div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- New Photo -->
                                    <div class="form-group">
                                        <label for="photo">Change Photo</label>
                                        <input type="file" class="form-control-file @error('photo') is-invalid @enderror"
                                               id="photo" name="photo" accept="image/*">
                                        <small class="form-text text-muted">Allowed formats: JPEG, PNG, JPG, GIF. Max size: 2MB</small>
                                        @error('photo')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Address -->
                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <textarea class="form-control @error('address') is-invalid @enderror"
                                                  id="address" name="address" rows="2">{{ old('address', $user->address) }}</textarea>
                                        @error('address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Education Section -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="education">Education</label>
                                        <textarea class="form-control @error('education') is-invalid @enderror"
                                                  id="education" name="education" rows="3">{{ old('education', $user->education) }}</textarea>
                                        @error('education')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Skills Section -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="skills">Skills</label>
                                        <textarea class="form-control @error('skills') is-invalid @enderror"
                                                  id="skills" name="skills" rows="3"
                                                  placeholder="Enter skills separated by commas">{{ old('skills', $user->skills) }}</textarea>
                                        <small class="form-text text-muted">Example: PHP, Laravel, JavaScript, MySQL</small>
                                        @error('skills')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update User
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                            <a href="{{ route('users.index') }}" class="btn btn-danger">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <style>
        .circular-frame {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            overflow: hidden;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .circular-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .letter-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .mx-auto {
            margin-left: auto !important;
            margin-right: auto !important;
        }
    </style>

@endsection
