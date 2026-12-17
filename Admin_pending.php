<?php
include_once 'config.php';
$adminAuth = auth_guard_admin($conn);
$adminName = $adminAuth['username'];

// Fetch Pending Orders
$pendingQ = mysqli_query($conn, "
    SELECT o.id, u.fullname, o.total, o.payment_method, o.status,
           DATE_FORMAT(o.created_at,'%d %b %Y %H:%i') AS odate
    FROM orders o
    JOIN users u ON u.id = o.user_id
    WHERE o.status IN ('Pending', 'Processing')
    ORDER BY o.created_at DESC
");
$pending_count = mysqli_num_rows($pendingQ);

// Fetch Cancelled Orders needing refund processing
$refundQ = mysqli_query($conn, "
    SELECT o.id, u.fullname, o.total, o.payment_method, o.status, o.refund_status, o.cancel_reason,
           DATE_FORMAT(o.created_at,'%d %b %Y %H:%i') AS odate
    FROM orders o
    JOIN users u ON u.id = o.user_id
    WHERE o.status = 'Cancelled' AND (o.refund_status = 'Refund Initiated' OR o.refund_status IS NULL)
    ORDER BY o.created_at DESC
");
$refund_count = mysqli_num_rows($refundQ);

// Fetch Coming Soon products
$csQ = mysqli_query($conn, "SELECT * FROM products WHERE status='Coming Soon' ORDER BY id DESC");
$cs_count = mysqli_num_rows($csQ);

$pageTitle = 'Pending Actions';
include "admin_header.php";
?>

<div class="adm-header">
    <div class="adm-header-title">
        <h1>Pending Action Center</h1>
        <p>Operational tasks requiring immediate administrator attention and processing.</p>
    </div>
</div>

<!-- SECTION 1: Pending Orders -->
<div class="adm-card">
    <div class="adm-card-head">
        <div style="display:flex; align-items:center; gap:10px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <h3>Active Unfulfilled Orders (<?php echo $pending_count; ?>)</h3>
        </div>
        <a href="Admin_Order.php?status=Processing" class="adm-btn adm-btn-ghost adm-btn-sm">View All Orders</a>
    </div>
    <div style="overflow-x:auto;">
        <table class="adm-tbl">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total Amount</th>
                    <th>Payment Method</th>
                    <th>Order Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($pending_count === 0): ?>
                <tr><td colspan="6" style="text-align:center; padding:32px; color:var(--text-soft);">No pending orders. All orders are up to date! 🎉</td></tr>
                <?php else: ?>
                <?php while ($po = mysqli_fetch_assoc($pendingQ)): ?>
                <tr>
                    <td><strong style="color:var(--orange);">#<?php echo $po['id']; ?></strong></td>
                    <td style="font-weight:600;"><?php echo htmlspecialchars($po['fullname']); ?></td>
                    <td><strong style="color:var(--text);">&#8377;<?php echo number_format($po['total'], 2); ?></strong></td>
                    <td style="color:var(--text-soft); font-size:12.5px;"><?php echo htmlspecialchars($po['payment_method']); ?></td>
                    <td style="color:var(--text-soft); font-size:12px;"><?php echo $po['odate']; ?></td>
                    <td>
                        <a href="Admin_Order.php?status=Pending" class="adm-btn adm-btn-primary adm-btn-sm">Process Order</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- SECTION 2: Refunds Awaiting Completion -->
<div class="adm-card">
    <div class="adm-card-head">
        <div style="display:flex; align-items:center; gap:10px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            <h3>Cancelled Orders Pending Refund Completion (<?php echo $refund_count; ?>)</h3>
        </div>
        <a href="Admin_Order.php?status=Cancelled" class="adm-btn adm-btn-ghost adm-btn-sm">Manage Cancelled Orders</a>
    </div>
    <div style="overflow-x:auto;">
        <table class="adm-tbl">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Refund Amount</th>
                    <th>Payment Method</th>
                    <th>Reason</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($refund_count === 0): ?>
                <tr><td colspan="6" style="text-align:center; padding:32px; color:var(--text-soft);">No pending refunds. All customer refunds are completed!</td></tr>
                <?php else: ?>
                <?php while ($ro = mysqli_fetch_assoc($refundQ)): ?>
                <tr>
                    <td><strong style="color:var(--orange);">#<?php echo $ro['id']; ?></strong></td>
                    <td style="font-weight:600;"><?php echo htmlspecialchars($ro['fullname']); ?></td>
                    <td><strong style="color:var(--error);">&#8377;<?php echo number_format($ro['total'], 2); ?></strong></td>
                    <td style="color:var(--text-soft); font-size:12.5px;"><?php echo htmlspecialchars($ro['payment_method']); ?></td>
                    <td style="color:var(--text-soft); font-size:12px; max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        <i><?php echo htmlspecialchars($ro['cancel_reason'] ? $ro['cancel_reason'] : 'Requested by customer'); ?></i>
                    </td>
                    <td>
                        <a href="Admin_Order.php?status=Cancelled" class="adm-btn adm-btn-primary adm-btn-sm">Complete Refund</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- SECTION 3: Coming Soon Products -->
<div class="adm-card">
    <div class="adm-card-head">
        <div style="display:flex; align-items:center; gap:10px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            <h3>Coming Soon Items Awaiting Store Launch (<?php echo $cs_count; ?>)</h3>
        </div>
        <a href="Admin_product.php" class="adm-btn adm-btn-ghost adm-btn-sm">Catalogue Manager</a>
    </div>
    <div style="overflow-x:auto;">
        <table class="adm-tbl">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Target Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($cs_count === 0): ?>
                <tr><td colspan="5" style="text-align:center; padding:32px; color:var(--text-soft);">No upcoming products listed.</td></tr>
                <?php else: ?>
                <?php while ($cp = mysqli_fetch_assoc($csQ)): ?>
                <tr>
                    <td><strong style="color:var(--text);"><?php echo htmlspecialchars($cp['name']); ?></strong></td>
                    <td style="color:var(--orange); font-weight:700; font-size:12.5px;"><?php echo htmlspecialchars($cp['category']); ?></td>
                    <td><strong style="color:var(--text);">&#8377;<?php echo number_format($cp['price'], 2); ?></strong></td>
                    <td><span class="chip chip-pending"><?php echo htmlspecialchars($cp['status']); ?></span></td>
                    <td>
                        <a href="Admin_product.php?edit=<?php echo $cp['id']; ?>" class="adm-btn adm-btn-primary adm-btn-sm">Make Available</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "admin_footer.php"; ?>
