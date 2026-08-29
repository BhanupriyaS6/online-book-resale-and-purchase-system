<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/city_state_map.php';
defined('BASE_URL') || define('BASE_URL', '/online-book-resale');
requireUserLogin();
$userId = (int)$_SESSION['user_id'];
$user = getCurrentUser($conn);

// Buy Now mode
$buyNowId = (int)($_GET['buy_now'] ?? 0);
$cartItems = [];
if ($buyNowId) {
    $bStmt = $conn->prepare("SELECT b.*,(SELECT image_name FROM book_images WHERE book_id=b.id LIMIT 1) as img FROM books b WHERE b.id=? AND b.status='approved' AND b.quantity>0");
    $bStmt->bind_param('i',$buyNowId); $bStmt->execute();
    $bk = $bStmt->get_result()->fetch_assoc();
    if ($bk) $cartItems = [['id'=>0,'book_id'=>$bk['id'],'title'=>$bk['title'],'author'=>$bk['author'],'selling_price'=>$bk['selling_price'],'quantity'=>1,'img'=>$bk['img'],'stock'=>$bk['quantity'],'condition_type'=>$bk['condition_type']]];
} else {
    $cartItems = $conn->query("SELECT c.*, b.title, b.author, b.selling_price, b.quantity as stock, b.condition_type, (SELECT image_name FROM book_images WHERE book_id=b.id LIMIT 1) as img FROM cart c JOIN books b ON c.book_id=b.id WHERE c.user_id=$userId AND b.status='approved' AND b.quantity>0")->fetch_all(MYSQLI_ASSOC);
}
if (empty($cartItems)) { setFlash('error','Your cart is empty.'); header('Location: ' . SITE_URL . '/pages/books.php'); exit; }

$subtotal = array_sum(array_map(fn($i)=>$i['selling_price']*$i['quantity'],$cartItems));
$couponDiscount = !$buyNowId ? ($_SESSION['coupon_discount'] ?? 0) : 0;
$couponCode = !$buyNowId ? ($_SESSION['coupon_code'] ?? '') : '';
$total = max(0, $subtotal - $couponDiscount);

