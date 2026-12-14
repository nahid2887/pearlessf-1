{{-- resources/views/standards/create.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Add Standard')

@section('admin')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="card-header">
                    <h1 class="card-title">Add New Standard</h1>
                    <a href="{{ route('standards.index') }}" class="btn btn-secondary float-right">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('standards.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Standard Name *</label>
                                        <input type="text"
                                               name="name"
                                               id="name"
                                               class="form-control @error('name') is-invalid @enderror"
                                               placeholder="Enter standard name (e.g., Balance Standard, Temperature Standard)"
                                               value="{{ old('name') }}"
                                               required>
                                        @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="icon">Icon (FontAwesome)</label>
                                        <div class="input-group">
                                            <input type="text"
                                                   name="icon"
                                                   id="icon"
                                                   class="form-control @error('icon') is-invalid @enderror"
                                                   placeholder="e.g., fas fa-tachometer-alt"
                                                   value="{{ old('icon', 'fas fa-tachometer-alt') }}">
                                            <div class="input-group-append">
                                            <span class="input-group-text" id="icon-preview">
                                                <i class="{{ old('icon', 'fas fa-tachometer-alt') }}"></i>
                                            </span>
                                            </div>
                                        </div>
                                        @error('icon')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                        <small class="text-muted">FontAwesome icon class. <a href="https://fontawesome.com/icons" target="_blank">Browse icons</a></small>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <textarea name="description"
                                                  id="description"
                                                  class="form-control @error('description') is-invalid @enderror"
                                                  rows="3"
                                                  placeholder="Enter standard description">{{ old('description') }}</textarea>
                                        @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sort_order">Sort Order</label>
                                        <input type="number"
                                               name="sort_order"
                                               id="sort_order"
                                               class="form-control @error('sort_order') is-invalid @enderror"
                                               placeholder="Display order"
                                               value="{{ old('sort_order', 0) }}">
                                        @error('sort_order')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                        <small class="text-muted">Lower numbers appear first</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox mt-4 pt-2">
                                            <input type="checkbox"
                                                   name="is_active"
                                                   id="is_active"
                                                   class="custom-control-input"
                                                   value="1"
                                                {{ old('is_active', true) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="is_active">
                                                Active
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save"></i> Save Standard
                                </button>
                                <a href="{{ route('standards.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        // Update icon preview when typing
        document.getElementById('icon').addEventListener('input', function() {
            const iconClass = this.value;
            document.getElementById('icon-preview').innerHTML = `<i class="${iconClass}"></i>`;
        });
    </script>
@endsection
