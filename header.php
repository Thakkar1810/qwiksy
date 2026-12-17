<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once "config.php"; /* also includes auth.php */

/* --- Token-based auth --- */
$authUser    = auth_check_user($conn);
$authAdmin   = auth_check_admin($conn);
$isLogin     = ($authUser  !== false);
$isAdmin     = ($authAdmin !== false);
$userName    = $isLogin ? $authUser['fullname'] : '';
$userEmail   = $isLogin ? $authUser['email']    : '';
$userInitial = ($userName !== '') ? strtoupper(substr($userName, 0, 1)) : 'U';

$userOrderCount = 0;
if ($isLogin) {
    $uidHdr = (int)$authUser['user_id'];
    $ocRes  = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM orders WHERE user_id=$uidHdr");
    if ($ocRes) {
        $ocRow = mysqli_fetch_assoc($ocRes);
        $userOrderCount = (int)$ocRow['cnt'];
    }
}

$pageTitle = isset($pageTitle) ? $pageTitle : 'Qwiksy';
$curPage   = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light" id="htmlRoot">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle); ?> | Qwiksy</title>
<meta name="description" content="Qwiksy — Authentic Gujarati instant premixes since 1991. Thepla, Dhokla, Khaman, Handvo and more. 100% vegetarian, zero preservatives.">
<script>
/* Run before body paint to avoid theme flicker AND prevent colored line at top */
(function(){
    var t = localStorage.getItem('qwiksy_theme') || 'light';
    var d = document.documentElement;
    d.setAttribute('data-theme', t);
    d.style.background = (t === 'dark') ? '#0D1117' : '#FFF8EF';
    d.style.margin = '0';
    d.style.padding = '0';
})();
</script>
<style>
/* Design System */

/* --- RESET --- */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html, body { margin: 0 !important; padding: 0 !important; border: none !important; outline: none !important; }
html {
    scroll-behavior: smooth;
    background: var(--bg) !important;
    overflow-x: hidden;
}
html[data-theme="dark"] { background: #0D1117 !important; }

/* --- DESIGN TOKENS: LIGHT MODE --- */
:root {
    --bg:        #FFF8EF;
    --bg-alt:    #FFFDF9;
    --card:      #FFFFFF;
    --navy:      #122A4D;
    --navy-2:    #1E3D6B;
    --orange:    #F5821F;
    --orange-d:  #D96A0F;
    --orange-l:  #FFF0E2;
    --orange-2:  #FFB066;
    --text:      #122A4D;
    --text-soft: #5B6472;
    --text-xs:   #8891A0;
    --border:    #FFE0C0;
    --border-2:  #FFEEDA;
    --cream:     #FFF8EF;
    --cream-2:   #FFEEDA;
    --success:   #1a7a3a;
    --success-bg:#E8FFF0;
    --error:     #c0392b;
    --error-bg:  #FFF0F0;
    --warn:      #D97706;
    --warn-bg:   #FEF3C7;
    --info:      #1d4ed8;
    --info-bg:   #EFF6FF;
    --shadow:    0 2px 12px rgba(18,42,77,0.08);
    --shadow-md: 0 6px 24px rgba(18,42,77,0.12);
    --shadow-lg: 0 16px 48px rgba(18,42,77,0.16);
    --radius:    14px;
    --radius-sm: 8px;
    --radius-lg: 22px;
    --tr:        0.25s ease;
}

/* --- DESIGN TOKENS: DARK MODE --- */
[data-theme="dark"] {
    --bg:        #0D1117;
    --bg-alt:    #0D1117;
    --card:      #1C2533;
    --navy:      #F8FAFC;
    --navy-2:    #E2E8F0;
    --orange:    #F5821F;
    --orange-d:  #E57310;
    --orange-l:  rgba(245,130,31,0.18);
    --orange-2:  #FF9D42;
    --text:      #FFFFFF;
    --text-soft: #CBD5E1;
    --text-xs:   #94A3B8;
    --border:    #2D3748;
    --border-2:  #243047;
    --cream:     #1C2533;
    --cream-2:   #243047;
    --success:   #2ECC71;
    --success-bg:#0D2E1A;
    --error:     #E74C3C;
    --error-bg:  #2E0D0D;
    --warn:      #F59E0B;
    --warn-bg:   #292013;
    --info:      #60a5fa;
    --info-bg:   #1e3a5f;
    --shadow:    0 2px 12px rgba(0,0,0,0.35);
    --shadow-md: 0 6px 24px rgba(0,0,0,0.4);
    --shadow-lg: 0 16px 48px rgba(0,0,0,0.5);
}

/* --- BASE --- */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, Arial, sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    overflow-x: hidden;
    transition: background var(--tr), color var(--tr);
}
main, .main-content { flex: 1; }
a { text-decoration: none; color: inherit; }
img { max-width: 100%; display: block; }

