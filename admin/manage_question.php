<?php
require_once "config.php";
checkAdminAuth();

$id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
$questionData = [
    'subject' => '', 'difficulty' => 'Easy', 'question' => '',
    'optionA' => '', 'optionB' => '', 'optionC' => '', 'optionD' => '', 'answer' => 'A'
];

if($id > 0){
    $q = $conn->query("SELECT * FROM quiz WHERE id=$id");
    if($q->num_rows > 0){
        $questionData = $q->fetch_assoc();
    }
}

$msg = '';
if(isset($_POST['save'])){
    $subject = $_POST['subject'];
    $difficulty = $_POST['difficulty'];
    $question = $_POST['question'];
    $optionA = $_POST['optionA'];
    $optionB = $_POST['optionB'];
    $optionC = $_POST['optionC'];
    $optionD = $_POST['optionD'];
    $answer = $_POST['answer'];

    if($id > 0){
        // Update
        $stmt = $conn->prepare("UPDATE quiz SET subject=?, difficulty=?, question=?, optionA=?, optionB=?, optionC=?, optionD=?, answer=? WHERE id=?");
        $stmt->bind_param("ssssssssi", $subject, $difficulty, $question, $optionA, $optionB, $optionC, $optionD, $answer, $id);
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO quiz (subject, difficulty, question, optionA, optionB, optionC, optionD, answer) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $subject, $difficulty, $question, $optionA, $optionB, $optionC, $optionD, $answer);
    }

    if($stmt->execute()){
         header("Location: questions.php?msg=saved");
         exit();
    } else {
        $msg = "Error saving question: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $id > 0 ? 'Edit' : 'Add'; ?> Question</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  <?php include "includes/sidebar.php"; ?>
  
  <section class="home-section">
      <nav style="display:flex; justify-content:space-between; align-items:center; background:#fff; height:60px; padding:0 20px;">
      <div class="sidebar-button" style="display:flex; align-items:center;">
        <i class='bx bx-arrow-back' style="cursor:pointer;" onclick="window.history.back()"></i>
        <span class="dashboard" style="font-size: 20px; font-weight: 500; margin-left:10px;"><?php echo $id > 0 ? 'Edit' : 'Add New'; ?> Question</span>
      </div>
    </nav>

    <div class="home-content" style="padding: 20px; justify-content:center;">
        <div class="container" style="max-width:800px; margin:0 auto;">
            <div class="title" style="text-align:left;"><?php echo $id > 0 ? 'Update' : 'Create'; ?> Question Details</div>
            
            <?php if($msg) echo "<p style='color:red'>$msg</p>"; ?>

            <form action="" method="POST">
                <div class="user-details" style="display:block;">
                    
                    <div style="display:flex; gap:20px;">
                        <div class="input-box" style="width:50%;">
                            <label>Subject</label>
                            <select name="subject" required style="width:100%; height:45px; border-radius:5px; border:1px solid #ccc; padding-left:15px;">
                                <option value="HTML" <?php echo $questionData['subject']=='HTML'?'selected':''; ?>>HTML</option>
                                <option value="CSS" <?php echo $questionData['subject']=='CSS'?'selected':''; ?>>CSS</option>
                                <option value="Java" <?php echo $questionData['subject']=='Java'?'selected':''; ?>>Java</option>
                                <option value="PHP" <?php echo $questionData['subject']=='PHP'?'selected':''; ?>>PHP</option>
                            </select>
                        </div>
                        <div class="input-box" style="width:50%;">
                            <label>Difficulty</label>
                            <select name="difficulty" required style="width:100%; height:45px; border-radius:5px; border:1px solid #ccc; padding-left:15px;">
                                <option value="Easy" <?php echo $questionData['difficulty']=='Easy'?'selected':''; ?>>Easy</option>
                                <option value="Medium" <?php echo $questionData['difficulty']=='Medium'?'selected':''; ?>>Medium</option>
                                <option value="Hard" <?php echo $questionData['difficulty']=='Hard'?'selected':''; ?>>Hard</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-box">
                        <label>Question Text</label>
                        <textarea name="question" required style="width:100%; height:100px; padding:10px; border-radius:5px; border:1px solid #ccc;"><?php echo htmlspecialchars($questionData['question']); ?></textarea>
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                        <div class="input-box"><label>Option A</label><input type="text" name="optionA" value="<?php echo htmlspecialchars($questionData['optionA']); ?>" required></div>
                        <div class="input-box"><label>Option B</label><input type="text" name="optionB" value="<?php echo htmlspecialchars($questionData['optionB']); ?>" required></div>
                        <div class="input-box"><label>Option C</label><input type="text" name="optionC" value="<?php echo htmlspecialchars($questionData['optionC']); ?>" required></div>
                        <div class="input-box"><label>Option D</label><input type="text" name="optionD" value="<?php echo htmlspecialchars($questionData['optionD']); ?>" required></div>
                    </div>

                    <div class="input-box">
                        <label>Correct Answer</label>
                        <select name="answer" required style="width:100%; height:45px; border:1px solid #ccc;">
                            <option value="A" <?php echo $questionData['answer']=='A'?'selected':''; ?>>Option A</option>
                            <option value="B" <?php echo $questionData['answer']=='B'?'selected':''; ?>>Option B</option>
                            <option value="C" <?php echo $questionData['answer']=='C'?'selected':''; ?>>Option C</option>
                            <option value="D" <?php echo $questionData['answer']=='D'?'selected':''; ?>>Option D</option>
                        </select>
                    </div>

                </div>
                
                <div class="button">
                    <input type="submit" name="save" value="<?php echo $id > 0 ? 'Update Question' : 'Add Question'; ?>">
                </div>
            </form>
        </div>
    </div>
  </section>
  <script src="script.js"></script>
</body>
</html>
