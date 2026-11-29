<?php
session_start();
require_once 'koneksi/koneksi.php';
require_once 'controllers/MasukController.php';

$controller = new MasukController($koneksi);
$controller->handleLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin - Panel Kendali</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: radial-gradient(circle at top right, #1e293b, #0b1120);
      color: #f8fafc;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 1.5rem;
    }
    .login-card {
      background: #131d31;
      border: 1px solid #24324d;
      border-radius: 20px;
      box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.6);
      width: 100%;
      max-width: 420px;
      padding: 2.5rem 2rem;
    }
    .form-control {
      background-color: #1e293b;
      border: 1.5px solid #334155;
      color: #fff;
      border-radius: 12px;
      padding: 0.75rem 1rem 0.75rem 2.75rem;
      font-size: 0.95rem;
    }
    .form-control:focus {
      background-color: #172237;
      border-color: #3b82f6;
      color: #fff;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
    }
    .input-wrapper {
      position: relative;
    }
    .input-wrapper i {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #64748b;
      font-size: 1.1rem;
    }
    .btn-login {
      background: linear-gradient(135deg, #3b82f6 0%, #4f46e5 100%);
      color: white;
      font-weight: 600;
      border: none;
      border-radius: 12px;
      padding: 0.8rem;
      box-shadow: 0 4px 14px rgba(59, 130, 246, 0.4);
      transition: all 0.2s;
    }
    .btn-login:hover {
      background: linear-gradient(135deg, #2563eb 0%, #4338ca 100%);
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(59, 130, 246, 0.5);
      color: white;
    }
  </style>
</head>
<body>

<div class="login-card">
  <div class="text-center mb-4">
    <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3" style="width: 52px; height: 52px; background: linear-gradient(135deg, #3b82f6, #6366f1); box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);">
      <i class="bi bi-shield-lock-fill text-white fs-4"></i>
    </div>
    <h4 class="fw-bold text-white mb-1">Masuk ke Admin</h4>
    <p class="text-secondary small mb-0">Masukkan email dan password untuk mengelola website</p>
  </div>

  <?php if (!empty($controller->error)): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 mb-4 rounded-3 small" role="alert">
      <i class="bi bi-exclamation-triangle-fill"></i>
      <div><?= htmlspecialchars($controller->error) ?></div>
    </div>
  <?php endif; ?>

  <form method="POST" action="">
    <div class="mb-3">
      <label class="form-label text-white-50 small fw-semibold">Alamat Email</label>
      <div class="input-wrapper">
        <i class="bi bi-envelope"></i>
        <input type="email" class="form-control" name="email" placeholder="admin@example.com" required>
      </div>
    </div>

    <div class="mb-4">
      <label class="form-label text-white-50 small fw-semibold">Kata Sandi</label>
      <div class="input-wrapper">
        <i class="bi bi-lock"></i>
        <input type="password" class="form-control" name="password" placeholder="••••••••" required>
      </div>
    </div>

    <button type="submit" class="btn btn-login w-100 mb-3">
      <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
    </button>
    
    <div class="text-center">
      <a href="index.php" class="text-secondary small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda Utama
      </a>
    </div>
  </form>
</div>

</body>
</html>
