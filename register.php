<?php
include("db.php");

// Validate event_id — must be a positive integer
$event_id = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;

if ($event_id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM event WHERE event_id = ?");
mysqli_stmt_bind_param($stmt, "i", $event_id);
mysqli_stmt_execute($stmt);
$event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$event) {
    header("Location: index.php");
    exit;
}

// Block registration for past events
$today = date('Y-m-d');
$is_closed = $event['date'] < $today;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — <?php echo htmlspecialchars($event['name']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>College Event Registration System</h1>
    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<h2>Register for: <?php echo htmlspecialchars($event['name']); ?></h2>

<?php if ($is_closed): ?>
    <p style="text-align:center; color:red; font-weight:bold;">
        Registration for this event is now closed.
    </p>
    <p style="text-align:center;"><a href="index.php">Back to Events</a></p>
<?php else: ?>
<form action="insert_registration.php" method="POST">
    <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">

    <label for="student_name">Full Name:</label>
    <input type="text" id="student_name" name="student_name" required>

    <label for="uid">University ID (UID):</label>
    <input type="text" id="uid" name="uid" required>

    <label for="phone">Phone Number:</label>
    <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" placeholder="10-digit number">

    <input type="submit" value="Submit Registration">
</form>
<?php endif; ?>

<footer>
    &copy; 2025 College Event Registration System | Developed by Ashish Kumar
</footer>

</body>
</html>
