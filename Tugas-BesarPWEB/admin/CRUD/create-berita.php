<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('location: ../login.php');
    exit;
}

require_once '../../model/berita.php';
$berita = new Berita();

$error = '';
$kategoriList = ['POLITIK', 'EKONOMI', 'TEKNOLOGI', 'INTERNASIONAL', 'OLAHRAGA'];

$judul    = '';
$kategori = '';
$isi      = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul    = trim($_POST['judul'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $isi      = trim($_POST['isi'] ?? '');

    if ($judul === '' || $kategori === '' || $isi === '') {
        $error = 'Judul, kategori, dan isi berita wajib diisi.';
    } elseif (!in_array($kategori, $kategoriList, true)) {
        $error = 'Kategori tidak valid.';
    } else {
        [$gambar, $errGambar] = $berita->uploadGambar($_FILES['gambar'] ?? null);

        if ($errGambar) {
            $error = $errGambar;
        } else {
            $berita->tambah($judul, $kategori, $isi, date('Y-m-d'), $gambar);
            header('location: kelola-berita.php?pesan=tambah');
            exit;
        }
    }
}
?>

<!-- Navbar -->
<?php $base = '../'; require __DIR__ . '/../Nav/navbar.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita - The Indonesian News</title>
    <link rel="stylesheet" href="../../css/admin.css">
    <link rel="stylesheet" href="../../css/style.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;600&display=swap"
        rel="stylesheet">
</head>

<body>


<div class="admin-bar">
    <a href="kelola-berita.php" class="btn-kelola">&larr; Kembali ke Kelola Berita</a>
</div>

<main class="admin-wrap">
    <h2 class="admin-title">Tambah Berita</h2>
    <p class="admin-sub"></p>

    <?php if ($error): ?>
        <div class="alert gagal"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <section class="admin-card">
<form method="post" action="../../admin/CRUD/create-berita.php" class="admin-form" enctype="multipart/form-data">
            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($judul) ?>"
                   placeholder="Masukkan judul berita" required>

            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih kategori --</option>
                <?php foreach ($kategoriList as $k): ?>
                    <option value="<?= $k ?>" <?= $kategori === $k ? 'selected' : '' ?>><?= $k ?></option>
                <?php endforeach; ?>
            </select>
            <label for="gambar">Gambar</label>
            <input type="file" id="gambar" name="gambar" accept="image/*">
            <p class="form-hint">Format JPG, PNG, WEBP, atau GIF. Maksimal 2 MB. Boleh dikosongkan.</p>

            <label for="isi">Isi Berita</label>
            <textarea id="isi" name="isi" rows="8" placeholder="Tulis isi berita di sini"
                      required><?= htmlspecialchars($isi) ?></textarea>

            <div class="form-aksi">
                <button type="submit" class="btn-simpan">Simpan Berita</button>
                <a href="../../admin/CRUD/kelola-berita.php" class="btn-batal">Batal</a>
            </div>
        </form>
    </section>
</main>

</body>
</html>