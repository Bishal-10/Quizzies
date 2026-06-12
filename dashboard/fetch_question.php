<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../config.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// Inputs
$subject = $_GET['subject'] ?? 'HTML';
$difficulty = $_GET['difficulty'] ?? 'Easy'; // Default to Easy
$exclude_raw = $_GET['exclude'] ?? '';

// Sanitize
$subject = $conn->real_escape_string($subject);
$difficulty = $conn->real_escape_string($difficulty);

// Process Exclude IDs
$exclude_ids = [];
if (!empty($exclude_raw)) {
    $temp_ids = explode(',', $exclude_raw);
    foreach($temp_ids as $id) {
        $val = intval(trim($id));
        if($val > 0) {
            $exclude_ids[] = $val;
        }
    }
}

// Build exclusion clause
$exclude_sql = "";
if (!empty($exclude_ids)) {
    $exclude_sql = "AND id NOT IN (" . implode(',', $exclude_ids) . ")";
}

/*
  IMPORTANT:
  - Difficulty IS now used in the filter
*/
$sql = "
    SELECT id, question, optionA, optionB, optionC, optionD, answer, difficulty
    FROM quiz
    WHERE subject = '$subject'
    AND difficulty = '$difficulty'
    $exclude_sql
    ORDER BY RAND()
    LIMIT 1
";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {

    $row = $result->fetch_assoc();

    // Prepare options array
    $options = [
        ['key' => 'A', 'text' => $row['optionA']],
        ['key' => 'B', 'text' => $row['optionB']],
        ['key' => 'C', 'text' => $row['optionC']],
        ['key' => 'D', 'text' => $row['optionD']]
    ];

    // Shuffle options
    shuffle($options);

    // Find new answer key after shuffle
    $correctAnswerText = $row['option' . $row['answer']];
    $newAnswerKey = null;

    foreach ($options as $index => $opt) {
        if ($opt['text'] === $correctAnswerText) {
            $newAnswerKey = chr(65 + $index); // A, B, C, D
            break;
        }
    }

    echo json_encode([
        'success' => true,
        'question' => [
            'id' => (int)$row['id'],
            'question' => $row['question'],
            'difficulty' => $row['difficulty'],
            'options' => [
                'A' => $options[0]['text'],
                'B' => $options[1]['text'],
                'C' => $options[2]['text'],
                'D' => $options[3]['text'],
            ],
            'answer' => $newAnswerKey // Correct option AFTER shuffle
        ]
    ]);

} else {
    echo json_encode([
        'success' => false,
        'message' => 'No more questions available'
    ]);
}
