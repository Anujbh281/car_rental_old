<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
session_destroy();
header("Location: /car_rental/login.php?msg=You+have+been+logged+out");
exit();
?>
