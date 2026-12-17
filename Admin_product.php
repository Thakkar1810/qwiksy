<?php
include_once 'config.php';
$adminAuth = auth_guard_admin($conn);
$adminName = $adminAuth['username'];

// Ensure uploads dir exists
if (!is_dir('uploads')) { mkdir('uploads', 0755, true); }

$msg = '';
$msg_type = 'success';

// ADD PRODUCT
if (isset($_POST['add_product'])) {
    $name   = esc($conn, $_POST['name']);
    $price  = abs((float)$_POST['price']);
    $cat    = esc($conn, $_POST['category']);
    $badge  = esc($conn, $_POST['badge']);
    $status = esc($conn, $_POST['status']);
    $desc   = esc($conn, $_POST['description']);
    $image  = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext   = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = array('jpg','jpeg','png','gif','webp');
        if (in_array($ext, $allowed)) {
            $fname = 'prod_'.time().'_'.mt_rand(100,999).'.'.$ext;
            move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$fname);
            $image = $fname;
        }
    }
    $sql = "INSERT INTO products (name,price,image,category,badge,status,description)
            VALUES ('$name','$price','$image','$cat','$badge','$status','$desc')";
    if (mysqli_query($conn, $sql)) {
        $msg = 'Product "'.$name.'" added successfully.';
    } else {
        $msg = 'Error: '.mysqli_error($conn);
        $msg_type = 'error';
    }
}

// DELETE PRODUCT
if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT image FROM products WHERE id=$did"));
    if ($row && $row['image'] && file_exists('uploads/'.$row['image'])) {
        unlink('uploads/'.$row['image']);
    }
    mysqli_query($conn,"DELETE FROM products WHERE id=$did");
    header('Location: Admin_product.php?msg=deleted');
    exit();
}

// UPDATE PRODUCT
if (isset($_POST['update_product'])) {
    $uid    = (int)$_POST['product_id'];
    $name   = esc($conn, $_POST['name']);
    $price  = abs((float)$_POST['price']);
    $cat    = esc($conn, $_POST['category']);
    $badge  = esc($conn, $_POST['badge']);
    $status = esc($conn, $_POST['status']);
    $desc   = esc($conn, $_POST['description']);
    $old_img= esc($conn, $_POST['old_image']);
    $image  = $old_img;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext   = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = array('jpg','jpeg','png','gif','webp');
        if (in_array($ext, $allowed)) {
            $fname = 'prod_'.time().'_'.mt_rand(100,999).'.'.$ext;
            move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$fname);
            if ($old_img && file_exists('uploads/'.$old_img)) unlink('uploads/'.$old_img);
            $image = $fname;
        }
    }
    $sql = "UPDATE products SET name='$name',price='$price',image='$image',category='$cat',
            badge='$badge',status='$status',description='$desc' WHERE id=$uid";
    if (mysqli_query($conn, $sql)) {
        $msg = 'Product updated successfully.';
    } else {
        $msg = 'Error: '.mysqli_error($conn);
        $msg_type = 'error';
    }
}

// EDIT MODE
$edit_product = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $edit_product = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$eid"));
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') { $msg = 'Product deleted successfully.'; $msg_type = 'warn'; }
}

// FETCH ALL PRODUCTS
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
$total_prods = mysqli_num_rows($products);

$categories = array('Breakfast Collection','Traditional Gujarati','Steam and Serve','Fry and Enjoy','Qwiksy Innovations');
$badges     = array('Best Seller','Family Favorite','100% Vegetarian','Ready in 10 Minutes','Trending','Healthy Choice','Easy to Cook','New Launch','');

$pageTitle = 'Products';
include "admin_header.php";
?>

<style>
.prod-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.prod-img-thumb { width: 44px; height: 44px; border-radius: 8px; object-fit: contain; background: var(--bg); padding: 2px; border: 1px solid var(--border); }
.prod-modal-overlay { display: none; position: fixed; inset: 0; z-index: 999; background: rgba(7,11,18,0.8); backdrop-filter: blur(5px); align-items: center; justify-content: center; padding: 20px; }
.prod-modal-overlay.open { display: flex; }
.prod-modal { background: var(--card); border: 1.5px solid var(--border); border-radius: var(--radius-lg); width: 100%; max-width: 620px; padding: 28px; box-shadow: var(--shadow-md); max-height: 90vh; overflow-y: auto; }
</style>

