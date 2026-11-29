<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil Perusahaan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #121212;
      color: #ffffff;
      padding-top: 70px;
    }

    .navbar, .card, footer {
      background-color: #1e1e1e;
    }

    .navbar-brand, .nav-link {
      color: #ffffff !important;
    }

    .nav-link.active {
      color: #00cfff !important;
    }

    .nav-link:hover {
      color: #00cfff !important;
    }

    .profile-img {
      width: 100%;
      max-width: 250px;
      border-radius: 10px;
      margin-bottom: 20px;
      background-color: #fff;
    }

    .section-title {
      margin-top: 30px;
      margin-bottom: 15px;
    }

    footer {
      color: #cccccc;
    }

    h1, h3, h4 {
      color: #ffffff;
    }

    p, small {
      color: #cccccc;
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
        <li class="nav-item"><a class="nav-link active" href="profil.php">Profil</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Konten Profil -->
<div class="container">
  <h1 class="text-center mb-4">Profil Perusahaan</h1>

  <div class="row align-items-center">
    <div class="col-md-4 text-center">
      <img src="img/logo/logo2.png" alt="Foto Perusahaan" class="profile-img img-fluid">
    </div>
    <div class="col-md-8">
      <h4 class="mb-2">Aldi News</h4>
      <p><strong>Alamat:</strong> Jl. Raya Redaksi No. 27, Cirebon, Jawa Barat</p>
      <p><strong>Email:</strong> redaksi@aldinews.id | <strong>Telepon:</strong> 088214911013</p>
      <p>
        <strong>Bidang:</strong> Media & Informasi Digital<br>
        <strong>Legalitas:</strong> PT. Aldi News (SIUP No. 21-2024-Media)<br>
        <strong>Didirikan:</strong> 2024
      </p>
      <p>
        Aldi News adalah perusahaan media digital yang bergerak di bidang penyajian berita terkini, tajam, dan terpercaya. Fokus kami adalah menyampaikan informasi yang relevan dan mendidik masyarakat, melalui platform daring yang mudah diakses. Meliputi berita lokal, nasional, hingga internasional, Aldi News hadir dengan jurnalisme yang beretika dan berpihak pada fakta.
      </p>
    </div>
  </div>

  <div class="section-title">
    <h3>Komitmen Kami</h3>
  </div>
  <p>
    Sebagai media digital yang lahir di tengah derasnya arus informasi, Aldi News berkomitmen untuk menyajikan berita yang akurat, berimbang, dan berbasis fakta. Kami menjunjung tinggi nilai-nilai jurnalistik yang profesional dengan menjaga independensi redaksi dari berbagai kepentingan politik maupun ekonomi. Setiap informasi yang kami tayangkan telah melalui proses verifikasi yang ketat, karena kami percaya bahwa kecepatan tidak boleh mengalahkan kebenaran.

    <br><br>Selain menjadi penyampai berita, Aldi News hadir untuk mendorong literasi informasi dan membangun kesadaran publik yang kritis. Kami ingin menjadi bagian dari solusi di tengah maraknya hoaks dan disinformasi. Dengan terus berinovasi melalui teknologi dan penyajian konten yang menarik, Aldi News siap menjadi media terpercaya yang menyuarakan kepentingan rakyat dan mendukung kemajuan bangsa.
  </p>
</div>

<!-- Footer -->
<footer class="text-center py-3 mt-5">
  <small>© 2025 Aldi News. Semua hak dilindungi.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
