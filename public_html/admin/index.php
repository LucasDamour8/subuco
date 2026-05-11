<?php
require_once 'auth_check.php';
require_once '../includes/db.php';

// ── FETCH USER ──────────────────────────────────────────────────────────────
try {
    $stmt = $pdo->prepare("
        SELECT full_name, profile_img, role
        FROM users
        WHERE id = ?
        LIMIT 1
    ");
    
    $stmt->execute([$_SESSION['user_id']]);
    
    $user_data = $stmt->fetch();

    if (!$user_data) {
        session_destroy();
        header("Location: login.php?error=account_not_found");
        exit;
    }

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

// ── CURRENT PAGE ────────────────────────────────────────────────────────────
$current_page = $_GET['page'] ?? 'dashboard';

// ── PAGE TITLE ──────────────────────────────────────────────────────────────
$page_titles = [
    'dashboard'     => 'Dashboard',
    'bookings'      => 'Bookings',
    'contacts'      => 'Contact Inquiries',
    'blogs'         => 'Blog Posts',
    'announcements' => 'Announcements',
    'gallery'       => 'Photo Gallery',
    'report'        => 'Analytics Reports',
    'users'         => 'System Users',
    'profile'       => 'My Profile'
];

$current_title = $page_titles[$current_page] ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Subuco Management Panel</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root{
    --sidebar-width:270px;
    --subuco-green:#28a745;
    --green-light:#dcfce7;
    --bg:#f8fafb;
    --white:#ffffff;
    --border:#edf2f7;
    --text-main:#2d3436;
    --text-muted:#718096;
    --danger:#dc3545;
}

/* ────────────────────────────────────────────────────────────────────────── */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Inter',sans-serif;
    background:var(--bg);
    color:var(--text-main);
    overflow-x:hidden;
}

a{
    text-decoration:none;
}

/* ────────────────────────────────────────────────────────────────────────── */

.admin-layout{
    display:flex;
    min-height:100vh;
}

/* ─── SIDEBAR ───────────────────────────────────────────────────────────── */

.sidebar{
    width:var(--sidebar-width);
    background:#fff;
    border-right:1px solid var(--border);
    position:fixed;
    top:0;
    left:0;
    height:100vh;
    overflow-y:auto;
    z-index:1000;
    transition:.3s ease;
    display:flex;
    flex-direction:column;
}

.sidebar-header{
    padding:25px 20px;
    border-bottom:1px solid var(--border);
    text-align:center;
}

.sidebar-profile{
    position:relative;
    width:75px;
    height:75px;
    margin:0 auto 12px;
}

.sidebar-profile img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
    border:3px solid #f1f5f9;
}

.online-dot{
    position:absolute;
    bottom:5px;
    right:5px;
    width:14px;
    height:14px;
    background:#28a745;
    border-radius:50%;
    border:2px solid #fff;
}

.sidebar h4{
    font-size:15px;
    margin-bottom:4px;
}

.role-badge{
    color:var(--subuco-green);
    font-size:11px;
    text-transform:uppercase;
    letter-spacing:1px;
    font-weight:700;
}

.sidebar-nav{
    padding:15px 0;
    flex:1;
}

.nav-group{
    padding:18px 20px 10px;
    font-size:11px;
    color:#a0aec0;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:1px;
}

.nav-item{
    display:flex;
    align-items:center;
    gap:12px;
    padding:13px 20px;
    color:#4a5568;
    font-size:14px;
    font-weight:600;
    transition:.2s ease;
    border-left:3px solid transparent;
}

.nav-item:hover{
    background:#f8fafb;
    color:var(--subuco-green);
}

.nav-item.active{
    background:#f0fff4;
    color:var(--subuco-green);
    border-left-color:var(--subuco-green);
}

.sidebar-footer{
    padding:20px;
    border-top:1px solid var(--border);
}

.logout-btn{
    display:flex;
    justify-content:center;
    align-items:center;
    background:#6d363c;
    color:#fff;
    padding:12px;
    border-radius:10px;
    font-size:14px;
    font-weight:700;
    transition:.3s ease;
}

.logout-btn:hover{
    background:#dc3545;
}

/* ─── MAIN ──────────────────────────────────────────────────────────────── */

.main-wrapper{
    margin-left:var(--sidebar-width);
    width:calc(100% - var(--sidebar-width));
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

/* ─── TOPBAR ─────────────────────────────────────────────────────────────── */

.topbar{
    height:75px;
    background:#fff;
    border-bottom:1px solid var(--border);
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 25px;
    position:sticky;
    top:0;
    z-index:100;
}

.topbar-left{
    display:flex;
    align-items:center;
    gap:15px;
}

.menu-toggle{
    display:none;
    width:42px;
    height:42px;
    border:none;
    background:#f1f5f9;
    border-radius:10px;
    cursor:pointer;
}

.page-title{
    font-size:22px;
    font-weight:700;
}

/* ─── CONTENT ────────────────────────────────────────────────────────────── */

.page-content{
    padding:30px;
    flex:1;
}

/* ─── LOADER ─────────────────────────────────────────────────────────────── */

.loader-overlay{
    position:fixed;
    inset:0;
    background:rgba(255,255,255,.7);
    z-index:99999;
    display:none;
    justify-content:center;
    align-items:center;
}

.spinner{
    width:38px;
    height:38px;
    border:4px solid #eee;
    border-top-color:var(--subuco-green);
    border-radius:50%;
    animation:spin 1s linear infinite;
}

@keyframes spin{
    to{
        transform:rotate(360deg);
    }
}

/* ─── OVERLAY ────────────────────────────────────────────────────────────── */

.sidebar-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.4);
    z-index:999;
    display:none;
}

.sidebar-overlay.show{
    display:block;
}

