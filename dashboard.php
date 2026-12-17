<?php
include_once "config.php";
$userAuth = auth_guard_user($conn);
$uid      = (int)$userAuth['user_id'];
$msg      = '';
$msgType  = '';
$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'orders';

// Update Profile
if (isset($_POST['update_profile'])) {
    $activeTab = 'profile';
    $fname = esc($conn, $_POST['fullname']);
    $email = esc($conn, $_POST['email']);
    $phone = esc($conn, isset($_POST['phone']) ? $_POST['phone'] : '');
    if (empty($fname) || empty($email)) {
        $msg = 'Name and email are required.'; $msgType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = 'Please enter a valid email.'; $msgType = 'error';
    } else {
        $dupQ = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' AND id != $uid");
        if (mysqli_num_rows($dupQ) > 0) {
            $msg = 'This email is already used by another account.'; $msgType = 'error';
        } else {
            mysqli_query($conn, "UPDATE users SET fullname='$fname', email='$email', phone='$phone' WHERE id=$uid");
            $msg = 'Profile updated successfully.'; $msgType = 'success';
        }
    }
}

// Change Password
if (isset($_POST['change_password'])) {
    $activeTab  = 'password';
    $curPass    = isset($_POST['cur_password'])  ? $_POST['cur_password']  : '';
    $newPass    = isset($_POST['new_password'])  ? $_POST['new_password']  : '';
    $confPass   = isset($_POST['conf_password']) ? $_POST['conf_password'] : '';
    $userRow    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT password FROM users WHERE id=$uid"));
    if ($curPass !== $userRow['password']) {
        $msg = 'Current password is incorrect.'; $msgType = 'error';
    } elseif (strlen($newPass) < 8 || !preg_match('/[A-Z]/', $newPass) || !preg_match('/[a-z]/', $newPass) || !preg_match('/[0-9]/', $newPass) || !preg_match('/[\W_]/', $newPass)) {
        $msg = 'New password must be 8+ chars with uppercase, lowercase, number and special character.'; $msgType = 'error';
    } elseif ($newPass !== $confPass) {
        $msg = 'New passwords do not match.'; $msgType = 'error';
    } else {
        $pSafe  = esc($conn, $newPass);
        mysqli_query($conn, "UPDATE users SET password='$pSafe' WHERE id=$uid");
        $msg = 'Password changed successfully!'; $msgType = 'success';
    }
}

// Save Address
if (isset($_POST['save_address'])) {
    $activeTab = 'address';
    $fn  = esc($conn, $_POST['full_name']);
    $mob = esc($conn, $_POST['mobile']);
    $adr = esc($conn, $_POST['address']);
    $cty = esc($conn, $_POST['city']);
    $pin = esc($conn, $_POST['pincode']);
    if (empty($fn) || empty($mob) || empty($adr) || empty($cty) || empty($pin)) {
        $msg = 'All address fields are required.'; $msgType = 'error';
    } else {
        $existQ = mysqli_query($conn, "SELECT id FROM address WHERE user_id=$uid");
        if (mysqli_num_rows($existQ) > 0) {
            mysqli_query($conn, "UPDATE address SET full_name='$fn', mobile='$mob', address='$adr', city='$cty', pincode='$pin' WHERE user_id=$uid");
        } else {
            mysqli_query($conn, "INSERT INTO address (user_id,full_name,mobile,address,city,pincode) VALUES ($uid,'$fn','$mob','$adr','$cty','$pin')");
        }
        $msg = 'Address saved successfully!'; $msgType = 'success';
    }
}

// Ensure cancel columns exist (safe ALTER IGNORE)
$colCheck = mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE 'cancel_reason'");
if (mysqli_num_rows($colCheck) === 0) {
    mysqli_query($conn, "ALTER TABLE orders ADD COLUMN cancel_reason VARCHAR(255) DEFAULT NULL");
    mysqli_query($conn, "ALTER TABLE orders ADD COLUMN cancelled_at DATETIME DEFAULT NULL");
    mysqli_query($conn, "ALTER TABLE orders ADD COLUMN refund_status VARCHAR(50) DEFAULT NULL");
}

