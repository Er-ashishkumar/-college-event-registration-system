<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['student_name'];
    $uid = $_POST['uid'];
    $phone = $_POST['phone'];
    $event_id = $_POST['event_id'];

    if (empty($name) || empty($uid) || empty($event_id)) {
        die("<h3 style='color:red; text-align:center;'>❌ Please fill all required fields.</h3>");
    }

    $sql = "INSERT INTO registration (student_name, uid, phone, event_id)
            VALUES ('$name', '$uid', '$phone', '$event_id')";

    if (mysqli_query($conn, $sql)) {
        echo "<h2 style='text-align:center; color:green;'>✅ Registration Successful!</h2>";
        echo "<p style='text-align:center;'><a href='index.php'>Go back to Home</a></p>";
    } else {
        echo "<h3 style='color:red; text-align:center;'>❌ Error: " . mysqli_error($conn) . "</h3>";
    }
}
?>
