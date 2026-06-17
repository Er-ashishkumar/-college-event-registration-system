<?php
session_start();
include("db.php");

// ✅ Admin password
$admin_password = "DBMS";

if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['password'] == $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_add_event.php");
        exit;
    }

    echo '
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
        <form method="POST">
            <h2>Admin Login</h2>
            <label>Enter Password:</label>
            <input type="password" name="password" required>
            <input type="submit" value="Login">
        </form>
        <footer>© 2025 College Event Registration System | Developed by Ashish Kumar</footer>
    </body>
    </html>';
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name'])) {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $venue = $_POST['venue'];
    $desc = $_POST['description'];

    $sql = "INSERT INTO event (name, date, venue, description)
            VALUES ('$name', '$date', '$venue', '$desc')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3 style='text-align:center; color:green;'>✅ Event added successfully!</h3>";
    } else {
        echo "<h3 style='text-align:center; color:red;'>❌ Error: " . mysqli_error($conn) . "</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>College Event Registration System</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="admin_add_event.php" class="active">Add Event</a>
        <a href="admin_view_registrations.php">View Registrations</a>
        <a href="logout.php" style="background:#e84118;">Logout</a>
    </nav>
</header>

<h2>Add New Event</h2>

<form method="POST">
    <label>Event Name:</label>
    <input type="text" name="name" required>

    <label>Date:</label>
    <input type="date" name="date" required>

    <label>Venue:</label>
    <input type="text" name="venue" required>

    <label>Description:</label>
    <textarea name="description"></textarea>

    <input type="submit" value="Add Event">
</form>

<footer>
    © 2025 College Event Registration System | Developed by Ashish Kumar
</footer>

</body>
</html>
