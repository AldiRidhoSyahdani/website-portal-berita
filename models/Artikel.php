<?php
class Artikel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        $sql = "SELECT * FROM artikel ORDER BY tanggal_dibuat DESC";
        return $this->conn->query($sql);
    }

    public function insert($judul, $isi, $gambar = null) {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi, gambar, tanggal_dibuat) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $judul, $isi, $gambar);
        return $stmt->execute();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $judul, $isi, $gambar = null) {
        if ($gambar) {
            $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ?, gambar = ? WHERE id = ?");
            $stmt->bind_param("sssi", $judul, $isi, $gambar, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
            $stmt->bind_param("ssi", $judul, $isi, $id);
        }
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
