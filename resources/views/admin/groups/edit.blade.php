@extends('admin.admin_dashboard')
@section('title', 'Edit Group — ' . $group->name)

@section('admin')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-edit mr-2 text-info"></i>
                    Edit Group: <strong>{{ $group->name }}</strong>
                </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.groups.index') }}">Groups</a></li>
                    <li class="breadcrumb-item active">{{ $group->name }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            </div>
        @endif

        <div class="row">

            {{-- ===== Left: Group details + Permissions ===== --}}
            <div class="col-md-5">

                {{-- Group Info --}}
                <div class="card card-outline card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Group Details</h3>
                    </div>
                    <form action="{{ route('admin.groups.update', $group) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="card-body">
                            <div class="form-group">
                                <label>Group Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $group->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description', $group->description) }}</textarea>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-info btn-sm">
                                <i class="fas fa-save mr-1"></i>Update Group Info
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Group Permissions --}}
                <div class="card card-outline card-warning">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-key mr-1"></i>Group Permissions</h3>
                    </div>
                    <form action="{{ route('admin.groups.sync', $group) }}" method="POST">
                        @csrf
                        <div class="card-body">
                            @foreach($permissions as $perm)
                            @php $isGranted = in_array($perm->id, $grantedIds); @endphp
                            <div class="custom-control custom-switch mb-3">
                                <input type="checkbox"
                                       class="custom-control-input"
                                       id="gperm_{{ $perm->id }}"
                                       name="permissions[]"
                                       value="{{ $perm->id }}"
                                       {{ $isGranted ? 'checked' : '' }}>
                                <label class="custom-control-label" for="gperm_{{ $perm->id }}">
                                    <strong>{{ $perm->label }}</strong>
                                    <br><small class="text-muted">{{ $perm->description }}</small>
                                </label>
                            </div>
                            @endforeach
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-warning btn-sm">
                                <i class="fas fa-save mr-1"></i>Save Group Permissions
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ===== Right: Members ===== --}}
            <div class="col-md-7">
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-users mr-1"></i>Group Members
                            <span class="badge badge-success ml-1">{{ count($memberIds) }}</span>
                        </h3>
                    </div>
                    <form action="{{ route('admin.groups.sync-members', $group) }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <input type="text" id="memberSearch" class="form-control mb-3" placeholder="Search users…">
                            <div style="max-height: 400px; overflow-y: auto;" id="memberList">
                                @foreach($allUsers as $u)
                                @php $isMember = in_array($u->id, $memberIds); @endphp
                                <div class="custom-control custom-checkbox mb-2 member-row"
                                     data-name="{{ strtolower($u->name) }} {{ strtolower($u->email) }}">
                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="member_{{ $u->id }}"
                                           name="members[]"
                                           value="{{ $u->id }}"
                                           {{ $isMember ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="member_{{ $u->id }}">
                                        <strong>{{ $u->name }}</strong>
                                        <small class="text-muted ml-1">{{ $u->email }}</small>
                                        {!! $u->role_badge !!}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-users-cog mr-1"></i>Save Members
                            </button>
                            <a href="{{ route('admin.groups.index') }}" class="btn btn-default btn-sm">
                                <i class="fas fa-arrow-left mr-1"></i>Back to Groups
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@push('scripts')
<script>
    document.getElementById('memberSearch').addEventListener('keyup', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('.member-row').forEach(row => {
            row.style.display = row.dataset.name.includes(q) ? '' : 'none';
        });
    });
</script>
@endpush

@endsection
