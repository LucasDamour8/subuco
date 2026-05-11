<?php
// Determine active page from current file
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="avatar-wrap">
            <img src="../assets/uploads/<?= !empty($user_data['profile_img']) ? htmlspecialchars($user_data['profile_img']) : 'default-user.png' ?>" alt="Profile">
            <div class="online-dot"></div>
        </div>
        <h5><?= htmlspecialchars($user_data['full_name'] ?? 'Admin') ?></h5>
        <span class="role-tag"><?= htmlspecialchars($user_data['role'] ?? 'Admin') ?></span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="index.php" class="nav-link <?= $current_page === 'index' ? 'active' : '' ?>">
            <img class="nav-icon" src="https://img.icons8.com/material-outlined/18/<?= $current_page === 'index' ? '28a745' : '718096' ?>/dashboard-layout.png"/>
            Dashboard
        </a>
        <a href="bookings.php" class="nav-link <?= $current_page === 'bookings' ? 'active' : '' ?>">
            <img class="nav-icon" src="https://img.icons8.com/material-outlined/18/<?= $current_page === 'bookings' ? '28a745' : '718096' ?>/bookmark-ribbon.png"/>
            Bookings
        </a>
        <a href="contacts.php" class="nav-link <?= $current_page === 'contacts' ? 'active' : '' ?>">
            <img class="nav-icon" src="https://img.icons8.com/material-outlined/18/<?= $current_page === 'contacts' ? '28a745' : '718096' ?>/email.png"/>
            Contact Inquiries
        </a>

        <div class="nav-section-label">Content &amp; Media</div>
        <a href="blogs.php" class="nav-link <?= $current_page === 'blogs' ? 'active' : '' ?>">
            <img class="nav-icon" src="https://img.icons8.com/material-outlined/18/<?= $current_page === 'blogs' ? '28a745' : '718096' ?>/edit-file.png"/>
            Blog Posts
        </a>
        <a href="announcements.php" class="nav-link <?= $current_page === 'announcements' ? 'active' : '' ?>">
            <img class="nav-icon" src="https://img.icons8.com/material-outlined/18/<?= $current_page === 'announcements' ? '28a745' : '718096' ?>/appointment-reminders.png"/>
            Announcements
        </a>
        <a href="gallery.php" class="nav-link <?= $current_page === 'gallery' ? 'active' : '' ?>">
            <img class="nav-icon" src="https://img.icons8.com/material-outlined/18/<?= $current_page === 'gallery' ? '28a745' : '718096' ?>/picture.png"/>
            Photo Gallery
        </a>

        <div class="nav-section-label">System</div>
        <a href="reports.php" class="nav-link <?= $current_page === 'reports' ? 'active' : '' ?>">
            <img class="nav-icon" src="https://img.icons8.com/material-outlined/18/<?= $current_page === 'reports' ? '28a745' : '718096' ?>/combo-chart.png"/>
            Analytics Reports
        </a>
        <a href="users.php" class="nav-link <?= $current_page === 'users' ? 'active' : '' ?>">
            <img class="nav-icon" src="https://img.icons8.com/material-outlined/18/<?= $current_page === 'users' ? '28a745' : '718096' ?>/conference-call.png"/>
            System Users
        </a>

       
        <a href="profile.php" class="nav-link <?= $current_page === 'profile' ? 'active' : '' ?>">
            <img class="nav-icon" src="https://img.icons8.com/material-outlined/18/<?= $current_page === 'profile' ? '28a745' : '718096' ?>/user-male-circle.png"/>
            My Profile
        </a>

    </nav>

    <div class="sidebar-footer">
        <a href="javascript:void(0)" onclick="confirmLogout()" class="logout-btn">
            <img src="https://img.icons8.com/material-outlined/18/ffffff/logout-rounded-left.png" alt="sign out"/>
            Sign Out
        </a>
    </div>
</aside>

<script>
function confirmLogout() {
    Swal.fire({
        title: 'Sign Out?',
        text: "Are you sure you want to end your session?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Sign Out',
        cancelButtonText: 'Stay',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) window.location.href = 'logout.php';
    });
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainCol = document.getElementById('mainCol');
    if (window.innerWidth <= 768) {
        sidebar.classList.toggle('mobile-open');
    } else {
        sidebar.classList.toggle('hidden');
        mainCol.classList.toggle('expanded');
    }
}

// Close sidebar on mobile when clicking outside
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    const toggle  = document.querySelector('.menu-toggle');
    if (window.innerWidth <= 768 && sidebar.classList.contains('mobile-open')) {
        if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
            sidebar.classList.remove('mobile-open');
        }
    }
});
</script>