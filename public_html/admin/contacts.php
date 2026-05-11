<?php
require_once '../includes/db.php';
session_start();

// ─────────────────────────────────────────────
// AUTH CHECK
// ─────────────────────────────────────────────
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// ─────────────────────────────────────────────
// FETCH ADMIN DATA (FIXED: This makes the sidebar work)
// ─────────────────────────────────────────────
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_data = $stmt->fetch();

$alert = '';
$alert_type = '';

// ─────────────────────────────────────────────
// HANDLE ACTIONS
// ─────────────────────────────────────────────
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        if ($_GET['action'] === 'delete') {
            $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([$id]);
            $alert = 'Message deleted successfully.';
            $alert_type = 'success';
        }
        elseif ($_GET['action'] === 'read') {
            $pdo->prepare("UPDATE contacts SET status='read' WHERE id=?")->execute([$id]);
            $alert = 'Message marked as read.';
            $alert_type = 'success';
        }
        elseif ($_GET['action'] === 'unread') {
            $pdo->prepare("UPDATE contacts SET status='unread' WHERE id=?")->execute([$id]);
            $alert = 'Message marked as unread.';
            $alert_type = 'success';
        }
    } catch (PDOException $e) {
        $alert = 'Database error: ' . $e->getMessage();
        $alert_type = 'error';
    }
}

// ─────────────────────────────────────────────
// COUNTS
// ─────────────────────────────────────────────
try {
    $counts = $pdo->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status='unread' OR status IS NULL THEN 1 ELSE 0 END) as unread,
            SUM(CASE WHEN status='read' THEN 1 ELSE 0 END) as readCount
        FROM contacts
    ")->fetch();
} catch (PDOException $e) {
    $counts = ['total'=>0,'unread'=>0,'readCount'=>0];
}

// ─────────────────────────────────────────────
// FILTER
// ─────────────────────────────────────────────
$filter = $_GET['view'] ?? 'all';
if ($filter === 'unread') {
    $contacts = $pdo->query("SELECT * FROM contacts WHERE status='unread' OR status IS NULL ORDER BY created_at DESC")->fetchAll();
} elseif ($filter === 'read') {
    $contacts = $pdo->query("SELECT * FROM contacts WHERE status='read' ORDER BY created_at DESC")->fetchAll();
} else {
    $contacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
}

include 'partials/header.php';
include 'partials/sidebar.php';
include 'partials/navbar.php';
?>

<div class="content-body" style="padding:20px;">
    <?php if ($alert): ?>
    <div class="alert alert-<?= $alert_type === 'success' ? 'success' : 'error' ?>" style="padding:15px; border-radius:8px; margin-bottom:20px; background:<?= $alert_type==='success'?'#dcfce7':'#fee2e2' ?>; color:<?= $alert_type==='success'?'#166534':'#991b1b' ?>;">
        <?= $alert_type === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($alert) ?>
    </div>
    <?php endif; ?>

    <div class="stat-grid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px,1fr)); gap:20px; margin-bottom:30px;">
        <div class="stat-card" style="background:white; padding:20px; border-radius:12px; border:1px solid #eee; display:flex; align-items:center; gap:15px;">
            <div class="stat-icon" style="background:#eef2ff; padding:10px; border-radius:10px;">📬</div>
            <div><div class="stat-label" style="font-size:12px; color:#64748b;">Total</div><div class="stat-value" style="font-size:20px; font-weight:700;"><?= $counts['total'] ?? 0 ?></div></div>
        </div>
        <div class="stat-card" style="background:white; padding:20px; border-radius:12px; border:1px solid #eee; display:flex; align-items:center; gap:15px;">
            <div class="stat-icon" style="background:#fff7ed; padding:10px; border-radius:10px;">🔔</div>
            <div><div class="stat-label" style="font-size:12px; color:#64748b;">Unread</div><div class="stat-value" style="font-size:20px; font-weight:700;"><?= $counts['unread'] ?? 0 ?></div></div>
        </div>
    </div>

    <div class="page-header" style="margin-bottom:20px;">
        <h1>Contact Messages</h1>
        <p>Manage inquiries from users and guests.</p>
    </div>

    <div class="filter-tabs" style="display:flex; gap:10px; margin-bottom:20px;">
        <?php foreach (['all'=>'All', 'unread'=>'Unread', 'read'=>'Read'] as $k=>$l): ?>
            <a href="?view=<?= $k ?>" style="padding:8px 16px; border-radius:8px; text-decoration:none; background:<?= $filter===$k?'#28a745':'#f1f5f9' ?>; color:<?= $filter===$k?'#fff':'#64748b' ?>; font-weight:600; font-size:13px;"><?= $l ?></a>
        <?php endforeach; ?>
    </div>

    <div class="card" style="background:white; border-radius:12px; border:1px solid #eee; overflow:hidden;">
        <?php foreach ($contacts as $msg): 
            $isUnread = ($msg['status'] === 'unread' || empty($msg['status']));
            $hash = md5(strtolower(trim($msg['email'])));
            $avatar = "https://www.gravatar.com/avatar/$hash?s=80&d=identicon";
        ?>
        <div class="contact-item" style="padding:20px; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between; background:<?= $isUnread?'#fffbeb':'white' ?>;">
            <div>
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                    <img src="<?= $avatar ?>" style="width:35px; height:35px; border-radius:50%;">
                    <strong><?= htmlspecialchars($msg['name']) ?></strong>
                    <span style="color:#94a3b8; font-size:12px;">&lt;<?= htmlspecialchars($msg['email']) ?>&gt;</span>
                </div>
                <div style="font-weight:600; margin-bottom:5px;"><?= htmlspecialchars($msg['subject']) ?></div>
                <div style="color:#64748b; font-size:14px;"><?= nl2br(htmlspecialchars($msg['message'])) ?></div>
                <div style="font-size:11px; color:#cbd5e0; margin-top:10px;"><?= date('M j, Y - g:i A', strtotime($msg['created_at'])) ?></div>
            </div>
            <div style="display:flex; gap:8px; align-items:flex-start;">
                <a href="?action=<?= $isUnread?'read':'unread' ?>&id=<?= $msg['id'] ?>" style="padding:5px 10px; border-radius:5px; font-size:11px; text-decoration:none; background:#f1f5f9; color:#475569;"><?= $isUnread?'Mark Read':'Mark Unread' ?></a>
                <a href="mailto:<?= $msg['email'] ?>" style="padding:5px 10px; border-radius:5px; font-size:11px; text-decoration:none; background:#e0e7ff; color:#4338ca;">Reply</a>
                <a href="?action=delete&id=<?= $msg['id'] ?>" onclick="return confirm('Delete?')" style="padding:5px 10px; border-radius:5px; font-size:11px; text-decoration:none; background:#fee2e2; color:#b91c1c;">Delete</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include 'partials/footer.php'; ?>