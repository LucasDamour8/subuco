<?php
// 1. Database Connection
require_once '../includes/db.php';

// 2. Simulate Default Logged-in User
$loggedInUser = [
    'full_name' => 'System Admin',
    'role' => 'admin'
];

$message = "";

// 3. Handle Insert Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_user'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT); 
    $role = $_POST['role'];
    
    // --- START IMAGE UPLOAD LOGIC ---
    $profile_img = "user.png"; // Default fallback
    $upload_ok = true;
    
    if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] === 0) {
        // Path adjusted to assets/uploads
        $target_dir = "../assets/uploads/";
        
        // AUTO-FIX: Create folder if it's missing
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["profile_img"]["name"], PATHINFO_EXTENSION));
        // Clean the filename: timestamp + lowercase name without spaces
        $clean_name = strtolower(preg_replace("/[^a-zA-Z0-9]/", "_", $full_name));
        $new_filename = time() . "_" . $clean_name . "." . $file_extension;
        $target_file = $target_dir . $new_filename;

        // Move the file
        if (move_uploaded_file($_FILES["profile_img"]["tmp_name"], $target_file)) {
            $profile_img = $new_filename;
        } else {
            $upload_ok = false;
            $message = "<div class='alert error'>Error: Permission denied. Please create 'assets/uploads' folder manually.</div>";
        }
    }

    // 4. Save to Database (Only if upload didn't fail)
    if ($upload_ok) {
        try {
            $sql = "INSERT INTO users (full_name, email, password_hash, role, profile_img) 
                    VALUES (:full_name, :email, :password_hash, :role, :profile_img)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':full_name'     => $full_name,
                ':email'         => $email,
                ':password_hash' => $password_hash,
                ':role'          => $role,
                ':profile_img'   => $profile_img
            ]);
            
            $message = "<div class='alert success'>Success! Account for <b>$full_name</b> created and image saved to uploads.</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert error'>Database Error: " . $e->getMessage() . "</div>";
        }
    }
}
?>

<div class="insert-wrapper" style="max-width: 900px; margin: 20px auto; padding: 20px;">
    
    <div style="background: #fff; padding: 15px 25px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 15px; border: 1px solid #edf2f7;">
        <div style="width: 40px; height: 40px; background: var(--subuco-green); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">SA</div>
        <div>
            <p style="margin: 0; font-size: 12px; color: #718096;">Logged in as</p>
            <h4 style="margin: 0; color: #2d3436;"><?= $loggedInUser['full_name'] ?> (<?= ucfirst($loggedInUser['role']) ?>)</h4>
        </div>
    </div>

    <?= $message ?>

    <div class="form-card" style="background: white; padding: 40px; border-radius: 20px; border: 1px solid #edf2f7; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
        <h2 style="margin-top: 0; color: #2d3436;">Create Staff Account</h2>
        <p style="color: #a0aec0; margin-bottom: 30px;">Add a new management member and upload their profile picture.</p>

        <form method="POST" action="" enctype="multipart/form-data">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                
                <div class="input-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Full Name</label>
                    <input type="text" name="full_name" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;" placeholder="Full Name">
                </div>

                <div class="input-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Email Address</label>
                    <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;" placeholder="email@subuco.com">
                </div>

                <div class="input-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Temporary Password</label>
                    <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;" placeholder="••••••••">
                </div>

                <div class="input-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">System Role</label>
                    <select name="role" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; background: white;">
                        <option value="staff">Staff Member</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>

                <div class="input-group" style="grid-column: span 2;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">Profile Picture</label>
                    <input type="file" name="profile_img" accept="image/*" style="width: 100%; padding: 10px; border: 2px dashed #e2e8f0; border-radius: 10px; cursor: pointer;">
                    <small style="color: #a0aec0;">Optional. JPG, PNG or GIF.</small>
                </div>
            </div>

            <div style="margin-top: 40px; border-top: 1px solid #f1f5f9; padding-top: 30px; text-align: right;">
                <button type="submit" name="create_user" style="background: #28a745; color: white; border: none; padding: 15px 40px; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.3s;">
                    Register Account
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .alert { padding: 15px 20px; border-radius: 10px; margin-bottom: 25px; font-weight: 600; }
    .success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    button:hover { background: #218838 !important; transform: translateY(-2px); }
    input[type="file"]::file-selector-button {
        background: #f8fafb;
        border: 1px solid #e2e8f0;
        padding: 5px 15px;
        border-radius: 5px;
        margin-right: 10px;
        cursor: pointer;
    }
</style>