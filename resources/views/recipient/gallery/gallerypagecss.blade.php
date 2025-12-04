<style>
    body {
        background-color: #f4f9f4;
        font-family: 'Arial', sans-serif;
        color: #34495e;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        padding-top: 70px;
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
        margin-top: 30px;
    }
    .navbar {
        background-color: #196f38;
        position: fixed;
        width: 100%;
        z-index: 1000;
        top: 0;
        opacity: 1;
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
        display: none;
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
        display: none;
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
        /* padding: 12px 15px; */
        border-bottom: 1px solid #f0f0f0;
        word-wrap: break-word;
        /* white-space: normal; */
        line-height: 1.4;
    }

    .dropdown-item:last-child {
        border-bottom: none;
    }

    .dropdown-item:hover {
        background-color: #f8f9fa;
    }

    /* Notification item specific styling */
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
        justify-content: space-between;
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

    /* Badge styling */
    #notifCount {
        font-size: 0.7rem;
        padding: 3px 6px;
        min-width: 18px;
        height: 18px;
        font-weight: 600;
    }

    /* Bell icon animation */
    #notificationBell {
        transition: all 0.3s ease;
        position: relative;
        padding: 8px;
        border-radius: 50%;
        color: white;
        text-decoration: none;
        display: inline-block;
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

    /* Responsive Styles */
    @media (max-width: 768px) {
        .gallery-title {
            font-size: 2rem;
            margin-top: 20px;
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

    @media (max-width: 576px) {
        .gallery-title {
            font-size: 1.5rem;
            margin-top: 15px;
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
