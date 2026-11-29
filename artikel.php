<?php
require_once __DIR__ . '/koneksi/koneksi.php'; // include koneksi

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = "SELECT * FROM artikel WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$artikel = $result->fetch_assoc();

if (!$artikel) {
  echo "Artikel tidak ditemukan.";
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($artikel['judul']); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #121212;
      color: #e0e0e0;
    }

    .container {
      max-width: 800px;
    }

    .card-article {
      background-color: #1e1e1e;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.6);
    }

    img.img-fluid {
      border-radius: 8px;
      max-height: 400px;
      object-fit: cover;
    }

    .text-muted small {
      color: #a0a0a0 !important;
    }

    a {
      color: #90caf9;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="container mt-5">
    <div class="card-article">
      <h2><?= htmlspecialchars($artikel['judul']); ?></h2>

      <?php if ($artikel['gambar']): ?>
        <img src="uploads/<?= htmlspecialchars($artikel['gambar']); ?>" class="img-fluid my-3" alt="Gambar Artikel">
      <?php endif; ?>

      <p><?= nl2br(htmlspecialchars($artikel['isi'])); ?></p>

      <p class="text-muted"><small>Dibuat pada: <?= $artikel['tanggal_dibuat']; ?></small></p>
      <a href="index.php" class="btn btn-outline-light btn-sm mt-3">← Kembali</a>
    </div>
  </div>

</body>
</html>
