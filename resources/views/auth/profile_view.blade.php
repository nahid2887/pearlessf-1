@php
    $roleName = ucfirst($profileData->role ?? Auth::user()->role ?? 'user');
    $homeRoute = match ($profileData->role ?? Auth::user()->role ?? 'user') {
        'admin' => route('admin.dashboard'),
        'agent' => route('agent.dashboard'),
        default => route('user.dashboard'),
    };
@endphp
@extends('admin.admin_dashboard')
@section('title', $roleName . ' Profile')

@section('admin')

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ $roleName }} Profile</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ $homeRoute }}">{{ $roleName }} Dashboard</a></li>
                        <li class="breadcrumb-item active">{{ $roleName }} Profile</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <!-- Profile Image -->
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                                @php
                                    $user = Auth::user();
                                    $userPhoto = $user && $user->photo ? asset('storage/' . $user->photo) : null;
                                    $firstLetter = $user ? strtoupper(substr($user->name, 0, 1)) : 'U';
                                @endphp

                                @if($userPhoto && file_exists(public_path(str_replace('/storage/', '/storage/', parse_url($userPhoto, PHP_URL_PATH)))))
                                    <div class="circular-frame-profile mx-auto">
                                        <img id="profilePhoto" src="{{ $userPhoto }}" alt="{{ $user->name }}">
                                    </div>
                                @else
                                    <div class="letter-avatar-profile mx-auto">
                                        {{ $firstLetter }}
                                    </div>
                                @endif
                            </div>

                            <h3 class="profile-username text-center">{{ $profileData->name }}</h3>
                            <p class="text-muted text-center">
                                @if($profileData->role === 'admin')
                                    <span class="badge badge-danger">Administrator</span>
                                @elseif($profileData->role === 'agent')
                                    <span class="badge badge-warning">Agent</span>
                                @else
                                    <span class="badge badge-info">User</span>
                                @endif
                            </p>

                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap" style="gap: 4px;">
                                    <b>Member Since</b>
                                    <a class="text-right">{{ $profileData->created_at ? $profileData->created_at->format('M d, Y') : 'N/A' }}</a>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap" style="gap: 4px;">
                                    <b>Status</b>
                                    <a>
                                        @if($profileData->status === 'active')
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap" style="gap: 4px;">
                                    <b>Email</b>
                                    <a class="text-break">{{ $profileData->email }}</a>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap" style="gap: 4px;">
                                    <b>Phone</b>
                                    <a>{{ $profileData->phone ?? 'N/A' }}</a>
                                </li>
                            </ul>

                            <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-block">
                                <i class="fas fa-edit"></i> Edit Profile
                            </a>
                        </div>
                    </div>

                    <!-- About Me Box -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">About Me</h3>
                        </div>
                        <div class="card-body">
                            <strong><i class="fas fa-book mr-1"></i> Education</strong>
                            <p class="text-muted">{{ !empty($profileData->education) ? $profileData->education : 'N/A' }}</p>
                            <hr>
                            <strong><i class="fas fa-map-marker-alt mr-1"></i> Location</strong>
                            <p class="text-muted">{{ !empty($profileData->address) ? $profileData->address : 'N/A' }}</p>
                            <hr>
                            <strong><i class="fas fa-pencil-alt mr-1"></i> Skills</strong>
                            <p class="text-muted">{{ !empty($profileData->skills) ? $profileData->skills : 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item">
                                    <a class="nav-link active" href="#activity" data-toggle="tab">
                                        <i class="fas fa-chart-line"></i> Activity
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="active tab-pane" id="activity">
                                    <div class="row">
                                        <div class="col-lg-3 col-6">
                                            <div class="small-box bg-info">
                                                <div class="inner">
                                                    <h3>150</h3>
                                                    <p>Total Calibration</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-bag"></i>
                                                </div>
                                                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-6">
                                            <div class="small-box bg-success">
                                                <div class="inner">
                                                    <h3>10</h3>
                                                    <p>Ongoing</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-stats-bars"></i>
                                                </div>
                                                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-6">
                                            <div class="small-box bg-warning">
                                                <div class="inner">
                                                    <h3>44</h3>
                                                    <p>Total Site Visits</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-person-add"></i>
                                                </div>
                                                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-6">
                                            <div class="small-box bg-danger">
                                                <div class="inner">
                                                    <h3>65</h3>
                                                    <p>Unique Visitors</p>
                                                </div>
                                                <div class="icon">
                                                    <i class="ion ion-pie-graph"></i>
                                                </div>
                                                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .circular-frame-profile {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            overflow: hidden;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border: 3px solid #007bff;
            margin: 0 auto;
        }

        .circular-frame-profile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .letter-avatar-profile {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border: 3px solid #007bff;
            margin: 0 auto;
        }

        .mx-auto {
            margin-left: auto !important;
            margin-right: auto !important;
        }

        .btn-block {
            display: block;
            width: 100%;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .circular-frame-profile,
            .letter-avatar-profile {
                width: 80px;
                height: 80px;
                font-size: 32px;
            }

            .profile-username {
                font-size: 18px;
            }

            .list-group-item {
                font-size: 13px;
            }
        }
    </style>

@endsection
