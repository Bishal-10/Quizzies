<?php
require_once "config.php";
checkAdminAuth();

// Delete Action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM quiz WHERE id=$id");
    header("Location: questions.php?msg=deleted");
    exit();
}

// Search and Filter
$where = "1";
if (isset($_GET['subject']) && $_GET['subject'] != '') {
    $subject = $conn->real_escape_string($_GET['subject']);
    $where .= " AND subject='$subject'";
}
if (isset($_GET['difficulty']) && $_GET['difficulty'] != '') {
    $diff = $conn->real_escape_string($_GET['difficulty']);
    $where .= " AND difficulty='$diff'";
}
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = $conn->real_escape_string($_GET['search']);
    $where .= " AND question LIKE '%$search%'";
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$total = $conn->query("SELECT COUNT(*) FROM quiz WHERE $where")->fetch_row()[0];
$pages = ceil($total / $limit);

$sql = "SELECT * FROM quiz WHERE $where ORDER BY id DESC LIMIT $offset, $limit";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Questions - Quizzies Admin</title>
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
        <span class="dashboard" style="font-size: 20px; font-weight: 500; margin-left:10px;">Manage Questions</span>
      </div>
    </nav>

    <div class="home-content" style="padding: 20px;">
        
        <div style="margin-bottom: 20px; display: flex; justify-content: space-between; flex-wrap: wrap;">
            <form action="" method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
                <select name="subject" class="filter-input">
                    <option value="">All Subjects</option>
                    <option value="HTML" <?php if(isset($_GET['subject']) && $_GET['subject'] == 'HTML') echo 'selected'; ?>>HTML</option>
                    <option value="CSS" <?php if(isset($_GET['subject']) && $_GET['subject'] == 'CSS') echo 'selected'; ?>>CSS</option>
                    <option value="Java" <?php if(isset($_GET['subject']) && $_GET['subject'] == 'Java') echo 'selected'; ?>>Java</option>
                    <option value="PHP" <?php if(isset($_GET['subject']) && $_GET['subject'] == 'PHP') echo 'selected'; ?>>PHP</option>
                </select>
                <select name="difficulty" class="filter-input">
                    <option value="">All Difficulties</option>
                    <option value="Easy" <?php if(isset($_GET['difficulty']) && $_GET['difficulty'] == 'Easy') echo 'selected'; ?>>Easy</option>
                    <option value="Medium" <?php if(isset($_GET['difficulty']) && $_GET['difficulty'] == 'Medium') echo 'selected'; ?>>Medium</option>
                    <option value="Hard" <?php if(isset($_GET['difficulty']) && $_GET['difficulty'] == 'Hard') echo 'selected'; ?>>Hard</option>
                </select>
                <input type="text" name="search" placeholder="Search question..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" class="filter-input">
                <button type="submit" class="btn-primary">Filter</button>
            </form>
            
            <div>
                <a href="manage_question.php" class="btn-success">Add New</a>
                <a href="bulk_questions.php" class="btn-outline">Bulk Upload</a>
            </div>
        </div>

        <div style="background: #fff; padding: 20px; border-radius: 12px; overflow-x: auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th width="10%">Subject</th>
                        <th width="10%">Difficulty</th>
                        <th width="40%">Question</th>
                        <th width="10%">Answer</th>
                        <th width="15%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['subject']; ?></td>
                                <td>
                                    <span class="badge <?php echo strtolower($row['difficulty']); ?>">
                                        <?php echo $row['difficulty']; ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars(substr($row['question'], 0, 80)) . (strlen($row['question']) > 80 ? '...' : ''); ?></td>
                                <td><?php echo $row['answer']; ?></td>
                                <td>
                                    <a href="manage_question.php?edit=<?php echo $row['id']; ?>" class="btn-sm btn-edit">Edit</a>
                                    <a href="questions.php?delete=<?php echo $row['id']; ?>" class="btn-sm btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center;">No questions found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Pagination -->
            <div style="margin-top:20px; display:flex; gap:5px;">
                <?php for($i=1; $i<=$pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&subject=<?php echo isset($_GET['subject'])?$_GET['subject']:''; ?>&search=<?php echo isset($_GET['search'])?$_GET['search']:''; ?>" 
                       style="padding:5px 10px; border:1px solid #ccc; <?php echo $i==$page?'background:#0d3073; color:fff;':''; ?>">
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
