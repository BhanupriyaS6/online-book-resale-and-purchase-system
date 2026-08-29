<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
defined('BASE_URL') || define('BASE_URL', '/online-book-resale');

// ---- Input sanitization ----
$q     = sanitize($_GET['q'] ?? '');
$catId = (int)($_GET['cat'] ?? 0);
$cond  = sanitize($_GET['condition'] ?? '');
$lang  = sanitize($_GET['language'] ?? '');
// Only apply price if the GET value is a non-empty numeric string
$minP  = (isset($_GET['min_price']) && $_GET['min_price'] !== '') ? (float)$_GET['min_price'] : 0;
$maxP  = (isset($_GET['max_price']) && $_GET['max_price'] !== '') ? (float)$_GET['max_price'] : 99999;
$sort  = sanitize($_GET['sort'] ?? 'latest');
$page  = max(1, (int)($_GET['page'] ?? 1));


// ---- Build WHERE clause ----
$where  = ["b.status='approved'", 'b.quantity > 0'];
$params = [];
$types  = '';
if ($q)    { $where[] = '(b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ? OR b.publisher LIKE ?)'; $lq='%'.$q.'%'; $params[]=$lq;$params[]=$lq;$params[]=$lq;$params[]=$lq; $types.='ssss'; }
if ($catId){ $where[] = 'b.category_id=?'; $params[]=$catId; $types.='i'; }
if ($cond) { $where[] = 'b.condition_type=?'; $params[]=$cond; $types.='s'; }
if ($lang) { $where[] = 'b.language=?'; $params[]=$lang; $types.='s'; }
if ($minP > 0)    { $where[] = 'b.selling_price >= ?'; $params[]=$minP; $types.='d'; }
if ($maxP < 99999){ $where[] = 'b.selling_price <= ?'; $params[]=$maxP; $types.='d'; }
$whereStr = implode(' AND ', $where);

// ---- Sorting ----
$orderMap = [
    'latest'     => 'b.created_at DESC',
    'price_asc'  => 'b.selling_price ASC',
    'price_desc' => 'b.selling_price DESC',
    'popular'    => 'b.views DESC',
];
$orderBy = $orderMap[$sort] ?? 'b.created_at DESC';

// ---- Count total ----
$cntStmt = $conn->prepare("SELECT COUNT(*) as c FROM books b JOIN categories c ON b.category_id=c.id JOIN users u ON b.seller_id=u.id WHERE $whereStr");
if ($types) $cntStmt->bind_param($types, ...$params);
$cntStmt->execute();
$total = (int)$cntStmt->get_result()->fetch_assoc()['c'];
$pag   = paginate($total, BOOKS_PER_PAGE, $page);

// ---- Fetch books ----
$sql = "SELECT b.*, c.name as category_name, u.name as seller_name,
        (SELECT image_name FROM book_images WHERE book_id=b.id LIMIT 1) as any_image
        FROM books b JOIN categories c ON b.category_id=c.id JOIN users u ON b.seller_id=u.id
        WHERE $whereStr ORDER BY $orderBy LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$allParams = array_merge($params, [BOOKS_PER_PAGE, $pag['offset']]);
$allTypes  = $types . 'ii';
$stmt->bind_param($allTypes, ...$allParams);
$stmt->execute();
$books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// ---- Fetch all categories for sidebar ----
$allCats = $conn->query("SELECT c.*, COUNT(b.id) as cnt FROM categories c LEFT JOIN books b ON b.category_id=c.id AND b.status='approved' GROUP BY c.id ORDER BY c.name")->fetch_all(MYSQLI_ASSOC);

// ---- Identify active category name ----
$activeCatName = '';
if ($catId) {
    foreach ($allCats as $ac) {
        if ((int)$ac['id'] === $catId) { $activeCatName = $ac['name']; break; }
    }
}

// ---- Helper: build URL removing a specific filter ----
function removeFilterUrl(string $param): string {
    $p = $_GET;
    if ($param === 'price') { unset($p['min_price'], $p['max_price']); }
    else { unset($p[$param]); }
    unset($p['page']);
    return SITE_URL . '/pages/books.php' . ($p ? '?' . http_build_query($p) : '');
}

// ---- Count active filters ----
$activeFiltersCount = ($catId ? 1 : 0) + ($cond ? 1 : 0) + ($lang ? 1 : 0) + (($minP > 0 || $maxP < 99999) ? 1 : 0);

