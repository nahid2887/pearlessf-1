@extends('admin.admin_dashboard')

@section('title', 'Reference Standards')

@section('admin')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Reference Standards & Work Instructions</h3>
                        <div class="card-tools">
                            <a href="{{ route('reference-standards.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Add New
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Search and Filter -->
                        <form method="GET" action="{{ route('reference-standards.index') }}" class="mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="text" name="search" class="form-control"
                                           placeholder="Search by Reference Standard or Work Instruction..."
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                    <a href="{{ route('reference-standards.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-sync-alt"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Reference Standard</th>
                                    <th>Work Instruction Number</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($referenceStandards as $standard)
                                    <tr>
                                        <td>{{ $standard->id }}</td>
                                        <td>{{ $standard->reference_standard }}</td>
                                        <td>{{ $standard->work_instruction_number }}</td>
                                        <td>{{ Str::limit($standard->description, 50) }}</td>
                                        <td>
                                            @if($standard->status == 'active')
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $standard->created_at ? $standard->created_at->format('d-m-Y H:i') : 'N/A' }}</td>
                                        <td>
                                            <a href="{{ route('reference-standards.show', $standard->id) }}"
                                               class="btn btn-info btn-sm" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('reference-standards.edit', $standard->id) }}"
                                               class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="deleteRecord({{ $standard->id }})" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm {{ $standard->status == 'active' ? 'btn-secondary' : 'btn-success' }}"
                                                    onclick="toggleStatus({{ $standard->id }})" title="Toggle Status">
                                                <i class="fas {{ $standard->status == 'active' ? 'fa-ban' : 'fa-check' }}"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No records found.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $referenceStandards->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Form -->
    <form id="delete-form" action="" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        function deleteRecord(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                var form = document.getElementById('delete-form');
                form.action = '/reference-standards/' + id;
                form.submit();
            }
        }

        function toggleStatus(id) {
            fetch('/reference-standards/' + id + '/toggle-status', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
        }
    </script>
@endsection
