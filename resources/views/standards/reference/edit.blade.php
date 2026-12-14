@extends('admin.admin_dashboard')

@section('title', 'Edit Reference Standard')

@section('admin')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Reference Standard</h3>
                        <div class="card-tools">
                            <a href="{{ route('reference-standards.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>

                    <form action="{{ route('reference-standards.update', $referenceStandard->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="form-group">
                                <label for="reference_standard">Reference Standard <span class="text-danger">*</span></label>
                                <input type="text" name="reference_standard" id="reference_standard"
                                       class="form-control @error('reference_standard') is-invalid @enderror"
                                       value="{{ old('reference_standard', $referenceStandard->reference_standard) }}" required>
                                @error('reference_standard')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="work_instruction_number">Work Instruction Number <span class="text-danger">*</span></label>
                                <input type="text" name="work_instruction_number" id="work_instruction_number"
                                       class="form-control @error('work_instruction_number') is-invalid @enderror"
                                       value="{{ old('work_instruction_number', $referenceStandard->work_instruction_number) }}" required>
                                @error('work_instruction_number')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description"
                                          class="form-control @error('description') is-invalid @enderror"
                                          rows="3">{{ old('description', $referenceStandard->description) }}</textarea>
                                @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="active" {{ old('status', $referenceStandard->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $referenceStandard->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
                            </button>
                            <a href="{{ route('reference-standards.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
