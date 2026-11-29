<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Layanan Kami</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #121212;
      color: #ffffff;
      padding-top: 80px;
      padding-bottom: 40px;
    }

    .navbar, .card {
      background-color: #1e1e1e;
    }

    .navbar-brand, .nav-link {
      color: #ffffff !important;
    }

    .nav-link:hover {
      color: #00cfff !important;
    }

    .card-title {
      color: #ffffff;
    }

    .card-text {
      color: #cccccc;
    }

    h2 {
      color: #ffffff;
    }

    img {
      border-radius: 6px;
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

<!-- Konten -->
<div class="container mt-5">
  <h2 class="mb-4 text-center">Layanan Kami</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="img\berita.jpg" class="card-img-top" alt="Produk 1">
        <div class="card-body">
          <h5 class="card-title">Pemberitaan Aktual Harian</h5>
          <p class="card-text">Aldi News menyajikan berita harian yang cepat, akurat, dan terpercaya dari berbagai sektor — mulai dari politik, ekonomi, sosial, hukum, hingga gaya hidup dan hiburan. Setiap berita kami melalui proses verifikasi yang ketat dan ditulis oleh tim redaksi profesional yang menjunjung tinggi etika jurnalistik.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="img/investigasi.jpg" class="card-img-top" alt="Produk 2">
        <div class="card-body">
          <h5 class="card-title">Liputan Khusus & Investigasi</h5>
          <p class="card-text">Kami menghadirkan konten mendalam berupa laporan khusus, investigasi, dan feature story yang membahas isu-isu penting dan berdampak luas bagi masyarakat. Liputan ini disusun berdasarkan riset mendalam, data valid, dan wawancara langsung dari berbagai sumber yang kredibel.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="img/sosmed.jpeg" class="card-img-top" alt="Produk 3">
        <div class="card-body">
          <h5 class="card-title">Manajemen Media Sosial & Distribusi Konten</h5>
          <p class="card-text">Aldi News juga mendukung publikasi konten melalui berbagai platform digital seperti Instagram, Facebook, dan X (Twitter), untuk menjangkau audiens yang lebih luas. Kami membantu klien dalam strategi penyebaran informasi yang tepat sasaran dan berdampak.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="text-center py-3 mt-5">
  <small>© 2025 Aldi News. Semua hak dilindungi.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
