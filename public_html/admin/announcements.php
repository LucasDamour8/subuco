<?php
require_once '../includes/db.php';
session_start();

/* ─────────────────────────────────────────────
   AUTH CHECK
──────────────────────────────────────────── */
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$current_session_user_id = $_SESSION['user_id'];

/* ─────────────────────────────────────────────
   FETCH LOGGED IN USER DATA
──────────────────────────────────────────── */
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$current_session_user_id]);
$user_data = $stmt->fetch();

$alert = '';
$alert_type = '';

/* ─────────────────────────────────────────────
   CREATE / UPDATE (Removed author_id to match DB)
──────────────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action  = $_POST['action'] ?? '';
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $type    = $_POST['type'] ?? 'info';
    $status  = $_POST['status'] ?? 'Active';
    $id      = (int)($_POST['id'] ?? 0);

    try {
        if ($action === 'create') {
            // MATCHES YOUR TABLE: id, title, content, type, status, created_at
            $stmt = $pdo->prepare("
                INSERT INTO announcements (title, content, type, status, created_at)
                VALUES (?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$title, $content, $type, $status]);

            $alert = "Announcement created successfully.";
            $alert_type = "success";
        }

        if ($action === 'update') {
            $stmt = $pdo->prepare("
                UPDATE announcements
                SET title=?, content=?, type=?, status=?
                WHERE id=?
            ");
            $stmt->execute([$title, $content, $type, $status, $id]);

            $alert = "Announcement updated successfully.";
            $alert_type = "success";
        }
    } catch (PDOException $e) {
        $alert = "Database error: " . $e->getMessage();
        $alert_type = "error";
    }
}

/* ─────────────────────────────────────────────
   ACTIONS (DELETE / PUBLISH)
──────────────────────────────────────────── */
if (isset($_GET['action'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        if ($_GET['action'] === 'delete') {
            $pdo->prepare("DELETE FROM announcements WHERE id=?")->execute([$id]);
            $alert = "Announcement deleted.";
            $alert_type = "success";
        }
        if ($_GET['action'] === 'publish') {
            $pdo->prepare("UPDATE announcements SET status='Active' WHERE id=?")->execute([$id]);
            $alert = "Announcement published.";
            $alert_type = "success";
        }
    } catch (PDOException $e) {
        $alert = "Error: " . $e->getMessage();
        $alert_type = "error";
    }
}

/* ─────────────────────────────────────────────
   FILTER & FETCH (Removed JOIN with users)
──────────────────────────────────────────── */
$view = $_GET['view'] ?? 'all';
$query = "SELECT * FROM announcements ";

if ($view === 'drafts') {
    $query .= "WHERE status='Draft' ";
} elseif ($view === 'active') {
    $query .= "WHERE status='Active' ";
}
$query .= "ORDER BY id DESC";

$announcements = $pdo->query($query)->fetchAll();

/* ─────────────────────────────────────────────
   COUNTS (Fixed CASE syntax for hosted servers)
──────────────────────────────────────────── */
$counts = $pdo->query("
    SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) as active,
    SUM(CASE WHEN status = 'Draft' THEN 1 ELSE 0 END) as draft
    FROM announcements
")->fetch();

include 'partials/header.php';
include 'partials/sidebar.php';
include 'partials/navbar.php';
?>

<?php if ($alert): ?>
<div style="padding:15px; margin:20px; border-radius:8px; background:<?= $alert_type === 'success' ? '#dcfce7':'#fee2e2' ?>; color:<?= $alert_type === 'success' ? '#166534':'#991b1b' ?>; font-weight: 500;">
    <?= htmlspecialchars($alert) ?>
</div>
<?php endif; ?>

<div class="content-body" style="padding:20px; background:#f8fafc; min-height:100vh;">
    <div class="stat-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:20px; margin-bottom:30px;">
        <div style="background:white; padding:20px; border-radius:12px; border:1px solid #e2e8f0; display:flex; align-items:center; gap:15px;">
            <div style="background:#eff6ff; padding:10px; border-radius:10px;">📢</div>
            <div>
                <div style="font-size:12px; color:#64748b; font-weight:600;">Total</div>
                <div style="font-size:20px; font-weight:700;"><?= (int)$counts['total'] ?></div>
            </div>
        </div>
        <div style="background:white; padding:20px; border-radius:12px; border:1px solid #e2e8f0; display:flex; align-items:center; gap:15px;">
            <div style="background:#dcfce7; padding:10px; border-radius:10px;">✅</div>
            <div>
                <div style="font-size:12px; color:#64748b; font-weight:600;">Active</div>
                <div style="font-size:20px; font-weight:700;"><?= (int)$counts['active'] ?></div>
            </div>
        </div>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <div>
            <h1 style="margin:0; font-size:24px; color:#1e293b;">Announcements</h1>
            <p style="color:#64748b; margin:0;">Manage system updates.</p>
        </div>
        <button onclick="openModal()" style="background:#10b981; color:white; border:none; padding:12px 24px; border-radius:10px; cursor:pointer; font-weight:600;">+ New Announcement</button>
    </div>

    <div style="display:flex; gap:10px; margin-bottom:20px;">
        <?php foreach (['all'=>'All','active'=>'Active','drafts'=>'Drafts'] as $k=>$v): ?>
        <a href="?view=<?= $k ?>" style="padding:8px 20px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600; 
           background:<?= $view==$k ? '#10b981' : '#fff' ?>; color:<?= $view==$k ? '#fff' : '#64748b' ?>; border: 1px solid <?= $view==$k ? '#10b981' : '#e2e8f0' ?>;">
           <?= $v ?>
        </a>
        <?php endforeach; ?>
    </div>

    <div style="background:white; border-radius:12px; border:1px solid #e2e8f0; overflow:hidden;">
        <table style="width:100%; border-collapse:collapse; text-align:left;">
            <thead style="background:#f8fafc; font-size:12px; color:#64748b; border-bottom: 1px solid #e2e8f0;">
                <tr>
                    <th style="padding:18px;">TITLE & CONTENT</th>
                    <th style="padding:18px;">STATUS</th>
                    <th style="padding:18px; text-align:right;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($announcements as $a): ?>
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding:18px;">
                        <div style="font-weight:700; color:#1e293b;"><?= htmlspecialchars($a['title']) ?></div>
                        <div style="font-size:12px; color:#94a3b8;"><?= htmlspecialchars($a['content']) ?></div>
                    </td>
                    <td style="padding:18px;">
                        <span style="padding:5px 12px; border-radius:20px; font-size:11px; font-weight:700; 
                              background:<?= $a['status']=='Active'?'#dcfce7':'#fef3c7' ?>; color:<?= $a['status']=='Active'?'#166534':'#92400e' ?>;">
                            <?= strtoupper($a['status']) ?>
                        </span>
                    </td>
                    <td style="padding:18px; text-align:right;">
                        <button onclick='editAnnouncement(<?= json_encode($a) ?>)' style="border:none; background:none; cursor:pointer;">✏️</button>
                        <a href="?action=delete&id=<?= $a['id'] ?>" onclick="return confirm('Confirm deletion?')" style="text-decoration:none;">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:white; padding:30px; border-radius:16px; width:450px;">
        <h3 id="modalTitle" style="margin:0 0 20px;">New Announcement</h3>
        <form method="POST">
            <input type="hidden" name="action" id="form_action" value="create">
            <input type="hidden" name="id" id="ann_id">
            
            <input type="text" name="title" id="title" placeholder="Title" required style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #e2e8f0; border-radius:8px;">
            <textarea name="content" id="content" placeholder="Message content..." required style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #e2e8f0; border-radius:8px; height:100px;"></textarea>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:20px;">
                <select name="type" id="type" style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:8px;">
                    <option value="info">Info</option>
                    <option value="warning">Warning</option>
                    <option value="success">Success</option>
                </select>
                <select name="status" id="status" style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:8px;">
                    <option value="Active">Active</option>
                    <option value="Draft">Draft</option>
                </select>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:12px;">
                <button type="button" onclick="closeModal()" style="padding:10px 20px; border-radius:8px; border:1px solid #e2e8f0; background:white;">Cancel</button>
                <button type="submit" style="padding:10px 20px; border-radius:8px; border:none; background:#10b981; color:white; font-weight:600;">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(){ document.getElementById('modal').style.display='flex'; }
function closeModal(){ document.getElementById('modal').style.display='none'; }
function editAnnouncement(a){
    openModal();
    document.getElementById('form_action').value = 'update';
    document.getElementById('ann_id').value = a.id;
    document.getElementById('title').value = a.title;
    document.getElementById('content').value = a.content;
    document.getElementById('type').value = a.type;
    document.getElementById('status').value = a.status;
    document.getElementById('modalTitle').innerText = 'Edit Announcement';
}
</script>

<?php include 'partials/footer.php'; ?>