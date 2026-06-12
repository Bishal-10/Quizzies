<?php
session_start();
require_once "../config.php";

if(isset($_POST['delete_account']) && isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];

    // 1. Soft Delete the user (Update status)
    $stmt = $conn->prepare("UPDATE users SET status = 'deleted_user' WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    
    if($stmt->execute()){
        // 2. Destroy session and redirect
        // Note: We are keeping the quiz_results for admin analytics, but user can't access them.
        // If strict privacy is needed, we could delete results too, but soft delete usually implies keeping data.
        // The user asked "account is only disabled", so we keep data.
        
        session_unset();
        session_destroy();
        header("Location: ../login/loginForm.php?msg=account_deleted");
        exit();
    } else {
        header("Location: profile.php?error=delete_failed");
        exit();
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>