$pageTitle = 'Browse Books' . ($q ? " – $q" : '');
$pageDesc  = 'Browse and filter used & new books by category, condition, language and price on BookResale.';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<!-- ========== LOADING OVERLAY ========== -->
<div id="filterLoadingOverlay">
    <div class="filter-loading-inner">
        <div class="filter-spinner"></div>
        <span class="mt-3 fw-semibold" data-i18n="loading">Loading…</span>
    </div>
</div>

<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb breadcrumb-dark">
            <li class="breadcrumb-item"><a href="<?= SITE_URL ?>" data-i18n="home">Home</a></li>
            <li class="breadcrumb-item active" data-i18n="browse_books">Browse Books</li>
        </ol>
    </nav>
    <?= renderFlash() ?>

    <!-- Mobile Filter Toggle -->
    <button class="btn btn-outline-gold d-lg-none w-100 mb-3 mobile-filter-toggle" id="mobileFilterToggle" type="button">
        <i class="bi bi-funnel me-2"></i><span data-i18n="show_filters">Show Filters</span>
        <?php if ($activeFiltersCount > 0): ?>
        <span class="badge bg-gold text-dark ms-2"><?= $activeFiltersCount ?></span>
        <?php endif; ?>
    </button>

    <div class="row g-4">
        <!-- ======== FILTER SIDEBAR ======== -->
        <div class="col-lg-3" id="filterSidebarCol">
            <div class="filter-card sticky-lg-top" id="filterSidebar" style="top:80px;">
                <form method="GET" id="filterForm">

                    <!--
                        KEY FIX: Always carry the current sort value in the filter form.
                        Without this, clicking a filter radio auto-submits the form and
                        drops the ?sort= param from the URL, resetting sort to 'latest'.
                    -->
                    <?php if ($q): ?>
                    <input type="hidden" name="q" value="<?= sanitize($q) ?>">
                    <?php endif; ?>
                    <input type="hidden" name="sort" id="filterSortCarry" value="<?= sanitize($sort) ?>">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0" style="color:var(--text-primary)">
                            <i class="bi bi-funnel me-2 text-gold"></i><span data-i18n="filters">Filters</span>
                        </h5>
                        <?php if ($activeFiltersCount > 0): ?>
                        <a href="<?= SITE_URL ?>/pages/books.php<?= $q ? '?q='.urlencode($q) : '' ?><?= ($sort !== 'latest') ? ($q ? '&' : '?').'sort='.$sort : '' ?>"
                           class="btn btn-sm btn-outline-danger px-2 py-1">
                            <i class="bi bi-x-circle me-1"></i><span data-i18n="clear">Clear</span>
                        </a>
                        <?php endif; ?>
                    </div>

                    <!-- ---- Category ---- -->
                    <div class="mb-4">
                        <div class="filter-title" data-i18n="category">Category</div>
                        <div class="filter-scroll">
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="cat" value="" id="catAll"
                                       <?= !$catId ? 'checked' : '' ?> onchange="submitFilter(this.form)">
                                <label class="form-check-label" for="catAll" data-i18n="all_categories">All Categories</label>
                            </div>
                            <?php foreach ($allCats as $c): ?>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="cat" value="<?= (int)$c['id'] ?>"
                                       id="cat<?= (int)$c['id'] ?>" <?= $catId === (int)$c['id'] ? 'checked' : '' ?>
                                       onchange="submitFilter(this.form)">
                                <label class="form-check-label" for="cat<?= (int)$c['id'] ?>">
                                    <?= sanitize($c['name']) ?> <span class="text-gold">(<?= (int)$c['cnt'] ?>)</span>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- ---- Condition ---- -->
                    <div class="mb-4">
                        <div class="filter-title" data-i18n="condition">Condition</div>
                        <?php foreach (['' => 'Any Condition', 'New' => 'New', 'Like New' => 'Like New', 'Good' => 'Good', 'Acceptable' => 'Acceptable', 'Old' => 'Old'] as $val => $label): ?>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="radio" name="condition"
                                   value="<?= $val ?>" id="cond_<?= $val ? str_replace(' ', '_', $val) : 'any' ?>"
                                   <?= $cond === $val ? 'checked' : '' ?> onchange="submitFilter(this.form)">
                            <label class="form-check-label" for="cond_<?= $val ? str_replace(' ', '_', $val) : 'any' ?>">
                                <?= htmlspecialchars($label) ?>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- ---- Price Range ---- -->
                    <div class="mb-4">
                        <div class="filter-title" data-i18n="price_range">Price Range (₹)</div>
                        <div class="d-flex gap-2 mb-2">
                            <input type="number" name="min_price" class="form-control form-control-sm"
                                   placeholder="Min ₹" min="0" value="<?= $minP > 0 ? (int)$minP : '' ?>">
                            <input type="number" name="max_price" class="form-control form-control-sm"
                                   placeholder="Max ₹" min="0" value="<?= $maxP < 99999 ? (int)$maxP : '' ?>">
                        </div>
                        <button type="submit" class="btn btn-gold btn-sm w-100" onclick="showFilterLoading()">
                            <data-i18n="apply_price">Apply Price</data-i18n>
                        </button>
                    </div>

                    <!-- ---- Language ---- -->
                    <div class="mb-0">
                        <div class="filter-title" data-i18n="language">Language</div>
                        <?php
                        $languages = [
                            ''          => 'Any',
                            'English'   => 'English',
                            'Hindi'     => 'Hindi',
                            'Marathi'   => 'Marathi',
                            'Tamil'     => 'Tamil',
                            'Telugu'    => 'Telugu',
                            'Bengali'   => 'Bengali',
                            'Kannada'   => 'Kannada',
                            'Gujarati'  => 'Gujarati',
                            'Malayalam' => 'Malayalam',
                            'Punjabi'   => 'Punjabi',
                        ];
                        foreach ($languages as $val => $label): ?>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="radio" name="language"
                                   value="<?= $val ?>" id="lang_<?= $val ? strtolower($val) : 'any' ?>"
                                   <?= $lang === $val ? 'checked' : '' ?> onchange="submitFilter(this.form)">
                            <label class="form-check-label" for="lang_<?= $val ? strtolower($val) : 'any' ?>">
                                <?= htmlspecialchars($label) ?>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>

                </form>

                <!-- Clear All (outside form to avoid accidental submit) -->
                <div class="mt-3">
                    <a href="<?= SITE_URL ?>/pages/books.php<?= $q ? '?q='.urlencode($q) : '' ?><?= ($sort !== 'latest') ? ($q ? '&' : '?').'sort='.$sort : '' ?>"
                       class="btn btn-outline-gold btn-sm w-100">
                        <i class="bi bi-x-circle me-1"></i><span data-i18n="clear_all_filters">Clear All Filters</span>
                    </a>
                </div>
            </div>
        </div><!-- /col-lg-3 -->

        <!-- ======== BOOKS GRID ======== -->
        <div class="col-lg-9">

            <!-- Top Bar: Heading + Sort -->
            <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold mb-0" style="color:var(--text-primary)">
                        <?php if ($q): ?>
                            <span data-i18n="results_for">Results for</span> "<?= sanitize($q) ?>"
                        <?php elseif ($activeCatName): ?>
                            <?= sanitize($activeCatName) ?>
                        <?php else: ?>
                            <span data-i18n="all_books">All Books</span>
                        <?php endif; ?>
                    </h4>
                    <small class="text-muted"><?= number_format($total) ?> <span data-i18n="books_found">books found</span></small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small" data-i18n="sort_by">Sort by:</span>
                    <select class="form-select form-select-sm sort-select" style="width:180px;" id="sortSelect"
                            onchange="updateSort(this.value)">
                        <option value="latest"     <?= $sort === 'latest'     ? 'selected' : '' ?>>Latest First</option>
                        <option value="price_asc"  <?= $sort === 'price_asc'  ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                        <option value="popular"    <?= $sort === 'popular'    ? 'selected' : '' ?>>Most Popular</option>
                    </select>
                </div>
            </div>

            <!-- Active Filter Badges -->
            <?php if ($activeFiltersCount > 0): ?>
            <div class="active-filters mb-3">
                <span class="text-muted small me-1" data-i18n="active_filters">Active filters:</span>
                <?php if ($catId && $activeCatName): ?>
                <a href="<?= removeFilterUrl('cat') ?>" class="filter-badge">
                    <i class="bi bi-grid-3x3-gap me-1"></i><?= sanitize($activeCatName) ?><i class="bi bi-x ms-1"></i>
                </a>
                <?php endif; ?>
                <?php if ($cond): ?>
                <a href="<?= removeFilterUrl('condition') ?>" class="filter-badge">
                    <i class="bi bi-bookmark me-1"></i><?= sanitize($cond) ?><i class="bi bi-x ms-1"></i>
                </a>
                <?php endif; ?>
                <?php if ($lang): ?>
                <a href="<?= removeFilterUrl('language') ?>" class="filter-badge">
                    <i class="bi bi-translate me-1"></i><?= sanitize($lang) ?><i class="bi bi-x ms-1"></i>
                </a>
                <?php endif; ?>
                <?php if ($minP > 0 || $maxP < 99999): ?>
                <a href="<?= removeFilterUrl('price') ?>" class="filter-badge">
                    <i class="bi bi-currency-rupee me-1"></i>
                    <?= $minP > 0 ? '₹'.(int)$minP : '' ?><?= ($minP > 0 && $maxP < 99999) ? '–' : '' ?><?= $maxP < 99999 ? '₹'.(int)$maxP : '' ?>
                    <i class="bi bi-x ms-1"></i>
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- ---- Empty State ---- -->
            <?php if (empty($books)): ?>
            <div class="books-empty-state">
                <div class="empty-state-glow"></div>
                <i class="bi bi-search empty-state-icon"></i>
                <h4 class="mt-4 fw-bold" style="color:var(--text-primary)" data-i18n="no_books_found">No books found</h4>
                <p class="text-muted mb-4" data-i18n="try_adjusting">Try adjusting your search or filters to find what you're looking for.</p>
                <?php if ($activeFiltersCount > 0 || $q): ?>
                <a href="<?= SITE_URL ?>/pages/books.php" class="btn btn-gold px-4">
                    <i class="bi bi-grid me-1"></i><span data-i18n="browse_all">Browse All Books</span>
                </a>
                <?php endif; ?>
            </div>

            <!-- ---- Books Grid ---- -->
            <?php else: ?>
            <div class="row g-4" id="booksGrid">
                <?php foreach ($books as $book):
                    $imgUrl = $book['any_image'] ? UPLOAD_URL . $book['any_image'] : UPLOAD_URL . DEFAULT_BOOK_IMAGE;
                    $rating = getAvgRating($book['id'], $conn);
                    $disc   = ($book['original_price'] > 0)
                              ? round((($book['original_price'] - $book['selling_price']) / $book['original_price']) * 100)
                              : 0;
                ?>
                <div class="col-sm-6 col-xl-4">
                    <div class="book-card">
                        <div class="book-card-img-wrapper">
                            <?php if ($disc >= 10): ?>
                            <div class="book-card-badge"><span class="discount-badge"><?= $disc ?>% OFF</span></div>
                            <?php endif; ?>
                            <a href="<?= SITE_URL ?>/pages/book_details.php?id=<?= (int)$book['id'] ?>">
                                <img src="<?= htmlspecialchars($imgUrl) ?>"
                                     alt="<?= sanitize($book['title']) ?>"
                                     class="book-card-img" loading="lazy"
                                     onerror="this.src='<?= UPLOAD_URL ?>default_book.png'">
                            </a>
                            <div style="position:absolute;top:10px;right:10px;"><?= conditionBadge($book['condition_type']) ?></div>
                            <?php if ((int)$book['views'] > 0): ?>
                            <div class="book-views-badge">
                                <i class="bi bi-eye-fill me-1"></i><?= number_format((int)$book['views']) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="book-card-body">
                            <small class="text-gold"><?= sanitize($book['category_name']) ?></small>
                            <h3 class="book-card-title mt-1">
                                <a href="<?= SITE_URL ?>/pages/book_details.php?id=<?= (int)$book['id'] ?>"
                                   class="text-decoration-none" style="color:inherit;"><?= sanitize($book['title']) ?></a>
                            </h3>
                            <p class="book-card-author mb-1"><?= sanitize($book['author']) ?></p>
                            <?php if (!empty($book['language']) && $book['language'] !== 'English'): ?>
                            <small class="text-muted d-block mb-1">
                                <i class="bi bi-translate me-1 text-gold"></i><?= sanitize($book['language']) ?>
                            </small>
                            <?php endif; ?>
                            <div class="d-flex align-items-center gap-1 mb-2">
                                <?= renderStars($rating['avg']) ?>
                                <small class="text-muted ms-1">(<?= (int)$rating['count'] ?>)</small>
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="book-card-price"><?= formatPrice($book['selling_price']) ?></span>
                                <?php if ((float)$book['original_price'] > 0): ?>
                                <span class="book-card-original"><?= formatPrice($book['original_price']) ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if ($book['is_negotiable']): ?>
                            <small class="text-success"><i class="bi bi-chat-dots me-1"></i>Negotiable</small>
                            <?php endif; ?>
                            <div class="book-card-actions">
                                <a href="<?= SITE_URL ?>/pages/book_details.php?id=<?= (int)$book['id'] ?>"
                                   class="btn btn-gold btn-sm flex-grow-1">
                                    <i class="bi bi-eye me-1"></i><span data-i18n="view_details">View Details</span>
                                </a>
                                <button class="wishlist-btn"
                                        onclick="toggleWishlist(<?= (int)$book['id'] ?>, this)"
                                        title="Add to Wishlist">
                                    <i class="bi bi-heart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div><!-- /row#booksGrid -->

            <!-- Pagination -->
            <div class="mt-5">
                <?php
                $qs = http_build_query(array_filter([
                    'q'         => $q ?: null,
                    'cat'       => $catId ?: null,
                    'condition' => $cond ?: null,
                    'language'  => $lang ?: null,
                    'min_price' => $minP > 0 ? $minP : null,
                    'max_price' => $maxP < 99999 ? $maxP : null,
                    'sort'      => $sort !== 'latest' ? $sort : null,
                ]));
                echo renderPagination($pag, SITE_URL . '/pages/books.php?' . $qs);
                ?>
            </div>

            <?php endif; ?>
        </div><!-- /col-lg-9 -->
    </div><!-- /row -->
