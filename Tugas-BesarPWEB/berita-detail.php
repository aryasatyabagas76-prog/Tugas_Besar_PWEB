<?php
require_once 'model/berita.php';
$berita = new Berita();

$menuKategori = ['POLITIK', 'EKONOMI', 'TEKNOLOGI', 'INTERNASIONAL', 'OLAHRAGA'];
$gambarFallback = 'images/pupupapa.jpg';

$id      = (int) ($_GET['id'] ?? 0);
$artikel = $id > 0 ? $berita->ambil($id) : null;

if ($artikel) {
    // Berita terkait: 3 berita lain, diutamakan kategori yang sama
    $semua = $berita->semua();
    $lain  = array_values(array_filter($semua, fn($b) => (int) $b['id_berita'] !== $id));
    usort($lain, fn($a, $b) => ($b['kategori'] === $artikel['kategori'])
                             <=> ($a['kategori'] === $artikel['kategori']));
    $terkait = array_slice($lain, 0, 3);
} else {
    $terkait = [];
}

function gambarArtikel($gambar, $fallback)
{
    return !empty($gambar) ? 'uploads/berita/' . htmlspecialchars($gambar) : $fallback;
}

function labelKategori($k)
{
    return ucfirst(strtolower($k));
}

function estimasiMenit($teks)
{
    $kata = str_word_count(strip_tags($teks));
    return max(1, (int) ceil($kata / 200));
}

// Pisahkan paragraf berdasarkan baris kosong
function paragrafArtikel($teks)
{
    $html = '';
    foreach (preg_split('/\R\s*\R/', trim($teks)) as $p) {
        $p = trim($p);
        if ($p !== '') {
            $html .= '<p>' . nl2br(htmlspecialchars($p)) . '</p>';
        }
    }
    return $html;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $artikel ? htmlspecialchars($artikel['judul']) . ' - ' : '' ?>The Indonesian News</title>
    <link rel="stylesheet" href="css/style.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;600&display=swap"
        rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<header class="Navbar">
    <button class="menu-btn" aria-label="Buka menu">☰</button>

    <div class="brand">
        <h1><a href="index.php">The Indonesian News</a></h1>
    </div>

    <div class="Login">
        <a href="admin/login.php" class="login-btn">Login</a>
    </div>

    <nav class="nav-menu">
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <?php foreach ($menuKategori as $k): ?>
                <li><a href="index.php?kategori=<?= urlencode($k) ?>"><?= htmlspecialchars(labelKategori($k)) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>


<a href="index.php" class="button-gelap">Kembali ke Beranda</a>
<?php if (!$artikel): ?>

    <main class="artikel-kosong">
        <h1>Berita tidak ditemukan</h1>
        <p>Berita yang Anda cari mungkin sudah dihapus atau alamatnya salah.</p>
        <a href="index.php" class="button-gelap">Kembali ke Beranda</a>
    </main>

<?php else: ?>

    <main class="artikel-wrap">

        <header class="artikel-head">
            <span class="artikel-kategori"><?= htmlspecialchars(labelKategori($artikel['kategori'])) ?></span>
            <h1 class="artikel-judul"><?= htmlspecialchars($artikel['judul']) ?></h1>
            <div class="artikel-meta">
                <span>Redaksi The Indonesian News</span>
                <span class="titik">•</span>
                <span><?= date('d M Y', strtotime($artikel['tanggal'])) ?></span>
                <span class="titik">•</span>
                <span><?= estimasiMenit($artikel['isi']) ?> min baca</span>
            </div>
        </header>

        <figure class="artikel-cover">
            <img src="<?= gambarArtikel($artikel['gambar'], $gambarFallback) ?>"
                 alt="<?= htmlspecialchars($artikel['judul']) ?>">
        </figure>

        <article class="artikel-isi">
            <?= paragrafArtikel($artikel['isi']) ?>
        </article>

        <?php if (!empty($terkait)): ?>
        <section class="artikel-terkait">
            <h2>Berita Terkait</h2>
            <div class="terkait-grid">
                <?php foreach ($terkait as $t): ?>
                    <a href="berita-detail.php?id=<?= (int) $t['id_berita'] ?>" class="terkait-item">
                        <div class="terkait-gambar">
                            <img src="<?= gambarArtikel($t['gambar'], $gambarFallback) ?>" alt="">
                        </div>
                        <span class="artikel-kategori"><?= htmlspecialchars(labelKategori($t['kategori'])) ?></span>
                        <h3><?= htmlspecialchars($t['judul']) ?></h3>
                        <div class="meta"><?= date('d M Y', strtotime($t['tanggal'])) ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

    </main>

<?php endif; ?>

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
                <li><a href="index.php">Beranda</a></li>
                <?php foreach ($menuKategori as $k): ?>
                    <li><a href="index.php?kategori=<?= urlencode($k) ?>"><?= htmlspecialchars(labelKategori($k)) ?></a></li>
                <?php endforeach; ?>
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