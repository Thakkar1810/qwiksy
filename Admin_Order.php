<?php
include_once 'config.php';
$adminAuth = auth_guard_admin($conn);
$adminName = $adminAuth['username'];

$msg = '';
$msg_type = 'success';

// STATUS UPDATE
if (isset($_POST['update_status'])) {
    $oid    = (int)$_POST['order_id'];
    $status = esc($conn, $_POST['new_status']);
    $allowed = array('Pending','Processing','Shipped','Delivered','Cancelled');
    if (in_array($status, $allowed)) {
        mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$oid");
        $msg = 'Order #'.$oid.' status updated to '.$status.'.';
    }
}

// REFUND STATUS UPDATE
if (isset($_POST['update_refund_status'])) {
    $oid = (int)$_POST['order_id'];
    $rf  = esc($conn, $_POST['new_refund_status']);
    mysqli_query($conn, "UPDATE orders SET refund_status='$rf' WHERE id=$oid");
    $msg = 'Order #'.$oid.' refund status updated to '.$rf.'.';
}

// FILTER
$filter = isset($_GET['status']) ? esc($conn, $_GET['status']) : 'All';
$where  = ($filter !== 'All') ? "WHERE o.status='$filter'" : '';

$sql = "
    SELECT o.id, u.fullname, u.email, o.total, o.payment_method, o.status, o.refund_status, o.cancel_reason,
           DATE_FORMAT(o.created_at,'%d %b %Y %H:%i') AS odate
    FROM orders o
    JOIN users u ON u.id = o.user_id
    $where
    ORDER BY o.created_at DESC
";
$orders = mysqli_query($conn, $sql);
$total_count = mysqli_num_rows($orders);

$tabs = array('All','Pending','Processing','Shipped','Delivered','Cancelled');

$pageTitle = 'Orders';
include "admin_header.php";
?>

