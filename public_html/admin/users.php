<?php
require_once '../includes/db.php';
session_start();

/* ---------------- AUTH CHECK ---------------- */
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

/* ---------------- FETCH LOGGED IN USER (For Navbar/Verification) ---------------- */
// Using $user_data to match what navbar.php expects (same as gallery.php)
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_data = $stmt->fetch();

// Keep this alias for the password verification logic below
$current_logged_user = $user_data;

$alert = '';
$alert_type = '';

/* ---------------- CREATE USER ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role  = strtolower(trim($_POST['role'] ?? 'staff')); 
    $pass  = trim($_POST['password'] ?? '');
    $confirm_pass = $_POST['logged_user_password'] ?? '';

    if (!password_verify($confirm_pass, $current_logged_user['password_hash'])) {
        $alert = "Identity verification failed. Action denied.";
        $alert_type = "error";
    } elseif (!$name || !$email || !$pass) {
        $alert = "All fields are required.";
        $alert_type = "error";
    } else {
        try {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (full_name, email, password_hash, role, status, profile_img, created_at)
                VALUES (?, ?, ?, ?, 'active', 'default_user.png', NOW())
            ");
            $stmt->execute([$name, $email, $hash, $role]);
            $alert = "User account created successfully.";
            $alert_type = "success";
        } catch (Exception $e) {
            $alert = "Error: " . $e->getMessage();
            $alert_type = "error";
        }
    }
}

/* ---------------- UPDATE USER ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $id     = (int)($_POST['id'] ?? 0);
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $role   = strtolower(trim($_POST['role']));
    $status = strtolower(trim($_POST['status']));
    $confirm_pass = $_POST['logged_user_password'] ?? '';

    if (!password_verify($confirm_pass, $current_logged_user['password_hash'])) {
        $alert = "Identity verification failed. Update denied.";
        $alert_type = "error";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET full_name=?, email=?, role=?, status=? WHERE id=?");
            $stmt->execute([$name, $email, $role, $status, $id]);
            
            if (!empty($_POST['password'])) {
                $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?")->execute([$hash, $id]);
            }
            $alert = "User details updated successfully.";
            $alert_type = "success";
        } catch (Exception $e) {
            $alert = "Error: " . $e->getMessage();
            $alert_type = "error";
        }
    }
}

/* ---------------- DELETE USER ---------------- */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id != $_SESSION['user_id']) {
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
        $alert = "User has been removed."; 
        $alert_type = "success";
    }
}

/* ---------------- FETCH ALL USERS ---------------- */
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
$total   = count($users);
$admins  = count(array_filter($users, fn($u)=>$u['role']==='admin'));
$staff   = count(array_filter($users, fn($u)=>$u['role']==='staff'));

include 'partials/header.php';
?>

