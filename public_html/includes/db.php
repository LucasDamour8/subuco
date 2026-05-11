<?php
/**
 * Database Connection Configuration
 * Subuco Retreat & Hospitality Center
 */

$host = 'localhost';
$db   = 'subuco_sd';
$user = 'subuco_subuco';     // Default XAMPP user
$pass = 'Subuco@1234#';         // Default XAMPP password (empty)
$charset = 'utf8mb4';

// Data Source Name
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Professional PDO Options
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throws errors as exceptions
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetches data as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Uses real prepared statements for security
];

try {
     // Create the connection
     $pdo = new PDO($dsn, $user, $pass, $options);
     
     // Success: Connection is active
} catch (\PDOException $e) {
     // If connection fails, show a clean error message
     die("Database connection failed: " . $e->getMessage());
}
?>