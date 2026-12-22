<?php

require_once 'Connection.php';

// Satu-satunya daftar kategori. Kalau ada kategori baru, ubah di sini saja.
const KATEGORI_BERITA = ['POLITIK', 'EKONOMI', 'TEKNOLOGI', 'INTERNASIONAL', 'OLAHRAGA'];

class Berita extends Connection
{
    private $conn;

    public function __construct()
    {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function semua()
{
    $result = $this->conn->query(
        "SELECT b.*, k.nama AS kategori FROM berita b
         LEFT JOIN kategori k ON k.id_kategori = b.id_kategori
         ORDER BY b.tanggal DESC, b.id_berita DESC"
    );
    return $result->fetch_all(MYSQLI_ASSOC);
}

    public function ambil($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM berita WHERE id_berita = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambah($judul, $kategori, $isi, $tanggal, $gambar)
    {
        $stmt = $this->conn->prepare("INSERT INTO berita (judul, kategori, isi, tanggal, gambar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $kategori, $isi, $tanggal, $gambar);
        return $stmt->execute();
    }

    public function ubah($id, $judul, $kategori, $isi, $tanggal, $gambar)
    {
        $stmt = $this->conn->prepare("UPDATE berita SET judul = ?, kategori = ?, isi = ?, tanggal = ?, gambar = ? WHERE id_berita = ?");
        $stmt->bind_param("sssssi", $judul, $kategori, $isi, $tanggal, $gambar, $id);
        return $stmt->execute();
    }

    public function hapus($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM berita WHERE id_berita = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function uploadGambar($file)
    {
        if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [null, 'Upload gambar gagal (kode ' . $file['error'] . ').'];
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            return [null, 'Format gambar harus JPG, PNG, WEBP, atau GIF.'];
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            return [null, 'Ukuran gambar maksimal 2 MB.'];
        }
        if (@getimagesize($file['tmp_name']) === false) {
            return [null, 'File yang dipilih bukan gambar yang valid.'];
        }

        $folder = __DIR__ . '/../uploads/berita/';
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $nama = bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $folder . $nama)) {
            return [null, 'Gagal menyimpan gambar ke server.'];
        }
        return [$nama, null];
    }

    public function hapusGambar($nama)
    {
        if (!$nama) {
            return;
        }
        $path = __DIR__ . '/../uploads/berita/' . basename($nama);
        if (is_file($path)) {
            unlink($path);
        }
    }
}