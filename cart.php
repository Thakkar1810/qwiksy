<?php
include_once "config.php";
$userAuth = auth_check_user($conn); // non-guarding: returns null for guests
$isLogin  = ($userAuth !== null && isset($userAuth['user_id']));
$uid      = $isLogin ? (int)$userAuth['user_id'] : 0;

$pageTitle = "My Cart";
include "header.php";
?>

<style>
/* CART PAGE */

.cart-container {
    max-width: 1180px;
    margin: 0 auto;
    padding: 40px 24px 80px;
}

.cart-grid {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 28px;
    align-items: flex-start;
}

/* Cart Items Column */
.cart-items-col { }
.cart-header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}
.cart-header-row h1 {
    font-size: 26px;
    font-weight: 800;
    color: var(--text);
}
.cart-count-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-soft);
    background: var(--border-2);
    padding: 4px 12px;
    border-radius: 50px;
}
.clear-cart-btn {
    background: none;
    border: 1.5px solid var(--error);
    color: var(--error);
    font-size: 12.5px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.2s;
}
.clear-cart-btn:hover { background: var(--error-bg); }

/* Cart Item Card */
.cart-item {
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    padding: 18px;
    display: grid;
    grid-template-columns: 80px 1fr auto;
    gap: 16px;
    align-items: center;
    margin-bottom: 14px;
    box-shadow: var(--shadow);
    transition: transform 0.25s, box-shadow 0.25s;
    animation: itemSlideIn 0.3s ease;
}
@keyframes itemSlideIn {
    from { opacity: 0; transform: translateY(-10px); }
    to   { opacity: 1; transform: translateY(0); }
}
.cart-item:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
}
.cart-item-img {
    width: 80px; height: 80px;
    border-radius: var(--radius-sm);
    overflow: hidden;
    background: var(--cream-2);
    flex-shrink: 0;
    border: 1.5px solid var(--border);
}
.cart-item-img img {
    width: 100%; height: 100%;
    object-fit: cover;
}
.cart-item-info h3 {
    font-size: 15.5px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 4px;
}
.cart-item-unit {
    font-size: 12.5px;
    color: var(--text-soft);
    font-weight: 500;
    margin-bottom: 10px;
}
/* Qty controls */
.qty-control {
    display: flex;
    align-items: center;
    gap: 0;
    border: 1.5px solid var(--border);
    border-radius: 50px;
    overflow: hidden;
    width: fit-content;
}
.qty-btn {
    width: 30px; height: 30px;
    background: var(--bg);
    border: none;
    font-size: 16px;
    font-weight: 700;
    color: var(--text);
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.qty-btn:hover { background: var(--orange); color: #fff; }
.qty-display {
    min-width: 34px;
    text-align: center;
    font-size: 14px;
    font-weight: 700;
    color: var(--text);
    padding: 0 4px;
    background: var(--card);
}
/* Item right: price + remove */
.cart-item-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 10px;
}
.line-total {
    font-size: 18px;
    font-weight: 800;
    color: var(--orange);
    white-space: nowrap;
}
.remove-btn {
    background: none;
    border: 1.5px solid var(--border);
    border-radius: 50px;
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 700;
    color: var(--error);
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 4px;
}
.remove-btn:hover { background: var(--error-bg); border-color: var(--error); }

/* Summary Column */
.cart-summary-col { position: sticky; top: 90px; }
.summary-card {
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow-md);
    overflow: hidden;
}
.summary-card-header {
    background: linear-gradient(135deg, #122A4D, #1E3D6B);
    color: #fff;
    padding: 18px 22px;
    font-size: 16px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
}
.summary-card-body { padding: 22px; }
.summary-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid var(--border);
    font-size: 14px;
}
.summary-row:last-of-type { border-bottom: none; }
.summary-row .lbl { color: var(--text-soft); font-weight: 600; }
.summary-row .val { color: var(--text); font-weight: 700; }
.summary-row .val.free { color: var(--success); }
.summary-total-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--orange-l);
    border-radius: var(--radius-sm);
    padding: 14px 16px;
    margin: 16px 0 20px;
}
.summary-total-row .lbl { font-size: 14px; font-weight: 700; color: var(--text); }
.summary-total-row .val { font-size: 22px; font-weight: 900; color: var(--orange); }

