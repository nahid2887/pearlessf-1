{{-- resources/views/standards/sound/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Sound Standards')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="card-title">
                        <i class="fas fa-volume-up text-info mr-2"></i> Sound Standards
                    </h1>
                    <div>
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#createSoundStandardModal">
                            <i class="fas fa-plus mr-1"></i> Add New Sound Standard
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
                        <i class="fas fa-list text-primary mr-1"></i> Sound Level Calibrators &amp; Uncertainty Master Data
                    </h3>
                    <form method="GET" action="{{ route('standards.sound.index') }}" class="form-inline mt-2 mt-sm-0">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Search standard, SR ID..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('standards.sound.index') }}" class="btn btn-secondary">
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
                                <th>Range</th>
                                <th>Resolution</th>
                                <th>Uncertainty (dB)</th>
                                <th>Valid Upto</th>
                                <th>Traceability</th>
                                <th>Status</th>
                                <th style="width: 150px;" class="text-center">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($standards as $index => $standard)
                                <tr>
                                    <td class="text-center font-weight-bold text-muted">{{ $standards->firstItem() + $index }}</td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $standard->name }}</div>
                                        <div class="text-muted small">{{ $standard->equipment_name ?? 'Sound Level Calibrator' }} @if($standard->model_no) ({{ $standard->model_no }}) @endif</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-light border text-monospace font-weight-bold px-2 py-1">
                                            {{ $standard->sr_id_no }}
                                        </span>
                                    </td>
                                    <td>{{ $standard->range_min }} - {{ $standard->range_max }} {{ $standard->unit }}</td>
                                    <td>{{ $standard->resolution ?? '0.1 dB' }}</td>
                                    <td><span class="badge badge-info">{{ $standard->expanded_uncertainty }} dB</span></td>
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
                                                   id="statusSwitch-{{ $standard->id }}"
                                                   data-id="{{ $standard->id }}"
                                                   data-url="{{ route('standards.sound.toggle-status', $standard->id) }}"
                                                    {{ $standard->is_active ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="statusSwitch-{{ $standard->id }}">
                                                <span class="status-label text-{{ $standard->is_active ? 'success' : 'secondary' }}">
                                                    {{ $standard->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </label>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-info mr-1" data-toggle="modal" data-target="#editSoundStandardModal-{{ $standard->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('standards.sound.destroy', $standard->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this Sound standard?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editSoundStandardModal-{{ $standard->id }}" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <form action="{{ route('standards.sound.update', $standard->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title font-weight-bold">
                                                        <i class="fas fa-edit mr-1"></i> Edit Sound Standard: {{ $standard->name }}
                                                    </h5>
                                                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Standard Name <span class="text-danger">*</span></label>
                                                            <input type="text" name="name" class="form-control" value="{{ $standard->name }}" required>
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Equipment Name</label>
                                                            <input type="text" name="equipment_name" class="form-control" value="{{ $standard->equipment_name }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">SR / ID No</label>
                                                            <input type="text" name="sr_id_no" class="form-control" value="{{ $standard->sr_id_no }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Model No</label>
                                                            <input type="text" name="model_no" class="form-control" value="{{ $standard->model_no }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Serial No</label>
                                                            <input type="text" name="serial_no" class="form-control" value="{{ $standard->serial_no }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Manufacturer / Make</label>
                                                            <input type="text" name="manufacturer" class="form-control" value="{{ $standard->manufacturer }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Calibration Date</label>
                                                            <input type="date" name="calibration_date" class="form-control" value="{{ $standard->calibration_date ? $standard->calibration_date->format('Y-m-d') : '' }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Valid Upto</label>
                                                            <input type="date" name="valid_upto" class="form-control" value="{{ $standard->valid_upto ? $standard->valid_upto->format('Y-m-d') : '' }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Range (Min - Max dB)</label>
                                                            <div class="input-group">
                                                                <input type="number" step="any" name="range_min" class="form-control" value="{{ $standard->range_min }}">
                                                                <input type="number" step="any" name="range_max" class="form-control" value="{{ $standard->range_max }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Resolution (Least Count)</label>
                                                            <input type="text" name="resolution" class="form-control" value="{{ $standard->resolution ?? '0.1 dB' }}">
                                                        </div>
                                                        <div class="col-md-4 form-group">
                                                            <label class="font-weight-bold">Master Expanded Uncertainty (dB)</label>
                                                            <input type="number" step="any" name="expanded_uncertainty" class="form-control" value="{{ $standard->expanded_uncertainty ?? 0.26 }}">
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Master Accuracy / Error (dB)</label>
                                                            <input type="number" step="any" name="accuracy" class="form-control" value="{{ $standard->accuracy ?? 0.0 }}">
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Traceability</label>
                                                            <input type="text" name="traceability" class="form-control" value="{{ $standard->traceability }}">
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Work Instruction No</label>
                                                            <input type="text" name="cal_procedure" class="form-control" value="{{ $standard->cal_procedure ?? 'WI-SD-01' }}">
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <label class="font-weight-bold">Ref. Standard No</label>
                                                            <input type="text" name="ref_standard" class="form-control" value="{{ $standard->ref_standard ?? 'IS:9779:1981' }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary font-weight-bold">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4 text-muted">
                                        <i class="fas fa-volume-mute fa-2x mb-2 d-block text-secondary"></i>
                                        No Sound standards found. Click <strong>"Add New Sound Standard"</strong> to create one.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($standards->hasPages())
                    <div class="card-footer bg-white border-top py-2">
                        {{ $standards->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Create Modal -->
    <div class="modal fade" id="createSoundStandardModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="{{ route('standards.sound.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title font-weight-bold">
                            <i class="fas fa-plus-circle mr-1"></i> Add New Sound Standard (Calibrator Master)
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Standard Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="Sound Level Calibrator" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Equipment Name</label>
                                <input type="text" name="equipment_name" class="form-control" value="Sound Level Calibrator">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">SR / ID No</label>
                                <input type="text" name="sr_id_no" class="form-control" value="Q667864/PCSL_ENV_17">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Model No</label>
                                <input type="text" name="model_no" class="form-control" value="SC-942">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Serial No</label>
                                <input type="text" name="serial_no" class="form-control" placeholder="e.g. Q667864">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Manufacturer / Make</label>
                                <input type="text" name="manufacturer" class="form-control" value="Lutron">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Calibration Date</label>
                                <input type="date" name="calibration_date" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Valid Upto</label>
                                <input type="date" name="valid_upto" class="form-control" value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Range (Min - Max dB)</label>
                                <div class="input-group">
                                    <input type="number" step="any" name="range_min" class="form-control" value="94.0">
                                    <input type="number" step="any" name="range_max" class="form-control" value="114.0">
                                </div>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Resolution (Least Count)</label>
                                <input type="text" name="resolution" class="form-control" value="0.1 dB">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Master Expanded Uncertainty (dB)</label>
                                <input type="number" step="any" name="expanded_uncertainty" class="form-control" value="0.26">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Master Accuracy / Error (dB)</label>
                                <input type="number" step="any" name="accuracy" class="form-control" value="0.0">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Traceability</label>
                                <input type="text" name="traceability" class="form-control" value="Transcal Technologies LLP, Bengaluru">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Work Instruction No</label>
                                <input type="text" name="cal_procedure" class="form-control" value="WI-SD-01">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Ref. Standard No</label>
                                <input type="text" name="ref_standard" class="form-control" value="IS:9779:1981">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary font-weight-bold">
                            <i class="fas fa-save mr-1"></i> Save Sound Standard
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.toggle-status').on('change', function() {
            const switchEl = $(this);
            const url = switchEl.data('url');
            const label = switchEl.closest('.custom-switch').find('.status-label');

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        if (response.is_active) {
                            label.removeClass('text-secondary').addClass('text-success').text('Active');
                        } else {
                            label.removeClass('text-success').addClass('text-secondary').text('Inactive');
                        }
                    }
                },
                error: function() {
                    alert('Failed to update status.');
                    switchEl.prop('checked', !switchEl.prop('checked'));
                }
            });
        });
    });
</script>
@endpush