<div class="adm-header">
    <div class="adm-header-title">
        <h1>Products Management</h1>
        <p>Manage Qwiksy premix catalogue, pricing, badges, and stock availability.</p>
    </div>
    <div>
        <button onclick="openAddModal()" class="adm-btn adm-btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add New Product
        </button>
    </div>
</div>

<?php if ($msg): ?>
<div style="padding:14px 20px; border-radius:var(--radius-sm); margin-bottom:24px; font-weight:700; font-size:13.5px;
            background:<?php echo ($msg_type==='error')?'var(--error-bg)':(($msg_type==='warn')?'var(--warn-bg)':'var(--success-bg)'); ?>;
            color:<?php echo ($msg_type==='error')?'var(--error)':(($msg_type==='warn')?'var(--warn)':'var(--success)'); ?>;
            border:1.5px solid <?php echo ($msg_type==='error')?'rgba(239,68,68,0.3)':(($msg_type==='warn')?'rgba(245,158,11,0.3)':'rgba(34,197,94,0.3)'); ?>;">
    <?php echo htmlspecialchars($msg); ?>
</div>
<?php endif; ?>

<!-- PRODUCTS TABLE -->
<div class="adm-card">
    <div class="adm-card-head">
        <h3>Product Catalogue (<?php echo $total_prods; ?>)</h3>
        <input type="text" id="prodSearch" placeholder="Search products..." onkeyup="filterProds()" class="adm-input" style="width:220px;">
    </div>
    <div style="overflow-x:auto;">
        <table class="adm-tbl" id="prodsTable">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Badge</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total_prods === 0): ?>
                <tr><td colspan="7" style="text-align:center; padding:40px; color:var(--text-soft);">No products found. Add your first product!</td></tr>
                <?php else: ?>
                <?php while ($p = mysqli_fetch_assoc($products)):
                    $imgSrc = $p['image'] ? (file_exists('uploads/'.$p['image']) ? 'uploads/'.$p['image'] : $p['image']) : 'logo.jpg';
                    $stClass = ($p['status'] === 'Available') ? 'chip-delivered' : 'chip-pending';
                ?>
                <tr>
                    <td><img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="" class="prod-img-thumb"></td>
                    <td>
                        <strong style="color:var(--text); font-size:14px;"><?php echo htmlspecialchars($p['name']); ?></strong>
                        <div style="font-size:11.5px; color:var(--text-soft); max-width:240px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            <?php echo htmlspecialchars($p['description']); ?>
                        </div>
                    </td>
                    <td><span style="font-size:12px; font-weight:700; color:var(--orange);"><?php echo htmlspecialchars($p['category']); ?></span></td>
                    <td><strong style="color:var(--text);">&#8377;<?php echo number_format($p['price'], 2); ?></strong></td>
                    <td>
                        <?php if ($p['badge']): ?>
                        <span style="font-size:11px; font-weight:700; background:var(--orange-l); color:var(--orange); padding:2px 8px; border-radius:50px; border:1px solid rgba(245,130,31,0.3);">
                            <?php echo htmlspecialchars($p['badge']); ?>
                        </span>
                        <?php else: ?>
                        <span style="color:var(--text-xs); font-size:11px;">—</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="chip <?php echo $stClass; ?>"><?php echo htmlspecialchars($p['status']); ?></span></td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="Admin_product.php?edit=<?php echo $p['id']; ?>" class="adm-btn adm-btn-ghost adm-btn-sm">Edit</a>
                            <a href="Admin_product.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Delete <?php echo htmlspecialchars(addslashes($p['name'])); ?>?');" class="adm-btn adm-btn-danger adm-btn-sm">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ADD / EDIT MODAL -->
