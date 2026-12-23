<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('location: ../../login.php');
    exit;
}

require_once '../../../model/kategori.php';
$kategori = new Kategori();
$daftar = $kategori->semua();

$pesan = '';
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'tambah') $pesan = 'Kategori berhasil ditambahkan.';
    if ($_GET['pesan'] == 'ubah')   $pesan = 'Kategori berhasil diubah.';
    if ($_GET['pesan'] == 'hapus')  $pesan = 'Kategori berhasil dihapus.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - The Indonesian News</title>
    <link rel="stylesheet" href="../../../css/style.css">
    <link rel="stylesheet" href="../../../css/admin.css">
</head>
<body>

<?php $base = '../'; require __DIR__ . '../../../Nav/navbar.php'; ?>

<div class="admin-bar">
    <a href="../kelola-berita.php" class="btn-kelola">&larr; Kembali ke Kelola Berita</a>
    <a href="create-kategori.php" class="btn-kelola">+ Tambah Kategori</a>
</div>

<main class="admin-wrap">
    <h2 class="admin-title">Kelola Kategori</h2>
    <p class="admin-sub">Tambah, ubah, atau hapus kategori di sini.</p>

    <?php if ($pesan): ?>
        <div class="alert sukses"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <section class="admin-card">
        <h3>Daftar Kategori (<?= count($daftar) ?>)</h3>

        <?php if (empty($daftar)): ?>
            <p>Belum ada kategori.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($daftar as $k): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><span class="kategori"><?= htmlspecialchars($k['nama']) ?></span></td>
                            <td class="aksi-cell">
                                <a href="edit-kategori.php?id=<?= (int) $k['id_kategori'] ?>" class="btn-edit">Edit</a>

                                <form method="post" action="delete-kategori.php" class="form-inline"
                                      onsubmit="return confirm('Hapus kategori ini?');">
                                    <input type="hidden" name="id_kategori" value="<?= (int) $k['id_kategori'] ?>">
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