</div><!-- /container -->

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<script>
// ================================================================
// Books Page — Filtering, Sorting, Mobile Sidebar
// ================================================================

/** Show the full-page loading overlay */
function showFilterLoading() {
    document.getElementById('filterLoadingOverlay').classList.add('active');
}

/**
 * Called by filter radio buttons (onchange="submitFilter(this.form)").
 * Syncs the hidden sort field so sort is not lost on filter change.
 */
function submitFilter(form) {
    const sortEl  = document.getElementById('sortSelect');
    const carryEl = document.getElementById('filterSortCarry');
    if (sortEl && carryEl) carryEl.value = sortEl.value;
    showFilterLoading();
    if (form) form.submit();
}

/**
 * Called by the Sort <select> onchange.
 * Updates ?sort= in the URL and navigates — preserving all other params.
 */
function updateSort(value) {
    showFilterLoading();
    const u = new URL(window.location.href);
    u.searchParams.set('sort', value);
    u.searchParams.delete('page');
    window.location.href = u.toString();
}

// ---- Hide overlay if user navigates back (bfcache restore) ----
window.addEventListener('pageshow', function (e) {
    if (e.persisted) {
        document.getElementById('filterLoadingOverlay').classList.remove('active');
    }
});

// ---- Mobile Filter Sidebar Toggle ----
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn    = document.getElementById('mobileFilterToggle');
    const sidebarCol   = document.getElementById('filterSidebarCol');
    const MOBILE_BP    = 992; // matches Bootstrap lg breakpoint

    function applyMobileState() {
        if (window.innerWidth < MOBILE_BP) {
            sidebarCol.classList.add('filter-sidebar-hidden');
            toggleBtn.style.display = '';
        } else {
            sidebarCol.classList.remove('filter-sidebar-hidden');
            toggleBtn.style.display = 'none';
        }
    }
    applyMobileState();
    window.addEventListener('resize', applyMobileState);

    toggleBtn.addEventListener('click', function () {
        const hidden = sidebarCol.classList.toggle('filter-sidebar-hidden');
        const icon   = hidden ? 'bi-funnel' : 'bi-x-circle';
        const lbl    = hidden ? (window.__t ? window.__t('show_filters') : 'Show Filters')
                               : (window.__t ? window.__t('hide_filters') : 'Hide Filters');
        toggleBtn.innerHTML = `<i class="bi ${icon} me-2"></i>${lbl}<?php if ($activeFiltersCount > 0): ?> <span class="badge bg-gold text-dark ms-2"><?= $activeFiltersCount ?></span><?php endif; ?>`;
    });
});
</script>
