{{-- resources/views/standards/time/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Time Standards')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title">
                        <i class="fas fa-stopwatch text-info mr-2"></i> Time Standards
                    </h1>
                    <div>
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#createTimeStandardModal">
                            <i class="fas fa-plus mr-1"></i> Add New Time Standard
                        </button>
                        <a href="{{ route('standards.index') }}" class="btn btn-secondary btn-sm font-weight-bold shadow-sm ml-2">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Standards
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <div class="card shadow-sm border" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <h3 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-list text-primary mr-1"></i> Time Standards &amp; Uncertainty Calculation Sheets
                    </h3>
                    <form method="GET" action="{{ route('standards.time.index') }}" class="form-inline mt-2 mt-sm-0">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Search standard, SR ID..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('standards.time.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="thead-light">
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th>Equipment / Standard Name</th>
                                <th>SR / ID No</th>
                                <th>Resolution (s)</th>
                                <th>Accuracy (s)</th>
                                <th>Valid Upto</th>
                                <th>Traceability</th>
                                <th>Status</th>
                                <th style="width: 200px;" class="text-center">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($standards as $index => $standard)
                                <tr>
                                    <td class="text-center font-weight-bold text-muted">{{ $standards->firstItem() + $index }}</td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $standard->name }}</div>
                                        <div class="text-muted small">{{ $standard->equipment_name ?? 'Digital Stopwatch' }} @if($standard->model_no) ({{ $standard->model_no }}) @endif</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-light border text-monospace font-weight-bold px-2 py-1">
                                            {{ $standard->sr_id_no }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($standard->resolution, 2) }} s</td>
                                    <td>{{ number_format($standard->accuracy, 2) }} s</td>
                                    <td>
                                        <span class="badge badge-{{ $standard->valid_upto && $standard->valid_upto >= now() ? 'success' : 'danger' }}">
                                            {{ $standard->valid_upto ? $standard->valid_upto->format('d-M-Y') : 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-muted small">{{ $standard->traceability ?? '—' }}</span>
                                    </td>
                                    <td>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox"
                                                   class="custom-control-input toggle-status"
                                                   id="status-{{ $standard->id }}"
                                                   data-id="{{ $standard->id }}"
                                                   data-url="{{ route('standards.time.toggle-status', $standard->id) }}"
                                                {{ $standard->is_active ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="status-{{ $standard->id }}">
                                                <span class="badge badge-{{ $standard->is_active ? 'success' : 'danger' }}">
                                                    {{ $standard->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </label>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm shadow-sm">
                                            <a href="{{ route('standards.time.test-data', $standard->id) }}" class="btn btn-success" title="Uncertainty Calculation Sheet (Time Tab)">
                                                <i class="fas fa-calculator mr-1"></i> Uncertainty
                                            </a>
                                            <a href="{{ route('standards.time.show', $standard->id) }}" class="btn btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger" onclick="confirmDeleteTime({{ $standard->id }}, '{{ addslashes($standard->sr_id_no) }}')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-muted mb-2" style="font-size: 36px;">
                                            <i class="fas fa-stopwatch text-black-50"></i>
                                        </div>
                                        <h5 class="font-weight-bold text-dark">No Time Standards Found</h5>
                                        <p class="text-muted small mb-3">Add your first digital stopwatch or timer standard to perform automated time uncertainty calculations.</p>
                                        <button type="button" class="btn btn-primary btn-sm font-weight-bold" data-toggle="modal" data-target="#createTimeStandardModal">
                                            <i class="fas fa-plus mr-1"></i> Add Time Standard
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($standards->hasPages())
                    <div class="card-footer bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div class="text-muted small">
                                Showing {{ $standards->firstItem() ?? 0 }} to {{ $standards->lastItem() ?? 0 }} of {{ $standards->total() }} entries
                            </div>
                            <div>
                                {{ $standards->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Create Time Standard Modal -->
    <div class="modal fade" id="createTimeStandardModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                <form action="{{ route('standards.time.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-primary text-white py-3">
                        <h5 class="modal-title font-weight-bold">
                            <i class="fas fa-stopwatch mr-2"></i> Add New Time Standard
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small">Standard / Equipment Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="Digital Stopwatch / Timer" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small">Equipment Type</label>
                                <input type="text" name="equipment_name" class="form-control" value="Timer">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small">SR / ID No <span class="text-danger">*</span></label>
                                <input type="text" name="sr_id_no" class="form-control" placeholder="e.g. PCSL_ET_17" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small">Valid Upto Date <span class="text-danger">*</span></label>
                                <input type="date" name="valid_upto" class="form-control" required value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small">Resolution (seconds)</label>
                                <input type="number" step="0.0001" name="resolution" class="form-control" value="0.01">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small">Standard Accuracy (seconds)</label>
                                <input type="number" step="0.0001" name="accuracy" class="form-control" value="0.01">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small">Model No</label>
                                <input type="text" name="model_no" class="form-control" placeholder="e.g. CASIO HS-80TW">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold small">Serial No</label>
                                <input type="text" name="serial_no" class="form-control" placeholder="e.g. SN-88210">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="font-weight-bold small">Traceability</label>
                                <input type="text" name="traceability" class="form-control" value="Transcal Technologies LLP, Bengaluru">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm font-weight-bold">
                            <i class="fas fa-save mr-1"></i> Save Time Standard
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).on('change', '.toggle-status', function() {
            const url = $(this).data('url');
            const checkbox = $(this);
            $.ajax({
                url: url,
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function(res) {
                    const label = checkbox.next('label').find('span');
                    if (res.is_active) {
                        label.removeClass('badge-danger').addClass('badge-success').text('Active');
                    } else {
                        label.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                    }
                }
            });
        });

        function confirmDeleteTime(id, srNo) {
            Swal.fire({
                title: 'Are you sure?',
                text: `Delete Time Standard "${srNo}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, delete!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/standards/time/${id}`,
                        type: 'DELETE',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function() {
                            location.reload();
                        }
                    });
                }
            });
        }
    </script>
@endsection
