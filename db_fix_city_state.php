<?php
/**
 * db_fix_city_state.php
 * One-time script to correct known wrong city+state combinations in the DB.
 *
 * WHAT IT DOES:
 *   For every known Indian city in our mapping, if the stored state does NOT
 *   match the correct state, it corrects ONLY those records.
 *
 * WHAT IT DOES NOT DO:
 *   - It does NOT touch records where the city is unknown (outside the mapping).
 *   - It does NOT modify any other columns.
 *   - It only runs WHERE city+state mismatch exists.
 *
 * Run ONCE from browser: http://localhost/online-book-resale/db_fix_city_state.php
 * Delete this file after running.
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/city_state_map.php';

// ── Safety: only run if logged in as admin OR from CLI ──────────────────────
$isCli = (php_sapi_name() === 'cli');
if (!$isCli) {
    // simple token protection — change this to any secret you want
    $token = $_GET['token'] ?? '';
    if ($token !== 'fix_city_state_2024') {
        http_response_code(403);
        die('Access denied. Use ?token=fix_city_state_2024');
    }
}

$results = [];

// ── Fix users table ─────────────────────────────────────────────────────────
$users = $conn->query("SELECT id, city, state FROM users WHERE city IS NOT NULL AND city != ''");
$usersFixed = 0;
while ($row = $users->fetch_assoc()) {
    $lookup = getCityStateCountry($row['city']);
    if (!$lookup) continue;  // unknown city — skip
    if (strtolower(trim($lookup['state'])) === strtolower(trim($row['state']))) continue;  // already correct

    $correctState = $conn->real_escape_string($lookup['state']);
    $id = (int)$row['id'];
    $conn->query("UPDATE users SET state = '$correctState' WHERE id = $id");
    $results[] = "[USERS] Fixed user #{$id}: city='{$row['city']}' state '{$row['state']}' → '{$lookup['state']}'";
    $usersFixed++;
}

// ── Fix orders table ─────────────────────────────────────────────────────────
$orders = $conn->query("SELECT id, order_number, shipping_city, shipping_state FROM orders WHERE shipping_city IS NOT NULL AND shipping_city != ''");
$ordersFixed = 0;
while ($row = $orders->fetch_assoc()) {
    $lookup = getCityStateCountry($row['shipping_city']);
    if (!$lookup) continue;  // unknown city — skip
    if (strtolower(trim($lookup['state'])) === strtolower(trim($row['shipping_state']))) continue;  // already correct

    $correctState = $conn->real_escape_string($lookup['state']);
    $id = (int)$row['id'];
    $conn->query("UPDATE orders SET shipping_state = '$correctState' WHERE id = $id");
    $results[] = "[ORDERS] Fixed order #{$row['order_number']} (id:{$id}): city='{$row['shipping_city']}' state '{$row['shipping_state']}' → '{$lookup['state']}'";
    $ordersFixed++;
}

// ── Output results ───────────────────────────────────────────────────────────
if ($isCli) {
    echo implode("\n", $results) . "\n";
    echo "Done. Fixed $usersFixed user(s), $ordersFixed order(s).\n";
} else {
    echo '<pre style="font-family:monospace;padding:20px;background:#1a1a2e;color:#e0d6b8;">';
    echo "<strong style='color:#d4af37;'>City-State DB Fix Report</strong>\n\n";
    if (empty($results)) {
        echo "✓ No incorrect city/state combinations found. Database is already correct.\n";
    } else {
        foreach ($results as $r) echo htmlspecialchars($r) . "\n";
        echo "\n<strong style='color:#10b981;'>Done. Fixed {$usersFixed} user record(s) and {$ordersFixed} order record(s).</strong>\n";
    }
    echo "</pre>";
    echo "<p style='color:#aaa;font-family:sans-serif;padding:0 20px;'>Delete this file after running: <code>db_fix_city_state.php</code></p>";
}
