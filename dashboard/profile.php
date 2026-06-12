<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/loginForm.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$stmt = $conn->prepare("SELECT name, email, phone, CAST(id as CHAR) as username FROM users WHERE id = ?"); // Using ID as username if no username column


$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();


$joined_date = "N/A";
$check_col = $conn->query("SHOW COLUMNS FROM users LIKE 'created_at'");
if($check_col->num_rows > 0){
    $stmt_date = $conn->prepare("SELECT created_at FROM users WHERE id = ?");
    $stmt_date->bind_param("i", $user_id);
    $stmt_date->execute();
    $d_res = $stmt_date->get_result();
    $d_row = $d_res->fetch_assoc();
    $joined_date = date("M d, Y", strtotime($d_row['created_at']));
} else {
    // Check for reg_date
    $check_col = $conn->query("SHOW COLUMNS FROM users LIKE 'reg_date'");
    if($check_col->num_rows > 0){
        $stmt_date = $conn->prepare("SELECT reg_date FROM users WHERE id = ?");
        $stmt_date->bind_param("i", $user_id);
        $stmt_date->execute();
        $d_res = $stmt_date->get_result();
        $d_row = $d_res->fetch_assoc();
        $joined_date = date("M d, Y", strtotime($d_row['reg_date']));
    }
}

// Fetch total quizzes taken for profile summary
$stmt_q = $conn->prepare("SELECT COUNT(*) as total FROM quiz_results WHERE user_id = ?");
$stmt_q->bind_param("i", $user_id);
$stmt_q->execute();
$res_q = $stmt_q->get_result();
$total_quizzes = $res_q->fetch_assoc()['total'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Quizzies</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
    <style>
        .profile-container {
            background: var(--white);
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid #f3f4f6;
            padding: 40px;
            max-width: 600px;
            margin: 0 auto;
        }
        .profile-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            background-color: #eff6ff; /* primary light */
            color: var(--primary-color);
            font-size: 40px;
            font-weight: 700;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }
        .profile-name {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 4px;
        }
        .profile-email {
            color: var(--text-light);
            font-size: 16px;
        }
        
        .info-group {
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .info-group:last-of-type {
            border-bottom: none;
            margin-bottom: 40px;
        }
        .info-label {
            font-weight: 500;
            color: var(--text-light);
        }
        .info-value {
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .delete-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #fee2e2;
            color: #ef4444;
            text-align: center;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid #fecaca;
            transition: all 0.2s;
            cursor: pointer;
        }
        .delete-btn:hover {
            background-color: #fecaca;
        }
    </style>
</head>
<body>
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
        <div class="dashboard-header" style="text-align: center;">
            <h1>My Profile</h1>
            <p>Manage your account settings</p>
        </div>

        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-avatar">
                   <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <div class="profile-name"><?= htmlspecialchars($user['name']) ?></div>
                <div class="profile-email"><?= htmlspecialchars($user['email']) ?></div>
            </div>

            <div class="profile-details">
                <div class="info-group">
                    <span class="info-label">Full Name</span>
                    <span class="info-value"><?= htmlspecialchars($user['name']) ?></span>
                </div>
                <div class="info-group">
                    <span class="info-label">Phone</span>
                    <span class="info-value"><?= htmlspecialchars($user['phone']) ?></span>
                </div>
                <div class="info-group">
                    <span class="info-label">Joined Date</span>
                    <span class="info-value"><?= $joined_date ?></span>
                </div>
                <div class="info-group">
                    <span class="info-label">Total Quizzes</span>
                    <span class="info-value"><?= $total_quizzes ?></span>
                </div>
            </div>

            <form action="delete_account.php" method="POST" id="deleteForm">
                <button type="button" class="delete-btn" onclick="openModal('deleteModal')">Delete Account</button>
                <input type="hidden" name="delete_account" value="1">
            </form>
        </div>
    </main>

    <!-- Delete Account Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-box">
            <div class="modal-title" style="color:#ef4444;">Delete Account</div>
            <p class="modal-text">Are you sure you want to delete your account?<br>This action cannot be undone and your progress will be lost.</p>
            <div class="modal-actions">
                <button class="modal-btn cancel" onclick="closeModal('deleteModal')">Cancel</button>
                <button class="modal-btn confirm-delete" onclick="submitDelete()">Yes, Delete</button>
            </div>
        </div>
    </div>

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
        function submitDelete() {
            document.getElementById('deleteForm').submit();
        }

        // Attach event listeners
        document.querySelector('.logoutbtn').addEventListener('click', function(e) {
            e.preventDefault();
            openModal('logoutModal');
        });
    </script>
</body>
</html>
