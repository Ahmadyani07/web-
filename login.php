<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "koneksi.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    session_start();
    if ($username === '' || $password === '') {
        $_SESSION['flash_message'] = 'Lengkapi username dan password.';
        $_SESSION['flash_type'] = 'error';
        header('Location: index.php');
        exit;
    }

    // Prepared statement untuk ambil user
    $stmt = mysqli_prepare($koneksi, "SELECT id, password FROM users WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id, $hash);
    if (mysqli_stmt_fetch($stmt)) {
        mysqli_stmt_close($stmt);
        if (password_verify($password, $hash)) {
            // sukses
            $_SESSION['username'] = $username;
            $_SESSION['logged_in'] = true;
            // remember-me handling
            if (!empty($_POST['remember'])) {
                // create selector and token
                $selector = bin2hex(random_bytes(6)); // 12 chars
                $token = bin2hex(random_bytes(32));
                $token_hash = hash('sha256', $token);
                $expires = date('Y-m-d H:i:s', time() + 60*60*24*30); // 30 days
                // get user id
                $uid_stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ? LIMIT 1");
                mysqli_stmt_bind_param($uid_stmt, 's', $username);
                mysqli_stmt_execute($uid_stmt);
                mysqli_stmt_bind_result($uid_stmt, $uid);
                mysqli_stmt_fetch($uid_stmt);
                mysqli_stmt_close($uid_stmt);
                if ($uid) {
                    $ins = mysqli_prepare($koneksi, "INSERT INTO remember_tokens (user_id, selector, token_hash, expires) VALUES (?, ?, ?, ?) ");
                    mysqli_stmt_bind_param($ins, 'isss', $uid, $selector, $token_hash, $expires);
                    @mysqli_stmt_execute($ins);
                    mysqli_stmt_close($ins);
                    // set cookie: value = selector:token
                    setcookie('remember', $selector.':'.$token, time()+60*60*24*30, '/', '', false, true);
                }
            }
            $_SESSION['flash_message'] = 'Login berhasil.';
            $_SESSION['flash_type'] = 'success';
            header('Location: index.php');
            exit;
        } else {
            $_SESSION['flash_message'] = 'Password salah!';
            $_SESSION['flash_type'] = 'error';
            header('Location: index.php');
            exit;
        }
    } else {
        mysqli_stmt_close($stmt);
        $_SESSION['flash_message'] = 'Username tidak ditemukan!';
        $_SESSION['flash_type'] = 'error';
        header('Location: index.php');
        exit;
    }
}
?>