<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - The Indonesian News</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/style.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;600&display=swap"
        rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<header class="Navbar">
    <div class="brand">
        <h1>The Indonesian News</h1>
    </div>

    <div class="Login">
        <a href="login.php" class="login-btn">Logout</a>
    </div>

    <nav class="nav-menu">
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="#form-tambah">Tambah Berita</a></li>
            <li><a href="../index.php">Lihat Situs</a></li>
        </ul>
    </nav>
</header>

<main class="admin-wrap">
    <h2 class="admin-title">Dashboard Admin</h2>
    <p class="admin-sub">Kelola berita The Indonesian News dari sini.</p>

    <!-- Ringkasan -->
    <section class="admin-card">
        <h3>Ringkasan</h3>
        <div class="ringkasan">
            <div class="stat">
                <span class="stat-angka">4</span>
                <span class="stat-label">Total Berita</span>
            </div>
            <div class="stat">
                <span class="stat-angka">1</span>
                <span class="stat-label">Berita Hari Ini</span>
            </div>
            <div class="stat">
                <span class="stat-angka">5</span>
                <span class="stat-label">Kategori</span>
            </div>
        </div>
    </section>

    <!-- Form tambah berita -->
    <section class="admin-card" id="form-tambah">
        <h3>Tambah Berita</h3>
        <form class="admin-form" onsubmit="return false;">
            <label for="judul">Judul</label>
            <input type="text" id="judul" placeholder="Masukkan judul berita">

            <label for="kategori">Kategori</label>
            <select id="kategori">
                <option value="">-- Pilih kategori --</option>
                <option>POLITIK</option>
                <option>EKONOMI</option>
                <option>TEKNOLOGI</option>
                <option>INTERNASIONAL</option>
                <option>OLAHRAGA</option>
            </select>

            <label for="isi">Isi Berita</label>
            <textarea id="isi" rows="6" placeholder="Tulis isi berita di sini"></textarea>

            <button type="button" class="btn-tambah">Simpan Berita</button>
        </form>
    </section>

    <!-- Daftar berita -->
    <section class="admin-card">
        <h3>Daftar Berita</h3>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Fufufafa Adalah Gibran?! Banyak Orang Berspekulasi Bahwa Fufufafa Adalah Gibran</td>
                    <td><span class="kategori">POLITIK</span></td>
                    <td>12 Okt 2026</td>
                    <td><button type="button" class="btn-hapus">Hapus</button></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Rupiah Menguat Di Tahun 2027! Apakah ini saatnya?!</td>
                    <td><span class="kategori">EKONOMI</span></td>
                    <td>12 Okt 2026</td>
                    <td><button type="button" class="btn-hapus">Hapus</button></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Cristiano Ronaldo, Messi, Dan Neymar jr Berkunjung ke sebuah Warung Nasi Di Cianjur!</td>
                    <td><span class="kategori">INTERNASIONAL</span></td>
                    <td>12 Okt 2026</td>
                    <td><button type="button" class="btn-hapus">Hapus</button></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Startup Lokal Hadirkan Solusi AI untuk Pendidikan</td>
                    <td><span class="kategori">TEKNOLOGI</span></td>
                    <td>12 Okt 2026</td>
                    <td><button type="button" class="btn-hapus">Hapus</button></td>
                </tr>
            </tbody>
        </table>
    </section>
</main>

</body>
</html>