<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../koneksi/koneksi.php';
require_once __DIR__ . '/../../controllers/ArtikelController.php';

$controller = new ArtikelController($koneksi);
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$artikel = $controller->ambilById($id);

if (!$artikel) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $gambar = $artikel['gambar'];

    if (empty($judul) || empty($isi)) {
        $error = "Judul dan isi artikel tidak boleh kosong!";
    } else {
        if (!empty($_FILES['gambar']['name'])) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $fileExtension = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));

            if (!in_array($fileExtension, $allowedExtensions)) {
                $error = "Format file gambar tidak didukung! Gunakan JPG, PNG, WEBP, atau GIF.";
            } else {
                $targetDir = __DIR__ . "/../../uploads/";
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                
                $namaGambarBaru = 'art_' . uniqid() . '.' . $fileExtension;
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetDir . $namaGambarBaru)) {
                    // Hapus gambar lama jika ada
                    if (!empty($artikel['gambar']) && file_exists($targetDir . $artikel['gambar'])) {
                        unlink($targetDir . $artikel['gambar']);
                    }
                    $gambar = $namaGambarBaru;
                } else {
                    $error = "Gagal mengunggah gambar baru.";
                }
            }
        }

        if (empty($error)) {
            if ($controller->updateArtikel($id, $judul, $isi, $gambar)) {
                header("Location: index.php?status=updated");
                exit;
            } else {
                $error = "Gagal memperbarui artikel di database.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Artikel: <?= htmlspecialchars($artikel['judul']) ?> - Admin Studio</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Google Fonts & Bootstrap 5 & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Admin Stylesheet -->
  <link rel="stylesheet" href="../admin-style.css">
  <style>
    .input-icon-group {
      position: relative;
    }
    .input-icon-group i {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #64748b;
      font-size: 1.1rem;
    }
    .input-icon-group .adm-form-control {
      padding-left: 42px;
    }
  </style>
</head>
<body class="admin-body">

  <!-- Include Navbar & Sidebar -->
  <?php include_once __DIR__ . '/../navbar.php'; ?>

  <!-- Main Content Wrapper -->
  <div class="admin-main-wrapper">
    <div class="p-3 p-md-4 p-xl-5">

      <!-- Breadcrumbs & Header -->
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
              <li class="breadcrumb-item"><a href="../dashboard.php" class="text-secondary text-decoration-none">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="index.php" class="text-secondary text-decoration-none">Artikel</a></li>
              <li class="breadcrumb-item active text-white" aria-current="page">Edit</li>
            </ol>
          </nav>
          <h2 class="fw-bold text-white mb-0">Edit Artikel</h2>
        </div>
        <div>
          <a href="index.php" class="btn btn-adm-outline">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
          </a>
        </div>
      </div>

      <!-- Error Alert -->
      <?php if (!empty($error)): ?>
        <div class="adm-alert adm-alert-danger mb-4 alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle-fill fs-5"></i>
          <div><?= htmlspecialchars($error) ?></div>
          <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <!-- Form Card -->
      <div class="adm-card">
        <div class="adm-card-header">
          <div class="d-flex align-items-center gap-2">
            <div class="stat-icon warning" style="width: 36px; height: 36px; font-size: 1.1rem; border-radius: 10px;">
              <i class="bi bi-pencil-square"></i>
            </div>
            <div>
              <h5 class="fw-bold text-white mb-0">Perbarui Konten Artikel</h5>
              <small class="text-secondary">Terakhir diubah: <?= date('d M Y, H:i', strtotime($artikel['tanggal_dibuat'])) ?> WIB</small>
            </div>
          </div>
          <a href="../../artikel.php?id=<?= $artikel['id'] ?>" target="_blank" class="btn btn-sm btn-adm-outline">
            <i class="bi bi-box-arrow-up-right me-1"></i> Preview Publik
          </a>
        </div>

        <div class="adm-card-body p-4">
          <form method="post" enctype="multipart/form-data">
            <div class="row g-4">
              <!-- Judul -->
              <div class="col-12">
                <label class="adm-form-label">
                  <i class="bi bi-type-h1 text-primary"></i> Judul Artikel <span class="text-danger">*</span>
                </label>
                <div class="input-icon-group">
                  <i class="bi bi-card-heading"></i>
                  <input type="text" name="judul" id="judulInput" class="adm-form-control w-100" value="<?= htmlspecialchars($artikel['judul']) ?>" required maxlength="255">
                </div>
                <div class="d-flex justify-content-between mt-1">
                  <small class="text-secondary">Ubah judul jika diperlukan.</small>
                  <small class="text-secondary" id="judulCount"><?= strlen($artikel['judul']) ?>/255</small>
                </div>
              </div>

              <!-- Gambar Cover -->
              <div class="col-12">
                <label class="adm-form-label">
                  <i class="bi bi-image text-primary"></i> Gambar Sampul (Cover Image)
                </label>
                
                <div class="row g-3 align-items-center mb-3">
                  <div class="col-auto">
                    <span class="text-secondary small d-block mb-1">Sampul Saat Ini:</span>
                    <?php if (!empty($artikel['gambar']) && file_exists(__DIR__ . '/../../uploads/' . $artikel['gambar'])): ?>
                      <img src="../../uploads/<?= htmlspecialchars($artikel['gambar']) ?>" alt="Cover Saat Ini" class="rounded-3 shadow-sm" style="max-height: 120px; max-width: 200px; object-fit: cover; border: 1px solid var(--adm-border-light);">
                    <?php else: ?>
                      <div class="rounded-3 d-flex align-items-center justify-content-center bg-dark text-muted px-4 py-3" style="border: 1px dashed var(--adm-border-light);">
                        <i class="bi bi-image me-1"></i> Tidak ada gambar
                      </div>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="image-upload-zone" id="uploadZone" onclick="document.getElementById('gambarInput').click()">
                  <div id="uploadPlaceholder">
                    <i class="bi bi-cloud-arrow-up text-warning display-6 d-block mb-2"></i>
                    <h6 class="text-white fw-bold mb-1">Pilih gambar baru jika ingin mengganti cover</h6>
                    <p class="text-secondary small mb-0">Biarkan kosong jika tetap menggunakan gambar lama. Format: JPG, PNG, WEBP (Maks 5 MB)</p>
                  </div>
                  <input type="file" name="gambar" id="gambarInput" class="d-none" accept="image/*" onchange="previewUploadImage(this)">
                  
                  <div class="image-preview-container" id="previewContainer">
                    <div class="text-success small fw-bold mb-2">
                      <i class="bi bi-check-circle me-1"></i> Gambar Baru Dipilih:
                    </div>
                    <img id="imagePreview" src="#" alt="Pratinjau Baru">
                    <div class="mt-2 d-flex justify-content-center gap-2">
                      <button type="button" class="btn btn-sm btn-adm-outline" onclick="event.stopPropagation(); document.getElementById('gambarInput').click()">
                        <i class="bi bi-arrow-repeat me-1"></i> Ganti File
                      </button>
                      <button type="button" class="btn btn-sm btn-adm-outline text-danger" onclick="event.stopPropagation(); removeUploadImage()">
                        <i class="bi bi-x-circle me-1"></i> Batalkan Penggantian
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Isi Artikel -->
              <div class="col-12">
                <label class="adm-form-label">
                  <i class="bi bi-text-paragraph text-primary"></i> Isi Konten Artikel <span class="text-danger">*</span>
                </label>

                <!-- Formatting Toolbar -->
                <div class="editor-toolbar">
                  <button type="button" class="editor-btn" title="Tebal (Bold)" onclick="insertFormat('**', '**')">
                    <i class="bi bi-type-bold"></i>
                  </button>
                  <button type="button" class="editor-btn" title="Miring (Italic)" onclick="insertFormat('*', '*')">
                    <i class="bi bi-type-italic"></i>
                  </button>
                  <button type="button" class="editor-btn" title="Subjudul (Heading)" onclick="insertFormat('\n\n### ', '\n')">
                    <i class="bi bi-type-h3"></i> Subjudul
                  </button>
                  <button type="button" class="editor-btn" title="Kutipan (Quote)" onclick="insertFormat('\n> ', '')">
                    <i class="bi bi-quote"></i> Kutipan
                  </button>
                  <button type="button" class="editor-btn" title="Daftar Poin (List)" onclick="insertFormat('\n- ', '')">
                    <i class="bi bi-list-ul"></i> Poin
                  </button>
                  <button type="button" class="editor-btn" title="Garis Pembatas" onclick="insertFormat('\n\n---\n\n', '')">
                    <i class="bi bi-hr"></i> Pemisah
                  </button>
                </div>

                <textarea name="isi" id="isiTextarea" class="adm-form-control editor-textarea w-100" rows="12" required><?= htmlspecialchars($artikel['isi']) ?></textarea>

                <div class="d-flex justify-content-between align-items-center mt-2 px-1">
                  <div class="d-flex gap-3 text-secondary small">
                    <span id="wordCount"><i class="bi bi-fonts me-1"></i>0 Kata</span>
                    <span id="charCount"><i class="bi bi-character-count me-1"></i>0 Karakter</span>
                  </div>
                  <small class="text-secondary">Perubahan akan langsung terlihat di website setelah disimpan.</small>
                </div>
              </div>

              <!-- Action Buttons -->
              <div class="col-12 pt-3 border-top border-secondary" style="border-color: #24324d !important;">
                <div class="d-flex flex-wrap align-items-center justify-content-end gap-3">
                  <a href="index.php" class="btn btn-adm-outline">
                    <i class="bi bi-x-lg"></i> Batal
                  </a>
                  <button type="submit" class="btn btn-adm-primary px-4 py-2">
                    <i class="bi bi-check2-circle"></i> Simpan Perubahan
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function previewUploadImage(input) {
      if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('imagePreview').src = e.target.result;
          document.getElementById('uploadPlaceholder').style.display = 'none';
          document.getElementById('previewContainer').style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
      }
    }

    function removeUploadImage() {
      const input = document.getElementById('gambarInput');
      input.value = '';
      document.getElementById('imagePreview').src = '#';
      document.getElementById('previewContainer').style.display = 'none';
      document.getElementById('uploadPlaceholder').style.display = 'block';
    }

    function insertFormat(startTag, endTag) {
      const textarea = document.getElementById('isiTextarea');
      const start = textarea.selectionStart;
      const end = textarea.selectionEnd;
      const text = textarea.value;
      const selected = text.substring(start, end);
      
      const replacement = startTag + (selected.length > 0 ? selected : 'teks') + endTag;
      textarea.value = text.substring(0, start) + replacement + text.substring(end);
      
      textarea.focus();
      textarea.setSelectionRange(start + startTag.length, start + startTag.length + (selected.length > 0 ? selected.length : 4));
      updateCounts();
    }

    const isiTextarea = document.getElementById('isiTextarea');
    const judulInput = document.getElementById('judulInput');

    function updateCounts() {
      const text = isiTextarea.value.trim();
      const words = text ? text.split(/\s+/).length : 0;
      const chars = isiTextarea.value.length;
      
      document.getElementById('wordCount').innerHTML = `<i class="bi bi-fonts me-1"></i>${words} Kata`;
      document.getElementById('charCount').innerHTML = `<i class="bi bi-character-count me-1"></i>${chars} Karakter`;
    }

    isiTextarea.addEventListener('input', updateCounts);
    judulInput.addEventListener('input', function() {
      document.getElementById('judulCount').innerText = `${this.value.length}/255`;
    });

    // Run on load to count existing words/chars
    window.addEventListener('DOMContentLoaded', updateCounts);
  </script>
</body>
</html>
