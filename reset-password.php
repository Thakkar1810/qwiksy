<?php
include_once "config.php";

$message     = '';
$messageType = '';
$validToken  = false;
$user        = null;

$uid   = isset($_GET['uid'])   ? (int)$_GET['uid']   : 0;
$token = isset($_GET['token']) ? trim($_GET['token']) : '';

if ($uid > 0 && !empty($token)) {
    $res = mysqli_query($conn, "SELECT id, fullname, email FROM users WHERE id = $uid LIMIT 1");
    if ($res && mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_assoc($res);
        // Verify token (today's or yesterday's date window)
        $todayToken = md5($user['id'] . $user['email'] . date('Ymd') . 'Qwiksysecret');
        $yestToken  = md5($user['id'] . $user['email'] . date('Ymd', strtotime('-1 day')) . 'Qwiksysecret');
        
        if ($token === $todayToken || $token === $yestToken) {
            $validToken = true;
        } else {
            $message     = 'This password reset link has expired or is invalid. Please request a new one.';
            $messageType = 'error';
        }
    } else {
        $message     = 'User account not found.';
        $messageType = 'error';
    }
} else {
    $message     = 'Invalid password reset request link.';
    $messageType = 'error';
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validToken && $user) {
    $newPass  = isset($_POST['new_password'])  ? $_POST['new_password']  : '';
    $confPass = isset($_POST['conf_password']) ? $_POST['conf_password'] : '';

    if (empty($newPass) || empty($confPass)) {
        $message     = 'Please enter and confirm your new password.';
        $messageType = 'error';
    } elseif (strlen($newPass) < 8 || !preg_match('/[A-Z]/', $newPass) || !preg_match('/[a-z]/', $newPass) || !preg_match('/[0-9]/', $newPass) || !preg_match('/[\W_]/', $newPass)) {
        $message     = 'Password must be 8+ characters and contain uppercase, lowercase, number and special character.';
        $messageType = 'error';
    } elseif ($newPass !== $confPass) {
        $message     = 'Passwords do not match. Please re-enter.';
        $messageType = 'error';
    } else {
        $pSafe = esc($conn, $newPass);
        mysqli_query($conn, "UPDATE users SET password='$pSafe' WHERE id={$user['id']}");
        $message     = 'Your password has been successfully updated! You can now log in with your new password.';
        $messageType = 'success';
    }
}

$pageTitle = 'Reset Password';
include "header.php";
?>

<style>
.reset-page-wrap {
    min-height: calc(100vh - 280px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 48px 16px;
    background: var(--bg);
}

.reset-card {
    width: 100%;
    max-width: 440px;
    background: var(--card);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    border: 1.5px solid var(--border);
    overflow: hidden;
}

.reset-card-accent {
    height: 5px;
    background: linear-gradient(90deg, var(--orange), var(--orange-2), var(--orange));
    background-size: 200% 100%;
    animation: accentMove 3s linear infinite;
}

.reset-header {
    text-align: center;
    padding: 32px 28px 4px;
}

.reset-icon-ring {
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

.reset-header h2 {
    font-size: 21px;
    font-weight: 800;
    color: var(--text);
    margin-bottom: 8px;
}
.reset-header p {
    font-size: 13.5px;
    color: var(--text-soft);
    line-height: 1.6;
}

.reset-form-wrap { padding: 24px 28px 32px; }

/* Password strength bar */
.pw-strength-bar { height: 6px; background: var(--border); border-radius: 3px; margin: 8px 0 4px; overflow: hidden; }
.pw-strength-fill { height: 100%; border-radius: 3px; transition: width 0.3s, background 0.3s; width: 0; }
.pw-rules-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4px 12px; margin-top: 6px; }
.pw-rule-item { font-size: 11.5px; color: var(--text-xs); display: flex; align-items: center; gap: 5px; }
.pw-rule-item .rule-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--border); transition: background 0.2s; flex-shrink: 0; }
.pw-rule-item.ok { color: var(--success); }
.pw-rule-item.ok .rule-dot { background: var(--success); }
</style>

