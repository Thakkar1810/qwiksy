<?php
// Qwiksy Database Configuration

$conn = mysqli_connect("localhost", "root", "", "qwiksy_db");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");

// PHP 5.4 Compatibility Shim for password_hash
if (!function_exists('password_hash')) {
    function password_hash($password, $algo, $options = array()) {
        $cost = isset($options['cost']) ? (int)$options['cost'] : 10;
        $salt = strtr(base64_encode(openssl_random_pseudo_bytes(16)), '+', '.');
        $salt = sprintf('$2y$%02d$', $cost) . $salt;
        return crypt($password, $salt);
    }
    if (!defined('PASSWORD_DEFAULT')) {
        define('PASSWORD_DEFAULT', 1);
        define('PASSWORD_BCRYPT',  1);
    }
}
if (!function_exists('password_verify')) {
    function password_verify($password, $hash) {
        $check = crypt($password, $hash);
        if (strlen($check) !== strlen($hash)) { return false; }
        $res = 0;
        for ($i = 0; $i < strlen($check); $i++) {
            $res |= (ord($check[$i]) ^ ord($hash[$i]));
        }
        return $res === 0;
    }
}

/* Helper — safely escape strings */
function esc($conn, $val) {
    return mysqli_real_escape_string($conn, trim($val));
}

/* Fast Schema Check — run DDL only once if missing */
static $schemaChecked = false;
if (!$schemaChecked) {
    $tblTest = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
    if (!$tblTest || mysqli_num_rows($tblTest) === 0) {
        mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            fullname VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL,
            phone VARCHAR(15) DEFAULT '',
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY email (email)
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

        mysqli_query($conn, "CREATE TABLE IF NOT EXISTS admin (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(60) NOT NULL,
            password VARCHAR(255) NOT NULL,
            UNIQUE KEY username (username)
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

        $adminCheck = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM admin");
        if ($adminCheck) {
            $adminRow = mysqli_fetch_assoc($adminCheck);
            if ((int)$adminRow['cnt'] === 0) {
                mysqli_query($conn, "INSERT INTO admin (username, password) VALUES ('admin', 'Admin@1234')");
            }
        }
    }
    $schemaChecked = true;
}

// Token-Based Authentication Module
include_once "auth.php";