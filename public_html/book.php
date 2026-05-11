<?php
include 'includes/dbd.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Corrected function name and data sanitization
    $applicant_name = mysqli_real_escape_string($conn, $_POST['applicant_name']);
    $email          = mysqli_real_escape_string($conn, $_POST['email']);
    $phone          = mysqli_real_escape_string($conn, $_POST['phone']);
    $event_type     = mysqli_real_escape_string($conn, $_POST['event_type']);
    $preferred_date = mysqli_real_escape_string($conn, $_POST['preferred_date']);
    $details        = mysqli_real_escape_string($conn, $_POST['details']);

    // 2. Match the ENUM in your DB ('new', 'contacted', 'completed', 'cancelled')
    $status = 'new'; 

    // 3. Insert query targeting your specific table columns
    $sql = "INSERT INTO bookings (applicant_name, email, phone, event_type, preferred_date, details, status) 
            VALUES ('$applicant_name', '$email', '$phone', '$event_type', '$preferred_date', '$details', '$status')";

    if (mysqli_query($conn, $sql)) {
        // Redirect with the success parameter to trigger the message on the main page
        header("Location: index.php?booking=success#booking");
        exit();
    } else {
        // Error handling
        die("Database Error: " . mysqli_error($conn));
    }
} else {
    header("Location: index.php");
    exit();
}
?>