<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('faviconlogo.png') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Recipient Requests</title>
    @include('recipient.requestcss')
    <style>
        /* Enhanced CSS with validation styles */
        .required-field::after {
            content: " *";
            color: #dc3545;
        }

        .validation-error {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .request-limit-alert {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .severity-indicator {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .severity-disaster { background: #ff4757; color: white; }
        .severity-critical { background: #ff6348; color: white; }
        .severity-high { background: #ffa502; color: white; }
        .severity-medium { background: #ffd700; color: #000; }
        .severity-low { background: #2ed573; color: white; }

        .smart-recommendations {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .recommendation-item {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            backdrop-filter: blur(10px);
        }

        .quantity-counter {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-counter input {
            width: 80px;
            text-align: center;
        }

        .counter-btn {
            width: 35px;
            height: 35px;
            border: none;
            border-radius: 50%;
            background: #28a745;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .counter-btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }

        /* Existing styles */
        .welcome-banner {
            background: linear-gradient(135deg, #196f38 0%, #28a745 100%);
            border-radius: 12px;
            padding: 25px;
            color: white;
            margin-bottom: 25px;
        }

        .category-tiles {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            padding: 15px;
        }

        .category-tile {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: white;
        }

        .category-tile:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(40, 167, 69, 0.2);
            border-color: #28a745;
        }

        .form-screen {
            display: none;
        }

        .active-screen {
            display: block;
        }

        .back-button {
            margin-bottom: 15px;
            cursor: pointer;
            color: #28a745;
            font-weight: 500;
        }

        .motivation-quote {
            background: linear-gradient(135deg, #196f38 0%, #28a745 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin-bottom: 25px;
        }

        .support-section {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .support-tips {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .support-tip {
            text-align: center;
            padding: 20px;
        }

        .community-section {
            margin-top: 30px;
        }

        .community-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #28a745;
        }
    </style>
</head>
<body>
@include('recipient.requestheader')

<section>
    <div class="container-fluid">
        <div class="row">
            <div class="main-content">
                @if (session('success'))
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: '{{ session('success') }}',
                                showConfirmButton: true,
                                timer: 3000
                            });
                        });
                    </script>
                @endif

                @if ($errors->any())
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error!',
                                html: `@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach`,
                                showConfirmButton: true
                            });
                        });
                    </script>
                @endif

                <div class="container">
                    <!-- Request Limit Alert -->
                    @if($recipientcount >= 10)
                        <div class="request-limit-alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Request Limit Reached:</strong> You have reached the maximum limit of 10 requests.
                        </div>
                    @elseif($recipientcount >= 8)
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Heads up:</strong> You have {{ $recipientcount }}/10 requests. Maximum limit is 10 requests.
                        </div>
                    @endif

                    <!-- Welcome Banner -->
                    <div class="welcome-banner">
                        <h2><i class="fas fa-hands-helping me-2"></i>Welcome, {{ Auth::user()->name }}!</h2>
                        <p class="mb-0">Our community is here to support you. You have made <strong>{{ $recipientcount }}</strong> out of <strong>10</strong> allowed requests.</p>
                    </div>

                  <!-- Smart Recommendations - Most Donated Items -->
@if(isset($mostDonatedItems) && $mostDonatedItems->count() > 0)
    <div class="smart-recommendations">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4><i class="fas fa-lightbulb me-2"></i>Popular Donations Available</h4>
            <span class="badge bg-light text-dark">Community Generosity</span>
        </div>
        <p class="mb-3">Based on community donations, these items are frequently available:</p>

        @foreach($mostDonatedItems as $item)
            <div class="recommendation-item">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">{{ $item->subcategory }}</h6>
                        <small>
                            <i class="fas fa-hands-helping me-1"></i>{{ $item->donation_count }} donations •
                            <i class="fas fa-box me-1"></i>{{ $item->total_quantity_donated }} donated
                            @if($item->total_available_quantity > 0)
                                • <i class="fas fa-check-circle me-1"></i>{{ $item->total_available_quantity }} available
                            @endif
                        </small>
                    </div>
                    <span class="badge bg-success">Frequently Donated</span>
                </div>
            </div>
        @endforeach
    </div>
@else
    <!-- Show this when there are no donations yet -->
    <div class="smart-recommendations">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4><i class="fas fa-lightbulb me-2"></i>Community Support</h4>
            <span class="badge bg-light text-dark">Coming Soon</span>
        </div>
        <p class="mb-3">Our community is ready to help! Popular donation items will appear here as donors contribute.</p>
        <div class="recommendation-item">
            <div class="text-center">
                <i class="fas fa-hands-helping fa-2x mb-2"></i>
                <p class="mb-0">Be the first to request items you need</p>
            </div>
        </div>
    </div>
@endif

                    <!-- Motivation Quote -->
                    <div class="motivation-quote">
                        <p class="quote-text">"We rise by lifting others."</p>
                        <p class="quote-author">- Robert Ingersoll</p>
                    </div>

                    <!-- Support Section -->
                    <div class="support-section">
                        <div class="support-header">
                            <i class="fas fa-info-circle"></i>
                            <h4>Getting Support</h4>
                        </div>
                        <div class="support-tips">
                            <div class="support-tip">
                                <i class="fas fa-lightbulb"></i>
                                <h5>Be Specific</h5>
                                <p>Clearly describe what you need and why it's important for your situation</p>
                            </div>
                            <div class="support-tip">
                                <i class="fas fa-hand-holding-heart"></i>
                                <h5>Community Care</h5>
                                <p>Our community members are generous and want to help those in need</p>
                            </div>
                            <div class="support-tip">
                                <i class="fas fa-comments"></i>
                                <h5>Clear Communication</h5>
                                <p>Provide accurate contact information so donors can reach you</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3><i class="fas fa-list-alt me-2"></i>My Requests ({{ $recipientcount }}/10)</h3>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRequestModal"
                                {{ $recipientcount >= 10 ? 'disabled' : '' }}>
                            <i class="fas fa-plus"></i>
                            {{ $recipientcount >= 10 ? 'Request Limit Reached' : 'Click here to Request' }}
                        </button>
                    </div>

                    <!-- Create Request Modal -->
                    <div class="modal fade" id="createRequestModal" tabindex="-1" aria-labelledby="createRequestModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="createRequestModalLabel">
                                        <i class="fas fa-plus-circle me-2"></i>New Request
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <!-- Category Selection Screen -->
                                <div id="categorySelection" class="modal-body active-screen">
                                    <h5 class="text-center mb-4"><i class="fas fa-folder-open me-2"></i>Select Request Category</h5>
                                    <div class="category-tiles">
                                        <div class="category-tile" data-category="wearable">
                                            <i class="fas fa-tshirt"></i>
                                            <span>Wearable</span>
                                        </div>
                                        <div class="category-tile" data-category="food">
                                            <i class="fas fa-utensils"></i>
                                            <span>Food</span>
                                        </div>
                                        <div class="category-tile" data-category="hygiene">
                                            <i class="fas fa-pump-soap"></i>
                                            <span>Hygiene</span>
                                        </div>
                                        <div class="category-tile" data-category="school">
                                            <i class="fas fa-book"></i>
                                            <span>School Supplies</span>
                                        </div>
                                        <div class="category-tile" data-category="medical">
                                            <i class="fas fa-briefcase-medical"></i>
                                            <span>Medical</span>
                                        </div>
                                        <div class="category-tile" data-category="household">
                                            <i class="fas fa-home"></i>
                                            <span>Household Essentials</span>
                                        </div>
                                        <div class="category-tile" data-category="technology">
                                            <i class="fas fa-laptop"></i>
                                            <span>Technology & Electronics</span>
                                        </div>
                                        <div class="category-tile" data-category="disaster">
                                            <i class="fas fa-first-aid"></i>
                                            <span>Disaster Relief</span>
                                        </div>
                                        <div class="category-tile" data-category="toys">
                                            <i class="fas fa-gamepad"></i>
                                            <span>Toys & Recreation</span>
                                        </div>
                                        <div class="category-tile" data-category="senior">
                                            <i class="fas fa-wheelchair"></i>
                                            <span>Senior & Disability Support</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subcategory Selection Screen -->
                                <div id="subcategorySelection" class="modal-body form-screen">
                                    <div class="back-button" onclick="showScreen('categorySelection')">
                                        <i class="fas fa-arrow-left"></i> Back to Categories
                                    </div>
                                    <h5 class="text-center mb-4"><i class="fas fa-tags me-2"></i>Select Subcategory</h5>
                                    <div class="category-tiles" id="subcategoryTiles">
                                        <!-- Subcategories loaded dynamically -->
                                    </div>
                                </div>

                                <!-- Form Screen -->
                                <div id="requestFormContainer" class="modal-body form-screen">
                                    <div class="back-button" onclick="showScreen('subcategorySelection')">
                                        <i class="fas fa-arrow-left"></i> Back to Subcategories
                                    </div>
                                    <form id="requestForm" action="{{ route('requests.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="category" id="formCategory">
                                        <input type="hidden" name="subcategory" id="formSubcategory">

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label required-field"><i class="fas fa-user me-1"></i> Full Name</label>
                                                <input type="text" class="form-control" name="full_name" value="{{ Auth::user()->name }}" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label required-field"><i class="fas fa-phone me-1"></i> Contact Number</label>
                                                <input type="text" class="form-control" name="contact_number" value="{{ Auth::user()->contact }}" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label required-field"><i class="fas fa-map-marker-alt me-1"></i> Address / Barangay</label>
                                                <input type="text" class="form-control" name="address" value="{{ Auth::user()->address }}" readonly>
                                            </div>
                                        </div>

                                        <div id="dynamicFormFields">
                                            <!-- Dynamic form fields loaded here -->
                                        </div>

                                        <!-- Severity Level -->
                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <label class="form-label required-field">
                                                    <i class="fas fa-exclamation-triangle me-1"></i> Situation Severity Level
                                                </label>
                                                <select class="form-select" name="severity" id="severitySelect" required>
                                                    <option value="">Select severity level</option>
                                                    <option value="low">🟢 Low - Basic needs, no urgency</option>
                                                    <option value="medium">🟡 Medium - Important but can wait</option>
                                                    <option value="high">🟠 High - Urgent need affecting daily life</option>
                                                    <option value="critical">🔴 Critical - Emergency situation, health/safety risk</option>
                                                    <option value="disaster">🚨 Disaster - Natural disaster/calamity affected</option>
                                                </select>
                                                <div class="form-text">
                                                    <small>Please select the level that best describes your current situation</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label required-field">
                                                <i class="fas fa-file-alt me-1"></i> Description / Reason for Request
                                            </label>
                                            <textarea class="form-control" name="description" rows="4" required
                                                      placeholder="Please explain your need for this item in detail (minimum 10 characters)"
                                                      minlength="10" maxlength="1000"></textarea>
                                            <div class="form-text">
                                                <small id="charCount">0/1000 characters</small>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                                <i class="fas fa-paper-plane me-1"></i> Submit Request
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Requests Table -->
                    @if($requests->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped" id="requestsTable">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Item</th>
                                        <th>Quantity</th>
                                        <th>Severity</th>
                                        <th>Urgency</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($requests as $request)
                                        <tr>
                                            <td>{{ $request->category }}</td>
                                            <td>
                                                {{ $request->subcategory }}
                                                @if($request->wearable_type)
                                                    <br><small class="text-muted">{{ $request->wearable_type }}</small>
                                                @endif
                                                @if($request->size && $request->size != 'N/A')
                                                    <br><small class="text-muted">Size: {{ $request->size }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $request->quantity }} {{ $request->unit }}</td>
                                            <td>
                                                <span class="severity-indicator severity-{{ $request->severity }}">
                                                    {{ strtoupper($request->severity) }}
                                                </span>
                                            </td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $request->urgency)) }}</td>
                                            <td>
                                                <span class="badge
                                                    @if($request->status == 'pending') bg-warning
                                                    @elseif($request->status == 'approved') bg-info
                                                    @elseif($request->status == 'matched') bg-success
                                                    @elseif($request->status == 'rejected') bg-danger
                                                    @else bg-secondary @endif">
                                                    {{ ucfirst($request->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $request->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h4>No Requests Yet</h4>
                            <p class="text-muted">Start by creating your first request for items you need.</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRequestModal">
                                <i class="fas fa-plus"></i> Create First Request
                            </button>
                        </div>
                    @endif

                    <!-- Community Stories -->
                    <div class="community-section">
                        <h4 class="mb-3"><i class="fas fa-heart me-2"></i>Community Support Stories</h4>
                        <div class="community-card">
                            <p>"Thanks to the generous donors, my children had warm clothes for winter and supplies for school. This community support means more than you know."</p>
                            <p class="text-muted">- Maria, single mother of three</p>
                        </div>
                        <div class="community-card">
                            <p>"The medical supplies I received helped me manage my diabetes during a difficult financial time. Thank you for this life-changing support."</p>
                            <p class="text-muted">- James, retired veteran</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Scroll to Top Button -->
<button onclick="scrollToTop()" id="scrollTopBtn" title="Go to top">↑</button>

<script>
    // Categories and configuration
    const categories = {
        wearable: {
            name: "Wearable",
            subcategories: [
                { id: "shirt", name: "Shirt", icon: "fa-tshirt" },
                { id: "pants", name: "Pants", icon: "fa-vest" },
                { id: "jacket", name: "Jacket", icon: "fa-vest-patches" },
                { id: "shoes", name: "Shoes", icon: "fa-shoe-prints" },
                { id: "underwear", name: "Underwear", icon: "fa-socks" }
            ]
        },
        food: {
            name: "Food",
            subcategories: [
                { id: "groceries", name: "Groceries", icon: "fa-shopping-basket" },
                { id: "meals", name: "Prepared Meals", icon: "fa-utensils" },
                { id: "babyfood", name: "Baby Food", icon: "fa-baby" }
            ]
        },
        hygiene: {
            name: "Hygiene",
            subcategories: [
                { id: "soap", name: "Soap/Shampoo", icon: "fa-soap" },
                { id: "toothpaste", name: "Toothpaste/Brush", icon: "fa-tooth" },
                { id: "sanitary", name: "Sanitary Products", icon: "fa-pump-medical" }
            ]
        },
        school: {
            name: "School Supplies",
            subcategories: [
                { id: "notebooks", name: "Notebooks", icon: "fa-book" },
                { id: "pens", name: "Pens/Pencils", icon: "fa-pen" },
                { id: "bag", name: "School Bag", icon: "fa-briefcase" }
            ]
        },
        medical: {
            name: "Medical",
            subcategories: [
                { id: "medicine", name: "Medicine", icon: "fa-pills" },
                { id: "first_aid", name: "First Aid", icon: "fa-first-aid" },
                { id: "equipment", name: "Medical Equipment", icon: "fa-wheelchair" }
            ]
        },
        household: {
            name: "Household Essentials",
            subcategories: [
                { id: "kitchen_tools", name: "Kitchen Tools", icon: "fa-utensils" },
                { id: "beds_linens", name: "Beds & Linens", icon: "fa-bed" },
                { id: "furniture", name: "Furniture", icon: "fa-couch" },
                { id: "lighting_appliances", name: "Lighting & Appliances", icon: "fa-lightbulb" },
                { id: "cleaning_supplies", name: "Cleaning Supplies", icon: "fa-broom" }
            ]
        },
        technology: {
            name: "Technology and Electronics",
            subcategories: [
                { id: "mobile_phones", name: "Mobile Phones", icon: "fa-mobile-alt" },
                { id: "tablets_laptops", name: "Tablets / Laptops", icon: "fa-laptop" },
                { id: "computers", name: "Computers", icon: "fa-desktop" },
                { id: "computer_accessories", name: "Computer Accessories", icon: "fa-keyboard" },
                { id: "printers_scanners", name: "Printers / Scanners", icon: "fa-print" },
                { id: "chargers_power_banks", name: "Chargers / Power Banks", icon: "fa-battery-full" },
                { id: "audio_devices", name: "Audio Devices", icon: "fa-headphones" },
                { id: "cables_adapters", name: "Cables / Adapters", icon: "fa-plug" },
                { id: "small_appliances", name: "Small Appliances", icon: "fa-plug" }
            ]
        },
        disaster: {
            name: "Disaster Relief and Emergency",
            subcategories: [
                { id: "first_aid_kits", name: "First Aid Kits & Medical Supplies", icon: "fa-first-aid" },
                { id: "emergency_food_packs", name: "Emergency Food Packs", icon: "fa-utensils" },
                { id: "bottled_water", name: "Bottled Water & Drinks", icon: "fa-wine-bottle" },
                { id: "blankets_sleeping_mats", name: "Blankets & Sleeping Mats", icon: "fa-bed" },
                { id: "clothing_evacuees", name: "Clothing (for evacuees)", icon: "fa-tshirt" },
                { id: "hygiene_kits", name: "Hygiene Kits", icon: "fa-soap" },
                { id: "flashlights_batteries", name: "Flashlights / Batteries / Power Banks", icon: "fa-lightbulb" },
                { id: "tents_tarpaulins", name: "Tents / Tarpaulins", icon: "fa-campground" },
                { id: "rescue_equipment", name: "Rescue Equipment", icon: "fa-life-ring" }
            ]
        },
        toys: {
            name: "Toys and Recreational Items",
            subcategories: [
                { id: "stuffed_toys", name: "Stuffed Toys", icon: "fa-stuffed-toys" },
                { id: "educational_toys", name: "Educational Toys", icon: "fa-puzzle-piece" },
                { id: "board_card_games", name: "Board & Card Games", icon: "fa-dice" },
                { id: "outdoor_sports", name: "Outdoor/Sports Equipment", icon: "fa-baseball-ball" },
                { id: "musical_instruments", name: "Musical Instruments", icon: "fa-guitar" },
                { id: "art_craft", name: "Art & Craft Materials", icon: "fa-palette" }
            ]
        },
        senior: {
            name: "Senior and Disability Support",
            subcategories: [
                { id: "walking_canes", name: "Walking Canes", icon: "fa-walking-cane" },
                { id: "wheelchairs", name: "Wheelchairs", icon: "fa-wheelchair" },
                { id: "crutches", name: "Crutches", icon: "fa-crutches" },
                { id: "adult_diapers", name: "Adult Diapers", icon: "fa-baby" },
                { id: "hearing_aids", name: "Hearing Aids", icon: "fa-deaf" },
                { id: "medical_alert_devices", name: "Medical Alert Devices", icon: "fa-bell" }
            ]
        }
    };

    const categoryUnits = {
        wearable: ["pieces", "pairs", "sets"],
        food: ["kg", "grams", "liters", "pieces", "packets", "boxes"],
        hygiene: ["pieces", "packs", "bottles", "tubes", "boxes"],
        school: ["pieces", "packs", "sets", "boxes"],
        medical: ["pieces", "packs", "bottles", "boxes", "strips"],
        household: ["pieces", "sets", "pairs", "units"],
        technology: ["pieces", "units", "sets"],
        disaster: ["pieces", "packs", "kits", "bottles", "boxes"],
        toys: ["pieces", "sets", "pairs"],
        senior: ["pieces", "pairs", "units", "packs"]
    };

    let currentCategory = null;
    let currentSubcategory = null;

    // Enhanced JavaScript with validation
    document.addEventListener('DOMContentLoaded', function() {
        // Character counter for description
        const descriptionTextarea = document.querySelector('textarea[name="description"]');
        const charCount = document.getElementById('charCount');

        if (descriptionTextarea && charCount) {
            descriptionTextarea.addEventListener('input', function() {
                const length = this.value.length;
                charCount.textContent = `${length}/1000 characters`;

                if (length < 10) {
                    charCount.style.color = '#dc3545';
                } else if (length > 900) {
                    charCount.style.color = '#ffc107';
                } else {
                    charCount.style.color = '#28a745';
                }
            });
        }

        // Form validation before submission
        const requestForm = document.getElementById('requestForm');
        if (requestForm) {
            requestForm.addEventListener('submit', function(e) {
                const quantity = document.querySelector('input[name="quantity"]');
                if (quantity && quantity.value > 20) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Quantity Limit Exceeded',
                        text: 'Maximum quantity per item is 20. Please adjust your request.',
                        confirmButtonColor: '#28a745'
                    });
                    return false;
                }

                const description = document.querySelector('textarea[name="description"]');
                if (description && description.value.length < 10) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Description Too Short',
                        text: 'Please provide a more detailed description (at least 10 characters).',
                        confirmButtonColor: '#28a745'
                    });
                    return false;
                }

                // Show loading state
                const submitBtn = document.getElementById('submitBtn');
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
                    submitBtn.disabled = true;
                }
            });
        }

        // Initialize DataTable
        $('#requestsTable').DataTable({
            "order": [[6, "desc"]],
            "pageLength": 10,
            "responsive": true,
            "language": {
                "search": "<i class='fas fa-search'></i> Search:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "paginate": {
                    "previous": "<i class='fas fa-chevron-left'></i>",
                    "next": "<i class='fas fa-chevron-right'></i>"
                }
            }
        });

        // Reset modal when closed
        $('#createRequestModal').on('hidden.bs.modal', function() {
            showScreen('categorySelection');
        });

        // Category tile click handler
        $('.category-tile').click(function() {
            currentCategory = $(this).data('category');
            showSubcategories(currentCategory);
        });

        // Load notifications when page loads
        loadNotifications();
    });

    // Notification Functions - Integrated from landing page
    function loadNotifications() {
        fetch("{{ route('notifications.show') }}")
            .then(res => res.json())
            .then(data => {
                let notifList = document.getElementById("notifList");
                let notifCount = document.getElementById("notifCount");
                let notificationBell = document.getElementById("notificationBell");

                // Clear existing notifications
                notifList.innerHTML = '<li class="dropdown-header d-flex justify-content-between align-items-center"><span>Notifications</span></li><li><hr class="dropdown-divider"></li>';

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
            loadNotifications();
        });
    }

    // Notification bell click handler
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

    // Scroll to top functions
    function scrollToTop() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    }

    // Get the button
    var scrollTopBtn = document.getElementById("scrollTopBtn");

    // When the user scrolls down 20px from the top of the document, show the button
    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
        if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
            scrollTopBtn.style.display = "flex";
        } else {
            scrollTopBtn.style.display = "none";
        }
    }

    function showScreen(screenId) {
        $('.modal-body').removeClass('active-screen').addClass('form-screen');
        $('#' + screenId).removeClass('form-screen').addClass('active-screen');
    }

    function showSubcategories(category) {
        $('#subcategoryTiles').empty();
        const categoryData = categories[category];

        // Set the form category
        $('#formCategory').val(categoryData.name);

        // Add subcategory tiles
        categoryData.subcategories.forEach(subcat => {
            $('#subcategoryTiles').append(`
                <div class="category-tile" data-subcategory="${subcat.id}" onclick="showRequestForm('${category}', '${subcat.id}')">
                    <i class="fas ${subcat.icon}"></i>
                    <span>${subcat.name}</span>
                </div>
            `);
        });

        showScreen('subcategorySelection');
    }

    function showRequestForm(category, subcategory) {
        currentSubcategory = subcategory;

        // Set the form subcategory
        $('#formSubcategory').val($(`.category-tile[data-subcategory="${subcategory}"] span`).text());

        const dynamicFields = $('#dynamicFormFields').empty();
        dynamicFields.append(`
            <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>${categories[category].name} Details</h5>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label required-field"><i class="fas fa-calculator me-1"></i> Quantity Needed</label>
                    <div class="quantity-unit-container">
                        <input type="number" class="form-control quantity-input" name="quantity" required min="1" max="20" value="1">
                        <select class="form-select unit-select" name="unit" required>
                            ${getUnitOptions(category)}
                        </select>
                    </div>
                    <div class="form-text">
                        <small>Maximum 20 items per request</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label required-field"><i class="fas fa-calendar-alt me-1"></i> Urgency Timeline</label>
                    <select class="form-select" name="urgency" required>
                        <option value="">Select urgency</option>
                        <option value="asap">🚨 ASAP (As Soon As Possible)</option>
                        <option value="within_week">📅 Within 1 Week</option>
                        <option value="within_month">📆 Within 1 Month</option>
                        <option value="flexible">🔄 Flexible/No Rush</option>
                    </select>
                </div>
            </div>
        `);

        // Setup quantity counter
        setTimeout(setupQuantityCounter, 100);

        // Category-specific fields
        if (category === 'wearable') {
            const subcategoryName = $(`.category-tile[data-subcategory="${subcategory}"] span`).text();
            dynamicFields.append(`
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label required-field"><i class="fas fa-tshirt me-1"></i> Type of Wearable</label>
                        <input type="text" class="form-control" name="wearable_type" value="${subcategoryName}" readonly>
                        <input type="hidden" name="wearable_type" value="${subcategoryName}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required-field"><i class="fas fa-ruler me-1"></i> Size Needed</label>
                        <select class="form-select" name="size" required>
                            ${getSizeOptions(subcategory)}
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label required-field"><i class="fas fa-star me-1"></i> Acceptable Condition</label>
                        <select class="form-select" name="condition" required>
                            <option value="Gently Used">Gently Used</option>
                            <option value="New">New</option>
                            <option value="Any">Any Condition</option>
                        </select>
                    </div>
                </div>
            `);
        } else if (category === 'food' || category === 'medical') {
            dynamicFields.append(`
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label required-field"><i class="fas fa-list me-1"></i> Specific Items Needed</label>
                        <input type="text" class="form-control" name="specific_items" placeholder="e.g., Rice, Canned goods, Milk" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label"><i class="fas fa-calendar-times me-1"></i> Expiration Date Requirement</label>
                        <select class="form-select" name="expiration_preference">
                            <option value="any">Any expiration date</option>
                            <option value="3_months">At least 3 months remaining</option>
                            <option value="6_months">At least 6 months remaining</option>
                            <option value="1_year">At least 1 year remaining</option>
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label required-field"><i class="fas fa-star me-1"></i> Acceptable Condition</label>
                        <select class="form-select" name="condition" required>
                            <option value="Fresh/New">Fresh/New</option>
                            <option value="Non-perishable">Non-perishable</option>
                            <option value="Any">Any Condition</option>
                        </select>
                    </div>
                </div>
            `);
        } else if (category === 'household' || category === 'technology' || category === 'disaster' ||
                    category === 'toys' || category === 'senior') {
            dynamicFields.append(`
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label required-field"><i class="fas fa-list me-1"></i> Item Name / Description Needed</label>
                        <input type="text" class="form-control" name="item_description" placeholder="e.g., Rice cooker - working condition" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label required-field"><i class="fas fa-star me-1"></i> Acceptable Condition</label>
                        <select class="form-select" name="condition" required>
                            ${getConditionOptions(category)}
                        </select>
                    </div>
                </div>
            `);

            if (category === 'technology') {
                dynamicFields.append(`
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label"><i class="fas fa-plug me-1"></i> Required Accessories</label>
                            <input type="text" class="form-control" name="accessories_included" placeholder="e.g., charger, cables">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><i class="fas fa-check-circle me-1"></i> Functionality Requirement</label>
                            <select class="form-select" name="functionality_requirement">
                                <option value="fully_functional">Must be fully functional</option>
                                <option value="minor_issues">Minor issues acceptable</option>
                                <option value="any">Any condition acceptable</option>
                            </select>
                        </div>
                    </div>
                `);
            }
        } else {
            dynamicFields.append(`
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label required-field"><i class="fas fa-list me-1"></i> Specific Items Needed</label>
                        <input type="text" class="form-control" name="specific_items" placeholder="List the specific items you need" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label required-field"><i class="fas fa-star me-1"></i> Acceptable Condition</label>
                        <select class="form-select" name="condition" required>
                            <option value="New">New</option>
                            <option value="Used - Good">Used - Good</option>
                            <option value="Used - Fair">Used - Fair</option>
                            <option value="Any">Any Condition</option>
                        </select>
                    </div>
                </div>
            `);
        }

        showScreen('requestFormContainer');
    }

    // Quantity counter functionality
    function setupQuantityCounter() {
        const quantityInput = document.querySelector('input[name="quantity"]');
        if (quantityInput) {
            // Create counter buttons
            const counterHTML = `
                <div class="quantity-counter">
                    <button type="button" class="counter-btn" onclick="decreaseQuantity()">-</button>
                    <input type="number" name="quantity" class="form-control" value="1" min="1" max="20" required>
                    <button type="button" class="counter-btn" onclick="increaseQuantity()">+</button>
                    <small class="text-muted">Max: 20</small>
                </div>
            `;
            quantityInput.parentElement.innerHTML = counterHTML;
        }
    }

    function increaseQuantity() {
        const input = document.querySelector('input[name="quantity"]');
        if (input && parseInt(input.value) < 20) {
            input.value = parseInt(input.value) + 1;
        }
    }

    function decreaseQuantity() {
        const input = document.querySelector('input[name="quantity"]');
        if (input && parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    }

    function getUnitOptions(category) {
        const units = categoryUnits[category] || ["pieces"];
        let options = '<option value="">Select unit</option>';

        units.forEach(unit => {
            options += `<option value="${unit}">${unit}</option>`;
        });

        return options;
    }

    function getConditionOptions(category) {
        let options = '';

        switch(category) {
            case 'household':
                options = `
                    <option value="Brand New">Brand New</option>
                    <option value="Gently Used (Good Condition)">Gently Used (Good Condition)</option>
                    <option value="Used (Needs minor repair)">Used (Needs minor repair)</option>
                    <option value="Any">Any Condition</option>
                `;
                break;
            case 'technology':
                options = `
                    <option value="Brand New">Brand New</option>
                    <option value="Gently Used (Fully Functional)">Gently Used (Fully Functional)</option>
                    <option value="Used (Minor Issues)">Used (Minor Issues)</option>
                    <option value="Needs Repair / Parts">Needs Repair / Parts</option>
                    <option value="Any">Any Condition</option>
                `;
                break;
            case 'disaster':
                options = `
                    <option value="Brand New">Brand New</option>
                    <option value="Gently Used (Clean and Functional)">Gently Used (Clean and Functional)</option>
                    <option value="Any">Any Condition</option>
                `;
                break;
            case 'toys':
                options = `
                    <option value="Brand New">Brand New</option>
                    <option value="Gently Used (Good Condition)">Gently Used (Good Condition)</option>
                    <option value="Used (Still Functional)">Used (Still Functional)</option>
                    <option value="Any">Any Condition</option>
                `;
                break;
            case 'senior':
                options = `
                    <option value="Brand New">Brand New</option>
                    <option value="Gently Used">Gently Used</option>
                    <option value="Needs Minor Repair">Needs Minor Repair</option>
                    <option value="Any">Any Condition</option>
                `;
                break;
            default:
                options = `
                    <option value="New">New</option>
                    <option value="Used - Good">Used - Good</option>
                    <option value="Used - Fair">Used - Fair</option>
                    <option value="Any">Any Condition</option>
                `;
        }

        return options;
    }

    function getSizeOptions(subcategory) {
        let options = '<option value="" selected disabled>Select size</option>';

        if (subcategory === 'shoes') {
            const shoeSizes = ['3', '4', '5', '6', '7', '8', '9', '10', '11', '12'];
            shoeSizes.forEach(size => {
                options += `<option value="${size}">Size ${size}</option>`;
            });
        } else if (subcategory === 'other') {
            options = '<option value="N/A">Not applicable</option>';
        } else {
            options += '<optgroup label="Infant/Toddler">';
            const childrenSizes = ['2T', '3T', '4T', '5T', '6X', '7-8', '10-12'];
            childrenSizes.forEach(size => {
                options += `<option value="${size}">${size}</option>`;
            });
            options += '</optgroup>';

            options += '<optgroup label="Teen/Adult">';
            const teenAdultSizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'];
            teenAdultSizes.forEach(size => {
                options += `<option value="${size}">${size}</option>`;
            });
        }

        return options;
    }
</script>
</body>
</html>
