@extends('admin.admin_dashboard')
@section('title')
    Edit Company - {{ $company->name }}
@endsection

@section('admin')

{{--    <div class="content-wrapper">--}}
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="card-title">Edit Company</h1>
                        <div>
                            <a href="{{ route('companies.show', $company->id) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> View Company
                            </a>
                            <a href="{{ route('companies.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to Companies
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit Company Information</h3>
                    </div>

                    <form action="{{ route('companies.update', $company->id) }}" method="POST" enctype="multipart/form-data" id="companyForm">
                        @csrf
                        @method('PUT')

                        <div class="card-body">
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <!-- Company Name -->
                                    <div class="form-group">
                                        <label for="name">Company Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                               id="name" name="name" value="{{ old('name', $company->name) }}" required>
                                        @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- House/Street -->
                                    <div class="form-group">
                                        <label for="house">House / Street</label>
                                        <input type="text" class="form-control @error('house') is-invalid @enderror"
                                               id="house" name="house" value="{{ old('house', $company->house) }}" placeholder="123, Main Street">
                                        @error('house')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- City -->
                                    <div class="form-group">
                                        <label for="city">City</label>
                                        <input type="text" class="form-control @error('city') is-invalid @enderror"
                                               id="city" name="city" value="{{ old('city', $company->city) }}" placeholder="Dhaka">
                                        @error('city')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Zip Code -->
                                    <div class="form-group">
                                        <label for="zip_code">Zip Code</label>
                                        <input type="text" class="form-control @error('zip_code') is-invalid @enderror"
                                               id="zip_code" name="zip_code" value="{{ old('zip_code', $company->zip_code) }}" placeholder="1200">
                                        @error('zip_code')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Contact Primary -->
                                    <div class="form-group">
                                        <label for="contact_primary">Primary Contact <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('contact_primary') is-invalid @enderror"
                                               id="contact_primary" name="contact_primary" value="{{ old('contact_primary', $company->contact_primary) }}" placeholder="+880 1XXXXXXXXX" required>
                                        @error('contact_primary')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Contact Alternative -->
                                    <div class="form-group">
                                        <label for="contact_alternative">Alternative Contact</label>
                                        <input type="text" class="form-control @error('contact_alternative') is-invalid @enderror"
                                               id="contact_alternative" name="contact_alternative" value="{{ old('contact_alternative', $company->contact_alternative) }}" placeholder="+880 1XXXXXXXXX">
                                        @error('contact_alternative')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <!-- Email Primary -->
                                    <div class="form-group">
                                        <label for="email_primary">Primary Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email_primary') is-invalid @enderror"
                                               id="email_primary" name="email_primary" value="{{ old('email_primary', $company->email_primary) }}" placeholder="info@company.com" required>
                                        @error('email_primary')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Email Alternative -->
                                    <div class="form-group">
                                        <label for="email_alternative">Alternative Email</label>
                                        <input type="email" class="form-control @error('email_alternative') is-invalid @enderror"
                                               id="email_alternative" name="email_alternative" value="{{ old('email_alternative', $company->email_alternative) }}" placeholder="support@company.com">
                                        @error('email_alternative')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Payment Status -->
                                    <div class="form-group">
                                        <label for="payment_status">Payment Status <span class="text-danger">*</span></label>
                                        <select class="form-control @error('payment_status') is-invalid @enderror"
                                                id="payment_status" name="payment_status" required>
                                            <option value="pending" {{ old('payment_status', $company->payment_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="paid" {{ old('payment_status', $company->payment_status) == 'paid' ? 'selected' : '' }}>Paid</option>
                                            <option value="partial" {{ old('payment_status', $company->payment_status) == 'partial' ? 'selected' : '' }}>Partial</option>
                                            <option value="not_paid" {{ old('payment_status', $company->payment_status) == 'not_paid' ? 'selected' : '' }}>Not Paid</option>
                                        </select>
                                        @error('payment_status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Logo with Preview -->
                                    <div class="form-group">
                                        <label for="logo">Company Logo</label>

                                        <!-- Current Logo Display -->
                                        @php
                                            $hasLogo = $company && $company->logo && file_exists(public_path('storage/' . $company->logo));
                                        @endphp

                                        @if($hasLogo)
                                            <div class="text-center mb-3" id="currentLogoContainer">
                                                <div class="circular-frame-preview mx-auto">
                                                    <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}">
                                                </div>
                                                <p class="text-muted mt-2 small">Current Logo</p>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="removeCurrentLogo()">
                                                    <i class="fas fa-trash"></i> Remove Current Logo
                                                </button>
                                            </div>
                                        @endif

                                    <!-- New Logo Preview Container -->
                                        <div class="text-center mb-3" id="newLogoPreviewContainer" style="display: none;">
                                            <div class="circular-frame-preview mx-auto">
                                                <img id="newLogoPreview" src="#" alt="New Logo Preview">
                                            </div>
                                            <p class="text-muted mt-2 small">New Logo Preview</p>
                                            <button type="button" class="btn btn-danger btn-sm" onclick="cancelNewLogo()">
                                                <i class="fas fa-times"></i> Cancel
                                            </button>
                                        </div>

                                        <!-- Letter Avatar (when no logo) -->
                                        <div class="text-center mb-3" id="letterAvatarContainer" style="{{ $hasLogo ? 'display: none;' : '' }}">
                                            <div class="letter-avatar-preview mx-auto">
                                                <span id="defaultLetter">{{ $company->initial }}</span>
                                            </div>
                                            <p class="text-muted mt-2 small">Company letter avatar</p>
                                        </div>

                                        <input type="file" class="form-control-file @error('logo') is-invalid @enderror"
                                               id="logo" name="logo" accept="image/*" onchange="previewNewLogo(this)">
                                        <small class="form-text text-muted">Allowed formats: JPEG, PNG, JPG, GIF. Max size: 2MB. Recommended size: 200x200px. Leave empty to keep current logo.</small>
                                        @error('logo')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror

                                    <!-- Hidden field to track logo removal -->
                                        <input type="hidden" name="remove_logo" id="remove_logo" value="0">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Company
                            </button>
                            <button type="reset" class="btn btn-secondary" onclick="resetForm()">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                            <a href="{{ route('companies.index') }}" class="btn btn-danger">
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

        .form-group label {
            font-weight: 600;
        }

        .card-footer .btn {
            margin-right: 5px;
        }
    </style>

    <script>
        function previewNewLogo(input) {
            const currentLogoContainer = document.getElementById('currentLogoContainer');
            const newPreviewContainer = document.getElementById('newLogoPreviewContainer');
            const letterContainer = document.getElementById('letterAvatarContainer');
            const newPreview = document.getElementById('newLogoPreview');
            const removeLogoField = document.getElementById('remove_logo');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    newPreview.src = e.target.result;

                    // Hide current logo and letter containers, show new preview
                    if (currentLogoContainer) currentLogoContainer.style.display = 'none';
                    letterContainer.style.display = 'none';
                    newPreviewContainer.style.display = 'block';

                    // Reset remove logo flag
                    removeLogoField.value = '0';
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeCurrentLogo() {
            const currentLogoContainer = document.getElementById('currentLogoContainer');
            const letterContainer = document.getElementById('letterAvatarContainer');
            const newPreviewContainer = document.getElementById('newLogoPreviewContainer');
            const logoInput = document.getElementById('logo');
            const removeLogoField = document.getElementById('remove_logo');
            const companyName = document.getElementById('name').value;
            const defaultLetter = document.getElementById('defaultLetter');

            // Clear file input
            logoInput.value = '';

            // Hide current logo and new preview, show letter avatar
            if (currentLogoContainer) currentLogoContainer.style.display = 'none';
            newPreviewContainer.style.display = 'none';
            letterContainer.style.display = 'block';

            // Update letter based on company name
            if (companyName && companyName.length > 0) {
                defaultLetter.textContent = companyName.charAt(0).toUpperCase();
            } else {
                defaultLetter.textContent = 'C';
            }

            // Set flag to remove logo on update
            removeLogoField.value = '1';
        }

        function cancelNewLogo() {
            const currentLogoContainer = document.getElementById('currentLogoContainer');
            const newPreviewContainer = document.getElementById('newLogoPreviewContainer');
            const letterContainer = document.getElementById('letterAvatarContainer');
            const logoInput = document.getElementById('logo');
            const hasCurrentLogo = {{ $hasLogo ? 'true' : 'false' }};

            // Clear file input
            logoInput.value = '';

            // Hide new preview
            newPreviewContainer.style.display = 'none';

            // Show appropriate container based on existing logo
            if (hasCurrentLogo && currentLogoContainer) {
                currentLogoContainer.style.display = 'block';
                letterContainer.style.display = 'none';
            } else {
                if (currentLogoContainer) currentLogoContainer.style.display = 'none';
                letterContainer.style.display = 'block';
            }
        }

        function updateDefaultLetter() {
            const nameInput = document.getElementById('name');
            const defaultLetter = document.getElementById('defaultLetter');
            const newPreviewContainer = document.getElementById('newLogoPreviewContainer');
            const currentLogoContainer = document.getElementById('currentLogoContainer');
            const letterContainer = document.getElementById('letterAvatarContainer');
            const hasLogo = {{ $hasLogo ? 'true' : 'false' }};

            const name = nameInput.value.trim();
            const letter = name && name.length > 0 ? name.charAt(0).toUpperCase() : 'C';

            // Only update letter avatar if no logo is being shown
            if (newPreviewContainer.style.display !== 'block' &&
                (!hasLogo || currentLogoContainer.style.display !== 'block')) {
                defaultLetter.textContent = letter;
            }
        }

        function resetForm() {
            // Reset the form to original values
            location.reload();
        }

        // Update default letter when company name changes
        document.getElementById('name').addEventListener('input', updateDefaultLetter);

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateDefaultLetter();
        });
    </script>

@endsection
