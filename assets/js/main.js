// ============================================================
// main.js — BookResale Frontend Logic
// ============================================================

// ============================================================
// THEME SYSTEM
// ============================================================

/**
 * Apply theme immediately on script load (before DOMContentLoaded)
 * to prevent flash of wrong theme.
 */
(function initThemeEarly() {
    const saved = localStorage.getItem('bk_theme') || 'dark';
    if (saved === 'light') {
        document.documentElement.classList.add('light-mode-pending');
    }
})();

function initTheme() {
    const saved = localStorage.getItem('bk_theme') || 'dark';
    applyTheme(saved, false);
    document.documentElement.classList.remove('light-mode-pending');
}

function applyTheme(theme, animate = true) {
    const body = document.body;
    if (!animate) body.style.transition = 'none';

    if (theme === 'light') {
        body.classList.add('light-mode');
    } else {
        body.classList.remove('light-mode');
    }

    // Update icon
    const icon = document.getElementById('themeIcon');
    if (icon) {
        if (theme === 'light') {
            icon.className = 'bi bi-brightness-high-fill';
        } else {
            icon.className = 'bi bi-moon-stars-fill';
        }
    }

    if (!animate) {
        // Force a reflow so the transition is re-enabled after frame
        body.offsetHeight; // eslint-disable-line no-unused-expressions
        setTimeout(() => { body.style.transition = ''; }, 50);
    }
}

function toggleTheme() {
    const current = localStorage.getItem('bk_theme') || 'dark';
    const next    = current === 'dark' ? 'light' : 'dark';
    localStorage.setItem('bk_theme', next);
    applyTheme(next, true);
}

// Apply theme early so body styles are ready for CSS
document.addEventListener('DOMContentLoaded', initTheme);


// ============================================================
// LANGUAGE / I18N SYSTEM
// ============================================================

