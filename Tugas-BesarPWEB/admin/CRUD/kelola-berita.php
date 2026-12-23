<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('location: ../login.php');
    exit;
}

require_once '../../model/berita.php';
$berita = new Berita();
$daftar = $berita->semua();

$pesan = '';
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'tambah') $pesan = 'Berita berhasil ditambahkan.';
    if ($_GET['pesan'] == 'ubah')   $pesan = 'Berita berhasil diubah.';
    if ($_GET['pesan'] == 'hapus')  $pesan = 'Berita berhasil dihapus.';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - The Indonesian News</title>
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
    <a href="../dashboard.php" class="btn-kelola">&larr; Kembali ke Dashboard</a>

    <div class="admin-tombol">
        <a href="kategori/kelola-kategori.php" class="btn-kelola">Kelola Kategori</a>
        <a href="create-berita.php" class="btn-kelola btn-utama">+ Tambah Berita</a>
    </div>
</div>

<main class="admin-wrap">
    <h2 class="admin-title">Kelola Berita</h2>
    <p class="admin-sub">Tambah, ubah, atau hapus berita di sini.</p>

    <?php if ($pesan): ?>
        <div class="alert sukses"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <section class="admin-card">
        <h3>Daftar Berita (<?= count($daftar) ?>)</h3>

        <?php if (empty($daftar)): ?>
            <p>Belum ada berita. Klik <strong>+ Tambah Berita</strong> untuk memulai.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($daftar as $b): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <?php if (!empty($b['gambar'])): ?>
                                    <img src="../../uploads/berita/<?= htmlspecialchars($b['gambar']) ?>"
                                         class="thumb-berita" alt="">
                                <?php else: ?>
                                    <span class="tanpa-gambar">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($b['judul']) ?></td>
                            <td><span class="kategori"><?= htmlspecialchars($b['kategori']) ?></span></td>
                            <td><?= date('d M Y', strtotime($b['tanggal'])) ?></td>
                            <td class="aksi-cell">
                                <a href="edit-berita.php?id=<?= (int) $b['id_berita'] ?>" class="btn-edit">Edit</a>

                                <form method="post" action="delete-berita.php" class="form-inline"
                                      onsubmit="return confirm('Hapus berita ini?');">
                                    <input type="hidden" name="id_berita" value="<?= (int) $b['id_berita'] ?>">
                                    <button type="submit" class="btn-hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>

</body>
</html>