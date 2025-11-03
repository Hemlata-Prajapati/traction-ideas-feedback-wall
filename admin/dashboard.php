<?php
include '../includes/db.php';

// Allow only admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch statistics
$total = $conn->query("SELECT COUNT(*) AS count FROM suggestions")->fetch_assoc()['count'];
$open = $conn->query("SELECT COUNT(*) AS count FROM suggestions WHERE status='Open'")->fetch_assoc()['count'];
$resolved = $conn->query("SELECT COUNT(*) AS count FROM suggestions WHERE status='Resolved'")->fetch_assoc()['count'];
$votes = $conn->query("SELECT SUM(votes) AS total_votes FROM suggestions")->fetch_assoc()['total_votes'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | Traction Ideas</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Admin Dashboard</a>
    <div>
      <a href="../index.php" class="btn btn-outline-light btn-sm">View Site</a>
      <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-4">
  <h3 class="mb-4 text-center">📈 Site Overview</h3>
  
  <div class="row text-center">
    <div class="col-md-3 mb-3">
      <div class="card bg-primary text-white">
        <div class="card-body">
          <h4><?= $total ?></h4>
          <p>Total Suggestions</p>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card bg-success text-white">
        <div class="card-body">
          <h4><?= $open ?></h4>
          <p>Open</p>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card bg-warning text-white">
        <div class="card-body">
          <h4><?= $resolved ?></h4>
          <p>Resolved</p>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card bg-info text-white">
        <div class="card-body">
          <h4><?= $votes ?? 0 ?></h4>
          <p>Total Votes</p>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="suggestions.php" class="btn btn-dark">Manage Suggestions</a>
  </div>
</div>

</body>
</html>
