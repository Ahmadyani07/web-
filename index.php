<?php include("koneksi.php"); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Filo - Beranda</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header>
        <div class="logo">𝕱𝖎𝖑𝖔</div>
        <nav id="navbar">
            <a href="#">Beranda</a>
            <a href="#">Fitur</a>
            <a href="#">Tentang</a>
            <a href="#">Kontak</a>
        </nav>
        <div class="header-right">
            <?php
            session_start();
            // auto-login from remember cookie if not logged in
            if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
                if (function_exists('tryRememberLogin')) {
                    $remember_user = tryRememberLogin($koneksi);
                    if ($remember_user) {
                        $_SESSION['username'] = $remember_user;
                        $_SESSION['logged_in'] = true;
                        $_SESSION['flash_message'] = 'Login otomatis berhasil.';
                        $_SESSION['flash_type'] = 'success';
                    }
                }
            }
            // Flash message (jika ada)
            if (isset($_SESSION['flash_message'])) {
                echo '<div class="flash ' . ($_SESSION['flash_type'] ?? 'info') . '">' . htmlspecialchars($_SESSION['flash_message']) . '</div>';
                unset($_SESSION['flash_message'], $_SESSION['flash_type']);
            }
            if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
                echo '<span>Selamat datang, ' . htmlspecialchars($_SESSION['username']) . '</span>';
                echo '<a href="logout.php" class="btn">Logout</a>';
            }
            ?>
            <?php if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) { ?>
            <div id="auth-area">
                <button id="login-btn" class="auth-btn" onclick="showModal('modal-login')">Masuk</button>
                <button id="register-btn" class="auth-btn outline" onclick="showModal('modal-register')">Daftar</button>
            </div>
            <?php } ?>
            <button id="menu-toggle">☰</button>
        </div>
    </header>

    <section class="hero">
        <div class="hero-text">
            <h1>Selamat Datang di 𝕱𝖎𝖑𝖔</h1>
            <p>Platform sosial media modern dengan desain bersih dan ringan.</p>
            <button class="cta">Mulai Sekarang</button>
        </div>
        <div class="hero-image">
            <img src="https://via.placeholder.com/400x300" alt="Filo App Preview" />
        </div>
    </section>

    <section class="features">
        <h2>Fitur Unggulan</h2>
        <div class="feature-cards">
            <div class="card">
                <h3>Tampilan Sederhana</h3>
                <p>Antarmuka bersih dan mudah digunakan.</p>
            </div>
            <div class="card">
                <h3>Koneksi Cepat</h3>
                <p>Terhubung dengan orang lain hanya dalam hitungan detik.</p>
            </div>
            <div class="card">
                <h3>Aman & Privat</h3>
                <p>Data Anda dijaga dengan enkripsi modern.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2025 Filo. Semua Hak Dilindungi.</p>
    </footer>

    <!-- Login Modal -->
    <div id="modal-login" class="modal" aria-hidden="true">
        <div class="modal-content">
            <button class="close" data-close>&times;</button>
            <h2>Masuk</h2>
                <form id="login-form" action="login.php" method="POST">
                    <label for="login-username">Username</label>
                    <input id="login-username" name="username" type="text" required />
                <label for="login-password">Kata sandi</label>
                    <input id="login-password" name="password" type="password" required minlength="6" />
                <div class="form-actions">
                    <label style="display:flex;align-items:center;gap:8px"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                    <button type="submit" class="cta">Masuk</button>
                    <button type="button" class="secondary" data-switch="register">Belum punya akun?</button>
                </div>
                <p class="form-error" id="login-error"></p>
            </form>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="modal-register" class="modal" aria-hidden="true">
        <div class="modal-content">
            <button class="close" data-close>&times;</button>
            <h2>Daftar</h2>
                <form id="register-form" action="register.php" method="POST">
                    <label for="reg-username">Username</label>
                    <input id="reg-username" name="username" type="text" required />
                <label for="reg-email">Email</label>
                    <input id="reg-email" name="email" type="email" required />
                <label for="reg-password">Kata sandi</label>
                    <input id="reg-password" name="password" type="password" required minlength="6" />
                <label for="reg-password2">Ulangi kata sandi</label>
                    <input id="reg-password2" name="password2" type="password" required minlength="6" />
                <div class="form-actions">
                    <button type="submit" class="cta">Daftar</button>
                    <button type="button" class="secondary" data-switch="login">Sudah punya akun?</button>
                </div>
                <p class="form-error" id="register-error"></p>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
