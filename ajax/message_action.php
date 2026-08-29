<?php
/**
 * message_action.php — AJAX endpoint: send buyer→seller message.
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

$userId     = (int)$_SESSION['user_id'];
$bookId     = (int)($_POST['book_id'] ?? 0);
$receiverId = (int)($_POST['receiver_id'] ?? 0);
$message    = trim($_POST['message'] ?? '');

if (!$bookId || !$receiverId || !$message) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}
if ($userId === $receiverId) {
    echo json_encode(['success' => false, 'message' => 'You cannot message yourself.']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO messages (book_id, sender_id, receiver_id, message) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error.']);
    exit;
}
$stmt->bind_param('iiis', $bookId, $userId, $receiverId, $message);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Message sent successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to send message. Please try again.']);
}
