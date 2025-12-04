<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<script>
    // Enhanced Notification System - FIXED VERSION
    document.addEventListener("DOMContentLoaded", function() {
        loadNotifications();

        function loadNotifications() {
            // ADDED: Check if notification elements exist
            const notifList = document.getElementById("notifList");
            const notifCount = document.getElementById("notifCount");
            const notificationBell = document.getElementById("notificationBell");

            if (!notifList || !notifCount || !notificationBell) {
                console.warn('Notification elements not found');
                return;
            }

            fetch("{{ route('notifications.show') }}")
                .then(res => {
                    if (!res.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return res.json();
                })
                .then(data => {
                    // Clear existing notifications except header
                    const header = notifList.querySelector('.dropdown-header');
                    const divider = notifList.querySelector('.dropdown-divider');
                    notifList.innerHTML = '';
                    if (header) notifList.appendChild(header);
                    if (divider) notifList.appendChild(divider);

                    // Show all notifications
                    if (data.notifications && data.notifications.length > 0) {
                        data.notifications.forEach(n => {
                            const notificationItem = document.createElement('li');
                            notificationItem.className = 'notification-item';
                            notificationItem.setAttribute('data-id', n.id);
                            notificationItem.innerHTML = `
                                <div class="notification-title">
                                    <span>${n.title || 'Notification'}</span>
                                    ${n.is_read ? '' : '<span class="badge bg-success badge-sm">New</span>'}
                                </div>
                                <div class="notification-message">${n.message || 'No message'}</div>
                                <div class="notification-time">${formatTime(n.created_at)}</div>
                            `;

                            // Add click handler to mark as read
                            notificationItem.addEventListener('click', function() {
                                markNotificationAsRead(n.id);
                            });

                            notifList.appendChild(notificationItem);
                        });

                        // Add bell animation if there are unread notifications
                        if (data.unreadCount > 0) {
                            notificationBell.classList.add('has-notifications');
                        } else {
                            notificationBell.classList.remove('has-notifications');
                        }
                    } else {
                        const noNotifications = document.createElement('li');
                        noNotifications.className = 'text-center py-3 text-muted';
                        noNotifications.textContent = 'No notifications';
                        notifList.appendChild(noNotifications);
                        notificationBell.classList.remove('has-notifications');
                    }

                    // Show unread count in badge
                    if (data.unreadCount > 0) {
                        notifCount.innerText = data.unreadCount;
                        notifCount.style.display = "inline";
                    } else {
                        notifCount.style.display = "none";
                    }
                })
                .catch(error => {
                    console.error('Error loading notifications:', error);
                    let notifList = document.getElementById("notifList");
                    if (notifList) {
                        const errorItem = document.createElement('li');
                        errorItem.className = 'text-center py-3 text-danger';
                        errorItem.textContent = 'Failed to load notifications';
                        notifList.appendChild(errorItem);
                    }
                });
        }

        function formatTime(dateString) {
            if (!dateString) return 'Unknown time';

            try {
                const date = new Date(dateString);
                const now = new Date();
                const diffInMs = now - date;
                const diffInMinutes = Math.floor(diffInMs / (1000 * 60));
                const diffInHours = Math.floor(diffInMs / (1000 * 60 * 60));
                const diffInDays = Math.floor(diffInMs / (1000 * 60 * 60 * 24));

                if (diffInMinutes < 1) {
                    return 'Just now';
                } else if (diffInMinutes < 60) {
                    return `${diffInMinutes} min ago`;
                } else if (diffInHours < 24) {
                    return `${diffInHours} hours ago`;
                } else if (diffInDays < 7) {
                    return `${diffInDays} days ago`;
                } else {
                    return date.toLocaleDateString();
                }
            } catch (e) {
                return 'Unknown time';
            }
        }

        function markNotificationAsRead(notificationId) {
            fetch("{{ route('notifications.read') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ notification_id: notificationId })
            }).then(() => {
                loadNotifications();
            }).catch(error => {
                console.error('Error marking notification as read:', error);
            });
        }

        // FIXED: Only mark all as read when explicitly clicked, not when bell is clicked
        const markAllReadBtn = document.querySelector('.mark-all-read');
        if (markAllReadBtn) {
            markAllReadBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                markAllAsRead();
            });
        }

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
            const notifCount = document.getElementById("notifCount");
            const notificationBell = document.getElementById("notificationBell");

            if (notifCount) notifCount.style.display = "none";
            if (notificationBell) notificationBell.classList.remove('has-notifications');

            // Reload notifications
            if (typeof loadNotifications === 'function') {
                loadNotifications();
            }
        }).catch(error => {
            console.error('Error marking all as read:', error);
            Swal.fire('Error', 'Failed to mark all notifications as read', 'error');
        });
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

    // DataTable and Form Handling - FIXED VERSION
    $(document).ready(function() {
        // Initialize DataTable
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

        // Handle urgency field for edit modals
        $('[id^=editUrgency]').change(function() {
            const id = this.id.replace('editUrgency', '');
            const specificDateField = $('#editSpecificDateField' + id);
            if ($(this).val() === 'specific') {
                specificDateField.show();
            } else {
                specificDateField.hide();
            }
        });

        // FIXED: Proper delete request handling
        $(document).on('click', '.delete-request', function(e) {
            e.preventDefault();
            const requestId = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Use proper DELETE method
                    $.ajax({
                        url: `/requests/${requestId}`,
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Your request has been deleted.',
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            console.error('Delete error:', xhr);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: xhr.responseJSON?.message || 'Failed to delete the request.',
                            });
                        }
                    });
                }
            });
        });

        // Edit form submission handler
        $('[id^=editForm]').submit(function(e) {
            e.preventDefault();
            const form = $(this);
            const url = form.attr('action');
            const formData = form.serialize();

            Swal.fire({
                title: 'Saving...',
                text: 'Please wait while we update the request.',
                showConfirmButton: false,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                type: 'PUT',
                url: url,
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: response.success || 'Request updated successfully',
                        showConfirmButton: true
                    }).then(() => {
                        window.location.reload();
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Failed to update request.'
                    });
                }
            });
        });

        // Initialize Analytics Charts with error handling
        initializeAnalyticsCharts();
    });

    // FIXED: Initialize Analytics Charts with proper error handling
    function initializeAnalyticsCharts() {
        try {
            // Status Distribution Chart
            const statusCtx = document.getElementById('statusDistributionChart');
            if (statusCtx) {
                // ADDED: Check if data exists, use fallback if not
                const statusData = @json($statusAnalytics ?? []);
                const filteredLabels = [];
                const filteredData = [];
                const filteredColors = [];

                const colors = ['#28a745', '#dc3545', '#ffc107', '#6c757d', '#17a2b8'];

                Object.keys(statusData).forEach((key, index) => {
                    if (statusData[key] > 0) {
                        filteredLabels.push(key.charAt(0).toUpperCase() + key.slice(1));
                        filteredData.push(statusData[key]);
                        filteredColors.push(colors[index] || '#6c757d');
                    }
                });

                // Only create chart if we have data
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
                                        padding: 10,
                                        boxWidth: 12,
                                        font: {
                                            size: 10
                                        }
                                    }
                                }
                            },
                            cutout: '60%'
                        }
                    });
                } else {
                    statusCtx.parentElement.innerHTML = '<p class="text-muted text-center py-4">No data available</p>';
                }
            }

            // Category Distribution Chart
            const categoryCtx = document.getElementById('categoryDistributionChart');
            if (categoryCtx) {
                const categoryData = @json($categoryAnalytics ?? {});

                if (Object.keys(categoryData).length > 0) {
                    new Chart(categoryCtx, {
                        type: 'bar',
                        data: {
                            labels: Object.keys(categoryData),
                            datasets: [{
                                label: 'Requests',
                                data: Object.values(categoryData),
                                backgroundColor: 'rgba(40, 167, 69, 0.7)',
                                borderColor: 'rgba(40, 167, 69, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    ticks: {
                                        font: {
                                            size: 10
                                        }
                                    }
                                },
                                y: {
                                    ticks: {
                                        font: {
                                            size: 10
                                        }
                                    }
                                }
                            }
                        }
                    });
                } else {
                    categoryCtx.parentElement.innerHTML = '<p class="text-muted text-center py-4">No data available</p>';
                }
            }

            // Monthly Trends Chart
            const monthlyCtx = document.getElementById('monthlyTrendsChart');
            if (monthlyCtx) {
                const monthlyLabels = @json($monthlyLabels ?? []);
                const monthlyData = @json($monthlyData ?? []);

                if (monthlyLabels.length > 0 && monthlyData.length > 0) {
                    new Chart(monthlyCtx, {
                        type: 'line',
                        data: {
                            labels: monthlyLabels,
                            datasets: [{
                                label: 'Requests',
                                data: monthlyData,
                                borderColor: '#ffc107',
                                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                                borderWidth: 2,
                                fill: true,
                                tension: 0.4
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
                                            size: 10
                                        }
                                    }
                                },
                                x: {
                                    ticks: {
                                        font: {
                                            size: 9
                                        },
                                        maxRotation: 45
                                    }
                                }
                            }
                        }
                    });
                } else {
                    monthlyCtx.parentElement.innerHTML = '<p class="text-muted text-center py-4">No data available</p>';
                }
            }
        } catch (error) {
            console.error('Error initializing charts:', error);
        }
    }

    // Enhanced Navbar scroll behavior - FIXED
    let lastScrollTop = 0;
    const navbar = document.querySelector('.navbar');

    if (navbar) {
        const navbarHeight = navbar.offsetHeight;
        document.body.style.paddingTop = navbarHeight + 'px';

        window.addEventListener('scroll', function() {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            if (scrollTop > lastScrollTop && scrollTop > navbarHeight) {
                // Scroll Down - hide navbar
                navbar.style.top = `-${navbarHeight}px`;
                navbar.style.opacity = "0";
            } else {
                // Scroll Up - show navbar
                navbar.style.top = "0";
                navbar.style.opacity = "1";
            }
            lastScrollTop = scrollTop;
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            document.body.style.paddingTop = navbar.offsetHeight + 'px';
        });
    }
</script>
