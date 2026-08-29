<?php
/**
 * search_suggest.php — AJAX live search suggestions.
 * ob_start() MUST be first to prevent PHP warnings corrupting JSON.
 */
ob_start();
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/functions.php';

ob_end_clean();
header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? '');
if (strlen($q) < 2) {
    echo json_encode(['results' => []]);
    exit;
}

$lq   = '%' . $q . '%';
$stmt = $conn->prepare("SELECT id, title, author FROM books WHERE (title LIKE ? OR author LIKE ?) AND status='approved' ORDER BY views DESC LIMIT 8");
if (!$stmt) {
    echo json_encode(['results' => []]);
    exit;
}
$stmt->bind_param('ss', $lq, $lq);
$stmt->execute();
$results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode(['results' => $results], JSON_UNESCAPED_UNICODE);
