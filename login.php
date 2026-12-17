<?php
include_once "config.php"; // includes auth.php

// Redirect if already authenticated
$existUser  = auth_check_user($conn);
$existAdmin = auth_check_admin($conn);
if ($existUser)  { header("Location: index.php");           exit(); }
if ($existAdmin) { header("Location: AdminDashboard.php"); exit(); }

$error     = '';
$activeTab = 'user';

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tab = isset($_POST['tab']) ? $_POST['tab'] : 'user';
    $activeTab = $tab;

    // User Login
    if ($tab === 'user') {
        $email = isset($_POST['email'])    ? trim($_POST['email'])    : '';
        $pass  = isset($_POST['password']) ? trim($_POST['password']) : '';

        if ($email === '' || $pass === '') {
            $error = 'Please fill in all fields.';
        } else {
            $esc_email = mysqli_real_escape_string($conn, $email);
            $res  = mysqli_query($conn, "SELECT id, fullname, password FROM users WHERE email = '$esc_email' LIMIT 1");
            $user = $res ? mysqli_fetch_assoc($res) : null;

            if ($user && $pass === $user['password']) {
                /* Issue token — NO session_start() needed */
                auth_login_user($conn, $user['id'], $user['fullname']);
                $dest = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
                header("Location: " . $dest);
                exit();
            } else {
                $error = 'Invalid email or password. Please try again.';
            }
        }
    }

    // Admin Login
    if ($tab === 'admin') {
        $uname = isset($_POST['admin_username']) ? trim($_POST['admin_username']) : '';
        $pass  = isset($_POST['admin_password']) ? trim($_POST['admin_password']) : '';

        if ($uname === '' || $pass === '') {
            $error = 'Please fill in all fields.';
        } else {
            $esc_uname = mysqli_real_escape_string($conn, $uname);
            $res   = mysqli_query($conn, "SELECT id, username, password FROM admin WHERE username = '$esc_uname' LIMIT 1");
            $admin = $res ? mysqli_fetch_assoc($res) : null;

            if ($admin && $pass === $admin['password']) {
                auth_login_admin($conn, $admin['id'], $admin['username']);
                header("Location: AdminDashboard.php");
                exit();
            } else {
                $error = 'Invalid username or password. Please try again.';
            }
        }
    }
}

$pageTitle = 'Login';
include "header.php";
?>

