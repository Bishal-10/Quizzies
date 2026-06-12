<?php
session_start();
require_once "../config.php";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check if email is empty
    if(empty($email)){
        $_SESSION['login_error'] = "Email is required";
        header("Location: loginForm.php");
        exit();
    }

    // Check if password is empty
    if(empty($password)){
        $_SESSION['login_error'] = "Password is required";
        header("Location: loginForm.php");
        exit();
    }

    // Check if email exists
    $query = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($query->num_rows == 0){
        $_SESSION['login_error'] = "Email not found";
        header("Location: loginForm.php");
        exit();
    }

    $user = $query->fetch_assoc();

    // Check if account is deleted by user (Simulate Email Not Found)
    if (isset($user['status']) && $user['status'] == 'deleted_user') {
        $_SESSION['login_error'] = "Email not found";
        header("Location: loginForm.php");
        exit();
    }

    // Verify password
    if(!password_verify($password, $user['password'])){
        $_SESSION['login_error'] = "Incorrect password";
        header("Location: loginForm.php");
        exit();
    }

    // Successful login: set session and redirect to dashboard
    // Check if account is disabled
    if (isset($user['status']) && $user['status'] == 'disabled') {
        $_SESSION['login_error'] = "Account Disabled";
        header("Location: loginForm.php");
        exit();
    }

    // Successful login: set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name'] = $user['name'];
    
    // Check if user is admin
    if($user['role'] === 'admin'){
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['name'];
        header("Location: ../admin/dashboard.php");
        exit();
    }

    header("Location: ../dashboard/dashboard.php");
    exit();
}
