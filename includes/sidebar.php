<?php
    $role = isset($_SESSION['role']) ? $_SESSION['role'] : 'Guest';

    $modules = [
        'dashboard' => ['Admin', 'Pharmacist', 'Cashier'],
        'medicine_inventory' => ['Admin', 'Pharmacist', 'Cashier'],
        'sales' => ['Admin', 'Pharmacist', 'Cashier'],
        'stockin' => ['Admin', 'Pharmacist'],
        'category_type' => ['Admin', 'Pharmacist'],
        'medicine_list' => ['Admin', 'Pharmacist'],
        'expired_list' => ['Admin', 'Pharmacist'],
        'supplier_list' => ['Admin', 'Pharmacist'],
        'user_list' => ['Admin'] // Only Admin
    ];
?>



<header class="border-bottom shadow header-bar position-relative" style="height: 80px;">
    <div class="container-fluid d-flex justify-content-between align-items-center h-100">
        <div class="d-flex flex-column align-items-start">
            <a href="dashboard.php" class="d-flex align-items-center mb-1">
                <img src="assets/images/main_logo.png" width="110" height="40" alt="Main Logo">
            </a>
            <span class="sidebar-title">Inventory and POS</span>
        </div>

        <div class="d-flex align-items-center">

            <div class="notification-dropdown dropdown me-3">
                <a href="#" 
                   class="notification-btn position-relative" 
                   type="button" 
                   id="notificationBell" 
                   data-bs-toggle="dropdown" 
                   aria-expanded="false" 
                   aria-label="View Notifications">
                    
                    <img src="assets/images/notification.png" width="30" height="30" alt="Notification Bell">
                    
                    <span class="notification-badge badge bg-danger rounded-circle d-none position-absolute top-0 start-100 translate-middle" 
                          style="font-size: 0.65rem; padding: .3em .5em; margin-top: 5px; margin-left: -8px;"
                          id="notificationCount">0</span>
                </a>
                
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationBell" style="min-width: 320px;">
                    <li class="dropdown-header">Inventory Alerts (<span id="alertCountHeader">0</span>)</li>
                    <li><hr class="dropdown-divider"></li>
                    <div id="notificationList" class="overflow-auto" style="max-height: 400px;">
                        <li class="p-3 text-muted text-center"><small>No events loaded.</small></li>
                    </div>
                    <li class="dropdown-footer text-center">
                        <small class="text-muted"></small>
                    </li>
                </ul>
            </div>
            <div class="profile-dropdown dropdown">
                <a href="#" 
                   class="profile-btn" 
                   id="profileDropdown" 
                   data-bs-toggle="dropdown" 
                   aria-expanded="false">
                    
                <img src="assets/images/profile.png" width="50" height="30" class="rounded-circle" alt="User Profile">
                </a>
                
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                    <li class="dropdown-header">User: <?php echo htmlspecialchars(isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'); ?></li>
                    <li><hr class="dropdown-divider"></li>
                    
                    <li>
                        <a class="dropdown-item text-danger" 
                           href="#" 
                           data-bs-toggle="modal" 
                           data-bs-target="#logoutConfirmModal">
                            
                        <img src="assets/images/profile.png" width="50" height="30" class="me-2" alt="Logout Icon">Log Out</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-body">
                Are you sure you want to log out the account: 
                <span class="fw-bold text-primary">
                    <?php echo htmlspecialchars(isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'); ?>
                </span>
                from the system?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="actions/logout.php" class="btn btn-danger">Log Out</a>
            </div>
        </div>
    </div>
</div>

        <!-- Real-time Date and Time -->
        <span id="dateTime" class="dashboard-text"></span>
    </div>
</header>

<script>
    // Function to format the time as 12-hour format with AM/PM
    function formatTime(date) {
        let hours = date.getHours();
        let minutes = date.getMinutes();
        let seconds = date.getSeconds();
        const ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12; // the hour '0' should be '12'
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds;
        return `${hours}:${minutes}:${seconds} ${ampm}`;
    }

    // Function to format the date as "January 1, 2025"
    function formatDate(date) {
        const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
        const day = date.getDate();
        const month = months[date.getMonth()];
        const year = date.getFullYear();
        return `${month} ${day}, ${year}`;
    }

    // Function to update both the date and time
    function updateDateTime() {
        const dateTimeElement = document.getElementById('dateTime');
        const currentDate = new Date();
        const formattedDate = formatDate(currentDate);
        const formattedTime = formatTime(currentDate);
        dateTimeElement.textContent = `${formattedDate}, ${formattedTime}`;
    }

    // Call updateDateTime every second (1000 milliseconds)
    setInterval(updateDateTime, 1000);

    // Initial update on page load
    updateDateTime();
</script>

<div class="layout-container d-flex">
<aside class="sidebar-fixed">
    <ul class="nav flex-column mb-auto">

        <?php
        $sidebar_items = [
            'dashboard' => ['url' => 'dashboard.php', 'icon' => 'dashboard_icon.png', 'label' => 'Dashboard'],
            'medicine_inventory' => ['url' => 'medicine_inventory.php', 'icon' => 'inventory_icon.png', 'label' => 'Medicine Inventory'],
            'sales' => ['url' => 'sales.php', 'icon' => 'sales_icon.png', 'label' => 'Sales'],
            'stockin' => ['url' => 'stockin.php', 'icon' => 'stockin_icon.png', 'label' => 'Stock In'],
            'category_type' => ['url' => 'category_type.php', 'icon' => 'category_type_icon.png', 'label' => 'Category and Type'],
            'medicine_list' => ['url' => 'medicine_list.php', 'icon' => 'list_icon.png', 'label' => 'Medicine List'],
            'expired_list' => ['url' => 'expired_list.php', 'icon' => 'expired_icon.png', 'label' => 'Expired List'],
            'supplier_list' => ['url' => 'supplier_list.php', 'icon' => 'supplier_icon.png', 'label' => 'Supplier List'],
            'user_list' => ['url' => 'user_list.php', 'icon' => 'users_icon.png', 'label' => 'User List']
        ];

        foreach ($sidebar_items as $key => $item):
            $has_access = in_array($role, $modules[$key]);
            $active_class = basename($_SERVER['PHP_SELF']) == $item['url'] ? 'active' : '';
        ?>
        <li class="nav-item">
            <a href="<?php echo $has_access ? $item['url'] : '#'; ?>"
               class="nav-link d-flex align-items-center <?php echo $active_class; ?>"
               style="<?php echo $has_access ? '' : 'pointer-events: none; opacity: 0.5;'; ?>">
                <img src="assets/images/<?php echo $item['icon']; ?>" width="24" height="24" class="me-2">
                <?php echo $item['label']; ?>
            </a>
        </li>
        <?php endforeach; ?>

    </ul>
</aside>



