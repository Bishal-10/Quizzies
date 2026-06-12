<?php
require_once "config.php";
checkAdminAuth();

// Fetch Statistics
$totalUsers = $conn->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetch_row()[0];
// $totalQuestions = $conn->query("SELECT COUNT(*) FROM questions")->fetch_row()[0]; 

// Total Quizzes Taken
$totalQuizzes = 0;
$check_qr = $conn->query("SHOW TABLES LIKE 'quiz_results'");
if($check_qr->num_rows > 0) {
    $totalQuizzes = $conn->query("SELECT COUNT(*) FROM quiz_results")->fetch_row()[0];
}

// Questions by Subject
$subjects = ['HTML', 'CSS', 'Java', 'PHP'];
$subjectCounts = [];
foreach($subjects as $sub){
    $stmt = $conn->prepare("SELECT COUNT(*) FROM quiz WHERE subject = ?");
    $stmt->bind_param("s", $sub);
    $stmt->execute();
    $subjectCounts[$sub] = $stmt->get_result()->fetch_row()[0];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  <?php include "includes/sidebar.php"; ?>
  
  <section class="home-section">
      <!-- Navbar/Header inside home section -->
    <nav style="display:flex; justify-content:space-between; align-items:center; background:#fff; height:60px; padding:0 20px;">
      <div class="sidebar-button" style="display:flex; align-items:center;">
        <i class='bx bx-menu sidebarBtn'></i>
        <span class="dashboard" style="font-size: 20px; font-weight: 500; margin-left:10px;">Dashboard</span>
      </div>
      
      <div class="profile-details" style="display:flex; align-items:center;">
        <span class="admin_name" style="font-size:15px; font-weight:500; margin-right:10px;"><?php echo $_SESSION['admin_name']; ?></span>
        <!-- <img src="images/profile.jpg" alt=""> -->
      </div>
    </nav>

    <div class="home-content" style="padding: 20px;">
      <!-- Top Stats -->
      <div class="overview-boxes">
        <div class="box">
          <div class="right-side">
            <div class="box-topic">Total Users</div>
            <div class="number"><?php echo $totalUsers; ?></div>
            <div class="indicator">
              <span class="text">Registered Candidates</span>
            </div>
          </div>
          <i class='bx bx-user '></i>
        </div>
        
        <div class="box">
          <div class="right-side">
            <div class="box-topic">Quizzes Taken</div>
            <div class="number"><?php echo $totalQuizzes; ?></div>
            <div class="indicator">
              <span class="text">Total Attempts</span>
            </div>
          </div>
          <i class='bx bxs-graduation cart two' style="color:#2bd47d; background:#c0f2d8;"></i>
        </div>
      </div>

      <!-- Question Stats By Subject -->
      <h3 style="margin-bottom:20px; color:var(--text-dark);">Questions Repository</h3>
      <div class="overview-boxes">
        <?php 
          $icons = [
            'HTML' => 'bx bxl-html5',
            'CSS' => 'bx bxl-css3',
            'Java' => 'bx bxl-java',
            'PHP' => 'bx bxl-php'
          ];
          $colors = [
            'HTML' => ['#e11d48', '#fff1f2'],
            'CSS' => ['#2563eb', '#eff6ff'],
            'Java' => ['#ea580c', '#fff7ed'],
            'PHP' => ['#7c3aed', '#f5f3ff']
          ];
        ?>
        <?php foreach($subjects as $sub): ?>
        <div class="box">
          <div class="right-side">
            <div class="box-topic"><?php echo $sub; ?> Questions</div>
            <div class="number"><?php echo $subjectCounts[$sub]; ?></div>
          </div>
          <i class='<?php echo $icons[$sub] ?? 'bx bx-question-mark'; ?>' 
             style="color:<?php echo $colors[$sub][0]; ?>; background:<?php echo $colors[$sub][1]; ?>;"></i>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <script src="script.js"></script>
</body>
</html>
