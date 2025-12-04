<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="{{ asset('faviconlogo.png') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">

    <!-- Add Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <title>Gallery</title>
</head>
    <style>
        body {
            background-color: #f4f9f4;
            font-family: 'Arial', sans-serif;
            color: #34495e;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding-top: 70px; /* <-- CHANGE 1: Added padding for fixed navbar */
        }

        section {
            flex: 1;
        }
        .logo-text {
            font-size: 20px;
            margin-left: 10px;
        }
        .card {
            height: 100%;
            display: flex;
            flex-direction: column;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #ffffff;
            cursor: pointer;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        .card-body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            text-align: center;
            height: 100%;
        }
        .fixed-img {
            max-height: 250px;
            object-fit: cover;
            width: 100%;
            margin-bottom: 20px;
            border-radius: 10px;
        }
        .fw-bold {
            font-weight: bold;
            color: #2c3e50;
        }
        .btn-primary {
            background-color: #196f38;
            border: none;
            border-radius: 30px;
            padding: 10px 20px;
            transition: background-color 0.3s ease;
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: #ffd000;
        }
        .gallery-description {
            font-size: 1rem;
            color: #555;
        }
        .gallery-location {
            font-size: 1rem;
            color: #777;
        }
        .gallery-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #196f38;
            margin-bottom: 30px;
            text-align: center;
            margin-top: 30px; /* <-- CHANGE 2: Adjusted margin (was 105px) */
        }
        .navbar {
            background-color: #196f38;
            position: fixed;
            width: 100%;
            z-index: 1000;
            top: 0;
            opacity: 1;
            /* REMOVED: transition: top 0.3s ease, opacity 0.3s ease; */
        }
        .navbar-text a {
            color: #ffffff;
        }
        .navbar-nav .nav-link {
            color: #ffffff;
        }
        .footer {
            background-color: #196f38;
            color: #fff;
            padding: 5px;
            text-align: center;
        }
        .footer p {
            margin-top: 20px;
        }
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
        /* Floating Card Styles */
        .floating-card {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80%;
            max-width: 600px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1001;
            display: none; /* Hidden by default */
        }
        .floating-card .swiper-container {
            width: 100%;
            height: 400px;
            border-radius: 10px;
        }
        .floating-card .swiper-slide {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .floating-card .swiper-slide img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 10px;
        }
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            display: none; /* Hidden by default */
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

        /* Responsive Styles */
        @media (max-width: 768px) {
            .gallery-title {
                font-size: 2rem;
                margin-top: 20px; /* Adjusted from 80px */
            }
            .navbar-collapse {
                position: absolute;
                top: 60px;
                left: 0;
                width: 100%;
                background-color: #196f38;
                z-index: 1001;
            }
            .navbar-nav {
                text-align: center;
            }
            .navbar-text {
                text-align: center;
                margin-top: 10px;
            }
            .col-md-3 {
                flex: 0 0 50%;
                max-width: 50%;
            }
            .fixed-img {
                max-height: 200px;
            }
            .card-body {
                padding: 15px;
            }
            .gallery-description, .gallery-location {
                font-size: 0.9rem;
            }
        }
        @media (max-width: 576px) {
            .gallery-title {
                font-size: 1.5rem;
                margin-top: 15px; /* Adjusted from 60px */
            }
            .col-md-3 {
                flex: 0 0 100%;
                max-width: 100%;
            }
            .fixed-img {
                max-height: 150px;
            }
            .card-body {
                padding: 10px;
            }
            .gallery-description, .gallery-location {
                font-size: 0.8rem;
            }
            .navbar-brand img {
                width: 120px;
                height: auto;
            }
            .navbar-toggler {
                padding: 0.25rem 0.5rem;
            }
        }
    </style>
