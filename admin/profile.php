<?php
require_once "config.php";
checkAdminAuth();

$admin_id = $_SESSION['admin_id'];
$admin = $conn->query("SELECT * FROM users WHERE id=$admin_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Profile</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  <?php include "includes/sidebar.php"; ?>
  
  <section class="home-section">
      <nav style="display:flex; justify-content:space-between; align-items:center; background:#fff; height:60px; padding:0 20px;">
      <div class="sidebar-button" style="display:flex; align-items:center;">
        <i class='bx bx-menu sidebarBtn'></i>
        <span class="dashboard" style="font-size: 20px; font-weight: 500; margin-left:10px;">My Profile</span>
      </div>
    </nav>

    <div class="home-content" style="padding: 20px; justify-content:center;">
        <div class="container" style="max-width:600px; margin:0 auto;">
            <div class="title" style="text-align:center;">Admin Details</div>
            
            <div class="user-details" style="display:block; text-align:center;">
                <div style="margin-bottom:20px;">
                    <i class='bx bxs-user-circle' style="font-size: 100px; color:#ccc;"></i>
                </div>
                
                <div class="input-box" style="margin-bottom:10px;">
                    <label style="font-weight:bold;">Name</label>
                    <div style="padding:10px; border-bottom:1px solid #ddd;"><?php echo htmlspecialchars($admin['name']); ?></div>
                </div>

                <div class="input-box" style="margin-bottom:10px;">
                    <label style="font-weight:bold;">Email</label>
                    <div style="padding:10px; border-bottom:1px solid #ddd;"><?php echo htmlspecialchars($admin['email']); ?></div>
                </div>

                <div class="input-box" style="margin-bottom:10px;">
                    <label style="font-weight:bold;">Role</label>
                    <div style="padding:10px; border-bottom:1px solid #ddd; color:blue; font-weight:bold;"><?php echo ucfirst($admin['role']); ?></div>
                </div>

                <div class="input-box" style="margin-bottom:10px;">
                    <label style="font-weight:bold;">Member Since</label>
                    <div style="padding:10px; border-bottom:1px solid #ddd;"><?php echo $admin['created_at']; ?></div>
                </div>

            </div>
        </div>
    </div>
  </section>
  <script src="script.js"></script>
</body>
</html>
