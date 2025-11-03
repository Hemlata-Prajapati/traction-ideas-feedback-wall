<?php
include 'includes/db.php';

// Fetch resolved suggestions
$sql = "SELECT s.*, u.name AS author 
        FROM suggestions s 
        JOIN users u ON s.user_id = u.id 
        WHERE s.status = 'Resolved'
        ORDER BY s.updated_at DESC, s.votes DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Resolved Suggestions | Traction Ideas</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Traction Ideas</a>
    <div>
      <a href="index.php" class="btn btn-outline-light btn-sm">⬅ Back to Open Ideas</a>
    </div>
  </div>
</nav>

<div class="container my-4">
  <h3 class="text-center mb-4">✅ Resolved Suggestions</h3>

  <?php if ($result->num_rows > 0): ?>
    <div class="row">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card border-success shadow-sm h-100">
            <div class="card-body">
              <h5 class="card-title text-success"><?= htmlspecialchars($row['title']) ?></h5>
              <p class="card-text"><?= nl2br(htmlspecialchars($row['description'])) ?></p>
              <span class="badge bg-info text-dark"><?= htmlspecialchars($row['category']) ?></span>
              <span class="badge bg-secondary">Votes: <?= $row['votes'] ?></span>
              <p class="text-muted mt-2 small">By: <?= htmlspecialchars($row['author']) ?></p>
              <p class="text-success fw-bold mb-0">Status: Resolved</p>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p class="text-center text-muted">No resolved suggestions yet.</p>
  <?php endif; ?>
</div>

</body>
</html>
