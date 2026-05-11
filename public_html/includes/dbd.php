<?php
$servername = 'localhost';
$username   = 'subuco_subuco'; 
$password   = 'Subuco@1234#';   
$dbname     = 'subuco_sd';      

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    // If this fails, it will stop the blank page and show you why
    die("Connection failed: " . mysqli_connect_error());
}
?>