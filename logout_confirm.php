<?php
include_once "config.php";
if (auth_check_user($conn) || auth_check_admin($conn)) {
    header("Location: logout.php");
    exit();
}

$pageTitle = 'Logged Out';
include "header.php";
?>

<style>
/* Logout Confirm Page */
.logout-page-wrap {
    min-height: calc(100vh - 280px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 48px 16px;
    background: var(--bg);
}

.logout-card {
    width: 100%;
    max-width: 440px;
    background: var(--card);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    border: 1.5px solid var(--border);
    overflow: hidden;
    text-align: center;
}

.logout-card-accent {
    height: 5px;
    background: linear-gradient(90deg, #D96A0F, #F5821F, #D96A0F);
}

.logout-body { padding: 44px 32px 36px; }

.logout-icon-ring {
    width: 88px; height: 88px;
    border-radius: 50%;
    background: var(--success-bg);
    border: 3px solid var(--success);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 22px;
    color: var(--success);
    animation: popIn 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
}
@keyframes popIn {
    from { transform: scale(0.4); opacity: 0; }
    to   { transform: scale(1);   opacity: 1; }
}

/* Checkmark animation */
.logout-checkmark {
    stroke-dasharray: 50;
    stroke-dashoffset: 50;
    animation: drawCheck 0.6s 0.3s ease forwards;
}
@keyframes drawCheck {
    to { stroke-dashoffset: 0; }
}

.logout-body h2 {
    font-size: 24px;
    font-weight: 800;
    color: var(--text);
    margin-bottom: 10px;
}
.logout-body p {
    font-size: 14.5px;
    color: var(--text-soft);
    line-height: 1.65;
    margin-bottom: 28px;
}

.logout-brand-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--orange-l);
    color: var(--orange-d);
    border: 1px solid var(--border);
    border-radius: 50px;
    padding: 5px 14px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 28px;
}

.logout-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
}
.logout-actions .btn {
    min-width: 140px;
}

.logout-footer-note {
    margin-top: 28px;
    font-size: 12px;
    color: var(--text-xs);
    padding-top: 18px;
    border-top: 1.5px dashed var(--border);
}
</style>

<main class="main-content">
<div class="logout-page-wrap">
  <div class="logout-card">

    <div class="logout-card-accent"></div>

    <div class="logout-body">

      <!-- Animated checkmark ring -->
      <div class="logout-icon-ring">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.2"
             stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12" class="logout-checkmark"/>
        </svg>
      </div>

      <h2>You've Been Logged Out</h2>
      <p>
        Your session has ended successfully.<br>
        Thank you for shopping with Qwiksy!<br>
        We hope to see you again soon.
      </p>

      <div class="logout-brand-tag">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M12 2L3 7l9 5 9-5-9-5z"/>
          <path d="M3 17l9 5 9-5"/>
          <path d="M3 12l9 5 9-5"/>
        </svg>
        Swad jo Dill mein rahe
      </div>

      <div class="logout-actions">
        <a href="index.php" class="btn btn-primary">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
            <polyline points="9 22 9 12 15 12 15 22"/>
          </svg>
          Go to Home
        </a>
        <a href="login.php" class="btn btn-outline">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
            <polyline points="10 17 15 12 10 7"/>
            <line x1="15" y1="12" x2="3" y2="12"/>
          </svg>
          Sign In Again
        </a>
      </div>

      <div class="logout-footer-note">
        Cart items are stored locally on your device and will be available when you log back in.
      </div>

    </div><!-- /logout-body -->
  </div><!-- /logout-card -->
</div><!-- /logout-page-wrap -->
</main>

<script>
/* Clear the localStorage cart on logout */
localStorage.removeItem('qwiksy_cart');
/* Update badge to zero */
if (typeof updateCartBadge === 'function') updateCartBadge();
</script>

<?php include "footer.php"; ?>
