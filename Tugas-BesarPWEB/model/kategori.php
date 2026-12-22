<?php
require_once 'Connection.php';

class Kategori extends Connection
{
    private $conn;

    public function __construct()
    {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function semua()
    {
        $result = $this->conn->query("SELECT * FROM kategori ORDER BY id_kategori");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function tambah($nama)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama) VALUES (?)");
        $stmt->bind_param("s", $nama);
        return $stmt->execute();
    }
    public function ambil($id)
{
    $stmt = $this->conn->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
}