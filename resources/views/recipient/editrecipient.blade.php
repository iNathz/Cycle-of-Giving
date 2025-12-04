<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Profile</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('faviconlogo.png') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<style>
    body {
        background-color: #f4f9f4;
        font-family: 'Arial', sans-serif;
        color: #34495e;
    }

    .navbar {
        transition: top 0.3s ease, opacity 0.3s ease;
        position: fixed;
        width: 100%;
        z-index: 1000;
        top: 0;
        opacity: 1;
    }

    .logo-text {
        font-size: 20px;
        margin-left: 10px;
    }

    .btn-primary {
        background-color: #196f38;
        border: none;
        padding: 12px 35px;
        font-size: 1.1rem;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #2c7a5b;
    }

    .sidebar {
        background-color: #000000;
        padding-top: 20px;
        margin-top: 70px;
        height: 100vh;
        position: fixed;
        width: 16.666667%; /* col-md-2 equivalent */
    }

    .sidebar a {
        padding: 10px 20px;
        text-decoration: none;
        color: #FEFBF6;
        display: block;
    }

    .sidebar a:hover {
        background-color: #2c7a5b;
        color: white;
    }

    .main-content {
        background-color: #ffffff;
        padding: 20px;
        min-height: 100vh;
        margin-left: 16.666667%; /* col-md-2 equivalent */
        margin-top: 50px;
    }

    .card {
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .card-body {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
    }

    .table td, .table th {
        vertical-align: middle;
        text-align: center;
    }

    .img {
        width: 100px;
        height: 100px;
    }

    div.dataTables_filter input {
        margin-bottom: 1rem;
    }

    .gallery {
        width: 250px;
    }

    .nav-link {
        color: #ffffff !important;
    }
    .nav-link:hover {
        color: #ffd000 !important;
    }

    .dropdown-menu {
        background-color: rgb(255, 255, 255);
    }

    .dropdown-item {
        color: rgb(0, 0, 0);
    }

    .badge {
        font-size: 0.9rem;
    }

    .bg-warning {
        background-color: #ffc107 !important;
    }

    .bg-danger {
        background-color: #dc3545 !important;
    }

    .bg-success {
        background-color: #28a745 !important;
    }

    .bg-primary {
        background-color: #007bff !important;
    }

    .bg-secondary {
        background-color: #6c757d !important;
    }

    .form {
        margin-top: 8%;
    }

    .password-container {
        position: relative;
        width: 100%; /* Ensure the container takes full width */
    }

    .eye-icon {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        z-index: 2; /* Ensure the icon is above the input */
    }

    .form-control {
        position: relative;
    }

    .form-label {
        margin-bottom: 0.5rem;
    }

    .text-danger {
        color: #dc3545;
    }

    .img-thumbnail {
        width: 100px;
        height: 100px;
    }

    .rounded-circle {
        border-radius: 50%;
    }

    .text-center {
        text-align: center;
    }

    .mt-5 {
        margin-top: 3rem;
    }

    .mb-4 {
        margin-bottom: 1.5rem;
    }

    .mb-2 {
        margin-bottom: 0.5rem;
    }

    .mt-3 {
        margin-top: 1rem;
    }

    .justify-content-center {
        justify-content: center;
    }

    .align-items-center {
        align-items: center;
    }

    .d-flex {
        display: flex;
    }

    .dropdown-menu-end {
        right: 0;
        left: auto;
    }

    .container-fluid {
        padding-left: 0;
        padding-right: 0;
    }

    .row {
        margin-left: 0;
        margin-right: 0;
    }

    .col-md-2 {
        padding-left: 0;
        padding-right: 0;
    }

    .col-md-10 {
        padding-left: 0;
        padding-right: 0;
    }

    /* Account Actions Section */
    .account-actions {
        margin-top: 40px;
        border-top: 1px solid #e0e0e0;
        padding-top: 20px;
    }

    .account-actions h5 {
        color: #dc3545;
        margin-bottom: 20px;
    }

    .action-btn {
        width: 100%;
        margin-bottom: 10px;
        padding: 10px;
    }

    .btn-deactivate {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #212529;
    }

    .btn-delete {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }

    .btn-deactivate:hover {
        background-color: #e0a800;
        border-color: #d39e00;
    }

    .btn-delete:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }

    /* Notification Dropdown Styles */
    .dropdown-menu {
        max-height: 400px;
        overflow-y: auto;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    .dropdown-header {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #196f38;
        padding: 10px 15px;
        border-bottom: 1px solid #eee;
    }

    .dropdown-item {
        border-bottom: 1px solid #f0f0f0;
        word-wrap: break-word;
        line-height: 1.4;
    }

    .dropdown-item:last-child {
        border-bottom: none;
    }

    .notification-item {
        max-width: 100%;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .notification-item:hover {
        background-color: #f0f9f4;
        transform: translateX(2px);
    }

    .notification-title {
        font-weight: 600;
        color: #196f38;
        margin-bottom: 3px;
        font-size: 0.9rem;
        display: flex;
        justify-content: between;
        align-items: center;
    }

    .notification-message {
        color: #555;
        font-size: 0.85rem;
        line-height: 1.3;
        margin-bottom: 5px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .notification-time {
        font-size: 0.75rem;
        color: #888;
        text-align: right;
    }

    /* Mark as read button */
    .mark-all-read {
        background-color: #196f38;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 4px;
        font-size: 0.8rem;
        cursor: pointer;
        margin: 10px;
        width: calc(100% - 20px);
    }

    .mark-all-read:hover {
        background-color: #145a2e;
    }

    #notifCount {
        font-size: 0.7rem;
        padding: 3px 6px;
        min-width: 18px;
        height: 18px;
        font-weight: 600;
    }

    #notificationBell {
        transition: all 0.3s ease;
        position: relative;
        padding: 8px;
        border-radius: 50%;
    }

    #notificationBell:hover {
        background-color: rgba(255, 255, 255, 0.1);
        transform: scale(1.1);
    }

    #notificationBell.has-notifications {
        animation: pulse 2s infinite;
        color: #ffd700 !important;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.15); }
        100% { transform: scale(1); }
    }

    /* Custom scrollbar for dropdown */
    .dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }

    .dropdown-menu::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .dropdown-menu::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }

    .dropdown-menu::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Unread notification indicator
    .notification-item.unread {
        background-color: #f0f9f4;
        border-left: 3px solid #196f38;
    }

    .notification-item.unread .notification-title {
        color: #196f38;
        font-weight: 700;
    } */

    /* No notifications styling */
    .dropdown-menu .text-center {
        padding: 30px 15px;
        color: #999;
        font-style: italic;
        background-color: #fafafa;
    }

    /* Mark as read button */
    .mark-all-read {
        background-color: #196f38;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 4px;
        font-size: 0.8rem;
        cursor: pointer;
        margin: 10px;
        width: calc(100% - 20px);
    }

    .mark-all-read:hover {
        background-color: #145a2e;
    }

    /* Loading state */
    .notification-loading {
        text-align: center;
        padding: 20px;
        color: #999;
    }

    .notification-loading::after {
        content: 'Loading...';
        animation: dots 1.5s steps(4, end) infinite;
    }

    @keyframes dots {
        0%, 20% { content: 'Loading'; }
        40% { content: 'Loading.'; }
        60% { content: 'Loading..'; }
        80%, 100% { content: 'Loading...'; }
    }

    @media (max-width: 768px) {
        .dropdown-menu {
            width: 280px !important;
            max-width: 90vw;
            right: 0 !important;
            left: auto !important;
        }

        #notificationBell {
            margin-right: 10px;
        }
    }
