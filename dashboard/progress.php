<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/loginForm.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch overall stats
$total_quizzes = 0;
$total_score = 0;
$total_questions = 0;
$accuracy = 0;

$stmt = $conn->prepare("SELECT COUNT(*) as total_quizzes, SUM(score) as total_score, SUM(total_questions) as total_questions FROM quiz_results WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row['total_quizzes'] > 0) {
    $total_quizzes = $row['total_quizzes'];
    $total_score = $row['total_score'];
    $total_questions = $row['total_questions'];
    $accuracy = round(($total_score / $total_questions) * 100, 1);
}

// Fetch subject-wise stats
$subjects = ['HTML', 'CSS', 'Java', 'PHP'];
$subject_stats = [];
$strongest_subject = 'N/A';
$highest_acc = -1;

foreach ($subjects as $subject) {
    $stmt = $conn->prepare("SELECT COUNT(*) as count, SUM(score) as score, SUM(total_questions) as questions FROM quiz_results WHERE user_id = ? AND subject = ?");
    $stmt->bind_param("is", $user_id, $subject);
    $stmt->execute();
    $res = $stmt->get_result();
    $data = $res->fetch_assoc();
    
    $subj_accuracy = 0;
    if ($data['count'] > 0) {
        $subj_accuracy = round(($data['score'] / $data['questions']) * 100, 1);
    }
    
    if ($subj_accuracy > $highest_acc && $data['count'] > 0) {
        $highest_acc = $subj_accuracy;
        $strongest_subject = $subject;
    }
    
    $subject_stats[$subject] = [
        'count' => $data['count'] ?? 0,
        'accuracy' => $subj_accuracy
    ];
}

// Fetch Trend Data (Last 10 Quizzes)
$trend_scores = [];
$trend_dates = [];

// Ensure we select date_taken, not created_at
$stmt = $conn->prepare("SELECT score, total_questions, date_taken FROM quiz_results WHERE user_id = ? ORDER BY date_taken DESC LIMIT 10");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$trend_res = $stmt->get_result();

while ($r = $trend_res->fetch_assoc()) {
    $pct = ($r['total_questions'] > 0) ? round(($r['score'] / $r['total_questions']) * 100) : 0;
    
    $trend_scores[] = $pct;
    $trend_dates[] = date('M d', strtotime($r['date_taken']));
}

$trend_scores = array_reverse($trend_scores);
$trend_dates = array_reverse($trend_dates);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress - Quizzies</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: var(--white);
            padding: 24px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid #f3f4f6;
            text-align: center;
        }
        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        .stat-label {
            color: var(--text-light);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .charts-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }
        .chart-box {
            background: var(--white);
            padding: 24px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid #f3f4f6;
        }
        .chart-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text-dark);
        }
        @media (max-width: 768px) {
            .charts-container {
                grid-template-columns: 1fr;
            }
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
        <div class="dashboard-header">
            <h1>Your Analytics</h1>
            <p>Deep dive into your learning statistics.</p>
        </div>

        <!-- Top Stats Row -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= $total_quizzes ?></div>
                <div class="stat-label">Quizzes Taken</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $total_questions ?></div>
                <div class="stat-label">Questions Answered</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $accuracy ?>%</div>
                <div class="stat-label">Avg. Accuracy</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= htmlspecialchars($strongest_subject) ?></div>
                <div class="stat-label">Strongest Subject</div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="charts-container">
            <!-- Subject Performance Bar Chart -->
            <div class="chart-box">
                <div class="chart-title">Strengths by Subject</div>
                <canvas id="subjectChart"></canvas>
            </div>
            
            <!-- Recent Trend Line Chart -->
            <div class="chart-box">
                <div class="chart-title">Last 10 Quizzes Trend</div>
                <canvas id="trendChart"></canvas>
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
        // Data passed from PHP
        const subjectsLabels = <?= json_encode(array_keys($subject_stats)) ?>;
        const subjectsAccuracy = <?= json_encode(array_column($subject_stats, 'accuracy')) ?>;
        
        const trendLabels = <?= json_encode($trend_dates) ?>;
        const trendData = <?= json_encode($trend_scores) ?>;

        // 1. Subject Bar Chart
        const ctxSubject = document.getElementById('subjectChart').getContext('2d');
        new Chart(ctxSubject, {
            type: 'bar',
            data: {
                labels: subjectsLabels,
                datasets: [{
                    label: 'Accuracy (%)',
                    data: subjectsAccuracy,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)', // HTML - Red
                        'rgba(54, 162, 235, 0.7)', // CSS - Blue
                        'rgba(255, 159, 64, 0.7)', // Java - Orange
                        'rgba(153, 102, 255, 0.7)' // PHP - Purple
                    ],
                    borderRadius: 8,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, max: 100 }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });

        // 2. Trend Line Chart
        const ctxTrend = document.getElementById('trendChart').getContext('2d');
        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [{
                    label: 'Score (%)',
                    data: trendData,
                    borderColor: '#10b981', // Emerald
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 2,
                    tension: 0.4, // Smooth curve
                    fill: true,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#10b981',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, max: 100 }
                }
            }
        });

        // Modal Logic
        function openModal(id) { document.getElementById(id).classList.add('active'); }
        function closeModal(id) { document.getElementById(id).classList.remove('active'); }
        const logoutBtn = document.querySelector('.logoutbtn');
        if(logoutBtn) { logoutBtn.addEventListener('click', function(e) { e.preventDefault(); openModal('logoutModal'); }); }
    </script>
</body>
</html>
