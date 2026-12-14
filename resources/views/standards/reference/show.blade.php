@extends('admin.admin_dashboard')

@section('title', 'Reference Standard Details')

@section('admin')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Reference Standard Details</h3>
                        <div class="card-tools">
                            <a href="{{ route('reference-standards.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                            <a href="{{ route('reference-standards.edit', $referenceStandard->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">ID</th>
                                <td>{{ $referenceStandard->id }}</td>
                            </tr>
                            <tr>
                                <th>Reference Standard</th>
                                <td>{{ $referenceStandard->reference_standard }}</td>
                            </tr>
                            <tr>
                                <th>Work Instruction Number</th>
                                <td>{{ $referenceStandard->work_instruction_number }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $referenceStandard->description ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($referenceStandard->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
{{--                            <tr>--}}
{{--                                <th>Created At</th>--}}
{{--                                <td>{{ $standard->created_at ? $standard->created_at->format('d-m-Y H:i') : 'N/A' }}</td>--}}
{{--                            </tr>--}}
{{--                            <tr>--}}
{{--                                <th>Last Updated</th>--}}
{{--                                <td>{{ $standard->udpated_at ? $standard->udpated_at->format('d-m-Y H:i') : 'N/A' }}</td>--}}
{{--                                <td>{{ $referenceStandard->updated_at->format('d-m-Y H:i:s') }}</td>--}}
{{--                            </tr>--}}
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