// Cancel Order
if (isset($_POST['cancel_order'])) {
    $activeTab  = 'orders';
    $cancelOid  = (int)$_POST['cancel_order_id'];
    $cancelReason = esc($conn, isset($_POST['cancel_reason']) ? $_POST['cancel_reason'] : 'Customer requested cancellation');
    // Verify order belongs to user and is within 7 days and cancellable
    $cQ = mysqli_query($conn, "SELECT id, status, created_at, payment_method, total FROM orders WHERE id=$cancelOid AND user_id=$uid");
    if ($cQ && mysqli_num_rows($cQ) > 0) {
        $cOrd = mysqli_fetch_assoc($cQ);
        $daysDiff = (int)floor((time() - strtotime($cOrd['created_at'])) / 86400);
        $cancellable = in_array($cOrd['status'], array('Pending', 'Processing'));
        if (!$cancellable) {
            $msg = 'This order cannot be cancelled (already '.$cOrd['status'].').'; $msgType = 'error';
        } elseif ($daysDiff > 7) {
            $msg = 'Cancellation window (7 days) has expired for this order.'; $msgType = 'error';
        } else {
            $pm = $cOrd['payment_method'];
            $refundSt = ($pm === 'COD') ? 'Not Applicable' : 'Refund Initiated';
            mysqli_query($conn, "UPDATE orders SET status='Cancelled', cancel_reason='$cancelReason', cancelled_at=NOW(), refund_status='$refundSt' WHERE id=$cancelOid AND user_id=$uid");
            $msg = 'Order #'.$cancelOid.' cancelled successfully. '.($pm === 'COD' ? 'No refund needed (COD).' : 'Refund of &#8377;'.number_format($cOrd['total'],2).' will be credited to your original payment method within 5&ndash;7 business days.'); 
            $msgType = 'success';
        }
    } else {
        $msg = 'Invalid order.'; $msgType = 'error';
    }
}

// Fetch Data
$userRow    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$uid"));
$orders     = mysqli_query($conn, "SELECT * FROM orders WHERE user_id=$uid ORDER BY created_at DESC");
$orderCount = mysqli_num_rows($orders);
$addrRow    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM address WHERE user_id=$uid LIMIT 1"));

