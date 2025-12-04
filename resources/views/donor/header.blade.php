<!-- Header Component - FIXED -->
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
                    @php
                        $currentRoute = request()->route()->getName();
                    @endphp

                    <!-- Home -->
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('landingpageuser') }}">Home</a>
                    </li>

                    <!-- Donations - No Dropdown -->
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('donationuser') }}">Donations</a>
                    </li>

                    <!-- Gallery - No Dropdown -->
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('galleryuser') }}">Gallery</a>
                    </li>

                    <!-- About Us -->
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('aboutususer') }}">About Us</a>
                    </li>

                    <!-- Contents Dropdown -->
                    @if($currentRoute == 'landingpageuser' || $currentRoute == 'aboutususer')
                        <li class="nav-item dropdown">
                            <a class="nav-link text-white dropdown-toggle" href="#" id="contentsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Contents
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="contentsDropdown">
                                @if($currentRoute == 'landingpageuser')
                                    <!-- Home Page Contents -->
                                    <li><a class="dropdown-item" href="#mission">Our Mission</a></li>
                                    <li><a class="dropdown-item" href="#how-it-works">How It Works</a></li>
                                    <li><a class="dropdown-item" href="#partners">Our Partners</a></li>
                                    <li><a class="dropdown-item" href="#cta">Join Community</a></li>
                                @elseif($currentRoute == 'aboutususer')
                                    <!-- About Us Page Contents -->
                                    <li><a class="dropdown-item" href="#about">Who We Are</a></li>
                                    <li><a class="dropdown-item" href="#mission">What We Do</a></li>
                                    <li><a class="dropdown-item" href="#participate">How to Participate</a></li>
                                    <li><a class="dropdown-item" href="#goal">Our Goal</a></li>
                                    <li><a class="dropdown-item" href="#process">Our Process</a></li>
                                    <li><a class="dropdown-item" href="#values">Our Values</a></li>
                                    <li><a class="dropdown-item" href="#cta">Get Involved</a></li>
                                @endif
                            </ul>
                        </li>
                    @endif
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
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li class="notification-loading">Loading notifications...</li>
                </ul>
            </div>

            <!-- User Dropdown -->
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
                        <li><a class="dropdown-item" href="{{ route('donordashboard') }}">Donor Dashboard</a></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="dropdown-item" style="background-color: red; color: white; width: 100%; text-align: left; border: none;">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>
