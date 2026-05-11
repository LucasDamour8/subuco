<?php
/**
 * 1. INITIALIZATION & FIREWALL
 */
session_start();
require_once '../includes/db.php';

// If already logged in, redirect straight to index.php
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error_message = "";

/**
 * 2. POST-BACK LOGIC
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        // Query matching your specific database structure
        $stmt = $pdo->prepare("SELECT id, full_name, password_hash, role, status FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        // Verify password against the hash
        if ($user && password_verify($password, $user['password_hash'])) {
            
            if ($user['status'] !== 'active') {
                $error_message = "Account deactivated.";
            } else {
                // Set Session Variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role']; 

                // Redirect to dashboard with a success flag
                header("Location: index.php?login=success");
                exit();
            }
        } else {
            $error_message = "Invalid email or password.";
        }
    } catch (PDOException $e) {
        $error_message = "Database connection error.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Subuco Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --subuco-green: #28a745; --bg-light: #f8fafb; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-light); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 380px; border: 1px solid #edf2f7; }
        .logo { text-align: center; margin-bottom: 30px; }
        .logo h2 { color: var(--subuco-green); margin: 0; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #4a5568; font-size: 13px; }
        input { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; box-sizing: border-box; }
        .btn-login { background: var(--subuco-green); color: white; border: none; width: 100%; padding: 14px; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-login:hover { background: #218838; }
    </style>
</head>
<body>

<div class="login-box">
    <div class="logo">
        <h2>Subuco</h2>
        <p style="color: #718096; font-size: 14px;">Management Panel</p>
    </div>

    <form method="POST" action="">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required placeholder="admin@subuco.com">
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="••••••••">
        </div>

        <button type="submit" class="btn-login">Sign In</button>
    </form>
</div>

<script>
    // 3. SHOW MESSAGES BASED ON PHP LOGIC
    const phpError = "<?= $error_message ?>";
    const urlParams = new URLSearchParams(window.location.search);

    // Show Login Failed (Post-back error)
    if (phpError) {
        Swal.fire({ icon: 'error', title: 'Oops...', text: phpError, confirmButtonColor: '#28a745' });
    }

    // Show Session Expired (Redirected from Firewall)
    if (urlParams.get('error') === 'session_expired') {
        Swal.fire({ icon: 'warning', title: 'Session Expired', text: 'Please login again to continue.', confirmButtonColor: '#28a745' });
        window.history.replaceState({}, document.title, window.location.pathname);
    }
</script>

</body>
</html>