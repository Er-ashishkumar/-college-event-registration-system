<?php
session_start();
include("db.php");

$admin_password = "DBMS";

if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['password'] == $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_view_registrations.php");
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

$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT registration.*, event.name AS event_name 
              FROM registration 
              JOIN event ON registration.event_id = event.event_id
              WHERE registration.student_name LIKE '%$search%' 
              OR registration.reg_id LIKE '%$search%' 
              OR registration.uid LIKE '%$search%' 
              OR event.name LIKE '%$search%'
              ORDER BY reg_id DESC";
} else {
    $query = "SELECT registration.*, event.name AS event_name 
              FROM registration 
              JOIN event ON registration.event_id = event.event_id
              ORDER BY reg_id DESC";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Registrations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>College Event Registration System</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="admin_add_event.php">Add Event</a>
        <a href="admin_view_registrations.php" class="active">View Registrations</a>
        <a href="logout.php" style="background:#e84118;">Logout</a>
    </nav>
</header>

<h2>All Student Registrations</h2>

<form method="GET" style="text-align:center; width:50%; margin:auto;">
    <input type="text" name="search" placeholder="Search by Name, UID, or Event Name" 
           value="<?php echo htmlspecialchars($search); ?>" 
           style="width:70%; padding:8px; border-radius:6px; border:1px solid #ccc;">
    <input type="submit" value="Search">
</form>

<table border="1">
<tr>
    <th>Reg_ID</th>
    <th>Student Name</th>
    <th>UID</th>
    <th>Phone</th>
    <th>Event Name</th>
</tr>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['reg_id']}</td>
                <td>{$row['student_name']}</td>
                <td>{$row['uid']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['event_name']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No records found.</td></tr>";
}
?>
</table>

<footer>
    © 2025 College Event Registration System | Developed by Ashish Kumar
</footer>

</body>
</html>
