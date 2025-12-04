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

        /* Notification dropdown mobile adjustments */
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