$pageTitle = 'My Dashboard';
include "header.php";
?>
<style>
.dash-wrap {
    max-width: 1100px; margin: 40px auto; padding: 0 20px 60px;
}
.dash-header-card {
    background: linear-gradient(135deg, #122A4D, #1E3D6B);
    color: #fff; border-radius: var(--radius-lg);
    padding: 28px 32px; margin-bottom: 28px;
    display: flex; align-items: center; gap: 20px;
    box-shadow: var(--shadow-lg);
}
.dash-avatar {
    width: 68px; height: 68px; border-radius: 50%;
    background: rgba(245,130,31,0.25);
    border: 3px solid var(--orange);
    display: flex; align-items: center; justify-content: center;
    font-size: 26px; font-weight: 800; color: var(--orange);
    flex-shrink: 0; text-transform: uppercase;
}
.dash-header-info h2 { font-size: 22px; font-weight: 800; margin-bottom: 4px; }
.dash-header-info p  { font-size: 13.5px; color: rgba(255,255,255,0.7); }
.dash-meta { display: flex; gap: 18px; margin-top: 10px; flex-wrap: wrap; }
.dash-meta span { font-size: 12.5px; color: rgba(255,255,255,0.65); display: flex; align-items: center; gap: 5px; }
.dash-meta strong { color: var(--orange); }

/* Tab Nav */
.dash-tabs { display: flex; gap: 4px; margin-bottom: 24px; background: var(--card); padding: 6px; border-radius: var(--radius); box-shadow: var(--shadow); border: 1.5px solid var(--border); flex-wrap: wrap; }
.dtab {
    flex: 1; min-width: 120px;
    padding: 10px 16px; border: none;
    background: transparent; border-radius: var(--radius-sm);
    font-size: 13.5px; font-weight: 700; color: var(--text-soft);
    cursor: pointer; transition: all var(--tr);
    display: flex; align-items: center; justify-content: center; gap: 7px;
}
.dtab:hover  { background: var(--orange-l); color: var(--orange); }
.dtab.active { background: var(--orange);   color: #fff; }
.dtab svg    { flex-shrink: 0; }

/* Tab Panes */
.dpane { display: none; }
.dpane.active { display: block; }

/* Orders Table */
.orders-wrap .card-base { overflow: auto; }
.order-status { display: inline-block; padding: 3px 12px; border-radius: 50px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
.os-pending    { background: var(--warn-bg);    color: var(--warn); }
.os-processing { background: var(--orange-l);   color: var(--orange-d); }
.os-shipped    { background: #EEF2FF; color: #4338CA; }
.os-delivered  { background: var(--success-bg); color: var(--success); }
.os-cancelled  { background: var(--error-bg);   color: var(--error); }

/* Refund badge */
.refund-badge { display:inline-block; padding:2px 10px; border-radius:50px; font-size:10.5px; font-weight:700; }
.rb-initiated { background:rgba(59,130,246,0.12); color:#3b82f6; border:1px solid rgba(59,130,246,0.3); }
.rb-completed { background:var(--success-bg); color:var(--success); border:1px solid rgba(34,197,94,0.3); }
.rb-na        { background:var(--border-2, #E2E8F0); color:var(--text-soft); border:1px solid var(--border); }

/* Cancel button */
.btn-cancel-order {
    display:inline-flex; align-items:center; gap:5px;
    padding:5px 12px; border-radius:8px;
    background: var(--error-bg); color: var(--error);
    border: 1.5px solid var(--error); font-size:12px; font-weight:700;
    cursor:pointer; transition: all 0.2s;
}
.btn-cancel-order:hover { background: var(--error); color:#fff; transform:translateY(-1px); }

/* Cancel Modal */
.cancel-modal-overlay {
    display:none; position:fixed; inset:0; z-index:9999;
    background:rgba(7,11,18,0.82); backdrop-filter:blur(6px);
    align-items:center; justify-content:center; padding:20px;
}
.cancel-modal-overlay.open { display:flex; }
.cancel-modal {
    background:var(--card); border:1.5px solid var(--border);
    border-radius:20px; max-width:480px; width:100%;
    padding:32px; box-shadow:0 24px 60px rgba(0,0,0,0.45);
    animation: cModalIn 0.3s cubic-bezier(0.165,0.84,0.44,1);
}
@keyframes cModalIn { from{opacity:0;transform:scale(0.92)} to{opacity:1;transform:scale(1)} }
.cancel-modal-icon {
    width:56px; height:56px; border-radius:50%;
    background:var(--error-bg); border:2px solid var(--error);
    display:flex; align-items:center; justify-content:center;
    margin:0 auto 16px; color:var(--error);
}
.cancel-modal h3 { font-size:20px; font-weight:900; color:var(--text); text-align:center; margin-bottom:8px; }
.cancel-modal p  { font-size:13.5px; color:var(--text-soft); text-align:center; line-height:1.6; margin-bottom:20px; }
.cancel-refund-info {
    background:rgba(59,130,246,0.08); border:1.5px solid rgba(59,130,246,0.25);
    border-radius:10px; padding:14px 16px; margin-bottom:20px;
    font-size:12.5px; color:var(--text); line-height:1.65;
}
.cancel-refund-info strong { color:#3b82f6; }
.cancel-modal-actions { display:flex; gap:10px; }
.cancel-modal-actions .btn { flex:1; justify-content:center; }

/* Profile / Password / Address forms */
.form-2col { display: grid; grid-template-columns: 1fr 1fr; gap: 0 20px; }
.form-2col .full { grid-column: 1/-1; }

/* Password strength */
.pw-strength-bar { height: 6px; background: var(--border-2); border-radius: 3px; margin: 8px 0 4px; overflow: hidden; }
.pw-strength-fill { height: 100%; border-radius: 3px; transition: width 0.3s, background 0.3s; width: 0; }
.pw-rules-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4px 12px; margin-top: 4px; }
.pw-rule-item { font-size: 11.5px; color: var(--text-xs); display: flex; align-items: center; gap: 5px; }
.pw-rule-item .rule-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--border); transition: background 0.2s; flex-shrink: 0; }
.pw-rule-item.ok { color: var(--success); }
.pw-rule-item.ok .rule-dot { background: var(--success); }

@media (max-width: 700px) { .form-2col { grid-template-columns: 1fr; } .form-2col .full { grid-column: 1; } }
</style>

<div class="dash-wrap">
    <!-- Dashboard Header Card -->
    <div class="dash-header-card">
        <div class="dash-avatar"><?php echo strtoupper(substr($userRow['fullname'], 0, 2)); ?></div>
        <div class="dash-header-info">
            <h2>Welcome back, <?php echo htmlspecialchars($userRow['fullname']); ?>!</h2>
            <p><?php echo htmlspecialchars($userRow['email']); ?></p>
            <div class="dash-meta">
                <span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg><strong><?php echo $orderCount; ?></strong> Orders</span>
                <span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>Member since <strong><?php echo date('M Y', strtotime($userRow['created_at'])); ?></strong></span>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="dash-tabs">
        <button class="dtab <?php echo ($activeTab=='orders')?'active':''; ?>" onclick="switchDTab('orders',this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            My Orders
        </button>
        <button class="dtab <?php echo ($activeTab=='profile')?'active':''; ?>" onclick="switchDTab('profile',this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            My Profile
        </button>
        <button class="dtab <?php echo ($activeTab=='password')?'active':''; ?>" onclick="switchDTab('password',this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Change Password
        </button>
        <button class="dtab <?php echo ($activeTab=='address')?'active':''; ?>" onclick="switchDTab('address',this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            My Address
        </button>
        <button class="dtab <?php echo ($activeTab=='wishlist')?'active':''; ?>" id="tab-btn-wishlist" onclick="switchDTab('wishlist',this)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            Wishlist
        </button>
    </div>

    <?php if ($msg): ?>
    <div class="alert alert-<?php echo ($msgType === 'success') ? 'success' : 'error'; ?>" style="margin-bottom:18px;">
        <?php echo htmlspecialchars($msg); ?>
    </div>
    <?php endif; ?>

    <!-- TAB 1: My Orders -->
    <div class="dpane <?php echo ($activeTab=='orders')?'active':''; ?>" id="pane-orders">
        <div class="card-base">
            <div class="card-header">My Order History (<?php echo $orderCount; ?>)</div>
            <div class="card-body" style="padding:0;">
                <?php if ($orderCount === 0): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--text-soft)" stroke-width="1.5"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    </div>
                    <h3>No orders yet</h3>
                    <p>Browse our range of premixes and place your first order!</p>
                    <a href="product.php" class="btn btn-primary">Browse Products</a>
                </div>
                <?php else: ?>
                <div style="overflow-x:auto;">
                <table class="tbl">
                    <thead><tr>
                        <th>Order #</th><th>Date</th><th>Payment</th><th>Total</th><th>Status</th><th>Refund</th><th>Action</th>
                    </tr></thead>
                    <tbody>
                    <?php while ($ord = mysqli_fetch_assoc($orders)):
                        $stClass = 'os-' . strtolower(str_replace(' ', '-', $ord['status']));
                        $daysDiff = (int)floor((time() - strtotime($ord['created_at'])) / 86400);
                        $canCancel = in_array($ord['status'], array('Pending','Processing')) && $daysDiff <= 7;
                        $refundSt = isset($ord['refund_status']) ? $ord['refund_status'] : '';
                        $refundClass = ($refundSt === 'Refund Initiated') ? 'rb-initiated' : (($refundSt === 'Refund Completed') ? 'rb-completed' : 'rb-na');
                    ?>
                    <tr>
                        <td><strong>#<?php echo $ord['id']; ?></strong></td>
                        <td><?php echo date('d M Y', strtotime($ord['created_at'])); ?></td>
                        <td><?php echo htmlspecialchars($ord['payment_method']); ?></td>
                        <td><strong style="color:var(--orange);">&#8377;<?php echo number_format($ord['total'], 2); ?></strong></td>
                        <td><span class="order-status <?php echo $stClass; ?>"><?php echo htmlspecialchars($ord['status']); ?></span></td>
                        <td>
                            <?php if ($refundSt && $refundSt !== 'Not Applicable'): ?>
                                <span class="refund-badge <?php echo $refundClass; ?>"><?php echo htmlspecialchars($refundSt); ?></span>
                            <?php elseif ($ord['status'] === 'Cancelled' && $refundSt === 'Not Applicable'): ?>
                                <span class="refund-badge rb-na">COD &mdash; N/A</span>
                            <?php else: ?>
                                <span style="color:var(--text-xs);font-size:12px;">—</span>
                            <?php endif; ?>
                        </td>
                        <td style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
                            <a href="invoice.php?order_id=<?php echo $ord['id']; ?>" class="btn btn-ghost btn-sm">View</a>
                            <?php if ($canCancel): ?>
                            <button type="button" class="btn-cancel-order"
                                onclick="openCancelModal(<?php echo $ord['id']; ?>, '<?php echo htmlspecialchars($ord['payment_method']); ?>', '<?php echo number_format($ord['total'],2); ?>')">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                Cancel
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- TAB 2: My Profile -->
    <div class="dpane <?php echo ($activeTab=='profile')?'active':''; ?>" id="pane-profile">
        <div class="card-base">
            <div class="card-header">My Profile</div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-2col">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($userRow['fullname']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($userRow['email']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars(isset($userRow['phone']) ? $userRow['phone'] : ''); ?>" placeholder="+91 XXXXX XXXXX">
                        </div>
                        <div class="form-group">
                            <label>Member Since</label>
                            <input type="text" class="form-control" value="<?php echo date('d M Y', strtotime($userRow['created_at'])); ?>" disabled style="opacity:0.6;">
                        </div>
                        <div class="full form-group">
                            <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TAB 3: Change Password -->
    <div class="dpane <?php echo ($activeTab=='password')?'active':''; ?>" id="pane-password">
        <div class="card-base">
            <div class="card-header">Change Password</div>
            <div class="card-body">
                <form method="POST" style="max-width:480px;">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="cur_password" class="form-control" placeholder="Enter your current password" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" id="dashNewPw" class="form-control" placeholder="Create a strong new password" oninput="dashCheckPw(this.value)" required>
                        <div class="pw-strength-bar"><div class="pw-strength-fill" id="dashPwFill"></div></div>
                        <div class="pw-rules-grid">
                            <div class="pw-rule-item" id="dr-len"><div class="rule-dot"></div>8+ characters</div>
                            <div class="pw-rule-item" id="dr-up"><div class="rule-dot"></div>1 uppercase</div>
                            <div class="pw-rule-item" id="dr-lo"><div class="rule-dot"></div>1 lowercase</div>
                            <div class="pw-rule-item" id="dr-num"><div class="rule-dot"></div>1 number</div>
                            <div class="pw-rule-item" id="dr-sp"><div class="rule-dot"></div>1 special char</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="conf_password" class="form-control" placeholder="Re-enter your new password" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
                </form>
            </div>
        </div>
    </div>

    <!-- TAB 4: My Address -->
    <div class="dpane <?php echo ($activeTab=='address')?'active':''; ?>" id="pane-address">
        <div class="card-base">
            <div class="card-header">Delivery Address</div>
            <div class="card-body">
                <?php if ($addrRow): ?>
                <div class="alert alert-info" style="margin-bottom:20px;">
                    <div>
                        <strong><?php echo htmlspecialchars($addrRow['full_name']); ?></strong> &nbsp;&bull;&nbsp; <?php echo htmlspecialchars($addrRow['mobile']); ?><br>
                        <?php echo htmlspecialchars($addrRow['address']); ?>, <?php echo htmlspecialchars($addrRow['city']); ?> - <?php echo htmlspecialchars($addrRow['pincode']); ?>
                    </div>
                </div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-2col">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo $addrRow ? htmlspecialchars($addrRow['full_name']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Mobile Number</label>
                            <input type="text" name="mobile" class="form-control" value="<?php echo $addrRow ? htmlspecialchars($addrRow['mobile']) : ''; ?>" required>
                        </div>
                        <div class="form-group full">
                            <label>Address</label>
                            <textarea name="address" class="form-control" rows="2" required><?php echo $addrRow ? htmlspecialchars($addrRow['address']) : ''; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" name="city" class="form-control" value="<?php echo $addrRow ? htmlspecialchars($addrRow['city']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Pincode</label>
                            <input type="text" name="pincode" class="form-control" value="<?php echo $addrRow ? htmlspecialchars($addrRow['pincode']) : ''; ?>" required maxlength="6">
                        </div>
                        <div class="form-group full">
                            <button type="submit" name="save_address" class="btn btn-primary">Save Address</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TAB 5: Wishlist -->
    <div class="dpane <?php echo ($activeTab=='wishlist')?'active':''; ?>" id="pane-wishlist">
        <div class="card-base">
            <div class="card-header" style="display:flex;align-items:center;justify-space-between;">
                <span>My Saved Wishlist</span>
                <button onclick="clearWishlistAll()" class="btn btn-ghost btn-sm" style="color:var(--error);border-color:var(--error);padding:4px 10px;font-size:12px;">Clear All</button>
            </div>
            <div class="card-body">
                <div id="wishlistGrid" style="display:grid;grid-template-columns:repeat(auto-fill, minmax(220px, 1fr));gap:20px;">
                    <!-- Rendered by JavaScript -->
                </div>
                <div id="wishlistEmpty" class="empty-state" style="display:none;">
                    <div class="empty-state-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--text-soft)" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </div>
                    <h3>Your wishlist is empty</h3>
                    <p>Click the heart icon on any premix to save it here for later!</p>
                    <a href="product.php" class="btn btn-primary" style="margin-top:10px;">Browse Products</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchDTab(id, btn){
    document.querySelectorAll('.dtab').forEach(function(b){ b.classList.remove('active'); });
    document.querySelectorAll('.dpane').forEach(function(p){ p.classList.remove('active'); });
    var pane = document.getElementById('pane-'+id);
    if (pane) pane.classList.add('active');
    if (btn) btn.classList.add('active');
    history.replaceState(null, '', '?tab='+id);
    if (id === 'wishlist') {
        renderWishlistPane();
    }
}
function dashCheckPw(pw){
    var rules = [
        { id:'dr-len', ok: pw.length >= 8 },
        { id:'dr-up',  ok: /[A-Z]/.test(pw) },
        { id:'dr-lo',  ok: /[a-z]/.test(pw) },
        { id:'dr-num', ok: /[0-9]/.test(pw) },
        { id:'dr-sp',  ok: /[\W_]/.test(pw) }
    ];
    var score = 0;
    rules.forEach(function(r){
        var el = document.getElementById(r.id);
        if(el){ el.classList.toggle('ok', r.ok && pw.length > 0); }
        if(r.ok) score++;
    });
    var fill = document.getElementById('dashPwFill');
    if(!fill) return;
    var pct = (score/5)*100;
    var colors = ['','#E74C3C','#F5821F','#F59E0B','#2ECC71','#16A34A'];
    fill.style.width = pct + '%';
    fill.style.background = colors[score] || '#E74C3C';
}

function renderWishlistPane() {
    var grid = document.getElementById('wishlistGrid');
    var empty = document.getElementById('wishlistEmpty');
    if (!grid || !empty) return;

    var wl = [];
    try { wl = JSON.parse(localStorage.getItem('qwiksy_wishlist')) || []; } catch(e) { wl = []; }
    wl = wl.filter(function(item) { return item && item.id; });

    if (wl.length === 0) {
        grid.style.display = 'none';
        empty.style.display = 'block';
        return;
    }

    grid.style.display = 'grid';
    empty.style.display = 'none';

    var html = '';
    for (var i = 0; i < wl.length; i++) {
        var item = wl[i];
        var img = item.image ? item.image : (item.img ? item.img : 'logo.jpg');
        html += '<div style="background:var(--card);border:1.5px solid var(--border);border-radius:var(--radius);padding:16px;position:relative;display:flex;flex-direction:column;gap:10px;box-shadow:var(--shadow);">';
        html += '<div style="height:140px;border-radius:var(--radius-sm);overflow:hidden;background:var(--border-2);">';
        html += '<img src="' + escDash(img) + '" alt="' + escDash(item.name) + '" style="width:100%;height:100%;object-fit:cover;" onerror="this.src=\'logo.jpg\'">';
        html += '</div>';
        html += '<div style="font-size:15px;font-weight:800;color:var(--text);">' + escDash(item.name) + '</div>';
        html += '<div style="font-size:16px;font-weight:900;color:var(--orange);">&#8377;' + parseFloat(item.price || 0).toFixed(2) + '</div>';
        html += '<div style="display:flex;gap:8px;margin-top:auto;">';
        html += '<button onclick="addToCart(' + item.id + ',\'' + escDash(item.name) + '\',' + parseFloat(item.price||0) + ',\'' + escDash(img) + '\')" class="btn btn-primary btn-sm" style="flex:1;">Add to Cart</button>';
        html += '<button onclick="removeWishlistItem(' + item.id + ')" class="btn btn-outline btn-sm" style="color:var(--error);border-color:var(--error);padding:6px 10px;" title="Remove">&times;</button>';
        html += '</div>';
        html += '</div>';
    }
    grid.innerHTML = html;
}

function removeWishlistItem(id) {
    var wl = [];
    try { wl = JSON.parse(localStorage.getItem('qwiksy_wishlist')) || []; } catch(e) { wl = []; }
    wl = wl.filter(function(item) { return item.id != id; });
    localStorage.setItem('qwiksy_wishlist', JSON.stringify(wl));
    renderWishlistPane();
    if (typeof showToast === 'function') showToast('Removed from wishlist');
}

function clearWishlistAll() {
    localStorage.removeItem('qwiksy_wishlist');
    renderWishlistPane();
    if (typeof showToast === 'function') showToast('Wishlist cleared!');
}

function escDash(str) {
    return String(str||'').replace(/'/g, "\\'").replace(/"/g, '&quot;');
}

/* Cancel Order Modal Logic */
function openCancelModal(oid, pm, total) {
    document.getElementById('cancelOrderIdInput').value = oid;
    document.getElementById('cancelModalOidDisplay').textContent = '#' + oid;
    var infoBox = document.getElementById('cancelModalRefundNotice');
    if (pm === 'COD') {
        infoBox.innerHTML = '<strong>Cash on Delivery Order:</strong> Since this order is COD, no payment has been charged. The order will be cancelled immediately with zero liability.';
    } else {
        infoBox.innerHTML = '<strong>Refund to Original Payment Mode:</strong> An amount of <strong>&#8377;' + total + '</strong> will be refunded to your <strong>' + pm + '</strong> source within 5&ndash;7 business days as per Qwiksy Return &amp; Refund Policy (valid within 7 days of order).';
    }
    document.getElementById('cancelModalOverlay').classList.add('open');
}

function closeCancelModal() {
    document.getElementById('cancelModalOverlay').classList.remove('open');
}

document.addEventListener('DOMContentLoaded', renderWishlistPane);
</script>

<!-- Cancel Order Confirmation Modal -->
<div class="cancel-modal-overlay" id="cancelModalOverlay" onclick="if(event.target===this) closeCancelModal();">
    <div class="cancel-modal">
        <div class="cancel-modal-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <h3>Cancel Order <span id="cancelModalOidDisplay">#0</span></h3>
        <p>Are you sure you want to cancel this order? This action cannot be undone.</p>
        
        <div class="cancel-refund-info" id="cancelModalRefundNotice"></div>

        <form method="POST">
            <input type="hidden" name="cancel_order_id" id="cancelOrderIdInput" value="">
            <div class="form-group" style="text-align:left; margin-bottom:20px;">
                <label style="font-size:12.5px; font-weight:700; color:var(--text-soft); margin-bottom:6px; display:block;">Reason for Cancellation <span style="color:var(--text-xs); font-weight:400;">(Optional)</span></label>
                <select name="cancel_reason" class="form-control" style="font-size:13.5px;">
                    <option value="Changed my mind">Changed my mind</option>
                    <option value="Ordered by mistake">Ordered by mistake</option>
                    <option value="Need to change shipping address">Need to change shipping address</option>
                    <option value="Found a better price / offer">Found a better price / offer</option>
                    <option value="Delivery time is too long">Delivery time is too long</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="cancel-modal-actions">
                <button type="button" class="btn btn-ghost" onclick="closeCancelModal()">Keep Order</button>
                <button type="submit" name="cancel_order" class="btn btn-danger">Confirm Cancellation</button>
            </div>
        </form>
    </div>
</div>

<?php include "footer.php"; ?>

