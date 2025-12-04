<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, proxy-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />

    <title>Register</title>
    <link rel="icon" type="image/png" href="{{ asset('faviconlogo.png') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: #f4f9f4;
            font-family: 'Arial', sans-serif;
            color: #34495e;
            /* Added padding to prevent navbar from covering content */
            padding-top: 70px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }

        .card {
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 100%;
            max-width: 800px;
            margin: auto;
            margin-top: 10px;
            margin-bottom: 60px;
        }

        .card-title {
            font-size: 2rem;
            font-weight: bold;
            color: #2c3e50;
            text-align: center;
        }

        .form-label {
            font-weight: bold;
            color: #34495e;
            margin-top: .5rem;
        }

        .form-control {
            border: 2px solid #196f38;
            border-radius: 10px;
            padding: 10px;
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

        /* Navbar styles from login page */
        .navbar {
            /* Styles for the sticky header */
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background-color: #196f38;
        }

        .nav-link {
            color: #ffffff !important;
        }

        .nav-link:hover {
            color: #ffd000 !important;
        }

        /* Footer */
        .footer {
            background-color: #196f38;
            color: #fff;
            padding: 5px;
            text-align: center;
            margin-top: 40px;
        }

        .footer p {
            margin-top: 20px;
        }

        /* Eye Icon Styles */
        .eye-icon {
            display: none; /* Initially hide the eye icon */
        }

        .eye-icon.show {
            display: block; /* Show the eye icon when the password is visible */
        }

        /* ID Upload Section */
        .id-upload-section {
            display: none;
            border: 2px dashed #196f38;
            border-radius: 10px;
            padding: 20px;
            margin-top: 15px;
            background-color: #f8fff8;
        }

        .id-upload-section.active {
            display: block;
        }

        .file-input-info {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 5px;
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
                            <a class="nav-link" aria-current="page" href="{{route('landingpage')}}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('gallery')}}">Gallery</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('aboutus')}}">About Us</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="navbar-text p-2">
                <a class="nav-link" href="{{route('login')}}">Login</a>
            </div>
            <div class="navbar-text p-2">
                <a class="nav-link active" href="{{route('register')}}">Register</a>
            </div>
        </nav>
    </header>

    <section>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card p-5 mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Register</h5>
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
                                    text: "{{ $errors->first() }}",
                                    showConfirmButton: true,
                                    timer: 3000
                                });
                            </script>
                            @endif
                            <form method="POST" action="{{ route('registerpost') }}" onsubmit="return validateForm()" enctype="multipart/form-data">
                                @csrf
                                <div>
                                    <div class="row justify-content-center">
                                        <div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label for="name" class="form-label">Name *</label>
                                                    <input type="text" class="form-control" id="name" name="name" placeholder="e.g., John Doe" value="{{ old('name') }}" maxlength="40" oninput="validateName(this)">
                                                    <small id="nameError" class="text-danger"></small>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="email" class="form-label">Email *</label>
                                                    <input type="email" class="form-control" id="email" name="email" placeholder="e.g., johndoe@example.com" value="{{ old('email') }}" oninput="validateEmail(this)">
                                                    <small id="emailError" class="text-danger"></small>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-12">
                                                    <label for="address" class="form-label">Address *</label>
                                                    <input type="text" class="form-control" id="address" name="address" placeholder="e.g., Pangasinan" value="{{ old('address') }}" maxlength="50" oninput="validateAddress(this)">
                                                    <small id="addressError" class="text-danger"></small>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-12">
                                                    <label for="gender" class="form-label">Gender</label>
                                                    <select class="form-select" id="gender" name="gender" required>
                                                        <option value="" selected disabled>Select your gender</option>
                                                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                                        <option value="others" {{ old('gender') == 'others' ? 'selected' : '' }}>Other</option>
                                                    </select>
                                                    <small id="genderError" class="text-danger"></small>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-12">
                                                    <label for="role" class="form-label">Register As</label>
                                                    <select class="form-select" id="role" name="role" required onchange="toggleIdUpload()">
                                                        <option value="" selected disabled>Select your role</option>
                                                        <option value="donor" {{ old('role') == 'donor' ? 'selected' : '' }}>Donor</option>
                                                        <option value="recipient" {{ old('role') == 'recipient' ? 'selected' : '' }}>Recipient</option>
                                                    </select>
                                                    <small id="roleError" class="text-danger"></small>
                                                </div>
                                            </div>

                                            <!-- Valid ID Upload Section -->
                                            <div class="row mb-3">
                                                <div class="col-md-12">
                                                    <div class="id-upload-section" id="validIdSection">
                                                        <h6 class="text-success mb-3">
                                                            <i class="fas fa-id-card"></i> Valid ID Requirement
                                                        </h6>

                                                        <div class="mb-3">
                                                            <label for="valid_id_type" class="form-label">Select Valid ID Type</label>
                                                            <select class="form-select" id="valid_id_type" name="valid_id_type">
                                                                <option value="" selected disabled>Select your valid ID</option>
                                                                <option value="National ID (PhilSys)" {{ old('valid_id_type') == 'National ID (PhilSys)' ? 'selected' : '' }}>National ID (PhilSys)</option>
                                                                <option value="Driver's License" {{ old('valid_id_type') == "Driver's License" ? 'selected' : '' }}>Driver's License</option>
                                                                <option value="Passport" {{ old('valid_id_type') == 'Passport' ? 'selected' : '' }}>Passport</option>
                                                                <option value="Voter's ID" {{ old('valid_id_type') == "Voter's ID" ? 'selected' : '' }}>Voter's ID</option>
                                                                <option value="Postal ID" {{ old('valid_id_type') == 'Postal ID' ? 'selected' : '' }}>Postal ID</option>
                                                                <option value="Senior Citizen ID" {{ old('valid_id_type') == 'Senior Citizen ID' ? 'selected' : '' }}>Senior Citizen ID</option>
                                                            </select>
                                                            <small class="form-text text-muted">Examples: National ID, Driver's License, Passport, Voter's ID, Postal ID, Senior Citizen ID</small>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="valid_id" class="form-label">Upload Valid ID</label>
                                                            <input type="file" class="form-control" id="valid_id" name="valid_id" accept=".jpg,.jpeg,.png,.pdf">
                                                            <small class="file-input-info">Accepted formats: JPG, JPEG, PNG, PDF (Max: 5MB)</small>
                                                            <small id="validIdError" class="text-danger"></small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Certificate Upload Section -->
                                            <div class="row mb-3">
                                                <div class="col-md-12">
                                                    <div class="id-upload-section" id="certificateSection">
                                                        <h6 class="text-success mb-3">
                                                            <i class="fas fa-file-certificate"></i> Additional Document Requirement
                                                        </h6>

                                                        <div class="mb-3">
                                                            <label for="certificate" class="form-label" id="certificateLabel"></label>
                                                            <input type="file" class="form-control" id="certificate" name="certificate" accept=".jpg,.jpeg,.png,.pdf">
                                                            <small class="file-input-info" id="certificateInfo"></small>
                                                            <small id="certificateError" class="text-danger"></small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <label for="contact" class="form-label">Contact</label>
                                                <input type="text" class="form-control" id="contact" name="contact" placeholder="e.g., 09123456789" value="{{ old('contact') }}" oninput="validateContact(this)" maxlength="11">
                                                <small id="contactError" class="text-danger"></small>
                                            </div>

                                            <div class="mb-3 position-relative">
                                                <label for="id_password" class="form-label">Password</label>
                                                <input type="password" class="form-control" id="id_password" name="password" placeholder="Enter your password">
                                                <i class="far fa-eye eye-icon" id="togglePassword" style="position: absolute; top: 60%; right: 10px; cursor: pointer;"></i>
                                                <small id="passwordError" class="text-danger"></small>

                                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                                <input type="password" class="form-control" id="confirm_password" name="password_confirmation" placeholder="Confirm your password" required>
                                                <i class="far fa-eye eye-icon" id="toggleConfirmPassword" style="position: absolute; top: 85%; right: 10px; cursor: pointer;"></i>
                                                <small id="confirmPasswordError" class="text-danger"></small>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-12">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="termsCheckbox" required>
                                                        <label class="form-check-label" for="termsCheckbox">
                                                            I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a>.
                                                        </label>
                                                    </div>
                                                    <small id="termsError" class="text-danger"></small>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-center align-items-center mt-3">
                                                <button type="submit" class="btn btn-primary">Register</button>
                                            </div>

                                            <div class="d-flex justify-content-center align-items-center position-bottom mt-3">
                                                <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">Terms and Conditions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>By registering on this website, you agree to the following Terms and Conditions in compliance with applicable Philippine laws:</p>
                    <h6>1. User Responsibilities</h6>
                    <p>a. You agree to provide accurate, current, and complete information during registration and update such information to keep it accurate and complete.<br>b. You are responsible for maintaining the confidentiality of your account and password and for all activities that occur under your account.</p>
                    <h6>2. Lawful Use</h6>
                    <p>a. You shall not use this platform for any unlawful purpose, including but not limited to fraud, identity theft, and dissemination of malicious content.<br>b. Any fraudulent or malicious activity shall be subject to prosecution under <strong>Republic Act No. 10175 (Cybercrime Prevention Act of 2012)</strong>.</p>
                    <h6>3. Data Privacy</h6>
                    <p>a. Your personal information will be collected and processed in accordance with <strong>Republic Act No. 10173 (Data Privacy Act of 2012)</strong>.<br>b. We are committed to ensuring the confidentiality, integrity, and availability of your personal data and will not disclose it without your consent unless required by law.</p>
                    <h6>4. Donations and Transactions</h6>
                    <p>a. All donations made through this platform are voluntary and non-refundable.<br>b. Any misuse of funds or misrepresentation of donations will be subject to penalties under <strong>Republic Act No. 10963 (Tax Reform for Acceleration and Inclusion Act)</strong> and other applicable financial regulations.</p>
                    <h6>5. Account Termination</h6>
                    <p>a. We reserve the right to suspend or terminate your account if you violate these terms.<br>b. Violations related to cybercrimes, financial fraud, or data privacy breaches will be reported to the appropriate authorities, including the National Bureau of Investigation (NBI) Cybercrime Division.</p>
                    <h6>6. Amendments</h6>
                    <p>a. These Terms and Conditions may be updated from time to time, and continued use of the platform signifies your acceptance of any changes.<br>b. We will notify users of significant updates through email or website announcements.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="conatain">
            <p>&copy; 2023 Cycle of Giving. All rights reserved.</p>
        </div>
    </footer>

    <button onclick="scrollToTop()" id="scrollTopBtn" title="Go to top">↑</button>

    <!-- Add this right before closing </body> tag for debugging -->
