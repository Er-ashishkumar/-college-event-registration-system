<?php
// include this file on every admin page to check login
// make sure session_start() is called before including this

if (!defined('ADMIN_PASSWORD')) {
    define('ADMIN_PASSWORD', 'DBMS'); // change this before using on a real server
}

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}
?>