</style>
<body>
    <!-- Header Section with Notification Bell -->
    <header>
        <nav class="navbar navbar-expand-lg" style="background-color: #196f38;">
            <div class="container-fluid">
                <span class="navbar-brand">
                    <a href="{{ route('landingpageuser') }}">
                        <img src="{{ asset('assets/navlogo.png') }}" alt="Cycle of Giving Logo" class="cyclelogo" style="width: 150px; height: 50px; margin-left: 12px;">
                    </a>
                </span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse align-items-center justify-content-center" id="navbarNav">
                    <ul class="navbar-nav text-center">
                        <li class="nav-item">
                            <a class="nav-link text-white" aria-current="page" href="{{route('landingpagerecipient')}}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{route('show_request')}}">Request</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{route('gallerypagerecipient')}}">Gallery</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{route('aboutuspagerecipient')}}">About Us</a>
                        </li>
                    </ul>
                </div>

                <!-- Notification Bell -->
                <div class="dropdown me-3">
                    <a href="#" id="notificationBell" data-bs-toggle="dropdown" aria-expanded="false" style="color:white; font-size:20px; position:relative;">
                        <i class="fa fa-bell"></i>
                        <span id="notifCount" class="badge bg-danger" style="position:absolute; top:-5px; right:-10px; display:none;">0</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" id="notifList">
                        <li class="dropdown-header d-flex justify-content-between align-items-center">
                            <span>Notifications</span>
                            <button class="btn btn-sm mark-all-read" onclick="markAllAsRead()">Mark All Read</button>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li class="notification-loading">Loading notifications...</li>
                    </ul>
                </div>

                <div class="d-flex align-items-center">
                    <div class="dropdown">
                        @if (Auth::check() && $auth->image)
                            <img src="{{ asset('storage/' . $auth->image) }}" alt="Authenticated Logo"
                                style="width: 40px; height: 40px; border-radius: 50%; margin-left: 15px; cursor: pointer; margin-right: 15px;"
                                id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        @else
                            <img src="{{ asset('assets/logo.jpg') }}" alt="Authenticated Logo"
                                style="width: 40px; height: 40px; border-radius: 50%; margin-left: 15px; cursor: pointer; margin-right: 15px;"
                                id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        @endif
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                            <li>
                                @if(Auth::user()->role == 'donor')
                                    <a class="dropdown-item" href="{{ route('donordashboard') }}">Donor Dashboard</a>
                                @elseif(Auth::user()->role == 'recipient')
                                    <a class="dropdown-item" href="{{ route('recipientdashboard') }}">Recipient Dashboard</a>
                                @else
                                    <a class="dropdown-item" href="{{ route('donordashboard') }}">Dashboard</a>
                                @endif
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="dropdown-item" style="background-color: red; color: white; width: 100%; text-align: left; border: none;">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="sidebar">
                    <div class="text-center mt-5">
                        @if(Auth::check() && $auth->image)
                            <img src="{{ asset('storage/' . $auth->image) }}" alt="User Image" width="80" height="80" class="rounded-circle mb-2">
                        @else
                            <img src="{{ asset('assets/logo.jpg') }}" alt="User Image" width="80" height="80" class="rounded-circle mb-2">
                        @endif
                    </div>
                    <h4 class="text-center text-white mb-4">{{ ucwords(Auth::user()->name) }}</h4>
                    <a href="{{route('recipientdashboard')}}">Dashboard</a>
                    <a href="{{ route('editrecipient', Auth::user()->id) }}">Edit Profile</a>
                    <a href="#" onclick="confirmDeactivate()">Deactivate Account</a>
                    <a href="#" onclick="confirmDelete()">Delete Account</a>
                </div>
                <div class="col-md-10 main-content">
                    @if (session('success'))
                        <script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: '{{ session('success') }}',
                                showConfirmButton: true,
                                timer: 3000
                            });
                        </script>
                    @endif
                    @if ($errors->any())
                        <script>
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: '{{ $errors->first() }}',
                                showConfirmButton: true,
                                timer: 3000
                            });
                        </script>
                    @endif

                    <div class="container form mt-5">
                        <form action="{{ route('updateuser', $user->id) }}" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label for="image" class="form-label">Image</label>
                                    <input type="file" class="form-control" id="image" name="image">
                                    @if ($user->image)
                                        <img src="{{ asset('storage/' . $user->image) }}" alt="User Image" class="img-thumbnail mt-2" style="width: 100px; height: 100px;">
                                    @endif
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}" maxlength="40" oninput="validateName(this)">
                                    <small id="nameError" class="text-danger"></small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" oninput="validateEmail(this)">
                                    <small id="emailError" class="text-danger"></small>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="address" class="form-label">Address</label>
                                    <input type="text" class="form-control" id="address" name="address" value="{{ $user->address }}" maxlength="50" oninput="validateAddress(this)">
                                    <small id="addressError" class="text-danger"></small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label for="age" class="form-label">Age</label>
                                    <input type="text" class="form-control" id="age" name="age" value="{{ $user->age }}" oninput="validateAge(this)">
                                    <small id="ageError" class="text-danger"></small>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select class="form-select" id="gender" name="gender" required>
                                        <option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="others" {{ $user->gender == 'others' ? 'selected' : '' }}>Others</option>
                                    </select>
                                    <small id="genderError" class="text-danger"></small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label for="password" class="form-label">New Password (optional)</label>
                                    <div class="password-container">
                                        <input type="password" class="form-control" id="password" name="password" placeholder="*****">
                                        <i class="far fa-eye eye-icon" id="togglePassword"></i>
                                    </div>
                                    <small id="passwordError" class="text-danger"></small>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                    <div class="password-container">
                                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="*****">
                                        <i class="far fa-eye eye-icon" id="toggleConfirmPassword"></i>
                                    </div>
                                    <small id="confirmPasswordError" class="text-danger"></small>
                                </div>
                            </div>

                            <div class="row justify-content-center">
                                <div class="col-md-6">
                                    <label for="contact" class="form-label">Contact</label>
                                    <input type="tel" class="form-control" id="contact" name="contact" value="{{ $user->contact }}" oninput="validateContact(this)" maxlength="11">
                                    <small id="contactError" class="text-danger"></small>
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary mt-3">Update Profile</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Hidden Forms for Deactivate and Delete Actions -->
    <form id="deactivateForm" action="{{ route('userdeactivateaccount', $auth->id) }}" method="POST" style="display: none;">
        @csrf
        @method('PUT')
    </form>

    <form id="deleteForm" action="{{ route('deleteaccount', $auth->id) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        // Notification Functions - Added from donor dashboard
        document.addEventListener("DOMContentLoaded", function() {
            loadNotifications();

            function loadNotifications() {
                fetch("{{ route('notifications.show') }}")
                    .then(res => res.json())
                    .then(data => {
                        let notifList = document.getElementById("notifList");
                        let notifCount = document.getElementById("notifCount");
                        let notificationBell = document.getElementById("notificationBell");

                        // Clear existing notifications but keep the header structure
                        notifList.innerHTML = `
                            <li class="dropdown-header d-flex justify-content-between align-items-center">
                                <span>Notifications</span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                        `;

                        // Show all notifications
                        if (data.notifications.length > 0) {
                            data.notifications.forEach(n => {
                                const notificationItem = document.createElement('li');
                                notificationItem.className = 'dropdown-item notification-item';
                                if (!n.read_at) {
                                    notificationItem.classList.add('unread');
                                }
                                notificationItem.innerHTML = `
                                    <div class="notification-title">${n.title}</div>
                                    <div class="notification-message">${n.message}</div>
                                    <div class="notification-time">${formatTime(n.created_at)}</div>
                                `;
                                notifList.appendChild(notificationItem);
                            });

                            // Add bell animation if there are unread notifications
                            if (data.unreadCount > 0) {
                                notificationBell.classList.add('has-notifications');
                            }
                        } else {
                            const noNotifications = document.createElement('li');
                            noNotifications.className = 'text-center py-3';
                            noNotifications.textContent = 'No notifications';
                            notifList.appendChild(noNotifications);
                        }

                        // Show unread count in badge
                        if (data.unreadCount > 0) {
                            notifCount.innerText = data.unreadCount;
                            notifCount.style.display = "inline";
                        } else {
                            notifCount.style.display = "none";
                            notificationBell.classList.remove('has-notifications');
                        }
                    })
                    .catch(error => {
                        console.error('Error loading notifications:', error);
                });
            }

            function formatTime(dateString) {
                const date = new Date(dateString);
                const now = new Date();
                const diffInHours = (now - date) / (1000 * 60 * 60);

                if (diffInHours < 1) {
                    return 'Just now';
                } else if (diffInHours < 24) {
                    return `${Math.floor(diffInHours)} hours ago`;
                } else {
                    return `${Math.floor(diffInHours / 24)} days ago`;
                }
            }

            document.getElementById("notificationBell").addEventListener("click", function() {
                // Mark notifications as read
                fetch("{{ route('notifications.read') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    }
                }).then(() => {
                    document.getElementById("notifCount").style.display = "none";
                    document.getElementById("notificationBell").classList.remove('has-notifications');
                });
            });

            // Auto-refresh notifications every 30 seconds
            setInterval(loadNotifications, 30000);
        });

        function markAllAsRead() {
            fetch("{{ route('notifications.read') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                }
            }).then(() => {
                document.getElementById("notifCount").style.display = "none";
                document.getElementById("notificationBell").classList.remove('has-notifications');
                loadNotifications();
            });
        }

        // Function to validate the Name field
        function validateName(input) {
            const nameError = document.getElementById('nameError');
            const regex = /^[A-Za-z\s]+$/;
            if (!regex.test(input.value)) {
                nameError.textContent = 'Name should only contain letters and spaces.';
                input.value = input.value.replace(/[^A-Za-z\s]/g, '');
            } else {
                nameError.textContent = '';
            }
        }

        // Function to validate email domain
        function validateEmail(input) {
            const emailError = document.getElementById('emailError');
            const emailValue = input.value.trim();
            const validDomains = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'aol.com', 'icloud.com', 'phinmaed.com'];
            if (emailValue === '') {
                emailError.textContent = 'Email address is required.';
                return;
            }
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailValue)) {
                emailError.textContent = 'Please enter a valid email format (e.g., user@example.com).';
                return;
            }
            const domain = emailValue.split('@')[1];
            if (domain && !validDomains.includes(domain.toLowerCase())) {
                emailError.textContent = 'Invalid email provider. Please use a valid email (e.g., Gmail, Yahoo) or your university email.';
            } else {
                emailError.textContent = '';
            }
        }

        // Function to validate the Address field
        function validateAddress(input) {
            const addressError = document.getElementById('addressError');
            const regex = /^[A-Za-z0-9\s,]+$/;
            if (!regex.test(input.value)) {
                addressError.textContent = 'Address should only contain letters, numbers, spaces, and commas.';
                input.value = input.value.replace(/[^A-Za-z0-9\s,]/g, '');
            } else {
                addressError.textContent = '';
            }
        }

        // **MODIFIED FUNCTION TO VALIDATE PHILIPPINE CONTACT NUMBER**
        function validateContact(input) {
            const contactError = document.getElementById('contactError');
            let contactValue = input.value;

            // 1. Sanitize the input: allow only numbers and limit to 11 digits
            contactValue = contactValue.replace(/\D/g, ''); // Remove non-digits
            if (contactValue.length > 11) {
                contactValue = contactValue.slice(0, 11);
            }
            input.value = contactValue; // Update the field with the sanitized value

            // 2. Perform validation if there is input
            if (contactValue.length === 0) {
                contactError.textContent = ''; // Clear error if the field is empty
                return;
            }

            // 3. Check if it starts with "09"
            if (!contactValue.startsWith('09')) {
                contactError.textContent = 'Invalid format. Number must start with "09".';
            }
            // 4. Check if it has exactly 11 digits
            else if (contactValue.length !== 11) {
                contactError.textContent = 'Invalid length. Number must be exactly 11 digits.';
            }
            // 5. If all checks pass, clear the error
            else {
                contactError.textContent = '';
            }
        }

        // Function to validate the Age field
        function validateAge(input) {
            const ageError = document.getElementById('ageError');
            let age = input.value.trim();
            if (/[^0-9]/.test(age)) {
                ageError.textContent = 'Age must be a number. Special characters and letters are not allowed.';
                input.value = age.replace(/[^0-9]/g, '');
                return;
            }
            if (age === '') {
                ageError.textContent = '';
                return;
            }
            const ageNumber = parseInt(age, 10);
            if (ageNumber < 1 || ageNumber > 99) {
                ageError.textContent = 'Age must be between 1 and 99.';
                input.value = Math.max(1, Math.min(99, ageNumber));
            } else {
                ageError.textContent = '';
            }
        }

        // Function to validate the entire form on submission
        function validateForm() {
            let isValid = true;

            // Validate Name
            const nameInput = document.getElementById('name');
            validateName(nameInput);
            if (document.getElementById('nameError').textContent !== '') {
                isValid = false;
            }

            // Add Email Validation check
            const emailInput = document.getElementById('email');
            validateEmail(emailInput);
            if (document.getElementById('emailError').textContent !== '') {
                isValid = false;
            }

            // Validate Address
            const addressInput = document.getElementById('address');
            validateAddress(addressInput);
            if (document.getElementById('addressError').textContent !== '') {
                isValid = false;
            }

            // Validate Contact
            const contactInput = document.getElementById('contact');
            validateContact(contactInput);
            if (document.getElementById('contactError').textContent !== '') {
                isValid = false;
            }

            // Validate Age
            const ageInput = document.getElementById('age');
            validateAge(ageInput);
            if (document.getElementById('ageError').textContent !== '') {
                isValid = false;
            }

            // Validate Password (if provided)
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('password_confirmation');
            if (passwordInput.value !== '' || confirmPasswordInput.value !== '') {
                if (passwordInput.value.length < 8) {
                    document.getElementById('passwordError').textContent = 'Password must be at least 8 characters long.';
                    isValid = false;
                } else if (passwordInput.value !== confirmPasswordInput.value) {
                    document.getElementById('confirmPasswordError').textContent = 'Passwords do not match.';
                    isValid = false;
                } else {
                    document.getElementById('passwordError').textContent = '';
                    document.getElementById('confirmPasswordError').textContent = '';
                }
            }

            return isValid;
        }

        // Toggle password visibility
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });

        // Toggle confirm password visibility
        const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
        const confirmPassword = document.querySelector('#password_confirmation');

        toggleConfirmPassword.addEventListener('click', function () {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });

        // Deactivate Account Confirmation
        function confirmDeactivate() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to undo this action!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, deactivate it!',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deactivateForm').submit();
                }
            });
        }

        // Delete Account Confirmation
        function confirmDelete() {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you really want to permanently delete this account?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteForm').submit();
                }
            });
        }
    </script>
</body>
</html>
