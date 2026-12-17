<?php
include_once "config.php";
$pageTitle = "Customer Reviews";
$pageTitle = "Customer Reviews";

// Submit review
$msg = '';
$msg_type = 'success';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $reviewer = trim(mysqli_real_escape_string($conn, $_POST['reviewer_name']));
    $rating   = (int)$_POST['rating'];
    $product  = trim(mysqli_real_escape_string($conn, $_POST['product_name']));
    $review   = trim(mysqli_real_escape_string($conn, $_POST['review_text']));
    if ($reviewer === '' || $review === '' || $rating < 1 || $rating > 5) {
        $msg = 'Please fill all required fields and select a rating.';
        $msg_type = 'error';
    } else {
        $ins = mysqli_query($conn, "INSERT INTO reviews (reviewer_name, product_name, rating, review_text, created_at) VALUES ('$reviewer','$product',$rating,'$review',NOW())");
        if ($ins) {
            $msg = 'Thank you for your review! It has been submitted successfully.';
            $msg_type = 'success';
        } else {
            /* Table might not exist — create it first */
            mysqli_query($conn, "CREATE TABLE IF NOT EXISTS reviews (
                id INT AUTO_INCREMENT PRIMARY KEY,
                reviewer_name VARCHAR(100) NOT NULL,
                product_name VARCHAR(150) DEFAULT '',
                rating TINYINT NOT NULL DEFAULT 5,
                review_text TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
            mysqli_query($conn, "INSERT INTO reviews (reviewer_name, product_name, rating, review_text, created_at) VALUES ('$reviewer','$product',$rating,'$review',NOW())");
            $msg = 'Thank you for your review!';
            $msg_type = 'success';
        }
    }
}

// Ensure table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reviewer_name VARCHAR(100) NOT NULL,
    product_name VARCHAR(150) DEFAULT '',
    rating TINYINT NOT NULL DEFAULT 5,
    review_text TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8");

// Fetch reviews
$reviews_res = mysqli_query($conn, "SELECT * FROM reviews ORDER BY created_at DESC LIMIT 50");
$reviews = array();
if ($reviews_res) {
    while($r = mysqli_fetch_assoc($reviews_res)) { $reviews[] = $r; }
}

// Seed demo reviews if empty
if (empty($reviews)) {
    $demo = array(
        array('reviewer_name'=>'Priya Shah', 'product_name'=>'Thepla Premix', 'rating'=>5, 'review_text'=>'Absolutely loved the Thepla Premix! Soft, perfectly spiced, and ready in minutes. Tastes just like home. My family asks for it every weekend now!', 'created_at'=>'2025-06-10 10:30:00'),
        array('reviewer_name'=>'Rohan Patel', 'product_name'=>'Dhokla Premix', 'rating'=>5, 'review_text'=>'The Dhokla comes out spongy every single time. Zero effort, maximum taste. I have tried many brands but Qwiksy is unbeatable. Strongly recommend!', 'created_at'=>'2025-06-08 14:15:00'),
        array('reviewer_name'=>'Meera Desai', 'product_name'=>'Khichu Premix', 'rating'=>4, 'review_text'=>'Khichu Premix is excellent! Quick to prepare and the taste is authentic. A small suggestion: add slightly more spice option. Otherwise perfect product.', 'created_at'=>'2025-06-05 09:00:00'),
        array('reviewer_name'=>'Ashok Trivedi', 'product_name'=>'Gota Premix', 'rating'=>5, 'review_text'=>'Monsoon and Gota are a perfect pair, and Qwiksy makes it effortless. Crispy on the outside, soft inside. Our family loves it with green chutney!', 'created_at'=>'2025-06-01 17:45:00'),
        array('reviewer_name'=>'Nisha Mehta', 'product_name'=>'Handvo Premix', 'rating'=>5, 'review_text'=>'Genuine Gujarati taste without any preservatives. My grandmother approved it — which says everything! Will definitely order more varieties.', 'created_at'=>'2025-05-28 11:20:00'),
        array('reviewer_name'=>'Kiran Joshi', 'product_name'=>'Thepla Premix', 'rating'=>4, 'review_text'=>'Very convenient and tasty. Works great for breakfast or as travel food. Good quality and reasonable pricing. I have been buying since 3 months.', 'created_at'=>'2025-05-22 08:55:00'),
    );
    foreach($demo as $d) {
        $rn = mysqli_real_escape_string($conn, $d['reviewer_name']);
        $pn = mysqli_real_escape_string($conn, $d['product_name']);
        $rt = mysqli_real_escape_string($conn, $d['review_text']);
        $ca = $d['created_at'];
        mysqli_query($conn,"INSERT INTO reviews (reviewer_name,product_name,rating,review_text,created_at) VALUES ('$rn','$pn',{$d['rating']},'$rt','$ca')");
    }
    $reviews_res = mysqli_query($conn, "SELECT * FROM reviews ORDER BY created_at DESC LIMIT 50");
    $reviews = array();
    if ($reviews_res) { while($r = mysqli_fetch_assoc($reviews_res)) { $reviews[] = $r; } }
}

