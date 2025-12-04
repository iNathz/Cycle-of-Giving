<!-- Sidebar - FIXED -->
<div class="sidebar">
    <div class="text-center mt-5">
        @if(Auth::check() && $auth->image)
            <img
                src="{{ asset('storage/' . $auth->image) }}"
                alt="User  Image"
                width="80"
                height="80"
                class="rounded-circle mb-2"
                id="profile-image-{{ $auth->id }}"
                style="cursor: pointer;"
                data-bs-toggle="modal"
                data-bs-target="#editUser Modal-{{ $auth->id }}">
        @else
            <img
                src="{{ asset('assets/logo.jpg') }}"
                alt="User  Image"
                width="80"
                height="80"
                class="rounded-circle mb-2"
                id="profile-image-{{ $auth->id }}"
                style="cursor: pointer;"
                data-bs-toggle="modal"
                data-bs-target="#editUser Modal-{{ $auth->id }}">
        @endif
    </div>
    <h4 class="text-center text-white mb-4">{{ ucwords(Auth::user()->name) }}</h4>
    <a href="{{route('recipientdashboard')}}">Dashboard</a>
    <a href="{{ route('editrecipient', Auth::user()->id) }}">Edit Profile</a>
    <a href="#" onclick="confirmDeactivate()">Deactivate Account</a>
    <form id="deactivateForm" action="{{ route('userdeactivateaccount', $auth->id) }}" method="POST" style="display: none;">
        @csrf
        @method('PUT')
    </form>
    <a href="#" onclick="confirmDelete()">Delete Account</a>
    <form id="deleteForm" action="{{ route('deleteaccount', $auth->id) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>
