<?php
/**
 * notification_action.php — AJAX: mark notifications read.
 * ob_start() MUST be first to prevent PHP warnings corrupting JSON.
 */
ob_start();
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

ob_end_clean();
header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Login required.']);
    exit;
}

$userId = (int)$_SESSION['user_id'];
$action = trim($_POST['action'] ?? '');

if ($action === 'mark_all_read') {
    $conn->query("UPDATE notifications SET is_read=1 WHERE user_id=$userId");
    echo json_encode(['success' => true, 'message' => 'All notifications marked as read.']);
} elseif ($action === 'mark_read' && isset($_POST['id'])) {
    $id   = (int)$_POST['id'];
    $stmt = $conn->prepare("UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?");
    $stmt->bind_param('ii', $id, $userId);
    $stmt->execute();
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action.']);
}