/* Buttons */
.btn {
    display: inline-flex; align-items: center; justify-content: center;
    gap: 7px; padding: 10px 22px; border-radius: var(--radius-sm);
    font-size: 14px; font-weight: 700; cursor: pointer;
    border: 2px solid transparent; transition: all var(--tr);
    text-decoration: none; white-space: nowrap;
}
.btn-primary {
    background: var(--orange); color: #fff; border-color: var(--orange);
}
.btn-primary:hover { background: var(--orange-d); border-color: var(--orange-d); transform: translateY(-1px); box-shadow: 0 4px 16px rgba(245,130,31,0.35); }
.btn-outline {
    background: transparent; color: var(--orange); border-color: var(--orange);
}
.btn-outline:hover { background: var(--orange); color: #fff; }
.btn-ghost {
    background: var(--cream-2); color: var(--text); border-color: var(--border);
}
.btn-ghost:hover { background: var(--orange-l); border-color: var(--orange); color: var(--orange); }
.btn-sm  { padding: 7px 14px; font-size: 12.5px; }
.btn-lg  { padding: 14px 32px; font-size: 15px; }
.btn-block { width: 100%; }
.btn-danger { background: var(--error); color: #fff; border-color: var(--error); }
.btn-danger:hover { opacity: 0.88; }

/* Forms */
.form-group { margin-bottom: 18px; }
.form-group label {
    display: block; font-size: 13px; font-weight: 700;
    color: var(--text-soft); margin-bottom: 6px; letter-spacing: 0.02em;
}
.form-control {
    width: 100%; padding: 10px 14px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    background: var(--bg-alt);
    color: var(--text);
    font-size: 14px;
    font-family: inherit;
    transition: border-color var(--tr), box-shadow var(--tr);
}
.form-control:focus {
    outline: none;
    border-color: var(--orange);
    box-shadow: 0 0 0 3px rgba(245,130,31,0.15);
}
.form-control::placeholder { color: var(--text-xs); }
textarea.form-control { resize: vertical; min-height: 90px; }

/* Alerts */
.alert {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 16px; border-radius: var(--radius-sm);
    font-size: 13.5px; font-weight: 500; margin-bottom: 16px;
    border-left: 4px solid;
}
.alert-success { background: var(--success-bg); color: var(--success); border-color: var(--success); }
.alert-error   { background: var(--error-bg);   color: var(--error);   border-color: var(--error); }
.alert-warn    { background: var(--warn-bg);     color: var(--warn);    border-color: var(--warn); }
.alert-info    { background: var(--info-bg);     color: var(--info);    border-color: var(--info); }

/* Cards */
.card-base {
    background: var(--card); border: 1.5px solid var(--border);
    border-radius: var(--radius); box-shadow: var(--shadow);
}
.card-header {
    padding: 16px 22px; border-bottom: 1.5px solid var(--border);
    font-size: 15px; font-weight: 800; color: var(--text);
    display: flex; align-items: center; gap: 8px;
}
.card-body  { padding: 22px; }

/* Top marquee bar */
.top-bar {
    background: #122A4D !important;
    color: #fff !important;
    height: 32px;
    overflow: hidden;
    white-space: nowrap;
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 0.04em;
    position: relative;
    margin: 0;
    padding: 0;
}
.marquee-track {
    display: inline-block;
    animation: marqueeScroll 28s linear infinite;
    padding-top: 7px;
}
@keyframes marqueeScroll {
    0%   { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

/* Sticky header */
.site-header {
    position: sticky; top: 0; z-index: 900;
    background: var(--card);
    border-bottom: 1.5px solid var(--border);
    box-shadow: var(--shadow);
    transition: background var(--tr);
}
.nav-inner {
    max-width: 1280px; margin: 0 auto;
    display: flex; align-items: center; gap: 16px;
    padding: 10px 24px;
}

/* Brand */
.nav-brand {
    display: flex; align-items: center; gap: 10px;
    text-decoration: none; flex-shrink: 0;
}
.nav-logo-ring {
    width: 44px; height: 44px; border-radius: 50%;
    border: 2px dashed var(--orange);
    padding: 2px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.nav-logo-ring img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
.nav-brand-text h2 { font-size: 16px; font-weight: 900; color: var(--orange); line-height: 1; }
.nav-brand-text span { font-size: 10px; color: var(--text-soft); display: block; }

/* Nav links */
.nav-links {
    list-style: none; display: flex; align-items: center;
    gap: 2px; margin-left: auto;
}
.nav-links > li { position: relative; }
.nav-links > li > a {
    display: flex; align-items: center; gap: 5px;
    padding: 8px 13px; border-radius: var(--radius-sm);
    font-size: 14px; font-weight: 600; color: var(--text-soft);
    text-decoration: none; transition: all var(--tr);
}
.nav-links > li > a:hover,
.nav-links > li > a.active {
    color: var(--orange); background: var(--orange-l);
}

/* Cart button */
.cart-nav-btn {
    position: relative;
    display: flex; align-items: center; gap: 6px;
    padding: 8px 13px; border-radius: var(--radius-sm);
    font-size: 14px; font-weight: 600; color: var(--text-soft);
    text-decoration: none; transition: all var(--tr);
}
.cart-nav-btn:hover { color: var(--orange); background: var(--orange-l); }
.cart-nav-btn.active { color: var(--orange); background: var(--orange-l); }
.cart-count-badge {
    display: none; position: absolute; top: 1px; right: 2px;
    background: var(--orange); color: #fff;
    font-size: 10px; font-weight: 800;
    border-radius: 50%; width: 17px; height: 17px;
    align-items: center; justify-content: center;
    line-height: 1;
}
.cart-count-badge.show { display: flex; }

/* Login pill */
.login-pill {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 18px; border-radius: 50px;
    background: var(--orange); color: #fff;
    font-size: 13.5px; font-weight: 700; text-decoration: none;
    transition: all var(--tr);
}
.login-pill:hover { background: var(--orange-d); transform: translateY(-1px); box-shadow: 0 4px 14px rgba(245,130,31,.35); }

/* My account dropdown */
.nav-dropdown { position: relative; }
.ddtrigger {
    display: flex; align-items: center; gap: 8px;
    padding: 6px 13px; border-radius: var(--radius-sm);
    cursor: pointer; font-size: 14px; font-weight: 600;
    color: var(--text-soft); transition: all var(--tr);
    user-select: none;
    border: none; background: none; outline: none;
    font-family: inherit; line-height: inherit;
}
.ddtrigger:hover { color: var(--orange); background: var(--orange-l); }
.nav-user-avatar {
    width: 30px; height: 30px; border-radius: 50%;
    background: var(--orange); color: #fff;
    font-size: 13px; font-weight: 800;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.nav-user-name { max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.dd-arrow {
    width: 8px; height: 8px;
    border-right: 2px solid currentColor;
    border-bottom: 2px solid currentColor;
    transform: rotate(45deg) translateY(-2px);
    transition: transform 0.3s ease;
    flex-shrink: 0;
}
.nav-dropdown.open .dd-arrow { transform: rotate(-135deg) translateY(-2px); }

/* Transparent bridge so mouse can travel from trigger to menu */
.nav-dropdown::after {
    content: '';
    position: absolute;
    top: 100%; left: 0; right: 0;
    height: 12px; /* covers the calc(100% + 8px) gap */
    z-index: 998;
    display: none;
}
.nav-dropdown.open::after { display: block; }

.dropdown-menu {
    display: none;
    position: absolute; top: calc(100% + 10px); right: 0;
    width: 268px;
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow-lg);
    z-index: 999;
    overflow: hidden;
    opacity: 0;
    transform: translateY(-8px) scale(0.97);
    transition: opacity 0.2s ease, transform 0.2s ease;
    pointer-events: none;
}
.nav-dropdown.open .dropdown-menu {
    display: block;
    opacity: 1;
    transform: translateY(0) scale(1);
    pointer-events: all;
}
/* Keep display block during animation */
@keyframes ddOpen { from { opacity:0; transform:translateY(-8px) scale(0.97); } to { opacity:1; transform:translateY(0) scale(1); } }

/* Account card at top of dropdown */
.dd-account-card {
    display: flex; align-items: center; gap: 12px;
    padding: 14px 16px;
    background: linear-gradient(135deg, var(--orange-l), var(--cream-2));
    border-bottom: 1.5px solid var(--border);
}
.dd-avatar {
    width: 40px; height: 40px; border-radius: 50%;
    background: var(--orange); color: #fff;
    font-size: 16px; font-weight: 800;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; border: 2px solid rgba(255,255,255,0.4);
}
.dd-account-name { font-size: 13.5px; font-weight: 800; color: var(--text); }
.dd-account-sub  { font-size: 11px;   color: var(--text-soft); margin-top: 1px; max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

/* Stats row */
.dd-stats-row {
    display: flex; gap: 0;
    border-bottom: 1.5px solid var(--border);
}
.dd-stat {
    flex: 1; text-align: center; padding: 10px 8px;
    border-right: 1.5px solid var(--border);
}
.dd-stat:last-child { border-right: none; }
.dd-stat-num   { display: block; font-size: 18px; font-weight: 900; color: var(--orange); }
.dd-stat-label { font-size: 10.5px; color: var(--text-soft); font-weight: 500; }

/* Dropdown links */
.dropdown-menu a {
    display: flex; align-items: center; gap: 11px;
    padding: 10px 16px; color: var(--text-soft);
    font-size: 13.5px; font-weight: 600; text-decoration: none;
    transition: all var(--tr);
    position: relative;
}
.dropdown-menu a:hover {
    background: var(--orange-l); color: var(--orange);
}
.dm-icon {
    width: 28px; height: 28px; border-radius: 6px;
    background: var(--cream-2); border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; transition: background var(--tr);
}
.dm-icon svg { width: 13px; height: 13px; }
.dropdown-menu a:hover .dm-icon { background: var(--orange); border-color: var(--orange); }
.dropdown-menu a:hover .dm-icon svg { stroke: #fff; }
.dm-badge {
    margin-left: auto; background: var(--orange); color: #fff;
    font-size: 10px; font-weight: 800; padding: 1px 6px;
    border-radius: 50px;
}
/* Logout link */
.dd-danger { color: var(--error) !important; border-top: 1.5px solid var(--border); }
.dd-danger:hover { background: var(--error-bg) !important; color: var(--error) !important; }
.dd-danger .dm-icon { border-color: rgba(192,57,43,0.2); }
.dd-danger:hover .dm-icon { background: var(--error) !important; border-color: var(--error) !important; }

/* Dark mode toggle */
.theme-toggle-wrap {
    display: flex; align-items: center; gap: 7px;
    padding: 5px 10px; border-radius: 50px;
    cursor: pointer;
    background: rgba(255,255,255,0.05);
    border: 1.5px solid var(--border);
    transition: background var(--tr), border-color var(--tr);
    flex-shrink: 0; user-select: none;
}
[data-theme="light"] .theme-toggle-wrap { background: rgba(0,0,0,0.03); }
.theme-toggle-wrap:hover { border-color: var(--orange); }
.toggle-track {
    width: 38px; height: 20px; background: var(--border);
    border-radius: 10px; position: relative; transition: background 0.3s; flex-shrink: 0;
}
[data-theme="dark"]  .toggle-track { background: var(--orange); }
.toggle-knob {
    position: absolute; width: 14px; height: 14px;
    background: #fff; border-radius: 50%;
    top: 3px; left: 3px; transition: transform 0.3s;
    box-shadow: 0 1px 4px rgba(0,0,0,0.25);
}
[data-theme="dark"] .toggle-knob { transform: translateX(18px); }
.ico-sun  { width: 16px; height: 16px; position: relative; flex-shrink: 0; }
.ico-sun::before { content:''; position:absolute; width:7px; height:7px; background:var(--orange); border-radius:50%; top:50%; left:50%; transform:translate(-50%,-50%); }
.ico-sun::after  { content:''; position:absolute; inset:0; border-radius:50%; box-shadow: 0 -6px 0 1.5px var(--orange), 0 6px 0 1.5px var(--orange), -6px 0 0 1.5px var(--orange), 6px 0 0 1.5px var(--orange); }
.ico-moon { width: 16px; height: 16px; position: relative; flex-shrink: 0; }
.ico-moon::before { content:''; position:absolute; width:12px; height:12px; background:var(--text-soft); border-radius:50%; top:2px; left:2px; }
.ico-moon::after  { content:''; position:absolute; width:10px; height:10px; background:var(--card); border-radius:50%; top:0; left:6px; }

/* Page hero */
.page-hero {
    background: linear-gradient(135deg, var(--navy), var(--navy-2));
    color: #fff; padding: 56px 24px; text-align: center;
}
.page-hero h1  { font-size: 34px; font-weight: 900; margin-bottom: 10px; }
.page-hero p   { font-size: 15px; opacity: 0.75; max-width: 520px; margin: 0 auto; }
.page-hero-sm  { padding: 32px 24px; }
.page-hero-sm h1 { font-size: 26px; }

/* Section utilities */
.section { padding: 64px 24px; }
.section-sm { padding: 40px 24px; }
.container { max-width: 1200px; margin: 0 auto; }
.sec-title { text-align: center; margin-bottom: 40px; }
.sec-title span {
    display: inline-block; background: var(--orange-l);
    color: var(--orange); font-size: 11.5px; font-weight: 800;
    letter-spacing: 0.12em; text-transform: uppercase;
    padding: 4px 14px; border-radius: 50px; margin-bottom: 10px;
    border: 1px solid var(--border);
}
.sec-title h2 {
    font-size: 30px; font-weight: 900; color: var(--text); margin-bottom: 8px;
    line-height: 1.2;
}
.sec-title p { color: var(--text-soft); font-size: 15px; max-width: 520px; margin: 0 auto; }

/* Product cards */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 24px;
}
.prod-card {
    background: var(--card); border: 1.5px solid var(--border);
    border-radius: var(--radius); overflow: hidden;
    transition: transform var(--tr), box-shadow var(--tr);
    position: relative;
}
.prod-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-md); }
.prod-img { width: 100%; height: 200px; object-fit: cover; display: block; }
.prod-img-wrap { position: relative; overflow: hidden; }
.prod-img-wrap img { transition: transform 0.4s ease; }
.prod-card:hover .prod-img-wrap img { transform: scale(1.06); }
.prod-badge {
    position: absolute; top: 10px; left: 10px;
    background: var(--orange); color: #fff;
    font-size: 10.5px; font-weight: 800; padding: 3px 10px;
    border-radius: 50px; letter-spacing: 0.04em;
}
.prod-body { padding: 16px; }
.prod-cat  { font-size: 11px; font-weight: 700; color: var(--orange); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 5px; }
.prod-name { font-size: 15.5px; font-weight: 800; color: var(--text); margin-bottom: 7px; }
.prod-desc { font-size: 12.5px; color: var(--text-soft); line-height: 1.5; margin-bottom: 12px; }
.prod-price {
    font-size: 20px; font-weight: 900; color: var(--orange);
    margin-bottom: 12px;
}
.prod-price small { font-size: 13px; color: var(--text-soft); font-weight: 500; text-decoration: line-through; margin-left: 5px; }
.prod-actions { display: flex; gap: 8px; }
.coming-soon-overlay {
    position: absolute; inset: 0;
    background: rgba(0,0,0,0.55);
    display: flex; align-items: center; justify-content: center;
    border-radius: var(--radius);
}
.coming-soon-tag {
    background: var(--warn); color: #fff;
    padding: 8px 20px; border-radius: 50px;
    font-size: 13px; font-weight: 800; letter-spacing: 0.06em;
}

/* Tables */
.tbl { width: 100%; border-collapse: collapse; font-size: 13.5px; }
.tbl th {
    background: var(--orange-l); color: var(--navy);
    padding: 12px 14px; text-align: left; font-weight: 700;
    font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;
    border-bottom: 2px solid var(--border);
}
.tbl td {
    padding: 12px 14px; border-bottom: 1px solid var(--border);
    color: var(--text); vertical-align: middle;
}
.tbl tr:last-child td { border-bottom: none; }
.tbl tr:hover td { background: var(--orange-l); }
[data-theme="dark"] .tbl th { background: #1a2235; color: var(--text); }
[data-theme="dark"] .tbl tr:hover td { background: rgba(245,130,31,0.06); }

/* Empty state */
.empty-state { text-align: center; padding: 60px 24px; color: var(--text-soft); }
.empty-state-icon {
    width: 64px; height: 64px; background: var(--border-2);
    border-radius: 50%; margin: 0 auto 18px;
    display: flex; align-items: center; justify-content: center;
}
.empty-state h3 { font-size: 18px; color: var(--text); margin-bottom: 8px; }
.empty-state p  { font-size: 14px; margin-bottom: 22px; }

/* Steps bar */
.steps-bar {
    display: flex; align-items: center; justify-content: center;
    gap: 0; margin-bottom: 30px; flex-wrap: wrap;
}
.step-item {
    display: flex; align-items: center; gap: 7px;
    font-size: 13px; font-weight: 600; color: var(--text-soft);
}
.step-num {
    width: 28px; height: 28px; border-radius: 50%;
    background: var(--border-2); color: var(--text-soft);
    display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 13px; flex-shrink: 0;
}
.step-item.done   .step-num { background: var(--success); color: #fff; }
.step-item.active .step-num { background: var(--orange);  color: #fff; }
.step-item.active           { color: var(--text); }
.step-sep { width: 44px; height: 2px; background: var(--border-2); margin: 0 6px; }
.step-item.done + .step-sep { background: var(--success); }

/* Stars (css only) */
.stars { display: flex; gap: 2px; align-items: center; }
.star {
    width: 12px; height: 12px;
    background: var(--orange);
    clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
}
.star.empty { background: var(--border); }
.star.half  { background: linear-gradient(90deg, var(--orange) 50%, var(--border) 50%); }

/* Scroll progress bar */
#scrollProgress {
    position: fixed; top: 0; left: 0; height: 2px;
    background: var(--orange); z-index: 9998; width: 0;
    transition: width 0.15s linear;
    pointer-events: none;
}

/* Page loader */
#pageLoader {
    position: fixed; top: 0; left: 0; height: 2px;
    background: linear-gradient(90deg, var(--orange), var(--orange-2));
    z-index: 9999; width: 0;
    transition: width 0.3s ease, opacity 0.25s ease;
    pointer-events: none;
    opacity: 0;
    display: none;
}

/* Toast */
#toastContainer {
    position: fixed; bottom: 24px; right: 24px; z-index: 9999;
    display: flex; flex-direction: column; gap: 8px;
    pointer-events: none;
}
.toast {
    background: var(--card); border: 1.5px solid var(--border);
    border-left: 4px solid var(--orange);
    border-radius: var(--radius-sm); padding: 12px 18px;
    font-size: 13.5px; font-weight: 600; color: var(--text);
    box-shadow: var(--shadow-md);
    animation: toastIn 0.3s ease, toastOut 0.3s ease 2.7s forwards;
    pointer-events: all; min-width: 240px;
}
@keyframes toastIn  { from { opacity:0; transform:translateX(24px); } to { opacity:1; transform:translateX(0); } }
@keyframes toastOut { from { opacity:1; transform:translateX(0); }  to { opacity:0; transform:translateX(24px); } }

/* Shimmer (loading placeholder) */
.shimmer {
    background: linear-gradient(90deg, var(--cream-2) 25%, var(--bg-alt) 50%, var(--cream-2) 75%);
    background-size: 400% 100%; animation: shimmer 1.4s infinite; border-radius: 6px;
}
@keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

/* Responsive */
@media (max-width: 900px) {
    .nav-inner { flex-wrap: wrap; padding: 8px 14px; gap: 6px; }
    .nav-links { gap: 0; }
    .nav-links > li > a { font-size: 12.5px; padding: 6px 10px; }
    .page-hero h1 { font-size: 26px; }
    .sec-title h2 { font-size: 24px; }
}
@media (max-width: 600px) {
    .nav-brand-text span { display: none; }
    .nav-links { justify-content: center; }
    .nav-user-name { display: none; }
}

/* Dark mode overrides */

/* --- Stats bar (index.php) --- */
[data-theme="dark"] .stats-bar-wrap { background: #181f2c; }
[data-theme="dark"] .stats-bar      { background: #1C2533; border-color: #2D3748; box-shadow: 0 8px 32px rgba(0,0,0,0.4); }
[data-theme="dark"] .stat-item      { border-color: #2D3748; }
[data-theme="dark"] .stat-label     { color: #8B96A5; }
[data-theme="dark"] .stat-divider   { background: #2D3748; }

/* --- Hero section --- */
[data-theme="dark"] .hero-section    { background: linear-gradient(135deg,#050a12 0%,#0a1628 50%,#0d1e3a 100%); }
[data-theme="dark"] .hero-eyebrow   { background: rgba(245,130,31,0.15); border-color: rgba(245,130,31,0.35); }
[data-theme="dark"] .trust-icon     { background: rgba(245,130,31,0.15); }
[data-theme="dark"] .hero-ring-outer { border-color: rgba(245,130,31,0.25); }
[data-theme="dark"] .hero-ring-mid  { border-color: rgba(245,130,31,0.15); }

/* --- Category cards (index.php) --- */
[data-theme="dark"] .cat-card        { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .cat-card:hover  { border-color: var(--orange); background: #243047; }
[data-theme="dark"] .cat-icon-wrap   { background: rgba(245,130,31,0.1); }
[data-theme="dark"] .cat-card h3     { color: #E8ECF0; }
[data-theme="dark"] .cat-card p      { color: #8B96A5; }

/* --- Products strip (index.php) --- */
[data-theme="dark"] .products-strip-section { background: #0D1117; }
[data-theme="dark"] .prod-card       { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .prod-card:hover { border-color: var(--orange); }
[data-theme="dark"] .prod-card-cat   { color: var(--orange); }
[data-theme="dark"] .prod-card-body h3 { color: #E8ECF0; }
[data-theme="dark"] .prod-card-price { color: var(--orange); }
[data-theme="dark"] .prod-card-price span { color: #8B96A5; }
[data-theme="dark"] .btn-atc         { background: var(--orange); }

/* --- Why cards (index.php) --- */
[data-theme="dark"] .why-card        { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .why-card:hover  { border-color: var(--orange); }
[data-theme="dark"] .why-icon-wrap   { background: rgba(245,130,31,0.1); }
[data-theme="dark"] .why-card h3     { color: #E8ECF0; }
[data-theme="dark"] .why-card p      { color: #8B96A5; }

/* Combo */
[data-theme="dark"] .combo-section   { background: linear-gradient(135deg,#0D1117 0%,#141b28 50%,#0D1117 100%) !important; }
[data-theme="dark"] .combo-card      { background: #1C2533 !important; border-color: #3D2E12 !important; }
[data-theme="dark"] .combo-footer    { background: linear-gradient(90deg,#1a2235,#1C2533) !important; border-color: #2D3748 !important; }
[data-theme="dark"] .combo-prod-card { background: #243047 !important; border-color: #3D4F6B !important; }
[data-theme="dark"] .combo-prod-name { color: #E8ECF0 !important; }
[data-theme="dark"] .combo-prod-desc { color: #8892A4 !important; }
[data-theme="dark"] .combo-footer-text h4 { color: #E8ECF0 !important; }
[data-theme="dark"] .combo-footer-text p  { color: #8892A4 !important; }
[data-theme="dark"] .combo-guarantees    { color: #8892A4 !important; }

/* Product page */
[data-theme="dark"] .product-card    { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .product-card:hover { border-color: var(--orange); }
[data-theme="dark"] .product-name    { color: #E8ECF0; }
[data-theme="dark"] .product-desc    { color: #8B96A5; }
[data-theme="dark"] .product-price   { color: var(--orange); }
[data-theme="dark"] .prod-cat-chip   { background: rgba(245,130,31,0.12); color: var(--orange); border-color: rgba(245,130,31,0.25); }
[data-theme="dark"] .btn-add-cart    { background: var(--orange); }
[data-theme="dark"] .wishlist-strip  { background: rgba(245,130,31,0.08); border-color: #2D3748; }
[data-theme="dark"] .filter-bar      { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .filter-btn      { background: #243047; border-color: #2D3748; color: #8B96A5; }
[data-theme="dark"] .filter-btn.active { background: var(--orange); border-color: var(--orange); color: #fff; }
[data-theme="dark"] .search-wrap input { background: #243047; border-color: #2D3748; color: #E8ECF0; }
[data-theme="dark"] .results-count   { color: #8B96A5; }

/* Section titles */
[data-theme="dark"] .sec-title h2   { color: #E8ECF0; }
[data-theme="dark"] .sec-title p    { color: #8B96A5; }
[data-theme="dark"] .sec-eyebrow    { background: rgba(245,130,31,0.1); color: var(--orange); border-color: rgba(245,130,31,0.2); }

/* Section wraps */
[data-theme="dark"] .section-wrap   { background: transparent; }

/* Dashboard */
[data-theme="dark"] .dash-card      { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .tab-btn        { color: #8B96A5; }
[data-theme="dark"] .tab-btn.active { color: var(--orange); border-color: var(--orange); background: rgba(245,130,31,0.08); }

/* Forms */
[data-theme="dark"] .login-card     { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .tab-header     { background: #243047; border-color: #2D3748; }
[data-theme="dark"] .tab-item.active { background: #1C2533; color: var(--orange); }
[data-theme="dark"] .tab-item       { color: #8B96A5; }

/* Cart */
[data-theme="dark"] .cart-item      { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .order-summary  { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .qty-btn        { background: #243047; border-color: #2D3748; color: #E8ECF0; }

/* Invoice */
[data-theme="dark"] .timeline-item.done .tl-dot   { background: var(--success); }
[data-theme="dark"] .timeline-item.active .tl-dot { background: var(--orange); }

/* Recipes */
[data-theme="dark"] .recipe-card    { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .recipe-card:hover { border-color: var(--orange); }
[data-theme="dark"] .recipe-tag     { background: rgba(245,130,31,0.1); color: var(--orange); }

/* About */
[data-theme="dark"] .about-card     { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .contact-card   { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .value-card     { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .team-card      { background: #1C2533; border-color: #2D3748; }

/* Reviews */
[data-theme="dark"] .review-card    { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .review-card:hover { border-color: var(--orange); }
[data-theme="dark"] .rc-name        { color: #E8ECF0; }
[data-theme="dark"] .rc-text        { color: #8B96A5; }
[data-theme="dark"] .rating-summary { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .review-form-card { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .review-form-card h3 { color: #E8ECF0; }
[data-theme="dark"] .rating-bar-track   { background: #2D3748; }

/* Page hero */
[data-theme="dark"] .page-hero        { background: linear-gradient(135deg,#050a12,#0a1628,#0d1e3a); }
[data-theme="dark"] .prod-page-hero   { background: linear-gradient(135deg,#050a12,#0a1628,#0d1e3a); }
[data-theme="dark"] .reviews-hero     { background: linear-gradient(135deg,#050a12,#0a1628,#0d1e3a); }

/* CTA */
[data-theme="dark"] .cta-section     { background: #1C2533; border-color: #2D3748; }
[data-theme="dark"] .recipe-banner   { /* stays dark — it's already dark */ }

/* Nav contrast */
[data-theme="dark"] .nav-links > li > a { color: #F8FAFC !important; }
[data-theme="dark"] .nav-links > li > a:hover { color: var(--orange) !important; background: rgba(245,130,31,0.15); }
[data-theme="dark"] .nav-links > li > a.active { color: var(--orange) !important; background: rgba(245,130,31,0.2); }
[data-theme="dark"] .cart-nav-btn { color: #F8FAFC !important; }
[data-theme="dark"] .nav-brand-text span { color: #CBD5E1 !important; }
[data-theme="dark"] .nav-user-name { color: #F8FAFC !important; }
[data-theme="light"] .nav-links > li > a { color: #334155; }
[data-theme="light"] .nav-links > li > a:hover { color: var(--orange); }
[data-theme="light"] .nav-links > li > a.active { color: var(--orange); }

/* Top marquee bar dark scheme */
.top-bar { color-scheme: dark; }
[data-theme="dark"] .top-bar { background: #122A4D !important; color: #ffffff !important; }

/* Dark mode Login button fix */
[data-theme="dark"] .btn-login { color: var(--orange) !important; border-color: var(--orange) !important; }
[data-theme="dark"] .btn-login:hover { background: var(--orange) !important; color: #fff !important; }

/* Dark mode text readability fixes */
[data-theme="dark"] .hero-desc,
[data-theme="dark"] .hero-section p { color: #E2E8F0 !important; }
[data-theme="dark"] .section-title { color: #FFFFFF !important; }
[data-theme="dark"] .section-desc { color: #CBD5E1 !important; }
[data-theme="dark"] h1, [data-theme="dark"] h2, [data-theme="dark"] h3, [data-theme="dark"] h4 { color: #FFFFFF; }
[data-theme="dark"] p { color: #CBD5E1; }
[data-theme="dark"] .cat-card .cat-name { color: #FFFFFF; }
[data-theme="dark"] .cat-card .cat-desc { color: #CBD5E1; }
[data-theme="dark"] .prod-card .prod-name { color: #FFFFFF; }
[data-theme="dark"] .prod-card .prod-price { color: var(--orange); }
[data-theme="dark"] .val-card h4 { color: #FFFFFF; }
[data-theme="dark"] .val-card p { color: #CBD5E1; }
[data-theme="dark"] .stats-bar { background: #1C2533 !important; }

/* Wishlist heart button */
.heart-btn {
    position: absolute;
    top: 10px; right: 10px;
    width: 34px; height: 34px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(4px);
    border: 1.5px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: all 0.25s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    padding: 0; outline: none;
}
[data-theme="dark"] .heart-btn {
    background: rgba(22, 29, 41, 0.85);
    border-color: rgba(255,255,255,0.15);
}
.heart-btn:hover {
    transform: scale(1.15);
    background: #fff;
}
.heart-btn.wishlisted {
    background: #FFF0F0;
    border-color: #E74C3C;
    box-shadow: 0 4px 14px rgba(231, 76, 60, 0.35);
}
[data-theme="dark"] .heart-btn.wishlisted {
    background: rgba(231, 76, 60, 0.25);
    border-color: #E74C3C;
}
.heart-btn svg {
    width: 17px; height: 17px;
    transition: all 0.2s ease;
    pointer-events: none;
}
.heart-btn.wishlisted svg {
    transform: scale(1.1);
}
.heart-btn svg path {
    fill: none;
    stroke: #8892A4;
    transition: fill 0.25s ease, stroke 0.25s ease;
}
.heart-btn.wishlisted svg path {
    fill: #E74C3C !important;
    stroke: #E74C3C !important;
}

/* Animations & transitions */
@keyframes fadeInUpPage {
    0% { opacity: 0; transform: translateY(12px) scale(0.995); }
    100% { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes pulseGlow {
    0%, 100% { box-shadow: 0 0 12px rgba(245,130,31,0.2); }
    50% { box-shadow: 0 0 24px rgba(245,130,31,0.55); }
}
@keyframes floatAnim {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
}
@keyframes shimmerBtn {
    0% { left: -75%; }
    100% { left: 140%; }
}
@keyframes heartPop {
    0% { transform: scale(1); }
    40% { transform: scale(1.35); }
    70% { transform: scale(0.9); }
    100% { transform: scale(1); }
}

/* Instant 60fps Hardware Acceleration — Sections Paint Immediately Without Delay */
main, .page-hero, .about-wrap, .dash-wrap, .cart-wrap, .recipes-wrap, .contact-wrap, .prod-section, .hero-section {
    opacity: 1 !important;
    backface-visibility: hidden;
    transform: translateZ(0);
}

/* Premium Card 3D Lift & Glassmorphism Glow */
.card-base, .product-card, .prod-card, .recipe-card, .review-card, .val-card, .cat-card, .feature-card {
    transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), border-color 0.3s ease;
    backface-visibility: hidden;
    transform: translateZ(0);
}
.card-base:hover, .product-card:hover, .prod-card:hover, .recipe-card:hover, .review-card:hover, .val-card:hover, .cat-card:hover, .feature-card:hover {
    transform: translateY(-8px) scale(1.015);
    box-shadow: 0 18px 40px rgba(0,0,0,0.2), 0 0 22px rgba(245, 130, 31, 0.18);
    border-color: rgba(245, 130, 31, 0.4) !important;
}

/* Shiny Interactive Button Transitions */
.btn, .btn-primary, .btn-buy-now, .btn-add-cart, .btn-atc, .fcb-view-btn, .btn-login, .btn-outline {
    position: relative;
    overflow: hidden;
    transition: transform 0.2s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.25s ease, background 0.2s ease;
    backface-visibility: hidden;
}
.btn-primary::after, .btn-buy-now::after, .fcb-view-btn::after {
    content: '';
    position: absolute;
    top: -50%; left: -75%;
    width: 45%; height: 200%;
    background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.35) 50%, rgba(255,255,255,0) 100%);
    transform: rotate(25deg);
    transition: all 0.65s ease;
    pointer-events: none;
}
.btn-primary:hover::after, .btn-buy-now:hover::after, .fcb-view-btn:hover::after {
    animation: shimmerBtn 0.75s ease forwards;
}
.btn:active, .btn-primary:active, .btn-buy-now:active, .btn-add-cart:active, .filter-btn:active {
    transform: scale(0.96) !important;
}

/* Floating Badges & Icons */
.badge-pill, .nav-logo-ring, .hero-eyebrow {
    animation: floatAnim 4s ease-in-out infinite;
}

/* Image Zoom */
.prod-img-wrap img, .prod-card-img img, .recipe-img-wrap img {
    transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1) !important;
    backface-visibility: hidden;
}
.product-card:hover .prod-img-wrap img, .prod-card:hover .prod-card-img img, .recipe-card:hover .recipe-img-wrap img {
    transform: scale(1.08) !important;
}

/* Wishlist Heart Animation */
.heart-btn.wishlisted {
    animation: heartPop 0.35s ease-in-out;
}

/* Floating Cart Bar Smooth Slide & Glow */
.floating-cart-bar {
    transition: transform 0.45s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.35s ease, box-shadow 0.35s ease !important;
}
.floating-cart-bar.show {
    box-shadow: 0 16px 40px rgba(0,0,0,0.32), 0 0 28px rgba(245, 130, 31, 0.3) !important;
}

/* Dropdown Menu Smooth Scale & Fade */
.dropdown-menu {
    transform-origin: top right;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease, visibility 0.2s ease !important;
}

/* Tab Button Transition */
.dtab, .filter-btn {
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
}
.dtab:hover, .filter-btn:hover {
    transform: translateY(-2px);
}
.dtab.active, .filter-btn.active {
    transform: scale(1.03);
}

/* Cart bar */
.floating-cart-bar {
    position: fixed;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%) translateY(120px);
    width: calc(100% - 32px);
    max-width: 680px;
    z-index: 999999;
    background: var(--card);
    border: 2px solid var(--orange);
    border-radius: 16px;
    box-shadow: 0 12px 36px rgba(0,0,0,0.35);
    opacity: 0;
    visibility: hidden;
    transition: transform 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.3s ease, visibility 0.3s ease;
}
.floating-cart-bar.show {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(0);
}
.fcb-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 18px;
    gap: 16px;
}
.fcb-left {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}
.fcb-img-wrap {
    position: relative;
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border-radius: 10px;
    overflow: hidden;
    border: 1.5px solid var(--border);
    background: var(--cream-2);
}
.fcb-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.fcb-badge-check {
    position: absolute;
    bottom: -2px;
    right: -2px;
    width: 18px;
    height: 18px;
    background: var(--success);
    color: #fff;
    border-radius: 50%;
    font-size: 10px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid var(--card);
}
.fcb-details {
    min-width: 0;
}
.fcb-status {
    font-size: 11px;
    font-weight: 700;
    color: var(--success);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 2px;
}
.fcb-name {
    font-size: 14px;
    font-weight: 800;
    color: var(--text);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 260px;
}
.fcb-sub {
    font-size: 12px;
    color: var(--text-soft);
    font-weight: 600;
}
.fcb-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}
.fcb-view-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 50px;
    background: linear-gradient(135deg, var(--orange-d), var(--orange));
    color: #fff !important;
    font-size: 13.5px;
    font-weight: 800;
    text-decoration: none;
    box-shadow: 0 4px 16px rgba(245,130,31,0.35);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    white-space: nowrap;
}
.fcb-view-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(245,130,31,0.5);
    color: #fff !important;
}
.fcb-close-btn {
    background: rgba(0,0,0,0.06);
    border: 1px solid var(--border);
    color: var(--text-soft);
    width: 30px; height: 30px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; font-weight: 700;
    line-height: 1;
    cursor: pointer;
    transition: all 0.2s ease;
    flex-shrink: 0;
    outline: none;
}
[data-theme="dark"] .fcb-close-btn {
    background: rgba(255,255,255,0.08);
}
.fcb-close-btn:hover {
    background: var(--error-bg);
    color: var(--error);
    border-color: var(--error);
    transform: scale(1.1);
}
@media (max-width: 600px) {
    .floating-cart-bar {
        bottom: 12px;
        width: calc(100% - 20px);
    }
    .fcb-inner { padding: 10px 14px; }
    .fcb-name { max-width: 130px; }
    .fcb-view-btn { padding: 8px 14px; font-size: 12.5px; }
}
</style>
</head>
<body>

<!-- Scroll progress -->
<div id="scrollProgress"></div>
<!-- Page loader -->
<div id="pageLoader"></div>
<!-- Toast container -->
<div id="toastContainer"></div>

<!-- TOP MARQUEE BAR -->
<div class="top-bar">
    <div class="marquee-track">
        &nbsp;&nbsp;&nbsp; Swad jo Dill mein rahe &nbsp;&bull;&nbsp;
        Instant Gujarati Premixes Since 1991 &nbsp;&bull;&nbsp;
        100% Vegetarian &nbsp;&bull;&nbsp; Zero Preservatives &nbsp;&bull;&nbsp;
        Ready in 10 Minutes &nbsp;&bull;&nbsp; Free Recipe Ideas With Every Pack &nbsp;&bull;&nbsp;
        Qwiksy, Anand, Gujarat &nbsp;&bull;&nbsp;
        Swad jo Dill mein rahe &nbsp;&bull;&nbsp;
        Instant Gujarati Premixes Since 1991 &nbsp;&bull;&nbsp;
        100% Vegetarian &nbsp;&bull;&nbsp; Zero Preservatives &nbsp;&bull;&nbsp;
    </div>
</div>

<!-- STICKY HEADER -->
<header class="site-header">
<div class="nav-inner">

    <!-- Brand -->
    <a href="index.php" class="nav-brand">
        <div class="nav-logo-ring">
            <img src="logo.jpg" alt="Qwiksy Logo">
        </div>
        <div class="nav-brand-text">
            <h2>Qwiksy</h2>
            <span>Swad jo Dill mein rahe</span>
        </div>
    </a>

    <!-- Nav Links -->
    <ul class="nav-links">
        <li><a href="index.php"    class="<?php echo ($curPage=='index.php')    ? 'active' : ''; ?>">Home</a></li>
        <li><a href="product.php" class="<?php echo ($curPage=='product.php') ? 'active' : ''; ?>">Products</a></li>
        <li><a href="recipes.php" class="<?php echo ($curPage=='recipes.php') ? 'active' : ''; ?>">Recipes</a></li>
        <li><a href="reviews.php" class="<?php echo ($curPage=='reviews.php') ? 'active' : ''; ?>">Reviews</a></li>
        <li><a href="about.php"   class="<?php echo ($curPage=='about.php')   ? 'active' : ''; ?>">About</a></li>
        <li><a href="contact.php" class="<?php echo ($curPage=='contact.php') ? 'active' : ''; ?>">Contact</a></li>

        <?php if ($isLogin): ?>
        <!-- Cart -->
        <li>
            <a href="cart.php" class="cart-nav-btn <?php echo ($curPage=='cart.php') ? 'active' : ''; ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39A2 2 0 0 0 9.6 16h9.72a2 2 0 0 0 1.99-1.61L23 6H6"/>
                </svg>
                Cart
                <span class="cart-count-badge" id="cartBadge">0</span>
            </a>
        </li>
        <!-- My Account dropdown -->
        <li class="nav-dropdown">
            <button class="ddtrigger" id="ddTriggerBtn" onclick="toggleDropdown(event)" aria-expanded="false" aria-haspopup="true" type="button">
                <div class="nav-user-avatar"><?php echo htmlspecialchars($userInitial); ?></div>
                <span class="nav-user-name"><?php echo htmlspecialchars($userName); ?></span>
                <span class="dd-arrow"></span>
            </button>
            <div class="dropdown-menu">
                <!-- Account card -->
                <div class="dd-account-card">
                    <div class="dd-avatar"><?php echo htmlspecialchars($userInitial); ?></div>
                    <div class="dd-account-info">
                        <div class="dd-account-name"><?php echo htmlspecialchars($userName); ?></div>
                        <div class="dd-account-sub"><?php echo htmlspecialchars($userEmail); ?></div>
                    </div>
                </div>
                <!-- Stats -->
                <div class="dd-stats-row">
                    <div class="dd-stat">
                        <span class="dd-stat-num" id="ddCartStat">0</span>
                        <span class="dd-stat-label">In Cart</span>
                    </div>
                    <div class="dd-stat">
                        <span class="dd-stat-num"><?php echo $userOrderCount; ?></span>
                        <span class="dd-stat-label">Orders</span>
                    </div>
                </div>
                <!-- Links -->
                <a href="dashboard.php">
                    <span class="dm-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    </span>
                    Dashboard
                </a>
                <a href="dashboard.php?tab=profile">
                    <span class="dm-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                    My Profile
                </a>
                <a href="dashboard.php?tab=orders">
                    <span class="dm-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    </span>
                    My Orders
                    <?php if ($userOrderCount > 0): ?>
                    <span class="dm-badge"><?php echo $userOrderCount; ?></span>
                    <?php endif; ?>
                </a>
                <a href="dashboard.php?tab=address">
                    <span class="dm-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </span>
                    My Address
                </a>
                <a href="cart.php">
                    <span class="dm-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39A2 2 0 0 0 9.6 16h9.72a2 2 0 0 0 1.99-1.61L23 6H6"/></svg>
                    </span>
                    My Cart
                </a>
                <a href="dashboard.php?tab=wishlist">
                    <span class="dm-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </span>
                    Wishlist
                </a>
                <a href="logout.php" class="dd-danger">
                    <span class="dm-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    </span>
                    Logout
                </a>
            </div>
        </li>
        <?php else: ?>
        <li><a href="login.php" class="login-pill">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                <polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>
            </svg>
            Login
        </a></li>
        <?php endif; ?>
    </ul>

    <!-- Dark mode toggle -->
    <div class="theme-toggle-wrap" onclick="toggleTheme()" title="Toggle dark/light mode" id="themeToggle">
        <span class="ico-sun"></span>
        <div class="toggle-track"><div class="toggle-knob"></div></div>
        <span class="ico-moon"></span>
</div>
</header>
<!-- /HEADER -->

<!-- FLOATING STICKY BOTTOM CART NOTIFICATION BAR -->
<div id="floatingCartBar" class="floating-cart-bar">
    <div class="fcb-inner">
        <div class="fcb-left">
            <div class="fcb-img-wrap">
                <img id="fcbImg" src="logo.jpg" alt="Selected Product" onerror="this.src='logo.jpg'">
                <div class="fcb-badge-check">&#10003;</div>
            </div>
            <div class="fcb-details">
                <div class="fcb-status">Added to Cart</div>
                <div class="fcb-name" id="fcbName">Product Name</div>
                <div class="fcb-sub" id="fcbSub">1 item in cart &bull; &#8377;199.00</div>
            </div>
        </div>
        <div class="fcb-right">
            <a href="cart.php" class="fcb-view-btn">
                <span>View Cart</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
            <button class="fcb-close-btn" onclick="hideFloatingCartBar()" aria-label="Close">&times;</button>
        </div>
    </div>
</div>

<script>
/* Cart bar */
var _fcbTimer = null;
function showFloatingCartBar(name, image, price) {
    var bar = document.getElementById('floatingCartBar');
    var imgEl = document.getElementById('fcbImg');
    var nameEl = document.getElementById('fcbName');
    var subEl = document.getElementById('fcbSub');
    if (!bar) return;

    if (imgEl) imgEl.src = image || 'logo.jpg';
    if (nameEl) nameEl.textContent = name || 'Selected Product';

    // Calculate total cart items and subtotal from localStorage
    var cart = JSON.parse(localStorage.getItem('qwiksy_cart') || '[]');
    var totalQty = 0, subtotal = 0;
    for (var i = 0; i < cart.length; i++) {
        var q = parseInt(cart[i].qty || 1);
        var p = parseFloat(cart[i].price || 0);
        totalQty += q;
        subtotal += p * q;
    }

    if (subEl) {
        subEl.textContent = totalQty + ' item' + (totalQty !== 1 ? 's' : '') + ' in cart \u2022 &#8377;' + subtotal.toFixed(2);
    }

    bar.classList.add('show');

    if (_fcbTimer) clearTimeout(_fcbTimer);
    _fcbTimer = setTimeout(function() {
        hideFloatingCartBar();
    }, 7000);
}

function hideFloatingCartBar() {
    var bar = document.getElementById('floatingCartBar');
    if (bar) {
        bar.classList.remove('show');
    }
    if (_fcbTimer) {
        clearTimeout(_fcbTimer);
        _fcbTimer = null;
    }
}

/* Global wishlist functions */
function getWishlist() {
    try { return JSON.parse(localStorage.getItem('qwiksy_wishlist')) || []; } catch(e) { return []; }
}
function saveWishlist(wl) {
    localStorage.setItem('qwiksy_wishlist', JSON.stringify(wl));
}
function toggleWishlist(id, name, price, image) {
    var wl = getWishlist();
    var found = false;
    for (var i = 0; i < wl.length; i++) {
        if (wl[i].id == id) {
            wl.splice(i, 1);
            found = true;
            break;
        }
    }
    if (!found) {
        wl.push({ id: id, name: name, price: price, image: image || 'logo.jpg' });
        if (typeof showToast === 'function') showToast(name + ' saved to Wishlist!', 'success');
    } else {
        if (typeof showToast === 'function') showToast(name + ' removed from Wishlist.');
    }
    saveWishlist(wl);
    renderWishlistState();
}
function renderWishlistState() {
    var wl = getWishlist();
    var hearts = document.querySelectorAll('.heart-btn');
    for (var i = 0; i < hearts.length; i++) {
        var heartBtn = hearts[i];
        var pid = heartBtn.id.replace('heart_', '');
        var path = heartBtn.querySelector('svg path');
        var inWl = false;
        for (var j = 0; j < wl.length; j++) {
            if (String(wl[j].id) === String(pid)) { inWl = true; break; }
        }
        if (inWl) {
            heartBtn.classList.add('wishlisted');
            if (path) {
                path.style.fill = '#E74C3C';
                path.style.stroke = '#E74C3C';
                path.setAttribute('fill', '#E74C3C');
                path.setAttribute('stroke', '#E74C3C');
            }
        } else {
            heartBtn.classList.remove('wishlisted');
            if (path) {
                path.style.fill = 'none';
                path.style.stroke = '#8892A4';
                path.setAttribute('fill', 'none');
                path.setAttribute('stroke', '#8892A4');
            }
        }
    }
}
document.addEventListener('DOMContentLoaded', renderWishlistState);
/* Dark mode */
function toggleTheme(){
    var html = document.getElementById('htmlRoot');
    var cur  = html.getAttribute('data-theme');
    var next = (cur === 'dark') ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    html.style.background = (next === 'dark') ? '#0D1117' : '#FFF8EF';
    localStorage.setItem('qwiksy_theme', next);
}

/* Dropdown (click-based, stable) */
var _ddOpen = false;

function toggleDropdown(e){
    e.stopPropagation();
    var nav = document.querySelector('.nav-dropdown');
    var btn = document.getElementById('ddTriggerBtn');
    if(!nav) return;
    _ddOpen = !_ddOpen;
    if(_ddOpen){
        nav.classList.add('open');
        if(btn) btn.setAttribute('aria-expanded','true');
    } else {
        closeDropdown();
    }
}

function closeDropdown(){
    var nav = document.querySelector('.nav-dropdown');
    var btn = document.getElementById('ddTriggerBtn');
    if(nav){ nav.classList.remove('open'); }
    if(btn){ btn.setAttribute('aria-expanded','false'); }
    _ddOpen = false;
}

/* Close on outside click */
document.addEventListener('click', function(e){
    if(_ddOpen){
        var nav = document.querySelector('.nav-dropdown');
        if(nav && !nav.contains(e.target)){ closeDropdown(); }
    }
});

/* Close on Escape */
document.addEventListener('keydown', function(e){
    if(e.keyCode === 27 && _ddOpen){ closeDropdown(); }
});

/* Close when a dropdown link is clicked (navigation) */
document.addEventListener('DOMContentLoaded', function(){
    var links = document.querySelectorAll('.dropdown-menu a');
    for(var i=0; i<links.length; i++){
        links[i].addEventListener('click', function(){ closeDropdown(); });
    }
});

/* Cart badge */
function updateCartBadge(){
    var cart  = JSON.parse(localStorage.getItem('qwiksy_cart') || '[]');
    var total = 0;
    for(var i = 0; i < cart.length; i++) total += (cart[i].qty || 1);
    var badge = document.getElementById('cartBadge');
    if(badge){ badge.textContent = total; badge.classList.toggle('show', total > 0); }
    var ddStat = document.getElementById('ddCartStat');
    if(ddStat){ ddStat.textContent = total; }
}
updateCartBadge();
window.addEventListener('storage', updateCartBadge);

/* Scroll progress (throttled for 60fps zero-jank) */
(function(){
    var ticking = false;
    window.addEventListener('scroll', function(){
        if (!ticking) {
            window.requestAnimationFrame(function(){
                var bar = document.getElementById('scrollProgress');
                if (bar) {
                    var scrollH = document.documentElement.scrollHeight - window.innerHeight;
                    var pct = scrollH > 0 ? (window.scrollY / scrollH) * 100 : 0;
                    bar.style.width = Math.min(pct, 100) + '%';
                }
                var hdr = document.querySelector('.site-header');
                if (hdr) { hdr.style.boxShadow = window.scrollY > 10 ? '0 4px 20px rgba(0,0,0,0.12)' : ''; }
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });
})();

/* Page loader */
(function(){
    var loader = document.getElementById('pageLoader');
    if(!loader) return;
    /* Only show loader on slow loads (> 300ms) */
    var loaderTimer = setTimeout(function(){
        loader.style.display = 'block';
        loader.style.opacity = '1';
        loader.style.width = '70%';
    }, 300);
    window.addEventListener('load', function(){
        clearTimeout(loaderTimer);
        if(loader.style.display === 'block') {
            loader.style.width = '100%';
            setTimeout(function(){
                loader.style.opacity = '0';
                setTimeout(function(){ loader.style.display = 'none'; loader.style.width = '0'; }, 300);
            }, 200);
        } else {
            loader.style.display = 'none';
        }
    });
})();

/* Toast */
function showToast(msg, type){
    var c = document.getElementById('toastContainer');
    if(!c) return;
    var t = document.createElement('div');
    t.className = 'toast';
    t.style.borderLeftColor = (type === 'success') ? 'var(--success)' : (type === 'error') ? 'var(--error)' : 'var(--orange)';
    t.textContent = msg;
    c.appendChild(t);
    setTimeout(function(){ if(t.parentNode){ t.parentNode.removeChild(t); } }, 3100);
}

/* Add to cart */
function addToCart(id, name, price, img){
    var cart = JSON.parse(localStorage.getItem('qwiksy_cart') || '[]');
    var found = false;
    for(var i = 0; i < cart.length; i++){
        if(cart[i].id == id){ cart[i].qty = (cart[i].qty || 1) + 1; found = true; break; }
    }
    if(!found){ cart.push({id:id, name:name, price:price, image:img, qty:1}); }
    localStorage.setItem('qwiksy_cart', JSON.stringify(cart));
    updateCartBadge();
    showFloatingCartBar(name, img, price);
}

/* Scroll reveal animations */
(function(){
    if(!window.IntersectionObserver) return;
    var obs = new IntersectionObserver(function(entries){
        entries.forEach(function(entry){
            if(entry.isIntersecting){
                entry.target.classList.add('revealed');
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
    document.addEventListener('DOMContentLoaded', function(){
        var els = document.querySelectorAll('.why-card, .cat-card, .prod-card, .product-card, .review-card, .recipe-card');
        for(var i=0; i<els.length; i++){
            els[i].style.opacity = '0';
            els[i].style.transform = 'translateY(24px)';
            els[i].style.transition = 'opacity 0.5s ease '+(i*0.06)+'s, transform 0.5s ease '+(i*0.06)+'s';
            obs.observe(els[i]);
        }
    });
})();
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.revealed, .why-card.revealed, .cat-card.revealed').forEach(function(el){
        el.style.opacity = '1'; el.style.transform = 'translateY(0)';
    });
});
/* Reveal class applier */
document.addEventListener('DOMContentLoaded', function(){
    var style = document.createElement('style');
    style.textContent = '.revealed { opacity: 1 !important; transform: translateY(0) !important; }';
    document.head.appendChild(style);
});
</script>
