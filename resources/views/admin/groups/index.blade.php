@extends('admin.admin_dashboard')
@section('title', 'User Groups')

@section('admin')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-layer-group mr-2 text-info"></i>User Groups</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.permissions.index') }}">Permissions</a></li>
                    <li class="breadcrumb-item active">Groups</li>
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

        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('admin.groups.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Create New Group
            </a>
            <a href="{{ route('admin.permissions.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Back to Permissions
            </a>
        </div>

        <div class="row">
            @forelse($groups as $group)
            <div class="col-md-4 mb-4">
                <div class="card card-outline card-info h-100">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-users mr-1"></i>
                            <strong>{{ $group->name }}</strong>
                        </h3>
                        <div class="card-tools">
                            <span class="badge badge-info">{{ $group->users_count }} member(s)</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-2">{{ $group->description ?? 'No description.' }}</p>

                        <h6 class="mb-1"><i class="fas fa-key mr-1 text-warning"></i>Granted Permissions:</h6>
                        @forelse($group->permissions as $perm)
                            <span class="badge badge-success mr-1 mb-1">{{ $perm->label }}</span>
                        @empty
                            <span class="text-muted small">No permissions granted yet.</span>
                        @endforelse
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.groups.edit', $group) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <form action="{{ route('admin.groups.destroy', $group) }}" method="POST"
                              onsubmit="return confirm('Delete group \'{{ $group->name }}\'? This will not delete the users.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash mr-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="callout callout-info text-center py-5">
                    <h5>No groups yet.</h5>
                    <p class="text-muted">Create a group to bundle users and assign permissions to them all at once.</p>
                    <a href="{{ route('admin.groups.create') }}" class="btn btn-info">
                        <i class="fas fa-plus mr-1"></i> Create First Group
                    </a>
                </div>
            </div>
            @endforelse
        </div>

    </div>
</section>
@endsection
