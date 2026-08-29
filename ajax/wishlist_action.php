<?php
/**
 * wishlist_action.php — AJAX endpoint: toggle wishlist (add/remove).
 * ob_start() MUST be first to prevent PHP warnings corrupting JSON output.
 */
ob_start();
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

ob_end_clean();
header('Content-Type: application/json; charset=utf-8');

// ---- Auth guard ----
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first.', 'redirect' => BASE_URL . '/auth/login.php']);
    exit;
}

$userId = (int)$_SESSION['user_id'];
$bookId = (int)($_POST['book_id'] ?? 0);

if (!$bookId) {
    echo json_encode(['success' => false, 'message' => 'Invalid book.']);
    exit;
}

// Check if book exists and is approved
$bookChk = $conn->prepare("SELECT id FROM books WHERE id=? AND status='approved'");
if (!$bookChk) {
    echo json_encode(['success' => false, 'message' => 'Database error.']);
    exit;
}
$bookChk->bind_param('i', $bookId);
$bookChk->execute();
if (!$bookChk->get_result()->fetch_assoc()) {
    echo json_encode(['success' => false, 'message' => 'Book not found or not available.']);
    exit;
}

// Check if already in wishlist
$chk = $conn->prepare("SELECT id FROM wishlist WHERE user_id=? AND book_id=?");
$chk->bind_param('ii', $userId, $bookId);
$chk->execute();
$exists = $chk->get_result()->fetch_assoc();

if ($exists) {
    // Remove from wishlist
    $del = $conn->prepare("DELETE FROM wishlist WHERE id=?");
    $del->bind_param('i', $exists['id']);
    $del->execute();
    echo json_encode(['success' => true, 'added' => false, 'message' => 'Removed from wishlist.']);
} else {
    // Add to wishlist
    $ins = $conn->prepare("INSERT INTO wishlist (user_id, book_id) VALUES (?, ?)");
    $ins->bind_param('ii', $userId, $bookId);
    $ins->execute();
    echo json_encode(['success' => true, 'added' => true, 'message' => 'Added to wishlist!']);
}
