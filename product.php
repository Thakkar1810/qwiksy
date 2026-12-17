<?php
include_once "config.php";
$pageTitle = "Products";
include "header.php";

// Fetch all products
$products = array();
$q = mysqli_query($conn, "SELECT * FROM products ORDER BY FIELD(status,'Available','Coming Soon'), category, name");
if ($q) {
    while ($row = mysqli_fetch_assoc($q)) {
        $products[] = $row;
    }
}
?>

<style>
/* PRODUCT PAGE */

/* ── Hero Banner ── */
.prod-page-hero {
    background: linear-gradient(135deg, #0D1117 0%, #122A4D 55%, #1E3D6B 100%);
    color: #fff;
    padding: 80px 24px 72px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.prod-page-hero::before {
    content: '';
    position: absolute;
    width: 600px; height: 600px;
    background: radial-gradient(circle, rgba(245,130,31,0.12) 0%, transparent 65%);
    top: -180px; right: -120px;
    border-radius: 50%;
    pointer-events: none;
}
.prod-page-hero-inner { position: relative; z-index: 2; max-width: 680px; margin: 0 auto; }
.prod-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(245,130,31,0.15); border: 1px solid rgba(245,130,31,0.3);
    color: #F5821F; font-size: 11px; font-weight: 800; letter-spacing: 1.6px;
    text-transform: uppercase; padding: 6px 18px; border-radius: 50px;
    margin-bottom: 20px;
}
.prod-eyebrow-dot {
    width: 6px; height: 6px; background: #F5821F; border-radius: 50%;
    animation: pulseDot 1.6s ease-in-out infinite;
}
@keyframes pulseDot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(0.7); }
}
.prod-page-hero h1 { font-size: clamp(28px, 4.5vw, 48px); font-weight: 900; color: #fff; line-height: 1.18; margin-bottom: 12px; }
.prod-page-hero h1 span { color: #F5821F; }
.prod-page-hero p { color: rgba(255,255,255,0.78); font-size: 15px; line-height: 1.65; margin: 0; }

/* ── Combo Offer Banner (Top) ── */
.combo-offer-section {
    padding: 40px 24px;
    background: linear-gradient(135deg, rgba(245,130,31,0.06) 0%, var(--bg) 50%, rgba(245,130,31,0.06) 100%);
}
.combo-card-box {
    background: var(--card);
    border: 2px solid #F5821F;
    border-radius: 22px;
    box-shadow: 0 16px 40px rgba(0,0,0,0.12);
    overflow: hidden;
    position: relative;
}
[data-theme="dark"] .combo-card-box {
    background: #161F2E;
    box-shadow: 0 20px 50px rgba(0,0,0,0.45);
}
.combo-pop-badge {
    position: absolute;
    top: 18px; right: 0;
    background: linear-gradient(90deg, #D97706, #F5821F);
    color: #fff; font-size: 11px; font-weight: 800;
    padding: 5px 18px 5px 14px;
    border-radius: 4px 0 0 4px;
    z-index: 5; letter-spacing: 0.06em;
    box-shadow: 0 4px 12px rgba(217,119,6,0.35);
}
.combo-card-header {
    background: linear-gradient(135deg, #122A4D 0%, #1E3D6B 55%, #122A4D 100%);
    padding: 28px 32px 24px;
    color: #fff;
}
.combo-chip-deal {
    display: inline-block;
    background: rgba(245,130,31,0.25); color: #FFB066;
    font-size: 11px; font-weight: 800; letter-spacing: 0.12em;
    text-transform: uppercase; padding: 4px 14px; border-radius: 50px;
    border: 1px solid rgba(245,130,31,0.4); margin-bottom: 8px;
}
.combo-box-title { font-size: 26px; font-weight: 900; color: #FFFFFF !important; margin: 4px 0; }
.combo-box-title span { color: #FF9D42; }
.combo-box-sub { color: rgba(255,255,255,0.8) !important; font-size: 14px; margin: 0; }

.combo-badge-pill {
    background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25);
    color: #fff; font-size: 10.5px; font-weight: 700;
    padding: 3px 12px; border-radius: 50px;
}
.combo-badge-save {
    background: rgba(34,197,94,0.2); border: 1.5px solid rgba(34,197,94,0.5);
    color: #2ECC71; font-size: 11.5px; font-weight: 800;
    padding: 4px 14px; border-radius: 50px;
}
.timer-box {
    background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.25);
    border-radius: 8px; padding: 4px 10px; text-align: center; min-width: 42px;
}
.timer-box span { display: block; font-size: 16px; font-weight: 900; color: #fff; line-height: 1; }
.timer-box small { display: block; font-size: 8.5px; color: rgba(255,255,255,0.6); font-weight: 700; margin-top: 2px; }
.timer-colon { font-size: 16px; font-weight: 800; color: #F5821F; margin-top: 2px; }

.combo-items-grid {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 16px; padding: 24px 24px 0;
}
.combo-item-card {
    background: #F8FAFC; border: 1.5px solid #E2E8F0;
    border-radius: 14px; overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
}
[data-theme="dark"] .combo-item-card {
    background: #0F172A; border-color: rgba(255,255,255,0.08);
}
.combo-item-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(0,0,0,0.1); }
.combo-img-wrap { width: 100%; height: 120px; overflow: hidden; background: #fff; position: relative; }
.combo-prod-img { width: 100%; height: 100%; object-fit: contain; display: block; }
.combo-num-tag {
    position: absolute; top: 7px; left: 7px; width: 22px; height: 22px; border-radius: 50%;
    background: linear-gradient(135deg, #D97706, #F5821F); color: #fff; font-size: 10px; font-weight: 800;
    display: flex; align-items: center; justify-content: center; z-index: 2;
}
.combo-item-body { padding: 12px 14px 14px; }
.combo-item-name { font-size: 13.5px; font-weight: 800; color: #0D1117; margin-bottom: 3px; }
[data-theme="dark"] .combo-item-name { color: #F1F5F9; }
.combo-item-desc { font-size: 11px; color: #64748B; line-height: 1.5; margin-bottom: 7px; }
[data-theme="dark"] .combo-item-desc { color: #94A3B8; }
.combo-item-price { display: flex; align-items: center; gap: 7px; }
.combo-item-price span { font-size: 14px; font-weight: 800; color: #F5821F; }
.combo-item-price del { font-size: 11px; color: #94A3B8; }

.combo-card-footer {
    padding: 20px 24px 24px;
    display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
    border-top: 1.5px solid #E2E8F0; margin-top: 20px; background: #F1F5F9;
}
[data-theme="dark"] .combo-card-footer {
    background: #0D1117; border-color: rgba(255,255,255,0.08);
}
.combo-ft-title { font-size: 15px; font-weight: 800; color: #0D1117; margin-bottom: 2px; }
[data-theme="dark"] .combo-ft-title { color: #F1F5F9; }
.combo-ft-sub { font-size: 12px; color: #64748B; }
[data-theme="dark"] .combo-ft-sub { color: #94A3B8; }

.combo-btn-sec {
    display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px; border-radius: 50px;
    background: #FFFFFF; color: #0D1117; font-size: 13.5px; font-weight: 800; cursor: pointer;
    border: 2px solid #F5821F; transition: transform 0.25s;
}
[data-theme="dark"] .combo-btn-sec {
    background: #1E3D6B; color: #FFFFFF;
}
.combo-btn-sec:hover { transform: translateY(-2px); }
.combo-btn-pri {
    display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border-radius: 50px;
    background: linear-gradient(135deg, #D97706, #F5821F); color: #fff; font-size: 14px; font-weight: 800;
    cursor: pointer; border: none; box-shadow: 0 4px 18px rgba(245,130,31,0.4); transition: transform 0.25s, box-shadow 0.25s;
}
.combo-btn-pri:hover { transform: translateY(-2px); box-shadow: 0 8px 26px rgba(245,130,31,0.5); }

/* ── Filter Bar ── */
.filter-bar {
    background: var(--card);
    border-bottom: 1.5px solid var(--border);
    position: sticky; top: 67px; z-index: 90;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
}
[data-theme="dark"] .filter-bar {
    background: #0F172A; border-color: rgba(255,255,255,0.08);
}
.filter-bar-inner {
    max-width: 1220px; margin: 0 auto; padding: 14px 24px;
    display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
}
.filter-cats { display: flex; gap: 8px; flex-wrap: wrap; flex: 1; }
.filter-btn {
    padding: 7px 18px; border-radius: 50px; font-size: 12.5px; font-weight: 700;
    border: 1.5px solid var(--border, #E2E8F0); background: var(--bg, #F8FAFC);
    color: var(--text-soft, #64748B); cursor: pointer; transition: all 0.2s; white-space: nowrap;
}
.filter-btn:hover { border-color: #F5821F; color: #F5821F; }
.filter-btn.active { background: #F5821F; border-color: #F5821F; color: #fff; }

.search-wrap { position: relative; flex-shrink: 0; }
.search-wrap input {
    padding: 9px 16px 9px 38px; border: 1.5px solid var(--border, #E2E8F0);
    border-radius: 50px; font-size: 13px; background: var(--bg, #F8FAFC);
    color: var(--text, #0D1117); outline: none; min-width: 220px; transition: border-color 0.2s;
}
.search-wrap input:focus { border-color: #F5821F; }
.search-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #94A3B8; display: flex; pointer-events: none; }

/* ── Product Grid ── */
.prod-section { max-width: 1220px; margin: 0 auto; padding: 36px 24px 70px; }
.results-count { font-size: 13px; color: var(--text-soft, #64748B); margin-bottom: 20px; font-weight: 600; }
.results-count span { color: #F5821F; font-weight: 800; }

.prod-grid {
    display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;
}

/* ── Product Card ── */
.product-card {
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: 18px; overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    display: flex; flex-direction: column; position: relative; cursor: pointer;
}
[data-theme="dark"] .product-card {
    background: #0F172A; border-color: rgba(255,255,255,0.08);
}
.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 36px rgba(0,0,0,0.12);
    border-color: rgba(245,130,31,0.4);
}

/* Heart Wishlist Button */
.heart-btn {
    position: absolute; top: 12px; right: 12px; z-index: 10;
    width: 34px; height: 34px; border-radius: 50%;
    background: rgba(255,255,255,0.92); border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.15); transition: transform 0.2s, background 0.2s;
    backdrop-filter: blur(4px);
}
.heart-btn:hover { transform: scale(1.15); }
.heart-btn svg { width: 16px; height: 16px; transition: fill 0.2s, stroke 0.2s; }
.heart-btn.wishlisted svg path { fill: #E74C3C !important; stroke: #E74C3C !important; }

/* Image wrap */
.prod-img-wrap {
    height: 190px; overflow: hidden; background: #FFFFFF;
    position: relative; display: flex; align-items: center; justify-content: center;
}
[data-theme="dark"] .prod-img-wrap { background: #0D1117; }
.prod-img-wrap img {
    width: 100%; height: 100%; object-fit: contain;
    transition: transform 0.4s ease;
}
.product-card:hover .prod-img-wrap img { transform: scale(1.06); }

/* Coming Soon Overlay */
.coming-overlay {
    position: absolute; inset: 0; background: rgba(13,17,23,0.78);
    display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 8px;
    backdrop-filter: blur(3px); z-index: 4;
}
.coming-overlay-text { color: #fff; font-size: 14px; font-weight: 800; letter-spacing: 0.5px; }

/* Card Body */
.product-body { padding: 18px; display: flex; flex-direction: column; flex: 1; }
.product-top-row { display: flex; align-items: center; justify-content: space-between; gap: 6px; margin-bottom: 8px; }
.prod-cat-chip {
    font-size: 10px; font-weight: 800; color: #F5821F; text-transform: uppercase;
    letter-spacing: 0.7px; background: rgba(245,130,31,0.12); padding: 3px 10px; border-radius: 50px;
}
.prod-badge-chip {
    font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 50px; white-space: nowrap;
}
.badge-bestseller { background: rgba(245,130,31,0.15); color: #D97706; border: 1px solid rgba(245,130,31,0.3); }
.badge-new        { background: rgba(16,185,129,0.15); color: #10B981; border: 1px solid rgba(16,185,129,0.3); }
.badge-ready      { background: rgba(59,130,246,0.15); color: #3B82F6; border: 1px solid rgba(59,130,246,0.3); }

.product-name { font-size: 16px; font-weight: 800; color: #0D1117; margin-bottom: 6px; line-height: 1.3; }
[data-theme="dark"] .product-name { color: #F1F5F9; }
.product-desc {
    font-size: 12.5px; color: #64748B; line-height: 1.55; margin-bottom: 12px;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
[data-theme="dark"] .product-desc { color: #94A3B8; }

.product-stars { display: flex; gap: 3px; align-items: center; margin-bottom: 14px; }
.star { width: 13px; height: 13px; fill: #F59E0B; }
.product-stars-count { font-size: 11.5px; color: #64748B; margin-left: 4px; font-weight: 600; }

.product-price { font-size: 20px; font-weight: 900; color: #F5821F; margin-bottom: 14px; margin-top: auto; }
.product-price small { font-size: 12px; color: #64748B; font-weight: 600; }

.product-actions { display: flex; gap: 8px; }
.btn-add-cart {
    flex: 1; background: #F5821F; color: #fff; border: none; border-radius: 10px;
    padding: 10px 12px; font-size: 13px; font-weight: 700; cursor: pointer;
    transition: background 0.2s, transform 0.15s; display: flex; align-items: center; justify-content: center; gap: 5px;
}
.btn-add-cart:hover { background: #e07015; transform: translateY(-1px); }
.btn-buy-now {
    background: #122A4D; color: #fff; border: none; border-radius: 10px;
    padding: 10px 14px; font-size: 13px; font-weight: 700; cursor: pointer; transition: background 0.2s; white-space: nowrap;
}
.btn-buy-now:hover { background: #1E3D6B; }

/* Quick View Modal */
.prod-modal-overlay {
    display: none; position: fixed; inset: 0; z-index: 9990;
    background: rgba(7,11,18,0.85); backdrop-filter: blur(6px);
    align-items: center; justify-content: center; padding: 24px 16px; overflow-y: auto;
}
.prod-modal-overlay.open { display: flex; }
.prod-modal {
    background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 24px;
    width: 100%; max-width: 640px; overflow: hidden; position: relative;
    animation: modalSlideIn 0.3s cubic-bezier(0.165,0.84,0.44,1) forwards;
    box-shadow: 0 32px 80px rgba(0,0,0,0.45);
}
[data-theme="dark"] .prod-modal { background: #161F2E; border-color: rgba(255,255,255,0.1); }

@media (max-width: 1100px) { .prod-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 800px)  { .prod-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 550px)  { .prod-grid { grid-template-columns: 1fr; } .combo-items-grid { grid-template-columns: 1fr; } }
</style>

<!-- ══ HERO BANNER ════════════════════════════════════════════ -->
<section class="prod-page-hero">
    <div class="prod-page-hero-inner">
        <div class="prod-eyebrow">
            <span class="prod-eyebrow-dot"></span>
            Fresh &amp; Authentic
        </div>
        <h1>Our Gujarati <span>Premix Collection</span></h1>
        <p>100% Vegetarian, zero added preservatives, prepared in 10 minutes. Handcrafted recipes passed down since 1991.</p>
    </div>
</section>

<!-- ══ COMBO OFFER BANNER (TOP) ═══════════════════════════════ -->
<section class="combo-offer-section">
    <div style="max-width:960px; margin:0 auto;">
        <div class="combo-card-box">
            <div class="combo-pop-badge">Most Popular Combo</div>

            <div class="combo-card-header">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:12px;">
                    <div>
                        <span class="combo-chip-deal">Limited Time Deal</span>
                        <h2 class="combo-box-title">Qwiksy Breakfast <span>Trio &mdash; &#8377;199</span></h2>
                        <p class="combo-box-sub">Thepla + Khichu + Gota Premix bundled. Save &#8377;106 vs buying separately.</p>
                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:16px;">
                    <span class="combo-badge-pill">Save &#8377;106</span>
                    <span class="combo-badge-pill">Best Seller Bundle</span>
                    <span class="combo-badge-save">Save 35%</span>
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; gap:20px; flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; gap:16px;">
                        <div style="font-size:42px; font-weight:900; color:#fff; line-height:1;"><sub style="font-size:22px; vertical-align:top; margin-top:5px; font-weight:700;">&#8377;</sub>199</div>
                        <div>
                            <div style="font-size:16px; color:rgba(255,255,255,0.45); text-decoration:line-through; font-weight:600;">&#8377;305 combined</div>
                            <div style="font-size:12px; color:#2ECC71; font-weight:700; margin-top:2px;">You save &#8377;106 (35% off)</div>
                        </div>
                    </div>

                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="font-size:11px; color:rgba(255,255,255,0.6); font-weight:700; text-transform:uppercase; letter-spacing:0.08em;">Offer Ends In</div>
                        <div style="display:flex; gap:5px;">
                            <div class="timer-box"><span id="p_cdH">00</span><small>HRS</small></div>
                            <div class="timer-colon">:</div>
                            <div class="timer-box"><span id="p_cdM">00</span><small>MIN</small></div>
                            <div class="timer-colon">:</div>
                            <div class="timer-box"><span id="p_cdS">00</span><small>SEC</small></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Grid -->
            <div class="combo-items-grid">
                <div class="combo-item-card">
                    <div class="combo-img-wrap">
                        <img src="thepla.jpg" alt="Thepla Premix" class="combo-prod-img" onerror="this.src='logo.jpg'">
                        <div class="combo-num-tag">01</div>
                    </div>
                    <div class="combo-item-body">
                        <div class="combo-item-name">Thepla Premix</div>
                        <div class="combo-item-desc">Soft spiced Theplas ready in minutes.</div>
                        <div class="combo-item-price"><span>&#8377;110</span><del>&#8377;130</del></div>
                    </div>
                </div>
                <div class="combo-item-card">
                    <div class="combo-img-wrap">
                        <img src="logo.jpg" alt="Khichu Premix" class="combo-prod-img" onerror="this.src='logo.jpg'">
                        <div class="combo-num-tag">02</div>
                    </div>
                    <div class="combo-item-body">
                        <div class="combo-item-name">Khichu Premix</div>
                        <div class="combo-item-desc">Comforting steamed Khichu with butter.</div>
                        <div class="combo-item-price"><span>&#8377;90</span><del>&#8377;105</del></div>
                    </div>
                </div>
                <div class="combo-item-card">
                    <div class="combo-img-wrap">
                        <img src="logo.jpg" alt="Gota Premix" class="combo-prod-img" onerror="this.src='logo.jpg'">
                        <div class="combo-num-tag">03</div>
                    </div>
                    <div class="combo-item-body">
                        <div class="combo-item-name">Gota Premix</div>
                        <div class="combo-item-desc">Crispy Gota &mdash; monsoon-special snack.</div>
                        <div class="combo-item-price"><span>&#8377;100</span><del>&#8377;120</del></div>
                    </div>
                </div>
            </div>

            <!-- Footer Action Bar -->
            <div class="combo-card-footer">
                <div>
                    <div class="combo-ft-title">Complete Breakfast Bundle</div>
                    <div class="combo-ft-sub">3 packs added to cart &mdash; save &#8377;106 vs buying separately</div>
                </div>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <button onclick="addComboToCartOnly()" class="combo-btn-sec" type="button">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39A2 2 0 009.6 16h9.72a2 2 0 001.99-1.61L23 6H6"/></svg>
                        Add Combo to Cart
                    </button>
                    <button onclick="addComboToCart()" class="combo-btn-pri" type="button">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                        Buy Combo &mdash; &#8377;199
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ FILTER BAR ═════════════════════════════════════════════ -->
<div class="filter-bar">
    <div class="filter-bar-inner">
        <div class="filter-cats">
            <button class="filter-btn active" data-cat="all" onclick="filterCat(this, 'all')">All Products</button>
            <button class="filter-btn" data-cat="Breakfast Collection" onclick="filterCat(this, 'Breakfast Collection')">Breakfast</button>
            <button class="filter-btn" data-cat="Traditional Gujarati" onclick="filterCat(this, 'Traditional Gujarati')">Traditional</button>
            <button class="filter-btn" data-cat="Steam and Serve" onclick="filterCat(this, 'Steam and Serve')">Steam &amp; Serve</button>
            <button class="filter-btn" data-cat="Fry and Enjoy" onclick="filterCat(this, 'Fry and Enjoy')">Fry &amp; Enjoy</button>
            <button class="filter-btn" data-cat="Qwiksy Innovations" onclick="filterCat(this, 'Qwiksy Innovations')">Innovations</button>
        </div>
        <div class="search-wrap">
            <span class="search-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            </span>
            <input type="text" id="searchInput" placeholder="Search premixes..." oninput="filterSearch()">
        </div>
    </div>
</div>

<!-- ══ PRODUCT GRID ═══════════════════════════════════════════ -->
<div class="prod-section">
    <div class="results-count">Showing <span id="resultsNum"><?php echo count($products); ?></span> products</div>
    <div class="prod-grid" id="prodGrid">

        <?php foreach($products as $p):
            $img = 'logo.jpg';
            if (!empty($p['image'])) {
                $img = (strpos($p['image'], '/') !== false) ? $p['image'] : 'uploads/' . $p['image'];
            }
            $isAvail = ($p['status'] === 'Available');
            $stars = ($p['id'] % 2 == 0) ? 5 : 4;
            $badgeText = !empty($p['badge']) ? $p['badge'] : 'Best Seller';
        ?>
        <div class="product-card"
             data-cat="<?php echo htmlspecialchars($p['category']); ?>"
             data-name="<?php echo strtolower(htmlspecialchars($p['name'])); ?>">

            <!-- Image Wrap -->
            <div class="prod-img-wrap">
                <button class="heart-btn" id="heart_<?php echo $p['id']; ?>"
                        onclick="event.stopPropagation(); toggleWishlist(<?php echo (int)$p['id']; ?>, '<?php echo addslashes($p['name']); ?>', <?php echo (float)$p['price']; ?>, '<?php echo addslashes($img); ?>')"
                        title="Save to Wishlist" type="button">
                    <svg id="heartSvg_<?php echo $p['id']; ?>" viewBox="0 0 24 24" fill="none" stroke="#8892A4" stroke-width="2">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </button>
                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" onerror="this.src='logo.jpg'">

                <?php if (!$isAvail): ?>
                <div class="coming-overlay">
                    <div class="coming-overlay-text">Coming Soon</div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Body -->
            <div class="product-body">
                <div class="product-top-row">
                    <span class="prod-cat-chip"><?php echo htmlspecialchars($p['category']); ?></span>
                    <span class="prod-badge-chip badge-bestseller"><?php echo htmlspecialchars($badgeText); ?></span>
                </div>

                <div class="product-name"><?php echo htmlspecialchars($p['name']); ?></div>
                <div class="product-desc"><?php echo htmlspecialchars($p['description']); ?></div>

                <div class="product-stars">
                    <?php for($s=1; $s<=5; $s++): ?>
                    <svg class="star" viewBox="0 0 24 24" fill="<?php echo $s <= $stars ? '#F59E0B' : '#CBD5E1'; ?>"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <?php endfor; ?>
                    <span class="product-stars-count">(<?php echo $stars == 5 ? '5.0' : '4.8'; ?>)</span>
                </div>

                <?php if ($isAvail): ?>
                <div class="product-price">
                    &#8377;<?php echo number_format($p['price'], 2); ?>
                    <small>/pack</small>
                </div>
                <div class="product-actions">
                    <button class="btn-add-cart"
                            onclick="event.stopPropagation(); addToCart(<?php echo $p['id']; ?>, <?php echo htmlspecialchars(json_encode($p['name']), ENT_QUOTES); ?>, <?php echo $p['price']; ?>, <?php echo htmlspecialchars(json_encode($img), ENT_QUOTES); ?>)">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39A2 2 0 009.6 16h9.72a2 2 0 001.99-1.61L23 6H6"/></svg>
                        Add to Cart
                    </button>
                    <button class="btn-buy-now"
                            onclick="event.stopPropagation(); buyNow(<?php echo $p['id']; ?>, <?php echo htmlspecialchars(json_encode($p['name']), ENT_QUOTES); ?>, <?php echo $p['price']; ?>, <?php echo htmlspecialchars(json_encode($img), ENT_QUOTES); ?>)">
                        Buy Now
                    </button>
                </div>
                <?php else: ?>
                <div class="product-price" style="color: #94A3B8; font-size: 14px; font-weight: 600; margin-top: auto;">
                    Price TBA
                </div>
                <div class="product-actions">
                    <button class="btn-add-cart" style="background: #475569; color: #FFFFFF; cursor: not-allowed; opacity: 0.85;" disabled>
                        Coming Soon
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <!-- No Results -->
        <div class="no-results" id="noResults" style="display:none; grid-column:1/-1; text-align:center; padding:60px 20px;">
            <div style="width:60px; height:60px; border-radius:50%; background:rgba(245,130,31,0.1); margin:0 auto 16px; display:flex; align-items:center; justify-content:center;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#F5821F" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            </div>
            <h3 style="font-size:18px; font-weight:800; color:var(--text, #0D1117); margin-bottom:6px;">No products found</h3>
            <p style="color:#64748B;">Try a different search term or select another category filter.</p>
        </div>
    </div>
</div>

<script>
// ---- Buy Now ----
function buyNow(id, name, price, image) {
    if (window._isNavigating) return;
    window._isNavigating = true;

    addToCart(id, name, price, image);
    <?php if (!isset($isLogin) || !$isLogin): ?>
    window.location.href = 'login.php?redirect=Adderes.php';
    <?php else: ?>
    window.location.href = 'Adderes.php';
    <?php endif; ?>
}

// ---- Filter by category ----
function filterCat(btn, cat) {
    document.querySelectorAll('.filter-btn').forEach(function(b){ b.classList.remove('active'); });
    btn.classList.add('active');
    window._activeCat = cat;
    applyFilters();
}

// ---- Search ----
function filterSearch() {
    applyFilters();
}

function applyFilters() {
    var cat = window._activeCat || 'all';
    var q = (document.getElementById('searchInput').value || '').toLowerCase().trim();
    var cards = document.querySelectorAll('.product-card');
    var visible = 0;
    for (var i = 0; i < cards.length; i++) {
        var c = cards[i];
        var cardCat = c.getAttribute('data-cat') || '';
        var cardName = c.getAttribute('data-name') || '';
        var catOk = (cat === 'all') || (cardCat === cat);
        var searchOk = (q === '') || (cardName.indexOf(q) !== -1);
        if (catOk && searchOk) { c.style.display = ''; visible++; }
        else { c.style.display = 'none'; }
    }
    document.getElementById('resultsNum').textContent = visible;
    var nr = document.getElementById('noResults');
    if (nr) { nr.style.display = (visible === 0 && cards.length > 0) ? '' : 'none'; }
}

// ---- URL param pre-filter ----
window._activeCat = 'all';
window.addEventListener('DOMContentLoaded', function() {
    var urlParams = new URLSearchParams(window.location.search);
    var cat = urlParams.get('cat');
    if (cat) {
        window._activeCat = cat;
        document.querySelectorAll('.filter-btn').forEach(function(b) {
            if (b.getAttribute('data-cat') === cat) { b.classList.add('active'); }
            else { b.classList.remove('active'); }
        });
    }
    applyFilters();
    renderWishlistState();
});

/* Product page combo countdown */
(function(){
    var key = 'qwiksy_combo_end';
    var end = parseInt(localStorage.getItem(key) || '0');
    var now = Math.floor(Date.now()/1000);
    if (!end || end < now) { end = now + (23*3600) + (59*60) + 59; localStorage.setItem(key, end.toString()); }
    function tick(){
        var left = end - Math.floor(Date.now()/1000);
        if(left < 0){ left = 0; }
        var h = Math.floor(left/3600), m = Math.floor((left%3600)/60), s = left%60;
        function pad(n){ return n < 10 ? '0'+n : ''+n; }
        var hE = document.getElementById('p_cdH'), mE = document.getElementById('p_cdM'), sE = document.getElementById('p_cdS');
        if(hE) hE.textContent = pad(h); if(mE) mE.textContent = pad(m); if(sE) sE.textContent = pad(s);
        if(left > 0){ setTimeout(tick, 1000); } else { end = Math.floor(Date.now()/1000)+(23*3600)+(59*60)+59; localStorage.setItem(key,end.toString()); setTimeout(tick,1000); }
    }
    tick();
})();

function addComboToCartOnly(){
    var comboItem = {
        id: 999,
        name: 'Special Combo Offer (Thepla + Khichu + Gota Premix)',
        price: 199,
        image: 'logo.jpg',
        qty: 1
    };
    var cart = JSON.parse(localStorage.getItem('qwiksy_cart') || '[]');
    var found = false;
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].id == comboItem.id) {
            cart[i].qty = (cart[i].qty || 1) + 1;
            found = true;
            break;
        }
    }
    if (!found) { cart.push(comboItem); }
    localStorage.setItem('qwiksy_cart', JSON.stringify(cart));
    if (typeof updateCartBadge === 'function') { updateCartBadge(); }
    if (typeof showFloatingCartBar === 'function') {
        showFloatingCartBar(comboItem.name, comboItem.image, comboItem.price);
    }
}

function addComboToCart(){
    if (window._isNavigating) return;
    window._isNavigating = true;

    var comboItem = {
        id: 999,
        name: 'Special Combo Offer (Thepla + Khichu + Gota Premix)',
        price: 199,
        image: 'logo.jpg',
        qty: 1
    };
    var cart = JSON.parse(localStorage.getItem('qwiksy_cart') || '[]');
    var found = false;
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].id == comboItem.id) {
            cart[i].qty = (cart[i].qty || 1) + 1;
            found = true;
            break;
        }
    }
    if (!found) { cart.push(comboItem); }
    localStorage.setItem('qwiksy_cart', JSON.stringify(cart));
    if (typeof updateCartBadge === 'function') { updateCartBadge(); }

    <?php if (!isset($isLogin) || !$isLogin): ?>
    window.location.href = 'login.php?redirect=Adderes.php';
    <?php else: ?>
    window.location.href = 'Adderes.php';
    <?php endif; ?>
}
</script>

<?php include "footer.php"; ?>
