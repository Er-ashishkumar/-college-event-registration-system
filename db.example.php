<?php
// Copy this file to db.php and fill in your actual credentials
$host   = "localhost";
$user   = "YOUR_DB_USER";
$pass   = "YOUR_DB_PASSWORD";
$dbname = "college_event_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>