<div class="prod-modal-overlay <?php echo ($edit_product)?'open':''; ?>" id="prodModal" onclick="if(event.target===this) closeProdModal();">
    <div class="prod-modal">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="font-size:18px; font-weight:900; color:var(--text);" id="modalTitle">
                <?php echo ($edit_product) ? 'Edit Product #'.$edit_product['id'] : 'Add New Premix Product'; ?>
            </h3>
            <button type="button" onclick="closeProdModal()" style="background:none; border:none; color:var(--text-soft); font-size:24px; cursor:pointer;">&times;</button>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <?php if ($edit_product): ?>
            <input type="hidden" name="product_id" value="<?php echo $edit_product['id']; ?>">
            <input type="hidden" name="old_image"  value="<?php echo htmlspecialchars($edit_product['image']); ?>">
            <?php endif; ?>

            <div class="prod-form-grid">
                <div style="grid-column:1/-1;">
                    <label style="font-size:12px; font-weight:700; color:var(--text-soft); display:block; margin-bottom:6px;">Product Name *</label>
                    <input type="text" name="name" class="adm-input" style="width:100%;" placeholder="e.g. Khaman Dhokla Premix" value="<?php echo $edit_product ? htmlspecialchars($edit_product['name']) : ''; ?>" required>
                </div>

                <div>
                    <label style="font-size:12px; font-weight:700; color:var(--text-soft); display:block; margin-bottom:6px;">Price (&#8377;) *</label>
                    <input type="number" step="0.01" name="price" class="adm-input" style="width:100%;" placeholder="95.00" value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>" required>
                </div>

                <div>
                    <label style="font-size:12px; font-weight:700; color:var(--text-soft); display:block; margin-bottom:6px;">Category *</label>
                    <select name="category" class="adm-select" style="width:100%;" required>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo ($edit_product && $edit_product['category']===$cat)?'selected':''; ?>><?php echo $cat; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label style="font-size:12px; font-weight:700; color:var(--text-soft); display:block; margin-bottom:6px;">Highlight Badge</label>
                    <select name="badge" class="adm-select" style="width:100%;">
                        <?php foreach ($badges as $b): ?>
                        <option value="<?php echo $b; ?>" <?php echo ($edit_product && $edit_product['badge']===$b)?'selected':''; ?>><?php echo $b ? $b : '-- None --'; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label style="font-size:12px; font-weight:700; color:var(--text-soft); display:block; margin-bottom:6px;">Status *</label>
                    <select name="status" class="adm-select" style="width:100%;" required>
                        <option value="Available"   <?php echo ($edit_product && $edit_product['status']==='Available')?'selected':''; ?>>Available</option>
                        <option value="Coming Soon" <?php echo ($edit_product && $edit_product['status']==='Coming Soon')?'selected':''; ?>>Coming Soon</option>
                    </select>
                </div>

                <div style="grid-column:1/-1;">
                    <label style="font-size:12px; font-weight:700; color:var(--text-soft); display:block; margin-bottom:6px;">Product Image</label>
                    <input type="file" name="image" accept="image/*" class="adm-input" style="width:100%;">
                    <?php if ($edit_product && $edit_product['image']): ?>
                    <div style="font-size:11px; color:var(--text-soft); margin-top:4px;">Current: <?php echo htmlspecialchars($edit_product['image']); ?></div>
                    <?php endif; ?>
                </div>

                <div style="grid-column:1/-1;">
                    <label style="font-size:12px; font-weight:700; color:var(--text-soft); display:block; margin-bottom:6px;">Description</label>
                    <textarea name="description" class="adm-input" rows="3" style="width:100%; resize:vertical;" placeholder="Brief description of premix preparation..."><?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px;">
                <button type="button" onclick="closeProdModal()" class="adm-btn adm-btn-ghost">Cancel</button>
                <button type="submit" name="<?php echo $edit_product ? 'update_product' : 'add_product'; ?>" class="adm-btn adm-btn-primary">
                    <?php echo $edit_product ? 'Save Changes' : 'Add Product'; ?>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddModal() {
    window.location.href = 'Admin_product.php#add';
    document.getElementById('prodModal').classList.add('open');
}
function closeProdModal() {
    document.getElementById('prodModal').classList.remove('open');
    if (window.location.search.indexOf('edit=') !== -1) {
        window.location.href = 'Admin_product.php';
    }
}
function filterProds() {
    var val = document.getElementById('prodSearch').value.toLowerCase();
    var rows = document.querySelectorAll('#prodsTable tbody tr');
    rows.forEach(function(row){
        var text = row.textContent.toLowerCase();
        row.style.display = text.indexOf(val) !== -1 ? '' : 'none';
    });
}
</script>

<?php include "admin_footer.php"; ?>
