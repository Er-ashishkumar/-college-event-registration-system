<?php
session_start();

// ✅ Change this password as you like
$correct_password = "DBMS";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];

    if ($password === $correct_password) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_add_event.php");
        exit();
    } else {
        $error = "❌ Incorrect password. Try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>College Event Registration System</h1>
    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<h2>Admin Login</h2>

<form method="POST" action="">
    <label>Enter Admin Password:</label>
    <input type="password" name="password" required>
    <input type="submit" value="Login">
</form>

<?php
if (!empty($error)) {
    echo "<p class='error'>$error</p>";
}
?>

<footer>
    © 2025 College Event Registration System | Developed by Ashish Kumar
</footer>

</body>
</html>
