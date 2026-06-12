<?php
require_once "config.php";
checkAdminAuth();

// Actions
if(isset($_GET['disable'])) {
    $id = intval($_GET['disable']);
    $conn->query("UPDATE users SET status='disabled' WHERE id=$id AND role!='admin'");
    header("Location: users.php?msg=disabled");
    exit();
}
if(isset($_GET['enable'])) {
    $id = intval($_GET['enable']);
    $conn->query("UPDATE users SET status='active' WHERE id=$id");
    header("Location: users.php?msg=enabled");
    exit();
}
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Prevent deleting self or admins
    $check = $conn->query("SELECT role FROM users WHERE id=$id")->fetch_assoc();
    if($check['role'] != 'admin') {
        $conn->query("DELETE FROM users WHERE id=$id");
        header("Location: users.php?msg=deleted");
    } else {
        header("Location: users.php?err=cannot_delete_admin");
    }
    exit();
}

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$pages = ceil($totalUsers / $limit);

$result = $conn->query("SELECT input.*, (SELECT COUNT(*) FROM quiz_results WHERE user_id=input.id) as quizzes_taken FROM users input ORDER BY id DESC LIMIT $offset, $limit");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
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
        <span class="dashboard" style="font-size: 20px; font-weight: 500; margin-left:10px;">Manage Users</span>
      </div>
    </nav>

    <div class="home-content" style="padding: 20px; justify-content:center;">
        
        <div style="background: #fff; padding: 20px; border-radius: 12px; overflow-x: auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Quizzes Played</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><span class="badge <?php echo $row['role']=='admin'?'hard':'easy'; ?>"><?php echo ucfirst($row['role']); ?></span></td>
                        <td>
                            <?php if($row['status'] == 'disabled'): ?>
                                <span style="color:red; font-weight:bold;">Disabled</span>
                            <?php elseif($row['status'] == 'deleted_user'): ?>
                                <span style="color:gray; font-weight:bold; font-style:italic;">Self-Deleted</span>
                            <?php else: ?>
                                <span style="color:green;">Active</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $row['quizzes_taken']; ?></td>
                        <td>
                            <?php if($row['role'] != 'admin'): ?>
                                <?php if($row['status'] == 'disabled' || $row['status'] == 'deleted_user'): ?>
                                    <a href="users.php?enable=<?php echo $row['id']; ?>" class="btn-sm btn-success">Restore/Enable</a>
                                <?php else: ?>
                                    <a href="users.php?disable=<?php echo $row['id']; ?>" class="btn-sm btn-edit" style="background:#ffc233;">Disable</a>
                                <?php endif; ?>
                                <a href="users.php?delete=<?php echo $row['id']; ?>" class="btn-sm btn-delete" onclick="return confirm('Deleting this user will also delete their quiz history. Continue?')">Delete</a>
                            <?php else: ?>
                                <span style="color:#ccc;">Protected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
             <div style="margin-top:20px; display:flex; gap:5px;">
                <?php for($i=1; $i<=$pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" style="padding:5px 10px; border:1px solid #ccc; <?php echo $i==$page?'background:#0d3073; color:fff;':''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>

    </div>
  </section>
  <script src="script.js"></script>
</body>
</html>
