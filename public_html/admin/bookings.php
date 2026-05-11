<?php
require_once '../includes/db.php';
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch user data for the sidebar/header
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_data = $stmt->fetch();

$alert = '';
$alert_type = '';

function sendMail($to, $subject, $message) {
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: Subuco Retreat <info@subuco.rw>\r\n";
    @mail($to, $subject, $message, $headers);
}

/* ACTIONS */
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id=?");
    $stmt->execute([$id]);
    $booking = $stmt->fetch();

    if ($booking) {
        try {
            if ($_GET['action'] === 'approve') {
                $pdo->prepare("UPDATE bookings SET status='completed' WHERE id=?")->execute([$id]);
                sendMail($booking['email'],"Booking Approved","Hello {$booking['applicant_name']},<br><br>Your booking is now <b>COMPLETED/APPROVED</b>.");
                $alert = "Booking approved.";
                $alert_type = "success";
            }
            elseif ($_GET['action'] === 'cancel') {
                $pdo->prepare("UPDATE bookings SET status='cancelled' WHERE id=?")->execute([$id]);
                sendMail($booking['email'],"Booking Update","Hello {$booking['applicant_name']},<br><br>Your booking has been <b>CANCELLED</b>.");
                $alert = "Booking cancelled.";
                $alert_type = "success";
            }
            elseif ($_GET['action'] === 'delete') {
                $pdo->prepare("DELETE FROM bookings WHERE id=?")->execute([$id]);
                $alert = "Booking removed.";
                $alert_type = "success";
            }
        } catch (Exception $e) {
            $alert = "Error: " . $e->getMessage();
            $alert_type = "danger";
        }
    }
}

/* REPLY MESSAGE & STORE FEEDBACK */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $id = (int)$_POST['booking_id'];
    $message = trim($_POST['message']);

    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id=?");
    $stmt->execute([$id]);
    $booking = $stmt->fetch();

    if ($booking) {
        // STORE in the new feedback column
        $pdo->prepare("UPDATE bookings SET feedback=? WHERE id=?")->execute([$message, $id]);
        
        // SEND to user email
        sendMail($booking['email'], "Reply: Subuco Retreat", "Hello {$booking['applicant_name']},<br><br>{$message}");
        
        $alert = "Message sent and stored as feedback.";
        $alert_type = "success";
    }
}

$bookings = $pdo->query("SELECT * FROM bookings ORDER BY created_at DESC")->fetchAll();

