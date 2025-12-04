<script>

    // Scroll to top functions
    function scrollToTop() {
        document.body.scrollTop = 0; // For Safari
        document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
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
    // Notification Functions
    document.addEventListener("DOMContentLoaded", function() {
        loadNotifications();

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
    });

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

    // Request Modal Functions
    const categories = {
        wearable: {
            name: "Wearable",
            subcategories: [
                { id: "shirt", name: "Shirt", icon: "fa-tshirt" },
                { id: "pants", name: "Pants", icon: "fa-vest" },
                { id: "jacket", name: "Jacket", icon: "fa-jacket" },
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

    $(document).ready(function() {
        // Initialize DataTable with enhanced styling
        $('#requestsTable').DataTable({
            "order": [[5, "desc"]],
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
            },
            "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>'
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
    });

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

        // Load dynamic form fields based on category/subcategory
        const dynamicFields = $('#dynamicFormFields').empty();

        // Common fields with quantity and unit
        dynamicFields.append(`
            <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>${categories[category].name} Details</h5>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label"><i class="fas fa-calculator me-1"></i> Quantity Needed</label>
                    <div class="quantity-unit-container">
                        <input type="number" class="form-control quantity-input" name="quantity" required min="1" placeholder="Enter quantity">
                        <select class="form-select unit-select" name="unit" required>
                            ${getUnitOptions(category)}
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><i class="fas fa-calendar-alt me-1"></i> Urgency</label>
                    <select class="form-select" name="urgency" required>
                        <option value="">Select urgency</option>
                        <option value="asap">ASAP (As Soon As Possible)</option>
                        <option value="within_week">Within 1 Week</option>
                        <option value="within_month">Within 1 Month</option>
                        <option value="flexible">Flexible/No Rush</option>
                    </select>
                </div>
            </div>
        `);

        // Category-specific fields
        if (category === 'wearable') {
            const subcategoryName = $(`.category-tile[data-subcategory="${subcategory}"] span`).text();
            dynamicFields.append(`
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label"><i class="fas fa-tshirt me-1"></i> Type of Wearable</label>
                        <input type="text" class="form-control" name="wearable_type" value="${subcategoryName}" readonly>
                        <input type="hidden" name="wearable_type" value="${subcategoryName}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><i class="fas fa-ruler me-1"></i> Size Needed</label>
                        <select class="form-select" name="size" required>
                            ${getSizeOptions(subcategory)}
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label"><i class="fas fa-star me-1"></i> Acceptable Condition</label>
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
                        <label class="form-label"><i class="fas fa-list me-1"></i> Specific Items Needed</label>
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
                        <label class="form-label"><i class="fas fa-star me-1"></i> Acceptable Condition</label>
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
                        <label class="form-label"><i class="fas fa-list me-1"></i> Item Name / Description Needed</label>
                        <input type="text" class="form-control" name="item_description" placeholder="e.g., Rice cooker - working condition" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label"><i class="fas fa-star me-1"></i> Acceptable Condition</label>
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
                        <label class="form-label"><i class="fas fa-list me-1"></i> Specific Items Needed</label>
                        <input type="text" class="form-control" name="specific_items" placeholder="List the specific items you need" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label"><i class="fas fa-star me-1"></i> Acceptable Condition</label>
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

    function getUnitOptions(category) {
        const units = categoryUnits[category] || ["pieces"];
        let options = '<option value="" selected disabled>Select unit</option>';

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
            options += '<optgroup label="Children">';
            const childSizes = ['2T', '3T', '4T', '5T', '6X', '7-8', '10-12'];
            childSizes.forEach(size => {
                options += `<option value="${size}">${size}</option>`;
            });

            options += '<optgroup label="Teen/Adult">';
            const teenAdultSizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'];
            teenAdultSizes.forEach(size => {
                options += `<option value="${size}">${size}</option>`;
            });
        }

        return options;
    }
</script>
