<?php
session_start();
include("db.php");
include("admin_auth.php"); // Redirects to login if not authenticated

// CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $query = "SELECT r.reg_id, r.student_name, r.uid, r.phone, e.name AS event_name, r.created_at
              FROM registration r
              JOIN event e ON r.event_id = e.event_id
              ORDER BY r.reg_id DESC";
    $result = mysqli_query($conn, $query);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="registrations_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Reg ID', 'Student Name', 'UID', 'Phone', 'Event Name', 'Registered At']);
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}

$search = '';
if (!empty($_GET['search'])) {
    $search = trim($_GET['search']);
    $like   = "%{$search}%";
    $stmt = mysqli_prepare($conn,
        "SELECT r.*, e.name AS event_name
         FROM registration r
         JOIN event e ON r.event_id = e.event_id
         WHERE r.student_name LIKE ? OR r.uid LIKE ? OR e.name LIKE ?
         ORDER BY r.reg_id DESC"
    );
    mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn,
        "SELECT r.*, e.name AS event_name
         FROM registration r
         JOIN event e ON r.event_id = e.event_id
         ORDER BY r.reg_id DESC"
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Registrations — Admin Panel</title>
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

<div style="text-align:center; margin-bottom:15px;">
    <a href="admin_view_registrations.php?export=csv"
       style="background:#0097e6; padding:8px 16px; border-radius:6px; color:white; font-weight:bold;">
        Export to CSV
    </a>
</div>

<form method="GET" style="text-align:center; width:50%; margin:0 auto 20px;">
    <input type="text" name="search"
           placeholder="Search by name, UID, or event"
           value="<?php echo htmlspecialchars($search); ?>"
           style="width:70%; padding:8px; border-radius:6px; border:1px solid #ccc;">
    <input type="submit" value="Search">
    <?php if (!empty($search)): ?>
        <a href="admin_view_registrations.php" style="margin-left:8px; background:#888;">Clear</a>
    <?php endif; ?>
</form>

<table border="1">
    <tr>
        <th>Reg ID</th>
        <th>Student Name</th>
        <th>UID</th>
        <th>Phone</th>
        <th>Event Name</th>
        <th>Registered At</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['reg_id']); ?></td>
            <td><?php echo htmlspecialchars($row['student_name']); ?></td>
            <td><?php echo htmlspecialchars($row['uid']); ?></td>
            <td><?php echo htmlspecialchars($row['phone'] ?: '—'); ?></td>
            <td><?php echo htmlspecialchars($row['event_name']); ?></td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="6">No records found.</td></tr>
    <?php endif; ?>
</table>

<footer>
    &copy; 2025 College Event Registration System | Developed by Ashish Kumar
</footer>

</body>
</html>
