<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once 'config.php';
$adminAuth = auth_guard_admin($conn);
$adminName = isset($adminAuth['username']) ? $adminAuth['username'] : 'Admin';

// Calculate navigation badge counts
$badgePending  = 0;
$badgeFeedback = 0;
$badgeProducts = 0;
$badgeUsers    = 0;

$qP = mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders WHERE status IN ('Pending', 'Processing')");
if ($qP) { $rP = mysqli_fetch_assoc($qP); $badgePending = (int)$rP['c']; }

$qF = mysqli_query($conn, "SELECT COUNT(*) AS c FROM contact_messages");
if ($qF) { $rF = mysqli_fetch_assoc($qF); $badgeFeedback = (int)$rF['c']; }

$qProd = mysqli_query($conn, "SELECT COUNT(*) AS c FROM products");
if ($qProd) { $rProd = mysqli_fetch_assoc($qProd); $badgeProducts = (int)$rProd['c']; }

$qU = mysqli_query($conn, "SELECT COUNT(*) AS c FROM users");
if ($qU) { $rU = mysqli_fetch_assoc($qU); $badgeUsers = (int)$rU['c']; }

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark" id="htmlRoot">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — Qwiksy Admin' : 'Qwiksy Admin Panel'; ?></title>
<script>
(function(){
    var theme = localStorage.getItem('qwiksy_theme') || 'dark';
    document.documentElement.setAttribute('data-theme', theme);
})();
</script>
<style>
/* ── QWIKSY ADMIN DESIGN SYSTEM ── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --bg:          #0D1117;
    --bg-alt:      #121822;
    --card:        #1C2533;
    --card-hover:  #243047;
    --border:      #2D3748;
    --border-light:#243047;
    --orange:      #F5821F;
    --orange-d:    #D96B0D;
    --orange-l:    rgba(245,130,31,0.12);
    --text:        #F1F5F9;
    --text-soft:   #94A3B8;
    --text-xs:     #64748B;
    --success:     #22C55E;
    --success-bg:  rgba(34,197,94,0.12);
    --warn:        #F59E0B;
    --warn-bg:     rgba(245,158,11,0.12);
    --error:       #EF4444;
    --error-bg:    rgba(239,68,68,0.12);
    --info:        #3B82F6;
    --info-bg:     rgba(59,130,246,0.12);
    --radius-sm:   8px;
    --radius:      14px;
    --radius-lg:   20px;
    --shadow:      0 4px 24px rgba(0,0,0,0.35);
    --shadow-md:   0 8px 32px rgba(0,0,0,0.45);
    --tr:          0.2s cubic-bezier(0.165,0.84,0.44,1);
    --sidebar-w:   240px;
}

[data-theme="light"] {
    --bg:          #FFF8EF;
    --bg-alt:      #FFF1E0;
    --card:        #FFFFFF;
    --card-hover:  #FFFBF5;
    --border:      #E8DFD5;
    --border-light:#F3EBE1;
    --text:        #122A4D;
    --text-soft:   #4B5563;
    --text-xs:     #64748B;
    --orange-l:    #FFF0E2;
    --shadow:      0 4px 24px rgba(18,42,77,0.06);
    --shadow-md:   0 8px 32px rgba(18,42,77,0.1);
}

body {
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    background: var(--bg);
    color: var(--text);
    display: flex;
    min-height: 100vh;
    overflow-x: hidden;
}

/* ── SIDEBAR ── */
.sb {
    width: var(--sidebar-w);
    background: var(--card);
    border-right: 1.5px solid var(--border);
    display: flex; flex-direction: column;
    position: fixed; top: 0; bottom: 0; left: 0;
    z-index: 100;
    transition: background var(--tr), border-color var(--tr);
}
.sb-brand {
    height: 68px; padding: 0 20px;
    display: flex; align-items: center; gap: 12px;
    border-bottom: 1.5px solid var(--border);
    text-decoration: none;
}
.sb-brand-img { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; }
.sb-brand-text { display: flex; flex-direction: column; }
.sb-brand-name { font-size: 17px; font-weight: 900; color: var(--text); line-height: 1.1; }
.sb-brand-sub  { font-size: 10px; font-weight: 700; color: var(--orange); letter-spacing: 0.8px; text-transform: uppercase; }

