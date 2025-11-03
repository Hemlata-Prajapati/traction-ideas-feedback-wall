<?php
include '../includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$suggestion_id = intval($_POST['suggestion_id']);
$voter_user_id = $_SESSION['user_id'] ?? null;

// For guests, generate a unique fingerprint (IP + browser)
$voter_fp = null;
if (!$voter_user_id) {
    $voter_fp = hash('sha256', $_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT'] . session_id());
}

// Check if already voted
if ($voter_user_id) {
    $stmt = $conn->prepare("SELECT id FROM votes_log WHERE suggestion_id=? AND voter_user_id=?");
    $stmt->bind_param("ii", $suggestion_id, $voter_user_id);
} else {
    $stmt = $conn->prepare("SELECT id FROM votes_log WHERE suggestion_id=? AND voter_fingerprint=?");
    $stmt->bind_param("is", $suggestion_id, $voter_fp);
}
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Already voted']);
    exit;
}

// Add vote log
if ($voter_user_id) {
    $stmt = $conn->prepare("INSERT INTO votes_log (suggestion_id, voter_user_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $suggestion_id, $voter_user_id);
} else {
    $stmt = $conn->prepare("INSERT INTO votes_log (suggestion_id, voter_fingerprint) VALUES (?, ?)");
    $stmt->bind_param("is", $suggestion_id, $voter_fp);
}
$stmt->execute();

// Increment suggestion’s vote count
$stmt = $conn->prepare("UPDATE suggestions SET votes = votes + 1 WHERE id=?");
$stmt->bind_param("i", $suggestion_id);
$stmt->execute();

echo json_encode(['success' => true]);
?>
