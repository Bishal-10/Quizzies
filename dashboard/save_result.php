<?php
session_start();
require_once "../config.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Read JSON input
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit();
}

$user_id = $_SESSION['user_id'];
$subject = $data['subject'];
$score = $data['score'];
$total_questions = $data['total_questions'];

$avg_difficulty = $data['avg_difficulty'] ?? 'Easy';

// Insert into DB
$stmt = $conn->prepare("INSERT INTO quiz_results (user_id, subject, score, total_questions, avg_difficulty) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isiis", $user_id, $subject, $score, $total_questions, $avg_difficulty);

if ($stmt->execute()) {
    // Save detailed stats to session for result.php to display (avoiding complex DB query immediately after)
    $_SESSION['last_quiz_result'] = [
        'score' => $score,
        'total_questions' => $total_questions,
        'subject' => $subject,
        'accuracy' => $data['accuracy'],
        'accuracy' => $data['accuracy'],
        'time_taken' => $data['time_taken'],
        'attempted' => $data['attempted'] ?? 0,
        'highest_difficulty' => $data['highest_difficulty'],
        'avg_difficulty' => $data['avg_difficulty']
    ];
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
?>
