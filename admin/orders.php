<?php
ob_start();
ini_set('display_errors', 0);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
defined('BASE_URL') || define('BASE_URL', '/online-book-resale');
requireAdminLogin();

// ---- NOTE: Admin is READ-ONLY. All order status changes are managed by Sellers. ----
// POST handler for status update has been intentionally removed.

$statusFilter = sanitize($_GET['status'] ?? 'all');
$search       = sanitize($_GET['search'] ?? '');
$page         = max(1, (int)($_GET['page'] ?? 1));
$viewId       = (int)($_GET['id'] ?? 0);

if ($viewId) {
    $order = $conn->query("
        SELECT o.*, u.name AS user_name, u.email AS user_email, u.phone AS user_phone
        FROM orders o
        JOIN users u ON o.user_id = u.id
        WHERE o.id = $viewId
    ")->fetch_assoc();
    if (!$order) { header('Location: ' . SITE_URL . '/admin/orders.php'); exit; }

    $items = $conn->query("
        SELECT oi.*, b.title, b.author, b.seller_id,
               u.name AS seller_name, u.email AS seller_email,
               (SELECT image_name FROM book_images WHERE book_id=b.id LIMIT 1) AS img
        FROM order_items oi
        JOIN books b ON oi.book_id = b.id
        JOIN users u ON b.seller_id = u.id
        WHERE oi.order_id = $viewId
    ")->fetch_all(MYSQLI_ASSOC);
}

$where = ['1=1'];
if ($statusFilter !== 'all') $where[] = "o.status='" . addslashes($statusFilter) . "'";
if ($search) $where[] = "(o.order_number LIKE '%" . addslashes($search) . "%' OR u.name LIKE '%" . addslashes($search) . "%')";
$whereStr = implode(' AND ', $where);

$total  = (int)$conn->query("SELECT COUNT(*) as c FROM orders o JOIN users u ON o.user_id=u.id WHERE $whereStr")->fetch_assoc()['c'];
$pag    = paginate($total, ORDERS_PER_PAGE, $page);
$orders = $conn->query("
    SELECT o.*, u.name AS user_name
    FROM orders o JOIN users u ON o.user_id = u.id
    WHERE $whereStr
    ORDER BY o.created_at DESC
    LIMIT " . ORDERS_PER_PAGE . " OFFSET " . $pag['offset']
)->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Orders — Read Only';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-wrapper">
<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
<div class="admin-content">
    <div class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm" id="sidebarToggle" style="color:#d4af37;"><i class="bi bi-list fs-4"></i></button>
            <h6 class="mb-0 fw-bold" style="color:var(--text-primary)">Orders Management</h6>
        </div>
        <a href="<?= SITE_URL ?>/admin/logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
    </div>

    <div class="admin-page-content">
    <?php if ($viewId && isset($order)): ?>
    <!-- ============ ORDER DETAIL VIEW ============ -->
    <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
        <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-outline-gold btn-sm"><i class="bi bi-arrow-left me-2"></i>Back</a>
        <h4 class="fw-bold mb-0" style="color:var(--text-primary)">Order: <?= sanitize($order['order_number']) ?></h4>
        <?= statusBadge($order['status']) ?>
    </div>

    <!-- Admin read-only notice -->
    <div class="alert alert-info d-flex align-items-center gap-2 mb-4 py-2">
        <i class="bi bi-info-circle-fill fs-5"></i>
        <div>
            <strong>Read-Only View.</strong> Order status is managed by the <strong>Seller</strong>.
            Sellers update orders from their <em>My Sales</em> dashboard. Buyers confirm delivery.
        </div>
    </div>

    <div class="row g-4">
        <!-- Left: Items -->
        <div class="col-md-8">
            <div class="glass-card p-4 mb-4">
                <h6 class="text-gold mb-3"><i class="bi bi-bag me-2"></i>Order Items</h6>
                <?php foreach ($items as $item):
                    $imgUrl = $item['img'] ? UPLOAD_URL . $item['img'] : UPLOAD_URL . DEFAULT_BOOK_IMAGE; ?>
                <div class="d-flex align-items-center gap-3 mb-3 pb-3" style="border-bottom:1px solid var(--border-subtle);">
                    <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= sanitize($item['title']) ?>"
                         style="width:50px;height:65px;object-fit:contain;border-radius:6px;background:#0f0c1a;"
                         onerror="this.src='<?= UPLOAD_URL ?>default_book.png'">
                    <div class="flex-grow-1">
                        <div class="fw-bold" style="color:var(--text-primary)"><?= sanitize($item['title']) ?></div>
                        <small class="text-muted">by <?= sanitize($item['author']) ?> &bull; Qty: <?= (int)$item['quantity'] ?></small><br>
                        <small class="text-muted">Seller: <span class="text-gold"><?= sanitize($item['seller_name']) ?></span>
                            (<?= sanitize($item['seller_email']) ?>)
                        </small>
                    </div>
                    <span class="text-gold fw-bold"><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Order Tracker (read-only display) -->
            <?php
            $steps      = ['pending','confirmed','packed','shipped','delivered'];
            $currentIdx = array_search($order['status'], $steps);
            if ($currentIdx === false) $currentIdx = -1;
            ?>
            <?php if ($order['status'] !== 'cancelled'): ?>
            <div class="glass-card p-4">
                <h6 class="text-gold mb-4"><i class="bi bi-diagram-3 me-2"></i>Order Progress</h6>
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
            </div>
            <?php else: ?>
            <div class="glass-card p-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-x-circle-fill text-danger fs-4"></i>
                    <div>
                        <strong class="text-danger">Order Cancelled</strong>
                        <?php if (!empty($order['cancel_reason'])): ?>
                        <div class="text-muted small mt-1">Reason: <?= sanitize($order['cancel_reason']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Right: Summary + Customer -->
        <div class="col-md-4">
            <div class="glass-card p-4 mb-4">
                <h6 class="text-gold mb-3"><i class="bi bi-receipt me-2"></i>Order Summary</h6>
                <div class="d-flex justify-content-between text-muted mb-2"><span>Subtotal</span><span><?= formatPrice($order['subtotal']) ?></span></div>
                <?php if ((float)$order['discount'] > 0): ?>
                <div class="d-flex justify-content-between text-success mb-2">
                    <span>Discount<?= $order['coupon_code'] ? ' ('.$order['coupon_code'].')' : '' ?></span>
                    <span>-<?= formatPrice($order['discount']) ?></span>
                </div>
                <?php endif; ?>
                <hr class="divider my-2">
                <div class="d-flex justify-content-between fw-bold fs-5" style="color:var(--text-primary)"><span>Total</span><span class="text-gold"><?= formatPrice($order['total']) ?></span></div>
                <div class="mt-2 pt-2" style="border-top:1px solid var(--border-subtle);">
                    <small class="text-muted">Payment: <?= strtoupper($order['payment_method']) ?></small>
                </div>
            </div>

            <div class="glass-card p-4 mb-4">
                <h6 class="text-gold mb-3"><i class="bi bi-person me-2"></i>Buyer</h6>
                <p class="fw-bold mb-1" style="color:var(--text-primary)"><?= sanitize($order['user_name']) ?></p>
                <p class="text-muted small mb-1"><?= sanitize($order['user_email']) ?></p>
                <?php if (!empty($order['user_phone'])): ?><p class="text-muted small mb-2"><i class="bi bi-telephone me-1"></i><?= sanitize($order['user_phone']) ?></p><?php endif; ?>
                <hr class="divider my-2">
                <h6 class="text-gold mb-2 small">Shipping Address</h6>
                <p class="fw-bold mb-1" style="color:var(--text-primary)"><?= sanitize($order['shipping_name']) ?></p>
                <p class="text-muted small mb-1"><?= sanitize($order['shipping_address']) ?>, <?= sanitize($order['shipping_city']) ?>, <?= sanitize($order['shipping_state']) ?> — <?= sanitize($order['shipping_pincode']) ?></p>
                <p class="text-muted small mb-0"><i class="bi bi-telephone me-1"></i><?= sanitize($order['shipping_phone']) ?></p>
            </div>

            <a href="<?= SITE_URL ?>/pages/invoice.php?id=<?= $viewId ?>" target="_blank" class="btn btn-outline-gold w-100">
                <i class="bi bi-download me-2"></i>View / Download Invoice
            </a>
        </div>
    </div>

    <?php else: ?>
    <!-- ============ ORDERS LIST VIEW ============ -->
    <div class="admin-page-header">
        <h2>Orders Management</h2>
        <p>Monitor all orders across the platform. Total: <?= number_format($total) ?>
            <span class="badge" style="background:rgba(212,175,55,0.15);color:#d4af37;font-size:0.7rem;border:1px solid rgba(212,175,55,0.3);">READ ONLY</span>
        </p>
    </div>

    <!-- Status Tabs -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <?php foreach (['all'=>'All','pending'=>'Pending','confirmed'=>'Confirmed','packed'=>'Packed','shipped'=>'Shipped','delivered'=>'Delivered','cancelled'=>'Cancelled'] as $val=>$lbl): ?>
        <a href="?status=<?= $val ?>" class="btn btn-sm <?= $statusFilter===$val?'btn-gold':'btn-outline-gold' ?>"><?= $lbl ?></a>
        <?php endforeach; ?>
    </div>

    <!-- Search -->
    <div class="glass-card p-3 mb-4">
        <form method="GET" class="d-flex gap-3 align-items-center flex-wrap">
            <input type="hidden" name="status" value="<?= $statusFilter ?>">
            <input type="text" name="search" class="form-control"
                   placeholder="Search by order number or buyer name…"
                   value="<?= sanitize($search) ?>" style="max-width:350px;">
            <button type="submit" class="btn btn-gold">Search</button>
            <a href="?status=<?= $statusFilter ?>" class="btn btn-outline-gold">Clear</a>
        </form>
    </div>

    <!-- Table -->
    <div class="admin-table">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o):
                    $itemCount = (int)$conn->query("SELECT COALESCE(SUM(quantity),0) as c FROM order_items WHERE order_id={$o['id']}")->fetch_assoc()['c']; ?>
                <tr>
                    <td><a href="?id=<?= $o['id'] ?>" class="text-gold fw-bold text-decoration-none"><?= sanitize($o['order_number']) ?></a></td>
                    <td style="color:var(--text-primary)"><?= sanitize($o['user_name']) ?></td>
                    <td><span class="badge bg-primary"><?= $itemCount ?></span></td>
                    <td class="text-gold fw-bold"><?= formatPrice($o['total']) ?></td>
                    <td class="text-muted"><?= strtoupper($o['payment_method']) ?></td>
                    <td><?= statusBadge($o['status']) ?></td>
                    <td class="text-muted small"><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="?id=<?= $o['id'] ?>" class="btn btn-outline-gold btn-sm" title="View"><i class="bi bi-eye"></i></a>
                            <a href="<?= SITE_URL ?>/pages/invoice.php?id=<?= $o['id'] ?>" target="_blank" class="btn btn-outline-gold btn-sm" title="Invoice"><i class="bi bi-receipt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($orders)): ?><tr><td colspan="8" class="text-center text-muted py-4">No orders found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?= renderPagination($pag, SITE_URL . '/admin/orders.php?status=' . $statusFilter . '&search=' . urlencode($search)) ?></div>
    <?php endif; ?>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/admin.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
