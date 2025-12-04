<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
    let swiper;

    function initializeSwiper() {
        swiper = new Swiper('.swiper-container', {
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            keyboard: { enabled: true },
            touch: {
                enabled: true,
                dragSize: 20
            },
            mousewheel: {
                enabled: true
            }
        });
    }

    function openGallery(index) {
        const galleryCard = document.querySelectorAll('.gallery-card')[index];
        const images = JSON.parse(galleryCard.querySelector('.card').getAttribute('data-images'));
        const imagesHTML = images.map(img => `
            <div class="swiper-slide">
                <img src="{{ asset('storage/') }}/${img}" alt="Gallery Image">
            </div>
        `).join('');

        const swiperWrapper = document.querySelector('.swiper-wrapper');
        swiperWrapper.innerHTML = imagesHTML;

        if (swiper) {
            swiper.destroy(true, true);
        }
        initializeSwiper();

        document.querySelector('.floating-card').style.display = 'block';
        document.querySelector('.overlay').style.display = 'block';
    }

    function closeGallery() {
        document.querySelector('.floating-card').style.display = 'none';
        document.querySelector('.overlay').style.display = 'none';
    }

    document.querySelector('.overlay').addEventListener('click', closeGallery);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeGallery();
        }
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

    function loadNotifications() {
        // This function is defined in the DOMContentLoaded event above
        // It's declared here to make it accessible to markAllAsRead
        if (typeof window.loadNotifications === 'function') {
            window.loadNotifications();
        }
    }
</script>
