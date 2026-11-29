<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin'])) {
    header("Location: ../../masuk.php");
    exit;
}

require_once __DIR__ . '/../../koneksi/koneksi.php';
require_once __DIR__ . '/../../controllers/ArtikelController.php';

$controller = new ArtikelController($koneksi);
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$artikel = $controller->ambilById($id);
if ($artikel && !empty($artikel['gambar'])) {
    $gambarPath = __DIR__ . "/../../uploads/" . $artikel['gambar'];
    if (file_exists($gambarPath)) {
        unlink($gambarPath); // Hapus file gambar fisik dari uploads
    }
}

$controller->hapusArtikel($id);
header("Location: index.php?status=deleted");
exit;