<body>
    @include('donor.header')
    <section>
        <div class="container mt-5">
            <h4 class="gallery-title">Gallery</h4>
            <div class="row justify-content-start mt-5">
                @foreach ($gallery as $index => $items)
                    <div class="col-md-3 mb-5 gallery-card">
                        <div class="card p-3" onclick="openGallery({{ $index }})" data-images="{{ json_encode($items->images) }}">
                            <div class="card-body">
                                <img src="{{ asset('storage/' . $items->images[0]) }}" class="img-fluid fixed-img" alt="Image">
                                <p class="fw-bold mt-3">{{ $items->description }}</p>
                                <p class="gallery-description"><strong>Location:</strong> {{ $items->location }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="overlay" onclick="closeGallery()"></div>
    <div class="floating-card">
        <div class="swiper-container">
            <div class="swiper-wrapper"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2023 Cycle of Giving. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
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

            // Gallery functionality
            let swiper;

            // Function to initialize Swiper
            function initializeSwiper() {
                swiper = new Swiper('.swiper-container', {
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    keyboard: { enabled: true },
                    touch: {
                        enabled: true,
                        dragSize: 20
                    },
                    mousewheel: {
                        enabled: true
                    }
                });
            }

            // Open the floating card with the selected gallery
            function openGallery(index) {
                // Get the gallery card element
                const galleryCard = document.querySelectorAll('.gallery-card')[index];

                // Get all images from the selected gallery card
                const images = JSON.parse(galleryCard.querySelector('.card').getAttribute('data-images'));

                // Create slides for Swiper
                const imagesHTML = images.map(img => `
                    <div class="swiper-slide">
                        <img src="{{ asset('storage/') }}/${img}" alt="Gallery Image">
                    </div>
                `).join('');

                // Update Swiper container
                const swiperWrapper = document.querySelector('.swiper-wrapper');
                swiperWrapper.innerHTML = imagesHTML;

                // Destroy existing Swiper instance if it exists
                if (swiper) {
                    swiper.destroy(true, true);
                }

                // Reinitialize Swiper
                initializeSwiper();

                // Show floating card
                document.querySelector('.floating-card').style.display = 'block';
                document.querySelector('.overlay').style.display = 'block';
            }

            // Close the floating card
            function closeGallery() {
                document.querySelector('.floating-card').style.display = 'none';
                document.querySelector('.overlay').style.display = 'none';
            }

            // Close the floating card when clicking outside
            document.querySelector('.overlay').addEventListener('click', closeGallery);

            // Add keyboard controls
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeGallery();
                }
            });

            // Initialize Swiper on page load
            initializeSwiper();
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

        // Global functions for gallery
        function openGallery(index) {
            // Get the gallery card element
            const galleryCard = document.querySelectorAll('.gallery-card')[index];

            // Get all images from the selected gallery card
            const images = JSON.parse(galleryCard.querySelector('.card').getAttribute('data-images'));

            // Create slides for Swiper
            const imagesHTML = images.map(img => `
                <div class="swiper-slide">
                    <img src="{{ asset('storage/') }}/${img}" alt="Gallery Image">
                </div>
            `).join('');

            // Update Swiper container
            const swiperWrapper = document.querySelector('.swiper-wrapper');
            swiperWrapper.innerHTML = imagesHTML;

            // Destroy existing Swiper instance if it exists
            if (window.swiper) {
                window.swiper.destroy(true, true);
            }

            // Reinitialize Swiper
            initializeSwiper();

            // Show floating card
            document.querySelector('.floating-card').style.display = 'block';
            document.querySelector('.overlay').style.display = 'block';
        }

        function closeGallery() {
            document.querySelector('.floating-card').style.display = 'none';
            document.querySelector('.overlay').style.display = 'none';
        }

        function initializeSwiper() {
            window.swiper = new Swiper('.swiper-container', {
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                keyboard: { enabled: true },
                touch: {
                    enabled: true,
                    dragSize: 20
                },
                mousewheel: {
                    enabled: true
                }
            });
        }
    </script>
    </body>
</html>
