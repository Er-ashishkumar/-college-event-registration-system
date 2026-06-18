<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$name     = trim($_POST['student_name'] ?? '');
$uid      = trim($_POST['uid'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$event_id = isset($_POST['event_id']) ? (int)$_POST['event_id'] : 0;

// Basic server-side validation
if (empty($name) || empty($uid) || $event_id <= 0) {
    die("
    <!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'>
    <title>Error</title><link rel='stylesheet' href='style.css'></head><body>
    <header><h1>College Event Registration System</h1>
    <nav><a href='index.php'>Home</a></nav></header>
    <h2 style='color:red; text-align:center;'>Please fill in all required fields.</h2>
    <p style='text-align:center;'><a href='javascript:history.back()'>Go Back</a></p>
    <footer>&copy; 2025 College Event Registration System | Developed by Ashish Kumar</footer>
    </body></html>");
}

// Verify event exists and hasn't passed
$stmt = mysqli_prepare($conn, "SELECT event_id, date FROM event WHERE event_id = ?");
mysqli_stmt_bind_param($stmt, "i", $event_id);
mysqli_stmt_execute($stmt);
$event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$event || $event['date'] < date('Y-m-d')) {
    die("
    <!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'>
    <title>Error</title><link rel='stylesheet' href='style.css'></head><body>
    <header><h1>College Event Registration System</h1>
    <nav><a href='index.php'>Home</a></nav></header>
    <h2 style='color:red; text-align:center;'>This event does not exist or registration is closed.</h2>
    <p style='text-align:center;'><a href='index.php'>Back to Events</a></p>
    <footer>&copy; 2025 College Event Registration System | Developed by Ashish Kumar</footer>
    </body></html>");
}

// Insert using prepared statement — prevents SQL injection
$stmt = mysqli_prepare($conn,
    "INSERT INTO registration (student_name, uid, phone, event_id) VALUES (?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "sssi", $name, $uid, $phone, $event_id);

if (mysqli_stmt_execute($stmt)) {
    $success = true;
} else {
    // Check for duplicate registration (unique key violation = error 1062)
    $errno = mysqli_errno($conn);
    $duplicate = ($errno === 1062);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration — College Event Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>College Event Registration System</h1>
    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<?php if (!empty($success)): ?>
    <h2 style="text-align:center; color:green;">Registration Successful!</h2>
    <p style="text-align:center;">
        You have been registered. See you at the event, <?php echo htmlspecialchars($name); ?>!
    </p>
    <p style="text-align:center;"><a href="index.php">Back to Events</a></p>
<?php elseif (!empty($duplicate)): ?>
    <h2 style="text-align:center; color:orange;">Already Registered</h2>
    <p style="text-align:center;">
        Your UID <strong><?php echo htmlspecialchars($uid); ?></strong> is already registered for this event.
    </p>
    <p style="text-align:center;"><a href="index.php">Back to Events</a></p>
<?php else: ?>
    <h2 style="text-align:center; color:red;">Something went wrong.</h2>
    <p style="text-align:center;">Please try again or contact the admin.</p>
    <p style="text-align:center;"><a href="javascript:history.back()">Go Back</a></p>
<?php endif; ?>

<footer>
    &copy; 2025 College Event Registration System | Developed by Ashish Kumar
</footer>

</body>
</html>
