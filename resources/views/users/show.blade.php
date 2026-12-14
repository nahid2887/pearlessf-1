<!-- Modal -->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white" id="userModalLabel">
                    <i class="fas fa-user-circle"></i> User Profile
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <!-- Profile Image -->
                        <div class="card card-primary card-outline">
                            <div class="card-body box-profile">
                                <div class="text-center">
                                    @php
                                        $userPhoto = $user && $user->photo ? asset('storage/' . $user->photo) : null;
                                        $firstLetter = $user ? strtoupper(substr($user->name, 0, 1)) : 'U';
                                    @endphp

                                    @if($userPhoto && file_exists(public_path(str_replace('/storage/', '/storage/', parse_url($userPhoto, PHP_URL_PATH)))))
                                        <div class="circular-frame-modal mx-auto">
                                            <img src="{{ $userPhoto }}" alt="{{ $user->name }}">
                                        </div>
                                    @else
                                        <div class="letter-avatar-modal mx-auto">
                                            {{ $firstLetter }}
                                        </div>
                                    @endif
                                </div>

                                <h3 class="profile-username text-center">{{ $user->name }}</h3>
                                <p class="text-muted text-center">
                                    @if($user->role === 'admin')
                                        <span class="badge badge-danger">Administrator</span>
                                    @elseif($user->role === 'agent')
                                        <span class="badge badge-warning">Agent</span>
                                    @else
                                        <span class="badge badge-info">User</span>
                                    @endif
                                </p>

                                <ul class="list-group list-group-unbordered mb-3">
                                    <li class="list-group-item">
                                        <b><i class="fas fa-envelope"></i> Email</b>
                                        <a class="float-right">{{ $user->email }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b><i class="fas fa-phone"></i> Phone</b>
                                        <a class="float-right">{{ $user->phone ?? 'N/A' }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b><i class="fas fa-map-marker-alt"></i> Address</b>
                                        <a class="float-right">{{ $user->address ?? 'N/A' }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b><i class="fas fa-calendar"></i> Joined</b>
                                        <a class="float-right">{{ $user->created_at->format('M d, Y') }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b><i class="fas fa-toggle-on"></i> Status</b>
                                        <a class="float-right">
                                            @if($user->status === 'active')
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <!-- About Me Box -->
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-info-circle"></i> About Me
                                </h3>
                            </div>
                            <div class="card-body">
                                <strong><i class="fas fa-graduation-cap mr-1"></i> Education</strong>
                                <p class="text-muted">{{ $user->education ?? 'No education information provided.' }}</p>
                                <hr>

                                <strong><i class="fas fa-code mr-1"></i> Skills</strong>
                                <p class="text-muted">
                                    @if($user->skills)
                                        @php
                                            $skills = explode(',', $user->skills);
                                        @endphp
                                        @foreach($skills as $skill)
                                            <span class="badge badge-info skill-badge">{{ trim($skill) }}</span>
                                        @endforeach
                                    @else
                                        No skills information provided.
                                    @endif
                                </p>
                                <hr>

                                <strong><i class="fas fa-clock mr-1"></i> Last Updated</strong>
                                <p class="text-muted">{{ $user->updated_at->format('M d, Y - h:i A') }}</p>
                            </div>
                        </div>

                        <!-- Stats Boxes -->
                        <div class="row">
                            <div class="col-lg-4 col-6">
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3>{{ $user->calibrations_count ?? 0 }}</h3>
                                        <p>Total Calibrations</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-microscope"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-6">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h3>{{ $user->ongoing_count ?? 0 }}</h3>
                                        <p>Ongoing</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-spinner"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-6">
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <h3>{{ $user->visits_count ?? 0 }}</h3>
                                        <p>Total Site Visits</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-building"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Circular Frame for Modal */
    .circular-frame-modal {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        overflow: hidden;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .circular-frame-modal img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    /* Letter Avatar for Modal */
    .letter-avatar-modal {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        font-weight: bold;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .skill-badge {
        margin: 3px;
        padding: 5px 10px;
        font-size: 12px;
    }

    .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }

    .small-box {
        margin-bottom: 15px;
    }
</style>

<script>
    $(document).ready(function() {
        $('#userModal').modal('show');

        // Close modal on backdrop click
        $('#userModal').on('hidden.bs.modal', function () {
            window.location.href = "{{ route('users.manage') }}";
        });
    });
</script>