<style>
    .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px; }
    .stat-card { background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 15px; }
    .stat-value { font-size: 24px; font-weight: 700; color: #1e293b; }
    .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
    .badge-active { background: #dcfce7; color: #166534; }
    .badge-inactive { background: #fee2e2; color: #991b1b; }
    .badge-role { background: #f1f5f9; color: #475569; }
    .user-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; }
    .user-table th { background: #f8fafc; padding: 15px; text-align: left; font-size: 12px; color: #64748b; border-bottom: 1px solid #e2e8f0; }
    .user-table td { padding: 15px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 1000; backdrop-filter: blur(4px); }
    .modal-overlay.open { display: flex; }
    .modal-box { background: white; width: 100%; max-width: 450px; border-radius: 16px; padding: 25px; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; }
    .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; }
    .btn-save { background: #10b981; color: white; border: none; padding: 12px; border-radius: 8px; width: 100%; font-weight: 600; cursor: pointer; }
    .verify-box { background: #fff1f2; border: 1px dashed #fda4af; padding: 12px; border-radius: 8px; margin-top: 15px; }
</style>

<?php include 'partials/sidebar.php'; ?>
<?php include 'partials/navbar.php'; ?>

<div class="container-fluid" style="padding: 25px; background: #f8fafc; min-height: 100vh;">
    
    <?php if ($alert): ?>
    <div style="padding:15px; border-radius:10px; margin-bottom:20px; background:<?= $alert_type==='success'?'#dcfce7':'#fee2e2' ?>; color:<?= $alert_type==='success'?'#166534':'#991b1b' ?>;">
        <?= htmlspecialchars($alert) ?>
    </div>
    <?php endif; ?>

    <div class="stat-grid">
        <div class="stat-card">
            <div style="font-size: 30px;">👥</div>
            <div>
                <div class="stat-value"><?= $total ?></div>
                <div style="color:#64748b; font-size: 14px;">Total Users</div>
            </div>
        </div>
        <div class="stat-card">
            <div style="font-size: 30px;">🛡️</div>
            <div>
                <div class="stat-value"><?= $admins ?></div>
                <div style="color:#64748b; font-size: 14px;">Administrators</div>
            </div>
        </div>
        <div class="stat-card">
            <div style="font-size: 30px;">🛠️</div>
            <div>
                <div class="stat-value"><?= $staff ?></div>
                <div style="color:#64748b; font-size: 14px;">Staff Members</div>
            </div>
        </div>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="margin:0; color:#1e293b;">User Management</h2>
        <button onclick="openModal()" style="background:#10b981; color:white; border:none; padding:10px 20px; border-radius:8px; font-weight:600; cursor:pointer;">+ Add User</button>
    </div>

    <table class="user-table">
        <thead>
            <tr>
                <th>USER IDENTITY</th>
                <th>EMAIL ADDRESS</th>
                <th>ROLE</th>
                <th>STATUS</th>
                <th style="text-align:right;">ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td style="display: flex; align-items: center; gap: 12px;">
                    <img src="../assets/uploads/<?= !empty($u['profile_img']) ? $u['profile_img'] : 'default_user.png' ?>" 
                         style="width:40px; height:40px; border-radius:50%; object-fit:cover; border: 1px solid #e2e8f0;"
                         onerror="this.src='../assets/uploads/default_user.png'">
                    <div>
                        <div style="font-weight:700; color:#1e293b;"><?= htmlspecialchars($u['full_name']) ?></div>
                        <div style="font-size:11px; color:#94a3b8;">ID: #<?= $u['id'] ?></div>
                    </div>
                </td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><span class="badge badge-role"><?= $u['role'] ?></span></td>
                <td>
                    <span class="badge <?= $u['status'] === 'active' ? 'badge-active' : 'badge-inactive' ?>">
                        <?= $u['status'] ?>
                    </span>
                </td>
                <td style="text-align:right;">
                    <button onclick='editUser(<?= json_encode($u) ?>)' style="border:none; background:none; cursor:pointer; font-size:18px;">✏️</button>
                    <a href="?delete=<?= $u['id'] ?>" onclick="return confirm('Delete this account?')" style="text-decoration:none; font-size:18px; margin-left:10px;">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="userModal">
    <div class="modal-box">
        <h3 id="modalTitle" style="margin-top:0;">Create New User</h3>
        <form method="POST">
            <input type="hidden" name="action" id="action" value="create">
            <input type="hidden" name="id" id="id">
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" id="name" required placeholder="Enter full name">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" id="email" required placeholder="user@example.com">
            </div>
            <div class="form-group">
                <label id="passLabel">Password</label>
                <input type="password" name="password" id="password" placeholder="••••••••">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" id="role">
                        <option value="staff">Staff</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group" id="statusGroup">
                    <label>Status</label>
                    <select name="status" id="status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="verify-box">
                <label style="font-size:11px; color:#e11d48; font-weight:800; display:block; margin-bottom:5px;">CONFIRM YOUR ADMIN PASSWORD</label>
                <input type="password" name="logged_user_password" required placeholder="Required to save changes" style="width:100%; padding:8px; border:1px solid #fda4af; border-radius:6px;">
            </div>

            <button type="submit" class="btn-save" style="margin-top:20px;">Save User Account</button>
            <button type="button" onclick="closeModal()" style="width:100%; background:none; border:none; color:#64748b; margin-top:10px; cursor:pointer; font-size:13px;">Cancel</button>
        </form>
    </div>
</div>

<script>
function openModal(){
    document.getElementById('userModal').classList.add('open');
    document.getElementById('action').value = 'create';
    document.getElementById('modalTitle').innerText = "Create New User";
    document.getElementById('passLabel').innerText = "Password";
    document.getElementById('password').required = true;
    document.getElementById('statusGroup').style.display = 'none'; 
}

function closeModal(){ document.getElementById('userModal').classList.remove('open'); }

function editUser(u){
    document.getElementById('userModal').classList.add('open');
    document.getElementById('action').value = 'update';
    document.getElementById('modalTitle').innerText = "Edit User Settings";
    document.getElementById('passLabel').innerText = "Change Password (optional)";
    document.getElementById('password').required = false;
    document.getElementById('statusGroup').style.display = 'block';
    
    document.getElementById('id').value = u.id;
    document.getElementById('name').value = u.full_name;
    document.getElementById('email').value = u.email;
    document.getElementById('role').value = u.role;
    document.getElementById('status').value = u.status;
}
</script>

<?php include 'partials/footer.php'; ?>