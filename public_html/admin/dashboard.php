<?php
require_once '../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* AUTH */
if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

/* USER */
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

/* DEFAULT IMAGE */
$profileImg = !empty($user['profile_img'])
    ? "../assets/uploads/" . $user['profile_img']
    : "https://ui-avatars.com/api/?name=" . urlencode($user['full_name']);

try {
    $bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    $drafts   = $pdo->query("SELECT COUNT(*) FROM announcements WHERE status='draft'")->fetchColumn();
    $users    = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $gallery  = $pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn();
} catch (Exception $e) {
    $bookings = $drafts = $users = $gallery = 0;
}
?>

<!-- ================= DASHBOARD ================= -->
<div class="dashboard-wrapper">

    <!-- TOP HEADER -->
    <div class="dash-top">

        <div>
            <h1>ADMIN DASHBOARD</h1>
            <p>“Rest. Renew. Rejoice.”</p>
        </div>

        <!-- PROFILE BUTTON -->
        <div class="profile-box" onclick="toggleProfile()">
            <img src="<?= $profileImg ?>" alt="profile">
            <div>
                <span><?= htmlspecialchars($user['full_name']) ?></span>
                <small><?= htmlspecialchars($user['role']) ?></small>
            </div>
        </div>

    </div>

    <!-- STATS -->
    <div class="stats-grid">

        <div class="card stat">
            <h4>Bookings</h4>
            <h2><?= $bookings ?></h2>
            <a href="bookings.php">View</a>
        </div>

        <div class="card stat">
            <h4>Drafts</h4>
            <h2><?= $drafts ?></h2>
            <a href="announcements.php">View</a>
        </div>

        <div class="card stat">
            <h4>Users</h4>
            <h2><?= $users ?></h2>
            <a href="users.php">View</a>
        </div>

        <div class="card stat">
            <h4>Gallery</h4>
            <h2><?= $gallery ?></h2>
            <a href="gallery.php">View</a>
        </div>

    </div>

    <!-- QUICK ACTIONS -->
    <div class="card actions">

        <h3>Quick Actions</h3>

        <div class="btn-grid">

            <a class="btn" href="bookings.php">Manage Bookings</a>
            <a class="btn" href="blogs.php">Create Blog</a>
            <a class="btn" href="gallery.php">Upload Photo</a>
            <a class="btn" href="users.php">Manage Users</a>

        </div>

    </div>

</div>

<!-- ================= PROFILE MODAL ================= -->
<div class="profile-modal" id="profileModal">

    <div class="profile-card">

        <div class="profile-header">
            <img src="<?= $profileImg ?>">
            <h3><?= htmlspecialchars($user['full_name']) ?></h3>
            <p><?= htmlspecialchars($user['email']) ?></p>
        </div>

        <div class="profile-actions">

            <a href="profile.php">Edit Profile</a>
            <a href="logout.php" class="danger">Logout</a>

        </div>

    </div>

</div>

<!-- ================= STYLES ================= -->
<style>

.dashboard-wrapper{
    padding:25px;
    font-family:'Plus Jakarta Sans', sans-serif;
}

/* TOP */
.dash-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.dash-top h1{
    font-size:24px;
    margin:0;
}

.dash-top p{
    color:#16a34a;
    margin:5px 0 0;
}

/* PROFILE */
.profile-box{
    display:flex;
    align-items:center;
    gap:10px;
    cursor:pointer;
    padding:8px 12px;
    border-radius:10px;
    background:#fff;
    border:1px solid #eee;
}

.profile-box img{
    width:40px;
    height:40px;
    border-radius:50%;
    object-fit:cover;
}

.profile-box span{
    display:block;
    font-weight:700;
    font-size:13px;
}

.profile-box small{
    font-size:10px;
    color:#16a34a;
    text-transform:uppercase;
}

/* GRID */
.stats-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
    margin-bottom:20px;
}

.card{
    background:#fff;
    border:1px solid #eee;
    border-radius:12px;
    padding:18px;
}

/* STAT */
.stat h4{
    font-size:11px;
    color:#888;
    margin:0;
}

.stat h2{
    font-size:28px;
    margin:10px 0;
}

.stat a{
    font-size:12px;
    color:#16a34a;
    text-decoration:none;
}

/* ACTIONS */
.actions h3{
    margin-bottom:15px;
}

.btn-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:12px;
}

.btn{
    display:block;
    text-align:center;
    padding:12px;
    background:#16a34a;
    color:#fff;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
}

.btn:hover{
    background:#12833b;
}

/* MODAL */
.profile-modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;
}

.profile-modal.active{
    display:flex;
}

.profile-card{
    background:#fff;
    width:280px;
    border-radius:12px;
    padding:20px;
    text-align:center;
}

.profile-header img{
    width:80px;
    height:80px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:10px;
}

.profile-actions a{
    display:block;
    margin-top:10px;
    padding:10px;
    border-radius:8px;
    background:#f1f5f9;
    text-decoration:none;
    color:#333;
    font-weight:600;
}

.profile-actions .danger{
    background:#fee2e2;
    color:#dc2626;
}

/* RESPONSIVE */
@media(max-width:900px){
    .stats-grid{
        grid-template-columns:repeat(2,1fr);
    }
    .btn-grid{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:500px){
    .stats-grid,
    .btn-grid{
        grid-template-columns:1fr;
    }

    .dash-top{
        flex-direction:column;
        align-items:flex-start;
        gap:10px;
    }
}

</style>

<!-- ================= SCRIPT ================= -->
<script>

function toggleProfile(){
    document.getElementById('profileModal').classList.toggle('active');
}

// close modal on outside click
document.getElementById('profileModal').addEventListener('click', function(e){
    if(e.target === this){
        this.classList.remove('active');
    }
});

</script>