<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Foto Klien</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #121212;
      color: #e0e0e0;
      padding-top: 70px;
    }

    .navbar-dark .navbar-nav .nav-link {
      color: #ffffff;
    }

    .navbar-dark .navbar-nav .nav-link:hover {
      color: #90caf9;
    }

    .card {
      background-color: #1e1e1e;
      color: #ffffff;
      border: none;
    }

    .card-title {
      font-weight: bold;
    }

    hr {
      border-color: #444;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Aldi News</a>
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

<div class="container mt-5">
  <h2 class="text-center pt-4 pb-4 mb-4">Foto Klien</h2>
  <div class="row g-4">

    <?php
    $fotoKlien = [
      ['gambar' => 'img/rans.jpg', 'nama' => 'Klien A', 'perusahaan' => 'Perusahaan Rans Entertainment'],
      ['gambar' => 'img/taulanytv.jpg', 'nama' => 'Klien B', 'perusahaan' => 'Perusahaan Taulany TV'],
      ['gambar' => 'img/kompastv.png', 'nama' => 'Klien C', 'perusahaan' => 'Perusahaan Kompas TV'],
      ['gambar' => 'img/metrotv.jpeg', 'nama' => 'Klien D', 'perusahaan' => 'Perusahaan Metro TV'],
    ];
    ?>

    <?php foreach ($fotoKlien as $klien): ?>
      <div class="col-md-3">
        <div class="card shadow-sm">
          <img src="<?= $klien['gambar'] ?>" class="card-img-top" alt="Foto <?= $klien['nama'] ?>" style="height: 200px; object-fit: cover;">
          <div class="card-body text-center">
            <h5 class="card-title"><?= $klien['nama'] ?></h5>
            <p class="card-text"><?= $klien['perusahaan'] ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    
  </div>
</div>

<hr class="my-5">

<!-- Footer -->
<footer class="text-center py-3 mt-5">
  <small>© 2025 Aldi News. Semua hak dilindungi.</small>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
