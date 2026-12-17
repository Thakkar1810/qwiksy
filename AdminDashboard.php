<?php
$pageTitle = 'Dashboard';
include "admin_header.php";

// Stats queries
$r1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders"));
$total_orders = (int)$r1['c'];

$r2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders WHERE status IN ('Pending', 'Processing')"));
$pending_orders = (int)$r2['c'];

$r3 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders WHERE status='Delivered'"));
$delivered_orders = (int)$r3['c'];

$r4 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM products"));
$total_products = (int)$r4['c'];

$r5 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"));
$total_users = (int)$r5['c'];

$rev_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(total),0) AS r FROM orders"));
$total_revenue = $rev_row['r'];

$r6 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM contact_messages"));
$feedback_count = (int)$r6['c'];

// Recent Orders (last 6)
$recent_orders_res = mysqli_query($conn, "SELECT o.id, u.fullname, o.total, o.status, o.payment_method, DATE_FORMAT(o.created_at,'%d %b %Y') AS odate FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC LIMIT 6");

// Recent Users (last 5)
$recent_users_res = mysqli_query($conn, "SELECT id, fullname, email, DATE_FORMAT(created_at,'%d %b %Y') AS joined FROM users ORDER BY created_at DESC LIMIT 5");
?>

<style>
/* Stat Cards Grid */
.stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
}
.stat-card {
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    padding: 22px;
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform var(--tr), border-color var(--tr);
}
.stat-card:hover {
    transform: translateY(-2px);
    border-color: rgba(245,130,31,0.4);
}
.stat-icon {
    width: 52px; height: 52px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.si-orange  { background: var(--orange-l); color: var(--orange); border: 1.5px solid rgba(245,130,31,0.25); }
.si-green   { background: var(--success-bg); color: var(--success); border: 1.5px solid rgba(34,197,94,0.25); }
.si-warn    { background: var(--warn-bg);    color: var(--warn);    border: 1.5px solid rgba(245,158,11,0.25); }
.si-blue    { background: var(--info-bg);    color: var(--info);    border: 1.5px solid rgba(59,130,246,0.25); }
.si-purple  { background: rgba(168,85,247,0.12); color: #a855f7; border: 1.5px solid rgba(168,85,247,0.25); }

.stat-info .stat-num { font-size: 24px; font-weight: 900; color: var(--text); line-height: 1.1; }
.stat-info .stat-lbl { font-size: 12px; font-weight: 700; color: var(--text-soft); margin-top: 4px; }

/* Dashboard Two Column Grid */
.dash-grid-2 {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 28px;
}
@media (max-width: 1080px) {
    .dash-grid-2 { grid-template-columns: 1fr; }
}

/* Quick Actions */
.qa-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.qa-btn {
    padding: 14px 16px; border-radius: var(--radius-sm);
    background: var(--bg); border: 1.5px solid var(--border);
    color: var(--text); font-size: 12.5px; font-weight: 700;
    display: flex; align-items: center; gap: 10px; text-decoration: none;
    transition: all var(--tr);
}
.qa-btn:hover { border-color: var(--orange); color: var(--orange); background: var(--orange-l); }
</style>

<!-- Page Title -->
<div class="adm-header">
    <div class="adm-header-title">
        <h1>Dashboard Overview</h1>
        <p>Real-time analytics and management controls for Qwiksy Premixes.</p>
    </div>
    <div>
        <a href="Admin_product.php" class="adm-btn adm-btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add New Product
        </a>
    </div>
</div>

<!-- Key Stat Cards -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon si-green" style="font-size:24px; font-weight:900; font-family:system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; display:flex; align-items:center; justify-content:center; line-height:1;">
            &#8377;
        </div>
        <div class="stat-info">
            <div class="stat-num">&#8377;<?php echo number_format($total_revenue, 2); ?></div>
            <div class="stat-lbl">Total Sales Revenue</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon si-orange">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-num"><?php echo $total_orders; ?></div>
            <div class="stat-lbl">Total Orders Placed</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon si-warn">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-num"><?php echo $pending_orders; ?></div>
            <div class="stat-lbl">Pending Action Orders</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon si-blue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-num"><?php echo $total_products; ?></div>
            <div class="stat-lbl">Active Catalogue Items</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon si-purple">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-num"><?php echo $total_users; ?></div>
            <div class="stat-lbl">Registered Customers</div>
        </div>
    </div>
</div>

<div class="dash-grid-2">
    <!-- Left Column: Recent Orders -->
    <div>
        <div class="adm-card">
            <div class="adm-card-head">
                <h3>Recent Customer Orders</h3>
                <a href="Admin_Order.php" class="adm-btn adm-btn-ghost adm-btn-sm">View All Orders</a>
            </div>
            <div style="overflow-x:auto;">
                <table class="adm-tbl">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($recent_orders_res) === 0): ?>
                        <tr><td colspan="6" style="text-align:center; padding:30px; color:var(--text-soft);">No orders recorded yet.</td></tr>
                        <?php else: ?>
                        <?php while ($ord = mysqli_fetch_assoc($recent_orders_res)):
                            $st = $ord['status'];
                            $cls = 'chip-' . strtolower($st);
                        ?>
                        <tr>
                            <td><strong style="color:var(--orange);">#<?php echo $ord['id']; ?></strong></td>
                            <td style="font-weight:600;"><?php echo htmlspecialchars($ord['fullname']); ?></td>
                            <td><strong style="color:var(--text);">&#8377;<?php echo number_format($ord['total'], 2); ?></strong></td>
                            <td style="color:var(--text-soft); font-size:12.5px;"><?php echo htmlspecialchars($ord['payment_method']); ?></td>
                            <td><span class="chip <?php echo $cls; ?>"><?php echo htmlspecialchars($st); ?></span></td>
                            <td>
                                <a href="invoice.php?order_id=<?php echo $ord['id']; ?>" class="adm-btn adm-btn-ghost adm-btn-sm">Invoice</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Quick Actions & Recent Users -->
    <div>
        <div class="adm-card">
            <div class="adm-card-head">
                <h3>Quick Management Links</h3>
            </div>
            <div class="adm-card-body">
                <div class="qa-grid">
                    <a href="Admin_product.php" class="qa-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#F5821F" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                        Products
                    </a>
                    <a href="Admin_Order.php" class="qa-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        Orders
                    </a>
                    <a href="Admin_Feedback.php" class="qa-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        Messages
                    </a>
                    <a href="Admin_user.php" class="qa-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        Customers
                    </a>
                </div>
            </div>
        </div>

        <div class="adm-card">
            <div class="adm-card-head">
                <h3>Newly Joined Customers</h3>
                <a href="Admin_user.php" class="adm-btn adm-btn-ghost adm-btn-sm">View All</a>
            </div>
            <div class="adm-card-body" style="padding: 12px 24px;">
                <?php while ($u = mysqli_fetch_assoc($recent_users_res)): ?>
                <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 0; border-bottom:1px solid var(--border);">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:34px; height:34px; border-radius:50%; background:var(--orange-l); color:var(--orange); font-size:12px; font-weight:800; display:flex; align-items:center; justify-content:center;">
                            <?php echo strtoupper(substr($u['fullname'], 0, 2)); ?>
                        </div>
                        <div>
                            <div style="font-size:13px; font-weight:700; color:var(--text);"><?php echo htmlspecialchars($u['fullname']); ?></div>
                            <div style="font-size:11px; color:var(--text-soft);"><?php echo htmlspecialchars($u['email']); ?></div>
                        </div>
                    </div>
                    <div style="font-size:11px; color:var(--text-xs); font-weight:600;"><?php echo $u['joined']; ?></div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<?php include "admin_footer.php"; ?>
