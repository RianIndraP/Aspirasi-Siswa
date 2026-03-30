<?php
require_once '../config/database.php';
session_start();

// Redirect jika sudah login
if (isset($_SESSION['status_login']) && $_SESSION['status_login'] == true) {
    header('Location: ../index.php');
    exit;
}

$error = false;

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $cek = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username' AND password = MD5('$password')");

    if (mysqli_num_rows($cek) === 1) {
        $_SESSION['status_login'] = true;
        header('Location: ../index.php');
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Aspirasi Mu</title>
    <link rel="stylesheet" href="./../assets/css/style2.css">
</head>

<body>

    <!-- Back button -->
    <a href="../index.php" class="back-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6" />
        </svg>
        Kembali ke Beranda
    </a>

    <div class="login-wrap">
        <div class="login-card">

            <div class="card-top">
                <span class="card-brand">Aspirasi Mu</span>
                <h1 class="card-title">Masuk ke<br>Akun Anda</h1>
                <p class="card-sub">Khusus untuk admin dan pengelola platform.</p>
                <hr class="card-divider">
            </div>

            <form action="" method="POST" class="login-form" id="loginForm">

                <!-- Error -->
                <div class="error-msg <?= $error ? 'show' : '' ?>" id="errorMsg">
                    Username atau password salah. Silakan coba lagi.
                </div>

                <!-- Username -->
                <div class="fg">
                    <label for="username" class="fl">Username</label>
                    <input type="text" name="username" id="username" class="fi" placeholder="Masukkan username..." autocomplete="username" required>
                </div>

                <!-- Password -->
                <div class="fg">
                    <label for="password" class="fl">Password</label>
                    <div class="pw-wrap">
                        <input type="password" name="password" id="password" class="fi" placeholder="Masukkan password..." autocomplete="current-password" required>
                        <button type="button" class="pw-toggle" id="pwToggle"
                            aria-label="Tampilkan password">
                            <!-- Eye icon (default: password hidden) -->
                            <svg id="iconEye" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <!-- Eye-off icon (password visible) -->
                            <svg id="iconEyeOff" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                style="display:none">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                                <line x1="1" y1="1" x2="23" y2="23" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" name="submit" class="btn-submit">
                    Masuk &rarr;
                </button>

            </form>


            <p class="card-note">
                Hanya untuk personel <span>terotorisasi.</span> Silakan login.
            </p>

        </div>
    </div>

    <footer>
        <span>Aspirasi Mu &copy; 2026 &nbsp;</span>
        <span>Suara Anda, Perubahan Nyata</span>
    </footer>

    <script>
        // ── Password toggle ──
        const pwToggle = document.getElementById('pwToggle');
        const pwInput = document.getElementById('password');
        const iconEye = document.getElementById('iconEye');
        const iconOff = document.getElementById('iconEyeOff');

        pwToggle.addEventListener('click', () => {
            const isHidden = pwInput.type === 'password';
            pwInput.type = isHidden ? 'text' : 'password';
            iconEye.style.display = isHidden ? 'none' : 'block';
            iconOff.style.display = isHidden ? 'block' : 'none';
            pwToggle.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
        });
    </script>

</body>

</html>