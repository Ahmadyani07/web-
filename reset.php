<?php
include 'koneksi.php';
session_start();

$token_param = $_GET['token'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    if ($password === '' || $password !== $password2) {
        $_SESSION['flash_message'] = 'Password kosong atau tidak cocok.';
        $_SESSION['flash_type'] = 'error';
        header('Location: reset.php?token=' . urlencode($token)); exit;
    }
    // find reset row
    $token_hash = hash('sha256', $token);
    $stmt = mysqli_prepare($koneksi, "SELECT user_id, expires FROM password_resets WHERE token_hash = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $token_hash);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $uid, $expires);
    if (mysqli_stmt_fetch($stmt)) {
        mysqli_stmt_close($stmt);
        if (strtotime($expires) < time()) {
            $_SESSION['flash_message'] = 'Token sudah kadaluarsa.';
            $_SESSION['flash_type'] = 'error';
            header('Location: forgot.php'); exit;
        }
        // update password
        $ph = password_hash($password, PASSWORD_DEFAULT);
        $up = mysqli_prepare($koneksi, "UPDATE users SET password = ? WHERE id = ?");
        mysqli_stmt_bind_param($up, 'si', $ph, $uid);
        mysqli_stmt_execute($up);
        mysqli_stmt_close($up);
        // delete reset token
        $del = mysqli_prepare($koneksi, "DELETE FROM password_resets WHERE token_hash = ?");
        mysqli_stmt_bind_param($del, 's', $token_hash);
        mysqli_stmt_execute($del);
        mysqli_stmt_close($del);
        $_SESSION['flash_message'] = 'Password berhasil direset. Silakan login.';
        $_SESSION['flash_type'] = 'success';
        header('Location: index.php'); exit;
    } else {
        mysqli_stmt_close($stmt);
        $_SESSION['flash_message'] = 'Token tidak valid.';
        $_SESSION['flash_type'] = 'error';
        header('Location: forgot.php'); exit;
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php if (isset($_SESSION['flash_message'])) { echo '<div class="flash '.($_SESSION['flash_type']??'info').'">'.htmlspecialchars($_SESSION['flash_message']).'</div>'; unset($_SESSION['flash_message'], $_SESSION['flash_type']); } ?>
<h2>Reset Password</h2>
<form method="post" action="reset.php">
    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token_param); ?>">
    <label for="password">Password baru</label>
    <input type="password" name="password" id="password" required minlength="6">
    <label for="password2">Ulangi password</label>
    <input type="password" name="password2" id="password2" required minlength="6">
    <button type="submit">Reset</button>
</form>
<p><a href="index.php">Kembali</a></p>
</body>
</html>