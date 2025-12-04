<style>
    /* Add smooth scrolling */
    html {
        scroll-behavior: smooth;
    }

    /* Add padding to body to account for fixed navbar */
    body {
        background-color: #f4f9f4;
        font-family: 'Arial', sans-serif;
        color: #34495e;
        padding-top: 70px;
    }

    /* Your existing CSS styles remain unchanged */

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


    .hero-section {
        background-color: #ffffff;
        padding: 110px 0;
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
        max-width: 600px;
        margin-left: 80px;
        height: auto;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: bold;
        color: #ffffff;
        margin-bottom: 30px;
        text-align: center;
    }

    .about-section {
        color: #ffffff;
        text-align: center;
    }

    .about-section {
        font-size: 1.1rem;
    }

    .about-section,
    .mission-section,
    .goal-section,
    .process-section,
    .team-section,
    .values-section,
    .cta-section,
    .contact-section {
        padding: 80px 0;
    }

    .about-section {
        background-color: #196f38;
    }

    .mission-section {
        background-color: #f4f9f4;
    }

    .mission-section h2 {
        color: #196f38;
    }

    .mission-section p {
        font-size: 1.1rem;
        text-align: center;
        color: #000000;
    }

    .goal-section {
        background-color: #ffffff;
    }

    .section-title {
        color: #ffffff
    }

    .goal-section p {
        font-size: 1.1rem;
        color: #000000;
    }

    .goal-section li {
        color: #000000;
    }

    .process-section {
        background-color: #196f38;
    }

    .process-section h2 {
        color: #ffffff;
    }

    /* Process Step - Updated from aboutususer */
    .process-step {
        text-align: center;
        padding: 30px;
        border-radius: 15px;
        background-color: #ffffff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .process-step:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .process-step h3 {
        font-size: 1.75rem;
        font-weight: bold;
        color: #196f38;
        margin-bottom: 20px;
    }

    .process-step p {
        color: #34495e;
        font-size: 1.1rem;
        line-height: 1.6;
    }

    .process-step img {
        max-width: 150px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    /* Contact Section - Added from aboutus */
    .contact-section {
        background-color: #196f38;
        color: white;
    }

    .contact-section h2 {
        color: #ffffff;
        margin-bottom: 40px;
    }

    .contact-form {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .contact-form .form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px 15px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .contact-form .form-control:focus {
        border-color: #196f38;
        box-shadow: 0 0 0 0.2rem rgba(25, 111, 56, 0.25);
    }

    .contact-form textarea.form-control {
        min-height: 150px;
        resize: vertical;
    }

    .contact-info {
        background: rgba(255, 255, 255, 0.1);
        padding: 30px;
        border-radius: 15px;
        margin-top: 30px;
    }

    .contact-info h4 {
        color: #ffd000;
        margin-bottom: 20px;
    }

    .contact-info p {
        margin-bottom: 10px;
        display: flex;
        align-items: center;
    }

    .contact-info i {
        margin-right: 10px;
        color: #ffd000;
        width: 20px;
    }

    .team-section {
        background-color: #196f38;
    }

    .team-member {
        text-align: center;
        margin-bottom: 40px;
    }

    .team-member img {
        max-width: 150px;
        border-radius: 50%;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .team-member h3 {
        font-size: 1.5rem;
        font-weight: bold;
        color: #ffffff;
        margin-bottom: 10px;
    }

    .team-member p {
        font-size: 1.1rem;
        color: #ffffff;
    }

    .values-section {
        background-color: #ffffff;
        color: #000000;
    }

    .values-section h2 {
        color: #196f38;
    }

    .values-section p {
        font-size: 1.1rem;
        text-align: center;
        color: #000000;
    }

    .cta-section {
        position: relative;
        background: url("assets/donated.jpg") no-repeat center center/cover;
        overflow: hidden;
        text-align: center;
    }

    .cta-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(5px);
    }

    .cta-section .container {
        position: relative;
        z-index: 1;
        filter: none;
    }

    .cta-section p {
        font-size: 1.1rem;
        color: #ffffff;
    }

    .cta-section h2 {
        font-size: 2.5rem;
        font-weight: bold;
        color: #ffffff;
        margin-bottom: 20px;
    }

    .cta-section .btn-primary {
        background-color: #ffd000;
        color: #000000;
        border: none;
        padding: 12px 35px;
        font-size: 1.1rem;
        transition: background-color 0.3s ease;
    }

    .cta-section .btn-primary:hover {
        background-color: #196f38;
    }

    .dual-cta {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 30px;
    }

    .dual-cta .btn {
        min-width: 180px;
    }

    .role-specific {
        background-color: #196f38;
        padding: 80px 0;
    }

    .role-card {
        background-color: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        height: 100%;
    }

    .section-title-goal {
        color: #196f38;
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 30px;
        text-align: center;
    }

    .role-card h3 {
        color: #196f38;
        margin-bottom: 20px;
    }

    .role-card ul {
        text-align: left;
        padding-left: 20px;
    }

    .role-card li {
        margin-bottom: 10px;
    }

    .footer {
        background-color: #196f38;
        color: #fff;
        padding: 20px 0;
        text-align: center;
    }

    .footer p {
        margin: 0;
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

    /* Navbar - Updated to sticky header from aboutususer */
    .navbar {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
        background-color: #196f38;
    }

    /* Scroll to Top Button - From aboutususer */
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

    /* Notification Dropdown Styles - Added from request page */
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

    /* Media Queries for Mobile Responsiveness */
    @media (max-width: 768px) {
        .hero-section {
            padding: 80px 0;
        }

        .navbar-collapse {
            position: absolute;
            top: 60px; /* Adjust based on navbar height */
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

        .hero-section h1 {
            font-size: 2.5rem;
        }

        .hero-section p {
            font-size: 1rem;
        }

        .logo {
            max-width: 100%;
            margin-left: 0;
        }

        .section-title {
            font-size: 2rem;
        }

        .process-step {
            padding: 20px;
        }

        .process-step h3 {
            font-size: 1.5rem;
        }

        .process-step img {
            max-width: 100px;
        }

        .process-step p {
            font-size: 1rem;
        }

        .team-member img {
            max-width: 100px;
        }

        .team-member h3 {
            font-size: 1.2rem;
        }

        .team-member p {
            font-size: 1rem;
        }

        .cta-section h2 {
            font-size: 2rem;
        }

        .cta-section p {
            font-size: 1rem;
        }

        .cta-section .btn-primary {
            padding: 10px 25px;
            font-size: 1rem;
        }

        /* Contact section mobile adjustments */
        .contact-form {
            padding: 20px;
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
        .hero-section {
            padding: 60px 0;
        }

        .hero-section h1 {
            font-size: 2rem;
        }

        .hero-section p {
            font-size: 0.9rem;
        }

        .section-title {
            font-size: 1.5rem;
        }

        .process-step h3 {
            font-size: 1.25rem;
        }

        .process-step p {
            font-size: 1rem;
        }

        .process-step img {
            max-width: 80px;
        }

        .team-member img {
            max-width: 80px;
        }

        .team-member h3 {
            font-size: 1rem;
        }

        .team-member p {
            font-size: 0.9rem;
        }

        .cta-section h2 {
            font-size: 1.5rem;
        }

        .cta-section p {
            font-size: 0.9rem;
        }

        .cta-section .btn-primary {
            padding: 8px 20px;
            font-size: 0.9rem;
        }
    }
</style>