.sb-nav { flex: 1; padding: 16px 0; overflow-y: auto; }
.sb-group { margin-bottom: 20px; }
.sb-label {
    padding: 0 20px 8px; font-size: 10px; font-weight: 800;
    letter-spacing: 1.2px; text-transform: uppercase; color: var(--text-xs);
}
.sb-item {
    display: flex; align-items: center; gap: 11px;
    padding: 10px 20px 10px 17px;
    color: var(--text-soft); font-size: 13.5px; font-weight: 600;
    text-decoration: none; border-left: 3px solid transparent;
    transition: all var(--tr); position: relative;
}
.sb-item:hover {
    color: var(--text); background: var(--orange-l);
    border-left-color: rgba(245,130,31,0.5);
}
.sb-item.active {
    color: var(--orange); background: var(--orange-l);
    border-left-color: var(--orange); font-weight: 700;
}
.sb-item svg { width: 17px; height: 17px; flex-shrink: 0; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.sb-badge {
    margin-left: auto; font-size: 10.5px; font-weight: 800;
    padding: 2px 8px; border-radius: 50px; line-height: 1.2;
}
.sbb-orange { background: var(--orange-l); color: var(--orange); border: 1px solid rgba(245,130,31,0.3); }
.sbb-warn   { background: var(--warn-bg);   color: var(--warn);   border: 1px solid rgba(245,158,11,0.3); }
.sbb-blue   { background: var(--info-bg);   color: var(--info);   border: 1px solid rgba(59,130,246,0.3); }

.sb-foot {
    padding: 16px 20px; border-top: 1.5px solid var(--border);
    display: flex; flex-direction: column; gap: 10px;
}
.sb-btn-site {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    padding: 10px 14px; border-radius: var(--radius-sm);
    background: var(--orange-l); color: var(--orange);
    border: 1.5px solid rgba(245,130,31,0.3);
    font-size: 12.5px; font-weight: 700; text-decoration: none;
    transition: all var(--tr); width: 100%; box-sizing: border-box;
}
.sb-btn-site:hover { background: var(--orange); color: #fff; border-color: var(--orange); }
.sb-btn-site svg { width: 16px; height: 16px; flex-shrink: 0; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

/* ── MAIN AREA ── */
.main {
    margin-left: var(--sidebar-w);
    flex: 1; display: flex; flex-direction: column; min-width: 0;
}

/* ── TOPBAR ── */
.tb {
    height: 68px; padding: 0 32px;
    background: var(--card); border-bottom: 1.5px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
    position: sticky; top: 0; z-index: 90;
    transition: background var(--tr), border-color var(--tr);
}
.tb-title { display: flex; align-items: center; gap: 8px; font-size: 15px; font-weight: 700; color: var(--text-soft); }
.tb-title span.current { color: var(--text); font-weight: 800; }
.tb-right { display: flex; align-items: center; gap: 16px; }

/* Theme toggle */
.theme-pill {
    display: flex; align-items: center; gap: 8px;
    padding: 6px 12px; border-radius: 50px;
    background: var(--bg); border: 1.5px solid var(--border);
    cursor: pointer; transition: all var(--tr); user-select: none;
}
.theme-pill:hover { border-color: var(--orange); }
.theme-pill-track {
    width: 32px; height: 18px; border-radius: 10px;
    background: var(--border); position: relative; transition: background 0.3s;
}
[data-theme="dark"] .theme-pill-track { background: var(--orange); }
.theme-pill-knob {
    width: 12px; height: 12px; border-radius: 50%; background: #fff;
    position: absolute; top: 3px; left: 3px; transition: transform 0.3s;
}
[data-theme="dark"] .theme-pill-knob { transform: translateX(14px); }

.tb-user { display: flex; align-items: center; gap: 10px; }
.tb-avatar {
    width: 36px; height: 36px; border-radius: 50%;
    background: linear-gradient(135deg, #D97706, #F5821F);
    color: #fff; font-size: 14px; font-weight: 800;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 12px rgba(245,130,31,0.3);
}
.tb-user-name { font-size: 13px; font-weight: 700; color: var(--text); }
.tb-user-role { font-size: 10px; font-weight: 700; color: var(--orange); text-transform: uppercase; }

.tb-logout {
    display: flex; align-items: center; gap: 6px;
    padding: 7px 14px; border-radius: var(--radius-sm);
    border: 1.5px solid rgba(239,68,68,0.35); background: var(--error-bg);
    color: var(--error); font-size: 12.5px; font-weight: 700;
    text-decoration: none; transition: all var(--tr);
}
.tb-logout:hover { background: var(--error); color: #fff; border-color: var(--error); }

/* ── CONTENT CONTAINER ── */
.content-wrap { padding: 32px; flex: 1; }

/* Page Header */
.adm-header {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-bottom: 28px; gap: 16px; flex-wrap: wrap;
}
.adm-header-title h1 { font-size: 24px; font-weight: 900; color: var(--text); margin-bottom: 4px; }
.adm-header-title p  { font-size: 13.5px; color: var(--text-soft); }

/* Cards & Tables */
.adm-card {
    background: var(--card); border: 1.5px solid var(--border);
    border-radius: var(--radius); box-shadow: var(--shadow);
    overflow: hidden; margin-bottom: 28px;
    transition: background var(--tr), border-color var(--tr);
}
.adm-card-head {
    padding: 20px 24px; border-bottom: 1.5px solid var(--border);
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
}
.adm-card-head h3 { font-size: 16px; font-weight: 800; color: var(--text); }
.adm-card-body { padding: 24px; }

/* Status chips */
.chip {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 12px; border-radius: 50px; font-size: 11px; font-weight: 800;
    text-transform: uppercase; letter-spacing: 0.5px;
}
.chip-pending    { background: var(--warn-bg);    color: var(--warn);   border: 1px solid rgba(245,158,11,0.3); }
.chip-processing { background: var(--orange-l);   color: var(--orange); border: 1px solid rgba(245,130,31,0.3); }
.chip-shipped    { background: var(--info-bg);     color: var(--info);   border: 1px solid rgba(59,130,246,0.3); }
.chip-delivered  { background: var(--success-bg); color: var(--success);border: 1px solid rgba(34,197,94,0.3); }
.chip-cancelled  { background: var(--error-bg);   color: var(--error);  border: 1px solid rgba(239,68,68,0.3); }

/* Tables */
.adm-tbl { width: 100%; border-collapse: collapse; font-size: 13.5px; text-align: left; }
.adm-tbl th {
    padding: 14px 20px; font-size: 11px; font-weight: 800;
    text-transform: uppercase; letter-spacing: 0.8px; color: var(--text-soft);
    background: var(--bg); border-bottom: 1.5px solid var(--border);
}
.adm-tbl td {
    padding: 16px 20px; border-bottom: 1px solid var(--border);
    color: var(--text); vertical-align: middle;
}
.adm-tbl tr:last-child td { border-bottom: none; }
.adm-tbl tr:hover td { background: var(--orange-l); }

/* Buttons */
.adm-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    padding: 9px 18px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 700;
    cursor: pointer; border: 1.5px solid transparent; text-decoration: none;
    transition: all var(--tr); white-space: nowrap;
}
.adm-btn-primary { background: linear-gradient(135deg, #D97706, #F5821F); color: #fff; border-color: #F5821F; box-shadow: 0 4px 16px rgba(245,130,31,0.3); }
.adm-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(245,130,31,0.45); }
.adm-btn-ghost { background: var(--bg); color: var(--text); border-color: var(--border); }
.adm-btn-ghost:hover { border-color: var(--orange); color: var(--orange); }
.adm-btn-sm { padding: 5px 12px; font-size: 12px; border-radius: 6px; }
.adm-btn-danger { background: var(--error-bg); color: var(--error); border-color: rgba(239,68,68,0.3); }
.adm-btn-danger:hover { background: var(--error); color: #fff; }

/* Forms & Selects */
.adm-select, .adm-input {
    padding: 8px 12px; border-radius: var(--radius-sm);
    border: 1.5px solid var(--border); background: var(--bg);
    color: var(--text); font-size: 13px; outline: none;
    transition: border-color var(--tr);
}
.adm-select:focus, .adm-input:focus { border-color: var(--orange); }

/* Responsive drawer */
@media (max-width: 900px) {
    .sb { transform: translateX(-100%); transition: transform 0.3s ease; }
    .sb.open { transform: translateX(0); }
    .main { margin-left: 0; }
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sb" id="adminSidebar">
    <a href="AdminDashboard.php" class="sb-brand">
        <img src="logo.jpg" alt="Qwiksy" class="sb-brand-img">
        <div class="sb-brand-text">
            <span class="sb-brand-name">Qwiksy</span>
            <span class="sb-brand-sub">Admin Portal</span>
        </div>
    </a>

    <nav class="sb-nav">
        <div class="sb-group">
            <div class="sb-label">Main Menu</div>
            <a href="AdminDashboard.php" class="sb-item <?php echo ($currentPage==='AdminDashboard.php')?'active':''; ?>">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
            <a href="Admin_Order.php" class="sb-item <?php echo ($currentPage==='Admin_Order.php')?'active':''; ?>">
                <svg viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                Orders
                <?php if ($badgePending > 0): ?>
                <span class="sb-badge sbb-warn"><?php echo $badgePending; ?></span>
                <?php endif; ?>
            </a>
            <a href="Admin_product.php" class="sb-item <?php echo ($currentPage==='Admin_product.php')?'active':''; ?>">
                <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                Products
                <span class="sb-badge sbb-orange"><?php echo $badgeProducts; ?></span>
            </a>
            <a href="Admin_user.php" class="sb-item <?php echo ($currentPage==='Admin_user.php')?'active':''; ?>">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Customers
                <span class="sb-badge sbb-blue"><?php echo $badgeUsers; ?></span>
            </a>
            <a href="Admin_Feedback.php" class="sb-item <?php echo ($currentPage==='Admin_Feedback.php')?'active':''; ?>">
                <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                Feedback
                <?php if ($badgeFeedback > 0): ?>
                <span class="sb-badge sbb-warn"><?php echo $badgeFeedback; ?></span>
                <?php endif; ?>
            </a>
            <a href="Admin_pending.php" class="sb-item <?php echo ($currentPage==='Admin_pending.php')?'active':''; ?>">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Pending Actions
                <?php if ($badgePending > 0): ?>
                <span class="sb-badge sbb-warn"><?php echo $badgePending; ?></span>
                <?php endif; ?>
            </a>
        </div>
    </nav>

    <div class="sb-foot">
        <a href="index.php" target="_blank" class="sb-btn-site">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            View Live Store
        </a>
    </div>
</aside>

<!-- MAIN -->
<div class="main">
    <!-- TOPBAR -->
    <header class="tb">
        <div class="tb-title">
            <span>Admin</span>
            <span style="color:var(--text-xs);">&rsaquo;</span>
            <span class="current"><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Dashboard'; ?></span>
        </div>

        <div class="tb-right">
            <!-- Theme Switcher -->
            <div class="theme-pill" onclick="toggleAdminTheme()" title="Toggle Dark/Light Mode">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                <div class="theme-pill-track"><div class="theme-pill-knob"></div></div>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            </div>

            <div class="tb-user">
                <div class="tb-avatar"><?php echo strtoupper(substr($adminName, 0, 1)); ?></div>
                <div>
                    <div class="tb-user-name"><?php echo htmlspecialchars($adminName); ?></div>
                    <div class="tb-user-role">Administrator</div>
                </div>
            </div>

            <a href="Admin_logout_confirm.php" class="tb-logout">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Logout
            </a>
        </div>
    </header>

    <div class="content-wrap">