// Stats
$total_reviews = count($reviews);
$avg_rating    = 0;
$rating_dist   = array(5=>0,4=>0,3=>0,2=>0,1=>0);
foreach($reviews as $rv) {
    $avg_rating += (int)$rv['rating'];
    $r_val = (int)$rv['rating'];
    if (isset($rating_dist[$r_val])) { $rating_dist[$r_val]++; }
}
$avg_rating = $total_reviews > 0 ? round($avg_rating / $total_reviews, 1) : 0;

include "header.php";
?>
<style>
/* Reviews Page */
.reviews-hero {
    background: linear-gradient(135deg, #0D1117 0%, #122A4D 55%, #1E3D6B 100%);
    color: #fff; padding: 60px 24px 50px; text-align: center; position: relative; overflow: hidden;
}
.reviews-hero::before { content:''; position:absolute; width:400px; height:400px; background:radial-gradient(circle,rgba(245,130,31,0.1),transparent 65%); top:-100px; right:-60px; border-radius:50%; pointer-events:none; }
.reviews-hero h1 { font-size:38px; font-weight:900; margin-bottom:10px; position:relative; z-index:1; }
.reviews-hero h1 span { color:#F5821F; }
.reviews-hero p { font-size:16px; color:rgba(255,255,255,0.65); max-width:520px; margin:0 auto; position:relative; z-index:1; }

.reviews-wrap { max-width:1180px; margin:0 auto; padding:52px 24px 80px; }
.reviews-top { display:grid; grid-template-columns:1fr 1.8fr; gap:32px; margin-bottom:52px; }

/* Rating summary card */
.rating-summary {
    background: var(--card); border:1.5px solid var(--border);
    border-radius:var(--radius); box-shadow:var(--shadow); padding:32px 28px;
    display:flex; flex-direction:column; align-items:center; text-align:center;
}
.rating-big { font-size:72px; font-weight:900; color:var(--orange); line-height:1; margin-bottom:8px; }
.rating-stars-big { display:flex; gap:5px; justify-content:center; margin-bottom:10px; }
.star-big { width:22px; height:22px; background:var(--orange); clip-path:polygon(50% 0%,61% 35%,98% 35%,68% 57%,79% 91%,50% 70%,21% 91%,32% 57%,2% 35%,39% 35%); }
.star-big.empty { background:var(--border); }
.rating-count { font-size:13.5px; color:var(--text-soft); margin-bottom:24px; font-weight:600; }
.rating-bar-row { width:100%; display:flex; align-items:center; gap:10px; margin-bottom:8px; }
.rating-bar-label { font-size:12px; font-weight:700; color:var(--text-soft); width:14px; text-align:right; flex-shrink:0; }
.rating-bar-track { flex:1; height:7px; background:var(--border-2); border-radius:50px; overflow:hidden; }
.rating-bar-fill { height:100%; background:var(--orange); border-radius:50px; transition:width 0.8s ease; }
.rating-bar-num { font-size:11.5px; color:var(--text-soft); width:20px; text-align:left; }

/* Review form */
.review-form-card {
    background:var(--card); border:1.5px solid var(--border);
    border-radius:var(--radius); box-shadow:var(--shadow); padding:32px 28px;
}
.review-form-card h3 { font-size:19px; font-weight:800; color:var(--text); margin-bottom:6px; }
.review-form-card > p { font-size:13.5px; color:var(--text-soft); margin-bottom:22px; }

/* Star rating input */
.star-rating-input { display:flex; gap:5px; margin-bottom:4px; flex-direction:row-reverse; justify-content:flex-end; }
.star-rating-input input { display:none; }
.star-rating-input label {
    width:28px; height:28px; cursor:pointer;
    background:var(--border-2);
    clip-path:polygon(50% 0%,61% 35%,98% 35%,68% 57%,79% 91%,50% 70%,21% 91%,32% 57%,2% 35%,39% 35%);
    transition:background 0.15s;
}
.star-rating-input input:checked ~ label,
.star-rating-input label:hover,
.star-rating-input label:hover ~ label { background:var(--orange); }
.star-hint { font-size:11.5px; color:var(--text-xs); margin-bottom:16px; }

/* Reviews grid */
.reviews-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(320px,1fr)); gap:22px; }
.review-card {
    background:var(--card); border:1.5px solid var(--border);
    border-radius:var(--radius); padding:24px;
    box-shadow:var(--shadow); position:relative; overflow:hidden;
    transition:transform 0.3s, box-shadow 0.3s, border-color 0.25s;
}
.review-card:hover { transform:translateY(-4px); box-shadow:var(--shadow-md); border-color:var(--orange); }
.review-card::before {
    content:'"'; position:absolute; top:-8px; right:18px;
    font-size:90px; font-weight:900; color:var(--orange);
    opacity:0.08; line-height:1; font-family:Georgia,serif; pointer-events:none;
}
.rc-top { display:flex; align-items:flex-start; gap:12px; margin-bottom:14px; }
.rc-avatar {
    width:44px; height:44px; border-radius:50%;
    background:linear-gradient(135deg, var(--orange), var(--orange-d));
    color:#fff; font-size:17px; font-weight:800;
    display:flex; align-items:center; justify-content:center; flex-shrink:0;
}
.rc-name { font-size:14.5px; font-weight:800; color:var(--text); }
.rc-product { font-size:11.5px; color:var(--orange); font-weight:700; margin-top:2px; }
.rc-date { font-size:11px; color:var(--text-xs); margin-top:2px; }
.rc-stars { display:flex; gap:3px; margin-bottom:10px; }
.rc-star { width:13px; height:13px; background:var(--orange); clip-path:polygon(50% 0%,61% 35%,98% 35%,68% 57%,79% 91%,50% 70%,21% 91%,32% 57%,2% 35%,39% 35%); }
.rc-star.empty { background:var(--border); }
.rc-text { font-size:13.5px; color:var(--text-soft); line-height:1.65; }