const translations = {
    en: {
        home:             'Home',
        books:            'Books',
        browse_books:     'Browse Books',
        cart:             'Cart',
        wishlist:         'Wishlist',
        dashboard:        'Dashboard',
        my_orders:        'My Orders',
        my_profile:       'My Profile',
        sell_book:        'Sell a Book',
        my_sales:         'My Sales',
        logout:           'Logout',
        login:            'Login',
        register:         'Register',
        notifications:    'Notifications',
        no_notifications: 'No notifications yet.',
        view_all:         'View All',
        filters:          'Filters',
        category:         'Category',
        all_categories:   'All Categories',
        condition:        'Condition',
        price_range:      'Price Range (₹)',
        apply_price:      'Apply Price',
        language:         'Language',
        clear_all_filters:'Clear All Filters',
        clear:            'Clear',
        sort_by:          'Sort by:',
        all_books:        'All Books',
        books_found:      'books found',
        results_for:      'Results for',
        active_filters:   'Active filters:',
        view_details:     'View Details',
        no_books_found:   'No books found',
        try_adjusting:    'Try adjusting your search or filters.',
        browse_all:       'Browse All Books',
        loading:          'Loading…',
        show_filters:     'Show Filters',
        hide_filters:     'Hide Filters',
        add_to_cart:      'Add to Cart',
        buy_now:          'Buy Now',
        search:           'Search',
        profile:          'Profile',
        book_details:     'Book Details',
        price:            'Price',
        checkout:         'Checkout',
        orders:           'Orders',
        seller_dashboard: 'Seller Dashboard',
        buyer_dashboard:  'Buyer Dashboard',
        admin_dashboard:  'Admin Dashboard',
    },
    kn: {
        home:             'ಮುಖ್ಯ ಪುಟ',
        books:            'ಪುಸ್ತಕಗಳು',
        browse_books:     'ಪುಸ್ತಕಗಳನ್ನು ನೋಡಿ',
        cart:             'ಬುಟ್ಟಿ',
        wishlist:         'ಇಷ್ಟಪಟ್ಟ ಪಟ್ಟಿ',
        dashboard:        'ಡ್ಯಾಶ್‌ಬೋರ್ಡ್',
        my_orders:        'ನನ್ನ ಆರ್ಡರ್‌ಗಳು',
        my_profile:       'ನನ್ನ ಪ್ರೊಫೈಲ್',
        sell_book:        'ಪುಸ್ತಕ ಮಾರಾಟ ಮಾಡಿ',
        my_sales:         'ನನ್ನ ಮಾರಾಟ',
        logout:           'ಲಾಗ್ ಔಟ್',
        login:            'ಲಾಗಿನ್',
        register:         'ನೋಂದಾಯಿಸಿ',
        notifications:    'ಅಧಿಸೂಚನೆಗಳು',
        no_notifications: 'ಯಾವುದೇ ಅಧಿಸೂಚನೆ ಇಲ್ಲ.',
        view_all:         'ಎಲ್ಲ ನೋಡಿ',
        filters:          'ಫಿಲ್ಟರ್‌ಗಳು',
        category:         'ವರ್ಗ',
        all_categories:   'ಎಲ್ಲ ವರ್ಗಗಳು',
        condition:        'ಸ್ಥಿತಿ',
        price_range:      'ಬೆಲೆ ವ್ಯಾಪ್ತಿ (₹)',
        apply_price:      'ಬೆಲೆ ಅನ್ವಯಿಸಿ',
        language:         'ಭಾಷೆ',
        clear_all_filters:'ಎಲ್ಲ ಫಿಲ್ಟರ್ ತೆಗೆಯಿರಿ',
        clear:            'ತೆಗೆಯಿರಿ',
        sort_by:          'ವಿಂಗಡಿಸಿ:',
        all_books:        'ಎಲ್ಲ ಪುಸ್ತಕಗಳು',
        books_found:      'ಪುಸ್ತಕಗಳು ಕಂಡುಬಂದವು',
        results_for:      'ಫಲಿತಾಂಶ:',
        active_filters:   'ಸಕ್ರಿಯ ಫಿಲ್ಟರ್:',
        view_details:     'ವಿವರ ನೋಡಿ',
        no_books_found:   'ಯಾವುದೇ ಪುಸ್ತಕ ಸಿಗಲಿಲ್ಲ',
        try_adjusting:    'ನಿಮ್ಮ ಹುಡುಕಾಟ ಅಥವಾ ಫಿಲ್ಟರ್ ಬದಲಾಯಿಸಿ.',
        browse_all:       'ಎಲ್ಲ ಪುಸ್ತಕಗಳನ್ನು ನೋಡಿ',
        loading:          'ಲೋಡ್ ಆಗುತ್ತಿದೆ…',
        show_filters:     'ಫಿಲ್ಟರ್ ತೋರಿಸಿ',
        hide_filters:     'ಫಿಲ್ಟರ್ ಮರೆಮಾಡಿ',
        add_to_cart:      'ಬುಟ್ಟಿಗೆ ಸೇರಿಸಿ',
        buy_now:          'ಈಗ ಖರೀದಿಸಿ',
        search:           'ಹುಡುಕಿ',
        profile:          'ಪ್ರೊಫೈಲ್',
        book_details:     'ಪುಸ್ತಕ ವಿವರ',
        price:            'ಬೆಲೆ',
        checkout:         'ಚೆಕ್‌ಔಟ್',
        orders:           'ಆರ್ಡರ್‌ಗಳು',
        seller_dashboard: 'ಮಾರಾಟಗಾರ ಡ್ಯಾಶ್‌ಬೋರ್ಡ್',
        buyer_dashboard:  'ಖರೀದಿದಾರ ಡ್ಯಾಶ್‌ಬೋರ್ಡ್',
        admin_dashboard:  'ನಿರ್ವಾಹಕ ಡ್ಯಾಶ್‌ಬೋರ್ಡ್',
    }
};

/** Public helper: translate a key in the current language */
window.__t = function (key) {
    const lang = localStorage.getItem('bk_lang') || 'en';
    return (translations[lang] && translations[lang][key]) || (translations.en[key]) || key;
};

function initLanguage() {
    const lang = localStorage.getItem('bk_lang') || 'en';
    applyLanguage(lang);
}

function applyLanguage(lang) {
    // Translate all elements with data-i18n attribute
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key  = el.getAttribute('data-i18n');
        const dict = translations[lang] || translations.en;
        if (dict[key] !== undefined) {
            el.textContent = dict[key];
        }
    });

    // Update navbar language indicator
    const label = document.getElementById('currentLangLabel');
    if (label) label.textContent = lang === 'kn' ? 'ಕನ್ನಡ'.slice(0,2) : 'EN';

    // Update active checkmarks in dropdown
    ['en','kn'].forEach(code => {
        const check = document.getElementById('langCheck' + code.charAt(0).toUpperCase() + code.slice(1));
        const opt   = document.getElementById('langOpt'  + code.charAt(0).toUpperCase() + code.slice(1));
        if (check) check.style.display = code === lang ? '' : 'none';
        if (opt)   opt.classList.toggle('active', code === lang);
    });
}

function setLanguage(lang) {
    localStorage.setItem('bk_lang', lang);
    applyLanguage(lang);

    // Close the dropdown after selection
    const toggle = document.getElementById('langToggle');
    if (toggle) {
        const dd = bootstrap.Dropdown.getInstance(toggle);
        if (dd) dd.hide();
    }
}


