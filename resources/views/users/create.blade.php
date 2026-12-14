@extends('admin.admin_dashboard')
@section('title')
    Add New User
@endsection

@section('admin')

        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="card-title">Add New User</h1>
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
                        <h3 class="card-title">User Information</h3>
                    </div>

                    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data" id="userForm">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <!-- Name -->
                                    <div class="form-group">
                                        <label for="name">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                               id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Username -->
                                    <div class="form-group">
                                        <label for="username">Username</label>
                                        <input type="text" class="form-control @error('username') is-invalid @enderror"
                                               id="username" name="username" value="{{ old('username') }}">
                                        @error('username')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Email -->
                                    <div class="form-group">
                                        <label for="email">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                               id="email" name="email" value="{{ old('email') }}" required>
                                        @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Password -->
                                    <div class="form-group">
                                        <label for="password">Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                                               id="password" name="password" required>
                                        @error('password')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="form-group">
                                        <label for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control"
                                               id="password_confirmation" name="password_confirmation" required>
                                    </div>

                                    <!-- Phone -->
                                    <div class="form-group">
                                        <label for="phone">Phone Number</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                               id="phone" name="phone" value="{{ old('phone') }}">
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
                                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                            <option value="agent" {{ old('role') == 'agent' ? 'selected' : '' }}>Agent</option>
                                            <option value="user" {{ old('role') == 'user' ? 'selected' : 'selected' }}>User</option>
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
                                            <option value="active" {{ old('status') == 'active' ? 'selected' : 'selected' }}>Active</option>
                                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Photo with Preview -->
                                    <div class="form-group">
                                        <label for="photo">Profile Photo</label>

                                        <!-- Photo Preview Container -->
                                        <div class="text-center mb-3" id="photoPreviewContainer" style="display: none;">
                                            <div class="circular-frame-preview mx-auto">
                                                <img id="photoPreview" src="#" alt="Preview">
                                            </div>
                                            <button type="button" class="btn btn-danger btn-sm mt-2" onclick="removePhoto()">
                                                <i class="fas fa-trash"></i> Remove Photo
                                            </button>
                                        </div>

                                        <!-- Default Avatar (when no photo selected) -->
                                        <div class="text-center mb-3" id="defaultAvatarContainer">
                                            <div class="letter-avatar-preview mx-auto">
                                                <span id="defaultLetter">U</span>
                                            </div>
                                        </div>

                                        <input type="file" class="form-control-file @error('photo') is-invalid @enderror"
                                               id="photo" name="photo" accept="image/*" onchange="previewPhoto(this)">
                                        <small class="form-text text-muted">Allowed formats: JPEG, PNG, JPG, GIF. Max size: 2MB</small>
                                        @error('photo')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Address -->
                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <textarea class="form-control @error('address') is-invalid @enderror"
                                                  id="address" name="address" rows="2">{{ old('address') }}</textarea>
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
                                                  id="education" name="education" rows="3">{{ old('education') }}</textarea>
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
                                                  placeholder="Enter skills separated by commas">{{ old('skills') }}</textarea>
                                        @error('skills')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create User
                            </button>
                            <button type="reset" class="btn btn-secondary" onclick="resetForm()">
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
        /* Circular Frame for Preview */
        .circular-frame-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            overflow: hidden;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border: 3px solid #007bff;
        }

        .circular-frame-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            display: block;
        }

        /* Letter Avatar Preview */
        .letter-avatar-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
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
            const previewContainer = document.getElementById('photoPreviewContainer');
            const defaultContainer = document.getElementById('defaultAvatarContainer');
            const preview = document.getElementById('photoPreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';
                    defaultContainer.style.display = 'none';
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                removePhoto();
            }
        }

        function removePhoto() {
            const previewContainer = document.getElementById('photoPreviewContainer');
            const defaultContainer = document.getElementById('defaultAvatarContainer');
            const photoInput = document.getElementById('photo');

            // Clear the file input
            photoInput.value = '';

            // Show default avatar
            previewContainer.style.display = 'none';
            defaultContainer.style.display = 'block';

            // Update default letter based on name
            updateDefaultLetter();
        }

        function updateDefaultLetter() {
            const nameInput = document.getElementById('name');
            const defaultLetter = document.getElementById('defaultLetter');
            const name = nameInput.value.trim();

            if (name && name.length > 0) {
                defaultLetter.textContent = name.charAt(0).toUpperCase();
            } else {
                defaultLetter.textContent = 'U';
            }
        }

        function resetForm() {
            // Reset the form
            document.getElementById('userForm').reset();

            // Reset photo preview
            removePhoto();

            // Reset default letter
            updateDefaultLetter();

            // Set role default to user
            document.getElementById('role').value = 'user';

            // Set status default to active
            document.getElementById('status').value = 'active';
        }

        // Update default letter when name changes
        document.getElementById('name').addEventListener('input', function() {
            const previewContainer = document.getElementById('photoPreviewContainer');

            // Only update if no photo is selected
            if (previewContainer.style.display !== 'block') {
                updateDefaultLetter();
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateDefaultLetter();
            // Set role default to user
            const roleSelect = document.getElementById('role');
            if (roleSelect && !roleSelect.value) {
                roleSelect.value = 'user';
            }
            // Set status default to active
            const statusSelect = document.getElementById('status');
            if (statusSelect && !statusSelect.value) {
                statusSelect.value = 'active';
            }
        });
    </script>

@endsection
