<?php
require_once '../includes/db.php';
session_start();

/* ---------------- AUTH ---------------- */
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_data = $stmt->fetch();

$alert = '';
$alert_type = '';

/* ---------------- FILTER ---------------- */
$status = $_GET['status'] ?? 'all';

/* ---------------- DATA ---------------- */
try {

    $baseQuery = "SELECT * FROM bookings WHERE 1=1";
    $params = [];

    if ($status !== 'all') {
        $baseQuery .= " AND status = ?";
        $params[] = $status;
    }

    $baseQuery .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($baseQuery);
    $stmt->execute($params);
    $reports = $stmt->fetchAll();

    /* stats */
    $total = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    $pending = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Pending'")->fetchColumn();
    $approved = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Approved'")->fetchColumn();
    $cancelled = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Cancelled'")->fetchColumn();

} catch (Exception $e) {
    $reports = [];
    $total = $pending = $approved = $cancelled = 0;
}
?>

<?php include 'partials/header.php'; ?>
<?php include 'partials/sidebar.php'; ?>
<?php include 'partials/navbar.php'; ?>

<!-- ALERT -->
<?php if ($alert): ?>
<div class="alert alert-<?= $alert_type ?>">
    <?= htmlspecialchars($alert) ?>
</div>
<?php endif; ?>

<!-- ================= STATS ================= -->
<div class="stat-grid">

    <div class="stat-card">
        <div class="stat-icon" style="background:#eef2ff;">
            <img src="https://img.icons8.com/material-outlined/24/4f46e5/bookmark.png"/>
        </div>
        <div>
            <div class="stat-label">Total Bookings</div>
            <div class="stat-value"><?= $total ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#fff7ed;">
            <img src="https://img.icons8.com/material-outlined/24/f59e0b/clock.png"/>
        </div>
        <div>
            <div class="stat-label">Pending</div>
            <div class="stat-value"><?= $pending ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#f0fdf4;">
            <img src="https://img.icons8.com/material-outlined/24/22c55e/checked.png"/>
        </div>
        <div>
            <div class="stat-label">Approved</div>
            <div class="stat-value"><?= $approved ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background:#fee2e2;">
            <img src="https://img.icons8.com/material-outlined/24/dc3545/cancel.png"/>
        </div>
        <div>
            <div class="stat-label">Cancelled</div>
            <div class="stat-value"><?= $cancelled ?></div>
        </div>
    </div>

</div>

<!-- ================= HEADER ================= -->
<div class="page-header">

    <div>
        <h1>Reports</h1>
        <p>Booking analytics and history overview</p>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <select onchange="filterStatus(this.value)" class="form-control">
            <option value="all" <?= $status=='all'?'selected':'' ?>>All</option>
            <option value="Pending" <?= $status=='Pending'?'selected':'' ?>>Pending</option>
            <option value="Approved" <?= $status=='Approved'?'selected':'' ?>>Approved</option>
            <option value="Cancelled" <?= $status=='Cancelled'?'selected':'' ?>>Cancelled</option>
        </select>

        <button class="btn-primary" onclick="exportCSV()">Export CSV</button>
    </div>

</div>

<!-- ================= TABLE ================= -->
<div class="card" style="overflow:hidden;">

    <div style="overflow-x:auto;">

        <table class="data-table">

            <thead>
                <tr>
                    <th>Name</th>
                    <th class="hide-mobile">Email</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php if (empty($reports)): ?>
            <tr>
                <td colspan="5" style="text-align:center; padding:40px; color:var(--text-light);">
                    No reports found
                </td>
            </tr>
            <?php endif; ?>

            <?php foreach ($reports as $r): ?>

            <?php
                $statusClass =
                    $r['status'] === 'Approved' ? 'badge-green' :
                    ($r['status'] === 'Cancelled' ? 'badge-red' : 'badge-yellow');
            ?>

            <tr>

                <td>
                    <strong><?= htmlspecialchars($r['applicant_name']) ?></strong>
                </td>

                <td class="hide-mobile">
                    <?= htmlspecialchars($r['email'] ?? 'N/A') ?>
                </td>

                <td>
                    <?= htmlspecialchars($r['phone'] ?? 'N/A') ?>
                </td>

                <td>
                    <?= date('M d, Y', strtotime($r['preferred_date'])) ?>
                </td>

                <td>
                    <span class="badge <?= $statusClass ?>">
                        <?= $r['status'] ?>
                    </span>
                </td>

            </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<script>

/* FILTER STATUS */
function filterStatus(val){
    window.location.href = "reports.php?status=" + val;
}

/* EXPORT */
function exportCSV(){
    Swal.fire({
        icon:'info',
        title:'Export',
        text:'CSV export coming soon'
    });
}

</script>

<?php include 'partials/footer.php'; ?>