// ============================================================
// TOAST NOTIFICATION
// ============================================================
function showToast(message, type = 'info', duration = 3500) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const icons  = { success: 'bi-check-circle-fill', error: 'bi-x-circle-fill', info: 'bi-info-circle-fill', warning: 'bi-exclamation-triangle-fill' };
    const colors = { success: '#10b981', error: '#ef4444', info: '#3b82f6', warning: '#f59e0b' };
    const id     = 'toast_' + Date.now();
    const html   = `<div id="${id}" class="toast align-items-center show border-0 mb-2" role="alert" style="background:var(--bg-surface,rgba(15,10,30,0.95));border:1px solid rgba(212,175,55,0.3)!important;backdrop-filter:blur(20px);border-radius:12px;min-width:280px;">
        <div class="d-flex align-items-center p-3 gap-2">
            <i class="bi ${icons[type] || icons.info}" style="color:${colors[type] || colors.info};font-size:1.2rem;flex-shrink:0;"></i>
            <div class="flex-grow-1 small fw-500" style="color:var(--text-primary,white)">${message}</div>
            <button type="button" class="btn-close btn-close-white btn-sm ms-2" onclick="this.closest('[id^=toast_]').remove()"></button>
        </div>
    </div>`;
    container.insertAdjacentHTML('beforeend', html);
    setTimeout(() => document.getElementById(id)?.remove(), duration);
}


// ============================================================
// CART BADGE HELPER
// ============================================================
function updateCartBadge(count) {
    document.querySelectorAll('.cart-count-badge, .badge[data-cart-badge]').forEach(b => {
        b.textContent = count;
        b.style.display = count > 0 ? '' : 'none';
    });
    document.querySelectorAll('[data-cart-count]').forEach(el => { el.textContent = count; });
}


// ============================================================
// CART ACTIONS
// ============================================================
function addToCart(bookId, qty = 1, callback = null) {
    fetch('/online-book-resale/ajax/cart_action.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:    `action=add&book_id=${bookId}&qty=${qty}`
    })
    .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
    .then(data => {
        if (data.redirect) { window.location.href = data.redirect; return; }
        showToast(data.message, data.success ? 'success' : 'error');
        if (data.success) {
            document.querySelectorAll('.cart-count-badge').forEach(b => {
                b.textContent = data.cart_count;
                b.style.display = data.cart_count > 0 ? '' : 'none';
            });
            if (callback) callback(data);
        }
    })
    .catch(err => { console.error('addToCart error:', err); showToast('Could not connect to server. Please try again.', 'error'); });
}

function removeFromCart(cartId, callback = null) {
    fetch('/online-book-resale/ajax/cart_action.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:    `action=remove&cart_id=${cartId}`
    })
    .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
    .then(data => {
        showToast(data.message, data.success ? 'info' : 'error');
        if (data.success) {
            document.querySelectorAll('.cart-count-badge').forEach(b => {
                b.textContent = data.cart_count;
                b.style.display = data.cart_count > 0 ? '' : 'none';
            });
            if (callback) callback(data);
        }
    })
    .catch(err => { console.error('removeFromCart error:', err); showToast('Could not remove item. Please try again.', 'error'); });
}

function updateCartQty(cartId, qty, totalEl = null) {
    fetch('/online-book-resale/ajax/cart_action.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:    `action=update&cart_id=${cartId}&qty=${qty}`
    })
    .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
    .then(data => {
        if (data.success) {
            if (totalEl) totalEl.textContent = '₹' + parseFloat(data.item_total).toFixed(2);
            const grandEl = document.getElementById('cartGrandTotal');
            if (grandEl) grandEl.textContent = '₹' + parseFloat(data.grand_total).toFixed(2);
        }
    })
    .catch(err => console.error('updateCartQty error:', err));
}


// ============================================================
// WISHLIST
// ============================================================
function toggleWishlist(bookId, btn = null) {
    fetch('/online-book-resale/ajax/wishlist_action.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:    `book_id=${bookId}`
    })
    .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
    .then(data => {
        if (data.redirect) { window.location.href = data.redirect; return; }
        showToast(data.message, data.success ? (data.added ? 'success' : 'info') : 'error');
        if (data.success && btn) {
            const icon = btn.querySelector('i');
            if (icon) { icon.className = data.added ? 'bi bi-heart-fill' : 'bi bi-heart'; icon.style.color = data.added ? '#ef4444' : ''; }
            btn.classList.toggle('active', data.added);
        }
    })
    .catch(err => { console.error('toggleWishlist error:', err); showToast('Could not update wishlist. Please try again.', 'error'); });
}


