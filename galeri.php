<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Galeri Kegiatan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #121212;
      color: #e0e0e0;
      padding-top: 70px;
    }

    .carousel-caption {
      background-color: rgba(0, 0, 0, 0.6);
      padding: 1rem;
      border-radius: 10px;
    }

    .carousel-item img {
      height: 400px;
      object-fit: cover;
    }

    h2 {
      color: #ffffff;
      margin-bottom: 2rem;
    }

    .navbar-dark .navbar-nav .nav-link {
      color: #ffffff;
    }

    .navbar-dark .navbar-nav .nav-link:hover {
      color: #90caf9;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      background-color: rgba(255, 255, 255, 0.3);
      padding: 10px;
      border-radius: 50%;
    }

    .container {
      max-width: 900px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Aldi News</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container text-center">
  <h2>Galeri Kegiatan</h2>

  <?php
  $galeri = [
    [
      'gambar' => 'img/wartawan.jpg',
      'judul' => 'Peliputan Lapangan: Aksi Damai Hari Pers Nasional 2024',
      'deskripsi' => 'Tim redaksi Aldi News turun langsung meliput aksi damai dalam rangka Hari Pers Nasional yang diselenggarakan di Alun-Alun Cirebon. Kegiatan ini menjadi bukti komitmen kami dalam menyuarakan kebebasan pers dan menyajikan berita langsung dari sumber peristiwa.'
    ],
    [
      'gambar' => 'img/workshop.png',
      'judul' => 'Workshop Literasi Media di Sekolah',
      'deskripsi' => 'Aldi News menyelenggarakan edukasi literasi media kepada siswa SMA/SMK tentang membedakan berita hoaks dan fakta. Kegiatan ini juga memperkenalkan dunia jurnalistik kepada generasi muda.'
    ],
  ];
  ?>

  <div id="galeriCarousel" class="carousel slide mt-4" data-bs-ride="carousel">
    <div class="carousel-inner">
      <?php foreach ($galeri as $i => $item): ?>
        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
          <img src="<?= $item['gambar'] ?>" class="d-block w-100" alt="<?= $item['judul'] ?>">
          <div class="carousel-caption d-none d-md-block">
            <h5><?= $item['judul'] ?></h5>
            <p><?= $item['deskripsi'] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#galeriCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Sebelumnya</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#galeriCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Berikutnya</span>
    </button>
  </div>
</div>

<!-- Footer -->
<footer class="text-center py-3 mt-5">
  <small>© 2025 Aldi News. Semua hak dilindungi.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
