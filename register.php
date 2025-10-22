<?php
// Development: tampilkan error untuk debugging. Hapus atau non-aktifkan di production.
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil input dan sanitize
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password_raw = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    session_start();
    if ($username === '' || $email === '' || $password_raw === '') {
        $_SESSION['flash_message'] = 'Lengkapi semua field.';
        $_SESSION['flash_type'] = 'error';
        header('Location: index.php');
        exit;
    }

    if ($password_raw !== $password2) {
        $_SESSION['flash_message'] = 'Password tidak cocok.';
        $_SESSION['flash_type'] = 'error';
        header('Location: index.php');
        exit;
    }

    // Cek apakah username atau email sudah ada (prepared statement)
    $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ? OR email = ?");
    mysqli_stmt_bind_param($stmt, 'ss', $username, $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        $_SESSION['flash_message'] = 'Username atau email sudah terdaftar!';
        $_SESSION['flash_type'] = 'error';
        header('Location: index.php');
        exit;
    }
    mysqli_stmt_close($stmt);

    // Hash password dan simpan (prepared statement)
    $password_hash = password_hash($password_raw, PASSWORD_DEFAULT);
    $ins = mysqli_prepare($koneksi, "INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($ins, 'sss', $username, $password_hash, $email);
    $ok = mysqli_stmt_execute($ins);
    if ($ok) {
        mysqli_stmt_close($ins);
        $_SESSION['flash_message'] = 'Registrasi berhasil! Silakan login.';
        $_SESSION['flash_type'] = 'success';
        header('Location: index.php');
        exit;
    } else {
        $err = mysqli_error($koneksi);
        mysqli_stmt_close($ins);
        $_SESSION['flash_message'] = 'Error saat menyimpan: ' . $err;
        $_SESSION['flash_type'] = 'error';
        header('Location: index.php');
        exit;
    }
}
?>