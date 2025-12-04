<!-- Main JavaScript -->
<script>
    // Store asset URL for use in JavaScript
    const assetUrl = '{{ asset("") }}';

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

        // Initialize DataTable and other functionality
        try {
            // Initialize DataTable with enhanced styling
            const donationsTable = $('#donationsTable');
            if (donationsTable.length) {
                donationsTable.DataTable({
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
            }

            // Photo modal handling
            $(document).on('click', '.view-photo', function(e) {
                e.preventDefault();
                const photos = JSON.parse($(this).attr('data-photos'));

                $('#carousel-inner').empty();
                photos.forEach((photo, index) => {
                    const activeClass = index === 0 ? 'active' : '';
                    $('#carousel-inner').append(`
                        <div class="carousel-item ${activeClass}">
                            <img src="${assetUrl}storage/${photo}" class="d-block w-100" alt="Donation Photo">
                        </div>
                    `);
                });

                // Show/hide navigation controls based on number of photos
                if (photos.length > 1) {
                    $('#photoCarousel').find('.carousel-control').show();
                } else {
                    $('#photoCarousel').find('.carousel-control').hide();
                }

                // Update modal title with photo count
                $('#photoModal .modal-title').text(`Donation Photos (${photos.length})`);

                // Initialize the modal
                const photoModal = new bootstrap.Modal(document.getElementById('photoModal'));
                photoModal.show();
            });

            // Function to update size options based on wearable type
            function updateSizeOptions(wearableType, selectElement) {
                if (!selectElement) return;

                selectElement.empty();
                selectElement.append('<option value="" disabled selected>Select size</option>');

                if (wearableType === 'Shoes') {
                    for (let i = 1; i <= 15; i++) {
                        selectElement.append(`<option value="${i}">${i}</option>`);
                    }
                } else {
                    const sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'];
                    sizes.forEach(size => {
                        selectElement.append(`<option value="${size}">${size}</option>`);
                    });
                }
            }

            // Handle the edit modal opening
            $(document).on('show.bs.modal', '[id^=editDonationModal]', function(event) {
                const modal = $(this);
                const wearableTypeSelect = modal.find('select[name="wearable_type"]');
                const sizeSelect = modal.find('select[name="size"]');
                const donationId = modal.attr('id').replace('editDonationModal', '');
                const originalSize = modal.find('select[name="size"]').val() || modal.find('input[name="size"]').val();

                if (wearableTypeSelect.length > 0 && sizeSelect.length > 0) {
                    const currentWearableType = wearableTypeSelect.val();
                    updateSizeOptions(currentWearableType, sizeSelect);
                    sizeSelect.val(originalSize);

                    wearableTypeSelect.off('change').on('change', function() {
                        const newWearableType = $(this).val();
                        updateSizeOptions(newWearableType, sizeSelect);
                    });
                }
            });

            // Delete button click handler
            $(document).on('click', '.delete-donation', function() {
                const donationId = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/donations/${donationId}`,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                Swal.fire('Deleted!', response.success, 'success').then(() => {
                                    window.location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire('Error', xhr.responseJSON?.message || 'Failed to delete donation', 'error');
                            }
                        });
                    }
                });
            });

            // Edit form submission handler
            $(document).on('submit', '[id^=editForm]', function(e) {
                e.preventDefault();
                const form = $(this);
                const formData = new FormData(form[0]);

                if (!form.length) return;

                const url = form.attr('action');

                Swal.fire({
                    title: 'Saving...',
                    text: 'Please wait while we update the donation.',
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: response.success,
                            showConfirmButton: true
                        }).then(() => {
                            window.location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire('Error', xhr.responseJSON?.message || 'Failed to update donation.', 'error');
                    }
                });
            });

            // Initialize Analytics Charts
            initializeDonorAnalyticsCharts();

        } catch (error) {
            console.error('Error in donation dashboard script:', error);
        }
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

    // Initialize Donor Analytics Charts
    function initializeDonorAnalyticsCharts() {
        // Status Distribution Chart (Doughnut Chart)
        const statusCtx = document.getElementById('statusDistributionChart').getContext('2d');
        const statusData = @json($statusAnalytics);

        // Filter out zero values for better visualization
        const filteredLabels = [];
        const filteredData = [];
        const filteredColors = [];

        const colors = ['#ffc107', '#28a745', '#dc3545', '#17a2b8']; // Yellow, Green, Red, Blue

        Object.keys(statusData).forEach((key, index) => {
            if (statusData[key] > 0) {
                const label = key.charAt(0).toUpperCase() + key.slice(1);
                filteredLabels.push(label);
                filteredData.push(statusData[key]);
                filteredColors.push(colors[index] || '#6c757d');
            }
        });

        if (filteredData.length > 0) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: filteredLabels,
                    datasets: [{
                        data: filteredData,
                        backgroundColor: filteredColors,
                        borderWidth: 1,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 8,
                                boxWidth: 10,
                                font: {
                                    size: 9
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '50%'
                }
            });
        } else {
            statusCtx.fillStyle = '#6c757d';
            statusCtx.font = '12px Arial';
            statusCtx.textAlign = 'center';
            statusCtx.fillText('No data available', statusCtx.canvas.width / 2, statusCtx.canvas.height / 2);
        }

        // Category Distribution Chart (Bar Chart)
        const categoryCtx = document.getElementById('categoryDistributionChart').getContext('2d');
        const categoryData = @json($categoryAnalytics);

        if (Object.keys(categoryData).length > 0) {
            new Chart(categoryCtx, {
                type: 'bar',
                data: {
                    labels: Object.keys(categoryData),
                    datasets: [{
                        label: 'Donations',
                        data: Object.values(categoryData),
                        backgroundColor: 'rgba(255, 193, 7, 0.7)',
                        borderColor: 'rgba(255, 193, 7, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                font: {
                                    size: 9
                                }
                            },
                            title: {
                                display: true,
                                text: 'Number of Donations',
                                font: {
                                    size: 10
                                }
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    size: 9
                                }
                            }
                        }
                    }
                }
            });
        } else {
            categoryCtx.fillStyle = '#6c757d';
            categoryCtx.font = '12px Arial';
            categoryCtx.textAlign = 'center';
            categoryCtx.fillText('No data available', categoryCtx.canvas.width / 2, categoryCtx.canvas.height / 2);
        }

        // Monthly Trends Chart (Line Chart)
        const monthlyCtx = document.getElementById('monthlyTrendsChart').getContext('2d');
        const monthlyLabels = @json($monthlyLabels);
        const monthlyData = @json($monthlyData);

        if (monthlyData.length > 0) {
            new Chart(monthlyCtx, {
                type: 'line',
                data: {
                    labels: monthlyLabels,
                    datasets: [{
                        label: 'Donations',
                        data: monthlyData,
                        borderColor: '#007bff',
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#007bff',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 1,
                        pointRadius: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                font: {
                                    size: 9
                                }
                            },
                            title: {
                                display: true,
                                text: 'Number of Donations',
                                font: {
                                    size: 10
                                }
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    size: 8
                                },
                                maxRotation: 45
                            }
                        }
                    }
                }
            });
        } else {
            monthlyCtx.fillStyle = '#6c757d';
            monthlyCtx.font = '12px Arial';
            monthlyCtx.textAlign = 'center';
            monthlyCtx.fillText('No data available', monthlyCtx.canvas.width / 2, monthlyCtx.canvas.height / 2);
        }
    }

    // Account Management Functions
    function confirmDeactivate() {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to undo this action!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, deactivate it!',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deactivateForm').submit();
            }
        });
    }

    function confirmDelete() {
        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to permanently delete this account?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm').submit();
            }
        });
    }
</script>
