<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('location: ../../login.php');
    exit;
}

require_once '../../../model/kategori.php';
$kategori = new Kategori();

$error = '';
$nama  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = strtoupper(trim($_POST['nama'] ?? ''));

    if ($nama === '') {
        $error = 'Nama kategori wajib diisi.';
    } else {
        $kategori->tambah($nama);
        header('location: kelola-kategori.php?pesan=tambah');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori - The Indonesian News</title>
    <link rel="stylesheet" href="../../../css/style.css">
    <link rel="stylesheet" href="../../../css/admin.css">
</head>
<body>

<?php $base = '../'; require __DIR__ . '../../../Nav/navbar.php'; ?>

<div class="admin-bar">
    <a href="kelola-kategori.php" class="btn-kelola">&larr; Kembali ke Kelola Kategori</a>
</div>

<main class="admin-wrap">
    <h2 class="admin-title">Tambah Kategori</h2>
    <p class="admin-sub">Masukkan nama kategori baru.</p>

    <?php if ($error): ?>
        <div class="alert gagal"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <section class="admin-card">
        <form method="post" action="create-kategori.php" class="admin-form">
            <label for="nama">Nama Kategori</label>
            <input type="text" id="nama" name="nama" maxlength="50"
                   value="<?= htmlspecialchars($nama) ?>" placeholder="Contoh: KESEHATAN" required>

            <div class="form-aksi">
                <button type="submit" class="btn-simpan">Simpan Kategori</button>
                <a href="kelola-kategori.php" class="btn-batal">Batal</a>
            </div>
        </form>
    </section>
</main>

</body>
</html>