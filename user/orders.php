<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
defined('BASE_URL') || define('BASE_URL', '/online-book-resale');
requireUserLogin();
$userId = (int)$_SESSION['user_id'];

// Handle cancel (form POST — only pending/confirmed orders)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    $oid    = (int)$_POST['order_id'];
    $reason = sanitize($_POST['cancel_reason'] ?? 'Cancelled by user');
    $stmt   = $conn->prepare("UPDATE orders SET status='cancelled', cancel_reason=? WHERE id=? AND user_id=? AND status IN ('pending','confirmed')");
    $stmt->bind_param('sii', $reason, $oid, $userId);
    $stmt->execute();
    setFlash('success', 'Order cancelled successfully.');
    header('Location: ' . SITE_URL . '/user/orders.php');
    exit;
}

// View single order
$viewId      = (int)($_GET['id'] ?? 0);
$orderDetail = null;
$orderItems  = [];

if ($viewId) {
    $os = $conn->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
    $os->bind_param('ii', $viewId, $userId);
    $os->execute();
    $orderDetail = $os->get_result()->fetch_assoc();

    if ($orderDetail) {
        $ois = $conn->prepare("
            SELECT oi.*, b.title, b.author,
                   (SELECT image_name FROM book_images WHERE book_id=b.id LIMIT 1) AS img
            FROM order_items oi
            JOIN books b ON oi.book_id = b.id
            WHERE oi.order_id = ?
        ");
        $ois->bind_param('i', $viewId);
        $ois->execute();
        $orderItems = $ois->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

$page   = max(1, (int)($_GET['page'] ?? 1));
$pag    = paginate(
    (int)$conn->query("SELECT COUNT(*) as c FROM orders WHERE user_id=$userId")->fetch_assoc()['c'],
    ORDERS_PER_PAGE,
    $page
);
$orders = $conn->query("
    SELECT * FROM orders WHERE user_id=$userId ORDER BY created_at DESC
    LIMIT " . ORDERS_PER_PAGE . " OFFSET " . $pag['offset']
)->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'My Orders';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-5">
    <?= renderFlash() ?>

    <?php if ($orderDetail): ?>
    <!-- ============================================================ -->
    <!-- ORDER DETAIL VIEW                                            -->
    <!-- ============================================================ -->
    <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
        <a href="<?= SITE_URL ?>/user/orders.php" class="btn btn-outline-gold btn-sm">
            <i class="bi bi-arrow-left me-2"></i>Back to Orders
        </a>
        <h4 class="fw-bold mb-0" style="color:var(--text-primary)">Order: <?= sanitize($orderDetail['order_number']) ?></h4>
        <?= statusBadge($orderDetail['status']) ?>
    </div>

    <!-- Order Tracker -->
    <?php
    $steps      = ['pending','confirmed','packed','shipped','delivered'];
    $currentIdx = array_search($orderDetail['status'], $steps);
    if ($currentIdx === false) $currentIdx = -1;
    ?>
    <?php if ($orderDetail['status'] !== 'cancelled'): ?>
    <div class="glass-card p-4 mb-4">
        <h6 class="text-gold mb-4"><i class="bi bi-geo-alt me-2"></i>Order Tracking</h6>
        <div class="order-tracker">
            <?php foreach ($steps as $si => $step): $done = $si <= $currentIdx; $active = $si === $currentIdx; ?>
            <div class="tracker-step <?= $done ? 'done' : '' ?> <?= $active ? 'active' : '' ?>">
                <div class="tracker-dot">
                    <i class="bi <?= ['bi-hourglass','bi-check2','bi-box-seam','bi-truck','bi-house-check'][$si] ?>"></i>
                </div>
                <div class="tracker-label"><?= ucfirst($step) ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($orderDetail['status'] === 'shipped'): ?>
        <!-- Mark as Received — shown ONLY when status is 'shipped' -->
        <div class="mt-4 pt-3" style="border-top:1px solid var(--border-subtle);">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <div class="fw-bold" style="color:var(--text-primary)">
                        <i class="bi bi-truck text-gold me-2"></i>Your order is on the way!
                    </div>
                    <small class="text-muted">Once you receive the package, please confirm delivery below.</small>
                </div>
                <button class="btn btn-success px-4 fw-bold"
                        id="markReceivedBtn"
                        onclick="buyerMarkReceived(<?= $viewId ?>)">
                    <i class="bi bi-house-check-fill me-2"></i>Mark as Received
                </button>
            </div>
        </div>
        <?php elseif ($orderDetail['status'] === 'delivered'): ?>
        <div class="mt-4 pt-3" style="border-top:1px solid var(--border-subtle);">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill text-success fs-4"></i>
                <div>
                    <div class="fw-bold text-success">Delivered — Thank you for your purchase!</div>
                    <small class="text-muted">You can leave a review on the book detail page.</small>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <!-- Cancelled state -->
    <div class="glass-card p-4 mb-4">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-x-circle-fill text-danger fs-4"></i>
            <div>
                <div class="fw-bold text-danger">Order Cancelled</div>
                <?php if (!empty($orderDetail['cancel_reason'])): ?>
                <small class="text-muted">Reason: <?= sanitize($orderDetail['cancel_reason']) ?></small>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Left: Items -->
        <div class="col-md-8">
            <div class="glass-card p-4 mb-4">
                <h6 class="text-gold mb-3"><i class="bi bi-bag me-2"></i>Items Ordered</h6>
                <?php foreach ($orderItems as $item):
                    $imgUrl = $item['img'] ? UPLOAD_URL . $item['img'] : UPLOAD_URL . DEFAULT_BOOK_IMAGE; ?>
                <div class="cart-item">
                    <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= sanitize($item['title']) ?>"
                         class="cart-item-img"
                         onerror="this.src='<?= UPLOAD_URL ?>default_book.png'">
                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1" style="color:var(--text-primary)"><?= sanitize($item['title']) ?></h6>
                        <small class="text-muted">by <?= sanitize($item['author']) ?></small><br>
                        <small class="text-muted">Qty: <?= (int)$item['quantity'] ?></small>
                    </div>
                    <div class="text-gold fw-bold"><?= formatPrice($item['price'] * $item['quantity']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Right: Summary + Address + Actions -->
        <div class="col-md-4">
            <div class="glass-card p-4 mb-4">
                <h6 class="text-gold mb-3"><i class="bi bi-receipt me-2"></i>Order Summary</h6>
                <div class="d-flex justify-content-between text-muted mb-2"><span>Subtotal</span><span><?= formatPrice($orderDetail['subtotal']) ?></span></div>
                <?php if ((float)$orderDetail['discount'] > 0): ?>
                <div class="d-flex justify-content-between text-success mb-2">
                    <span>Discount<?= $orderDetail['coupon_code'] ? ' ('.$orderDetail['coupon_code'].')' : '' ?></span>
                    <span>-<?= formatPrice($orderDetail['discount']) ?></span>
                </div>
                <?php endif; ?>
                <hr class="divider my-2">
                <div class="d-flex justify-content-between fw-bold fs-5" style="color:var(--text-primary)">
                    <span>Total</span><span class="text-gold"><?= formatPrice($orderDetail['total']) ?></span>
                </div>
                <div class="mt-3">
                    <small class="text-muted">Payment: <?= strtoupper($orderDetail['payment_method']) ?></small>
                </div>
            </div>

            <div class="glass-card p-4 mb-4">
                <h6 class="text-gold mb-3"><i class="bi bi-geo-alt me-2"></i>Shipping Address</h6>
                <p class="fw-bold mb-1" style="color:var(--text-primary)"><?= sanitize($orderDetail['shipping_name']) ?></p>
                <p class="text-muted small mb-1"><?= sanitize($orderDetail['shipping_address']) ?>, <?= sanitize($orderDetail['shipping_city']) ?>, <?= sanitize($orderDetail['shipping_state']) ?> — <?= sanitize($orderDetail['shipping_pincode']) ?></p>
                <p class="text-muted small mb-0"><i class="bi bi-telephone me-1"></i><?= sanitize($orderDetail['shipping_phone']) ?></p>
            </div>

            <div class="d-flex flex-column gap-2">
                <a href="<?= SITE_URL ?>/pages/invoice.php?id=<?= $orderDetail['id'] ?>" target="_blank"
                   class="btn btn-outline-gold btn-sm">
                    <i class="bi bi-download me-2"></i>Download Invoice
                </a>
                <?php if (in_array($orderDetail['status'], ['pending', 'confirmed'])): ?>
                <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#cancelModal">
                    <i class="bi bi-x-circle me-2"></i>Cancel Order
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Cancel Modal -->
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" style="color:var(--text-primary)">Cancel Order</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="cancel_order" value="1">
                        <input type="hidden" name="order_id" value="<?= $orderDetail['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label">Reason for cancellation</label>
                            <textarea name="cancel_reason" class="form-control" rows="3"
                                      placeholder="Tell us why you're cancelling…" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-gold" data-bs-dismiss="modal">Keep Order</button>
                        <button type="submit" class="btn btn-danger">Cancel Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php else: ?>
    <!-- ============================================================ -->
    <!-- ORDERS LIST VIEW                                             -->
    <!-- ============================================================ -->
    <h4 class="fw-bold mb-4" style="color:var(--text-primary)">
        <i class="bi bi-bag-check me-2 text-gold"></i>My Orders
    </h4>

    <?php if (empty($orders)): ?>
    <div class="text-center py-5">
        <i class="bi bi-bag-x" style="font-size:4rem;color:#d4af37;opacity:0.4;"></i>
        <h4 class="mt-4" style="color:var(--text-primary)">No orders yet</h4>
        <p class="text-muted mb-4">Start shopping to see your orders here.</p>
        <a href="<?= SITE_URL ?>/pages/books.php" class="btn btn-gold">Browse Books</a>
    </div>
    <?php else: ?>
    <div class="d-flex flex-column gap-3">
        <?php foreach ($orders as $o):
            $itemCount = (int)$conn->query("SELECT COALESCE(SUM(quantity),0) as c FROM order_items WHERE order_id={$o['id']}")->fetch_assoc()['c'];
            $needsAction = ($o['status'] === 'shipped'); // buyer has an action to take
        ?>
        <div class="glass-card p-4 <?= $needsAction ? 'border-success' : '' ?>" style="<?= $needsAction ? 'border-color:rgba(16,185,129,0.4)!important;' : '' ?>">
            <div class="d-flex justify-content-between flex-wrap gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                        <span class="fw-bold" style="color:var(--text-primary)"><?= sanitize($o['order_number']) ?></span>
                        <?= statusBadge($o['status']) ?>
                        <?php if ($needsAction): ?>
                        <span class="badge bg-success" style="font-size:0.65rem;">Mark as Received</span>
                        <?php endif; ?>
                    </div>
                    <small class="text-muted"><?= date('d M Y, h:i A', strtotime($o['created_at'])) ?></small><br>
                    <small class="text-muted"><?= $itemCount ?> item<?= $itemCount != 1 ? 's' : '' ?> &bull; <?= strtoupper($o['payment_method']) ?></small>
                </div>
                <div class="text-end d-flex flex-column align-items-end gap-2">
                    <div class="text-gold fw-bold fs-5"><?= formatPrice($o['total']) ?></div>
                    <a href="<?= SITE_URL ?>/user/orders.php?id=<?= $o['id'] ?>" class="btn btn-outline-gold btn-sm">
                        <?= $needsAction ? '<i class="bi bi-check-circle me-1"></i>View & Confirm' : 'View Details' ?>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-4"><?= renderPagination($pag, SITE_URL . '/user/orders.php') ?></div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<script>
// ================================================================
// Buyer: Mark Order as Received — AJAX
// ================================================================

/**
 * Called when buyer clicks "Mark as Received".
 * Sends AJAX to order_action.php, reloads on success.
 */
function buyerMarkReceived(orderId) {
    if (!confirm('Confirm that you have received this order?\n\nThis will mark the order as Delivered and notify the seller.')) return;

    const btn = document.getElementById('markReceivedBtn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Confirming…';
    }

    fetch('/online-book-resale/ajax/order_action.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:    `action=buyer_received&order_id=${orderId}`
    })
    .then(r => {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
    })
    .then(data => {
        if (data.success) {
            if (typeof showToast === 'function') showToast(data.message, 'success');
            setTimeout(() => location.reload(), 900);
        } else {
            if (typeof showToast === 'function') showToast(data.message, 'error');
            else alert(data.message);
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-house-check-fill me-2"></i>Mark as Received';
            }
        }
    })
    .catch(err => {
        console.error('buyerMarkReceived error:', err);
        if (typeof showToast === 'function') showToast('Connection error. Please try again.', 'error');
        else alert('Connection error. Please try again.');
        if (btn) btn.disabled = false;
    });
}
</script>