<style>
.tab-row { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px; }
.tab-pill {
    padding: 8px 18px; border-radius: 50px;
    background: var(--card); border: 1.5px solid var(--border);
    color: var(--text-soft); font-size: 13px; font-weight: 700;
    text-decoration: none; transition: all var(--tr);
}
.tab-pill:hover  { border-color: var(--orange); color: var(--orange); }
.tab-pill.active { background: var(--orange); border-color: var(--orange); color: #fff; }
</style>

<div class="adm-header">
    <div class="adm-header-title">
        <h1>Orders Management</h1>
        <p>Monitor customer orders, update delivery milestones, and process cancellation refunds.</p>
    </div>
</div>

<?php if ($msg): ?>
<div style="padding:14px 20px; border-radius:var(--radius-sm); margin-bottom:24px; font-weight:700; font-size:13.5px; background:var(--success-bg); color:var(--success); border:1.5px solid rgba(34,197,94,0.3);">
    <?php echo htmlspecialchars($msg); ?>
</div>
<?php endif; ?>

<!-- Filter Tabs -->
<div class="tab-row">
    <?php foreach ($tabs as $t): ?>
    <a href="Admin_Order.php?status=<?php echo urlencode($t); ?>" class="tab-pill <?php echo ($filter===$t)?'active':''; ?>">
        <?php echo $t; ?>
    </a>
    <?php endforeach; ?>
</div>

<!-- ORDERS TABLE -->
<div class="adm-card">
    <div class="adm-card-head">
        <h3><?php echo $filter; ?> Orders (<?php echo $total_count; ?>)</h3>
        <input type="text" id="orderSearch" placeholder="Search orders..." onkeyup="filterOrders()" class="adm-input" style="width:220px;">
    </div>
    <div style="overflow-x:auto;">
        <table class="adm-tbl" id="ordersTable">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Refund Progress</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total_count === 0): ?>
                <tr><td colspan="8" style="text-align:center; padding:40px; color:var(--text-soft);">No <?php echo strtolower($filter); ?> orders found.</td></tr>
                <?php else: ?>
                <?php while ($o = mysqli_fetch_assoc($orders)):
                    $st  = $o['status'];
                    $cls = 'chip-' . strtolower($st);
                    $rf  = isset($o['refund_status']) ? $o['refund_status'] : '';
                    $reason = isset($o['cancel_reason']) ? $o['cancel_reason'] : '';
                ?>
                <tr>
                    <td><strong style="color:var(--orange);">#<?php echo $o['id']; ?></strong></td>
                    <td>
                        <strong style="color:var(--text); font-size:13.5px;"><?php echo htmlspecialchars($o['fullname']); ?></strong>
                        <div style="font-size:11px; color:var(--text-soft);"><?php echo htmlspecialchars($o['email']); ?></div>
                    </td>
                    <td><strong style="color:var(--text);">&#8377;<?php echo number_format($o['total'], 2); ?></strong></td>
                    <td><span style="color:var(--text-soft); font-size:12.5px; font-weight:600;"><?php echo htmlspecialchars($o['payment_method']); ?></span></td>
                    <td><span class="chip <?php echo $cls; ?>"><?php echo htmlspecialchars($st); ?></span></td>
                    <td>
                        <?php if ($st === 'Cancelled'): ?>
                            <form method="POST" style="display:flex; align-items:center; gap:6px;">
                                <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                                <select class="adm-select" name="new_refund_status" style="font-size:11.5px; padding:3px 8px;">
                                    <option value="Refund Initiated" <?php echo ($rf==='Refund Initiated')?'selected':''; ?>>Refund Initiated</option>
                                    <option value="Refund Completed" <?php echo ($rf==='Refund Completed')?'selected':''; ?>>Refund Completed</option>
                                    <option value="Not Applicable"   <?php echo ($rf==='Not Applicable')  ?'selected':''; ?>>Not Applicable (COD)</option>
                                </select>
                                <button type="submit" name="update_refund_status" class="adm-btn adm-btn-ghost adm-btn-sm" style="font-size:10.5px; padding:3px 8px;">Save</button>
                            </form>
                            <?php if ($reason): ?>
                            <div style="font-size:11px; color:var(--text-soft); margin-top:4px;">Reason: <i><?php echo htmlspecialchars($reason); ?></i></div>
                            <?php endif; ?>
                        <?php else: ?>
                            <span style="color:var(--text-xs); font-size:12px;">—</span>
                        <?php endif; ?>
                    </td>
                    <td style="color:var(--text-soft); font-size:12px;"><?php echo $o['odate']; ?></td>
                    <td>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <form method="POST" style="display:flex; align-items:center; gap:6px;">
                                <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                                <select class="adm-select" name="new_status" style="font-size:12px; padding:4px 8px;">
                                    <option value="Pending"    <?php echo ($st==='Pending')?'selected':''; ?>>Pending</option>
                                    <option value="Processing" <?php echo ($st==='Processing')?'selected':''; ?>>Processing</option>
                                    <option value="Shipped"    <?php echo ($st==='Shipped')?'selected':''; ?>>Shipped</option>
                                    <option value="Delivered"  <?php echo ($st==='Delivered')?'selected':''; ?>>Delivered</option>
                                    <option value="Cancelled"  <?php echo ($st==='Cancelled')?'selected':''; ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="adm-btn adm-btn-primary adm-btn-sm">Update</button>
                            </form>
                            <a href="invoice.php?order_id=<?php echo $o['id']; ?>" class="adm-btn adm-btn-ghost adm-btn-sm">Invoice</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterOrders() {
    var val = document.getElementById('orderSearch').value.toLowerCase();
    var rows = document.querySelectorAll('#ordersTable tbody tr');
    rows.forEach(function(row){
        var text = row.textContent.toLowerCase();
        row.style.display = text.indexOf(val) !== -1 ? '' : 'none';
    });
}
</script>

<?php include "admin_footer.php"; ?>
