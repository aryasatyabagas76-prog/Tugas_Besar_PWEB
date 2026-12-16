<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('location: ../login.php');
    exit;
}

require_once '../../model/berita.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) ($_POST['id_berita'] ?? 0);

    if ($id > 0) {
        $berita = new Berita();
        $data = $berita->ambil($id);

        if ($data) {
            $berita->hapusGambar($data['gambar']);
            $berita->hapus($id);
        }

        header('location: kelola-berita.php?pesan=hapus');
        exit;
    }
}

header('location: kelola-berita.php');
exit;