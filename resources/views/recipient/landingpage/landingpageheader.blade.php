<header>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('landingpagerecipient') }}">
                <img src="{{ asset('assets/navlogo.png') }}" alt="Cycle of Giving Logo" class="cyclelogo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link text-white" aria-current="page" href="{{ route('landingpagerecipient') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('show_request') }}">Request</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('gallerypagerecipient') }}">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('aboutuspagerecipient') }}">About Us</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Contents
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#mission">Our Mission</a></li>
                            <li><a class="dropdown-item" href="#how-it-works">How It Works</a></li>
                            <li><a class="dropdown-item" href="#partners">Our Partners</a></li>
                            <li><a class="dropdown-item" href="#cta">Join Us</a></li>
                        </ul>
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
                        <img src="{{ asset('storage/' . $auth->image) }}" alt="User Avatar" class="user-avatar dropdown-toggle" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                    @else
                        <img src="{{ asset('assets/logo.jpg') }}" alt="Default Avatar" class="user-avatar dropdown-toggle" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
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
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item logout-button">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>