// ============================================================
// DOM READY — INITIALISE EVERYTHING
// ============================================================
document.addEventListener('DOMContentLoaded', function () {

    // 1. Init theme (sync icon + class)
    initTheme();

    // 2. Init language (translate UI)
    initLanguage();

    // ---- Coupon Apply ----
    const applyCouponBtn = document.getElementById('applyCouponBtn');
    if (applyCouponBtn) {
        applyCouponBtn.addEventListener('click', function () {
            const code = document.getElementById('couponInput')?.value?.trim();
            if (!code) { showToast('Please enter a coupon code.', 'warning'); return; }
            fetch('/online-book-resale/ajax/cart_action.php', {
                method:  'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body:    `action=apply_coupon&code=${encodeURIComponent(code)}`
            })
            .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(data => { showToast(data.message, data.success ? 'success' : 'error'); if (data.success) setTimeout(() => location.reload(), 1000); })
            .catch(err => { console.error('applyCoupon error:', err); showToast('Could not apply coupon.', 'error'); });
        });
    }

    // ---- Live Search Suggestions ----
    const searchInputs = document.querySelectorAll('.live-search-input, #navSearchInput');
    searchInputs.forEach(input => {
        let debounce;
        const parent   = input.parentElement;
        parent.style.position = 'relative';
        let dropdown = parent.querySelector('.search-suggestions') || document.createElement('div');
        dropdown.className = 'search-suggestions';
        dropdown.style.cssText = 'position:absolute;top:100%;left:0;right:0;z-index:999;background:var(--dropdown-bg,rgba(15,10,30,0.97));border:1px solid rgba(212,175,55,0.3);border-radius:12px;backdrop-filter:blur(20px);display:none;max-height:280px;overflow-y:auto;';
        if (!parent.contains(dropdown)) parent.appendChild(dropdown);

        input.addEventListener('input', function () {
            clearTimeout(debounce);
            const q = this.value.trim();
            if (q.length < 2) { dropdown.style.display = 'none'; return; }
            debounce = setTimeout(() => {
                fetch(`/online-book-resale/ajax/search_suggest.php?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    if (!data.results?.length) { dropdown.style.display = 'none'; return; }
                    dropdown.innerHTML = data.results.map(r => `<a href="/online-book-resale/pages/book_details.php?id=${r.id}" class="d-block px-3 py-2 text-decoration-none" style="border-bottom:1px solid rgba(255,255,255,0.05);font-size:0.9rem;color:var(--text-primary);" onmouseover="this.style.background='rgba(212,175,55,0.1)'" onmouseout="this.style.background=''">${r.title} <small class="text-muted">by ${r.author}</small></a>`).join('');
                    dropdown.style.display = 'block';
                })
                .catch(() => { dropdown.style.display = 'none'; });
            }, 300);
        });
        document.addEventListener('click', e => { if (!parent.contains(e.target)) dropdown.style.display = 'none'; });
    });

    // ---- Animate on scroll ----
    const observer = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
    }, { threshold: 0.1 });
    document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));

    // ---- Gallery Image Switch ----
    window.switchGalleryImage = function (src, thumb) {
        const main = document.getElementById('galleryMain');
        if (main) { main.src = src; main.style.opacity = '0'; setTimeout(() => main.style.opacity = '1', 50); }
        document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
        if (thumb) thumb.classList.add('active');
    };

    // ---- Star Rating Input ----
    document.querySelectorAll('.star-rating-input').forEach(container => {
        const stars       = container.querySelectorAll('i');
        const ratingInput = document.getElementById('ratingValue');
        stars.forEach((star, idx) => {
            star.style.cursor = 'pointer';
            star.addEventListener('mouseover', () => {
                stars.forEach((s, i) => { s.className = i <= idx ? 'bi bi-star-fill text-warning' : 'bi bi-star text-muted'; });
            });
            star.addEventListener('mouseout', () => {
                const current = parseInt(ratingInput?.value || 5);
                stars.forEach((s, i) => { s.className = i < current ? 'bi bi-star-fill text-warning' : 'bi bi-star text-muted'; });
            });
            star.addEventListener('click', () => {
                if (ratingInput) ratingInput.value = idx + 1;
                stars.forEach((s, i) => { s.className = i <= idx ? 'bi bi-star-fill text-warning' : 'bi bi-star text-muted'; });
            });
        });
    });

    // ---- Sidebar Toggle (Admin) ----
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar       = document.getElementById('adminSidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => sidebar.classList.toggle('sidebar-hidden'));
    }

    // ---- Image Preview for File Inputs ----
    document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
        input.addEventListener('change', function () {
            const container = document.getElementById(this.dataset.preview);
            if (!container) return;
            Array.from(this.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    const img = document.createElement('img');
                    img.src   = e.target.result;
                    img.style.cssText = 'width:80px;height:90px;object-fit:cover;border-radius:8px;border:2px solid rgba(212,175,55,0.4);';
                    container.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
    });

    // ---- Bootstrap form validation ----
    document.querySelectorAll('.needs-validation').forEach(form => {
        form.addEventListener('submit', e => {
            if (!form.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
            form.classList.add('was-validated');
        });
    });

}); // END DOMContentLoaded