/* ─── MOBILE ─────────────────────────────────────────────────────────────── */

@media(max-width:992px){

    .sidebar{
        transform:translateX(-100%);
    }

    .sidebar.active{
        transform:translateX(0);
    }

    .main-wrapper{
        margin-left:0;
        width:100%;
    }

    .menu-toggle{
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .page-content{
        padding:20px;
    }

    .topbar{
        padding:0 18px;
    }

    .page-title{
        font-size:18px;
    }
}

@media(max-width:576px){

    .page-content{
        padding:15px;
    }

    .topbar{
        height:68px;
    }
}
</style>
</head>

<body>

<!-- ─── LOADER ───────────────────────────────────────────────────────────── -->
<div class="loader-overlay" id="loader">
    <div style="text-align:center;">
        <div class="spinner"></div>
        <p style="margin-top:10px; color:var(--subuco-green); font-size:13px; font-weight:700;">
            Loading...
        </p>
    </div>
</div>

<!-- ─── MOBILE OVERLAY ───────────────────────────────────────────────────── -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="admin-layout">

    <!-- ─── SIDEBAR ─────────────────────────────────────────────────────── -->
    <aside class="sidebar" id="sidebar">

        <div class="sidebar-header">

            <div class="sidebar-profile">
                <img src="../assets/uploads/<?= htmlspecialchars($user_data['profile_img']) ?>"
                     onerror="this.src='https://via.placeholder.com/80x80?text=User'">
                <div class="online-dot"></div>
            </div>

            <h4><?= htmlspecialchars($user_data['full_name']) ?></h4>

            <div class="role-badge">
                <?= htmlspecialchars($user_data['role']) ?>
            </div>
        </div>

        <nav class="sidebar-nav">

            <div class="nav-group">Main</div>

            <a href="index.php"
               class="nav-item <?= $current_page == 'dashboard' ? 'active' : '' ?>">
               Dashboard
            </a>

            <a href="bookings.php"
               class="nav-item <?= $current_page == 'bookings' ? 'active' : '' ?>">
               Bookings
            </a>

            <a href="contacts.php"
               class="nav-item <?= $current_page == 'contacts' ? 'active' : '' ?>">
               Contact Inquiries
            </a>

            <div class="nav-group">Content & Media</div>

            <a href="blogs.php"
               class="nav-item <?= $current_page == 'blogs' ? 'active' : '' ?>">
               Blog Posts
            </a>

            <a href="announcements.php"
               class="nav-item <?= $current_page == 'announcements' ? 'active' : '' ?>">
               Announcements
            </a>

            <a href="gallery.php"
               class="nav-item <?= $current_page == 'gallery' ? 'active' : '' ?>">
               Photo Gallery
            </a>

            <div class="nav-group">System</div>

            <a href="reports.php"
               class="nav-item <?= $current_page == 'report' ? 'active' : '' ?>">
               Analytics Reports
            </a>

            <a href="users.php"
               class="nav-item <?= $current_page == 'users' ? 'active' : '' ?>">
               System Users
            </a>

            <a href="profile.php"
               class="nav-item <?= $current_page == 'profile' ? 'active' : '' ?>">
               My Profile
            </a>

        </nav>

        <div class="sidebar-footer">
            <a href="javascript:void(0)"
               onclick="confirmLogout()"
               class="logout-btn">
               Sign Out
            </a>
        </div>

    </aside>

    <!-- ─── MAIN ────────────────────────────────────────────────────────── -->
    <main class="main-wrapper">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-left">

                <button class="menu-toggle" onclick="toggleSidebar()">
                    ☰
                </button>

                <div class="page-title">
                    <?= htmlspecialchars($current_title) ?>
                </div>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <div class="page-content">

            <?php
            $allowed_pages = [
                'dashboard',
                'bookings',
                'contacts',
                'blogs',
                'announcements',
                'gallery',
                'report',
                'users',
                'profile'
            ];

            if (in_array($current_page, $allowed_pages)) {

                $file = $current_page . '.php';

                if (file_exists($file)) {
                    include $file;
                } else {
                    echo '
                    <div style="
                        background:#fff;
                        padding:40px;
                        border-radius:16px;
                        text-align:center;
                        border:1px solid #edf2f7;
                    ">
                        <h2>Page Not Found</h2>
                        <p>The page file does not exist.</p>
                    </div>';
                }

            } else {

                echo '
                <div style="
                    background:#fff;
                    padding:40px;
                    border-radius:16px;
                    text-align:center;
                    border:1px solid #edf2f7;
                ">
                    <h2>Invalid Page</h2>
                </div>';
            }
            ?>

        </div>

    </main>

</div>

<script>
// ─── MOBILE SIDEBAR ────────────────────────────────────────────────────────
function toggleSidebar() {

    document.getElementById('sidebar').classList.toggle('active');

    document.getElementById('sidebarOverlay').classList.toggle('show');
}

// ─── LOGOUT ────────────────────────────────────────────────────────────────
function confirmLogout() {

    Swal.fire({
        title: 'Sign Out?',
        text: 'Are you sure you want to logout?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#dc3545',
        confirmButtonText: 'Yes, Logout'
    }).then((result) => {

        if (result.isConfirmed) {
            window.location.href = 'logout.php';
        }
    });
}

// ─── LOGIN SUCCESS ────────────────────────────────────────────────────────
const params = new URLSearchParams(window.location.search);

if (params.get('login') === 'success') {

    Swal.fire({
        icon:'success',
        title:'Welcome Back!',
        text:'Hello <?= explode(" ", $user_data["full_name"])[0] ?>',
        timer:2500,
        showConfirmButton:false,
        toast:true,
        position:'top-end'
    });

    window.history.replaceState({}, document.title, window.location.pathname);
}
</script>

</body>
</html>