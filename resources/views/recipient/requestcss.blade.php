<style>
    /* Main Body Styles */
    body {
        background-color: #f4f9f4;
        font-family: 'Arial', sans-serif;
        color: #34495e;
    }

    .navbar {
        transition: top 0.3s ease, opacity 0.3s ease;
        position: fixed;
        width: 100%;
        z-index: 1000;
        top: 0;
        opacity: 1;
    }

    .logo-text {
        font-size: 20px;
        margin-left: 10px;
    }

    .btn-primary {
        background-color: #196f38;
        border: none;
        padding: 12px 35px;
        font-size: 1.1rem;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #2c7a5b;
    }

    .sidebar {
        background-color: #000000;
        padding-top: 20px;
        margin-top: 70px;
    }

    .sidebar a {
        padding: 10px 20px;
        text-decoration: none;
        color: #FEFBF6;
        display: block;
    }

    .sidebar a:hover {
        background-color: #2c7a5b;
        color: white;
    }

    .main-content {
        background-color: #ffffff;
        padding: 40px;
        min-height: 100vh;
        margin-top: 70px;
    }

    .card {
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .table td, .table th {
        vertical-align: middle;
        text-align: center;
    }

    .img {
        width: 100px;
        height: 100px;
    }

    div.dataTables_filter input {
        margin-bottom: 1rem;
    }

    .gallery {
        width: 250px;
    }

    .nav-link:hover {
        color: #ffd000 !important;
    }

    .dropdown-menu {
        background-color: rgb(255, 255, 255);
    }

    .dropdown-item {
        color: rgb(0, 0, 0);
    }

    .badge {
        font-size: 0.9rem;
    }

    .bg-warning {
        background-color: #ffc107 !important;
    }

    .bg-danger {
        background-color: #dc3545 !important;
    }

    .bg-success {
        background-color: #28a745 !important;
    }

    .bg-primary {
        background-color: #007bff !important;
    }

    .bg-secondary {
        background-color: #6c757d !important;
    }

    /* Green theme for all icons */
    .btn i, .category-tile i, .modal-title i, .badge i, .form-label i {
        color: #28a745 !important;
    }

    /* Enhanced table styling */
    #requestsTable {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    #requestsTable thead {
        background: linear-gradient(135deg, #196f38 0%, #28a745 100%);
    }

    #requestsTable thead th {
        color: white;
        font-weight: 600;
        padding: 15px 10px;
        border: none;
    }

    #requestsTable tbody tr {
        transition: all 0.3s ease;
    }

    #requestsTable tbody tr:hover {
        background-color: rgba(40, 167, 69, 0.05);
        transform: translateY(-1px);
    }

    #requestsTable tbody td {
        padding: 12px 10px;
        vertical-align: middle;
        border-color: #e9ecef;
    }

    .table-responsive {
        border-radius: 10px;
    }

    /* Badge styling */
    .badge {
        padding: 8px 12px;
        border-radius: 20px;
        font-weight: 500;
    }

    .bg-warning { background-color: #ffc107 !important; color: #000 !important; }
    .bg-success { background-color: #28a745 !important; }
    .bg-danger { background-color: #dc3545 !important; }
    .bg-info { background-color: #17a2b8 !important; }
    .bg-secondary { background-color: #6c757d !important; }

    /* Button styling */
    .btn-sm {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.875rem;
    }

    /* Category tiles styling */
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

    .category-tile i {
        font-size: 2rem;
        margin-bottom: 10px;
        color: #28a745 !important;
    }

    .back-button {
        margin-bottom: 15px;
        cursor: pointer;
        color: #28a745;
        font-weight: 500;
    }

    .back-button i {
        margin-right: 5px;
        color: #28a745 !important;
    }

    .form-screen {
        display: none;
    }

    .active-screen {
        display: block;
    }

    /* Form styling */
    .form-label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 2px solid #e9ecef;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    /* Modal header styling */
    .modal-header {
        background: linear-gradient(135deg, #196f38 0%, #28a745 100%);
        color: white;
        border-radius: 10px 10px 0 0;
    }

    .modal-title {
        font-weight: 600;
    }

    .btn-close {
        filter: invert(1);
    }

    /* New styles for recipient dashboard */
    .welcome-banner {
        background: linear-gradient(135deg, #196f38 0%, #28a745 100%);
        border-radius: 12px;
        padding: 25px;
        color: white;
        margin-bottom: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .support-section {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .support-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }

    .support-header i {
        font-size: 2rem;
        margin-right: 15px;
        color: #28a745 !important;
    }

    .support-tips {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }

    .support-tip {
        background: white;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }

    .support-tip i {
        font-size: 2rem;
        color: #28a745 !important;
        margin-bottom: 15px;
    }

    .community-section {
        margin-bottom: 30px;
    }

    .community-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        margin-bottom: 15px;
        border-left: 4px solid #28a745;
    }

    .motivation-quote {
        background: linear-gradient(135deg, #196f38 0%, #28a745 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        margin-bottom: 25px;
    }

    .quote-text {
        font-size: 1.2rem;
        font-style: italic;
        margin-bottom: 10px;
    }

    .quote-author {
        font-weight: 600;
    }

    /* Quantity and Unit styling */
    .quantity-unit-container {
        display: flex;
        gap: 10px;
    }

    .quantity-input {
        flex: 2;
    }

    .unit-select {
        flex: 1;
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
        /* padding: 12px 15px; */
        border-bottom: 1px solid #f0f0f0;
        word-wrap: break-word;
        /* white-space: normal; */
        line-height: 1.4;
    }

    .dropdown-item:last-child {
        border-bottom: none;
    }

    .dropdown-item:hover {
        background-color: #f8f9fa;
    }

    /* Notification item specific styling */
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
        justify-content: space-between;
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

    /* Badge styling */
    #notifCount {
        font-size: 0.7rem;
        padding: 3px 6px;
        min-width: 18px;
        height: 18px;
        font-weight: 600;
    }

    /* Bell icon animation */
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

    /* Custom scrollbar for dropdown */
    .dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }

    .dropdown-menu::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .dropdown-menu::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }

    .dropdown-menu::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Unread notification indicator
    .notification-item.unread {
        background-color: #f0f9f4;
        border-left: 3px solid #196f38;
    }

    .notification-item.unread .notification-title {
        color: #196f38;
        font-weight: 700;
    } */

    /* No notifications styling */
    .dropdown-menu .text-center {
        padding: 30px 15px;
        color: #999;
        font-style: italic;
        background-color: #fafafa;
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

    /* Loading state */
    .notification-loading {
        text-align: center;
        padding: 20px;
        color: #999;
    }

    .notification-loading::after {
        content: 'Loading...';
        animation: dots 1.5s steps(4, end) infinite;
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
        align-items: center;
        justify-content: center;
    }

    @keyframes dots {
        0%, 20% { content: 'Loading'; }
        40% { content: 'Loading.'; }
        60% { content: 'Loading..'; }
        80%, 100% { content: 'Loading...'; }
    }

    @media (max-width: 768px) {
        .category-tiles {
            grid-template-columns: repeat(2, 1fr);
        }

        .quantity-unit-container {
            flex-direction: column;
        }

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
</style>
