<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<script>
    // Notification Functions - Added from request page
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

    // Scroll to Top Functionality from aboutususer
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
</script>

<script>
    //This section is only needed if you want to add an alert to the third image as it does not have a link.
    document.addEventListener('DOMContentLoaded', function() {
        var partnerLinks = document.querySelectorAll('.partner-link');

        partnerLinks.forEach(function(link, index) {
            if (index === 2 && link.getAttribute('href') === 'javascript:void(0);') { // Check if it's the third link and has no proper link
                link.addEventListener('click', function(event) {
                    event.preventDefault(); // Prevent default action (navigation)
                    alert('No link provided for this partner.');
                });
            }
        });
    });
</script>
