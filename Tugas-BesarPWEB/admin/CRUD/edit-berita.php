<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('location: login.php');
    exit;
}

require_once '../../model/berita.php';
$berita = new Berita();

$kategoriList = ['POLITIK', 'EKONOMI', 'TEKNOLOGI', 'INTERNASIONAL', 'OLAHRAGA'];
$error = '';

$id = (int) ($_POST['id_berita'] ?? $_GET['id'] ?? 0);

$data = $id > 0 ? $berita->ambil($id) : null;
if (!$data) {
    header('location: kelola-berita.php');
    exit;
}

$judul    = $data['judul'];
$kategori = $data['kategori'];
$isi      = $data['isi'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul    = trim($_POST['judul'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $isi      = trim($_POST['isi'] ?? '');

    if ($judul === '' || $kategori === '' || $isi === '') {
        $error = 'Judul, kategori, dan isi berita wajib diisi.';
    } elseif (!in_array($kategori, $kategoriList, true)) {
        $error = 'Kategori tidak valid.';
    } else {
        $berita->ubah($id, $judul, $kategori, $isi, $data['tanggal']);
        header('location: kelola-berita.php?pesan=ubah');
        exit;
    }
}
?>
<!-- Navbar -->
<?php $base = ''; require __DIR__ . '../../Nav/navbar.php'; ?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita - The Indonesian News</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/admin.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;600&display=swap"
        rel="stylesheet">
</head>

<body>

<!-- BAR ATMIN -->
<div class="admin-bar">
    <a href="kelola-berita.php" class="btn-kelola">&larr; Kembali ke Kelola Berita</a>
</div>

<main class="admin-wrap">
    <h2 class="admin-title">Edit Berita</h2>
    <p class="admin-sub"></p>

    <?php if ($error): ?>
        <div class="alert gagal"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <section class="admin-card">
        <form method="post" action="edit-berita.php" class="admin-form">
            <input type="hidden" name="id_berita" value="<?= $id ?>">

            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($judul) ?>" required>

            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <?php foreach ($kategoriList as $k): ?>
                    <option value="<?= $k ?>" <?= $kategori === $k ? 'selected' : '' ?>><?= $k ?></option>
                <?php endforeach; ?>
            </select>

            <label for="isi">Isi Berita</label>
            <textarea id="isi" name="isi" rows="8" required><?= htmlspecialchars($isi) ?></textarea>

            <div class="form-aksi">
                <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                <a href="kelola-berita.php" class="btn-batal">Batal</a>
            </div>
        </form>
    </section>
</main>

</body>
</html>