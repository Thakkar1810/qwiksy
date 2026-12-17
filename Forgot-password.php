<?php
include_once "config.php"; // includes auth.php

$message     = '';
$messageType = '';
$resetLink   = '';
$submitted   = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $submitted = true;

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message     = 'Please enter a valid email address.';
        $messageType = 'error';
    } else {
        $esc_email = mysqli_real_escape_string($conn, $email);
        $res = mysqli_query($conn, "SELECT id, fullname FROM users WHERE email = '$esc_email' LIMIT 1");
        $user = $res ? mysqli_fetch_assoc($res) : null;

        if ($user) {
            $token     = md5($user['id'] . $email . date('Ymd') . 'Qwiksysecret');
            $resetLink = 'reset-password.php?token=' . $token . '&uid=' . $user['id'];
            $message   = 'Account verified for <strong>' . htmlspecialchars($user['fullname']) . '</strong>! Click the button below to reset your password instantly.';
            $messageType = 'success';
        } else {
            /* Security: generic message if email not found */
            $message     = 'If this email is registered with Qwiksy, password reset instructions have been generated. Please check your email or try again.';
            $messageType = 'info';
        }
    }
}

$pageTitle = 'Forgot Password';
include "header.php";
?>

<style>
/* Forgot Password Page */
.forgot-page-wrap {
    min-height: calc(100vh - 280px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 48px 16px;
    background: var(--bg);
}

.forgot-card {
    width: 100%;
    max-width: 440px;
    background: var(--card);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    border: 1.5px solid var(--border);
    overflow: hidden;
}

.forgot-card-accent {
    height: 5px;
    background: linear-gradient(90deg, var(--orange), var(--orange-2), var(--orange));
    background-size: 200% 100%;
    animation: accentMove 3s linear infinite;
}
@keyframes accentMove {
    0%   { background-position: 0% 0; }
    100% { background-position: 200% 0; }
}

.forgot-header {
    text-align: center;
    padding: 32px 28px 4px;
}

.forgot-icon-ring {
    width: 72px; height: 72px;
    border-radius: 50%;
    background: var(--orange-l);
    border: 2.5px dashed var(--orange);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
    color: var(--orange);
}

.forgot-header h2 {
    font-size: 21px;
    font-weight: 800;
    color: var(--text);
    margin-bottom: 8px;
}
.forgot-header p {
    font-size: 13.5px;
    color: var(--text-soft);
    line-height: 1.6;
}

.forgot-form-wrap { padding: 24px 28px 32px; }

/* Reset link box */
.reset-link-box {
    background: var(--cream-2);
    border: 1.5px dashed var(--border);
    border-radius: var(--radius-sm);
    padding: 14px 16px;
    margin-top: 14px;
}
.reset-link-box .rlb-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--text-soft);
    margin-bottom: 8px;
}
.reset-link-box a {
    font-size: 12.5px;
    color: var(--orange);
    word-break: break-all;
    font-weight: 600;
    text-decoration: underline;
}

.demo-notice {
    background: var(--warn-bg);
    border: 1.5px solid var(--warn);
    border-radius: var(--radius-sm);
    padding: 10px 14px;
    margin-top: 12px;
    font-size: 12px;
    color: var(--warn);
    display: flex;
    align-items: flex-start;
    gap: 7px;
    line-height: 1.5;
}

.forgot-back-row {
    text-align: center;
    margin-top: 20px;
    font-size: 13.5px;
    color: var(--text-soft);
    padding-top: 18px;
    border-top: 1.5px dashed var(--border);
}
.forgot-back-row a { color: var(--orange); font-weight: 700; }
.forgot-back-row a:hover { text-decoration: underline; }
</style>

<main class="main-content">
<div class="forgot-page-wrap">
  <div class="forgot-card">

    <div class="forgot-card-accent"></div>

    <div class="forgot-header">
      <div class="forgot-icon-ring">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
          <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
      </div>
      <h2>Forgot Your Password?</h2>
      <p>Enter your registered email address and we'll help you get back in.</p>
    </div>

    <div class="forgot-form-wrap">

      <?php if ($message !== '' && $messageType === 'error'): ?>
      <div class="alert alert-error">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"/>
          <line x1="12" y1="8" x2="12" y2="12"/>
          <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <?php echo htmlspecialchars($message); ?>
      </div>
      <?php endif; ?>

      <?php if ($message !== '' && $messageType === 'success'): ?>
      <div class="alert alert-success">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
        <?php echo $message; ?>
      </div>

      <div style="margin: 20px 0 10px;">
        <a href="<?php echo htmlspecialchars($resetLink); ?>" class="btn btn-primary btn-block" style="padding:14px; font-size:15px; font-weight:800;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>
          </svg>
          Reset Your Password Now
        </a>
      </div>

      <div class="reset-link-box">
        <div class="rlb-label">Direct Reset URL</div>
        <a href="<?php echo htmlspecialchars($resetLink); ?>"><?php echo htmlspecialchars($resetLink); ?></a>
      </div>
      <?php endif; ?>

      <?php if ($message !== '' && $messageType === 'info'): ?>
      <div class="alert alert-info">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"/>
          <line x1="12" y1="8" x2="12" y2="12"/>
          <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <?php echo htmlspecialchars($message); ?>
      </div>
      <?php endif; ?>

      <?php if (!$submitted || $messageType === 'error'): ?>
      <form method="POST" action="Forgot-password.php" novalidate>
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" class="form-control"
                 placeholder="Enter your registered email"
                 value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                 required autofocus>
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="margin-top:4px;">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="22" y1="2" x2="11" y2="13"/>
            <polygon points="22 2 15 22 11 13 2 9 22 2"/>
          </svg>
          Send Reset Instructions
        </button>
      </form>
      <?php elseif ($messageType !== 'error'): ?>
      <div style="margin-top:16px;">
        <a href="Forgot-password.php" class="btn btn-outline btn-block">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/>
          </svg>
          Try a different email
        </a>
      </div>
      <?php endif; ?>

      <div class="forgot-back-row">
        Remembered it?&nbsp;<a href="login.php">Back to Login</a>
        &nbsp;&bull;&nbsp; New here?&nbsp;<a href="signup.php">Create Account</a>
      </div>

    </div><!-- /forgot-form-wrap -->
  </div><!-- /forgot-card -->
</div><!-- /forgot-page-wrap -->
</main>

<?php include "footer.php"; ?>
