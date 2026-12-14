@extends('admin.admin_dashboard')
@section('title', 'User Permissions — ' . $user->name)

@section('admin')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-user-shield mr-2 text-primary"></i>
                    Permissions: <strong>{{ $user->name }}</strong>
                </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.permissions.index') }}">Permissions</a></li>
                    <li class="breadcrumb-item active">{{ $user->name }}</li>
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

            {{-- ===== Left: User Card ===== --}}
            <div class="col-md-4">
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-user mr-1"></i>User Info</h3>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            @if($user->photo_url)
                                <img src="{{ $user->photo_url }}" class="img-circle elevation-2" width="80" height="80" alt="{{ $user->name }}">
                            @else
                                <div class="img-circle elevation-2 d-flex align-items-center justify-content-center mx-auto"
                                     style="width:80px;height:80px;background:linear-gradient(135deg,#667eea,#764ba2);font-size:2rem;color:#fff;">
                                    {{ $user->initial }}
                                </div>
                            @endif
                        </div>
                        <h4 class="mb-0">{{ $user->name }}</h4>
                        <p class="text-muted">{{ $user->email }}</p>
                        <p>{!! $user->role_badge !!} {!! $user->status_badge !!}</p>
                    </div>
                </div>

                {{-- Groups this user is in --}}
                <div class="card card-outline card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-users mr-1"></i>User's Groups</h3>
                        <div class="card-tools">
                            <a href="{{ route('admin.groups.index') }}" class="btn btn-xs btn-info">Manage Groups</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($groups->whereIn('id', $userGroups) as $grp)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-layer-group mr-1 text-info"></i>{{ $grp->name }}</span>
                                    <span class="badge badge-info badge-pill">{{ $grp->permissions->count() }} perms</span>
                                </li>
                            @empty
                                <li class="list-group-item text-muted small">Not a member of any group.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            {{-- ===== Right: Permission Toggles ===== --}}
            <div class="col-md-8">
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-key mr-1"></i>Direct Permission Grants
                        </h3>
                        <small class="text-muted ml-2">Check to grant, uncheck to revoke. Save all at once.</small>
                    </div>
                    <form action="{{ route('admin.permissions.sync-user', $user) }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                @foreach($permissions as $perm)
                                @php
                                    $isGrantedDirect = in_array($perm->id, $grantedIds);
                                    $isGrantedViaGroup = in_array($perm->id, $groupGrantedIds);
                                @endphp
                                <div class="col-md-6 mb-3">
                                    <div class="card mb-0 {{ $isGrantedDirect ? 'border-success' : ($isGrantedViaGroup ? 'border-info' : 'border-secondary') }}"
                                         style="border-left: 4px solid;">
                                        <div class="card-body py-2 px-3">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox"
                                                       class="custom-control-input"
                                                       id="perm_{{ $perm->id }}"
                                                       name="permissions[]"
                                                       value="{{ $perm->id }}"
                                                       {{ $isGrantedDirect ? 'checked' : '' }}>
                                                <label class="custom-control-label font-weight-bold" for="perm_{{ $perm->id }}">
                                                    {{ $perm->label }}
                                                </label>
                                            </div>
                                            <small class="text-muted d-block mt-1">{{ $perm->description }}</small>
                                            @if($isGrantedViaGroup && !$isGrantedDirect)
                                                <small class="text-info d-block mt-1">
                                                    <i class="fas fa-users mr-1"></i>Already granted via group
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="card-footer d-flex flex-wrap" style="gap: 8px;">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save mr-1"></i> Save Permission Changes
                            </button>
                            <a href="{{ route('admin.permissions.index') }}" class="btn btn-default">
                                <i class="fas fa-arrow-left mr-1"></i> Back to All Users
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
