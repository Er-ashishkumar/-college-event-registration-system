<?php
include("db.php");
$result = mysqli_query($conn, "SELECT * FROM event ORDER BY date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Event Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>College Event Registration System</h1>
    <nav>
        <a href="index.php" class="active">Home</a>
        <a href="admin_login.php">Admin Panel</a>
    </nav>
</header>

<h2>Upcoming College Events</h2>

<?php if (mysqli_num_rows($result) === 0): ?>
    <p style="text-align:center; color:#666;">No upcoming events at the moment. Check back soon!</p>
<?php else: ?>
<table border="1">
    <tr>
        <th>Event Name</th>
        <th>Date</th>
        <th>Venue</th>
        <th>Description</th>
        <th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['date']); ?></td>
        <td><?php echo htmlspecialchars($row['venue']); ?></td>
        <td><?php echo htmlspecialchars($row['description']); ?></td>
        <td>
            <?php
            $today = date('Y-m-d');
            if ($row['date'] < $today):
            ?>
                <span style="color:#999; font-style:italic;">Event Closed</span>
            <?php else: ?>
                <a href="register.php?event_id=<?php echo (int)$row['event_id']; ?>">Register</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php endif; ?>

<footer>
    &copy; 2025 College Event Registration System | Developed by Ashish Kumar
</footer>

</body>
</html>
