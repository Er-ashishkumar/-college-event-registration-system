<?php
// Centralized admin authentication — include this at the top of every admin page.
// session_start() must be called BEFORE including this file.

if (!defined('ADMIN_PASSWORD')) {
    define('ADMIN_PASSWORD', 'DBMS'); // ⚠️ Change before deploying
}

if (!isset($_SESSION['admin_logged_in'])) {
    // Redirect to the dedicated login page so the form lives in one place
    header("Location: admin_login.php");
    exit;
}
?>
