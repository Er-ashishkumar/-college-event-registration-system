<?php
include("db.php");
$result = mysqli_query($conn, "SELECT * FROM event ORDER BY date ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>College Event Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>College Event Registration System</h1>
    <nav>
        <a href="index.php" class="active">Home</a>
        <a href="admin_add_event.php">Add Event</a>
        <a href="admin_view_registrations.php">View Registrations</a>
    </nav>
</header>

<h2>Upcoming College Events</h2>

<table border="1">
<tr><th>Event Name</th><th>Date</th><th>Venue</th><th>Description</th><th>Action</th></tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['venue']; ?></td>
<td><?php echo $row['description']; ?></td>
<td><a href="register.php?event_id=<?php echo $row['event_id']; ?>">Register</a></td>
</tr>
<?php } ?>

</table>

<footer>
    © 2025 College Event Registration System | Developed by Ashish Kumar
</footer>

</body>
</html>
