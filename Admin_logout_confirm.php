<?php
include_once "config.php";

/* Force-clear any lingering admin session (belt-and-suspenders) */
mysqli_query($conn, "DELETE FROM auth_sessions WHERE role='admin'");
setcookie('qwiksy_tok_admin', '', time() - 86400, '/', '', false, true);
unset($_COOKIE['qwiksy_tok_admin']);

$pageTitle = 'Admin Logged Out';
include "header.php";
?>

<style>
/* Admin Logout Confirm Page */
.logout-page-wrap {
    min-height: calc(100vh - 280px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 16px;
    background: var(--bg);
}

.logout-card {
    width: 100%;
    max-width: 460px;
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
    margin-bottom: 24px;
}

.logout-brand-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--orange-l);
    color: var(--orange-d);
    border: 1px solid rgba(245,130,31,0.3);
    border-radius: 50px;
    padding: 5px 16px;
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 28px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

.logout-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
}
.logout-actions .btn {
    flex: 1;
    min-width: 140px;
}
</style>

<main class="main-content">
<div class="logout-page-wrap">
  <div class="logout-card">
    <div class="logout-card-accent"></div>
    <div class="logout-body">

      <div class="logout-icon-ring">
        <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path class="logout-checkmark" d="M20 6L9 17l-5-5"/>
        </svg>
      </div>

      <div class="logout-brand-tag">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Admin Session Terminated
      </div>

      <h2>Logged Out Successfully</h2>
      <p>Your administrator session has been safely closed. Thank you for keeping Qwiksy system secure.</p>

      <div class="logout-actions">
        <a href="login.php" class="btn btn-primary">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
          Admin Login
        </a>
        <a href="index.php" class="btn btn-ghost">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
          Store Home
        </a>
      </div>

    </div>
  </div>
</div>
</main>

<?php include "footer.php"; ?>
