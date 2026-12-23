<?php
session_start();
if (!empty($_SESSION['login'])) {
    header('location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>The Indonesian News</title>

    <link rel="stylesheet" href="../css/login.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
</head>

<body>

   

    <div class="login-container">

        <div class="login-card">

            <!-- Logo -->
            <div class="brand">
                <h1>The Indonesian News</h1>
            </div>

            <!-- Judul -->
            <div class="login-header">
                <h2>Selamat Datang</h2>
            </div>

            <!-- Form Login -->
            <form id="loginform" action="proses-login.php" method="post">

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email"
                        required>
                </div>

             <div class="form-group">
    <label for="password">Password</label>

    <div class="password-wrapper">
        <input type="password" id="password" name="password"
               placeholder="Masukkan password">
        <button type="button" id="togglePassword">Lihat</button>
    </div>
</div>

                <button type="submit" class="login-btn">
                    Masuk
                </button>

                <p id="formMessage"></p>

            </form>

            <!-- Kembali ke Beranda -->
            <div class="back-home">
                <a href="../index.php">← Kembali ke Beranda</a>
            </div>

        </div>

        <footer>
            &copy; 2026 The Indonesian News.
            Semua hak dilindungi.
        </footer>

    </div>

    <script src="../js/login.js"></script>

</body>

</html>
