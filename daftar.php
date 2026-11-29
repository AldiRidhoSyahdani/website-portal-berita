<?php
require_once 'koneksi/koneksi.php';
require_once 'controllers/DaftarController.php';

$controller = new DaftarController($koneksi);
$controller->handleRequest();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #f4f4f4, #e8f0ff);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .card {
      border: none;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
      border-radius: 1rem;
    }

    .form-control:focus {
      box-shadow: none;
      border-color: #4b7bec;
    }

    .btn-primary {
      background-color: #4b7bec;
      border: none;
    }

    .btn-primary:hover {
      background-color: #3867d6;
    }
  </style>
</head>
<body>

<div class="card p-4" style="max-width: 400px; width: 100%;">
  <h4 class="text-center mb-4">Daftar Admin</h4>

  <?php if ($controller->success): ?>
    <div class="alert alert-success"><?= $controller->success ?></div>
  <?php elseif ($controller->error): ?>
    <div class="alert alert-danger"><?= $controller->error ?></div>
  <?php endif; ?>

  <form method="POST" action="">
    <input type="hidden" name="kode_admin" value="<?= $controller->newCode ?>">

    <div class="mb-3">
      <label class="form-label">Kode Admin</label>
      <input type="text" class="form-control" value="<?= $controller->newCode ?>" readonly>
    </div>

    <div class="mb-3">
      <label class="form-label">Nama Pengguna</label>
      <input type="text" class="form-control" name="username" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" name="email" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Kata Sandi</label>
      <input type="password" class="form-control" name="password" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Daftar</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
