<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="{{ asset('faviconlogo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>About Us - Cycle of Giving</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">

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

        /* Section Titles */
        .section-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #000000;
            margin-bottom: 30px;
            text-align: center;
        }

        .about-section,
        .mission-section,
        .role-section,
        .goal-section,
        .process-section,
        .values-section,
        .cta-section,
        .contact-section {
            padding: 80px 0;
        }

        /* About Section */
        .about-section {
            position: relative;
            background-color: #196f38;
            overflow: hidden;
        }

        .about-section .container {
            position: relative;
            z-index: 1;
            filter: none;
        }

        .about-section h2 {
            color: #ffffff;
        }

        .about-section p {
            color: #fff;
            text-align: center;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        /* Mission Section */
        .mission-section {
            background-color: #ffffff;
        }

        .mission-section h2 {
            color: #196f38;
        }

        .mission-section p {
            color: #34495e;
            text-align: center;
            font-size: 1.1rem;
            line-height: 1.8;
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
            background-color: #ffffff;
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
            color: #196f38;
            font-size: 1.75rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .role-card p {
            color: #34495e;
            font-size: 1.1rem;
            line-height: 1.6;
            text-align: justify;
        }

        .role-card ul {
            text-align: left;
            padding-left: 20px;
        }

        .role-card li {
            margin-bottom: 10px;
            color: #34495e;
        }

        /* Goal Section */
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

        /* Process Section */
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

        /* Values Section */
        .values-section {
            background-color: #ffffff;
        }

        .values-section h2 {
            color: #196f38;
        }

        .values-section p {
            color: #34495e;
            text-align: center;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        /* Contact Section */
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

        /* Call To Action Section */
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

        .cta-section h2 {
            font-size: 2.5rem;
            font-weight: bold;
            color: #ffffff;
            margin-bottom: 20px;
        }

        .cta-section p {
            font-size: 1.1rem;
            color: #ffffff;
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

        .cta-section .btn-secondary {
            background-color: #196f38;
            color: #ffffff;
            border: none;
            padding: 12px 35px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
        }

        .cta-section .btn-secondary:hover {
            background-color: #ffd000;
            color: rgb(0, 0, 0);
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

        /* Navbar transition */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background-color: #196f38;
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

        /* Mobile adjustments */
        @media (max-width: 768px) {
            .hero-section {
                padding: 80px 20px;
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

            .role-cards {
                flex-direction: column;
                align-items: center;
            }

            .role-card {
                width: 100%;
                margin-bottom: 20px;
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

            .hero-section .btn-primary, .hero-section .btn-secondary {
                width: 100%;
                margin-bottom: 20px;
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
    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <span class="navbar-brand">
                    <a href="{{ route('landingpage') }}">
                        <img src="{{ asset('assets/navlogo.png') }}" alt="Cycle of Giving Logo" class="cyclelogo" style="width: 150px; height: 50px;">
                    </a>
                </span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse align-items-center justify-content-center" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link text-white" aria-current="page" href="{{ route('landingpage') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('gallery') }}">Gallery</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('aboutus') }}">About Us</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Contents
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#about">Who We Are</a></li>
                                <li><a class="dropdown-item" href="#mission">What We Do</a></li>
                                <li><a class="dropdown-item" href="#participate">How You Can Participate</a></li>
                                <li><a class="dropdown-item" href="#goal">Our Goal</a></li>
                                <li><a class="dropdown-item" href="#process">How It Works</a></li>
                                <li><a class="dropdown-item" href="#values">Our Values</a></li>
                                <li><a class="dropdown-item" href="#contact">Contact Us</a></li>
                                <li><a class="dropdown-item" href="#join">Join Us</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="navbar-text p-2">
                <a class="nav-link text-white" href="{{ route('login') }}">Login</a>
            </div>
            <div class="navbar-text p-2">
                <a class="nav-link text-white" href="{{ route('register') }}">Register</a>
            </div>
        </nav>
    </header>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1>About Us</h1>
                    <p>
                        At <strong>Cycle of Giving</strong>, we bridge the gap between generosity and need. Our platform creates meaningful connections between <strong>donors</strong> who want to make a difference and <strong>recipients</strong> who benefit from essential resources. Whether you have items to give or are in need of support, you're an integral part of our sustainable community ecosystem.
                    </p>
                    <p>
                        Together, we reduce waste, support families, and strengthen communities through the simple power of sharing. Join thousands of donors and recipients who are transforming lives through the simple power of sharing.
                    </p>
                    {{-- <div class="text-left mt-4">
                        <a href="{{ route('register') }}" class="btn btn-primary me-3">Become a Donor</a>
                        <a href="{{ route('register') }}" class="btn btn-secondary">Become a Recipient</a>
                    </div> --}}
                </div>
                <div class="col-md-6 text-center">
                    <img src="{{ asset('assets/aboutus.jpg') }}" alt="About Us Image" class="logo">
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about-section">
        <div class="container">
            <h2 class="section-title">Who We Are</h2>
            <p>
                <strong>Cycle of Giving</strong> is a nonprofit organization creating a sustainable bridge between those who have resources to share and those who need them. We believe every item deserves a second life, and every person deserves dignity and support.
            </p>
            <p>
                Our community includes individuals, families, nonprofits, and businesses, all united by the common goal of reducing waste while helping others. Whether you're here to give or to receive, you're an essential part of our mission to create a more equitable and sustainable world.
            </p>
        </div>
    </section>

    <section id="mission" class="mission-section">
        <div class="container">
            <h2 class="section-title">What We Do</h2>
            <p>
                We provide a platform where individuals and organizations can donate items they no longer need, such as clothing, furniture, electronics, and household goods. These items are then distributed to families and individuals who need them most.
            </p>
            <p>
                By facilitating this exchange, we reduce waste, support underserved communities, and promote a culture of generosity. Our platform is designed to be simple and accessible for both donors and recipients.
            </p>
        </div>
    </section>

    <section id="participate" class="role-section">
        <div class="container">
            <h2 class="section-title">How You Can Participate</h2>
            <div class="role-cards">
                <div class="role-card">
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
                <div class="role-card">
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
    </section>

    <section id="goal" class="goal-section">
        <div class="container">
            <h2 class="section-title">Our Goal</h2>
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
                At our core, we believe in <strong>dignity for all</strong>, whether giving or receiving. We value <strong>sustainability</strong> through reuse, <strong>generosity</strong> without expectation, and <strong>community</strong> connections that benefit everyone.
            </p>
            <p>
                We practice <strong>transparency</strong> in all operations, <strong>inclusivity</strong> in serving diverse needs, and <strong>environmental responsibility</strong> in reducing waste.
            </p>
        </div>
    </section>

    <!-- Contact Us Section -->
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
                        <p><i class="fas fa-clock"></i> Response Time: 24-48 hours</p>
                        <p><i class="fas fa-hand-holding-heart"></i> We're here to help with any questions about donations, receiving items, or partnerships.</p>
                        <p><i class="fas fa-users"></i> Whether you're a donor, recipient, or potential partner, we'd love to hear from you!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="join" class="cta-section">
        <div class="container">
            <h2>Join the Cycle of Giving</h2>
            <p>Whether you have items to share or are in need of support, you belong here. Every contribution helps build a more sustainable and compassionate community.</p>
            <div class="mt-4">
                <a href="{{ route('register') }}" class="btn btn-primary me-3">Become a Donor</a>
                <a href="{{ route('register') }}" class="btn btn-secondary">Become a Recipient</a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2023 Cycle of Giving. All rights reserved.</p>
        </div>
    </footer>

    <button onclick="scrollToTop()" id="scrollTopBtn" title="Go to top">↑</button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

    <script>
        // Get the button
        var mybutton = document.getElementById("scrollTopBtn");

        // When the user scrolls down 20px from the top of the document, show the button
        window.onscroll = function() {scrollFunction()};

        function scrollFunction() {
          if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
            mybutton.style.display = "block";
          } else {
            mybutton.style.display = "none";
          }
        }

        // When the user clicks on the button, scroll to the top of the document
        function scrollToTop() {
          document.body.scrollTop = 0; // For Safari
          document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
        }

        // Contact form handling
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
    </script>
</body>
</html>