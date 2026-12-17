<?php
// Qwiksy auth.php

/* --- Cookie names (role-scoped — cannot cross-contaminate) --- */
define('COOKIE_USER',   'qwiksy_tok_user');
define('COOKIE_ADMIN',  'qwiksy_tok_admin');
define('TOKEN_LIFETIME', 86400 * 7); /* 7 days */

/* --- Ensure auth_sessions table exists (self-healing for fresh DBs) --- */
static $authTblChecked = false;
if (!$authTblChecked) {
    $tCheck = mysqli_query($conn, "SHOW TABLES LIKE 'auth_sessions'");
    if (!$tCheck || mysqli_num_rows($tCheck) === 0) {
        mysqli_query($conn, "CREATE TABLE IF NOT EXISTS auth_sessions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            token VARCHAR(64) NOT NULL,
            role ENUM('user','admin') NOT NULL,
            user_id INT DEFAULT NULL,
            admin_id INT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            expires_at DATETIME NOT NULL,
            UNIQUE KEY token (token),
            KEY idx_role_user (role, user_id),
            KEY idx_role_admin (role, admin_id)
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8");
    }
    $authTblChecked = true;
}

// Secure token generator
function auth_generate_token() {
    if (function_exists('openssl_random_pseudo_bytes')) {
        return bin2hex(openssl_random_pseudo_bytes(32)); /* 64 hex chars */
    }
    /* Fallback — still acceptable entropy for offline WAMP */
    $tok = '';
    for ($i = 0; $i < 64; $i++) {
        $tok .= dechex(mt_rand(0, 15));
    }
    return $tok;
}

// Clean expired tokens
function auth_clean_expired($conn) {
    $now = date('Y-m-d H:i:s');
    mysqli_query($conn, "DELETE FROM auth_sessions WHERE expires_at < '$now'");
}

// USER — Login
function auth_login_user($conn, $user_id, $fullname) {
    $uid = (int)$user_id;

    /* Revoke any previous user tokens (same browser) */
    mysqli_query($conn, "DELETE FROM auth_sessions WHERE role='user' AND user_id=$uid");

    $token   = auth_generate_token();
    $expires = date('Y-m-d H:i:s', time() + TOKEN_LIFETIME);
    $tEsc    = mysqli_real_escape_string($conn, $token);

    mysqli_query($conn,
        "INSERT INTO auth_sessions (token, role, user_id, expires_at)
         VALUES ('$tEsc', 'user', $uid, '$expires')"
    );

    /* HttpOnly cookie — cannot be read by JS (XSS protection) */
    setcookie(COOKIE_USER, $token, time() + TOKEN_LIFETIME, '/', '', false, true);
    $_COOKIE[COOKIE_USER] = $token; /* make available in same request */
}

// USER — Validate token from cookie
function auth_check_user($conn) {
    if (empty($_COOKIE[COOKIE_USER])) { return false; }

    $tok = mysqli_real_escape_string($conn, $_COOKIE[COOKIE_USER]);
    $now = date('Y-m-d H:i:s');

    $res = mysqli_query($conn,
        "SELECT s.user_id, u.fullname, u.email, u.phone, u.created_at AS member_since
         FROM auth_sessions s
         JOIN users u ON u.id = s.user_id
         WHERE s.token = '$tok'
           AND s.role  = 'user'
           AND s.expires_at > '$now'
         LIMIT 1"
    );

    if (!$res || mysqli_num_rows($res) === 0) { return false; }
    return mysqli_fetch_assoc($res);
}

// USER — Guard: redirect to login if not authenticated
function auth_guard_user($conn) {
    $user = auth_check_user($conn);
    if (!$user) {
        /* Preserve intended destination */
        $dest = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
        if ($dest) {
            header('Location: login.php?redirect=' . urlencode($dest));
        } else {
            header('Location: login.php');
        }
        exit();
    }
    return $user;
}

// USER — Logout
function auth_logout_user($conn) {
    if (!empty($_COOKIE[COOKIE_USER])) {
        $tok = mysqli_real_escape_string($conn, $_COOKIE[COOKIE_USER]);
        mysqli_query($conn, "DELETE FROM auth_sessions WHERE token='$tok' AND role='user'");
    }
    /* Expire cookie — parameters MUST match auth_login_user's setcookie exactly */
    setcookie(COOKIE_USER, '', time() - 86400, '/', '', false, true);
    unset($_COOKIE[COOKIE_USER]);
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_unset();
    }
}

// ADMIN — Login
function auth_login_admin($conn, $admin_id, $username) {
    $aid = (int)$admin_id;

    /* Revoke previous admin tokens */
    mysqli_query($conn, "DELETE FROM auth_sessions WHERE role='admin' AND admin_id=$aid");

    $token   = auth_generate_token();
    $expires = date('Y-m-d H:i:s', time() + TOKEN_LIFETIME);
    $tEsc    = mysqli_real_escape_string($conn, $token);

    mysqli_query($conn,
        "INSERT INTO auth_sessions (token, role, admin_id, expires_at)
         VALUES ('$tEsc', 'admin', $aid, '$expires')"
    );

    setcookie(COOKIE_ADMIN, $token, time() + TOKEN_LIFETIME, '/', '', false, true);
    $_COOKIE[COOKIE_ADMIN] = $token;
}

// ADMIN — Validate token
function auth_check_admin($conn) {
    if (empty($_COOKIE[COOKIE_ADMIN])) { return false; }

    $tok = mysqli_real_escape_string($conn, $_COOKIE[COOKIE_ADMIN]);
    $now = date('Y-m-d H:i:s');

    $res = mysqli_query($conn,
        "SELECT s.admin_id, a.username
         FROM auth_sessions s
         JOIN admin a ON a.id = s.admin_id
         WHERE s.token = '$tok'
           AND s.role  = 'admin'
           AND s.expires_at > '$now'
         LIMIT 1"
    );

    if (!$res || mysqli_num_rows($res) === 0) { return false; }
    return mysqli_fetch_assoc($res);
}

// ADMIN — Guard
function auth_guard_admin($conn) {
    $admin = auth_check_admin($conn);
    if (!$admin) {
        header('Location: login.php');
        exit();
    }
    return $admin;
}

// ADMIN — Logout
function auth_logout_admin($conn) {
    if (!empty($_COOKIE[COOKIE_ADMIN])) {
        $tok = mysqli_real_escape_string($conn, $_COOKIE[COOKIE_ADMIN]);
        mysqli_query($conn, "DELETE FROM auth_sessions WHERE token='$tok' AND role='admin'");
    }
    /* Nuclear option: wipe ALL admin sessions from DB */
    mysqli_query($conn, "DELETE FROM auth_sessions WHERE role='admin'");

    /* Expire cookie — parameters MUST exactly match auth_login_admin's setcookie:
       setcookie(name, value, expire, path='/', domain='', secure=false, httponly=true)  */
    setcookie(COOKIE_ADMIN, '', time() - 86400, '/', '', false, true);
    unset($_COOKIE[COOKIE_ADMIN]);

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_unset();
    }
}