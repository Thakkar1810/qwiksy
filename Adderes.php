<?php
include_once "config.php";
$userAuth = auth_guard_user($conn);
$uid      = (int)$userAuth['user_id'];

/* Ensure address table exists */
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS address (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    KEY(user_id)
) ENGINE=MyISAM DEFAULT CHARSET=utf8");

$msg = ''; $msgType = '';

if (isset($_POST['save_address'])) {
    $fn  = esc($conn, $_POST['full_name']);
    $mob = esc($conn, $_POST['mobile']);
    $adr = esc($conn, $_POST['address']);
    $cty = esc($conn, $_POST['city']);
    $pin = esc($conn, $_POST['pincode']);
    if (empty($fn)||empty($mob)||empty($adr)||empty($cty)||empty($pin)) {
        $msg = 'All fields are required.'; $msgType = 'error';
    } else {
        $ex = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM address WHERE user_id=$uid"));
        if ($ex) {
            mysqli_query($conn, "UPDATE address SET full_name='$fn',mobile='$mob',address='$adr',city='$cty',pincode='$pin' WHERE user_id=$uid");
        } else {
            mysqli_query($conn, "INSERT INTO address (user_id,full_name,mobile,address,city,pincode) VALUES ($uid,'$fn','$mob','$adr','$cty','$pin')");
        }
        header("Location: payment.php"); exit();
    }
}

$addrRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM address WHERE user_id=$uid LIMIT 1"));
$pageTitle = 'Delivery Address';
include "header.php";
?>
<style>
.addr-wrap { max-width: 700px; margin: 40px auto; padding: 0 20px 60px; }
</style>

<div class="page-hero"><h1>Delivery Address</h1><p>Where should we deliver your order?</p></div>

<div class="addr-wrap">
    <div class="steps-bar" style="margin:28px 0;">
        <div class="step-item active"><div class="step-num">1</div> Address</div>
        <div class="step-sep"></div>
        <div class="step-item"><div class="step-num">2</div> Payment</div>
        <div class="step-sep"></div>
        <div class="step-item"><div class="step-num">3</div> Confirm</div>
    </div>

    <?php if ($msg): ?>
    <div class="alert alert-<?php echo ($msgType==='success')?'success':'error'; ?>"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <div class="card-base">
        <div class="card-header">Enter Delivery Details</div>
        <div class="card-body">
            <form method="POST">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 20px;">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo $addrRow ? htmlspecialchars($addrRow['full_name']) : ''; ?>" placeholder="Recipient full name" required>
                    </div>
                    <div class="form-group">
                        <label>Mobile Number</label>
                        <input type="text" name="mobile" class="form-control" value="<?php echo $addrRow ? htmlspecialchars($addrRow['mobile']) : ''; ?>" placeholder="+91 9824337899" required>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label>Full Address</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="House/Flat No., Street, Landmark" required><?php echo $addrRow ? htmlspecialchars($addrRow['address']) : ''; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" class="form-control" value="<?php echo $addrRow ? htmlspecialchars($addrRow['city']) : ''; ?>" placeholder="e.g. Anand" required>
                    </div>
                    <div class="form-group">
                        <label>Pincode</label>
                        <input type="text" name="pincode" class="form-control" value="<?php echo $addrRow ? htmlspecialchars($addrRow['pincode']) : ''; ?>" placeholder="6-digit pincode" maxlength="6" required>
                    </div>
                </div>
                <button type="submit" name="save_address" class="btn btn-primary btn-lg btn-block" style="margin-top:8px;">
                    Continue to Payment
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </form>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>
