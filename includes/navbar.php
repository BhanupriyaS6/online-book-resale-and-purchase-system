<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../includes/functions.php';

$cartCount    = 0;
$notifCount   = 0;
$navUserPhoto = UPLOAD_URL . DEFAULT_USER_IMAGE;

if (isLoggedIn()) {
    $uid        = (int)$_SESSION['user_id'];
    $cartCount  = getCartCount($uid, $conn);
    $notifCount = getUnreadNotifications($uid, $conn);

    $navStmt = $conn->prepare("SELECT profile_photo FROM users WHERE id=? LIMIT 1");
    $navStmt->bind_param('i', $uid);
    $navStmt->execute();
    $navRow = $navStmt->get_result()->fetch_assoc();
    if ($navRow && !empty($navRow['profile_photo'])) {
        $navUserPhoto = UPLOAD_URL . $navRow['profile_photo'];
    }
}
?>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top site-navbar" id="mainNavbar">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="<?= SITE_URL ?>">
            <i class="bi bi-book-half"></i>
            <span class="brand-text"><?= SITE_NAME ?></span>
        </a>

        <!-- Mobile Toggler -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <!-- Search -->
            <form class="d-flex mx-auto nav-search" action="<?= SITE_URL ?>/pages/books.php" method="GET">
                <div class="input-group">
                    <input class="form-control nav-search-input" type="search" name="q"
                           placeholder="Search books, authors, ISBN…"
                           value="<?= isset($_GET['q']) ? sanitize($_GET['q']) : '' ?>"
                           id="navSearchInput" autocomplete="off">
                    <button class="btn btn-gold" type="submit"><i class="bi bi-search"></i></button>
                </div>
                <div class="search-suggestions" id="searchSuggestions"></div>
            </form>

            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <!-- Browse Books -->
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/pages/books.php">
                        <i class="bi bi-grid"></i> <span data-i18n="books">Books</span>
                    </a>
                </li>

                <?php if (isLoggedIn()): ?>
                <!-- Cart -->
                <li class="nav-item">
                    <a class="nav-link position-relative" href="<?= SITE_URL ?>/user/cart.php">
                        <i class="bi bi-cart3"></i> <span data-i18n="cart">Cart</span>
                        <span class="badge bg-gold position-absolute top-0 start-100 translate-middle rounded-pill cart-count-badge"
                              style="<?= $cartCount > 0 ? '' : 'display:none;' ?>"><?= $cartCount ?></span>
                    </a>
                </li>

                <!-- Notifications -->
                <li class="nav-item dropdown">
                    <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown" aria-label="Notifications">
                        <i class="bi bi-bell"></i>
                        <?php if ($notifCount > 0): ?>
                        <span class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill"><?= $notifCount ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end notif-dropdown">
                        <h6 class="dropdown-header" data-i18n="notifications">Notifications</h6>
                        <?php
                        $ns = $conn->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 5");
                        $ns->bind_param('i', $_SESSION['user_id']);
                        $ns->execute();
                        $notifs = $ns->get_result()->fetch_all(MYSQLI_ASSOC);
                        if ($notifs): foreach ($notifs as $n): ?>
                        <a class="dropdown-item <?= $n['is_read'] ? '' : 'unread' ?>" href="<?= htmlspecialchars($n['link'] ?: '#') ?>">
                            <small class="d-block fw-semibold"><?= sanitize($n['title']) ?></small>
                            <small class="text-muted"><?= sanitize($n['message']) ?></small>
                        </a>
                        <?php endforeach; else: ?>
                        <p class="dropdown-item text-muted small mb-0" data-i18n="no_notifications">No notifications yet.</p>
                        <?php endif; ?>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-center small" href="<?= SITE_URL ?>/user/notifications.php" data-i18n="view_all">View All</a>
                    </div>
                </li>

                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                        <img src="<?= htmlspecialchars($navUserPhoto) ?>"
                             alt="User" class="nav-avatar rounded-circle"
                             onerror="this.src='<?= UPLOAD_URL . DEFAULT_USER_IMAGE ?>'">
                        <span><?= sanitize(explode(' ', $_SESSION['user_name'])[0]) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/user/dashboard.php"><i class="bi bi-speedometer2 me-2"></i><span data-i18n="dashboard">Dashboard</span></a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/user/profile.php"><i class="bi bi-person me-2"></i><span data-i18n="my_profile">My Profile</span></a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/user/orders.php"><i class="bi bi-bag me-2"></i><span data-i18n="my_orders">My Orders</span></a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/seller/add_book.php"><i class="bi bi-plus-circle me-2"></i><span data-i18n="sell_book">Sell a Book</span></a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/user/seller_orders.php"><i class="bi bi-shop me-2"></i><span data-i18n="my_sales">My Sales</span></a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/user/wishlist.php"><i class="bi bi-heart me-2"></i><span data-i18n="wishlist">Wishlist</span></a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i><span data-i18n="logout">Logout</span></a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/auth/login.php"><i class="bi bi-person"></i> <span data-i18n="login">Login</span></a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-gold ms-2" href="<?= SITE_URL ?>/auth/register.php" data-i18n="register">Register</a>
                </li>
                <?php endif; ?>

                <!-- ===== LANGUAGE SELECTOR ===== -->
                <li class="nav-item dropdown ms-1">
                    <button class="btn btn-nav-icon dropdown-toggle" id="langToggle"
                            data-bs-toggle="dropdown" aria-label="Language selector"
                            title="Switch language">
                        <i class="bi bi-translate"></i>
                        <span class="lang-label" id="currentLangLabel">EN</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end lang-dropdown">
                        <li>
                            <button class="dropdown-item lang-option <?= '' ?>" onclick="setLanguage('en')" id="langOptEn">
                                <span class="lang-flag">🇬🇧</span> English
                                <i class="bi bi-check-lg ms-auto text-gold" id="langCheckEn"></i>
                            </button>
                        </li>
                        <li>
                            <button class="dropdown-item lang-option" onclick="setLanguage('kn')" id="langOptKn">
                                <span class="lang-flag">🇮🇳</span> ಕನ್ನಡ
                                <i class="bi bi-check-lg ms-auto text-gold" id="langCheckKn" style="display:none;"></i>
                            </button>
                        </li>
                    </ul>
                </li>

                <!-- ===== THEME TOGGLE ===== -->
                <li class="nav-item ms-1">
                    <button class="btn btn-nav-icon theme-toggle-btn" id="themeToggleBtn"
                            onclick="toggleTheme()" aria-label="Toggle dark/light mode"
                            title="Toggle theme">
                        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                    </button>
                </li>

            </ul>
        </div>
    </div>
</nav>
