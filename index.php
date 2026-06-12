<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizzies - Learn Programming</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --text-dark: #111827;
            --text-light: #6b7280;
            --bg-light: #f9fafb;
            --white: #ffffff;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--white);
            color: var(--text-dark);
            overflow-x: hidden;
            line-height: 1.5;
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 5%;
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid #f3f4f6;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo span {
            color: var(--primary-color);
            font-size: 28px;
        }

        .nav-buttons {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .btn {
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            font-size: 15px;
        }

        .btn-login {
            color: var(--text-dark);
            background: transparent;
        }

        .btn-login:hover {
            color: var(--primary-color);
        }

        .btn-register {
            background-color: var(--primary-color);
            color: var(--white);
            box-shadow: 0 4px 14px 0 rgba(37, 99, 235, 0.39);
        }

        .btn-register:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.23);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 100px 5% 50px;
            background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
        }

        .hero-content {
            flex: 1;
            max-width: 600px;
            padding-right: 40px;
        }

        .hero-headline {
            font-size: 56px;
            line-height: 1.1;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 24px;
            letter-spacing: -1px;
        }

        .hero-headline span {
            color: var(--primary-color);
        }

        .hero-subtext {
            font-size: 18px;
            color: var(--text-light);
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .hero-cta {
            display: inline-block;
            padding: 16px 32px;
            background-color: var(--primary-color);
            color: var(--white);
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            font-size: 18px;
            box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.4);
        }

        .hero-cta:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(37, 99, 235, 0.5);
        }

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .hero-image img {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            animation: float 6s ease-in-out infinite;
        }

        /* User Profile Pill in Navbar */
        .nav-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-dark);
            padding: 6px 16px;
            background: #f3f4f6;
            border-radius: 50px;
            transition: all 0.2s;
        }
        .nav-profile:hover {
            background: #e5e7eb;
        }
        .nav-avatar {
            width: 32px;
            height: 32px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        /* Floating Animation */
        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        /* Responsive Design */
        @media (max-width: 968px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding-top: 120px;
            }

            .hero-content {
                padding-right: 0;
                margin-bottom: 60px;
            }

            .hero-headline {
                font-size: 42px;
            }

            .hero-image {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .navbar {
                padding: 15px 20px;
            }

            .logo {
                font-size: 20px;
            }

            .btn {
                padding: 8px 16px;
                font-size: 14px;
            }

            .hero-headline {
                font-size: 32px;
            }

            .hero-subtext {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="index.php" class="logo">
            <span>⚡</span> Quizzies
        </a>
        <div class="nav-buttons">
            <?php if ($isLoggedIn): ?>
                <a href="./dashboard/profile.php" class="nav-profile">
                    <div class="nav-avatar"><?= substr(strtoupper($_SESSION['name'] ?? 'U'), 0, 1) ?></div>
                    <span style="font-weight:500;"><?= htmlspecialchars($_SESSION['name'] ?? 'User') ?></span>
                </a>
                <a href="./login/logout.php" class="btn btn-login" style="font-size:14px; margin-left:8px;">Logout</a>
            <?php else: ?>
                <a href="./login/loginForm.php" class="btn btn-login">Login</a>
                <a href="./register/registerForm.php" class="btn btn-register">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <?php if ($isLoggedIn): ?>
                <h1 class="hero-headline">Welcome back, <span><?= htmlspecialchars($_SESSION['name'] ?? 'Coder') ?></span>!</h1>
                <p class="hero-subtext">Ready to continue your learning journey? Jump back into your dashboard and challenge yourself with new quizzes.</p>
                <a href="./dashboard/dashboard.php" class="hero-cta">Go to Dashboard</a>
            <?php else: ?>
                <h1 class="hero-headline">Learn Programming With <span>Interactive Quizzes</span></h1>
                <p class="hero-subtext">Master HTML, CSS, Java, and PHP through our level-based quiz system. Track your
                    progress and improve your skills daily.</p>
                <a href="./register/registerForm.php" class="hero-cta">Get Started</a>
            <?php endif; ?>
        </div>
        <div class="hero-image">
            <!-- Using a placeholder image that fits the theme -->
             <img src="./img/hero img.jpg"
                alt="Coding Quiz Platform">
        </div>
    </section>
</body>

</html>