<?php
session_start();
require_once "../config.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require_once "../vendor/autoload.php";
require_once "../mail_config.php";

if (isset($_POST['register'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $errors = [];
    if (!preg_match("/^([A-Z][a-z]+)(\s[A-Z][a-z]+)*$/", $name)) {
        $errors[] = "Name must start with capital letters";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }
    if (!preg_match("/^(98|97)[0-9]{8}$/", $phone)) {
        $errors[] = "Phone must start with 98/97 and be 10 digits";
    }
    if (!preg_match("/^(?=.*[A-Z])(?=.*[\W_]).{8,}$/", $password)) {
        $errors[] = "Password must be 8+ chars, 1 capital & 1 special char";
    }
    if ($conn->query("SELECT id FROM users WHERE email='$email'")->num_rows > 0) {
        $errors[] = "Email already registered";
    }
    if (!empty($errors)) {
        $_SESSION['register_error'] = implode("<br>", $errors);
        header("Location: registerForm.php");
        exit();
    }
    $otp = rand(100000, 999999);
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_expiry'] = time() + 300; // 5 min
    $_SESSION['pending_user'] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'password' => $hashedPassword
    ];

    // ================= EMAIL =================
    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        // Email
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'OTP Verification - Quizzies';
        $mail->Body = "
            <h2>Email Verification</h2>
            <p>Your OTP code is:</p>
            <h1>$otp</h1>
            <p>Valid for 5 minutes.</p>
        ";

        $mail->send();

        $_SESSION['otp_sent'] = true;

    } catch (Exception $e) {
        $_SESSION['register_error'] = "OTP email could not be sent. Try again.";
        header("Location: registerForm.php");
        exit();
    }

    header("Location: registerForm.php");
    exit();
}
