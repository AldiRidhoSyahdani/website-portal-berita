<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin'])) {
    header("Location: ../masuk.php");
    exit;
}

require_once __DIR__ . '/../koneksi/koneksi.php';
require_once __DIR__ . '/../models/Artikel.php';

$artikelModel = new Artikel($koneksi);
$hasil = $artikelModel->getAll();
$totalArtikel = $hasil->num_rows;

// Ambil artikel terbaru untuk preview (maksimal 5)
$artikelList = [];
if ($hasil && $hasil->num_rows > 0) {
    while ($row = $hasil->fetch_assoc()) {
        $artikelList[] = $row;
    }
}
$latestArticle = !empty($artikelList) ? $artikelList[0] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - Panel Kendali</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Google Fonts & Bootstrap 5 & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Admin Stylesheet -->
  <link rel="stylesheet" href="admin-style.css">
</head>
<body class="admin-body">

  <!-- Include Navbar & Sidebar -->
  <?php include_once __DIR__ . '/navbar.php'; ?>

  <!-- Main Content Wrapper -->
  <div class="admin-main-wrapper">
    <div class="p-3 p-md-4 p-xl-5">

      <!-- Welcome Banner -->
      <div class="adm-card mb-4" style="background: linear-gradient(135deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.95)); border: 1px solid rgba(59, 130, 246, 0.2);">
        <div class="adm-card-body p-4 p-md-5">
          <div class="row align-items-center g-4">
            <div class="col-lg-8">
              <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3);">
                <i class="bi bi-stars me-1"></i> Dashboard Studio
              </span>
              <h2 class="fw-bold text-white mb-2">Selamat Datang, <?= $adminUsername ?>! 👋</h2>
              <p class="text-secondary mb-0" style="font-size: 1rem; max-width: 600px;">
                Kelola konten website perusahaan, tulis artikel berita terbaru, dan publikasikan informasi dengan tampilan yang menarik dan responsif.
              </p>
            </div>
            <div class="col-lg-4 text-lg-end">
              <a href="artikel/index.php" class="btn btn-adm-primary btn-lg shadow-sm">
                <i class="bi bi-pencil-square"></i> Buat Artikel Baru
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Stat Cards -->
      <div class="row g-3 g-md-4 mb-4">
        <div class="col-sm-6 col-xl-4">
          <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="text-secondary fw-semibold text-uppercase small">Total Artikel</span>
              <div class="stat-icon primary">
                <i class="bi bi-journal-text"></i>
              </div>
            </div>
            <div class="fs-2 fw-bold text-white mb-1"><?= $totalArtikel ?></div>
            <div class="text-secondary small d-flex align-items-center gap-1">
              <i class="bi bi-check-circle-fill text-success"></i> Konten siap dipublikasikan
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-4">
          <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="text-secondary fw-semibold text-uppercase small">Artikel Terbaru</span>
              <div class="stat-icon success">
                <i class="bi bi-clock-history"></i>
              </div>
            </div>
            <div class="fs-5 fw-bold text-white mb-1 text-truncate" title="<?= $latestArticle ? htmlspecialchars($latestArticle['judul']) : '-' ?>">
              <?= $latestArticle ? htmlspecialchars(substr($latestArticle['judul'], 0, 32)) . '...' : 'Belum ada artikel' ?>
            </div>
            <div class="text-secondary small">
              <?= $latestArticle ? '<i class="bi bi-calendar3 me-1"></i>' . date('d M Y, H:i', strtotime($latestArticle['tanggal_dibuat'])) : 'Silakan buat artikel pertama' ?>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-4">
          <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="text-secondary fw-semibold text-uppercase small">Status Database</span>
              <div class="stat-icon warning">
                <i class="bi bi-database-check"></i>
              </div>
            </div>
            <div class="fs-4 fw-bold text-white mb-1 d-flex align-items-center gap-2">
              <span class="d-inline-block rounded-circle bg-success" style="width: 10px; height: 10px;"></span>
              Terhubung
            </div>
            <div class="text-secondary small">
              MySQL &bull; Database: <span class="text-white"><?= htmlspecialchars($_ENV['DB_DATABASE'] ?? 'perusahaan') ?></span>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions & Latest Articles -->
      <div class="row g-4">
        <!-- Artikel Terkini -->
        <div class="col-xl-8">
          <div class="adm-card h-100">
            <div class="adm-card-header">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-newspaper text-primary fs-5"></i>
                <h5 class="fw-bold text-white mb-0">Artikel Terkini</h5>
              </div>
              <a href="artikel/index.php" class="btn btn-sm btn-adm-outline">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
            <div class="adm-card-body p-0">
              <?php if (empty($artikelList)): ?>
                <div class="p-5 text-center text-secondary">
                  <i class="bi bi-journal-x fs-1 text-muted mb-2 d-block"></i>
                  <p class="mb-3">Belum ada artikel yang dibuat.</p>
                  <a href="artikel/index.php" class="btn btn-adm-primary btn-sm">Mulai Menulis</a>
                </div>
              <?php else: ?>
                <div class="table-responsive">
                  <table class="adm-table">
                    <thead>
                      <tr>
                        <th>Foto</th>
                        <th>Judul Artikel</th>
                        <th>Tanggal Terbit</th>
                        <th class="text-end">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach (array_slice($artikelList, 0, 5) as $art): ?>
                        <tr>
                          <td style="width: 70px;">
                            <?php if (!empty($art['gambar']) && file_exists(__DIR__ . '/../uploads/' . $art['gambar'])): ?>
                              <img src="../uploads/<?= htmlspecialchars($art['gambar']) ?>" alt="thumbnail" class="rounded-3" style="width: 55px; height: 42px; object-fit: cover; border: 1px solid var(--adm-border-light);">
                            <?php else: ?>
                              <div class="rounded-3 d-flex align-items-center justify-content-center bg-dark text-muted" style="width: 55px; height: 42px; border: 1px solid var(--adm-border);">
                                <i class="bi bi-image"></i>
                              </div>
                            <?php endif; ?>
                          </td>
                          <td>
                            <div class="fw-semibold text-white mb-1" style="max-width: 380px;">
                              <?= htmlspecialchars($art['judul']) ?>
                            </div>
                            <small class="text-secondary d-block text-truncate" style="max-width: 380px;">
                              <?= htmlspecialchars(strip_tags($art['isi'])) ?>
                            </small>
                          </td>
                          <td class="text-secondary small whitespace-nowrap">
                            <i class="bi bi-calendar3 me-1"></i>
                            <?= date('d M Y', strtotime($art['tanggal_dibuat'])) ?>
                          </td>
                          <td class="text-end whitespace-nowrap">
                            <a href="../artikel.php?id=<?= $art['id'] ?>" target="_blank" class="btn btn-sm btn-adm-outline px-2 py-1" title="Lihat di Web">
                              <i class="bi bi-eye"></i>
                            </a>
                            <a href="artikel/edit_artikel.php?id=<?= $art['id'] ?>" class="btn btn-sm btn-adm-outline px-2 py-1 text-warning" title="Edit">
                              <i class="bi bi-pencil"></i>
                            </a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- Quick Navigation / Info -->
        <div class="col-xl-4">
          <div class="adm-card mb-4">
            <div class="adm-card-header">
              <h5 class="fw-bold text-white mb-0">
                <i class="bi bi-lightning-charge text-warning me-2"></i>Aksi Cepat
              </h5>
            </div>
            <div class="adm-card-body d-flex flex-column gap-2">
              <a href="artikel/index.php" class="btn btn-adm-primary w-100 justify-content-center py-2">
                <i class="bi bi-plus-circle me-1"></i> Tulis & Terbitkan Artikel
              </a>
              <a href="../index.php" target="_blank" class="btn btn-adm-outline w-100 justify-content-center py-2">
                <i class="bi bi-box-arrow-up-right me-1"></i> Kunjungi Halaman Utama
              </a>
              <a href="../keluar.php" class="btn btn-adm-outline text-danger w-100 justify-content-center py-2" onclick="return confirm('Yakin ingin logout?')">
                <i class="bi bi-box-arrow-left me-1"></i> Logout dari Admin
              </a>
            </div>
          </div>

          <div class="adm-card">
            <div class="adm-card-header">
              <h5 class="fw-bold text-white mb-0">
                <i class="bi bi-info-circle text-info me-2"></i>Tips Menulis
              </h5>
            </div>
            <div class="adm-card-body text-secondary small">
              <ul class="ps-3 mb-0 d-flex flex-column gap-2">
                <li>Gunakan judul yang jelas, padat, dan menarik perhatian pembaca.</li>
                <li>Upload gambar cover dengan rasio 16:9 atau resolusi minimal 800x450 piksel.</li>
                <li>Format tulisan dengan rapi menggunakan paragraf dan poin-poin agar nyaman dibaca.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
