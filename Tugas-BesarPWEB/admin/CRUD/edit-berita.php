<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('location: ../login.php');
    exit;
}

require_once '../../model/berita.php';
$berita = new Berita();

$error = '';
$id    = (int) ($_POST['id_berita'] ?? $_GET['id'] ?? 0);

$data = $id > 0 ? $berita->ambil($id) : null;
if (!$data) {
    header('location: kelola-berita.php');
    exit;
}

$judul    = $data['judul'];
$kategori = $data['kategori'];
$isi      = $data['isi'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul    = trim($_POST['judul'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $isi      = trim($_POST['isi'] ?? '');

    if ($judul === '' || $kategori === '' || $isi === '') {
        $error = 'Judul, kategori, dan isi berita wajib diisi.';
    } elseif (!in_array($kategori, KATEGORI_BERITA, true)) {
        $error = 'Kategori tidak valid.';
    } else {
        [$gambarBaru, $errGambar] = $berita->uploadGambar($_FILES['gambar'] ?? null);

        if ($errGambar) {
            $error = $errGambar;
        } else {
            // Pakai gambar baru jika ada, kalau tidak pakai gambar lama
            $gambarSimpan = $gambarBaru ?? $data['gambar'];

            $berita->ubah($id, $judul, $kategori, $isi, $data['tanggal'], $gambarSimpan);

            // File lama dihapus SETELAH database berhasil diubah
            if ($gambarBaru !== null && !empty($data['gambar'])) {
                $berita->hapusGambar($data['gambar']);
            }

            header('location: kelola-berita.php?pesan=ubah');
            exit;
        }
    }
}
?>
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

<!-- Navbar -->
<?php $base = '../'; require __DIR__ . '/../Nav/navbar.php'; ?>

<!-- BAR ADMIN -->
<div class="admin-bar">
    <a href="kelola-berita.php" class="btn-kelola">&larr; Kembali ke Kelola Berita</a>
</div>

<main class="admin-wrap">
    <h2 class="admin-title">Edit Berita</h2>
    <p class="admin-sub">Ubah isi berita, lalu simpan perubahan.</p>

    <?php if ($error): ?>
        <div class="alert gagal"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <section class="admin-card">
        <form method="post" action="edit-berita.php" class="admin-form" enctype="multipart/form-data">
            <input type="hidden" name="id_berita" value="<?= $id ?>">

            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($judul) ?>" required>

            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih kategori --</option>
                <?php foreach (KATEGORI_BERITA as $k): ?>
                    <option value="<?= $k ?>" <?= $kategori === $k ? 'selected' : '' ?>><?= $k ?></option>
                <?php endforeach; ?>
            </select>

            <label for="gambar">Gambar</label>
            <?php if (!empty($data['gambar'])): ?>
                <img src="../../uploads/berita/<?= htmlspecialchars($data['gambar']) ?>" class="preview-gambar" alt="">
                <p class="form-hint">Gambar saat ini. Pilih file baru hanya jika ingin menggantinya.</p>
            <?php else: ?>
                <p class="form-hint">Belum ada gambar.</p>
            <?php endif; ?>
            <input type="file" id="gambar" name="gambar" accept="image/*">
            <p class="form-hint">Format JPG, PNG, WEBP, atau GIF. Maksimal 2 MB.</p>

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