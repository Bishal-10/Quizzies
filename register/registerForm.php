<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Quizzies</title>
    <!-- Added time() to force CSS refresh -->
    <link rel="stylesheet" href="./register.css?v=<?= time(); ?>">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="../index.php" class="logo">
            <span>⚡</span> Quizzies
        </a>
        <div class="slogan">Test Your Knowledge</div>
    </nav>

    <div class="main-content">
        <div class="container">
            <div class="form-box" id="register-form">
                <form action="register.php" method="POST">
                    <h2>Create account</h2>
                    <p class="subtitle">Start your journey with us today.</p>

                    <!-- Error Message -->
                    <?php if(isset($_SESSION['register_error'])): ?>
                        <p id="msg" style="color:red;">
                            <?= $_SESSION['register_error']; ?>
                        </p>
                        <?php unset($_SESSION['register_error']); ?>
                    <?php endif; ?>

                    <!-- Success Message -->
                    <?php if(isset($_SESSION['register_success'])): ?>
                        <p id="msg" style="color:green;">
                            <?= $_SESSION['register_success']; ?>
                        </p>
                        <?php unset($_SESSION['register_success']); ?>
                    <?php endif; ?>

                    <div class="input-group">
                        <label>Full Name</label>
                        <input type="text" name="name" required>
                    </div>

                    <div class="input-group">
                        <label>Email address</label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="input-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" required>
                    </div>

                    <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>

                    <button type="submit" name="register">Create account</button>

                    <p>Already have an account? <a href="../login/loginForm.php">Sign in</a></p>
                </form>
            </div>
            
            <!-- OTP Modal -->
            <div id="otpModal" class="modal" style="display:<?php echo (isset($_SESSION['otp_sent']) || isset($_SESSION['otp_error'])) ? 'flex' : 'none'; ?>;">
                <div class="modal-content">
                    <span class="close" onclick="closeOtpModal()">&times;</span>
                    <h2>Verify OTP</h2>
                    <p>Enter the code sent to your email.</p>
                    
                    <?php if(isset($_SESSION['otp_error'])): ?>
                        <p style="color:red;"><?= $_SESSION['otp_error']; unset($_SESSION['otp_error']); ?></p>
                    <?php endif; ?>

                   

                    <form action="verify_otp.php" method="POST">
                        <div class="input-group">
                            <input type="text" name="otp" placeholder="Enter 6-digit OTP" required maxlength="6" pattern="\d{6}">
                        </div>
                        <button type="submit" name="verify">Verify</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script>
    // Hide message after 3 seconds
    setTimeout(() => {
        let msg = document.getElementById("msg");
        if(msg){ msg.style.display = "none"; }
    }, 3000);

    function closeOtpModal() {
        document.getElementById('otpModal').style.display = 'none';
        // Optional: clear session flag via ajax or just let it persist until refresh
    }
    
    // If we have just sent OTP, removing the flag so success refresh doesn't pop it up again is tricky 
    // without AJAX, but for now PHP session unset in register.php or verify is handled.
    // Actually, we need to unset 'otp_sent' so it doesn't persist forever.
    // But we act only on render. 

</script>
</body>
</html>
