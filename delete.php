<?php
include 'includes/db.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Get suggestion info
$stmt = $conn->prepare("SELECT user_id FROM suggestions WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    die("Suggestion not found!");
}

$sugg = $res->fetch_assoc();

// Check permission
if ($sugg['user_id'] != $user_id && $role != 'admin') {
    die("Access denied!");
}

// Delete the record
$stmt = $conn->prepare("DELETE FROM suggestions WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");
exit();
?>
