<!-- Modal -->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white" id="userModalLabel">
                    <i class="fas fa-user-circle"></i> User Profile - {{ $user->name }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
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
                                        <b>Email</b>
                                        <a class="float-right">{{ $user->email }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Phone</b>
                                        <a class="float-right">{{ $user->phone ?? 'N/A' }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Address</b>
                                        <a class="float-right">{{ $user->address ?? 'N/A' }}</a>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Status</b>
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
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">About Me</h3>
                            </div>
                            <div class="card-body">
                                <strong>Education</strong>
                                <p class="text-muted">{{ $user->education ?? 'No education information provided.' }}</p>
                                <hr>
                                <strong>Skills</strong>
                                <p class="text-muted">{{ $user->skills ?? 'No skills information provided.' }}</p>
                                <hr>
                                <strong>Member Since</strong>
                                <p class="text-muted">{{ $user->created_at->format('M d, Y') }}</p>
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
    .circular-frame-modal {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        overflow: hidden;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .circular-frame-modal img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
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
    }
    .mx-auto {
        margin-left: auto !important;
        margin-right: auto !important;
    }
</style>

<script>
    $(document).ready(function() {
        $('#userModal').modal('show');
        $('#userModal').on('hidden.bs.modal', function () {
            $('#userModal').remove();
        });
    });
</script>
