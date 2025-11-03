<!-- <?php echo "PHP is working fine!"; ?> -->
 <?php
include 'includes/db.php';

// Fetch all open suggestions
$sql = "SELECT s.*, u.name AS author 
        FROM suggestions s 
        JOIN users u ON s.user_id = u.id 
        WHERE s.status = 'Open' 
        ORDER BY s.votes DESC, s.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Traction Ideas | Feedback Wall</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Traction Ideas</a>
<div>
  <?php if (isset($_SESSION['user_id'])): ?>
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="admin/dashboard.php" class="btn btn-warning btn-sm me-2">Back to Dashboard</a>
    <?php endif; ?>
    <span class="text-white me-3">Hello, <?= htmlspecialchars($_SESSION['user_name']); ?>!</span>
    <a href="add.php" class="btn btn-success btn-sm me-2">Add Suggestion</a>
    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container my-4">
  <h3 class="text-center mb-4">💡 Community Feedback Wall</h3>

  <?php if ($result->num_rows > 0): ?>
    <div class="row">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
              <p class="card-text"><?= nl2br(htmlspecialchars($row['description'])) ?></p>
              <span class="badge bg-info text-dark"><?= htmlspecialchars($row['category']) ?></span>
              <span class="badge bg-secondary">Votes: <?= $row['votes'] ?></span>
              <p class="text-muted mt-2 small">By: <?= htmlspecialchars($row['author']) ?></p>

              <?php if (isset($_SESSION['user_id'])): ?>
                <form method="POST" action="api/upvote.php" class="d-inline">
                  <input type="hidden" name="suggestion_id" value="<?= $row['id'] ?>">
                  <button type="submit" class="btn btn-outline-primary btn-sm">👍 Upvote</button>
                </form>

                <?php if ($_SESSION['user_id'] == $row['user_id'] || $_SESSION['role'] == 'admin'): ?>
                  <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                  <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                <?php endif; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p class="text-center text-muted">No open suggestions yet.</p>
  <?php endif; ?>
</div>
<div class="text-center mb-3">
  <a href="resolved.php" class="btn btn-outline-secondary btn-sm">View Resolved</a>
</div>

</body>
<script>
document.querySelectorAll('form[action="api/upvote.php"]').forEach(form => {
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(form);

    const res = await fetch('api/upvote.php', {
      method: 'POST',
      body: formData
    });

    const data = await res.json();
    if (data.success) {
      // Update vote count instantly
      const votesBadge = form.closest('.card-body').querySelector('.badge.bg-secondary');
      const oldCount = parseInt(votesBadge.textContent.replace('Votes: ', ''));
      votesBadge.textContent = `Votes: ${oldCount + 1}`;
    } else {
      alert(data.message);
    }
  });
});
</script>

</html>