<script>
    // Debug: Check if form is being blocked
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const registerBtn = document.querySelector('button[type="submit"]');

        console.log('Form found:', form);
        console.log('Register button found:', registerBtn);

        if (registerBtn) {
            registerBtn.addEventListener('click', function(e) {
                console.log('Register button clicked');
                console.log('Form valid:', validateForm());
            });
        }

        if (form) {
            form.addEventListener('submit', function(e) {
                console.log('Form submitted');
                console.log('Validation result:', validateForm());
            });
        }
    });
</script>

<script>
    // Function to toggle ID upload sections based on role
    function toggleIdUpload() {
        const role = document.getElementById('role').value;
        const validIdSection = document.getElementById('validIdSection');
        const certificateSection = document.getElementById('certificateSection');
        const certificateLabel = document.getElementById('certificateLabel');
        const certificateInfo = document.getElementById('certificateInfo');

        // Reset both sections
        validIdSection.classList.remove('active');
        certificateSection.classList.remove('active');

        if (role === 'donor' || role === 'recipient') {
            validIdSection.classList.add('active');
            certificateSection.classList.add('active');

            if (role === 'donor') {
                certificateLabel.textContent = 'Upload Business Permit or SEC/DTI Registration';
                certificateInfo.textContent = 'Required for donor verification. Accepted formats: JPG, JPEG, PNG, PDF (Max: 5MB)';
            } else if (role === 'recipient') {
                certificateLabel.textContent = 'Upload Barangay Clearance / Certificate of Indigency';
                certificateInfo.textContent = 'Required for recipient verification. Accepted formats: JPG, JPEG, PNG, PDF (Max: 5MB)';
            }
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        const role = document.getElementById('role');
        if (role && role.value) {
            toggleIdUpload();
        }

        // Initialize eye icons
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#id_password');

        if (togglePassword && password) {
            togglePassword.addEventListener('click', function () {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.classList.toggle('fa-eye-slash');
                this.classList.toggle('show', type === 'text');
            });
        }

        const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
        const confirmPassword = document.querySelector('#confirm_password');

        if (toggleConfirmPassword && confirmPassword) {
            toggleConfirmPassword.addEventListener('click', function () {
                const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPassword.setAttribute('type', type);
                this.classList.toggle('fa-eye-slash');
                this.classList.toggle('show', type === 'text');
            });
        }
    });

    // Function to validate the Name field
    function validateName(input) {
        const nameError = document.getElementById('nameError');
        if (!nameError) return;

        const regex = /^[A-Za-z\s]+$/;
        if (input.value && !regex.test(input.value)) {
            nameError.textContent = 'Name should only contain letters and spaces.';
            input.value = input.value.replace(/[^A-Za-z\s]/g, '');
        } else {
            nameError.textContent = '';
        }
    }

    // Function to validate email
    function validateEmail(input) {
        const emailError = document.getElementById('emailError');
        if (!emailError) return;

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
        if (!addressError) return;

        const regex = /^[A-Za-z0-9\s,]+$/;
        if (input.value && !regex.test(input.value)) {
            addressError.textContent = 'Address should only contain letters, numbers, spaces, and commas.';
            input.value = input.value.replace(/[^A-Za-z0-9\s,]/g, '');
        } else {
            addressError.textContent = '';
        }
    }

    // Function to validate contact number
    function validateContact(input) {
        const contactError = document.getElementById('contactError');
        if (!contactError) return;

        let contactValue = input.value;
        contactValue = contactValue.replace(/\D/g, '');

        if (contactValue.length > 11) {
            contactValue = contactValue.slice(0, 11);
        }
        input.value = contactValue;

        if (contactValue.length === 0) {
            contactError.textContent = '';
            return;
        }

        if (!contactValue.startsWith('09')) {
            contactError.textContent = 'Invalid format. Number must start with "09".';
        } else if (contactValue.length !== 11) {
            contactError.textContent = 'Invalid length. Number must be exactly 11 digits.';
        } else {
            contactError.textContent = '';
        }
    }

    // Function to validate file uploads
    function validateFileUpload(input, errorElement, maxSize = 5) {
        if (!errorElement) return true;

        if (input.files.length > 0) {
            const file = input.files[0];
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
            const maxSizeBytes = maxSize * 1024 * 1024;

            if (!validTypes.includes(file.type)) {
                errorElement.textContent = 'Invalid file type. Please upload JPG, JPEG, PNG, or PDF files only.';
                input.value = '';
                return false;
            }

            if (file.size > maxSizeBytes) {
                errorElement.textContent = `File size too large. Maximum allowed size is ${maxSize}MB.`;
                input.value = '';
                return false;
            }

            errorElement.textContent = '';
            return true;
        }
        return true;
    }

    // Function to validate the entire form on submission
    function validateForm() {
        let isValid = true;

        // Basic field validation
        const requiredFields = ['name', 'email', 'address', 'gender', 'role', 'contact'];
        requiredFields.forEach(field => {
            const element = document.getElementById(field);
            const errorElement = document.getElementById(field + 'Error');

            if (element && errorElement) {
                if (!element.value.trim()) {
                    errorElement.textContent = 'This field is required.';
                    isValid = false;
                } else {
                    errorElement.textContent = '';
                }
            }
        });

        // Password validation
        const password = document.getElementById('id_password');
        const confirmPassword = document.getElementById('confirm_password');
        const passwordError = document.getElementById('passwordError');
        const confirmPasswordError = document.getElementById('confirmPasswordError');

        if (password && passwordError) {
            if (!password.value) {
                passwordError.textContent = 'Password is required.';
                isValid = false;
            } else if (password.value.length < 8) {
                passwordError.textContent = 'Password must be at least 8 characters.';
                isValid = false;
            } else {
                passwordError.textContent = '';
            }
        }

        if (confirmPassword && confirmPasswordError) {
            if (!confirmPassword.value) {
                confirmPasswordError.textContent = 'Please confirm your password.';
                isValid = false;
            } else if (password && confirmPassword.value !== password.value) {
                confirmPasswordError.textContent = 'Passwords do not match.';
                isValid = false;
            } else {
                confirmPasswordError.textContent = '';
            }
        }

        // Validate file uploads if role is selected
        const role = document.getElementById('role').value;
        if (role === 'donor' || role === 'recipient') {
            const validIdInput = document.getElementById('valid_id');
            const validIdError = document.getElementById('validIdError');
            const certificateInput = document.getElementById('certificate');
            const certificateError = document.getElementById('certificateError');
            const validIdType = document.getElementById('valid_id_type');

            // Validate Valid ID Type
            if (validIdType && !validIdType.value) {
                if (validIdError) validIdError.textContent = 'Please select a valid ID type.';
                isValid = false;
            } else if (validIdError) {
                validIdError.textContent = '';
            }

            // Validate file uploads
            if (validIdInput && validIdError) {
                if (validIdInput.files.length === 0) {
                    validIdError.textContent = 'Please upload your valid ID.';
                    isValid = false;
                } else if (!validateFileUpload(validIdInput, validIdError)) {
                    isValid = false;
                }
            }

            if (certificateInput && certificateError) {
                if (certificateInput.files.length === 0) {
                    certificateError.textContent = 'Please upload the required document.';
                    isValid = false;
                } else if (!validateFileUpload(certificateInput, certificateError)) {
                    isValid = false;
                }
            }
        }

        // Validate Terms and Conditions
        const termsCheckbox = document.getElementById('termsCheckbox');
        const termsError = document.getElementById('termsError');

        if (termsCheckbox && termsError) {
            if (!termsCheckbox.checked) {
                termsError.textContent = 'You must agree to the Terms and Conditions.';
                isValid = false;
            } else {
                termsError.textContent = '';
            }
        }

        // If form is valid, remove any SweetAlert prevention
        if (isValid) {
            const form = document.querySelector('form');
            if (form) {
                form.removeEventListener('submit', preventTermsSubmission);
            }
        }

        return isValid;
    }

    // Add file validation on change
    document.addEventListener('DOMContentLoaded', function() {
        const validIdInput = document.getElementById('valid_id');
        const certificateInput = document.getElementById('certificate');

        if (validIdInput) {
            validIdInput.addEventListener('change', function() {
                validateFileUpload(this, document.getElementById('validIdError'));
            });
        }

        if (certificateInput) {
            certificateInput.addEventListener('change', function() {
                validateFileUpload(this, document.getElementById('certificateError'));
            });
        }
    });

    // Fix for terms and conditions SweetAlert prevention
    function preventTermsSubmission(e) {
        const termsCheckbox = document.querySelector('#termsCheckbox');
        if (!termsCheckbox.checked) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'You must agree to the Terms and Conditions to proceed.',
                showConfirmButton: true,
            });
        }
    }

    // Initialize terms validation
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', preventTermsSubmission);
        }
    });

    // Scroll to top functionality
    var mybutton = document.getElementById("scrollTopBtn");
    if (mybutton) {
        window.onscroll = function() {scrollFunction()};
    }

    function scrollFunction() {
        if (mybutton) {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                mybutton.style.display = "block";
            } else {
                mybutton.style.display = "none";
            }
        }
    }

    function scrollToTop() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    }
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
