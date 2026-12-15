<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - The Indonesian News</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;600&display=swap"
        rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<header class="Navbar">
    <button class="menu-btn" aria-label="Buka menu">
        ☰
    </button>

    <div class="brand">
        <h1>The Indonesian News</h1>
    </div>

    <div class="Login">
        <a href="logout.php" class="login-btn">Logout</a>
    </div>

    <nav class="nav-menu">
        <ul>
            <li><a href="dashboard.php">Beranda</a></li>
            <li><a href="#">Politik</a></li>
            <li><a href="#">Ekonomi</a></li>
            <li><a href="#">Teknologi</a></li>
            <li><a href="#">Internasional</a></li>
            <li><a href="#">Olahraga</a></li>
        </ul>
    </nav>
</header>

<!-- BAR ADMIN -->
<div class="admin-bar">
    <span>Mode Admin: <strong>bagas@gmail.com</strong></span>
    <a href="/admin/CRUD/kelola-berita.php" class="btn-kelola">Kelola Berita</a>
</div>

<!-- HERO -->
<div class="hero-wrap">
    <section class="Hero">
        <div class="hero-text">
            <span class="tag">Terbaru</span>
            <h1>Fufufafa Adalah ******?! Banyak Orang Berspekulasi Bahwa Fufufafa Adalah ******</h1>
            <p>Penelusuran digital dan netizen mengaitkan akun Fufufafa dengan Gibran karena kemiripan jejak digital
                yang mengarah patokan, serta isi unggahan yang sering menyinggung tokoh politik seperti Prabowo
                Subianto, Susilo Bambang Yudhoyono, dan Anies Baswedan, meskipun beberapa artis.</p>
            <div class="date">12 Oktober 2026</div>
            <a href="#" class="button">Baca Selengkapnya</a>
        </div>

        <div class="hero-img">
            <img src="../images/pupupapa.jpg" alt="">
        </div>
    </section>

    <div class="trending">
        <h2>TRENDING</h2>
        <ol>
            <li><a href="#">Fufufafa Adalah ******?! Banyak Orang Berspekulasi Bahwa Fufufafa Adalah ******</a></li>
            <li><a href="#">Ternyata BLurb Adalah Herb Di Minion Movie!!</a></li>
            <li><a href="#">Cristiano Ronaldo Asli Cianjur? Berikut Ciri-Ciri Ronaldo Adalah Orang Cianjur</a></li>
            <li><a href="#">Sebuah Fosil Dinosaurus di temukan di jeglo, velociraptor ternyata pernah jalan ke joglo!</a></li>
            <li><a href="#">Penemuan Serpihan Kota Atlantis Di Bawah Jangari!!</a></li>
        </ol>
    </div>
</div>

<!-- DAFTAR BERITA -->
<section class="berita">
    <h2>Berita Lainnya</h2>
    <div class="berita-box">

        <div class="berita-item">
            <div class="placeholder">
                <img src="../images/pupupapa.jpg" alt="">
            </div>
            <div class="berita-body">
                <span class="kategori">POLITIK</span>
                <h3><a href="#">Fufufafa Adalah Gibran?! Banyak Orang Berspekulasi Bahwa Fufufafa Adalah Gibran</a></h3>
                <div class="meta">12 Oktober 2026 • 3 min baca</div>
            </div>
        </div>

        <div class="berita-item">
            <div class="placeholder gelap">
                <img src="../images/new.png" alt="">
            </div>
            <div class="berita-body">
                <span class="kategori">EKONOMI</span>
                <h3><a href="#">Rupiah Menguat Di Tahun 2027! Apakah ini saatnya?!</a></h3>
                <div class="meta">12 Oktober 2026 • 4 min baca</div>
            </div>
        </div>

        <div class="berita-item">
            <div class="placeholder coklat">
                <img src="../images/warteg.jpg" alt="">
            </div>
            <div class="berita-body">
                <span class="kategori">INTERNASIONAL</span>
                <h3><a href="#">Cristiano Ronaldo, Messi, Dan Neymar jr Berkunjung ke sebuah Warung Nasi Di Cianjur!</a></h3>
                <div class="meta">12 Oktober 2026 • 4 min baca</div>
            </div>
        </div>

        <div class="berita-item">
            <div class="placeholder">
                <img src="../images/gub.png" alt="">
            </div>
            <div class="berita-body">
                <span class="kategori">TEKNOLOGI</span>
                <h3><a href="#">Startup Lokal Hadirkan Solusi AI untuk Pendidikan</a></h3>
                <div class="meta">12 Oktober 2026 • 3 min baca</div>
            </div>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-atas">
        <div>
            <h3 class="footer-berita">The Indonesian News</h3>
            <p>Berita hari ini, untuk masa depan yang lebih baik.</p>
        </div>

        <div>
            <h4>Navigasi</h4>
            <ul>
                <li><a href="dashboard.php">Beranda</a></li>
                <li><a href="#">Politik</a></li>
                <li><a href="#">Ekonomi</a></li>
                <li><a href="#">Teknologi</a></li>
                <li><a href="#">Internasional</a></li>
                <li><a href="#">Olahraga</a></li>
            </ul>
        </div>

        <div>
            <h4>Tentang Kami</h4>
            <ul>
                <li><a href="#">Kontak</a></li>
                <li><a href="#">Instagram</a></li>
                <li><a href="#">Twitter</a></li>
                <li><a href="#">Whatsapp</a></li>
            </ul>
        </div>

        <div>
            <h4>Newsletter</h4>
            <p>Dapatkan berita terbaru langsung ke email Anda.</p>
            <form class="newsletter" onsubmit="return false;">
                <input type="email" placeholder="Masukkan email Anda">
                <button type="submit">&rarr;</button>
            </form>
        </div>
    </div>

    <div class="footer-bawah">
        <span>&copy; 2026 The Indonesian News. Semua hak dilindungi.</span>
        <span>Dibuat dengan &hearts; untuk pembaca.</span>
    </div>
</footer>

</body>
</html>