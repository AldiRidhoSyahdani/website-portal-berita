<?php
require_once __DIR__ . '/../koneksi/koneksi.php';
require_once __DIR__ . '/../models/Artikel.php';

class ArtikelController {
    private $artikel;

    public function __construct($koneksi) {
        $this->artikel = new Artikel($koneksi);
    }

    public function tampilkanSemua() {
        return $this->artikel->getAll();
    }

    public function simpanArtikel($judul, $isi, $gambar) {
        return $this->artikel->insert($judul, $isi, $gambar);
    }

    public function ambilById($id) {
        return $this->artikel->getById($id);
    }

    public function updateArtikel($id, $judul, $isi, $gambar = null) {
        return $this->artikel->update($id, $judul, $isi, $gambar);
    }

    public function hapusArtikel($id) {
        return $this->artikel->delete($id);
    }
}
