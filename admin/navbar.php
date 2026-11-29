<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Deteksi base URL secara dinamis agar aman di localhost/JWD maupun root domain
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$adminPos = strpos($scriptName, '/admin');
$baseUrl = ($adminPos !== false) ? substr($scriptName, 0, $adminPos) : '';
$adminUrl = $baseUrl . '/admin';

if (!isset($_SESSION['admin'])) {
    header("Location: " . ($baseUrl ?: '') . "/masuk.php");
    exit;
}

$admin = $_SESSION['admin'];
$adminUsername = htmlspecialchars($admin['username'] ?? 'Admin');
$adminEmail = htmlspecialchars($admin['email'] ?? '');
$adminInitial = strtoupper(substr($adminUsername, 0, 1));

// Deteksi halaman aktif
$currentUri = $_SERVER['REQUEST_URI'] ?? '';
$isDashboard = strpos($scriptName, 'dashboard.php') !== false;
$isArtikel = strpos($scriptName, '/artikel/') !== false;
?>

<!-- Desktop Sidebar -->
<aside class="admin-sidebar d-none d-lg-flex">
  <a href="<?= $adminUrl ?>/dashboard.php" class="admin-sidebar-brand">
    <div class="admin-brand-icon">
      <i class="bi bi-shield-check"></i>
    </div>
    <div class="admin-brand-text">
      <span class="admin-brand-title">Admin Panel</span>
      <span class="admin-brand-subtitle">Management Studio</span>
    </div>
  </a>

  <!-- User Card -->
  <div class="admin-user-card">
    <div class="admin-avatar"><?= $adminInitial ?></div>
    <div class="overflow-hidden">
      <div class="fw-semibold text-truncate text-white" style="font-size: 0.9rem;"><?= $adminUsername ?></div>
      <div class="small text-truncate" style="color: #10b981; font-size: 0.75rem;">
        <span class="d-inline-block rounded-circle bg-success me-1" style="width: 7px; height: 7px;"></span> Online
      </div>
    </div>
  </div>

  <!-- Navigation Menu -->
  <ul class="admin-nav-list">
    <li class="admin-nav-heading">Utama</li>
    <li>
      <a href="<?= $adminUrl ?>/dashboard.php" class="admin-nav-link <?= $isDashboard ? 'active' : '' ?>">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <li class="admin-nav-heading mt-2">Konten</li>
    <li>
      <a href="<?= $adminUrl ?>/artikel/index.php" class="admin-nav-link <?= $isArtikel ? 'active' : '' ?>">
        <i class="bi bi-journal-richtext"></i>
        <span>Kelola Artikel</span>
      </a>
    </li>

    <li class="admin-nav-heading mt-2">Situs Publik</li>
    <li>
      <a href="<?= ($baseUrl ?: '') ?>/index.php" target="_blank" class="admin-nav-link">
        <i class="bi bi-box-arrow-up-right"></i>
        <span>Lihat Website</span>
      </a>
    </li>
  </ul>

  <!-- Sidebar Footer -->
  <div class="admin-sidebar-footer">
    <a href="<?= ($baseUrl ?: '') ?>/keluar.php" class="admin-nav-link text-danger" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
      <i class="bi bi-box-arrow-left"></i>
      <span>Keluar (Logout)</span>
    </a>
  </div>
</aside>

<!-- Mobile Topbar & Offcanvas -->
<div class="admin-topbar d-flex align-items-center justify-content-between">
  <div class="d-flex align-items-center gap-3">
    <button class="btn btn-adm-outline d-lg-none px-2 py-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar" aria-controls="adminMobileSidebar">
      <i class="bi bi-list fs-5"></i>
    </button>
    <div class="d-none d-sm-block">
      <span class="text-white fw-bold fs-6">Sistem Informasi Perusahaan</span>
      <span class="text-muted small ms-2 d-none d-md-inline">| Panel Kendali Admin</span>
    </div>
  </div>

  <div class="d-flex align-items-center gap-2">
    <a href="<?= ($baseUrl ?: '') ?>/index.php" target="_blank" class="btn btn-sm btn-adm-outline d-none d-md-inline-flex">
      <i class="bi bi-globe me-1"></i> Web Utama
    </a>
    <div class="dropdown">
      <button class="btn btn-sm btn-adm-outline dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="admin-avatar" style="width: 26px; height: 26px; font-size: 0.75rem;"><?= $adminInitial ?></span>
        <span class="text-white d-none d-sm-inline"><?= $adminUsername ?></span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow" style="background-color: #1e293b; border-color: #334155;">
        <li class="px-3 py-2 border-bottom border-secondary mb-1">
          <small class="text-muted d-block">Masuk sebagai:</small>
          <strong class="text-white"><?= $adminUsername ?></strong>
        </li>
        <li>
          <a class="dropdown-item" href="<?= ($baseUrl ?: '') ?>/index.php" target="_blank">
            <i class="bi bi-globe me-2"></i> Kunjungi Web
          </a>
        </li>
        <li><hr class="dropdown-divider border-secondary"></li>
        <li>
          <a class="dropdown-item text-danger" href="<?= ($baseUrl ?: '') ?>/keluar.php" onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-left me-2"></i> Keluar
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>

<!-- Mobile Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start bg-dark text-white d-lg-none" tabindex="-1" id="adminMobileSidebar" style="background-color: #131d31 !important; width: 280px; border-right: 1px solid #24324d;">
  <div class="offcanvas-header border-bottom border-secondary" style="border-color: #24324d !important;">
    <div class="d-flex align-items-center gap-2">
      <div class="admin-brand-icon" style="width: 32px; height: 32px; font-size: 1rem;">
        <i class="bi bi-shield-check"></i>
      </div>
      <h6 class="offcanvas-title text-white fw-bold mb-0">Admin Panel</h6>
    </div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column p-0">
    <div class="admin-user-card m-3">
      <div class="admin-avatar"><?= $adminInitial ?></div>
      <div>
        <div class="fw-semibold text-white"><?= $adminUsername ?></div>
        <div class="small" style="color: #10b981; font-size: 0.75rem;">● Online</div>
      </div>
    </div>
    <ul class="admin-nav-list px-3">
      <li class="admin-nav-heading">Utama</li>
      <li>
        <a href="<?= $adminUrl ?>/dashboard.php" class="admin-nav-link <?= $isDashboard ? 'active' : '' ?>">
          <i class="bi bi-grid-1x2-fill"></i>
          <span>Dashboard</span>
        </a>
      </li>
      <li class="admin-nav-heading mt-2">Konten</li>
      <li>
        <a href="<?= $adminUrl ?>/artikel/index.php" class="admin-nav-link <?= $isArtikel ? 'active' : '' ?>">
          <i class="bi bi-journal-richtext"></i>
          <span>Kelola Artikel</span>
        </a>
      </li>
      <li class="admin-nav-heading mt-2">Situs Publik</li>
      <li>
        <a href="<?= ($baseUrl ?: '') ?>/index.php" target="_blank" class="admin-nav-link">
          <i class="bi bi-box-arrow-up-right"></i>
          <span>Lihat Website</span>
        </a>
      </li>
    </ul>
    <div class="mt-auto p-3 border-top border-secondary" style="border-color: #24324d !important;">
      <a href="<?= ($baseUrl ?: '') ?>/keluar.php" class="admin-nav-link text-danger" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
        <i class="bi bi-box-arrow-left"></i>
        <span>Keluar (Logout)</span>
      </a>
    </div>
  </div>
</div>
