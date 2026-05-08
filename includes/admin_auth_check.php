<?php
// includes/admin_auth_check.php
// Include this at the TOP of every admin page

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: /car_rental/admin/login.php?msg=Admin+access+required");
    exit();
}
?>
