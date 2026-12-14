<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Invalid request method for deletion.";
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
if (!$id) {
    $_SESSION['error'] = "Invalid event ID selected for deletion.";
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT event_title FROM purok_events WHERE event_id = :id");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();

if (!$row) {
    $_SESSION['error'] = "Event record no longer exists.";
    header("Location: index.php");
    exit;
}

$delStmt = $pdo->prepare("DELETE FROM purok_events WHERE event_id = :id");
$delStmt->execute([':id' => $id]);

$_SESSION['success'] = "Purok event '{$row['event_title']}' has been permanently deleted.";
header("Location: index.php");
exit;
