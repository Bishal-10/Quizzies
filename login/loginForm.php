<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Quizzies</title>
    <!-- Added time() to force CSS refresh -->
    <link rel="stylesheet" href="./login.css?v=<?= time(); ?>">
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
            <div class="form-box" id="login-form">
                <form action="login.php" method="POST">
                    <h2>Welcome back</h2>
                    <p class="subtitle">Please enter your details to sign in.</p>

                    <!-- Error Message Only -->
                    <?php if(isset($_SESSION['login_error'])): ?>
                        <p id="msg" style="color:red;">
                            <?= $_SESSION['login_error']; ?>
                        </p>
                        <?php unset($_SESSION['login_error']); ?>
                    <?php endif; ?>

                    <div class="input-group">
                        <label>Email address</label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>

                    <button type="submit" name="login">Sign in</button>

                    <p>Don't have an account? <a href="../register/registerForm.php">Create account</a></p>
                </form>
            </div>
        </div>
    </div>

<script>
    // Hide error message after 3 seconds
    setTimeout(() => {
        let msg = document.getElementById("msg");
        if(msg){ msg.style.display = "none"; }
    }, 3000);
</script>
</body>
</html>
