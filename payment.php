<?php
include_once "config.php";
$userAuth = auth_guard_user($conn);
$uid      = (int)$userAuth['user_id'];

/* Ensure orders and order_items tables exist */
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    payment_method VARCHAR(50) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY(user_id)
) ENGINE=MyISAM DEFAULT CHARSET=utf8");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL DEFAULT 0,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    qty INT NOT NULL DEFAULT 1,
    KEY(order_id)
) ENGINE=MyISAM DEFAULT CHARSET=utf8");

$error = '';

if (isset($_POST['place_order'])) {
    $pay_method = esc($conn, $_POST['payment_method']);
    $total      = floatval($_POST['cart_total']);

    if (empty($pay_method)) {
        $error = "Please select a payment method.";
    } elseif ($total <= 0) {
        $error = "Your cart appears empty. Please add items before placing an order.";
    } else {
        // Insert order
        $ins = mysqli_query($conn, "INSERT INTO orders (user_id, total, payment_method, status) VALUES ($uid, $total, '$pay_method', 'Pending')");
        if (!$ins) {
            $error = "Order could not be placed. Please try again.";
        } else {
            $order_id = mysqli_insert_id($conn);

            // Read items from JSON payload
            $items_json = isset($_POST['cart_items']) ? $_POST['cart_items'] : '[]';
            $items = json_decode($items_json, true);
            if (is_array($items)) {
                foreach ($items as $item) {
                    $pid   = isset($item['id']) ? (int)$item['id'] : 0;
                    $name  = esc($conn, isset($item['name']) ? $item['name'] : 'Unknown');
                    $price = floatval(isset($item['price']) ? $item['price'] : 0);
                    $qty   = isset($item['qty']) ? (int)$item['qty'] : 1;
                    if ($qty < 1) $qty = 1;
                    mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, name, price, qty) VALUES ($order_id, $pid, '$name', $price, $qty)");
                    // Reduce stock
                    if ($pid === 999) {
                        mysqli_query($conn, "UPDATE products SET stock = GREATEST(0, stock - $qty) WHERE id IN (1, 2, 6)");
                    } else if ($pid > 0) {
                        mysqli_query($conn, "UPDATE products SET stock = GREATEST(0, stock - $qty) WHERE id = $pid");
                    }
                }
            }

            header("Location: invoice.php?order_id=" . $order_id);
            exit();
        }
    }
}

$addrRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM address WHERE user_id=$uid LIMIT 1"));
if (!$addrRow) {
    header("Location: Adderes.php"); exit();
}

$pageTitle = 'Payment';
include "header.php";
?>
<style>
.pay-wrap { max-width: 720px; margin: 40px auto; padding: 0 20px 60px; }
.pay-opts { display: flex; flex-direction: column; gap: 14px; margin-top: 18px; }
.pay-opt {
    display: flex; align-items: flex-start; gap: 14px;
    border: 2px solid var(--border); border-radius: var(--radius);
    padding: 16px; cursor: pointer; transition: all var(--tr);
    background: var(--card);
}
.pay-opt:hover { border-color: var(--orange-2); }
.pay-opt.active { border-color: var(--orange); background: var(--orange-l); }
.pay-opt input[type="radio"] { margin-top: 3px; accent-color: var(--orange); }
.pay-opt-info { flex: 1; }
.pay-opt-info h4 { font-size: 15px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
.pay-opt-info p { font-size: 12.5px; color: var(--text-soft); }
.pay-details { display: none; margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border); }
.pay-details.show { display: block; }
.pay-details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.pay-details-grid .full { grid-column: 1/-1; }
.pay-svg { flex-shrink: 0; color: var(--orange); }
</style>

<div class="page-hero"><h1>Select Payment Method</h1><p>Choose your payment mode to confirm order</p></div>

