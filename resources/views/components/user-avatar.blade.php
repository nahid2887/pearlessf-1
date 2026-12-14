@php
    $firstLetter = $user ? strtoupper(substr($user->name, 0, 1)) : 'U';
@endphp

@if($user && $user->photo && file_exists(public_path('storage/' . $user->photo)))
    <img src="{{ asset('storage/' . $user->photo) }}"
         class="img-circle elevation-2"
         alt="User Image"
         style="width: 160px; height: 160px; object-fit: cover;">
@else
    <div class="img-circle elevation-2 bg-primary d-flex align-items-center justify-content-center"
         style="width: 160px; height: 160px; font-size: 64px; font-weight: bold; margin: 0 auto;">
        {{ $firstLetter }}
    </div>
@endif
