<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('location: login.php');
    exit;
}

require_once '../model/berita.php';
$berita = new Berita();
$semua  = $berita->semua();

$utama    = $semua[0] ?? null;
$trending = array_slice($semua, 0, 5);     // slider + Latest Update
$lainnya  = array_slice($semua, 1);
$besar    = array_slice($lainnya, 0, 3);
$kecil    = array_slice($lainnya, 3);

$total   = count($semua);
$hariIni = count(array_filter($semua, fn($b) => $b['tanggal'] === date('Y-m-d')));

$gambarFallback = '../images/pupupapa.jpg';

function gambarBeritaAdmin($gambar, $fallback)
{
    return !empty($gambar) ? '../uploads/berita/' . htmlspecialchars($gambar) : $fallback;
}

function ringkasAdmin($teks, $panjang = 180)
{
    $teks = trim(strip_tags($teks));
    return mb_strlen($teks) > $panjang ? mb_substr($teks, 0, $panjang) . '...' : $teks;
}
?>
<!DOCTYPE html>
<html lang="id">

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
<?php $base = '../'; require __DIR__ . '/Nav/navbar.php'; ?>

<!-- BAR ADMIN -->
<div class="admin-bar">
    <div class="admin-info">
        <span class="admin-badge">Admin</span>
        <span><?= htmlspecialchars($_SESSION['email'] ?? 'bagas@gmail.com') ?></span>
        <span class="admin-stat"><strong><?= $total ?></strong> berita</span>
        <span class="admin-stat"><strong><?= $hariIni ?></strong> hari ini</span>
    </div>
    <div class="admin-tombol">
        <a href="CRUD/create-berita.php" class="btn-kelola btn-utama">+ Tambah Berita</a>
        <a href="CRUD/kelola-berita.php" class="btn-kelola">Kelola Berita</a>
        <a href="../index.php" class="btn-kelola">Lihat Situs</a>
    </div>
</div>

