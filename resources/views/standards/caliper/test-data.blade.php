{{-- resources/views/standards/caliper/test-data.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Caliper Standard Deviations & Slip Sizes')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1 class="card-title">
                            <i class="fas fa-table text-primary mr-2"></i> Master Slip Sizes &amp; Deviations (Std.)
                        </h1>
                        <span class="badge badge-light border ml-2 text-monospace">{{ $standard->name }} ({{ $standard->sr_id_no }})</span>
                    </div>
                    <div>
                        <a href="{{ route('standards.caliper.show', $standard->id) }}" class="btn btn-secondary btn-sm font-weight-bold shadow-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Standard Details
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

            <div class="card shadow-sm border" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h5 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fas fa-database text-info mr-1"></i> Slip Gauge Nominal Sizes &amp; Certified Deviations
                        </h5>
                        <small class="text-muted d-block">These values are automatically used as standard reference points when creating Digital Caliper Certificates.</small>
                    </div>
                    <span class="badge badge-primary px-3 py-2 font-weight-bold" style="font-size: 13px;">
                        Total {{ $standard->testData->count() }} Points Stored
                    </span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 650px; overflow-y: auto;">
                        <table class="table table-hover table-striped table-bordered mb-0 text-center" style="font-size: 13px;">
                            <thead class="thead-light sticky-top" style="z-index: 10;">
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Nominal Size (mm)</th>
                                <th>Slip Size Label</th>
                                <th>Deviation (µm)</th>
                                <th>Deviation (mm)</th>
                                <th class="bg-primary text-white">Std. Value from Master Cert (mm)</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($standard->testData as $idx => $pt)
                                <tr>
                                    <td class="font-weight-bold text-muted">{{ $idx + 1 }}</td>
                                    <td class="font-weight-bold text-dark">{{ number_format($pt->nominal_size, 4) }}</td>
                                    <td>
                                        <span class="badge badge-light border text-monospace px-2">
                                            {{ $pt->slip_size_label ?: number_format($pt->nominal_size, 1) }}
                                        </span>
                                    </td>
                                    <td class="{{ $pt->deviation_um >= 0 ? 'text-success' : 'text-danger' }} font-weight-bold">
                                        {{ $pt->deviation_um > 0 ? '+' : '' }}{{ number_format($pt->deviation_um, 3) }} µm
                                    </td>
                                    <td class="text-muted">
                                        {{ number_format($pt->deviation_mm, 6) }} mm
                                    </td>
                                    <td class="bg-light font-weight-bold text-primary font-monospace">
                                        {{ number_format($pt->standard_value, 6) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-muted">
                                        No deviation test data recorded for this standard master.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-light d-flex justify-content-between align-items-center py-3">
                    <span class="text-muted small"><i class="fas fa-info-circle text-info mr-1"></i> Formula: Std. Value (mm) = Nominal Size + (Deviation µm / 1000)</span>
                    <a href="{{ route('standards.caliper.show', $standard->id) }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
