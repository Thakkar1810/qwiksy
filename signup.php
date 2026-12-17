<?php
include_once "config.php"; // includes auth.php

// Redirect if already logged in
if (auth_check_user($conn)) { header("Location: index.php"); exit(); }

$error   = '';
$success = '';
$vals    = array('fullname' => '', 'email' => '', 'phone' => '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $email    = isset($_POST['email'])    ? trim($_POST['email'])    : '';
    $phone    = isset($_POST['phone'])    ? trim($_POST['phone'])    : '';
    $pass     = isset($_POST['password']) ? $_POST['password']       : '';
    $cpass    = isset($_POST['cpassword'])? $_POST['cpassword']      : '';

    $vals = array('fullname' => $fullname, 'email' => $email, 'phone' => $phone);

    // Validation
    if ($fullname === '' || $email === '' || $pass === '' || $cpass === '') {
        $error = 'All required fields must be filled in.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($pass) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif (!preg_match('/[A-Z]/', $pass)) {
        $error = 'Password must contain at least one uppercase letter.';
    } elseif (!preg_match('/[a-z]/', $pass)) {
        $error = 'Password must contain at least one lowercase letter.';
    } elseif (!preg_match('/[0-9]/', $pass)) {
        $error = 'Password must contain at least one number.';
    } elseif (!preg_match('/[\W_]/', $pass)) {
        $error = 'Password must contain at least one special character (!@#$ etc).';
    } elseif ($pass !== $cpass) {
        $error = 'Passwords do not match.';
    } else {
        /* Check unique email */
        $esc_email = mysqli_real_escape_string($conn, $email);
        $chk = mysqli_query($conn, "SELECT id FROM users WHERE email = '$esc_email' LIMIT 1");
        if ($chk && mysqli_num_rows($chk) > 0) {
            $error = 'This email is already registered. Please login or use a different email.';
        } else {
            /* Insert user */
            $esc_fullname = mysqli_real_escape_string($conn, $fullname);
            $esc_phone    = mysqli_real_escape_string($conn, $phone);
            $esc_pass     = mysqli_real_escape_string($conn, $pass);

            $ins = mysqli_query($conn,
                "INSERT INTO users (fullname, email, phone, password)
                 VALUES ('$esc_fullname', '$esc_email', '$esc_phone', '$esc_pass')"
            );
            if ($ins) {
                /* Auto-login the newly registered user */
                $new_id = mysqli_insert_id($conn);
                auth_login_user($conn, $new_id, $fullname);
                header("Location: index.php");
                exit();
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

$pageTitle = 'Sign Up';
include "header.php";
?>

<style>
/* Signup Page */
.signup-page-wrap {
    min-height: calc(100vh - 280px);
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding: 48px 16px;
    background: var(--bg);
}

.signup-card {
    width: 100%;
    max-width: 500px;
    background: var(--card);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    border: 1.5px solid var(--border);
    overflow: hidden;
}

.signup-card-accent {
    height: 5px;
    background: linear-gradient(90deg, var(--orange), var(--orange-2), var(--orange));
    background-size: 200% 100%;
    animation: accentMove 3s linear infinite;
}
@keyframes accentMove {
    0%   { background-position: 0% 0; }
    100% { background-position: 200% 0; }
}

.signup-brand {
    text-align: center;
    padding: 28px 28px 0;
}
.signup-brand .brand-logo-ring {
    width: 56px; height: 56px;
    border-radius: 50%;
    border: 2.5px dashed var(--orange);
    padding: 3px;
    margin: 0 auto 12px;
    display: flex; align-items: center; justify-content: center;
}
.signup-brand .brand-logo-ring img {
    width: 100%; height: 100%;
    border-radius: 50%; object-fit: cover;
}
.signup-brand h2 { font-size: 20px; font-weight: 800; color: var(--text); margin-bottom: 4px; }
.signup-brand p  { font-size: 13px; color: var(--text-soft); }

.signup-form-wrap { padding: 22px 28px 30px; }

.signup-panel-title {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 1.5px dashed var(--border);
    display: flex;
    align-items: center;
    gap: 8px;
}
.signup-panel-title svg { color: var(--orange); }

/* Two column row */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
@media (max-width: 480px) { .form-row { grid-template-columns: 1fr; } }

/* Password toggle */
.pw-wrap { position: relative; }
.pw-wrap .form-control { padding-right: 44px; }
.pw-toggle {
    position: absolute; right: 12px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none; padding: 4px;
    cursor: pointer; color: var(--text-soft);
    display: flex; align-items: center;
    transition: color var(--tr);
}
.pw-toggle:hover { color: var(--orange); }

/* Strength meter */
.strength-bar-wrap {
    margin-top: 8px;
}
.strength-track {
    height: 5px;
    background: var(--border-2);
    border-radius: 3px;
    overflow: hidden;
    margin-bottom: 5px;
}
.strength-fill {
    height: 100%;
    border-radius: 3px;
    width: 0%;
    transition: width 0.35s ease, background 0.35s ease;
}
.strength-label {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--text-soft);
    text-align: right;
}

/* Rules checklist */
.pw-rules {
    margin-top: 10px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 5px 12px;
}
.pw-rule {
    font-size: 12px;
    color: var(--text-soft);
    display: flex;
    align-items: center;
    gap: 6px;
    transition: color 0.2s;
}
.pw-rule.ok { color: var(--success); }
.rule-dot {
    width: 10px; height: 10px;
    border-radius: 50%;
    border: 1.5px solid var(--border);
    flex-shrink: 0;
    transition: all 0.2s;
    display: flex; align-items: center; justify-content: center;
}
.pw-rule.ok .rule-dot {
    background: var(--success);
    border-color: var(--success);
}
/* Checkmark inside dot */
.pw-rule.ok .rule-dot::after {
    content: '';
    display: block;
    width: 4px; height: 2.5px;
    border-left: 1.5px solid #fff;
    border-bottom: 1.5px solid #fff;
    transform: rotate(-45deg) translateY(-1px);
}

/* Login link row */
.signup-login-row {
    text-align: center;
    margin-top: 20px;
    font-size: 13.5px;
    color: var(--text-soft);
    padding-top: 18px;
    border-top: 1.5px dashed var(--border);
}
.signup-login-row a { color: var(--orange); font-weight: 700; }
.signup-login-row a:hover { text-decoration: underline; }

.secure-note {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    font-size: 11.5px;
    color: var(--text-xs);
    margin-top: 14px;
}
.secure-note svg { color: var(--success); }
</style>

<main class="main-content">
<div class="signup-page-wrap">
  <div class="signup-card">

    <div class="signup-card-accent"></div>

    <!-- Brand -->
    <div class="signup-brand">
      <div class="brand-logo-ring">
        <img src="logo.jpg" alt="Qwiksy">
      </div>
      <h2>Create Your Account</h2>
      <p>Join thousands of Gujarati food lovers</p>
    </div>

    <div class="signup-form-wrap">

      <?php if ($error !== ''): ?>
      <div class="alert alert-error">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"/>
          <line x1="12" y1="8" x2="12" y2="12"/>
          <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <?php echo htmlspecialchars($error); ?>
      </div>
      <?php endif; ?>

      <?php if ($success !== ''): ?>
      <div class="alert alert-success">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
        <?php echo htmlspecialchars($success); ?>
        &nbsp;<a href="login.php" style="color:var(--success); font-weight:700; text-decoration:underline;">Login now</a>
      </div>
      <?php endif; ?>

      <div class="signup-panel-title">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
        </svg>
        Personal Details
      </div>

      <form method="POST" action="signup.php" novalidate id="signupForm">

        <div class="form-group">
          <label for="fullname">Full Name <span style="color:var(--error)">*</span></label>
          <input type="text" id="fullname" name="fullname" class="form-control"
                 placeholder="Your full name"
                 value="<?php echo htmlspecialchars($vals['fullname']); ?>" required>
        </div>

        <div class="form-row">
          <div class="form-group" style="margin-bottom:0;">
            <label for="email">Email Address <span style="color:var(--error)">*</span></label>
            <input type="email" id="email" name="email" class="form-control"
                   placeholder="you@example.com"
                   value="<?php echo htmlspecialchars($vals['email']); ?>" required>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label for="phone">Phone (optional)</label>
            <input type="tel" id="phone" name="phone" class="form-control"
                   placeholder="+91 98XXX XXXXX"
                   value="<?php echo htmlspecialchars($vals['phone']); ?>">
          </div>
        </div>

        <div class="form-group" style="margin-top:18px;">
          <label for="password">Password <span style="color:var(--error)">*</span></label>
          <div class="pw-wrap">
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="Create a strong password"
                   oninput="checkStrength(this.value)" required>
            <button type="button" class="pw-toggle" onclick="togglePw('password', this)">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </button>
          </div>

          <!-- Strength meter -->
          <div class="strength-bar-wrap" id="strengthWrap" style="display:none;">
            <div class="strength-track">
              <div class="strength-fill" id="strengthFill"></div>
            </div>
            <div class="strength-label" id="strengthLabel"></div>
          </div>

          <!-- Rules checklist -->
          <div class="pw-rules" id="pwRules" style="display:none;">
            <div class="pw-rule" id="rule-len">
              <span class="rule-dot"></span>Min 8 chars
            </div>
            <div class="pw-rule" id="rule-upper">
              <span class="rule-dot"></span>Uppercase letter
            </div>
            <div class="pw-rule" id="rule-lower">
              <span class="rule-dot"></span>Lowercase letter
            </div>
            <div class="pw-rule" id="rule-num">
              <span class="rule-dot"></span>Number (0-9)
            </div>
            <div class="pw-rule" id="rule-special">
              <span class="rule-dot"></span>Special char
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="cpassword">Confirm Password <span style="color:var(--error)">*</span></label>
          <div class="pw-wrap">
            <input type="password" id="cpassword" name="cpassword" class="form-control"
                   placeholder="Re-enter password"
                   oninput="checkMatch()" required>
            <button type="button" class="pw-toggle" onclick="togglePw('cpassword', this)">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </button>
          </div>
          <div id="matchMsg" style="font-size:12px; margin-top:5px; display:none;"></div>
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="margin-top:6px;">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="8.5" cy="7" r="4"/>
            <line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/>
          </svg>
          Create My Account
        </button>
      </form>

      <div class="signup-login-row">
        Already have an account?&nbsp;<a href="login.php">Sign in here</a>
      </div>

      <div class="secure-note">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
          <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        Your data is private and encrypted
      </div>

    </div><!-- /signup-form-wrap -->
  </div>
</div>
</main>

<script>
/* Show/Hide Password */
function togglePw(fieldId, btn) {
    var input = document.getElementById(fieldId);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
    } else {
        input.type = 'password';
        btn.innerHTML = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    }
}

/* Password Strength Meter */
function checkStrength(val) {
    var wrap  = document.getElementById('strengthWrap');
    var fill  = document.getElementById('strengthFill');
    var label = document.getElementById('strengthLabel');
    var rules = document.getElementById('pwRules');

    if (val.length === 0) {
        wrap.style.display  = 'none';
        rules.style.display = 'none';
        return;
    }

    wrap.style.display  = 'block';
    rules.style.display = 'grid';

    var hasLen     = val.length >= 8;
    var hasUpper   = /[A-Z]/.test(val);
    var hasLower   = /[a-z]/.test(val);
    var hasNum     = /[0-9]/.test(val);
    var hasSpecial = /[\W_]/.test(val);

    // Update rule dots
    setRule('rule-len',     hasLen);
    setRule('rule-upper',   hasUpper);
    setRule('rule-lower',   hasLower);
    setRule('rule-num',     hasNum);
    setRule('rule-special', hasSpecial);

    var score = (hasLen ? 1:0) + (hasUpper ? 1:0) + (hasLower ? 1:0) + (hasNum ? 1:0) + (hasSpecial ? 1:0);

    var pct   = (score / 5) * 100;
    var color, text;

    if (score <= 1) {
        color = '#E74C3C'; text = 'Weak';
    } else if (score === 2) {
        color = '#F5821F'; text = 'Fair';
    } else if (score === 3 || score === 4) {
        color = '#F0C130'; text = 'Good';
    } else {
        color = '#2ECC71'; text = 'Strong';
    }

    fill.style.width      = pct + '%';
    fill.style.background = color;
    label.style.color     = color;
    label.textContent     = text;
}

function setRule(id, ok) {
    var el = document.getElementById(id);
    if (!el) return;
    if (ok) { el.classList.add('ok'); }
    else     { el.classList.remove('ok'); }
}

/* Confirm password match */
function checkMatch() {
    var p1  = document.getElementById('password').value;
    var p2  = document.getElementById('cpassword').value;
    var msg = document.getElementById('matchMsg');
    if (p2.length === 0) { msg.style.display = 'none'; return; }
    msg.style.display = 'block';
    if (p1 === p2) {
        msg.style.color   = 'var(--success)';
        msg.textContent   = 'Passwords match';
    } else {
        msg.style.color   = 'var(--error)';
        msg.textContent   = 'Passwords do not match';
    }
}
</script>

<?php include "footer.php"; ?>