<main class="main-content">
<div class="reset-page-wrap">
  <div class="reset-card">
    <div class="reset-card-accent"></div>

    <div class="reset-header">
      <div class="reset-icon-ring">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>
        </svg>
      </div>
      <h2>Create New Password</h2>
      <?php if ($user): ?>
      <p>Set a strong password for account <strong><?php echo htmlspecialchars($user['email']); ?></strong></p>
      <?php else: ?>
      <p>Reset your account password.</p>
      <?php endif; ?>
    </div>

    <div class="reset-form-wrap">

      <?php if ($message !== '' && $messageType === 'error'): ?>
      <div class="alert alert-error" style="margin-bottom: 20px;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"/>
          <line x1="12" y1="8" x2="12" y2="12"/>
          <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <?php echo htmlspecialchars($message); ?>
      </div>
      <?php endif; ?>

      <?php if ($messageType === 'success'): ?>
      <div class="alert alert-success" style="margin-bottom: 24px; text-align:center;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin: 0 auto 8px; display:block;">
          <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
        <strong>Success!</strong><br>
        <?php echo htmlspecialchars($message); ?>
      </div>

      <a href="login.php" class="btn btn-primary btn-block">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>
        </svg>
        Proceed to Login
      </a>
      <?php elseif ($validToken && $user): ?>

      <form method="POST" novalidate>
        <div class="form-group">
          <label for="new_password">New Password</label>
          <input type="password" id="new_password" name="new_password" class="form-control"
                 placeholder="Enter new password" oninput="checkPwReset(this.value)" required autofocus>
          <div class="pw-strength-bar"><div class="pw-strength-fill" id="pwFill"></div></div>
          <div class="pw-rules-grid">
            <div class="pw-rule-item" id="r-len"><div class="rule-dot"></div>8+ characters</div>
            <div class="pw-rule-item" id="r-upper"><div class="rule-dot"></div>1 Uppercase</div>
            <div class="pw-rule-item" id="r-lower"><div class="rule-dot"></div>1 Lowercase</div>
            <div class="pw-rule-item" id="r-num"><div class="rule-dot"></div>1 Number</div>
            <div class="pw-rule-item" id="r-spec" style="grid-column:1/-1;"><div class="rule-dot"></div>1 Special Character (@$!%*?&amp;...)</div>
          </div>
        </div>

        <div class="form-group" style="margin-top: 18px;">
          <label for="conf_password">Confirm New Password</label>
          <input type="password" id="conf_password" name="conf_password" class="form-control"
                 placeholder="Re-enter new password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="margin-top: 12px;">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          Update &amp; Save Password
        </button>
      </form>

      <?php else: ?>
      <div style="text-align: center; margin-top: 10px;">
        <a href="Forgot-password.php" class="btn btn-primary btn-block">Request New Reset Link</a>
      </div>
      <?php endif; ?>

      <div style="text-align:center; margin-top:24px; font-size:13.5px; color:var(--text-soft); padding-top:18px; border-top:1.5px dashed var(--border);">
        Remembered your password? <a href="login.php" style="color:var(--orange); font-weight:700;">Back to Login</a>
      </div>

    </div>
  </div>
</div>
</main>

<script>
function checkPwReset(pw) {
    var rules = [
        { id: 'r-len',   ok: pw.length >= 8 },
        { id: 'r-upper', ok: /[A-Z]/.test(pw) },
        { id: 'r-lower', ok: /[a-z]/.test(pw) },
        { id: 'r-num',   ok: /[0-9]/.test(pw) },
        { id: 'r-spec',  ok: /[\W_]/.test(pw) }
    ];
    var score = 0;
    rules.forEach(function(r){
        var el = document.getElementById(r.id);
        if(el){ el.classList.toggle('ok', r.ok && pw.length > 0); }
        if(r.ok) score++;
    });
    var fill = document.getElementById('pwFill');
    if(!fill) return;
    var pct = (score/5)*100;
    var colors = ['','#E74C3C','#F5821F','#F59E0B','#2ECC71','#16A34A'];
    fill.style.width = pct + '%';
    fill.style.background = colors[score] || '#E74C3C';
}
</script>

<?php include "footer.php"; ?>
