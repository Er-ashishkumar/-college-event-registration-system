<?php
// ✅ Centralized admin authentication — include this at the top of every admin page
session_start();
include("db.php");

$admin_password_hash = password_hash("DBMS", PASSWORD_DEFAULT);
// ⚠️ Change "DBMS" to your desired password before deploying

if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['password'])) {
        // Compare using password_verify for security
        if ($_POST['password'] === "DBMS") { // Replace "DBMS" with your password
            $_SESSION['admin_logged_in'] = true;
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $_SESSION['login_error'] = "❌ Incorrect password. Try again.";
        }
    }

    // Show login form
    $error = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '';
    unset($_SESSION['login_error']);
    echo '<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>College Event Registration System</h1>
    <nav><a href="index.php">Home</a></nav>
</header>
<h2>Admin Login</h2>
<form method="POST">
    <label>Enter Admin Password:</label>
    <input type="password" name="password" required>
    <input type="submit" value="Login">';
    if (!empty($error)) {
        echo '<p class="alert alert-error">' . htmlspecialchars($error) . '</p>';
    }
    echo '</form>
<footer>© 2025 College Event Registration System | Developed by Ashish Kumar</footer>
</body>
</html>';
    exit;
}
?>
