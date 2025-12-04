<script>
    // Pass PHP variable to JavaScript safely
    const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};

    document.addEventListener('DOMContentLoaded', function() {

        // --- Prevent Back Navigation After Logout ---
        function preventBackAfterLogout() {
            if (!isLoggedIn) {
                history.pushState(null, "", location.href);
                window.addEventListener("popstate", function () {
                    history.pushState(null, "", location.href);
                });
            }
        }
        preventBackAfterLogout();

        // --- Scroll to Top Button ---
        const scrollTopBtn = document.getElementById("scrollTopBtn");

        if (scrollTopBtn) {
            // Show button when user scrolls down
            window.onscroll = function() {
                if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                    scrollTopBtn.style.display = "block";
                } else {
                    scrollTopBtn.style.display = "none";
                }
            };

            // Scroll to top when button is clicked
            scrollTopBtn.addEventListener('click', function() {
                document.body.scrollTop = 0; // For Safari
                document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
            });
        }

        // --- Partner Link Alert (if needed) ---
        const partnerLinks = document.querySelectorAll('.partner-link');
        partnerLinks.forEach(function(link) {
            if (link.getAttribute('href') === 'javascript:void(0);' || link.getAttribute('href') === '#') {
                link.addEventListener('click', function(event) {
                    event.preventDefault(); // Prevent default action
                    alert('No link is available for this partner at the moment.');
                });
            }
        });

    });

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
</script>
