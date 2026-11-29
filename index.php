<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Aldi News</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      font-family: 'Segoe UI', sans-serif;
      background-color: #121212;
      color: #e0e0e0;
    }

    .container-fluid {
      flex: 1;
    }

    .header-top {
      display: flex;
      align-items: center;
      padding: 10px 20px;
      background-color: #1e1e1e;
      border-bottom: 1px solid #333;
    }

    .header-logo {
      width: 70px;
      height: 70px;
      object-fit: contain;
    }

    .company-name {
      flex: 1;
      text-align: center;
      font-size: 2.5rem;
      font-weight: bold;
      color: #b5a76b;
      text-shadow: 1px 1px #000;
    }

    .main-nav {
      background-color: #2a2a2a;
      border-top: 1px solid #444;
      border-bottom: 1px solid #444;
    }

    .main-nav .nav-link {
      color: #cccccc;
      padding: 10px 15px;
    }

    .main-nav .nav-link.active {
      color: #ffffff;
      font-weight: bold;
      text-decoration: underline;
    }

    .main-nav .nav-item:not(:last-child) {
      border-right: 1px solid #444;
    }

    .main-content {
      padding: 30px;
      background-color: #1e1e1e;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(255,255,255,0.05);
    }

    .sidebar {
      border-right: 1px solid #333;
      padding: 20px;
      background-color: #1e1e1e;
    }

    .list-group-item {
      background-color: #2a2a2a;
      border: none;
      color: #e0e0e0;
    }

    .list-group-item.text-muted {
      color: #888;
    }

    .list-group-item a {
      color: #0d6efd;
    }

    .footer {
      background-color: #1e1e1e;
      padding: 10px;
      text-align: center;
      font-size: 0.9rem;
      color: #aaa;
    }

    .nav-link:hover {
      color: #ffffff !important;
    }

    .sidebar-link {
      color: #fcd34d !important;
      font-weight: 500;
      transition: all 0.3s ease;
      display: inline-block;
    }

    .sidebar-link:hover {
      color: #ffffff !important;
      transform: scale(1.05);
      text-decoration: none;
    }

    hr.menu-separator {
      margin: 0;
      border: none;
      border-top: 1px solid #444;
    }
  </style>
</head>
<body>

<!-- Header -->
<div class="header-top">
  <img src="img/logo/logo2.png" alt="Logo" class="header-logo me-2">
  <div class="company-name">Aldi News</div>
</div>

<!-- Navigasi -->
<nav class="main-nav">
  <ul class="nav nav-justified flex-column flex-sm-row text-center">
    <li class="nav-item">
      <a class="nav-link" href="index.php">Beranda</a>
      <hr class="menu-separator" style="margin-bottom: 1px;">
    </li>
    <li class="nav-item">
      <a class="nav-link" href="profil.php">Profil</a>
      <hr class="menu-separator">
    </li>
    <li class="nav-item">
      <a class="nav-link" href="visi_misi.php">Visi & Misi</a>
      <hr class="menu-separator">
    </li>
    <li class="nav-item">
      <a class="nav-link" href="produk.php">Layanan Kami</a>
      <hr class="menu-separator">
    </li>
    <li class="nav-item">
      <a class="nav-link" href="kontak.php">Kontak</a>
      <hr class="menu-separator">
    </li>
    <li class="nav-item">
      <a class="nav-link active" href="tentang_kami.php">Tentang Kami</a>
      <hr class="menu-separator">
    </li>
  </ul>
</nav>

<!-- Konten & Sidebar -->
<div class="container-fluid mt-4">
  <div class="row">
    <!-- Sidebar kiri -->
    <div class="col-lg-2 sidebar">
      <?php
        require_once __DIR__ . '/koneksi/koneksi.php';
        $query = "SELECT id, judul FROM artikel ORDER BY tanggal_dibuat DESC";
        $hasil = $koneksi->query($query);
      ?>

      <!-- Dropdown Artikel -->
      <div class="mb-4">
        <button class="btn btn-primary w-100" type="button" data-bs-toggle="collapse" data-bs-target="#artikelCollapse">
          Artikel Terbaru
        </button>
        <div class="collapse mt-2 show" id="artikelCollapse">
          <ol class="list-group list-group-numbered">
            <?php if ($hasil->num_rows > 0): ?>
              <?php while ($row = $hasil->fetch_assoc()): ?>
                <li class="list-group-item">
                  <a href="artikel.php?id=<?= $row['id']; ?>" target="_blank" class="text-decoration-none">
                    <?= htmlspecialchars($row['judul']); ?>
                  </a>
                </li>
              <?php endwhile; ?>
            <?php else: ?>
              <li class="list-group-item text-muted">Belum ada artikel</li>
            <?php endif; ?>
          </ol>
        </div>
      </div>

      <!-- Menu Tambahan -->
      <div class="nav flex-column">
        <a href="galeri.php" class="nav-link sidebar-link">Galeri Kegiatan</a>
        <a href="foto_klien.php" class="nav-link sidebar-link">Foto Klien</a>
        <a href="masuk.php" class="nav-link sidebar-link mt-3">Masuk</a>
        <a href="daftar.php" class="nav-link sidebar-link">Daftar</a>
      </div>
    </div>

    <!-- Konten utama -->
    <div class="col-lg-10">
      <div class="main-content">
        <h4 class="mb-3">Selamat datang di Aldi News</h4>
        <p>Media digital terpercaya yang hadir dengan berita faktual, berimbang, dan aktual.
        Mengusung semangat jurnalisme modern yang independen dan bertanggung jawab.</p>
        <p>Didirikan pada tahun 2024</p>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="footer">
  Design by Aldi Syahdani &copy; <?= date('Y'); ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
