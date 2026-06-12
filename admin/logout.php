<?php
session_start();
// Unset all session variables associated with admin
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);



header("Location: ../login/loginForm.php");
exit();
?>
