<?php
include 'koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if ($email === '') {
        $_SESSION['flash_message'] = 'Masukkan email.';
        $_SESSION['flash_type'] = 'error';
        header('Location: forgot.php'); exit;
    }
    // find user
    $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $uid);
    if (mysqli_stmt_fetch($stmt)) {
        mysqli_stmt_close($stmt);
        // create reset token
        $token = bin2hex(random_bytes(32));
        $token_hash = hash('sha256', $token);
        $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour
        $ins = mysqli_prepare($koneksi, "INSERT INTO password_resets (user_id, token_hash, expires) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($ins, 'iss', $uid, $token_hash, $expires);
        mysqli_stmt_execute($ins);
        mysqli_stmt_close($ins);
        // Since no email, show token on screen for testing
        $_SESSION['flash_message'] = 'Token reset dibuat. Gunakan token berikut (tampilkan di halaman reset): ' . $token;
        $_SESSION['flash_type'] = 'success';
        header('Location: reset.php?token=' . urlencode($token));
        exit;
    } else {
        mysqli_stmt_close($stmt);
        $_SESSION['flash_message'] = 'Email tidak ditemukan.';
        $_SESSION['flash_type'] = 'error';
        header('Location: forgot.php'); exit;
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lupa Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php if (isset($_SESSION['flash_message'])) { echo '<div class="flash '.($_SESSION['flash_type']??'info').'">'.htmlspecialchars($_SESSION['flash_message']).'</div>'; unset($_SESSION['flash_message'], $_SESSION['flash_type']); } ?>
<h2>Reset Password</h2>
<form method="post" action="forgot.php">
    <label for="email">Email</label>
    <input type="email" name="email" id="email" required>
    <button type="submit">Kirim token</button>
</form>
<p><a href="index.php">Kembali</a></p>
</body>
</html>