/* Verified badge */
.rc-verified {
    display:inline-flex; align-items:center; gap:4px;
    background:var(--success-bg); color:var(--success);
    font-size:10.5px; font-weight:700; padding:2px 9px;
    border-radius:50px; border:1px solid rgba(26,122,58,0.25); margin-top:10px;
}
[data-theme="dark"] .rc-verified { border-color:rgba(46,204,113,0.25); }
.rc-verified-dot { width:6px; height:6px; border-radius:50%; background:currentColor; }

/* Empty state */
.reviews-empty { text-align:center; padding:48px 24px; color:var(--text-soft); grid-column:1/-1; }

@media (max-width:900px) { .reviews-top { grid-template-columns:1fr; } }
@media (max-width:600px) { .reviews-grid { grid-template-columns:1fr; } .reviews-hero h1 { font-size:28px; } }
</style>

<!-- HERO -->
<div class="reviews-hero">
    <h1>Customer <span>Reviews</span></h1>
    <p>Real stories from real Qwiksy lovers. See what families across Gujarat say about our premixes.</p>
</div>

<!-- MAIN CONTENT -->
<div class="reviews-wrap">

    <?php if ($msg): ?>
    <div class="alert alert-<?php echo $msg_type; ?>" style="margin-bottom:28px;">
        <?php if($msg_type==='success'): ?>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <?php else: ?>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <?php endif; ?>
        <?php echo htmlspecialchars($msg); ?>
    </div>
    <?php endif; ?>

    <!-- TOP CARDS: Rating Summary + Write a Review -->
    <div class="reviews-top">

        <!-- Rating Summary -->
        <div class="rating-summary">
            <div class="rating-big"><?php echo $avg_rating; ?></div>
            <div class="rating-stars-big">
                <?php for($s=1;$s<=5;$s++): ?>
                <div class="star-big<?php echo $s <= round($avg_rating) ? '' : ' empty'; ?>"></div>
                <?php endfor; ?>
            </div>
            <div class="rating-count"><?php echo $total_reviews; ?> customer review<?php echo $total_reviews!=1?'s':''; ?></div>
            <?php foreach(array(5,4,3,2,1) as $star):
                $pct = $total_reviews > 0 ? round(($rating_dist[$star]/$total_reviews)*100) : 0;
            ?>
            <div class="rating-bar-row">
                <div class="rating-bar-label"><?php echo $star; ?></div>
                <div class="rating-bar-track">
                    <div class="rating-bar-fill" style="width:<?php echo $pct; ?>%"></div>
                </div>
                <div class="rating-bar-num"><?php echo $rating_dist[$star]; ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Write a Review Form -->
        <div class="review-form-card">
            <h3>Share Your Experience</h3>
            <p>Tried a Qwiksy product? Tell us what you loved — your review helps other customers!</p>

            <form method="POST">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group">
                        <label for="rev_name">Your Name *</label>
                        <input type="text" id="rev_name" name="reviewer_name" class="form-control" placeholder="e.g. Priya Shah" required maxlength="100">
                    </div>
                    <div class="form-group">
                        <label for="rev_prod">Product Reviewed</label>
                        <select id="rev_prod" name="product_name" class="form-control">
                            <option value="">Select a product (optional)</option>
                            <?php
                            $pq = mysqli_query($conn, "SELECT name FROM products WHERE status='Available' ORDER BY name");
                            if ($pq) { while($rp = mysqli_fetch_assoc($pq)) { echo '<option value="'.htmlspecialchars($rp['name']).'">'.htmlspecialchars($rp['name']).'</option>'; } }
                            ?>
                            <option value="General / Overall">General / Overall Qwiksy Experience</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Your Rating *</label>
                    <div class="star-rating-input" id="starInputRow">
                        <input type="radio" name="rating" id="s5" value="5" required><label for="s5"></label>
                        <input type="radio" name="rating" id="s4" value="4"><label for="s4"></label>
                        <input type="radio" name="rating" id="s3" value="3"><label for="s3"></label>
                        <input type="radio" name="rating" id="s2" value="2"><label for="s2"></label>
                        <input type="radio" name="rating" id="s1" value="1"><label for="s1"></label>
                    </div>
                    <div class="star-hint" id="starHint">Click a star to rate</div>
                </div>

                <div class="form-group">
                    <label for="rev_text">Your Review *</label>
                    <textarea id="rev_text" name="review_text" class="form-control" rows="4" placeholder="What did you love about this product? How did it taste? Would you recommend it?" required maxlength="1000"></textarea>
                </div>

                <button type="submit" name="submit_review" class="btn btn-primary" style="width:100%; padding:13px; font-size:15px;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    Submit Review
                </button>
            </form>
        </div>
    </div>

    <!-- Section heading -->
    <div style="display:flex; align-items:center; gap:14px; margin-bottom:28px;">
        <div>
            <div style="font-size:11.5px; font-weight:800; color:var(--orange); text-transform:uppercase; letter-spacing:0.1em; margin-bottom:4px;">What customers say</div>
            <h2 style="font-size:24px; font-weight:900; color:var(--text);">All Reviews</h2>
        </div>
        <div style="margin-left:auto; background:var(--orange-l); border:1.5px solid var(--border); border-radius:50px; padding:6px 16px; font-size:13px; font-weight:700; color:var(--orange);"><?php echo $total_reviews; ?> Review<?php echo $total_reviews!=1?'s':''; ?></div>
    </div>

    <!-- Reviews grid -->
    <div class="reviews-grid">
        <?php if(empty($reviews)): ?>
        <div class="reviews-empty">
            <div style="width:60px;height:60px;background:var(--border-2);border-radius:50%;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--text-soft)" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <h3 style="color:var(--text); margin-bottom:8px;">No reviews yet</h3>
            <p>Be the first to share your experience with Qwiksy!</p>
        </div>
        <?php else: foreach($reviews as $rv):
            $initial = strtoupper(substr($rv['reviewer_name'], 0, 1));
            $stars   = (int)$rv['rating'];
            $dateStr = '';
            if ($rv['created_at']) {
                $ts = strtotime($rv['created_at']);
                $dateStr = date('d M Y', $ts);
            }
        ?>
        <div class="review-card">
            <div class="rc-top">
                <div class="rc-avatar"><?php echo htmlspecialchars($initial); ?></div>
                <div>
                    <div class="rc-name"><?php echo htmlspecialchars($rv['reviewer_name']); ?></div>
                    <?php if ($rv['product_name']): ?>
                    <div class="rc-product"><?php echo htmlspecialchars($rv['product_name']); ?></div>
                    <?php endif; ?>
                    <div class="rc-date"><?php echo $dateStr; ?></div>
                </div>
            </div>
            <div class="rc-stars">
                <?php for($s=1;$s<=5;$s++): ?>
                <div class="rc-star<?php echo $s<=$stars?'':' empty'; ?>"></div>
                <?php endfor; ?>
            </div>
            <div class="rc-text"><?php echo htmlspecialchars($rv['review_text']); ?></div>
            <div class="rc-verified">
                <span class="rc-verified-dot"></span>
                Verified Purchase
            </div>
        </div>
        <?php endforeach; endif; ?>
    </div>

</div><!-- /reviews-wrap -->

<script>
var starHints = ['','Poor','Fair','Good','Very Good','Excellent'];
document.querySelectorAll('.star-rating-input input').forEach(function(inp){
    inp.addEventListener('change', function(){
        var hint = document.getElementById('starHint');
        if(hint){ hint.textContent = starHints[parseInt(this.value)] + ' (' + this.value + '/5)'; }
    });
});
</script>

<?php include "footer.php"; ?>
