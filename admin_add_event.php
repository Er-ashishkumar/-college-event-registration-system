<?php
session_start();
include("db.php");
include("admin_auth.php"); // Redirects to login if not authenticated

$success = false;
$error   = '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['name'])) {
    $name  = trim($_POST['name'] ?? '');
    $date  = trim($_POST['date'] ?? '');
    $venue = trim($_POST['venue'] ?? '');
    $desc  = trim($_POST['description'] ?? '');

    if (empty($name) || empty($date) || empty($venue)) {
        $error = "Event name, date, and venue are required.";
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO event (name, date, venue, description) VALUES (?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssss", $name, $date, $venue, $desc);

        if (mysqli_stmt_execute($stmt)) {
            $success = true;
        } else {
            $error = "Failed to add event. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event — Admin Panel</title>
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

<?php if ($success): ?>
    <p style="text-align:center; color:green; font-weight:bold;">Event added successfully!</p>
<?php elseif (!empty($error)): ?>
    <p style="text-align:center; color:red; font-weight:bold;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST" action="">
    <label for="name">Event Name: <span style="color:red;">*</span></label>
    <input type="text" id="name" name="name" required
           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">

    <label for="date">Date: <span style="color:red;">*</span></label>
    <input type="date" id="date" name="date" required
           value="<?php echo htmlspecialchars($_POST['date'] ?? ''); ?>">

    <label for="venue">Venue: <span style="color:red;">*</span></label>
    <input type="text" id="venue" name="venue" required
           value="<?php echo htmlspecialchars($_POST['venue'] ?? ''); ?>">

    <label for="description">Description:</label>
    <textarea id="description" name="description"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>

    <input type="submit" value="Add Event">
</form>

<footer>
    &copy; 2025 College Event Registration System | Developed by Ashish Kumar
</footer>

</body>
</html>
