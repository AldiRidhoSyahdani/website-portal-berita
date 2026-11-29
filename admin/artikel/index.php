<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../koneksi/koneksi.php';
require_once __DIR__ . '/../../controllers/ArtikelController.php';

$controller = new ArtikelController($koneksi);

$success = '';
$error = '';

// Notifikasi dari redirect (misal setelah hapus)
if (isset($_GET['status']) && $_GET['status'] === 'deleted') {
    $success = 'Artikel berhasil dihapus dari sistem.';
}
if (isset($_GET['status']) && $_GET['status'] === 'updated') {
    $success = 'Artikel berhasil diperbarui.';
}

// Proses form tambah artikel
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $gambar = null;

    if (empty($judul) || empty($isi)) {
        $error = "Judul dan isi artikel wajib diisi!";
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
                $gambar = 'art_' . uniqid() . '.' . $fileExtension;
                if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $targetDir . $gambar)) {
                    $error = "Gagal mengunggah file gambar ke server.";
                }
            }
        }

        if (empty($error)) {
            if ($controller->simpanArtikel($judul, $isi, $gambar)) {
                $success = "Artikel berhasil diterbitkan dan langsung tampil di website!";
            } else {
                $error = "Terjadi kesalahan saat menyimpan artikel ke database.";
            }
        }
    }
}

$data = $controller->tampilkanSemua();
$totalArtikel = ($data) ? $data->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Artikel - Admin Studio</title>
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
    .badge-count {
      background: rgba(59, 130, 246, 0.2);
      color: #93c5fd;
      border: 1px solid rgba(59, 130, 246, 0.4);
      padding: 0.25rem 0.65rem;
      border-radius: 20px;
      font-size: 0.8rem;
    }
  </style>
