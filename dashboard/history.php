<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/loginForm.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History - Quizzies</title>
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
    
    <div class="main">
        <div class="dashboard-header">
            <h1>Quiz History</h1>
            <p>Your past quiz results will appear here.</p>
        </div>

        <!-- Filter Section -->
        <div style="margin-bottom: 24px; display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <label style="font-weight:600; color:var(--text-dark);">Filter by Subject:</label>
            <select id="subjectFilter" onchange="filterHistory()" style="padding:8px 16px; border-radius:8px; border:1px solid #e5e7eb; outline:none;">
                <option value="all">All Subjects</option>
                <option value="HTML">HTML</option>
                <option value="CSS">CSS</option>
                <option value="Java">Java</option>
                <option value="PHP">PHP</option>
            </select>
        </div>
        
        <div class="card history-card-container" style="width:100%; padding:0;">
            <?php
            require_once "../config.php";
            $uid = $_SESSION['user_id'];
            $sql = "SELECT * FROM quiz_results WHERE user_id = $uid ORDER BY date_taken DESC";
            $result = $conn->query($sql);
            
            if($result && $result->num_rows > 0):
            ?>
            <!-- Desktop Table -->
            <div class="table-responsive">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Subject</th>
                            <th>Score</th>
                            <th>Avg Difficulty</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="historyBody">
                        <?php while($row = $result->fetch_assoc()): 
                            $accuracy = ($row['total_questions'] > 0) ? round(($row['score'] / $row['total_questions']) * 100) : 0;
                            
                            if ($accuracy >= 90) {
                                $statusText = 'Outstanding 🌟';
                                $statusColor = '#dcfce7'; // Green
                                $textColor = '#166534';
                            } elseif ($accuracy >= 75) {
                                $statusText = 'Excellent';
                                $statusColor = '#d1fae5'; // Teal-ish
                                $textColor = '#0f766e';
                            } elseif ($accuracy >= 60) {
                                $statusText = 'Good Job';
                                $statusColor = '#dbeafe'; // Blue
                                $textColor = '#1e40af';
                            } elseif ($accuracy >= 40) {
                                $statusText = 'Average';
                                $statusColor = '#fef9c3'; // Yellow
                                $textColor = '#854d0e';
                            } else {
                                $statusText = 'Needs Work';
                                $statusColor = '#fee2e2'; // Red
                                $textColor = '#991b1b';
                            }

                            $diff = $row['avg_difficulty'] ?? 'Easy';
                        ?>
                        <tr class="history-row" data-subject="<?= htmlspecialchars($row['subject']) ?>">
                            <td class="date-col"><?= date('M d, Y h:i A', strtotime($row['date_taken'])) ?></td>
                            <td>
                                <span class="badge badge-subject"><?= htmlspecialchars($row['subject']) ?></span>
                            </td>
                            <td style="font-weight:600;"><?= $row['score'] ?> / <?= $row['total_questions'] ?></td>
                            <td><?= $diff ?></td>
                            <td>
                                <span class="badge" style="background:<?= $statusColor ?>; color:<?= $textColor ?>;">
                                    <?= $statusText ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <?php else: ?>
                <div style="text-align:center; padding:40px; color:var(--text-light);">
                    <p>No quiz history found. <a href="dashboard.php" style="color:var(--primary-color); text-decoration:none; font-weight:600;">Start a Quiz</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Styles for Responsive History -->
    <style>
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        .history-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .history-table th {
            padding: 15px;
            color: var(--text-light);
            border-bottom: 2px solid #f3f4f6;
            white-space: nowrap;
        }
        .history-table td {
            padding: 15px;
            border-bottom: 1px solid #f9fafb;
        }
        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-subject {
            background: #eff6ff; 
            color: var(--primary-color); 
            text-transform: uppercase;
        }

        /* Mobile Card View */
        @media (max-width: 600px) {
            .history-table thead {
                display: none;
            }
            .history-table tbody, .history-table tr, .history-table td {
                display: block;
                width: 100%;
            }
            .history-table tr {
                margin-bottom: 15px;
                background: #fff;
                border: 1px solid #f3f4f6;
                border-radius: 12px;
                padding: 15px;
            }
            .history-table td {
                padding: 8px 0;
                border: none;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .history-table td::before {
                content: attr(data-label); /* Not used here but good practice */
                font-weight: 600;
                color: var(--text-light);
            }
            /* Custom labels for mobile */
            .date-col { font-size: 0.9em; color: var(--text-light); margin-bottom: 8px;}
        }
    </style>

    <script>
        function filterHistory() {
            const filter = document.getElementById('subjectFilter').value;
            const rows = document.querySelectorAll('.history-row');
            
            rows.forEach(row => {
                const subject = row.getAttribute('data-subject');
                if (filter === 'all' || subject === filter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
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
