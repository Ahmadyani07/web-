<?php
$host="localhost";
$user="root";
$pass="kaderay";
$db="filo";
$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// Create auxiliary tables if not exist: remember_tokens and password_resets
// These are safe to run on every request.
$create_remember = "CREATE TABLE IF NOT EXISTS remember_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    selector CHAR(12) NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires DATETIME NOT NULL,
    INDEX(selector),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
@mysqli_query($koneksi, $create_remember);

$create_resets = "CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires DATETIME NOT NULL,
    INDEX(token_hash),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
@mysqli_query($koneksi, $create_resets);

// Try to login user from remember cookie: returns username or null
function tryRememberLogin($koneksi) {
    if (empty($_COOKIE['remember'])) return null;
    $val = $_COOKIE['remember'];
    if (strpos($val, ':') === false) return null;
    list($selector, $token) = explode(':', $val, 2);
    if (!$selector || !$token) return null;
    $sel = mysqli_real_escape_string($koneksi, $selector);
    $q = mysqli_prepare($koneksi, "SELECT user_id, token_hash, expires FROM remember_tokens WHERE selector = ? LIMIT 1");
    mysqli_stmt_bind_param($q, 's', $sel);
    mysqli_stmt_execute($q);
    mysqli_stmt_bind_result($q, $user_id, $token_hash, $expires);
    if (mysqli_stmt_fetch($q)) {
        mysqli_stmt_close($q);
        if (strtotime($expires) < time()) return null;
        if (hash_equals($token_hash, hash('sha256', $token))) {
            // fetch username
            $u = mysqli_prepare($koneksi, "SELECT username FROM users WHERE id = ? LIMIT 1");
            mysqli_stmt_bind_param($u, 'i', $user_id);
            mysqli_stmt_execute($u);
            mysqli_stmt_bind_result($u, $username);
            if (mysqli_stmt_fetch($u)) {
                mysqli_stmt_close($u);
                return $username;
            }
            mysqli_stmt_close($u);
        }
    } else {
        mysqli_stmt_close($q);
    }
    return null;
}
?>