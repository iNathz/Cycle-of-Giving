<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="{{ asset('faviconlogo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Add Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Add SweetAlert2 for notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Cycle of Giving - About Us</title>
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: #f4f9f4;
            font-family: 'Arial', sans-serif;
            color: #34495e;
            padding-top: 70px;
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

        .about-section p {
            color: #fff;
            text-align: center;
            font-size: 1.1rem;
            line-height: 1.8;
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

        .goal-section h2 {
            color: #196f38;
        }

        .goal-section p, .goal-section li {
            color: #34495e;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .goal-section ul {
            padding-left: 20px;
        }

        /* Process Section - Updated from aboutus */
        .process-section {
            background-color: #196f38;
        }

        .process-section h2 {
            color: #ffffff;
        }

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

        .cta-section {
            position: relative;
            background: url("assets/donated.jpg") no-repeat center center/cover;
            overflow: hidden;
            text-align: center;
            padding: 60px 0;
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

        .role-specific {
            background-color: #196f38;
            padding: 80px 0;
        }

                /* Role Section */
        .role-section {
            background-color: #196f38;
        }

        .role-section h2 {
            color: #ffffff;
        }

        .role-cards {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
        }

        .role-card {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            height: 100%;
            transition: transform 0.3s ease;
        }

        .role-card:hover {
            transform: translateY(-10px);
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

        /* Navbar - Updated to sticky header from aboutus */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background-color: #196f38;
        }

        /* Scroll to Top Button - From aboutus */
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

        /* Mobile adjustments */
        @media (max-width: 768px) {
            .hero-section {
                padding: 80px 0;
            }

            .hero-section h1 {
                font-size: 2.5rem;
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

            .hero-section .row {
                flex-direction: column;
            }

            .hero-section .col-md-6 {
                width: 100%;
                text-align: center;
            }

            .about-section p, .mission-section p {
                font-size: 1rem;
            }

            .cta-section h2 {
                font-size: 2rem;
            }

            .cta-section p {
                font-size: 1rem;
            }

            /* Contact section mobile adjustments */
            .contact-form {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .hero-section h1 {
                font-size: 2rem;
            }

            .hero-section p {
                font-size: 1rem;
            }

            .section-title {
                font-size: 1.75rem;
            }

            .process-step h3 {
                font-size: 1.25rem;
            }

            .process-step p {
                font-size: 1rem;
            }

            .role-card h3 {
                font-size: 1.5rem;
            }

            .role-card p {
                font-size: 1rem;
            }

            .cta-section h2 {
                font-size: 1.75rem;
            }

            .cta-section p {
                font-size: 0.9rem;
            }

            .footer p {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    @include('donor.header')
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1>About Us</h1>
                    <p>
                        At <strong>Cycle of Giving</strong>, we are dedicated to creating a world where generosity and sustainability go hand in hand. Our platform connects donors with those in need, ensuring that every item finds a new home where it's truly valued. Through the power of giving, we not only reduce waste but also provide essential resources to individuals and families facing challenges. Whether it's clothing, food, school supplies, or household items, your contributions help create a ripple effect of kindness and hope. Together, we can support families, strengthen communities, and build a future where no one is left behind. Join us in making a lasting impact, give today!
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <img src="{{asset('assets/aboutus.jpg')}}" alt="About Us Image" class="logo">
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about-section">
        <div class="container">
            <h2 class="section-title">Who We Are</h2>
            <p>
                <strong>Cycle of Giving</strong> is a nonprofit organization with a mission to promote sustainability and social equity. We believe that every item has a second life and that every act of giving creates a ripple effect of positive change. Our team is made up of passionate individuals who are committed to making a difference in the world.
            </p>
            <p>
                Our journey began with a simple idea: to create a platform where people can easily donate items they no longer need and connect with those who do. Over time, we've grown into a global movement, with thousands of donors and recipients joining us in our mission to build a more sustainable and compassionate world.
            </p>
        </div>
    </section>

    <section id="mission" class="mission-section">
        <div class="container">
            <h2 class="section-title">What We Do</h2>
            <p>
                We provide a platform where individuals and organizations can donate items they no longer need, such as clothing, furniture, electronics, and household goods. These items are then distributed to families and individuals who need them most. By facilitating this exchange, we reduce waste, support underserved communities, and promote a culture of generosity.
            </p>
            <p>
                Our platform is designed to be simple and accessible. Donors can easily list items they want to give away, and recipients can browse available items based on their needs. We also partner with local organizations to ensure that donations reach those who need them most, whether it's a family in need, a shelter, or a community center.
            </p>
        </div>
    </section>

    <!-- New Role-Specific Section -->
    <section id="participate" class="role-specific">
        <div class="container">
            <h2 class="text-center mb-5" style="color: #ffffff; font-weight: bold; font-size: 2.5rem;">How You Can Participate</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="role-card donor">
                        <h3>For Donors</h3>
                        <p>Your generosity powers our cycle of giving. As a donor, you can:</p>
                        <ul>
                            <li>Declutter your home while helping others in need</li>
                            <li>Reduce environmental impact by giving items a second life</li>
                            <li>Receive tax deductions for eligible donations</li>
                            <li>Choose where your items go or let us match them to needs</li>
                            <li>Track the impact of your donations through our platform</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="role-card recipient">
                        <h3>For Recipients</h3>
                        <p>We provide dignified access to resources you need. As a recipient, you can:</p>
                        <ul>
                            <li>Access quality items without financial burden</li>
                            <li>Request specific items needed by your family or organization</li>
                            <li>Receive notifications when needed items become available</li>
                            <li>Connect directly with donors in your community</li>
                            <li>Save money while reducing environmental waste</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="goal" class="goal-section">
        <div class="container">
            <h2 class="section-title-goal" style="color: #196f38; font-size: 2.5rem; font-weight: bold; margin-bottom: 30px; text-align: center;">Our Goal</h2>
            <p>
                We strive to create a world where resources flow to where they're needed most, benefiting both donors and recipients. Our objectives include:
            </p>
            <ul>
                <li><strong>Creating seamless connections</strong> between donors and recipients</li>
                <li><strong>Ensuring dignity and choice</strong> for recipients receiving items</li>
                <li><strong>Providing satisfaction and transparency</strong> for donors</li>
                <li><strong>Expanding our reach</strong> to support more communities in need</li>
                <li><strong>Building stronger partnerships</strong> to amplify our impact</li>
                <li><strong>Promoting a culture of giving</strong> that benefits all participants</li>
            </ul>
            <p>
                Together, we can create a future where generosity and sustainability benefit everyone in our community.
            </p>
        </div>
    </section>

    <section id="process" class="process-section">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="process-step">
                        <img src="{{asset('assets/donate-icon.jpg')}}" alt="Donate Icon">
                        <h3>1. Give or Request</h3>
                        <p><strong>Donors</strong> list items they want to give away. <strong>Recipients</strong> browse or request items they need. Our platform makes both processes simple and dignified.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="process-step">
                        <img src="{{asset('assets/connect-icon.jpg')}}" alt="Connect Icon">
                        <h3>2. Connect</h3>
                        <p>We match donations with those who need them most. Donors and recipients can communicate directly or through our partner organizations to arrange transfers.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="process-step">
                        <img src="{{asset('assets/impact-icon.jpg')}}" alt="Impact Icon">
                        <h3>3. Impact</h3>
                        <p>Every exchange creates a double benefit: donors declutter meaningfully while recipients access needed resources. Together, we reduce waste and strengthen communities.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="values" class="values-section">
        <div class="container">
            <h2 class="section-title">Our Values</h2>
            <p>
                At our core, we believe in <strong>dignity for all</strong>, whether giving or receiving. We value <strong>sustainability</strong> through reuse, <strong>generosity</strong> without expectation, and <strong>community</strong> connections that benefit everyone. We practice <strong>transparency</strong> in all operations, <strong>inclusivity</strong> in serving diverse needs, and <strong>environmental responsibility</strong> in reducing waste.
            </p>
        </div>
    </section>

    <!-- Contact Us Section - Added from aboutus -->
    <section id="contact" class="contact-section">
        <div class="container">
            <h2 class="section-title">Contact Us</h2>
            <div class="row">
                <div class="col-md-8">
                    <div class="contact-form">
                        <h3 class="text-center mb-4" style="color: #196f38;">Get In Touch</h3>
                        <form id="contactForm" action="{{ route('contact.send') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label" style="color: #196f38;">Full Name *</label>
                                        <input type="text" class="form-control" id="name" name="name" required placeholder="Enter your full name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label" style="color: #196f38;">Email Address *</label>
                                        <input type="email" class="form-control" id="email" name="email" required placeholder="Enter your email address">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label" style="color: #196f38;">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject" placeholder="Enter message subject">
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label" style="color: #196f38;">Message *</label>
                                <textarea class="form-control" id="message" name="message" required placeholder="Enter your message here..." rows="5"></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-info">
                        <h4>Contact Information</h4>
                        <p><i class="fas fa-envelope"></i> cycleofgiving2025@gmail.com</p>
                        {{-- <p><i class="fas fa-clock"></i> Response Time: 24-48 hours</p> --}}
                        <p><i class="fas fa-hand-holding-heart"></i> We're here to help with any questions about donations, receiving items, or partnerships.</p>
                        <p><i class="fas fa-users"></i> Whether you're a donor, recipient, or potential partner, we'd love to hear from you!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="cta" class="cta-section">
        <div class="container">
            <h2>Sharing is Caring</h2>
            <p>Start donating today and make a difference in the world! Your generosity can provide food, clean water, education, and medical aid to those in need. Every contribution, no matter how small, helps create a brighter future. Join us in making a positive impact, donate now and be a part of the change!</p>
            <a href="{{route('donationuser')}}" class="btn btn-primary">Donate Items</a>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2023 Cycle of Giving. All rights reserved.</p>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button onclick="scrollToTop()" id="scrollTopBtn" title="Go to top">↑</button>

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

            // Scroll to Top Functionality
            var mybutton = document.getElementById("scrollTopBtn");

            window.onscroll = function() {scrollFunction()};

            function scrollFunction() {
              if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                mybutton.style.display = "block";
              } else {
                mybutton.style.display = "none";
              }
            }

            function scrollToTop() {
              document.body.scrollTop = 0; // For Safari
              document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
            }

            // Contact form handling - Added from aboutus
            document.getElementById('contactForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;

                // Show loading state
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
                submitBtn.disabled = true;

                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Message Sent!',
                            text: 'Thank you for contacting us. We will get back to you soon!',
                            confirmButtonColor: '#196f38'
                        });
                        this.reset();
                    } else {
                        throw new Error(data.message || 'Failed to send message');
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Sorry, there was an error sending your message. Please try again.',
                        confirmButtonColor: '#196f38'
                    });
                })
                .finally(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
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

        // Global scroll functions
        function scrollToTop() {
            document.body.scrollTop = 0; // For Safari
            document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
        }
    </script>
</body>
</html>