</head>
<body class="admin-body">

  <!-- Include Navbar & Sidebar -->
  <?php include_once __DIR__ . '/../navbar.php'; ?>

  <!-- Main Content Wrapper -->
  <div class="admin-main-wrapper">
    <div class="p-3 p-md-4 p-xl-5">

      <!-- Page Header -->
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
          <div class="d-flex align-items-center gap-2 mb-1">
            <h2 class="fw-bold text-white mb-0">Kelola Artikel</h2>
            <span class="badge-count"><?= $totalArtikel ?> Total</span>
          </div>
          <p class="text-secondary mb-0 small">Buat artikel berita baru dengan tampilan elegan, atau kelola artikel yang sudah dipublikasikan.</p>
        </div>
        <div class="d-flex gap-2">
          <a href="#form-tulis" class="btn btn-adm-primary">
            <i class="bi bi-pencil-plus"></i> Tulis Artikel Baru
          </a>
        </div>
      </div>

      <!-- Alerts -->
      <?php if (!empty($success)): ?>
        <div class="adm-alert adm-alert-success mb-4 alert-dismissible fade show" role="alert">
          <i class="bi bi-check-circle-fill fs-5"></i>
          <div><?= htmlspecialchars($success) ?></div>
          <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <?php if (!empty($error)): ?>
        <div class="adm-alert adm-alert-danger mb-4 alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle-fill fs-5"></i>
          <div><?= htmlspecialchars($error) ?></div>
          <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <!-- Form Tulis Artikel Baru -->
      <div id="form-tulis" class="adm-card mb-5">
        <div class="adm-card-header">
          <div class="d-flex align-items-center gap-2">
            <div class="stat-icon primary" style="width: 36px; height: 36px; font-size: 1.1rem; border-radius: 10px;">
              <i class="bi bi-feather"></i>
            </div>
            <div>
              <h5 class="fw-bold text-white mb-0">Form Pembuatan Artikel</h5>
              <small class="text-secondary">Isi form di bawah untuk menerbitkan artikel baru ke website</small>
            </div>
          </div>
          <span class="badge rounded-pill bg-success-subtle text-success border border-success px-3 py-2">
            <i class="bi bi-broadcast me-1"></i> Mode Publikasi
          </span>
        </div>

        <div class="adm-card-body p-4">
          <form method="post" enctype="multipart/form-data" id="artikelForm">
            <div class="row g-4">
              <!-- Judul Artikel -->
              <div class="col-12">
                <label class="adm-form-label">
                  <i class="bi bi-type-h1 text-primary"></i> Judul Artikel <span class="text-danger">*</span>
                </label>
                <div class="input-icon-group">
                  <i class="bi bi-card-heading"></i>
                  <input type="text" name="judul" id="judulInput" class="adm-form-control w-100" placeholder="Tuliskan judul artikel yang menarik..." required maxlength="255">
                </div>
                <div class="d-flex justify-content-between mt-1">
                  <small class="text-secondary">Buat judul yang informatif dan relevan.</small>
                  <small class="text-secondary" id="judulCount">0/255</small>
                </div>
              </div>

              <!-- Gambar Cover Artikel -->
              <div class="col-12">
                <label class="adm-form-label">
                  <i class="bi bi-image text-primary"></i> Gambar Sampul (Cover Image)
                </label>
                
                <div class="image-upload-zone" id="uploadZone" onclick="document.getElementById('gambarInput').click()">
                  <div id="uploadPlaceholder">
                    <i class="bi bi-cloud-arrow-up text-primary display-5 d-block mb-2"></i>
                    <h6 class="text-white fw-bold mb-1">Klik untuk memilih gambar atau seret file ke sini</h6>
                    <p class="text-secondary small mb-0">Mendukung format JPG, PNG, WEBP, GIF (Maks. 5 MB)</p>
                  </div>
                  <input type="file" name="gambar" id="gambarInput" class="d-none" accept="image/*" onchange="previewUploadImage(this)">
                  
                  <div class="image-preview-container" id="previewContainer">
                    <img id="imagePreview" src="#" alt="Pratinjau Cover">
                    <div class="mt-2 d-flex justify-content-center gap-2">
                      <button type="button" class="btn btn-sm btn-adm-outline" onclick="event.stopPropagation(); document.getElementById('gambarInput').click()">
                        <i class="bi bi-arrow-repeat me-1"></i> Ganti Gambar
                      </button>
                      <button type="button" class="btn btn-sm btn-adm-outline text-danger" onclick="event.stopPropagation(); removeUploadImage()">
                        <i class="bi bi-trash3 me-1"></i> Hapus
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Konten / Isi Artikel -->
              <div class="col-12">
                <label class="adm-form-label">
                  <i class="bi bi-text-paragraph text-primary"></i> Isi Artikel <span class="text-danger">*</span>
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
                  <button type="button" class="editor-btn ms-auto" title="Bersihkan Form" onclick="if(confirm('Bersihkan isi tulisan?')) document.getElementById('isiTextarea').value=''">
                    <i class="bi bi-eraser"></i> Clear
                  </button>
                </div>

                <textarea name="isi" id="isiTextarea" class="adm-form-control editor-textarea w-100" rows="9" placeholder="Tuliskan isi artikel Anda di sini..." required></textarea>
                
                <div class="d-flex justify-content-between align-items-center mt-2 px-1">
                  <div class="d-flex gap-3 text-secondary small">
                    <span id="wordCount"><i class="bi bi-fonts me-1"></i>0 Kata</span>
                    <span id="charCount"><i class="bi bi-character-count me-1"></i>0 Karakter</span>
                  </div>
                  <small class="text-secondary">Mendukung paragraf baru (Enter) dan format teks.</small>
                </div>
              </div>

              <!-- Submit Buttons -->
              <div class="col-12 pt-3 border-top border-secondary" style="border-color: #24324d !important;">
                <div class="d-flex flex-wrap align-items-center justify-content-end gap-3">
                  <button type="reset" class="btn btn-adm-outline" onclick="removeUploadImage()">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset Form
                  </button>
                  <button type="submit" class="btn btn-adm-primary px-4 py-2">
                    <i class="bi bi-send-check"></i> Terbitkan Artikel Sekarang
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Daftar Artikel Tersimpan -->
      <div class="adm-card">
        <div class="adm-card-header flex-wrap gap-3">
          <div class="d-flex align-items-center gap-2">
            <div class="stat-icon success" style="width: 36px; height: 36px; font-size: 1.1rem; border-radius: 10px;">
              <i class="bi bi-collection"></i>
            </div>
            <div>
              <h5 class="fw-bold text-white mb-0">Daftar Artikel Tersimpan</h5>
              <small class="text-secondary">Semua artikel yang terbit dan dapat diakses pembaca</small>
            </div>
          </div>

          <!-- Search Filter Box -->
          <div class="input-icon-group" style="min-width: 260px;">
            <i class="bi bi-search"></i>
            <input type="text" id="tableSearchInput" class="adm-form-control form-control-sm" placeholder="Cari judul artikel...">
          </div>
        </div>

        <div class="adm-card-body p-0">
          <?php if (!$data || $data->num_rows === 0): ?>
            <div class="p-5 text-center text-secondary">
              <i class="bi bi-journal-x fs-1 text-muted mb-2 d-block"></i>
              <h6 class="text-white fw-bold">Belum Ada Artikel</h6>
              <p class="small text-secondary mb-3">Mulai tulis artikel pertama Anda menggunakan form di atas.</p>
              <a href="#form-tulis" class="btn btn-sm btn-adm-primary">Tulis Sekarang</a>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="adm-table" id="artikelTable">
                <thead>
                  <tr>
                    <th style="width: 60px;">No</th>
                    <th style="width: 90px;">Sampul</th>
                    <th>Judul & Ringkasan</th>
                    <th style="width: 170px;">Tanggal Terbit</th>
                    <th class="text-end" style="width: 180px;">Tindakan</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $no = 1;
                  while ($row = $data->fetch_assoc()): 
                  ?>
                    <tr class="artikel-row">
                      <td class="text-secondary fw-semibold"><?= $no++ ?></td>
                      <td>
                        <?php if (!empty($row['gambar']) && file_exists(__DIR__ . '/../../uploads/' . $row['gambar'])): ?>
                          <img src="../../uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="Cover" class="rounded-3 shadow-sm" style="width: 70px; height: 48px; object-fit: cover; border: 1px solid var(--adm-border-light);">
                        <?php else: ?>
                          <div class="rounded-3 d-flex align-items-center justify-content-center bg-dark text-muted" style="width: 70px; height: 48px; border: 1px solid var(--adm-border);">
                            <i class="bi bi-image fs-5"></i>
                          </div>
                        <?php endif; ?>
                      </td>
                      <td>
                        <div class="fw-bold text-white mb-1 artikel-judul" style="font-size: 0.95rem;">
                          <?= htmlspecialchars($row['judul']) ?>
                        </div>
                        <div class="text-secondary small text-truncate" style="max-width: 480px;">
                          <?= htmlspecialchars(strip_tags($row['isi'])) ?>
                        </div>
                      </td>
                      <td class="text-secondary small">
                        <div><i class="bi bi-calendar3 me-1 text-primary"></i> <?= date('d M Y', strtotime($row['tanggal_dibuat'])) ?></div>
                        <div class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-clock me-1"></i> <?= date('H:i', strtotime($row['tanggal_dibuat'])) ?> WIB</div>
                      </td>
                      <td class="text-end whitespace-nowrap">
                        <div class="d-inline-flex gap-1">
                          <a href="../../artikel.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-sm btn-adm-outline px-2 py-1" title="Lihat Tampilan Publik">
                            <i class="bi bi-box-arrow-up-right"></i>
                          </a>
                          <a href="edit_artikel.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-adm-outline text-warning px-2 py-1" title="Edit Artikel">
                            <i class="bi bi-pencil-square"></i>
                          </a>
                          <a href="hapus_artikel.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-adm-outline text-danger px-2 py-1" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel \'<?= htmlspecialchars(addslashes($row['judul'])) ?>\'? File gambar juga akan dihapus.')" title="Hapus Artikel">
                            <i class="bi bi-trash3"></i>
                          </a>
                        </div>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Preview Gambar Upload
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

    // Insert Format Toolbar ke Textarea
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

    // Hitung Kata dan Karakter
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

    // Live Table Search Filter
    const searchInput = document.getElementById('tableSearchInput');
    if (searchInput) {
      searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('.artikel-row');
        rows.forEach(row => {
          const title = row.querySelector('.artikel-judul').innerText.toLowerCase();
          if (title.includes(query)) {
            row.style.display = '';
          } else {
            row.style.display = 'none';
          }
        });
      });
    }

    // Drag and drop event listeners untuk image zone
    const uploadZone = document.getElementById('uploadZone');
    ['dragenter', 'dragover'].forEach(eventName => {
      uploadZone.addEventListener(eventName, (e) => {
        e.preventDefault();
        uploadZone.style.borderColor = 'var(--adm-primary)';
        uploadZone.style.backgroundColor = 'rgba(59, 130, 246, 0.1)';
      }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
      uploadZone.addEventListener(eventName, (e) => {
        e.preventDefault();
        uploadZone.style.borderColor = 'var(--adm-border-light)';
        uploadZone.style.backgroundColor = 'rgba(15, 23, 42, 0.4)';
      }, false);
    });

    uploadZone.addEventListener('drop', (e) => {
      const dt = e.dataTransfer;
      const files = dt.files;
      if (files.length > 0) {
        document.getElementById('gambarInput').files = files;
        previewUploadImage(document.getElementById('gambarInput'));
      }
    });
  </script>
</body>
</html>
