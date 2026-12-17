<?php
include_once "config.php";
$userAuth  = auth_check_user($conn);
$adminAuth = auth_check_admin($conn);

if (!$userAuth && !$adminAuth) {
    header("Location: login.php");
    exit();
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($adminAuth) {
    $orderQ = mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id");
} else {
    $uid    = (int)$userAuth['user_id'];
    $orderQ = mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id AND user_id=$uid");
}

if (!$orderQ || mysqli_num_rows($orderQ) === 0) {
    if ($adminAuth) {
        header("Location: Admin_Order.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}
$order   = mysqli_fetch_assoc($orderQ);
$order_uid = (int)$order['user_id'];

$userQ   = mysqli_query($conn, "SELECT * FROM users WHERE id=$order_uid");
$user    = $userQ ? mysqli_fetch_assoc($userQ) : array('fullname'=>'Guest User','email'=>'','phone'=>'');

$addrQ   = mysqli_query($conn, "SELECT * FROM address WHERE user_id=$order_uid LIMIT 1");
$addr    = $addrQ ? mysqli_fetch_assoc($addrQ) : null;

$itemsQ  = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id=$order_id");

$msg = '';
$msgType = '';

// Cancel Order POST Handler
if (isset($_POST['cancel_order']) && $userAuth) {
    $uid = (int)$userAuth['user_id'];
    $cancelReason = esc($conn, isset($_POST['cancel_reason']) ? $_POST['cancel_reason'] : 'Cancelled from invoice page');
    $daysDiff = (int)floor((time() - strtotime($order['created_at'])) / 86400);
    $cancellable = in_array($order['status'], array('Pending', 'Processing'));
    if (!$cancellable) {
        $msg = 'This order cannot be cancelled (already '.$order['status'].').';
        $msgType = 'error';
    } elseif ($daysDiff > 7) {
        $msg = 'Cancellation window (7 days) has expired for this order.';
        $msgType = 'error';
    } else {
        $pm = $order['payment_method'];
        $refundSt = ($pm === 'COD') ? 'Not Applicable' : 'Refund Initiated';
        mysqli_query($conn, "UPDATE orders SET status='Cancelled', cancel_reason='$cancelReason', cancelled_at=NOW(), refund_status='$refundSt' WHERE id=$order_id AND user_id=$uid");
        $order['status'] = 'Cancelled';
        $order['cancel_reason'] = $cancelReason;
        $order['refund_status'] = $refundSt;
        $msg = 'Order #'.$order_id.' has been cancelled successfully. '.($pm === 'COD' ? 'No refund required (COD).' : 'Refund of &#8377;'.number_format($order['total'],2).' initiated to your original payment method within 5&ndash;7 business days.');
        $msgType = 'success';
    }
}

$pageTitle = 'Order Confirmation';
include "header.php";
?>
<style>
.invoice-wrap { max-width: 860px; margin: 40px auto; padding: 0 20px 60px; }
.timeline-card { background: var(--card); border-radius: var(--radius); padding: 24px; box-shadow: var(--shadow); border: 1.5px solid var(--border); margin-bottom: 24px; }
.timeline-title { font-size: 16px; font-weight: 700; color: var(--navy); margin-bottom: 18px; }
.timeline-bar { display: flex; align-items: center; justify-content: space-between; position: relative; }
.timeline-step { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 8px; z-index: 1; flex: 1; }
.timeline-icon { width: 34px; height: 34px; border-radius: 50%; background: var(--border-2); color: var(--text-soft); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; border: 2.5px solid var(--bg); transition: all var(--tr); }
.timeline-step.active .timeline-icon { background: var(--orange); color: #fff; border-color: var(--orange); }
.timeline-step.done .timeline-icon { background: var(--success); color: #fff; border-color: var(--success); }
.timeline-label { font-size: 12px; font-weight: 700; color: var(--text-soft); }
.timeline-step.active .timeline-label { color: var(--orange-d); }
.timeline-step.done .timeline-label { color: var(--success); }
.timeline-line { position: absolute; top: 17px; left: 10%; right: 10%; height: 3px; background: var(--border-2); z-index: 0; }
.timeline-line-fill { height: 100%; background: var(--success); width: 25%; transition: width 0.4s ease; }

.invoice-box { background: #fff; border-radius: var(--radius); padding: 40px; box-shadow: var(--shadow-lg); border: 1px solid var(--border-2); color: #122A4D; margin-bottom: 24px; }
.inv-header { display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 24px; border-bottom: 2px solid var(--orange-l); }
.inv-logo-wrap { display: flex; align-items: center; gap: 12px; }
.inv-logo-wrap img { width: 50px; height: 50px; border-radius: 50%; }
.inv-logo-text h2 { font-size: 20px; font-weight: 800; }
.inv-logo-text span { font-size: 11px; color: var(--text-soft); }
.inv-meta { text-align: right; font-size: 13.5px; }
.inv-meta h3 { font-size: 20px; color: var(--orange); margin-bottom: 6px; }
.inv-details { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin: 30px 0; }
.inv-block h4 { font-size: 12px; text-transform: uppercase; color: var(--text-soft); letter-spacing: 0.6px; margin-bottom: 8px; border-bottom: 1.5px dashed var(--border); padding-bottom: 4px; }
.inv-block p { font-size: 13.5px; line-height: 1.6; }

/* Print Styles */
@media print {
    body * { visibility: hidden; }
    .invoice-box, .invoice-box * { visibility: visible; }
    .invoice-box { position: absolute; left: 0; top: 0; width: 100%; border: none; box-shadow: none; padding: 0; }
    .site-header, .page-hero, .steps-bar, .timeline-card, .inv-actions, .site-footer { display: none !important; }
}
</style>

<div class="page-hero"><h1>Order Confirmation</h1><p>Thank you for shopping with Qwiksy! Your order is placed successfully.</p></div>

<div class="invoice-wrap">
    <div class="steps-bar" style="margin:28px 0;">
        <div class="step-item done"><div class="step-num">&#10003;</div> Address</div>
        <div class="step-sep"></div>
        <div class="step-item done"><div class="step-num">&#10003;</div> Payment</div>
        <div class="step-sep"></div>
        <div class="step-item active"><div class="step-num">3</div> Confirm</div>
    </div>

    <!-- Timeline Status Card -->
    <div class="timeline-card">
        <div class="timeline-title">Current Delivery Status</div>
        <div class="timeline-bar">
            <div class="timeline-line"><div class="timeline-line-fill" id="timelineFill"></div></div>
            <div class="timeline-step done" id="step1">
                <div class="timeline-icon">1</div>
                <div class="timeline-label">Order Placed</div>
            </div>
            <div class="timeline-step" id="step2">
                <div class="timeline-icon">2</div>
                <div class="timeline-label">Processing</div>
            </div>
            <div class="timeline-step" id="step3">
                <div class="timeline-icon">3</div>
                <div class="timeline-label">Shipped</div>
            </div>
            <div class="timeline-step" id="step4">
                <div class="timeline-icon">4</div>
                <div class="timeline-label">Delivered</div>
            </div>
        </div>
    </div>

    <!-- Invoice Card -->
    <div class="invoice-box">
        <div class="inv-header">
            <div class="inv-logo-wrap">
                <img src="logo.jpg" alt="Qwiksy">
                <div class="inv-logo-text">
                    <h2>Qwiksy</h2>
                    <span>Swad jo Dill mein rahe</span>
                </div>
            </div>
            <div class="inv-meta">
                <h3>INVOICE</h3>
                <p>Order ID: <strong>#<?php echo $order['id']; ?></strong></p>
                <p>Date: <?php echo date('d M Y', strtotime($order['created_at'])); ?></p>
            </div>
        </div>

        <div class="inv-details">
            <div class="inv-block">
                <h4>Billed To</h4>
                <p>
                    <strong><?php echo htmlspecialchars($user['fullname']); ?></strong><br>
                    Email: <?php echo htmlspecialchars($user['email']); ?><br>
                    Phone: <?php echo htmlspecialchars(isset($user['phone']) ? $user['phone'] : ''); ?>
                </p>
            </div>
            <div class="inv-block">
                <h4>Shipping Address</h4>
                <p>
                    <?php if ($addr): ?>
                        <strong><?php echo htmlspecialchars($addr['full_name']); ?></strong><br>
                        Mobile: <?php echo htmlspecialchars($addr['mobile']); ?><br>
                        <?php echo htmlspecialchars($addr['address']); ?>, <?php echo htmlspecialchars($addr['city']); ?> - <?php echo htmlspecialchars($addr['pincode']); ?>
                    <?php else: ?>
                        No shipping address found.
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <table class="tbl" style="margin:24px 0;">
            <thead>
                <tr><th>Premix Item</th><th style="text-align:center;">Price</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Subtotal</th></tr>
            </thead>
            <tbody>
                <?php
                mysqli_data_seek($itemsQ, 0);
                while ($item = mysqli_fetch_assoc($itemsQ)):
                    $line = $item['price'] * $item['qty'];
                ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                    <td style="text-align:center;">&#8377;<?php echo number_format($item['price'], 2); ?></td>
                    <td style="text-align:center;"><?php echo $item['qty']; ?></td>
                    <td style="text-align:right;font-weight:700;color:var(--orange);">&#8377;<?php echo number_format($line, 2); ?></td>
                </tr>
                <?php endwhile; ?>
                <tr style="border-top:2px solid var(--border);"><td colspan="2"></td><td style="text-align:center;font-weight:700;">Total Paid</td><td style="text-align:right;font-weight:800;color:var(--orange);font-size:16px;">&#8377;<?php echo number_format($order['total'], 2); ?></td></tr>
            </tbody>
        </table>

        <div style="border-top:1.5px dashed var(--border);padding-top:18px;font-size:12.5px;color:var(--text-soft);text-align:center;">
            Payment Method: <strong><?php echo htmlspecialchars($order['payment_method']); ?></strong> &bull; Order Status: <strong><?php echo htmlspecialchars($order['status']); ?></strong><br>
            Thank you for buying 100% pure Gujarati premixes! Cook with love.
        </div>
    </div>

    <!-- Actions -->
    <div class="inv-actions" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <button onclick="downloadInvoice()" class="btn btn-outline" style="display:inline-flex;align-items:center;gap:8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Download Invoice
        </button>
        <?php
        $daysDiff = (int)floor((time() - strtotime($order['created_at'])) / 86400);
        $cancellable = !$adminAuth && in_array($order['status'], array('Pending','Processing')) && $daysDiff <= 7;
        if ($cancellable):
        ?>
        <button type="button" onclick="openInvoiceCancelModal()" class="btn btn-danger" style="display:inline-flex;align-items:center;gap:8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            Cancel Order &amp; Refund
        </button>
        <?php endif; ?>
        <?php if ($adminAuth): ?>
        <a href="Admin_Order.php" class="btn btn-primary">Back to Admin Orders</a>
        <?php else: ?>
        <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
        <a href="product.php" class="btn btn-ghost">Continue Shopping</a>
        <?php endif; ?>
    </div>
</div>

<!-- Cancel Modal for Invoice Page -->
<?php if ($cancellable): ?>
<div class="cancel-modal-overlay" id="invCancelModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(7,11,18,0.82); backdrop-filter:blur(6px); align-items:center; justify-content:center; padding:20px;">
    <div class="cancel-modal" style="background:var(--card); border:1.5px solid var(--border); border-radius:20px; max-width:480px; width:100%; padding:32px; box-shadow:0 24px 60px rgba(0,0,0,0.45);">
        <div style="width:56px; height:56px; border-radius:50%; background:var(--error-bg); border:2px solid var(--error); display:flex; align-items:center; justify-content:center; margin:0 auto 16px; color:var(--error);">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <h3 style="font-size:20px; font-weight:900; color:var(--text); text-align:center; margin-bottom:8px;">Cancel Order #<?php echo $order['id']; ?></h3>
        <p style="font-size:13.5px; color:var(--text-soft); text-align:center; line-height:1.6; margin-bottom:20px;">Are you sure you want to cancel this order? This action will process an automated refund back to your payment source within 7 days.</p>
        
        <div style="background:rgba(59,130,246,0.08); border:1.5px solid rgba(59,130,246,0.25); border-radius:10px; padding:14px 16px; margin-bottom:20px; font-size:12.5px; color:var(--text); line-height:1.65;">
            <?php if ($order['payment_method'] === 'COD'): ?>
                <strong>COD Order:</strong> No payment was collected. Your order will be cancelled immediately with zero cancellation charge.
            <?php else: ?>
                <strong>Refund Policy (7 Days Window):</strong> An amount of <strong>&#8377;<?php echo number_format($order['total'], 2); ?></strong> will be refunded to your <strong><?php echo htmlspecialchars($order['payment_method']); ?></strong> within 5&ndash;7 business days.
            <?php endif; ?>
        </div>

        <form method="POST">
            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
            <div class="form-group" style="text-align:left; margin-bottom:20px;">
                <label style="font-size:12.5px; font-weight:700; color:var(--text-soft); margin-bottom:6px; display:block;">Reason for Cancellation</label>
                <select name="cancel_reason" class="form-control" style="font-size:13.5px;">
                    <option value="Changed my mind">Changed my mind</option>
                    <option value="Ordered by mistake">Ordered by mistake</option>
                    <option value="Need to change shipping address">Need to change shipping address</option>
                    <option value="Found a better price / offer">Found a better price / offer</option>
                    <option value="Delivery time is too long">Delivery time is too long</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="button" class="btn btn-ghost" style="flex:1; justify-content:center;" onclick="closeInvoiceCancelModal()">Keep Order</button>
                <button type="submit" name="cancel_order" class="btn btn-danger" style="flex:1; justify-content:center;">Cancel Order</button>
            </div>
        </form>
    </div>
</div>
<script>
function openInvoiceCancelModal() { document.getElementById('invCancelModal').style.display = 'flex'; }
function closeInvoiceCancelModal() { document.getElementById('invCancelModal').style.display = 'none'; }
</script>
<?php endif; ?>

<script>
/* Clear localStorage cart for user */
<?php if (!$adminAuth): ?>
localStorage.removeItem('qwiksy_cart');
<?php endif; ?>

/* Download Invoice Handler (Pure JS - no external libraries) */
function downloadInvoice() {
    window.print();
}

/* Dynamic status timeline fill */
var status = "<?php echo $order['status']; ?>";
var fill = document.getElementById('timelineFill');
var s2 = document.getElementById('step2');
var s3 = document.getElementById('step3');
var s4 = document.getElementById('step4');

if (status === 'Cancelled') {
    if (fill) { fill.style.width = '100%'; fill.style.background = 'var(--error)'; }
    if (s2) { s2.querySelector('.timeline-label').textContent = 'Cancelled'; s2.classList.add('active'); s2.querySelector('.timeline-icon').style.background = 'var(--error)'; s2.querySelector('.timeline-icon').style.borderColor = 'var(--error)'; s2.querySelector('.timeline-icon').textContent = '✕'; }
} else if(status === 'Processing'){
    if(fill) fill.style.width = '33%';
    if(s2) s2.classList.add('active');
} else if(status === 'Shipped'){
    if(fill) fill.style.width = '66%';
    if(s2) s2.classList.add('done');
    if(s3) s3.classList.add('active');
} else if(status === 'Delivered'){
    if(fill) fill.style.width = '100%';
    if(s2) s2.classList.add('done');
    if(s3) s3.classList.add('done');
    if(s4) s4.classList.add('done');
}
</script>
<?php include "footer.php"; ?>
