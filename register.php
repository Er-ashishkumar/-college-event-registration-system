<?php
include("db.php");
$event_id = $_GET['event_id'];
$event = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM event WHERE event_id=$event_id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register for Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>College Event Registration System</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="admin_add_event.php">Add Event</a>
        <a href="admin_view_registrations.php">View Registrations</a>
    </nav>
</header>

<h2>Register for: <?php echo $event['name']; ?></h2>

<form action="insert_registration.php" method="POST">
    <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">

    <label>Name:</label>
    <input type="text" name="student_name" required>

    <label>UID:</label>
    <input type="text" name="uid" required>

    <label>Phone:</label>
    <input type="text" name="phone">

    <input type="submit" value="Submit">
</form>

<footer>
    © 2025 College Event Registration System | Developed by Ashish Kumar
</footer>

</body>
</html>
