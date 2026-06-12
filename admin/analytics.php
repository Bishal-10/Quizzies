<?php
require_once "config.php";
checkAdminAuth();

// Fetch Data for charts/stats
$avgScoreSub = $conn->query("SELECT subject, AVG(score) as avg_score, COUNT(*) as count FROM quiz_results GROUP BY subject");

$topUsers = $conn->query("SELECT u.name, SUM(q.score) as total_score, COUNT(q.id) as games_played 
                          FROM quiz_results q 
                          JOIN users u ON q.user_id = u.id 
                          GROUP BY q.user_id 
                          ORDER BY total_score DESC LIMIT 5");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Analytics</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <?php include "includes/sidebar.php"; ?>
  
  <section class="home-section">
      <nav style="display:flex; justify-content:space-between; align-items:center; background:#fff; height:60px; padding:0 20px;">
      <div class="sidebar-button" style="display:flex; align-items:center;">
        <i class='bx bx-menu sidebarBtn'></i>
        <span class="dashboard" style="font-size: 20px; font-weight: 500; margin-left:10px;">Analytics</span>
      </div>
    </nav>

    <div class="home-content" style="padding: 20px;">
        
        <div style="display:flex; gap:20px; flex-wrap:wrap;">
            
            <!-- Subject Performance Chart -->
            <div style="flex:1; min-width:300px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 5px 10px rgba(0,0,0,0.1);">
                <h3 style="margin-bottom:15px;">Average Score per Subject</h3>
                <canvas id="subjectChart"></canvas>
            </div>

            <!-- Top Users Table -->
            <div style="flex:1; min-width:300px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 5px 10px rgba(0,0,0,0.1);">
                <h3 style="margin-bottom:15px;">Top Performing Users</h3>
                <table class="admin-table">
                    <tr>
                        <th>Name</th>
                        <th>Games</th>
                        <th>Total Score</th>
                    </tr>
                    <?php while($user = $topUsers->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo $user['games_played']; ?></td>
                        <td style="font-weight:bold; color:#2bd47d;"><?php echo $user['total_score']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>

        </div>

    </div>
  </section>
  <script src="script.js"></script>
  
  <script>
    // Prepare Data
    <?php 
        $labels = [];
        $data = [];
        while($row = $avgScoreSub->fetch_assoc()){
            $labels[] = $row['subject'];
            $data[] = round($row['avg_score'], 1);
        }
    ?>
    const ctx = document.getElementById('subjectChart').getContext('2d');
    const subjectChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Average Score',
                data: <?php echo json_encode($data); ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
  </script>
</body>
</html>