$counts = $pdo->query("
    SELECT 
    COUNT(*) as total,
    SUM(status='new') as pending,
    SUM(status='completed') as approved,
    SUM(status='cancelled') as cancelled
    FROM bookings
")->fetch();

include 'partials/header.php';
include 'partials/sidebar.php';
include 'partials/navbar.php';
?>

<div class="content-body" style="padding: 20px; background: #f8fafc; min-height: 100vh;">

    <?php if ($alert): ?>
        <div style="padding: 15px; border-radius: 8px; margin-bottom: 20px; 
            <?= $alert_type === 'success' ? 'background:#dcfce7; color:#166534;' : 'background:#fee2e2; color:#991b1b;' ?>">
            <?= htmlspecialchars($alert) ?>
        </div>
    <?php endif; ?>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-val"><?= $counts['total'] ?></div>
            <div class="stat-lab">Total</div>
        </div>
        <div class="stat-card">
            <div class="stat-val"><?= (int)$counts['pending'] ?></div>
            <div class="stat-lab">New/Pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-val"><?= (int)$counts['approved'] ?></div>
            <div class="stat-lab">Completed</div>
        </div>
        <div class="stat-card">
            <div class="stat-val"><?= (int)$counts['cancelled'] ?></div>
            <div class="stat-lab">Cancelled</div>
        </div>
    </div>

    <div class="page-header" style="margin: 25px 0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
        <div>
            <h1 style="margin:0; font-size:24px;">Bookings</h1>
            <p style="color:#64748b; margin:0;">Manage retreat reservations</p>
        </div>
    </div>

    <div style="background:white; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.1); overflow:hidden;">
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>APPLICANT</th>
                        <th>CONTACT INFO</th> <th>EVENT TYPE</th> <th>DATE</th>
                        <th>STATUS</th>
                        <th>YOUR FEEDBACK</th>
                        <th style="text-align:right;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($b['applicant_name']) ?></strong></td>
                        <td>
                            <div style="font-size: 13px;"><?= htmlspecialchars($b['email']) ?></div>
                            <div style="font-size: 12px; color: #64748b;"><?= htmlspecialchars($b['phone']) ?></div>
                        </td>
                        <td><span style="font-size: 13px; color: #475569;"><?= htmlspecialchars($b['event_type']) ?></span></td>
                        <td><?= date('M d, Y', strtotime($b['preferred_date'])) ?></td>
                        <td>
                            <span class="badge <?= $b['status'] ?>">
                                <?= ucfirst($b['status']) ?>
                            </span>
                        </td>
                        <td style="max-width: 200px;">
                            <div style="font-size: 12px; color: #475569; font-style: italic;">
                                <?= !empty($b['feedback']) ? htmlspecialchars($b['feedback']) : '<span style="color:#cbd5e1;">No reply yet</span>' ?>
                            </div>
                        </td>
                        <td>
                            <div class="action-row">
                                <button onclick="act(<?= $b['id'] ?>,'approve')" class="btn" title="Approve">✓</button>
                                <button onclick="act(<?= $b['id'] ?>,'cancel')" class="btn warn" title="Cancel">✕</button>
                                <button onclick="openMsg(<?= $b['id'] ?>, '<?= addslashes($b['applicant_name']) ?>')" class="btn info" title="Reply">Reply</button>
                                <button onclick="del(<?= $b['id'] ?>)" class="btn danger" title="Delete">🗑</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="msgModal" class="modal">
    <div class="modal-box">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
            <h3 style="margin:0;">Reply to <span id="replyName"></span></h3>
            <button onclick="closeMsg()" style="background:none; border:none; font-size:24px; cursor:pointer;">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="booking_id" id="booking_id">
            <textarea name="message" placeholder="Type your message here..." required></textarea>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="closeMsg()" class="btn-cancel">Cancel</button>
                <button type="submit" name="send_message" class="btn-send">Send Message</button>
            </div>
        </form>
    </div>
</div>

<style>
/* RESPONSIVE CSS */
.stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; }
.stat-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); text-align: center; }
.stat-val { font-size: 22px; font-weight: 700; color: #1e293b; }
.stat-lab { font-size: 12px; color: #64748b; text-transform: uppercase; margin-top: 5px; }

.data-table { width: 100%; border-collapse: collapse; min-width: 800px; }
.data-table th { background: #f8fafc; text-align: left; padding: 15px; color: #64748b; font-size: 12px; border-bottom: 1px solid #e2e8f0; }
.data-table td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; vertical-align: top; }

.badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.badge.new { background: #eff6ff; color: #1e40af; }
.badge.completed { background: #dcfce7; color: #166534; }
.badge.cancelled { background: #fee2e2; color: #991b1b; }

.action-row { display: flex; gap: 5px; justify-content: flex-end; }
.btn { border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; background: #10b981; color: #fff; transition: 0.2s; }
.btn.warn { background: #f59e0b; }
.btn.danger { background: #ef4444; }
.btn.info { background: #3b82f6; }
.btn:hover { opacity: 0.8; }

.modal { display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.6); align-items: center; justify-content: center; z-index: 1000; padding: 20px; }
.modal-box { background: white; width: 100%; max-width: 500px; border-radius: 12px; padding: 25px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
textarea { width: 100%; height: 120px; margin-bottom: 15px; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; resize: none; }

.btn-send { background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }
.btn-cancel { background: #f1f5f9; color: #475569; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }

@media (max-width: 768px) {
    .stat-grid { grid-template-columns: 1fr 1fr; }
    .action-row { justify-content: flex-start; }
}
</style>

<script>
function act(id, type) {
    window.location.href = `bookings.php?action=${type}&id=${id}`;
}

function del(id) {
    if (confirm("Permanently delete this booking?")) act(id, 'delete');
}

function openMsg(id, name) {
    document.getElementById('booking_id').value = id;
    document.getElementById('replyName').innerText = name;
    document.getElementById('msgModal').style.display = 'flex';
}

function closeMsg() {
    document.getElementById('msgModal').style.display = 'none';
}

window.onclick = function(event) {
    var modal = document.getElementById('msgModal');
    if (event.target == modal) closeMsg();
}
</script>

<?php include 'partials/footer.php'; ?>