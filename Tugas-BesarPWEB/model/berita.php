<?php

require_once 'Connection.php';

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
        $result = $this->conn->query("SELECT * FROM berita ORDER BY tanggal DESC, id_berita DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function ambil($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM berita WHERE id_berita = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambah($judul, $kategori, $isi, $tanggal)
    {
        $stmt = $this->conn->prepare("INSERT INTO berita (judul, kategori, isi, tanggal) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $judul, $kategori, $isi, $tanggal);
        return $stmt->execute();
    }

    public function ubah($id, $judul, $kategori, $isi, $tanggal)
    {
        $stmt = $this->conn->prepare("UPDATE berita SET judul = ?, kategori = ?, isi = ?, tanggal = ? WHERE id_berita = ?");
        $stmt->bind_param("ssssi", $judul, $kategori, $isi, $tanggal, $id);
        return $stmt->execute();
    }

    public function hapus($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM berita WHERE id_berita = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}