<style>
/* Login Page */
.login-page-wrap {
    min-height: calc(100vh - 280px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 48px 16px;
    background: var(--bg);
}

.login-card {
    width: 100%;
    max-width: 460px;
    background: var(--card);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    border: 1.5px solid var(--border);
    overflow: hidden;
}

.login-card-accent {
    height: 5px;
    background: linear-gradient(90deg, var(--orange), var(--orange-2), var(--orange));
    background-size: 200% 100%;
    animation: accentMove 3s linear infinite;
}
@keyframes accentMove {
    0%   { background-position: 0% 0; }
    100% { background-position: 200% 0; }
}

.login-brand {
    text-align: center;
    padding: 28px 28px 0;
}
.login-brand .brand-logo-ring {
    width: 60px; height: 60px;
    border-radius: 50%;
    border: 2.5px dashed var(--orange);
    padding: 3px;
    margin: 0 auto 12px;
    display: flex; align-items: center; justify-content: center;
}
.login-brand .brand-logo-ring img {
    width: 100%; height: 100%;
    border-radius: 50%; object-fit: cover;
}
.login-brand h2 {
    font-size: 20px; font-weight: 800;
    color: var(--text);
    margin-bottom: 4px;
}
.login-brand p {
    font-size: 13px;
    color: var(--text-soft);
}

.login-tabs {
    display: flex;
    margin: 22px 28px 0;
    border-radius: var(--radius-sm);
    background: var(--cream-2);
    padding: 4px;
    border: 1.5px solid var(--border);
    gap: 4px;
}
.login-tab-btn {
    flex: 1;
    padding: 9px 0;
    text-align: center;
    font-size: 13.5px;
    font-weight: 700;
    border-radius: 6px;
    border: none;
    background: transparent;
    color: var(--text-soft);
    cursor: pointer;
    transition: all var(--tr);
    display: flex; align-items: center; justify-content: center; gap: 7px;
}
.login-tab-btn.active {
    background: var(--orange);
    color: #fff;
    box-shadow: 0 2px 8px rgba(245,130,31,0.35);
}
.login-tab-btn:not(.active):hover { background: var(--border); color: var(--text); }

.login-form-wrap { padding: 22px 28px 28px; }
.login-panel { display: none; }
.login-panel.active { display: block; }

.login-panel-title {
    font-size: 15px; font-weight: 700; color: var(--text);
    margin-bottom: 18px; padding-bottom: 12px;
    border-bottom: 1.5px dashed var(--border);
    display: flex; align-items: center; gap: 8px;
}
.login-panel-title svg { color: var(--orange); }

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

.login-links {
    display: flex; justify-content: space-between;
    align-items: center; margin-top: 16px; font-size: 13px;
}
.login-links a { color: var(--orange); font-weight: 600; transition: color var(--tr); }
.login-links a:hover { color: var(--orange-d); text-decoration: underline; }

.login-signup-row {
    text-align: center; margin-top: 20px; font-size: 13.5px;
    color: var(--text-soft); padding-top: 18px;
    border-top: 1.5px dashed var(--border);
}
.login-signup-row a { color: var(--orange); font-weight: 700; }
.login-signup-row a:hover { text-decoration: underline; }

.secure-note {
    display: flex; align-items: center; justify-content: center;
    gap: 5px; font-size: 11.5px; color: var(--text-xs); margin-top: 14px;
}
.secure-note svg { color: var(--success); }
</style>

<main class="main-content">
<div class="login-page-wrap">
  <div class="login-card">

    <div class="login-card-accent"></div>

    <div class="login-brand">
      <div class="brand-logo-ring">
        <img src="logo.jpg" alt="Qwiksy">
      </div>
      <h2>Welcome to Qwiksy</h2>
      <p>Sign in to continue to your account</p>
    </div>

    <div class="login-tabs" role="tablist">
      <button class="login-tab-btn <?php echo ($activeTab === 'user') ? 'active' : ''; ?>"
              onclick="switchTab('user')" id="tab-user" role="tab">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
        </svg>
        Customer Login
      </button>
      <button class="login-tab-btn <?php echo ($activeTab === 'admin') ? 'active' : ''; ?>"
              onclick="switchTab('admin')" id="tab-admin" role="tab">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        Admin Login
      </button>
    </div>

    <div class="login-form-wrap">

      <?php if ($error !== ''): ?>
      <div class="alert alert-error">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
          <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <?php echo htmlspecialchars($error); ?>
      </div>
      <?php endif; ?>

      <!-- User Panel -->
      <div class="login-panel <?php echo ($activeTab === 'user') ? 'active' : ''; ?>" id="panel-user">
        <div class="login-panel-title">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
          </svg>
          Sign in as Customer
        </div>

        <form method="POST" action="login.php" novalidate>
          <input type="hidden" name="tab" value="user">

          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control"
                   placeholder="you@example.com"
                   value="<?php echo isset($_POST['email']) && $activeTab === 'user' ? htmlspecialchars($_POST['email']) : ''; ?>"
                   required>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <div class="pw-wrap">
              <input type="password" id="password" name="password" class="form-control"
                     placeholder="Enter your password" required>
              <button type="button" class="pw-toggle" onclick="togglePw('password', this)" title="Show/Hide password">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
          </div>

          <div class="login-links">
            <a href="Forgot-password.php">Forgot password?</a>
          </div>

          <button type="submit" class="btn btn-primary btn-block" style="margin-top:18px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
              <polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>
            </svg>
            Sign In
          </button>
        </form>

        <div class="login-signup-row">
          Don't have an account?&nbsp;<a href="signup.php">Create one free</a>
        </div>
      </div>

      <!-- Admin Panel -->
      <div class="login-panel <?php echo ($activeTab === 'admin') ? 'active' : ''; ?>" id="panel-admin">
        <div class="login-panel-title">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
          Admin Portal Sign In
        </div>

        <form method="POST" action="login.php" novalidate>
          <input type="hidden" name="tab" value="admin">

          <div class="form-group">
            <label for="admin_username">Username</label>
            <input type="text" id="admin_username" name="admin_username" class="form-control"
                   placeholder="Admin username"
                   value="<?php echo isset($_POST['admin_username']) && $activeTab === 'admin' ? htmlspecialchars($_POST['admin_username']) : ''; ?>"
                   required autocomplete="username">
          </div>

          <div class="form-group">
            <label for="admin_password">Password</label>
            <div class="pw-wrap">
              <input type="password" id="admin_password" name="admin_password" class="form-control"
                     placeholder="Admin password" required autocomplete="current-password">
              <button type="button" class="pw-toggle" onclick="togglePw('admin_password', this)" title="Show/Hide password">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-block" style="margin-top:22px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            Admin Sign In
          </button>
        </form>

        <div class="login-signup-row" style="font-size:12px; color:var(--text-xs);">
          Restricted area &mdash; authorised personnel only.
        </div>
      </div>

      <div class="secure-note">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        Secured connection &mdash; your data is safe
      </div>

    </div><!-- /login-form-wrap -->
  </div><!-- /login-card -->
</div><!-- /login-page-wrap -->
</main>

<script>
function switchTab(tab) {
    document.getElementById('panel-user').classList.remove('active');
    document.getElementById('panel-admin').classList.remove('active');
    document.getElementById('panel-' + tab).classList.add('active');
    document.getElementById('tab-user').classList.remove('active');
    document.getElementById('tab-admin').classList.remove('active');
    document.getElementById('tab-' + tab).classList.add('active');
    var alert = document.querySelector('.alert');
    if (alert) alert.style.display = 'none';
}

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

(function() {
    var activePanel = document.querySelector('.login-panel.active');
    if (activePanel && activePanel.id === 'panel-admin') {
        document.getElementById('tab-admin').classList.add('active');
        document.getElementById('tab-user').classList.remove('active');
    }
})();
</script>

<?php include "footer.php"; ?>
