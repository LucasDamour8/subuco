<?php
require_once '../includes/db.php';
session_start();

// 1. AUTHENTICATION CHECK
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// 2. FETCH CURRENT USER DATA
// This $user_data variable is used by your sidebar.php to display the image/name
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_data = $stmt->fetch();

if (!$user_data) {
    die("User not found.");
}

$alertMsg = '';
$alertType = '';

// 3. UPDATE PROFILE LOGIC
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    $current_password = $_POST['current_password'];

    // Verify current password before any changes
    if (!password_verify($current_password, $user_data['password_hash'])) {
        $alertMsg = "Incorrect current password.";
        $alertType = "danger";
    } else {
        try {
            $pdo->beginTransaction();

            // Handle Profile Image Upload
            if (!empty($_FILES['profile_img']['name'])) {
                $ext = pathinfo($_FILES['profile_img']['name'], PATHINFO_EXTENSION);
                $fileName = "user_" . $_SESSION['user_id'] . "_" . time() . "." . $ext;
                $path = "../assets/uploads/";

                if (!is_dir($path)) mkdir($path, 0777, true);

                if (move_uploaded_file($_FILES['profile_img']['tmp_name'], $path . $fileName)) {
                    // Remove old image if it exists and isn't the default
                    if (!empty($user_data['profile_img']) && file_exists($path . $user_data['profile_img'])) {
                        unlink($path . $user_data['profile_img']);
                    }
                    
                    $pdo->prepare("UPDATE users SET profile_img = ? WHERE id = ?")->execute([$fileName, $_SESSION['user_id']]);
                    $user_data['profile_img'] = $fileName; // Update local variable for immediate display
                }
            }

            // Update Name and Email
            $pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?")->execute([$full_name, $email, $_SESSION['user_id']]);

            // Update Password if a new one was provided
            if (!empty($new_password)) {
                $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?")->execute([$new_hash, $_SESSION['user_id']]);
            }

            $pdo->commit();
            $alertMsg = "Profile updated successfully!";
            $alertType = "success";
            
            // Refresh local user data
            $stmt->execute([$_SESSION['user_id']]);
            $user_data = $stmt->fetch();

        } catch (Exception $e) {
            $pdo->rollBack();
            $alertMsg = "Error updating profile: " . $e->getMessage();
            $alertType = "danger";
        }
    }
}

// Include Layout Partials
include 'partials/header.php';
include 'partials/sidebar.php'; // This uses the $user_data we fetched above
include 'partials/navbar.php';
?>

<div class="content-wrapper" style="padding: 30px; background: #f8fafc; min-height: 100vh;">
    
    <div style="max-width: 800px; margin: 0 auto;">
        <?php if ($alertMsg): ?>
            <div style="padding: 15px; border-radius: 10px; margin-bottom: 25px; border: 1px solid; 
                <?= $alertType === 'success' ? 'background: #ecfdf5; color: #065f46; border-color: #a7f3d0;' : 'background: #fef2f2; color: #991b1b; border-color: #fecaca;' ?>">
                <?= $alertType === 'success' ? '✅' : '⚠️' ?> <?= htmlspecialchars($alertMsg) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" style="background: white; border-radius: 20px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); overflow: hidden;">
            <div style="background: #28a745; padding: 60px 20px; text-align: center; color: white;">
                <div style="position: relative; width: 130px; height: 130px; margin: 0 auto;">
                    <?php 
                        // Consistent Path Logic
                        $imgPath = "../assets/uploads/" . (!empty($user_data['profile_img']) ? $user_data['profile_img'] : 'default-user.png');
                    ?>
                    <img id="p-preview" src="<?= $imgPath ?>" 
                         style="width: 130px; height: 130px; border-radius: 50%; border: 5px solid rgba(255,255,255,0.3); object-fit: cover; background: #fff;">
                    
                    <label style="position: absolute; bottom: 5px; right: 5px; background: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        <img src="https://img.icons8.com/material-rounded/18/28a745/camera.png"/>
                        <input type="file" name="profile_img" hidden onchange="previewImage(this)">
                    </label>
                </div>
                <h2 style="margin: 15px 0 5px;"><?= htmlspecialchars($user_data['full_name']) ?></h2>
                <span style="opacity: 0.8; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;"><?= htmlspecialchars($user_data['role']) ?></span>
            </div>

            <div style="padding: 40px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div style="grid-column: span 1;">
                        <label style="display: block; font-size: 13px; font-weight: 700; color: #64748b; margin-bottom: 8px;">Full Name</label>
                        <input type="text" name="full_name" value="<?= htmlspecialchars($user_data['full_name']) ?>" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;">
                    </div>
                    <div style="grid-column: span 1;">
                        <label style="display: block; font-size: 13px; font-weight: 700; color: #64748b; margin-bottom: 8px;">Email Address</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user_data['email']) ?>" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;">
                    </div>
                    <div style="grid-column: span 2;">
                        <hr style="border: 0; border-top: 1px solid #f1f5f9; margin: 10px 0;">
                        <label style="display: block; font-size: 13px; font-weight: 700; color: #64748b; margin-bottom: 8px;">New Password <small>(Leave blank to keep current)</small></label>
                        <input type="password" name="new_password" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;">
                    </div>
                    <div style="grid-column: span 2; background: #fffbeb; padding: 20px; border-radius: 12px; border: 1px solid #fef3c7;">
                        <label style="display: block; font-size: 13px; font-weight: 700; color: #92400e; margin-bottom: 8px;">Verify Identity</label>
                        <input type="password" name="current_password" placeholder="Enter current password to save changes" required style="width: 100%; padding: 12px; border: 1px solid #fde68a; border-radius: 10px;">
                    </div>
                </div>

                <div style="margin-top: 30px; display: flex; gap: 15px;">
                    <button type="submit" name="update_profile" style="flex: 2; background: #28a745; color: white; border: none; padding: 14px; border-radius: 10px; font-weight: 700; cursor: pointer;">Save Changes</button>
                    <a href="index.php" style="flex: 1; text-align: center; background: #f1f5f9; color: #475569; text-decoration: none; padding: 14px; border-radius: 10px; font-weight: 600;">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('p-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'partials/footer.php'; ?>