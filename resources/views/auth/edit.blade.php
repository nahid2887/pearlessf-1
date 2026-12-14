@php
    $roleName = ucfirst($user->role ?? Auth::user()->role ?? 'user');
    $homeRoute = match ($user->role ?? Auth::user()->role ?? 'user') {
        'admin' => route('admin.dashboard'),
        'agent' => route('agent.dashboard'),
        default => route('user.dashboard'),
    };
@endphp
@extends('admin.admin_dashboard')
@section('title', 'Edit ' . $roleName . ' Profile')

@section('admin')
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Edit {{ $roleName }} Profile</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ $homeRoute }}">{{ $roleName }} Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('profile.view') }}">{{ $roleName }} Profile</a></li>
                            <li class="breadcrumb-item active">Edit Profile</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card card-primary card-outline">
                            <div class="card-body box-profile">
                                <div class="text-center">
                                    @php
                                        $userPhoto = $user && $user->photo ? asset('storage/' . $user->photo) : null;
                                        $firstLetter = $user ? strtoupper(substr($user->name, 0, 1)) : 'U';
                                    @endphp

                                    @if($userPhoto && file_exists(public_path(str_replace('/storage/', '/storage/', parse_url($userPhoto, PHP_URL_PATH)))))
                                        <div class="circular-frame-profile mx-auto">
                                            <img id="profilePhotoPreview" src="{{ $userPhoto }}" alt="{{ $user->name }}">
                                        </div>
                                    @else
                                        <div class="letter-avatar-profile mx-auto" id="letterAvatar">
                                            {{ $firstLetter }}
                                        </div>
                                    @endif
                                </div>

                                <h3 class="profile-username text-center">{{ $user->name }}</h3>
                                <p class="text-muted text-center">
                                    @if($user->role === 'admin')
                                        <span class="badge badge-danger">Administrator</span>
                                    @elseif($user->role === 'agent')
                                        <span class="badge badge-warning">Agent</span>
                                    @else
                                        <span class="badge badge-info">User</span>
                                    @endif
                                </p>

                                <ul class="list-group list-group-unbordered mb-3">
                                    <li class="list-group-item">
                                        <b>Member Since</b>
                                        <a class="float-right">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Status</b>
                                        <a class="float-right">
                                            @if($user->status === 'active')
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Update Profile Information</h3>
                            </div>
                            <div class="card-body">
                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                @endif

                                @if(session('error'))
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('profile.update.info') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">Full Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                                       id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                                @error('name')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="username">Username</label>
                                                <input type="text" class="form-control @error('username') is-invalid @enderror"
                                                       id="username" name="username" value="{{ old('username', $user->username) }}">
                                                @error('username')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="email">Email Address <span class="text-danger">*</span></label>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                       id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                                @error('email')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="phone">Phone Number</label>
                                                <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                                       id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                                @error('phone')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="photo">Profile Photo</label>

                                                <div class="text-center mb-3">
                                                    <div id="photoPreviewContainer" style="{{ $userPhoto ? '' : 'display: none;' }}">
                                                        <div class="circular-frame-profile mx-auto">
                                                            <img id="photoPreview" src="{{ $userPhoto ?? '' }}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                                                        </div>
                                                    </div>
                                                    <div id="letterPreviewContainer" style="{{ $userPhoto ? 'display: none;' : '' }}">
                                                        <div class="letter-avatar-profile mx-auto" id="letterPreview">
                                                            {{ $firstLetter }}
                                                        </div>
                                                    </div>
                                                    <button type="button" class="btn btn-danger btn-sm mt-2" id="removePhotoBtn" style="display: {{ $userPhoto ? 'inline-block' : 'none' }}" onclick="removePhoto()">
                                                        <i class="fas fa-trash"></i> Remove Photo
                                                    </button>
                                                </div>

                                                <input type="file" class="form-control-file @error('photo') is-invalid @enderror"
                                                       id="photo" name="photo" accept="image/*" onchange="previewPhoto(this)">
                                                <small class="form-text text-muted">Allowed formats: JPEG, PNG, JPG, GIF. Max size: 2MB</small>
                                                @error('photo')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <textarea class="form-control @error('address') is-invalid @enderror"
                                                  id="address" name="address" rows="2">{{ old('address', $user->address) }}</textarea>
                                        @error('address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="education">Education</label>
                                        <textarea class="form-control @error('education') is-invalid @enderror"
                                                  id="education" name="education" rows="3">{{ old('education', $user->education) }}</textarea>
                                        @error('education')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="skills">Skills</label>
                                        <textarea class="form-control @error('skills') is-invalid @enderror"
                                                  id="skills" name="skills" rows="3"
                                                  placeholder="Enter skills separated by commas">{{ old('skills', $user->skills) }}</textarea>
                                        @error('skills')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                        <small class="form-text text-muted">Example: PHP, Laravel, JavaScript, MySQL</small>
                                    </div>

                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Update Profile
                                        </button>
                                        <a href="{{ route('profile.view') }}" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Cancel
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Change Password Card -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h3 class="card-title">Change Password</h3>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('profile.change.password') }}" method="POST">
                                    @csrf

                                    <div class="form-group">
                                        <label for="current_password">Current Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                               id="current_password" name="current_password" required>
                                        @error('current_password')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="password">New Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                                               id="password" name="password" required>
                                        @error('password')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="password_confirmation">Confirm New Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-key"></i> Change Password
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <style>
        .circular-frame-profile {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            overflow: hidden;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border: 3px solid #007bff;
        }

        .circular-frame-profile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .letter-avatar-profile {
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
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border: 3px solid #007bff;
        }

        .mx-auto {
            margin-left: auto !important;
            margin-right: auto !important;
        }
    </style>

    <script>
        function previewPhoto(input) {
            const photoPreviewContainer = document.getElementById('photoPreviewContainer');
            const letterPreviewContainer = document.getElementById('letterPreviewContainer');
            const photoPreview = document.getElementById('photoPreview');
            const removeBtn = document.getElementById('removePhotoBtn');
            const letterPreview = document.getElementById('letterPreview');
            const nameInput = document.getElementById('name');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    photoPreview.src = e.target.result;
                    photoPreviewContainer.style.display = 'block';
                    letterPreviewContainer.style.display = 'none';
                    removeBtn.style.display = 'inline-block';
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                removePhoto();
            }
        }

        function removePhoto() {
            const photoPreviewContainer = document.getElementById('photoPreviewContainer');
            const letterPreviewContainer = document.getElementById('letterPreviewContainer');
            const photoInput = document.getElementById('photo');
            const removeBtn = document.getElementById('removePhotoBtn');
            const nameInput = document.getElementById('name');
            const letterPreview = document.getElementById('letterPreview');

            photoInput.value = '';
            photoPreviewContainer.style.display = 'none';
            letterPreviewContainer.style.display = 'block';
            removeBtn.style.display = 'none';

            const name = nameInput.value.trim();
            letterPreview.textContent = name && name.length > 0 ? name.charAt(0).toUpperCase() : 'U';
        }

        // Update letter avatar when name changes
        document.getElementById('name').addEventListener('input', function() {
            const photoPreviewContainer = document.getElementById('photoPreviewContainer');
            const letterPreview = document.getElementById('letterPreview');
            const name = this.value.trim();

            if (photoPreviewContainer.style.display !== 'block') {
                letterPreview.textContent = name && name.length > 0 ? name.charAt(0).toUpperCase() : 'U';
            }
        });
    </script>

@endsection
