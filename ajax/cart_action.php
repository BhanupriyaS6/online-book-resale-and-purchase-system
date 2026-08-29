<?php
/**
 * cart_action.php — AJAX endpoint for all cart operations.
 * IMPORTANT: ob_start() must be FIRST to capture any stray PHP warnings/notices
 * that would corrupt the JSON response and cause "Network error" in the browser.
 */
ob_start();                         // Buffer ALL output (catches warnings, notices)
ini_set('display_errors', 0);       // Never display PHP errors in AJAX response
error_reporting(E_ALL);             // Still log errors, just don't display them

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

ob_end_clean();                     // Discard any stray output from includes
header('Content-Type: application/json; charset=utf-8');

// ---- Helper: send JSON and exit ----
function jsonOut(array $data): void {
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// ---- Auth guard ----
if (!isLoggedIn()) {
    jsonOut(['success' => false, 'message' => 'Please login to continue.', 'redirect' => BASE_URL . '/auth/login.php']);
}

$userId = (int)$_SESSION['user_id'];
$action = isset($_POST['action']) ? trim($_POST['action']) : '';

// ============================================================
// ADD TO CART
// ============================================================
if ($action === 'add') {
    $bookId = (int)($_POST['book_id'] ?? 0);
    $qty    = max(1, (int)($_POST['qty'] ?? 1));

    if (!$bookId) {
        jsonOut(['success' => false, 'message' => 'Invalid book ID.']);
    }

    $bStmt = $conn->prepare("SELECT id, title, seller_id, quantity, status FROM books WHERE id=? AND status='approved' AND quantity>0");
    if (!$bStmt) jsonOut(['success' => false, 'message' => 'DB prepare error: ' . $conn->error]);
    $bStmt->bind_param('i', $bookId);
    $bStmt->execute();
    $book = $bStmt->get_result()->fetch_assoc();

    if (!$book) {
        jsonOut(['success' => false, 'message' => 'Book is not available or out of stock.']);
    }
    if ((int)$book['seller_id'] === $userId) {
        jsonOut(['success' => false, 'message' => 'You cannot buy your own book.']);
    }

    // Check if already in cart
    $chk = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id=? AND book_id=?");
    $chk->bind_param('ii', $userId, $bookId);
    $chk->execute();
    $existing = $chk->get_result()->fetch_assoc();

    if ($existing) {
        $newQty = min($existing['quantity'] + $qty, (int)$book['quantity']);
        $upd    = $conn->prepare("UPDATE cart SET quantity=? WHERE id=?");
        $upd->bind_param('ii', $newQty, $existing['id']);
        $upd->execute();
        $msg = 'Cart updated!';
    } else {
        $ins = $conn->prepare("INSERT INTO cart (user_id, book_id, quantity) VALUES (?, ?, ?)");
        $ins->bind_param('iii', $userId, $bookId, $qty);
        $ins->execute();
        $msg = 'Added to cart!';
    }

    jsonOut(['success' => true, 'message' => $msg, 'cart_count' => getCartCount($userId, $conn)]);
}

// ============================================================
// REMOVE FROM CART
// ============================================================
elseif ($action === 'remove') {
    $cartId = (int)($_POST['cart_id'] ?? 0);
    if (!$cartId) jsonOut(['success' => false, 'message' => 'Invalid cart item.']);

    $stmt = $conn->prepare("DELETE FROM cart WHERE id=? AND user_id=?");
    $stmt->bind_param('ii', $cartId, $userId);
    $stmt->execute();

    jsonOut(['success' => true, 'message' => 'Removed from cart.', 'cart_count' => getCartCount($userId, $conn)]);
}

// ============================================================
// UPDATE QUANTITY
// ============================================================
elseif ($action === 'update') {
    $cartId = (int)($_POST['cart_id'] ?? 0);
    $qty    = max(1, (int)($_POST['qty'] ?? 1));

    $stmt = $conn->prepare("SELECT c.id, b.selling_price, b.quantity as stock FROM cart c JOIN books b ON c.book_id=b.id WHERE c.id=? AND c.user_id=?");
    $stmt->bind_param('ii', $cartId, $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) jsonOut(['success' => false, 'message' => 'Cart item not found.']);

    $newQty = min($qty, (int)$row['stock']);
    $upd = $conn->prepare("UPDATE cart SET quantity=? WHERE id=? AND user_id=?");
    $upd->bind_param('iii', $newQty, $cartId, $userId);
    $upd->execute();

    // Recalculate grand total
    $items = $conn->query("SELECT c.quantity, b.selling_price FROM cart c JOIN books b ON c.book_id=b.id WHERE c.user_id=$userId")->fetch_all(MYSQLI_ASSOC);
    $grandTotal   = array_sum(array_map(fn($i) => $i['selling_price'] * $i['quantity'], $items));
    $couponDisc   = $_SESSION['coupon_discount'] ?? 0;
    $finalTotal   = max(0, $grandTotal - $couponDisc);
    $itemTotal    = round((float)$row['selling_price'] * $newQty, 2);

    jsonOut([
        'success'     => true,
        'cart_count'  => getCartCount($userId, $conn),
        'item_total'  => $itemTotal,
        'grand_total' => round($finalTotal, 2),
    ]);
}

// ============================================================
// APPLY COUPON
// ============================================================
elseif ($action === 'apply_coupon') {
    $code  = strtoupper(trim($_POST['code'] ?? ''));
    if (!$code) jsonOut(['success' => false, 'message' => 'Please enter a coupon code.']);

    $items    = $conn->query("SELECT SUM(c.quantity * b.selling_price) as total FROM cart c JOIN books b ON c.book_id=b.id WHERE c.user_id=$userId")->fetch_assoc();
    $subtotal = (float)($items['total'] ?? 0);

    $stmt = $conn->prepare("SELECT * FROM coupons WHERE code=? AND is_active=1 AND (expires_at IS NULL OR expires_at >= CURDATE()) AND used_count < uses_limit");
    $stmt->bind_param('s', $code);
    $stmt->execute();
    $coupon = $stmt->get_result()->fetch_assoc();

    if (!$coupon) jsonOut(['success' => false, 'message' => 'Invalid or expired coupon code.']);
    if ($subtotal < $coupon['min_order']) jsonOut(['success' => false, 'message' => 'Minimum order of ' . formatPrice($coupon['min_order']) . ' required.']);

    $discount = ($coupon['discount_type'] === 'percent')
        ? ($subtotal * $coupon['discount_value'] / 100)
        : (float)$coupon['discount_value'];

    if ($coupon['max_discount'] > 0 && $discount > $coupon['max_discount']) {
        $discount = (float)$coupon['max_discount'];
    }

    $_SESSION['coupon_code']     = $code;
    $_SESSION['coupon_discount'] = round($discount, 2);

    jsonOut(['success' => true, 'message' => 'Coupon applied! You save ' . formatPrice($discount), 'discount' => round($discount, 2)]);
}

// ============================================================
// REMOVE COUPON
// ============================================================
elseif ($action === 'remove_coupon') {
    unset($_SESSION['coupon_code'], $_SESSION['coupon_discount']);
    jsonOut(['success' => true, 'message' => 'Coupon removed.']);
}

// ============================================================
// UNKNOWN ACTION
// ============================================================
else {
    jsonOut(['success' => false, 'message' => 'Invalid action.']);
}
