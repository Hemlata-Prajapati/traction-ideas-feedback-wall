<?php
include 'includes/db.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch suggestion
$stmt = $conn->prepare("SELECT * FROM suggestions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$suggestion = $result->fetch_assoc();

if (!$suggestion) {
    die("Suggestion not found!");
}

// Ownership check (only owner or admin editing their own)
if ($suggestion['user_id'] != $user_id && $role != 'admin') {
    die("Access denied!");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];

    if ($title && $description && in_array($category, ['Feature', 'Design', 'Bug', 'Idea'])) {
        $stmt = $conn->prepare("UPDATE suggestions SET title=?, description=?, category=?, updated_at=NOW() WHERE id=?");
        $stmt->bind_param("sssi", $title, $description, $category, $id);
        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Suggestion updated successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error while updating.</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Please fill all fields correctly.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Suggestion | Traction Ideas</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
  <h3 class="text-center mb-4">Edit Suggestion</h3>
  <?= $message ?>
  <form method="POST">
    <div class="mb-3">
      <label>Title</label>
      <input type="text" name="title" value="<?= htmlspecialchars($suggestion['title']) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($suggestion['description']) ?></textarea>
    </div>

    <div class="mb-3">
      <label>Category</label>
      <select name="category" class="form-select" required>
        <?php
          $categories = ['Feature', 'Design', 'Bug', 'Idea'];
          foreach ($categories as $cat) {
              $selected = ($cat == $suggestion['category']) ? 'selected' : '';
              echo "<option value='$cat' $selected>$cat</option>";
          }
        ?>
      </select>
    </div>

    <button type="submit" class="btn btn-primary w-100">Update</button>
    <a href="index.php" class="btn btn-secondary w-100 mt-2">Back</a>
  </form>
</div>

</body>
</html>
