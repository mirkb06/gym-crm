<?php
$host = 'localhost';
$db   = 'gym_management';
$user = 'root';
$pass = ''; // Default XAMPP password is empty
$charset = 'utf8mb4';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset($charset);
} catch (mysqli_sql_exception $e) {
    die("Database connection failed: " . $e->getMessage());
}
