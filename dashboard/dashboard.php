<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/loginForm.php");
    exit();
}

// Ensure name is available (for existing sessions)
if (!isset($_SESSION['name'])) {
    require_once "../config.php";
    $uid = $_SESSION['user_id'];
    $q = $conn->query("SELECT name FROM users WHERE id = $uid");
    if ($q && $row = $q->fetch_assoc()) {
        $_SESSION['name'] = $row['name'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Quizzies</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>
    <!--Navbar-->
    <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
    <nav class="navbar">
        <a href="../index.php" class="logo"><span>⚡</span>Quizzies</a>
        <div class="nav-menus">
            <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">Home</a>
            <a href="history.php" class="<?= $current_page == 'history.php' ? 'active' : '' ?>">History</a>
            <a href="progress.php" class="<?= $current_page == 'progress.php' ? 'active' : '' ?>">Progress</a>
            <a href="profile.php" class="<?= $current_page == 'profile.php' ? 'active' : '' ?>">Profile</a>
        </div>
        <div class="logout desktop-only">
            <a href="../login/logout.php" class="logoutbtn">Logout</a>
        </div>
    </nav>

    <main class="main">
        <div class="dashboard-header">
            <h1>Welcome, <?= htmlspecialchars($_SESSION['name'] ?? 'User') ?>! 👋</h1>
            <p>Select a topic to start your quiz journey.</p>
        </div>
        
        <div class="quiz-cards">
            <!-- HTML Card -->
            <div class="card html">
                <div class="card-icon">
                    <i>&lt;/&gt;</i>
                </div>
                <h2>HTML</h2>
                <p>Master the standard markup language for documents designed to be displayed in a web browser.</p>
                <a href="quiz.php?subject=HTML" class="start-btn">Start Quiz</a>
            </div>

            <!-- CSS Card -->
            <div class="card css">
                <div class="card-icon">
                    <i>#</i>
                </div>
                <h2>CSS</h2>
                <p>Learn how to style and layout web pages, including design, colors, and fonts.</p>
                <a href="quiz.php?subject=CSS" class="start-btn">Start Quiz</a>
            </div>

            <!-- Java Card -->
            <div class="card java">
                <div class="card-icon">
                    <i>☕</i>
                </div>
                <h2>Java</h2>
                <p>Dive into object-oriented programming and build robust, secure, and portable applications.</p>
                <a href="quiz.php?subject=Java" class="start-btn">Start Quiz</a>
            </div>

            <!-- PHP Card -->
            <div class="card php">
                <div class="card-icon">
                    <i>?</i>
                </div>
                <h2>PHP</h2>
                <p>Explore server-side scripting to create dynamic and interactive web pages.</p>
                <a href="quiz.php?subject=PHP" class="start-btn">Start Quiz</a>
            </div>
        </div>
    </main>

    <!-- Logout Modal -->
    <div class="modal-overlay" id="logoutModal">
        <div class="modal-box">
            <div class="modal-title">Confirm Logout</div>
            <p class="modal-text">Are you sure you want to log out?</p>
            <div class="modal-actions">
                <button class="modal-btn cancel" onclick="closeModal('logoutModal')">Cancel</button>
                <a href="../login/logout.php" class="modal-btn confirm-logout">Logout</a>
            </div>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.add('active');
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        // Attach event listener to logout button
        const logoutBtn = document.querySelector('.logoutbtn');
        if(logoutBtn) {
            logoutBtn.addEventListener('click', function(e) {
                e.preventDefault();
                openModal('logoutModal');
            });
        }
    </script>
</body>
</html>
