<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['pending_user'])) {
    header("Location: registerForm.php");
    exit();
}

if (isset($_POST['verify'])) {
    $enteredOtp = $_POST['otp'];

    if (time() > $_SESSION['otp_expiry']) {
        $_SESSION['otp_error'] = "OTP expired. Please register again.";
        unset($_SESSION['otp'], $_SESSION['pending_user']);
        header("Location: registerForm.php");
        exit();
    } elseif ($enteredOtp != $_SESSION['otp']) {
        $_SESSION['otp_error'] = "Invalid OTP. Please try again.";
        // Keepotp_sent flag to reopen modal
        header("Location: registerForm.php");
        exit();
    } else {
        // Insert user
        $u = $_SESSION['pending_user'];
        // Check if email_verified column exists or just assume it does based on user input. 
        // User provided schema has email_verified.
        $sql = "INSERT INTO users(name,email,phone,password,email_verified) 
                VALUES('{$u['name']}','{$u['email']}','{$u['phone']}','{$u['password']}', 1)";
        
        if ($conn->query($sql) === TRUE) {
            unset($_SESSION['otp'], $_SESSION['otp_expiry'], $_SESSION['pending_user'], $_SESSION['otp_sent']);
            $_SESSION['register_success'] = "Registration successful! You can now login.";
            header("Location: ../login/loginForm.php");
            exit();
        } else {
             $_SESSION['register_error'] = "Database Error: " . $conn->error;
             header("Location: registerForm.php");
             exit();
        }
    }
}
?>
