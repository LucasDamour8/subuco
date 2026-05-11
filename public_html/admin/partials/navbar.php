<div class="main-col" id="mainCol">

    <header class="top-navbar">
        <div class="navbar-left">
            <button class="menu-toggle" onclick="toggleSidebar()" title="Toggle Menu">
                <img src="https://img.icons8.com/material-outlined/22/2d3436/menu--v1.png" alt="menu"/>
            </button>
            <span class="page-title" id="navPageTitle">
                <?php
                $titles = [
                    'index'         => 'Dashboard',
                    'bookings'      => 'Bookings',
                    'contacts'      => 'Contact Inquiries',
                    'blogs'         => 'Blog Posts',
                    'announcements' => 'Announcements',
                    'gallery'       => 'Photo Gallery',
                    'reports'       => 'Analytics Reports',
                    'users'         => 'System Users',
                    'profile'       => 'My Profile',
                ];
                $pg = basename($_SERVER['PHP_SELF'], '.php');
                echo htmlspecialchars($titles[$pg] ?? ucfirst($pg));
                ?>
            </span>
        </div>

        <div class="navbar-right">
            <div class="user-info-btn" onclick="toggleDropdown()">
                <div class="hide-mobile" style="text-align:right;">
                    <div class="u-name"><?= htmlspecialchars($user_data['full_name'] ?? 'Admin') ?></div>
                    <div class="u-role"><?= htmlspecialchars($user_data['role'] ?? '') ?></div>
                </div>
                <img src="../assets/uploads/<?= !empty($user_data['profile_img']) ? htmlspecialchars($user_data['profile_img']) : 'default-user.png' ?>" alt="avatar">
            </div>

            <div class="user-dropdown" id="userDropdown">
                <a href="profile.php">
                    <img src="https://img.icons8.com/material-outlined/16/4a5568/user-male-circle.png" alt=""/> My Profile
                </a>
                <div class="divider"></div>
                <a href="javascript:void(0)" onclick="confirmLogout()" style="color:#dc3545;">
                    <img src="https://img.icons8.com/material-outlined/16/dc3545/logout-rounded-left.png" alt=""/> Sign Out
                </a>
            </div>
        </div>
    </header>

    <main class="page-body">