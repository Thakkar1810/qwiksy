<?php
include_once 'config.php';
$adminAuth = auth_guard_admin($conn);
$adminName = $adminAuth['username'];

$msg = '';
$msg_type = 'success';

// Delete user request
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$delId");
    header("Location: Admin_user.php?msg=deleted");
    exit();
}

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $msg = 'Customer account deleted successfully.';
    $msg_type = 'warn';
}

$usersQ = mysqli_query($conn, "
    SELECT u.*, COUNT(o.id) AS total_orders, IFNULL(SUM(o.total), 0) AS total_spent 
    FROM users u 
    LEFT JOIN orders o ON u.id = o.user_id 
    GROUP BY u.id 
    ORDER BY u.created_at DESC
");
$total_users = mysqli_num_rows($usersQ);

$pageTitle = 'Customers';
include "admin_header.php";
?>

<div class="adm-header">
    <div class="adm-header-title">
        <h1>Customer Directory</h1>
        <p>Manage registered Qwiksy customer accounts, purchase stats, and member activity.</p>
    </div>
</div>

<?php if ($msg): ?>
<div style="padding:14px 20px; border-radius:var(--radius-sm); margin-bottom:24px; font-weight:700; font-size:13.5px; background:var(--warn-bg); color:var(--warn); border:1.5px solid rgba(245,158,11,0.3);">
    <?php echo htmlspecialchars($msg); ?>
</div>
<?php endif; ?>

<!-- CUSTOMERS TABLE -->
<div class="adm-card">
    <div class="adm-card-head">
        <h3>Registered Customers (<?php echo $total_users; ?>)</h3>
        <input type="text" id="userSearch" placeholder="Search customers..." onkeyup="filterUsers()" class="adm-input" style="width:220px;">
    </div>
    <div style="overflow-x:auto;">
        <table class="adm-tbl" id="usersTable">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Email Address</th>
                    <th>Phone</th>
                    <th>Joined Date</th>
                    <th>Total Orders</th>
                    <th>Total Spent</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total_users === 0): ?>
                <tr><td colspan="7" style="text-align:center; padding:40px; color:var(--text-soft);">No registered customers yet.</td></tr>
                <?php else: ?>
                <?php while ($u = mysqli_fetch_assoc($usersQ)): ?>
                <tr>
                    <td>
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div style="width:38px; height:38px; border-radius:50%; background:var(--orange-l); color:var(--orange); font-size:13px; font-weight:800; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <?php echo strtoupper(substr($u['fullname'], 0, 2)); ?>
                            </div>
                            <strong style="color:var(--text); font-size:14px;"><?php echo htmlspecialchars($u['fullname']); ?></strong>
                        </div>
                    </td>
                    <td style="color:var(--text-soft); font-size:13px;"><?php echo htmlspecialchars($u['email']); ?></td>
                    <td style="color:var(--text-soft); font-size:13px;"><?php echo htmlspecialchars(isset($u['phone']) && $u['phone'] ? $u['phone'] : 'N/A'); ?></td>
                    <td style="color:var(--text-soft); font-size:12.5px;"><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                    <td>
                        <span style="font-weight:800; color:var(--orange); background:var(--orange-l); padding:3px 10px; border-radius:50px; font-size:12px;">
                            <?php echo $u['total_orders']; ?> orders
                        </span>
                    </td>
                    <td><strong style="color:var(--text);">&#8377;<?php echo number_format($u['total_spent'], 2); ?></strong></td>
                    <td>
                        <a href="Admin_user.php?delete=<?php echo $u['id']; ?>" onclick="return confirm('Are you sure you want to delete customer <?php echo htmlspecialchars(addslashes($u['fullname'])); ?>?');" class="adm-btn adm-btn-danger adm-btn-sm">
                            Delete Account
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterUsers() {
    var val = document.getElementById('userSearch').value.toLowerCase();
    var rows = document.querySelectorAll('#usersTable tbody tr');
    rows.forEach(function(row){
        var text = row.textContent.toLowerCase();
        row.style.display = text.indexOf(val) !== -1 ? '' : 'none';
    });
}
</script>

<?php include "admin_footer.php"; ?>