/* Secure note */
.secure-note {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 11.5px;
    color: var(--text-soft);
    justify-content: center;
    margin-top: 12px;
}
.css-lock {
    width: 13px; height: 15px;
    position: relative;
    background: var(--success);
    border-radius: 2px;
    flex-shrink: 0;
}
.css-lock::before {
    content: '';
    position: absolute;
    width: 9px; height: 7px;
    border: 2px solid var(--success);
    border-bottom: none;
    border-radius: 5px 5px 0 0;
    top: -7px; left: 50%;
    transform: translateX(-50%);
}
.css-lock::after {
    content: '';
    position: absolute;
    width: 3px; height: 5px;
    background: #fff;
    border-radius: 2px;
    top: 4px; left: 50%;
    transform: translateX(-50%);
}

/* Empty Cart Card */
.cart-empty-card {
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-lg);
    padding: 70px 24px;
    text-align: center;
    max-width: 580px;
    margin: 0 auto;
    box-shadow: var(--shadow);
}
.empty-cart-icon {
    width: 84px; height: 84px;
    background: var(--border-2);
    border-radius: 50%;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Progress indicator */
.cart-progress {
    background: var(--orange-l);
    border-radius: var(--radius-sm);
    padding: 10px 16px;
    margin-bottom: 20px;
    font-size: 13px;
    color: var(--orange-d);
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}
.cart-progress-bar {
    flex: 1;
    height: 5px;
    background: rgba(245,130,31,0.2);
    border-radius: 3px;
    overflow: hidden;
}
.cart-progress-fill {
    height: 100%;
    background: var(--orange);
    border-radius: 3px;
    width: 33%;
}

@media (max-width: 900px) {
    .cart-grid { grid-template-columns: 1fr; }
    .cart-summary-col { position: static; }
}
@media (max-width: 600px) {
    .cart-item { grid-template-columns: 70px 1fr; }
    .cart-item-right { grid-column: 1 / -1; flex-direction: row; align-items: center; justify-content: space-between; }
}
</style>

<div class="page-hero">
    <h1>My Cart</h1>
    <p>Review your items and proceed to checkout</p>
</div>

<div class="cart-container">
    <div id="cartContent"></div>
</div>

<script>
(function() {
    var cart = [];

    function loadCartFromStorage() {
        try { cart = JSON.parse(localStorage.getItem('qwiksy_cart')) || []; } catch(e) { cart = []; }
        if (!Array.isArray(cart)) cart = [];
        cart = cart.filter(function(item) { return item && item.id && parseInt(item.qty) > 0; });
    }

    function calcSubtotal() {
        var sub = 0;
        for (var i = 0; i < cart.length; i++) {
            sub += parseFloat(cart[i].price) * parseInt(cart[i].qty);
        }
        return sub;
    }

    function saveCart() {
        localStorage.setItem('qwiksy_cart', JSON.stringify(cart));
        updateCartBadge();
    }

    function fmt(n) {
        return '&#8377;' + parseFloat(n).toFixed(2);
    }

    function renderCart() {
        loadCartFromStorage();
        var container = document.getElementById('cartContent');
        if (!container) return;

        if (cart.length === 0) {
            var emptyHtml = '';
            emptyHtml += '<div class="cart-empty-card">';
            emptyHtml += '<div class="empty-cart-icon">';
            emptyHtml += '<svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="var(--text-soft)" stroke-width="1.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39A2 2 0 009.6 16h9.72a2 2 0 001.99-1.61L23 6H6"/></svg>';
            emptyHtml += '</div>';
            emptyHtml += '<h3 style="font-size:22px; font-weight:800; color:var(--text); margin-bottom:8px;">Your cart is empty</h3>';
            emptyHtml += '<p style="color:var(--text-soft); margin-bottom:26px;">Explore our range of authentic Gujarati premixes!</p>';
            emptyHtml += '<a href="product.php" class="btn btn-primary btn-lg">Browse Products &rarr;</a>';
            emptyHtml += '</div>';
            container.innerHTML = emptyHtml;
            return;
        }

        var html = '<div class="cart-grid">';

        // Left Column: Items List
        html += '<div class="cart-items-col">';
        html += '<div class="cart-progress"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>Step 1 of 3 \u2014 Review Cart<div class="cart-progress-bar"><div class="cart-progress-fill"></div></div></div>';
        html += '<div class="cart-header-row">';
        html += '<h1>Cart <span class="cart-count-label">' + cart.length + ' item(s)</span></h1>';
        html += '<button class="clear-cart-btn" onclick="clearCartAll()">Clear All</button>';
        html += '</div>';

        for (var i = 0; i < cart.length; i++) {
            var item = cart[i];
            var img = item.image ? item.image : (item.img ? item.img : 'logo.jpg');
            var lineTotal = parseFloat(item.price) * parseInt(item.qty);
            html += '<div class="cart-item" id="ci_' + item.id + '">';
            html += '<div class="cart-item-img"><img src="' + escHtml(img) + '" alt="' + escHtml(item.name) + '" onerror="this.src=\'logo.jpg\'"></div>';
            html += '<div class="cart-item-info">';
            html += '<h3>' + escHtml(item.name) + '</h3>';
            html += '<div class="cart-item-unit">&#8377;' + parseFloat(item.price).toFixed(2) + ' / pack</div>';
            html += '<div class="qty-control">';
            html += '<button class="qty-btn" onclick="changeQty(' + item.id + ', -1)">&#8722;</button>';
            html += '<span class="qty-display" id="qty_' + item.id + '">' + item.qty + '</span>';
            html += '<button class="qty-btn" onclick="changeQty(' + item.id + ', 1)">&#43;</button>';
            html += '</div>';
            html += '</div>'; // info
            html += '<div class="cart-item-right">';
            html += '<div class="line-total" id="lt_' + item.id + '">' + fmt(lineTotal) + '</div>';
            html += '<button class="remove-btn" onclick="removeItem(' + item.id + ')">';
            html += '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>';
            html += ' Remove</button>';
            html += '</div>'; // right
            html += '</div>'; // cart-item
        }
        html += '</div>'; // cart-items-col

        // Right Column: Summary
        var sub = calcSubtotal();
        html += '<div class="cart-summary-col">';
        html += '<div class="summary-card">';
        html += '<div class="summary-card-header">';
        html += '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>';
        html += 'Order Summary</div>';
        html += '<div class="summary-card-body">';
        html += '<div class="summary-row"><span class="lbl">Subtotal (' + cart.length + ' item' + (cart.length!==1?'s':'') + ')</span><span class="val">' + fmt(sub) + '</span></div>';
        html += '<div class="summary-row"><span class="lbl">Delivery</span><span class="val free">FREE</span></div>';
        html += '<div class="summary-row"><span class="lbl">Taxes &amp; Fees</span><span class="val">Included</span></div>';
        html += '<div class="summary-total-row"><span class="lbl">Total Payable</span><span class="val" id="grandTotal">' + fmt(sub) + '</span></div>';
        html += '<button class="btn btn-primary btn-lg btn-block" onclick="proceedCheckout()" style="margin-bottom:10px;">Proceed to Checkout &rarr;</button>';
        html += '<a href="product.php" class="btn btn-ghost btn-block">Continue Shopping</a>';
        html += '<div class="secure-note"><div class="css-lock"></div> 100% Secure &amp; Encrypted Checkout</div>';
        html += '</div></div></div>';

        html += '</div>'; // cart-grid
        container.innerHTML = html;
    }

    window.changeQty = function(id, delta) {
        for (var i = 0; i < cart.length; i++) {
            if (cart[i].id == id) {
                cart[i].qty = Math.max(1, parseInt(cart[i].qty) + delta);
                break;
            }
        }
        saveCart();
        // Update qty display and line total without full re-render
        for (var i = 0; i < cart.length; i++) {
            if (cart[i].id == id) {
                var qtyEl = document.getElementById('qty_' + id);
                var ltEl = document.getElementById('lt_' + id);
                if (qtyEl) qtyEl.textContent = cart[i].qty;
                if (ltEl) ltEl.innerHTML = '&#8377;' + (parseFloat(cart[i].price) * cart[i].qty).toFixed(2);
                break;
            }
        }
        // Update grand total
        var sub = calcSubtotal();
        var gt = document.getElementById('grandTotal');
        if (gt) gt.innerHTML = '&#8377;' + sub.toFixed(2);
    };

    window.removeItem = function(id) {
        for (var i = 0; i < cart.length; i++) {
            if (cart[i].id == id) { cart.splice(i, 1); break; }
        }
        saveCart();
        renderCart();
    };

    window.clearCartAll = function() {
        cart = [];
        saveCart();
        renderCart();
    };

    window.proceedCheckout = function() {
        if (window._isNavigating) return;
        window._isNavigating = true;

        <?php if ($isLogin): ?>
        window.location.href = 'Adderes.php';
        <?php else: ?>
        window.location.href = 'login.php?redirect=Adderes.php';
        <?php endif; ?>
    };

    function escHtml(str) {
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    renderCart();
})();
</script>

<?php include "footer.php"; ?>
