<?php
include_once 'config.php';
$adminAuth = auth_guard_admin($conn);
$adminName = $adminAuth['username'];

$msg = '';
$msg_type = 'success';

// Delete feedback message
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id=$delId");
    header("Location: Admin_Feedback.php?msg=deleted");
    exit();
}

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $msg = 'Feedback message deleted.';
    $msg_type = 'warn';
}

$feedbackQ = mysqli_query($conn, "SELECT *, DATE_FORMAT(created_at, '%d %b %Y %H:%i') AS msg_date FROM contact_messages ORDER BY created_at DESC");
$totalCount = mysqli_num_rows($feedbackQ);

$pageTitle = 'Feedback';
include "admin_header.php";
?>

<style>
.fb-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; }
.fb-card {
    background: var(--card); border: 1.5px solid var(--border);
    border-radius: var(--radius); padding: 22px; box-shadow: var(--shadow);
    display: flex; flex-direction: column; justify-content: space-between;
    transition: transform var(--tr), border-color var(--tr);
}
.fb-card:hover { transform: translateY(-2px); border-color: rgba(245,130,31,0.4); }
.fb-head { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
.fb-author { font-size: 15px; font-weight: 800; color: var(--text); }
.fb-email  { font-size: 12px; color: var(--orange); font-weight: 600; text-decoration: none; }
.fb-date   { font-size: 11px; color: var(--text-soft); }
.fb-topic  { display: inline-block; font-size: 10.5px; font-weight: 800; background: var(--orange-l); color: var(--orange); padding: 2px 10px; border-radius: 50px; border: 1px solid rgba(245,130,31,0.3); margin-bottom: 10px; }
.fb-body   { font-size: 13px; color: var(--text-soft); line-height: 1.6; margin-bottom: 18px; background: var(--bg); padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border); }
.fb-foot   { display: flex; justify-content: space-between; align-items: center; }
</style>

<div class="adm-header">
    <div class="adm-header-title">
        <h1>Customer Feedback Inbox</h1>
        <p>Review customer inquiries, bulk order requests, complaints, and general feedback.</p>
    </div>
</div>

<?php if ($msg): ?>
<div style="padding:14px 20px; border-radius:var(--radius-sm); margin-bottom:24px; font-weight:700; font-size:13.5px; background:var(--warn-bg); color:var(--warn); border:1.5px solid rgba(245,158,11,0.3);">
    <?php echo htmlspecialchars($msg); ?>
</div>
<?php endif; ?>

<!-- FEEDBACK CARDS -->
<div class="adm-card">
    <div class="adm-card-head">
        <h3>Inbox Messages (<?php echo $totalCount; ?>)</h3>
        <input type="text" id="fbSearch" placeholder="Search feedback..." onkeyup="filterFeedback()" class="adm-input" style="width:220px;">
    </div>
    <div class="adm-card-body">
        <?php if ($totalCount === 0): ?>
        <div style="text-align:center; padding:50px 20px; color:var(--text-soft);">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 12px; color:var(--orange);"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            <h3>No feedback messages yet</h3>
            <p style="font-size:13px; margin-top:4px;">Messages submitted via the contact form will appear here.</p>
        </div>
        <?php else: ?>
        <div class="fb-grid" id="fbContainer">
            <?php while ($fb = mysqli_fetch_assoc($feedbackQ)):
                $topic = $fb['subject'] ? $fb['subject'] : 'General Enquiry';
            ?>
            <div class="fb-card">
                <div>
                    <div class="fb-head">
                        <div>
                            <div class="fb-author"><?php echo htmlspecialchars($fb['name']); ?></div>
                            <a href="mailto:<?php echo htmlspecialchars($fb['email']); ?>" class="fb-email"><?php echo htmlspecialchars($fb['email']); ?></a>
                        </div>
                        <div class="fb-date"><?php echo $fb['msg_date']; ?></div>
                    </div>
                    <span class="fb-topic"><?php echo htmlspecialchars($topic); ?></span>
                    <div class="fb-body">
                        <?php echo nl2br(htmlspecialchars($fb['message'])); ?>
                    </div>
                </div>
                <div class="fb-foot">
                    <a href="mailto:<?php echo htmlspecialchars($fb['email']); ?>?subject=RE: <?php echo urlencode($topic); ?>" class="adm-btn adm-btn-primary adm-btn-sm">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        Reply via Email
                    </a>
                    <a href="Admin_Feedback.php?delete=<?php echo $fb['id']; ?>" onclick="return confirm('Delete this feedback message?');" class="adm-btn adm-btn-danger adm-btn-sm">
                        Delete
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function filterFeedback() {
    var val = document.getElementById('fbSearch').value.toLowerCase();
    var cards = document.querySelectorAll('.fb-card');
    cards.forEach(function(card){
        var text = card.textContent.toLowerCase();
        card.style.display = text.indexOf(val) !== -1 ? '' : 'none';
    });
}
</script>

<?php include "admin_footer.php"; ?>
