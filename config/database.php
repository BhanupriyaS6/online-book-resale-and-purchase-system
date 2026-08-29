<?php

require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = '127.0.0.1';
$port = 3307;       // XAMPP MySQL port
$user = 'root';
$pass = '';
$db   = 'online_book_resale';

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_errno) {
    // During AJAX requests, output JSON error instead of HTML
    $isAjax = (
        !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
    ) || (
        isset($_SERVER['HTTP_ACCEPT']) &&
        strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false
    ) || (
        strpos($_SERVER['REQUEST_URI'] ?? '', '/ajax/') !== false
    );

    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
        exit;
    }

    // For normal pages, show a user-friendly error
    die('<!DOCTYPE html><html><head><title>Database Error</title>
    <style>body{font-family:Arial,sans-serif;background:#0f0a1e;color:#fff;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;}
    .box{background:rgba(255,255,255,0.05);border:1px solid rgba(212,175,55,0.3);border-radius:12px;padding:40px;max-width:500px;text-align:center;}
    h2{color:#d4af37;}p{color:#aaa;}code{color:#ef4444;font-size:0.85rem;}</style></head>
    <body><div class="box">
    <h2>⚠️ Database Connection Failed</h2>
    <p>Could not connect to the database. Please check your XAMPP MySQL is running.</p>
    <p><code>' . htmlspecialchars($conn->connect_error) . '</code></p>
    <p><small>Host: ' . $host . ':' . $port . ' | DB: ' . $db . '</small></p>
    </div></body></html>');
}

$conn->set_charset('utf8mb4');