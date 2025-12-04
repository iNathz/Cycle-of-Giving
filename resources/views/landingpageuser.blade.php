<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, proxy-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />

    <title>Cycle of Giving - Home</title>

    <link rel="icon" type="image/png" href="{{ asset('faviconlogo.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

    <!-- Add Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Add SweetAlert2 for notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* General Body & HTML Styles */
        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: #f4f9f4;
            font-family: 'Arial', sans-serif;
            color: #34495e;
            padding-top: 70px; /* Prevents navbar from covering content */
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background-color: #196f38;
        }

        .cyclelogo {
            width: 150px;
            height: 50px;
        }

        .nav-link:hover {
            color: #ffd000 !important;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-left: 15px;
            cursor: pointer;
        }

        .logout-button {
            background-color: red !important;
            color: white !important;
            width: 100%;
            text-align: left;
            border: none;
        }

        /* Hero Section */
        .hero-section {
            background-color: #ffffff;
            padding: 100px 0;
            border-radius: 15px;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: bold;
            color: #2c3e50;
        }

        .hero-section p {
            font-size: 1.2rem;
            color: #34495e;
            line-height: 1.8;
            text-align: justify;
        }

        .logo {
            max-width: 500px;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-left: 100px;
        }

        /* Buttons */
        .btn-primary {
            background-color: #196f38;
            border: none;
            padding: 12px 35px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #ffd000;
        }

        .btn-secondary {
            background-color: #ffd000;
            color: #2c3e50;
            border: none;
            padding: 12px 35px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #196f38;
            color: white;
        }

        /* Section Styles */
        .section-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #000000;
            margin-bottom: 30px;
            text-align: center;
        }

        .mission-section,
        .impact-section,
        .how-it-works,
        .testimonials-section,
        .partners-section,
        .cta-section {
            padding: 80px 0;
        }

        /* Mission Section */
        .mission-section {
            position: relative;
            background-color: #196f38;
            overflow: hidden;
        }

        .mission-section .container {
            position: relative;
            z-index: 1;
        }

        .mission-section h2 {
            color: #ffffff;
        }

        .mission-section p {
            color: #fff;
            text-align: center;
            font-size: 1.1rem;
        }

        /* How It Works Section */
        .how-it-works {
            background-color: #ffffff;
        }

        .how-it-works h2 {
            color: #196f38;
        }

        .how-it-works .step {
            text-align: center;
            padding: 30px;
            border-radius: 15px;
            background-color: #196f38;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .how-it-works .step:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .how-it-works .step h3 {
            font-size: 1.75rem;
            font-weight: bold;
            color: #ffffff;
            margin-bottom: 20px;
        }

        .how-it-works p,
        .role-card p {
            color: #ffffff;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        /* Role Cards */
        .role-cards {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
        }

        .role-card {
            background-color: #196f38;
            border-radius: 15px;
            padding: 30px;
            width: 45%;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .role-card:hover {
            transform: translateY(-10px);
        }

        .role-card h3 {
            color: #ffffff;
            font-size: 1.75rem;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Partners Section */
        .partners-section {
            background: #196f38;
        }

        .partners-section h2 {
            color: #ffffff;
        }

        .partners-section img {
            max-width: 190px;
            margin: 20px;
            transition: filter 0.3s ease;
        }

        .partners-section img:hover {
            filter: grayscale(0%);
        }

        /* Call To Action (CTA) Section */
        .cta-section {
            position: relative;
            background-color: #ffffff;
            color: #000;
            padding: 60px 0;
            text-align: center;
            overflow: hidden;
        }

        .cta-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background-color: #ffffff;
            background-size: cover;
            background-position: center;
            filter: blur(8px);
            transform: scale(1.05);
            z-index: 0;
            pointer-events: none;
        }

        .cta-section > * {
            position: relative;
            z-index: 1;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 20px;
            color: #196f38;
        }

        /* Footer */
        .footer {
            background-color: #196f38;
            color: #fff;
            padding: 5px;
            text-align: center;
        }

        .footer p {
            margin-top: 20px;
        }

        /* Custom CSS for Navbar Links */
        .nav-link:hover {
            color: #ffd000 !important;
        }

        .text-center a {
            color: #196f38;
            text-decoration: none;
        }

        .text-center a:hover {
            color: #ffd000;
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

        /* Responsive design for notifications */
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

        /* Scroll to Top Button */
        #scrollTopBtn {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 30px;
            z-index: 99;
            border: none;
            outline: none;
            background-color: #ffd000;
            color: #196f38;
            cursor: pointer;
            padding: 15px;
            border-radius: 10px;
            font-size: 18px;
            transition: background-color 0.3s;
            width: 50px;
        }

        /* --- Media Queries for Responsiveness --- */

        /* Medium devices (tablets, less than 768px) */
        @media (max-width: 768px) {
            .hero-section { padding: 80px 20px; }
            .hero-section h1 { font-size: 2.5rem; }
            .logo { max-width: 100%; margin-left: 0; }
            .section-title { font-size: 2rem; }
            .how-it-works .step { padding: 20px; }
            .how-it-works .step h3 { font-size: 1.5rem; }
            .role-cards { flex-direction: column; align-items: center; }
            .role-card { width: 100%; margin-bottom: 20px; }
            .partners-section img { max-width: 150px; margin: 10px; }
            .navbar-collapse { position: absolute; top: 60px; left: 0; width: 100%; background-color: #196f38; z-index: 1001; }
            .navbar-nav { text-align: center; }
            .hero-section .row { flex-direction: column; }
            .hero-section .col-md-6 { width: 100%; text-align: center; }
            .hero-section .btn-primary, .hero-section .btn-secondary { width: 100%; margin-bottom: 20px; }
            .mission-section p { font-size: 1rem; }
            .cta-section h2 { font-size: 2rem; }
            .cta-section p { font-size: 1rem; }
        }

        /* Small devices (landscape phones, less than 576px) */
        @media (max-width: 576px) {
            .hero-section h1 { font-size: 2rem; }
            .hero-section p { font-size: 1rem; }
            .section-title { font-size: 1.75rem; }
            .how-it-works .step h3 { font-size: 1.25rem; }
            .how-it-works p { font-size: 1rem; }
            .role-card h3 { font-size: 1.5rem; }
            .role-card p { font-size: 1rem; }
            .cta-section h2 { font-size: 1.75rem; }
            .cta-section p { font-size: 0.9rem; }
            .footer p { font-size: 0.9rem; }
        }
    </style>
</head>
<body>
    @include('donor.header')
    <main>
        <section id="hero" class="hero-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1>Cycle of Giving</h1>
                        <p>
                            Welcome to <strong>Cycle of Giving</strong>, a platform where generosity meets sustainability. We believe that every item has a second life, and every act of giving creates a ripple effect of positive change. Whether you're decluttering your home or searching for something you need, you're contributing to a movement that reduces waste, supports families, and strengthens communities.
                        </p>
                        <p>
                            By joining us, you're not just donating or receiving items, you're becoming part of a global effort to promote environmental sustainability and social equity. Together, we can create a world where resources are shared, not wasted, and where every act of kindness makes a difference.
                        </p>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="{{ asset('assets/upang.png') }}" alt="Cycle of Giving Logo" class="logo">
                    </div>
                </div>
            </div>
        </section>

        <section id="mission" class="mission-section">
            <div class="container">
                <h2 class="section-title">Our Mission</h2>
                <p>At Cycle of Giving, our mission is to create a sustainable ecosystem where resources are shared, not wasted. We aim to bridge the gap between those who have and those who need, fostering a culture of generosity and environmental responsibility.</p>
            </div>
        </section>

        <section id="how-it-works" class="how-it-works">
            <div class="container">
                <h2 class="section-title">How It Works</h2>
                <div class="row">
                    <div class="col-md-4">
                        <div class="step">
                            <h3>1. Donate</h3>
                            <p>List items you no longer need and make them available for others.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="step">
                            <h3>2. Connect</h3>
                            <p>Our platform matches your donations with individuals who need them most.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="step">
                            <h3>3. Impact</h3>
                            <p>See the tangible impact of your generosity and help strengthen the community.</p>
                        </div>
                    </div>
                </div>
                <div class="role-cards">
                    <div class="role-card">
                        <h3>For Donors</h3>
                        <p>Easily list items you no longer need. Create an account, upload photos, and specify pickup preferences. Track the impact of your generosity through our platform.</p>
                    </div>
                    <div class="role-card">
                        <h3>For Recipients</h3>
                        <p>Browse available items that meet your needs. Create an account to request items, communicate with donors, and arrange for pickup or delivery.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="partners" class="partners-section">
            <div class="container">
                <h2 class="section-title">Our Partners</h2>
                <div class="d-flex justify-content-center flex-wrap">
                    <a href="https://www.facebook.com/up.csdl" target="_blank" class="partner-link">
                        <img src="{{ asset('assets/csdl.png') }}" alt="Partner 1">
                    </a>
                    <a href="https://www.facebook.com/phinma.up.citesc" target="_blank" class="partner-link">
                        <img src="{{ asset('assets/cite.jpg') }}" alt="Partner 2">
                    </a>
                    <a href="https://www.facebook.com/share/p/12FznZUeGkd/" target="_blank" class="partner-link">
                        <img src="{{ asset('assets/helpinghands.jpg') }}" alt="Partner 3">
                    </a>
                </div>
            </div>
        </section>

        <section id="cta" class="cta-section">
            <div class="container">
                <h2>Join Our Community Today</h2>
                <p>Whether you have items to give or are in need, your participation makes a difference.</p>
                <div class="mt-4">
                    <a href="{{ route('donationuser') }}" class="btn btn-primary me-3">Donate Items</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2023 Cycle of Giving. All rights reserved.</p>
        </div>
    </footer>

    <button id="scrollTopBtn" title="Go to top">↑</button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        // Pass PHP variable to JavaScript safely
        const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};

        // Notification Functions
        document.addEventListener("DOMContentLoaded", function() {
            // Load notifications if user is logged in
            if (isLoggedIn) {
                loadNotifications();
            }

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

            // Add event listener for notification bell if user is logged in
            if (isLoggedIn) {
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
            }

            // --- Prevent Back Navigation After Logout ---
            function preventBackAfterLogout() {
                if (!isLoggedIn) {
                    history.pushState(null, "", location.href);
                    window.addEventListener("popstate", function () {
                        history.pushState(null, "", location.href);
                    });
                }
            }
            preventBackAfterLogout();

            // --- Scroll to Top Button ---
            const scrollTopBtn = document.getElementById("scrollTopBtn");

            if (scrollTopBtn) {
                // Show button when user scrolls down
                window.onscroll = function() {
                    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                        scrollTopBtn.style.display = "block";
                    } else {
                        scrollTopBtn.style.display = "none";
                    }
                };

                // Scroll to top when button is clicked
                scrollTopBtn.addEventListener('click', function() {
                    document.body.scrollTop = 0; // For Safari
                    document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
                });
            }

            // --- Partner Link Alert (if needed) ---
            const partnerLinks = document.querySelectorAll('.partner-link');
            partnerLinks.forEach(function(link) {
                if (link.getAttribute('href') === 'javascript:void(0);' || link.getAttribute('href') === '#') {
                    link.addEventListener('click', function(event) {
                        event.preventDefault(); // Prevent default action
                        alert('No link is available for this partner at the moment.');
                    });
                }
            });

        });

        // Mark all notifications as read function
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
                if (isLoggedIn) {
                    loadNotifications();
                }
            });
        }
    </script>
</body>
</html>
