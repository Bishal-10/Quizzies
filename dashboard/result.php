<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['last_quiz_result'])) {
    header("Location: dashboard.php");
    exit();
}

$res = $_SESSION['last_quiz_result'];
$accuracy = $res['accuracy'];
$highest = $res['highest_difficulty'];
$score = $res['score'];
$total = $res['total_questions'];

// Determine Performance Label & Badge
$badge = "Beginner";
$badgeColor = "#9ca3af"; // gray
$icon = "😐";

if ($accuracy < 40) {
    $badge = "Beginner";
    $badgeColor = "#9ca3af";
    $icon = "😐";
} elseif ($accuracy >= 40 && $accuracy < 60) {
    $badge = "Improving";
    $badgeColor = "#3b82f6"; // blue
    $icon = "🙂";
} elseif ($accuracy >= 60 && $accuracy < 80) {
    $badge = "Skilled";
    $badgeColor = "#8b5cf6"; // purple
    $icon = "🚀";
} elseif ($accuracy >= 80) {
    if ($highest === 'Hard') {
        $badge = "Advanced";
        $badgeColor = "#ea580c"; // orange
        $icon = "🔥";
        
        if ($accuracy >= 90) {
             $badge = "Expert 🏆";
             $badgeColor = "#e11d48"; // red/pink
             $icon = "👑";
        }
    } else {
        $badge = "Skilled"; // High accuracy but didn't reach hard (maybe stayed on medium due to cautious coding?)
        $badgeColor = "#8b5cf6";
        $icon = "🚀";
    }
}

// Smart Feedback
$feedback = "";
if ($accuracy < 50) {
    $feedback = "Don't give up! Review the basics and try again.";
} elseif ($highest === 'Medium' && $accuracy > 70) {
    $feedback = "Great consistency on medium questions! Try to push for Hard next time.";
} elseif ($highest === 'Hard' && $accuracy > 80) {
    $feedback = "Outstanding performance! You tackled Hard questions with ease.";
} else {
    $feedback = "Good job! You're making solid progress. Keep practicing to reach the next level.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results - Quizzies</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
    <style>
        .result-container {
            max-width: 600px;
            margin: 40px auto;
            text-align: center;
            padding: 0 20px;
        }
        .result-card {
            background: var(--white);
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--shadow);
            border: 1px solid #f3f4f6;
        }
        .score-circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #eff6ff;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 800;
            margin: 0 auto 24px;
            border: 4px solid var(--primary-color);
        }
        .badge-pill {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 50px;
            color: white;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 24px;
            background-color: <?= $badgeColor ?>;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            text-align: left;
        }
        .stat-box {
            background: #f9fafb;
            padding: 16px;
            border-radius: 12px;
        }
        .stat-label {
            font-size: 13px;
            color: var(--text-light);
            margin-bottom: 4px;
        }
        .stat-val {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-dark);
        }
        .feedback-text {
            color: var(--text-dark);
            font-size: 16px;
            line-height: 1.5;
            margin-bottom: 32px;
            font-weight: 500;
        }
        .action-btns {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .btn {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s;
        }
        .btn-primary {
            background: var(--primary-color);
            color: white;
        }
        .btn-outline {
            background: transparent;
            border: 1px solid #d1d5db;
            color: var(--text-dark);
        }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-outline:hover { background: #f3f4f6; }
    </style>
</head>
<body>
    <div class="result-container">
        <div class="result-card">
            <h1>Result Summary</h1>
            <div style="margin-bottom: 20px;"></div>
            
            <div class="badge-pill">
                <?= $badge ?> <?= $icon ?>
            </div>

            <div class="score-circle">
                <?= $score ?> / <?= $total ?>
            </div>

            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-label">Accuracy</div>
                    <div class="stat-val"><?= $accuracy ?>%</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Questions Attempted</div>
                    <div class="stat-val"><?= $res['attempted'] ?> / <?= $total ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Highest Difficulty</div>
                    <div class="stat-val"><?= $highest ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Avg Difficulty</div>
                    <div class="stat-val"><?= $res['avg_difficulty'] ?></div>
                </div>
            </div>

            <p class="feedback-text">"<?= $feedback ?>"</p>

            <div class="action-btns">
                <a href="quiz.php?subject=<?= $res['subject'] ?>" class="btn btn-primary">🔄 Retry Quiz</a>
                <a href="dashboard.php" class="btn btn-outline">🏠 Back to Dashboard</a>
            </div>
        </div>
    </div>

    <script>
        // Any result page scripts
    </script>
</body>
</html>