// Build city list for dropdown (sorted)
$allCities = getAllCityNames();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipName  = sanitize($_POST['shipping_name']  ?? '');
    $shipEmail = sanitize($_POST['shipping_email'] ?? '');
    $shipPhone = sanitize($_POST['shipping_phone'] ?? '');
    $shipAddr  = sanitize($_POST['shipping_address'] ?? '');
    $shipCity  = sanitize($_POST['shipping_city']  ?? '');
    $shipState = sanitize($_POST['shipping_state'] ?? '');
    $shipPin   = sanitize($_POST['shipping_pincode'] ?? '');
    $shipCountry = sanitize($_POST['shipping_country'] ?? 'India');
    $delivery  = sanitize($_POST['delivery_instructions'] ?? '');
    $payMethod = sanitize($_POST['payment_method'] ?? 'cod');

    // ── Basic field validation ──────────────────────────────
    if (!$shipName || !$shipEmail || !$shipPhone || !$shipAddr || !$shipCity || !$shipState || !$shipPin) {
        $error = 'Please fill all required shipping details.';
    }
    // ── Backend city→state validation ──────────────────────
    elseif (!isValidCityState($shipCity, $shipState)) {
        $lookup = getCityStateCountry($shipCity);
        $expectedState = $lookup ? $lookup['state'] : 'unknown';
        $error = "Invalid city/state combination: the state for <strong>" . htmlspecialchars($shipCity) . "</strong> must be <strong>" . htmlspecialchars($expectedState) . "</strong>, not <strong>" . htmlspecialchars($shipState) . "</strong>.";
    }
    else {
        // ── Canonicalise state/country from mapping if known ──
        $lookup = getCityStateCountry($shipCity);
        if ($lookup) {
            $shipState   = $lookup['state'];
            $shipCountry = $lookup['country'];
        }

        $orderNum = generateOrderNumber();
        $stmt = $conn->prepare("INSERT INTO orders (order_number,user_id,shipping_name,shipping_email,shipping_phone,shipping_address,shipping_city,shipping_state,shipping_pincode,delivery_instructions,subtotal,discount,coupon_code,total,payment_method) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sissssssssddsds',$orderNum,$userId,$shipName,$shipEmail,$shipPhone,$shipAddr,$shipCity,$shipState,$shipPin,$delivery,$subtotal,$couponDiscount,$couponCode,$total,$payMethod);
        if ($stmt->execute()) {
            $orderId = $conn->insert_id;
            foreach ($cartItems as $item) {
                $ois = $conn->prepare("INSERT INTO order_items (order_id,book_id,quantity,price) VALUES (?,?,?,?)");
                $ois->bind_param('iiid',$orderId,$item['book_id'],$item['quantity'],$item['selling_price']); $ois->execute();
                $conn->query("UPDATE books SET quantity=quantity-{$item['quantity']} WHERE id={$item['book_id']}");
                $conn->query("UPDATE books SET status='sold' WHERE id={$item['book_id']} AND quantity<=0");
            }
            // Payment
            $txnId = 'TXN' . strtoupper(uniqid());
            $payStatus = ($payMethod === 'cod') ? 'pending' : 'success';
            $pStmt = $conn->prepare("INSERT INTO payments (order_id,user_id,amount,payment_method,transaction_id,status) VALUES (?,?,?,?,?,?)");
            $pStmt->bind_param('iidsss',$orderId,$userId,$total,$payMethod,$txnId,$payStatus); $pStmt->execute();
            // Clear cart
            if (!$buyNowId) {
                $conn->query("DELETE FROM cart WHERE user_id=$userId");
                unset($_SESSION['coupon_code'],$_SESSION['coupon_discount']);
            }
            // Notify buyer
            addNotification(
                $userId,
                'Order Placed!',
                "Your order $orderNum has been placed successfully. The seller will confirm it soon.",
                'success',
                BASE_URL . '/user/orders.php?id=' . $orderId
            );
            // Notify each unique seller
            $sellerNotifStmt = $conn->prepare("
                SELECT DISTINCT b.seller_id, b.title
                FROM order_items oi
                JOIN books b ON b.id = oi.book_id
                WHERE oi.order_id = ?
            ");
            $sellerNotifStmt->bind_param('i', $orderId);
            $sellerNotifStmt->execute();
            $sellerNotifRows = $sellerNotifStmt->get_result()->fetch_all(MYSQLI_ASSOC);
            foreach ($sellerNotifRows as $sn) {
                addNotification(
                    (int)$sn['seller_id'],
                    'New Order Received! 🛒',
                    "A buyer has ordered \"" . htmlspecialchars_decode($sn['title']) . "\". Order: $orderNum. Please confirm it in My Sales.",
                    'success',
                    BASE_URL . '/user/seller_orders.php?id=' . $orderId
                );
            }
            if ($couponCode) $conn->query("UPDATE coupons SET used_count=used_count+1 WHERE code='" . $conn->real_escape_string($couponCode) . "'");
            header('Location: ' . SITE_URL . '/pages/order_confirmation.php?id=' . $orderId); exit;
        } else { $error = 'Order placement failed. Please try again.'; }
    }
}

// Pre-fill from user profile
$prefillCity    = sanitize($user['city']    ?? '');
$prefillState   = sanitize($user['state']   ?? '');
$prefillPincode = sanitize($user['pincode'] ?? '');

// If profile city is in our mapping, use the canonical state
$profileLookup = getCityStateCountry($prefillCity);
if ($profileLookup) {
    $prefillState = $profileLookup['state'];
}

$pageTitle = 'Checkout';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<!-- city_state_map.js must be loaded before the inline script below -->
<script src="<?= BASE_URL ?>/assets/js/city_state_map.js"></script>

<div class="container py-5">
    <h4 class="text-white fw-bold mb-4"><i class="bi bi-bag-check me-2 text-gold"></i>Checkout</h4>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST" class="needs-validation" novalidate id="checkoutForm">
        <div class="row g-4">
            <div class="col-lg-7">
                <!-- Shipping -->
                <div class="checkout-step">
                    <h5 class="text-white fw-bold mb-4"><i class="bi bi-geo-alt me-2 text-gold"></i>Shipping Address</h5>
                    <div class="row g-3">

                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label class="form-label" for="shipping_name">Full Name *</label>
                            <input type="text" id="shipping_name" name="shipping_name" class="form-control" required
                                   value="<?= sanitize($user['name'] ?? '') ?>">
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="form-label" for="shipping_email">Email *</label>
                            <input type="email" id="shipping_email" name="shipping_email" class="form-control" required
                                   value="<?= sanitize($user['email'] ?? '') ?>">
                        </div>

                        <!-- Phone -->
                        <div class="col-md-6">
                            <label class="form-label" for="shipping_phone">Phone Number *</label>
                            <input type="tel" id="shipping_phone" name="shipping_phone" class="form-control" required
                                   value="<?= sanitize($user['phone'] ?? '') ?>">
                        </div>

                        <!-- Full Address -->
                        <div class="col-12">
                            <label class="form-label" for="shipping_address">Full Address *</label>
                            <textarea id="shipping_address" name="shipping_address" class="form-control" rows="2" required><?= sanitize($user['address'] ?? '') ?></textarea>
                        </div>

                        <!-- City (searchable select) -->
                        <div class="col-md-6">
                            <label class="form-label" for="shipping_city">City *</label>
                            <select id="shipping_city" name="shipping_city" class="form-select" required>
                                <option value="">— Select City —</option>
                                <?php foreach ($allCities as $cityOption): ?>
                                    <option value="<?= htmlspecialchars($cityOption) ?>"
                                        <?= ($prefillCity && strtolower(trim($cityOption)) === strtolower(trim($prefillCity))) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cityOption) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <!-- Badge shown by JS -->
                            <div id="cityStateBadge" class="mt-1 small" style="display:none;"></div>
                        </div>

                        <!-- State (auto-filled, readonly) -->
                        <div class="col-md-6">
                            <label class="form-label" for="shipping_state">
                                State *
                                <span class="text-muted small ms-1" id="stateAutoLabel">(auto-selected)</span>
                            </label>
                            <input type="text" id="shipping_state" name="shipping_state"
                                   class="form-control city-state-autofilled"
                                   readonly placeholder="Auto-filled based on city"
                                   value="<?= htmlspecialchars($prefillState) ?>" required>
                        </div>

                        <!-- PIN Code -->
                        <div class="col-md-6">
                            <label class="form-label" for="shipping_pincode">PIN Code *</label>
                            <input type="text" id="shipping_pincode" name="shipping_pincode"
                                   class="form-control" pattern="[0-9]{6}" required
                                   value="<?= htmlspecialchars($prefillPincode) ?>">
                        </div>

                        <!-- Country (auto-filled, readonly) -->
                        <div class="col-md-6">
                            <label class="form-label" for="shipping_country">Country</label>
                            <input type="text" id="shipping_country" name="shipping_country"
                                   class="form-control city-state-autofilled"
                                   readonly value="India">
                        </div>

                        <!-- Delivery Instructions -->
                        <div class="col-12">
                            <label class="form-label" for="delivery_instructions">Delivery Instructions (optional)</label>
                            <input type="text" id="delivery_instructions" name="delivery_instructions"
                                   class="form-control" placeholder="e.g. Leave at door, call before delivery">
                        </div>

                    </div>
                </div>

                <!-- Payment -->
                <div class="checkout-step">
                    <h5 class="text-white fw-bold mb-4"><i class="bi bi-credit-card me-2 text-gold"></i>Payment Method</h5>
                    <div class="row g-3">
                        <?php $methods=[['cod','bi-cash-coin','Cash on Delivery','Pay when your books arrive'],['upi','bi-phone','UPI Payment','Google Pay, PhonePe, Paytm'],['credit_card','bi-credit-card','Credit Card','Visa, Mastercard (Demo)'],['debit_card','bi-credit-card-2-front','Debit Card','All major banks (Demo)']]; ?>
                        <?php foreach ($methods as $i=>[$val,$icon,$label,$sub]): ?>
                        <div class="col-md-6">
                            <label class="payment-method-card w-100 <?= $i===0?'selected':'' ?>" onclick="selectPayment(this,'<?= $val ?>')">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi <?= $icon ?> fs-3 text-gold"></i>
                                    <div>
                                        <div class="text-white fw-bold"><?= $label ?></div>
                                        <small class="text-muted"><?= $sub ?></small>
                                    </div>
                                    <input type="radio" name="payment_method" value="<?= $val ?>" class="ms-auto" <?= $i===0?'checked':'' ?>>
                                </div>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- UPI details (hidden by default) -->
                    <div id="upiDetails" class="mt-3 d-none">
                        <div class="glass-card p-3">
                            <label class="form-label">UPI ID</label>
                            <input type="text" class="form-control" placeholder="yourname@upi" id="upiInput">
                            <small class="text-muted">Enter your UPI ID to simulate payment</small>
                        </div>
                    </div>
                    <!-- Card details (hidden) -->
                    <div id="cardDetails" class="mt-3 d-none">
                        <div class="glass-card p-3">
                            <div class="alert alert-info py-2"><i class="bi bi-info-circle me-2"></i>Demo mode - no real payment processed</div>
                            <div class="row g-2">
                                <div class="col-12"><input type="text" class="form-control" placeholder="Card Number: 4111 1111 1111 1111" maxlength="19"></div>
                                <div class="col-6"><input type="text" class="form-control" placeholder="MM/YY"></div>
                                <div class="col-6"><input type="text" class="form-control" placeholder="CVV"></div>
                                <div class="col-12"><input type="text" class="form-control" placeholder="Cardholder Name"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-5">
                <div class="glass-card p-4 position-sticky" style="top:90px;">
                    <h5 class="text-white fw-bold mb-4"><i class="bi bi-receipt me-2 text-gold"></i>Order Summary</h5>
                    <?php foreach ($cartItems as $item):
                        $imgUrl = $item['img'] ? UPLOAD_URL . $item['img'] : UPLOAD_URL . DEFAULT_BOOK_IMAGE; ?>
                    <div class="d-flex gap-3 mb-3 align-items-center">
                        <img src="<?= $imgUrl ?>" style="width:50px;height:65px;object-fit:contain;border-radius:6px;background:#0f0c1a;" onerror="this.src='<?= UPLOAD_URL ?>default_book.png'">
                        <div class="flex-grow-1">
                            <div class="text-white small fw-bold"><?= sanitize($item['title']) ?></div>
                            <small class="text-muted">Qty: <?= $item['quantity'] ?></small>
                        </div>
                        <span class="text-gold fw-bold"><?= formatPrice($item['selling_price']*$item['quantity']) ?></span>
                    </div>
                    <?php endforeach; ?>
                    <hr class="divider">
                    <div class="d-flex justify-content-between text-muted mb-2"><span>Subtotal</span><span><?= formatPrice($subtotal) ?></span></div>
                    <div class="d-flex justify-content-between text-success mb-2"><span>Delivery</span><span>FREE</span></div>
                    <?php if ($couponDiscount > 0): ?><div class="d-flex justify-content-between text-success mb-2"><span>Coupon (<?= sanitize($couponCode) ?>)</span><span>-<?= formatPrice($couponDiscount) ?></span></div><?php endif; ?>
                    <hr class="divider">
                    <div class="d-flex justify-content-between mb-4"><span class="text-white fw-bold fs-5">Total</span><span class="text-gold fw-bold fs-5"><?= formatPrice($total) ?></span></div>
                    <button type="submit" class="btn btn-gold w-100 py-3 fw-bold fs-6" id="placeOrderBtn">
                        <i class="bi bi-bag-check me-2"></i>Place Order (<?= formatPrice($total) ?>)
                    </button>
                    <p class="text-muted small text-center mt-2 mb-0"><i class="bi bi-shield-check me-1 text-gold"></i>Safe &amp; Secure Checkout</p>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
