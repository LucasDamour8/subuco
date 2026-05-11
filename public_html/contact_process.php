<?php
include 'includes/dbd.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input to prevent SQL injection
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // 'status' will automatically default to 'New' based on your DB schema
    
    // Insert into the 'contacts' table
    $sql = "INSERT INTO contacts (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$message')";

    if (mysqli_query($conn, $sql)) {
        // Success: Redirect back to home with the success flag
        header("Location: index.php?contact=success#contact");
        exit();
    } else {
        // Handle database errors (will help diagnose a 500 error)
        die("Database Error: " . mysqli_error($conn));
    }
} else {
    header("Location: index.php");
    exit();
}
?>