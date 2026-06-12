<?php
require_once "config.php";
checkAdminAuth();

$msg = '';
$err = '';
$count = 0;

if(isset($_POST['import'])) {
    // Check if file is uploaded
    if(isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == 0) {
        $fileName = $_FILES['csv_file']['name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        if($fileExt === 'csv') {
            $handle = fopen($_FILES['csv_file']['tmp_name'], "r");
            $subject = $_POST['subject']; // Apply selected subject to all
            
           
            
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Expected Format: Question, A, B, C, D, Answer, Difficulty
                if(count($data) >= 7) {
                    $question = trim($data[0]);
                    
                    // Skip empty rows or header row (if generic header text found)
                    if(empty($question) || strtolower($question) == 'question') continue;

                    $optA = trim($data[1]);
                    $optB = trim($data[2]);
                    $optC = trim($data[3]);
                    $optD = trim($data[4]);
                    $ans = strtoupper(trim($data[5])); // A,B,C,D
                    $diff = ucfirst(strtolower(trim($data[6]))); // Easy, Medium, Hard
                    
                    // Insert
                    $stmt = $conn->prepare("INSERT INTO quiz (subject, difficulty, question, optionA, optionB, optionC, optionD, answer) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssssssss", $subject, $diff, $question, $optA, $optB, $optC, $optD, $ans);
                    if($stmt->execute()) {
                        $count++;
                    }
                }
            }
            fclose($handle);
            $msg = "Successfully imported $count questions.";
        } else {
            $err = "Invalid file format. Please upload a .csv file.";
        }
    } else {
        $err = "Please select a file to upload.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bulk Upload Questions</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  <?php include "includes/sidebar.php"; ?>
  
  <section class="home-section">
      <nav style="display:flex; justify-content:space-between; align-items:center; background:#fff; height:60px; padding:0 20px;">
      <div class="sidebar-button" style="display:flex; align-items:center;">
        <i class='bx bx-arrow-back' style="cursor:pointer;" onclick="window.location.href='questions.php'"></i>
        <span class="dashboard" style="font-size: 20px; font-weight: 500; margin-left:10px;">Bulk Upload Questions</span>
      </div>
    </nav>

    <div class="home-content" style="padding: 20px; justify-content:center;">
        <div class="container" style="max-width:800px; margin:0 auto;">
            <div class="title" style="text-align:left;">Import Questions via CSV</div>
            
            <?php if($msg) echo "<div style='color:green; margin-bottom:10px; padding:10px; background:#e6fffa; border:1px solid #b2f5ea;'>$msg</div>"; ?>
            <?php if($err) echo "<div style='color:red; margin-bottom:10px; padding:10px; background:#fff5f5; border:1px solid #fed7d7;'>$err</div>"; ?>

            <div class="alert" style="background:#e7f3fe; border-left:6px solid #2196F3; padding:10px; margin-bottom:15px; font-size:14px;">
                <strong>CSV Format Guidelines:</strong><br>
                Your CSV file should have 7 columns in this order:<br>
                <code>Question, Option A, Option B, Option C, Option D, Correct Answer (A/B/C/D), Difficulty (Easy/Medium/Hard)</code><br>
                <br>
                <a href="#" onclick="downloadSample()" style="color:#2563eb; text-decoration:underline;">Download Sample CSV</a>
            </div>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="user-details" style="display:block;">
                    
                    <div class="input-box">
                        <label>Select Subject for this batch</label>
                        <select name="subject" required style="width:100%; height:45px; border-radius:5px; border:1px solid #ccc; padding-left:15px;">
                            <option value="HTML">HTML</option>
                            <option value="CSS">CSS</option>
                            <option value="Java">Java</option>
                            <option value="PHP">PHP</option>
                        </select>
                    </div>

                    <div class="input-box">
                        <label>Upload CSV File</label>
                        <input type="file" name="csv_file" accept=".csv" required style="padding-top:10px;">
                    </div>

                </div>
                
                <div class="button">
                    <input type="submit" name="import" value="Import Questions">
                </div>
            </form>
        </div>
    </div>
  </section>
  <script src="script.js"></script>
  <script>
    function downloadSample() {
        const csvContent = "data:text/csv;charset=utf-8," + 
            "What is HTML?,HyperText Markup Language,Home Tool Markup Language,Hyperlinks and Text Markup Language,None,A,Easy\n" +
            "What is 2+2?,3,4,5,6,B,Easy";
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "sample_questions.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
  </script>
</body>
</html>