<!-- HERO SLIDER + LATEST UPDATE -->
<div class="hero-wrap">

    <div class="hero-slider" data-slider>
        <?php if (!empty($trending)): ?>
            <?php foreach ($trending as $i => $s): ?>
                <section class="Hero slide<?= $i === 0 ? ' aktif' : '' ?>">
                    <div class="hero-img">
                        <img src="<?= gambarBeritaAdmin($s['gambar'], $gambarFallback) ?>" alt="">
                    </div>

                    <div class="hero-text">
                        <span class="tag">Terbaru</span>
                        <h1><?= htmlspecialchars($s['judul']) ?></h1>
                        <p><?= htmlspecialchars(ringkasAdmin($s['isi'])) ?></p>
                        <div class="date"><?= date('d M Y', strtotime($s['tanggal'])) ?></div>
                        <a href="../berita-detail.php?id=<?= (int) $s['id_berita'] ?>" class="button">Baca Selengkapnya</a>

                        <div class="admin-aksi-hero">
                            <a href="CRUD/edit-berita.php?id=<?= (int) $s['id_berita'] ?>" class="btn-kelola">Edit</a>
                            <form method="post" action="CRUD/delete-berita.php"
                                  onsubmit="return confirm('Hapus berita ini?');">
                                <input type="hidden" name="id_berita" value="<?= (int) $s['id_berita'] ?>">
                                <button type="submit" class="btn-hapus">Hapus</button>
                            </form>
                        </div>
                    </div>
                </section>
            <?php endforeach; ?>

            <?php if (count($trending) > 1): ?>
                <div class="hero-dots">
                    <?php foreach ($trending as $i => $s): ?>
                        <button type="button" class="hero-dot<?= $i === 0 ? ' aktif' : '' ?>"
                                aria-label="Tampilkan berita <?= $i + 1 ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <section class="Hero slide aktif">
                <div class="hero-text">
                    <span class="tag">Terbaru</span>
                    <h1>Belum ada berita</h1>
                    <p>Tambahkan berita lewat tombol <strong>+ Tambah Berita</strong> di atas.</p>
                </div>
            </section>
        <?php endif; ?>
    </div>

    <aside class="trending">
        <h2>Latest Update</h2>
        <ol>
            <?php foreach ($trending as $t): ?>
                <li>
                    <a href="../berita-detail.php?id=<?= (int) $t['id_berita'] ?>">
                        <?= htmlspecialchars($t['judul']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ol>
    </aside>

</div>

<!-- DAFTAR BERITA: dua baris yang bisa digeser -->
<?php if (!empty($lainnya)): ?>
<section class="berita">
    <h2>Berita Lainnya</h2>

    <?php foreach (['besar' => $besar, 'kecil' => $kecil] as $jenis => $grup): ?>
        <?php if (!empty($grup)): ?>
            <div class="berita-box strip row-<?= $jenis ?>">
                <?php foreach ($grup as $b): ?>
                    <div class="berita-item">
                        <div class="admin-aksi-kartu">
                            <a href="CRUD/edit-berita.php?id=<?= (int) $b['id_berita'] ?>">Edit</a>
                            <form method="post" action="CRUD/delete-berita.php"
                                  onsubmit="return confirm('Hapus berita ini?');">
                                <input type="hidden" name="id_berita" value="<?= (int) $b['id_berita'] ?>">
                                <button type="submit" class="hapus">Hapus</button>
                            </form>
                        </div>

                        <div class="placeholder">
                            <img src="<?= gambarBeritaAdmin($b['gambar'], $gambarFallback) ?>" alt="">
                        </div>

                        <div class="berita-body">
                            <span class="kategori"><?= htmlspecialchars($b['kategori']) ?></span>
                            <h3><a href="../berita-detail.php?id=<?= (int) $b['id_berita'] ?>"><?= htmlspecialchars($b['judul']) ?></a></h3>
                            <div class="meta"><?= date('d M Y', strtotime($b['tanggal'])) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</section>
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

<script src="../js/hero-slider.js"></script>
<script>
document.querySelectorAll('.berita-box.strip').forEach(function (strip) {
    const base = Array.from(strip.children);
    if (!base.length) return;
    const n = base.length;
    let period = 0;

    const wrap = document.createElement('div');
    wrap.className = 'strip-wrap';
    strip.parentNode.insertBefore(wrap, strip);
    wrap.appendChild(strip);

    const kiri = document.createElement('button');
    kiri.className = 'strip-nav kiri';
    kiri.innerHTML = '&#8249;';
    kiri.setAttribute('aria-label', 'Geser ke kiri');

    const kanan = document.createElement('button');
    kanan.className = 'strip-nav kanan';
    kanan.innerHTML = '&#8250;';
    kanan.setAttribute('aria-label', 'Geser ke kanan');

    wrap.appendChild(kiri);
    wrap.appendChild(kanan);

    function gapStrip() {
        return parseFloat(getComputedStyle(strip).columnGap) || 0;
    }

    function bangun() {
        strip.classList.add('loop');

        strip.innerHTML = '';
        base.forEach(el => strip.appendChild(el.cloneNode(true)));
        const gap = gapStrip();
        const kids = Array.from(strip.children);
        const rawW = kids[n - 1].getBoundingClientRect().right - kids[0].getBoundingClientRect().left;

        const k = Math.max(1, Math.ceil((strip.clientWidth + gap) / (rawW + gap)));

        strip.innerHTML = '';
        for (let g = 0; g < 3; g++) {
            for (let r = 0; r < k; r++) {
                base.forEach(el => strip.appendChild(el.cloneNode(true)));
            }
        }

        const all = strip.children;
        period = all[k * n].getBoundingClientRect().left - all[0].getBoundingClientRect().left;
        strip.scrollLeft = period;
    }

    strip.addEventListener('scroll', function () {
        if (!period) return;
        if (strip.scrollLeft < period) {
            strip.scrollLeft += period;
        } else if (strip.scrollLeft >= period * 2) {
            strip.scrollLeft -= period;
        }
    });

    let isDown = false, startX = 0, startLeft = 0, moved = false;

    strip.addEventListener('pointerdown', function (e) {
        if (e.pointerType !== 'mouse') return;
        isDown = true;
        moved = false;
        startX = e.clientX;
        startLeft = strip.scrollLeft;
        strip.classList.add('dragging');
    });

    window.addEventListener('pointermove', function (e) {
        if (!isDown) return;
        const dx = e.clientX - startX;
        if (Math.abs(dx) > 4) moved = true;
        strip.scrollLeft = startLeft - dx;
    });

    window.addEventListener('pointerup', function () {
        if (!isDown) return;
        isDown = false;
        strip.classList.remove('dragging');
    });

    strip.addEventListener('click', function (e) {
        if (moved) {
            e.preventDefault();
            e.stopPropagation();
        }
    }, true);

    strip.addEventListener('wheel', function (e) {
        if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) {
            strip.scrollLeft += e.deltaX;
            e.preventDefault();
        }
    }, { passive: false });

    const langkah = () => strip.firstElementChild.getBoundingClientRect().width + gapStrip();
    kiri.addEventListener('click', () => strip.scrollBy({ left: -langkah(), behavior: 'smooth' }));
    kanan.addEventListener('click', () => strip.scrollBy({ left: langkah(), behavior: 'smooth' }));

    let timer;
    window.addEventListener('resize', function () {
        clearTimeout(timer);
        timer = setTimeout(bangun, 200);
    });

    bangun();
});
</script>

</body>
</html>