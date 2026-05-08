<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
session_destroy();
header("Location: /car_rental/admin/login.php?msg=Admin+logged+out");
exit();
?>
