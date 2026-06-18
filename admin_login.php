<?php
session_start();

// ⚠️ Change this password before deploying to a real server
define('ADMIN_PASSWORD', 'DBMS');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST['password'] ?? '';

    if ($password === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_add_event.php");
        exit();
    } else {
        $error = "Incorrect password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — College Event Registration</title>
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

<?php if (!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST" action="">
    <label for="password">Admin Password:</label>
    <input type="password" id="password" name="password" required autocomplete="current-password">
    <input type="submit" value="Login">
</form>

<footer>
    &copy; 2025 College Event Registration System | Developed by Ashish Kumar
</footer>

</body>
</html>
