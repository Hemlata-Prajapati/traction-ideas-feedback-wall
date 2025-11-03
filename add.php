<?php
include 'includes/db.php';

// If not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];
    $user_id = $_SESSION['user_id'];

    if ($title && $description && in_array($category, ['Feature','Design','Bug','Idea'])) {
        $stmt = $conn->prepare("INSERT INTO suggestions (user_id, title, description, category) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $title, $description, $category);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Suggestion added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Database error while adding.</div>";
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
    <title>Add Suggestion | Traction Ideas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 600px;">
    <h3 class="mb-4 text-center">Add New Suggestion</h3>
    <?= $message ?>

    <form method="POST">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category" class="form-select" required>
                <option value="">Select Category</option>
                <option value="Feature">Feature</option>
                <option value="Design">Design</option>
                <option value="Bug">Bug</option>
                <option value="Idea">Idea</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100">Add Suggestion</button>
        <a href="index.php" class="btn btn-secondary w-100 mt-2">Back to Home</a>
    </form>
</div>
</body>
</html>
