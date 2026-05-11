<?php
// 1. ABSOLUTELY FIRST: Start the session before any HTML or white space
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

// 2. Enable error reporting for troubleshooting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 3. Include the database connection (ensure dbd.php has the correct $dbname)
include 'includes/dbd.php';

$success_msg = "";
// Check if a message was just successfully sent
if(isset($_SESSION['mail_sent'])){
    $success_msg = "Your message has been sent successfully. We will get back to you soon!";
    unset($_SESSION['mail_sent']);
}

// 4. Handle Form Submission
if(isset($_POST['send_message'])){
    // Sanitize inputs to prevent SQL Injection
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert into 'contacts' table based on Screenshot 2026-05-09 124910.png
    // The 'status' is set to 'New' by default as seen in your DB structure
    $insert = mysqli_query($conn, "INSERT INTO contacts (name, email, subject, message, status) 
                                   VALUES ('$name', '$email', '$subject', '$message', 'New')");

    if($insert){
        $_SESSION['mail_sent'] = true;
        // Redirect to the same page to clear POST data and show success message
        header("Location: contacts.php");
        exit();
    } else {
        $error_msg = "Database Error: " . mysqli_error($conn);
    }
}

// 5. Header is included AFTER the logic
include 'includes/header.php';
?>

<style>
    :root {
        --subuco-green: #2d5a27;
        --subuco-dark: #1e3d1a;
        --accent-gold: #f39c12;
    }

    /* Layout to pull content down from a fixed header */
    .contact-page {
        padding: 150px 5% 80px;
        background: #fcfcfc;
        min-height: 90vh;
    }

    .contact-container {
        max-width: 1150px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 60px;
        background: #fff;
        padding: 50px;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.06);
    }

    .contact-info h2 {
        color: var(--subuco-green);
        font-size: 2.4rem;
        margin-bottom: 25px;
        font-weight: 800;
    }

    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 30px;
    }

    .info-item i {
        background: #f0f7ef;
        color: var(--subuco-green);
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 1.2rem;
    }

    .contact-form h3 {
        margin-bottom: 30px;
        font-size: 1.7rem;
        color: #333;
        font-weight: 700;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-control {
        width: 100%;
        padding: 16px;
        border: 1px solid #e5e5e5;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--subuco-green);
        outline: none;
        box-shadow: 0 0 0 4px rgba(45, 90, 39, 0.08);
    }

    .submit-btn {
        background: var(--subuco-green);
        color: #fff;
        border: none;
        padding: 18px 40px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        width: 100%;
        transition: 0.4s;
    }

    .submit-btn:hover {
        background: var(--subuco-dark);
        transform: translateY(-2px);
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        border: 1px solid #c3e6cb;
        font-weight: 500;
    }

    @media (max-width: 992px) {
        .contact-container { 
            grid-template-columns: 1fr; 
            padding: 30px;
        }
        .contact-page { padding-top: 100px; }
    }
</style>

<div class="contact-page">
    <div class="contact-container">
        
        <!-- Company Info Sidebar -->
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <p style="margin-bottom: 40px; color: #555; line-height: 1.6;">
                We are here to assist you with your retreat bookings and hospitality inquiries.
            </p>
            
            <div class="info-item">
                <i class="fa fa-map-marker"></i>
                <div>
                    <h5 style="margin:0; font-size: 1.1rem;">Address</h5>
                    <p style="color:#666; margin:5px 0;">Kigali, Rwanda</p>
                </div>
            </div>

            <div class="info-item">
                <i class="fa fa-phone"></i>
                <div>
                    <h5 style="margin:0; font-size: 1.1rem;">Call Us</h5>
                    <p style="color:#666; margin:5px 0;">+250 7XX XXX XXX</p>
                </div>
            </div>

            <div class="info-item">
                <i class="fa fa-envelope"></i>
                <div>
                    <h5 style="margin:0; font-size: 1.1rem;">Email Us</h5>
                    <p style="color:#666; margin:5px 0;">info@subuco.rw</p>
                </div>
            </div>
        </div>

        <!-- Submission Form -->
        <div class="contact-form">
            <h3>Send Us a Message</h3>
            
            <?php if($success_msg): ?>
                <div class="alert-success">
                    <i class="fa fa-check-circle"></i> <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>

            <?php if(isset($error_msg)): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 25px;">
                    <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="contacts.php">
                <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                </div>
                <div class="form-group">
                    <input type="text" name="subject" class="form-control" placeholder="Subject">
                </div>
                <div class="form-group">
                    <textarea name="message" class="form-control" rows="5" placeholder="How can we help you?" required></textarea>
                </div>
                <button type="submit" name="send_message" class="submit-btn">
                    Send Message <i class="fa fa-paper-plane" style="margin-left: 8px;"></i>
                </button>
            </form>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>