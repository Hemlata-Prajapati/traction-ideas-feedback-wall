<?php
include '../includes/db.php';

// Only admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle resolve/unresolve
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $conn->query("UPDATE suggestions 
                  SET status = IF(status='Open', 'Resolved', 'Open') 
                  WHERE id = $id");
    header("Location: suggestions.php");
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM suggestions WHERE id=$id");
    header("Location: suggestions.php");
    exit();
}

// Fetch all suggestions
$result = $conn->query("SELECT s.*, u.name AS author 
                        FROM suggestions s 
                        JOIN users u ON s.user_id = u.id 
                        ORDER BY s.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Suggestions | Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
    <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
</nav>

<div class="container my-4">
  <h3 class="mb-4 text-center">🧱 Manage All Suggestions</h3>
  
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Title</th>
          <th>Category</th>
          <th>Author</th>
          <th>Votes</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['title']) ?></td>
          <td><?= $row['category'] ?></td>
          <td><?= htmlspecialchars($row['author']) ?></td>
          <td><?= $row['votes'] ?></td>
          <td>
            <span class="badge <?= $row['status'] == 'Open' ? 'bg-success' : 'bg-secondary' ?>">
              <?= $row['status'] ?>
            </span>
          </td>
          <td>
            <a href="?toggle=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
              <?= $row['status'] == 'Open' ? 'Resolve' : 'Unresolve' ?>
            </a>
            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" 
               onclick="return confirm('Delete this suggestion?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <div class="text-center">
    <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
  </div>
</div>

</body>
</html>