<div class="pay-wrap">
    <div class="steps-bar" style="margin:28px 0;">
        <div class="step-item done"><div class="step-num">&#10003;</div> Address</div>
        <div class="step-sep"></div>
        <div class="step-item active"><div class="step-num">2</div> Payment</div>
        <div class="step-sep"></div>
        <div class="step-item"><div class="step-num">3</div> Confirm</div>
    </div>

    <?php if ($error): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Summary Box -->
    <div class="card-base" style="margin-bottom:20px;">
        <div class="card-header">Order Summary</div>
        <div class="card-body">
            <table class="tbl">
                <tr><td>Delivery Address</td><td><?php echo htmlspecialchars($addrRow['full_name']); ?>, <?php echo htmlspecialchars($addrRow['address']); ?>, <?php echo htmlspecialchars($addrRow['city']); ?></td></tr>
                <tr><td>Items</td><td id="summaryItems">Loading...</td></tr>
                <tr><td>Shipping</td><td style="color:var(--success);font-weight:700;">Free</td></tr>
                <tr style="border-top:2px solid var(--orange);"><td style="font-size:16px;font-weight:800;">Total Payable</td><td><strong style="font-size:18px;color:var(--orange);">&#8377;<span id="summaryTotal">0</span></strong></td></tr>
            </table>
        </div>
    </div>

    <!-- Options Box -->
    <div class="card-base">
        <div class="card-header">Select Payment Option</div>
        <div class="card-body">
            <form method="POST" id="payForm" onsubmit="return validatePayment()">
                <input type="hidden" name="cart_total" id="totalInput" value="0">
                <input type="hidden" name="cart_items" id="itemsInput" value="[]">

                <div class="pay-opts">
                    <!-- COD -->
                    <label class="pay-opt" id="opt-cod">
                        <input type="radio" name="payment_method" value="Cash on Delivery" onclick="toggleFields('cod')" checked>
                        <div class="pay-opt-info">
                            <h4>Cash on Delivery</h4>
                            <p>Pay with cash upon delivery. No hidden charges.</p>
                        </div>
                        <div class="pay-svg">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="3"/><path d="M6 12h.01M18 12h.01"/></svg>
                        </div>
                    </label>

                    <!-- UPI -->
                    <label class="pay-opt" id="opt-upi">
                        <input type="radio" name="payment_method" value="UPI" onclick="toggleFields('upi')">
                        <div class="pay-opt-info">
                            <h4>UPI (GPay / PhonePe / Paytm)</h4>
                            <p>Pay instantly using your UPI ID.</p>
                            <div class="pay-details" id="details-upi">
                                <div class="form-group" style="margin:0;">
                                    <label>UPI ID</label>
                                    <input type="text" id="upiId" class="form-control" placeholder="e.g. user@okhdfcbank">
                                </div>
                            </div>
                        </div>
                        <div class="pay-svg">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                        </div>
                    </label>

                    <!-- Card -->
                    <label class="pay-opt" id="opt-card">
                        <input type="radio" name="payment_method" value="Card" onclick="toggleFields('card')">
                        <div class="pay-opt-info">
                            <h4>Debit / Credit Card</h4>
                            <p>All Indian cards accepted securely.</p>
                            <div class="pay-details" id="details-card">
                                <div class="pay-details-grid">
                                    <div class="form-group full" style="margin-bottom:8px;">
                                        <label>Card Number</label>
                                        <input type="text" id="cardNo" class="form-control" placeholder="XXXX XXXX XXXX XXXX" maxlength="19">
                                    </div>
                                    <div class="form-group" style="margin:0;">
                                        <label>Expiry Date</label>
                                        <input type="text" id="cardExp" class="form-control" placeholder="MM/YY" maxlength="5">
                                    </div>
                                    <div class="form-group" style="margin:0;">
                                        <label>CVV</label>
                                        <input type="password" id="cardCvv" class="form-control" placeholder="***" maxlength="3">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pay-svg">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                        </div>
                    </label>
                </div>

                <button type="submit" name="place_order" class="btn btn-primary btn-lg btn-block" style="margin-top:24px;">
                    Place Order &amp; Generate Invoice
                </button>
            </form>
        </div>
    </div>
</div>

<script>
var cart = JSON.parse(localStorage.getItem('qwiksy_cart') || '[]');
var total = 0;
var itemNames = [];
cart.forEach(function(item){
    total += item.price * item.qty;
    itemNames.push(item.name + ' x' + item.qty);
});

document.getElementById('summaryTotal').textContent = total;
document.getElementById('summaryItems').textContent = itemNames.join(', ') || 'No items';
document.getElementById('totalInput').value = total;
document.getElementById('itemsInput').value = JSON.stringify(cart);

function toggleFields(mode){
    document.querySelectorAll('.pay-opt').forEach(function(el){ el.classList.remove('active'); });
    document.querySelectorAll('.pay-details').forEach(function(el){ el.classList.remove('show'); });
    
    document.getElementById('opt-' + mode).classList.add('active');
    var details = document.getElementById('details-' + mode);
    if(details) details.classList.add('show');
}
toggleFields('cod');

function validatePayment(){
    var checked = document.querySelector('input[name="payment_method"]:checked').value;
    if(checked === 'UPI'){
        var upi = document.getElementById('upiId').value.trim();
        if(!upi.includes('@')){
            alert('Please enter a valid UPI ID (containing @)');
            return false;
        }
    } else if(checked === 'Card'){
        var card = document.getElementById('cardNo').value.trim();
        var exp = document.getElementById('cardExp').value.trim();
        var cvv = document.getElementById('cardCvv').value.trim();
        if(card.length < 15 || !exp.includes('/') || cvv.length < 3){
            alert('Please fill correct Card Details.');
            return false;
        }
    }
    return true;
}
</script>
<?php include "footer.php"; ?>