/* Auto-filled state/country fields styling */
.city-state-autofilled {
    background: rgba(212, 175, 55, 0.07) !important;
    border-color: rgba(212, 175, 55, 0.4) !important;
    color: #e0d6b8 !important;
    cursor: default;
}
.city-state-unknown {
    border-color: rgba(245, 158, 11, 0.5) !important;
}
#stateAutoLabel { transition: opacity 0.2s; }
</style>

<script>
/* ============================================================
   Checkout — City → State → Country auto-fill
   Depends on: city_state_map.js (loaded above)
   ============================================================ */
(function () {
    var cityEl    = document.getElementById('shipping_city');
    var stateEl   = document.getElementById('shipping_state');
    var countryEl = document.getElementById('shipping_country');
    var badgeEl   = document.getElementById('cityStateBadge');
    var autoLabel = document.getElementById('stateAutoLabel');

    function updateStateFromCity() {
        CityStateMap.autoFill(cityEl, stateEl, countryEl, badgeEl);

        // Adjust the "(auto-selected)" label visibility
        if (stateEl.readOnly) {
            autoLabel.style.opacity = '1';
        } else {
            autoLabel.style.opacity = '0.4';
        }
    }

    if (cityEl && stateEl) {
        cityEl.addEventListener('change', updateStateFromCity);
        // Trigger immediately for pre-filled city (profile data)
        if (cityEl.value) updateStateFromCity();
    }
})();

/* ---- Payment method selection ---- */
function selectPayment(card, value) {
    document.querySelectorAll('.payment-method-card').forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');
    document.querySelectorAll('[name="payment_method"]').forEach(r => r.checked = r.value === value);
    document.getElementById('upiDetails').classList.toggle('d-none', value !== 'upi');
    document.getElementById('cardDetails').classList.toggle('d-none', !['credit_card','debit_card'].includes(value));
}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
