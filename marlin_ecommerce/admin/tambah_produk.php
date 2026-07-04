<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login_register.php"); exit;
}

$success = ""; $error = "";

if(isset($_POST['simpan'])){
    $nama  = mysqli_real_escape_string($conn, trim($_POST['nama_produk']));
    $desk  = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $harga = (int)$_POST['harga'];
    $stok  = (int)$_POST['stok'];

    if(empty($nama) || $harga <= 0 || $stok < 0){
        $error = "Nama produk, harga, dan stok wajib diisi dengan benar.";
    } else {
        /* ── Jalur 1: gambar dari crop_save.php (sudah tersimpan di server) ── */
        $fname = trim($_POST['cropped_filename'] ?? '');

        /* ── Jalur 2: upload file langsung (fallback tanpa crop) ── */
        if(empty($fname) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK){
            $allowed_ext = ['jpg','jpeg','png','webp','gif'];
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            if(!in_array($ext, $allowed_ext)){
                $error = "Format gambar tidak didukung. Gunakan JPG, PNG, atau WEBP.";
            } else {
                /* Sanitasi nama file — hapus spasi & karakter berbahaya */
                $fname   = sanitasi_nama_gambar($_FILES['gambar']['name']);
                $img_dir = img_dir(__DIR__);
                if(!move_uploaded_file($_FILES['gambar']['tmp_name'], $img_dir . $fname)){
                    $error = "Gagal menyimpan gambar ke server.";
                    $fname = '';
                }
            }
        }

        if(empty($error)){
            if(empty($fname)){
                $error = "Gambar produk wajib diisi.";
            } else {
                /* Verifikasi file benar-benar ada sebelum insert DB */
                $img_dir = img_dir(__DIR__);
                if(!file_exists($img_dir . $fname)){
                    $error = "File gambar tidak ditemukan di server setelah upload.";
                } else {
                    mysqli_query($conn,
                        "INSERT INTO products (nama_produk,deskripsi,harga,stok,gambar)
                         VALUES ('$nama','$desk','$harga','$stok','$fname')"
                    );
                    $success = "Produk berhasil ditambahkan!";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Produk — Marlin Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">
<!-- Cropper.js CSS -->
<link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css" rel="stylesheet">

<style>
/* ── Upload zone ── */
.upload-zone{
  border:2px dashed var(--border);
  border-radius:var(--r-lg);
  padding:32px 20px;
  text-align:center;
  cursor:pointer;
  transition:all var(--t);
  position:relative;
  background:var(--bg);
}
.upload-zone:hover{ border-color:var(--g400); background:var(--g50); }
.upload-zone input[type=file]{
  position:absolute; inset:0; opacity:0;
  cursor:pointer; width:100%; height:100%;
}
.upload-zone .uz-icon{ font-size:2.4rem; color:var(--g300); margin-bottom:8px; }
.upload-zone .uz-txt { color:var(--muted); font-size:.875rem; margin:0; }
.upload-zone .uz-hint{ color:var(--placeholder); font-size:.78rem; margin-top:4px; }

/* ── Preview setelah crop ── */
.crop-result{
  display:none;
  margin-top:14px;
  border-radius:var(--r-lg);
  overflow:hidden;
  border:2px solid var(--g300);
  position:relative;
}
.crop-result img{
  width:100%;
  /* Rasio 1:1 agar konsisten dengan card produk */
  aspect-ratio:1/1;
  object-fit:cover;
  display:block;
}
.crop-result .change-btn{
  position:absolute; top:10px; right:10px;
  background:rgba(255,255,255,.92);
  border:1px solid var(--border);
  border-radius:var(--r-sm);
  padding:5px 12px;
  font-size:.78rem;
  font-weight:700;
  color:var(--g700);
  cursor:pointer;
  backdrop-filter:blur(4px);
  transition:all var(--t);
}
.crop-result .change-btn:hover{ background:white; box-shadow:var(--sh-sm); }

/* ── Crop modal ── */
.crop-modal-overlay{
  display:none;
  position:fixed; inset:0; z-index:2000;
  background:rgba(0,0,0,.65);
  align-items:center; justify-content:center;
  padding:20px;
}
.crop-modal-overlay.active{ display:flex; }
.crop-modal{
  background:white;
  border-radius:var(--r-xl);
  width:100%; max-width:760px;
  overflow:hidden;
  box-shadow:0 24px 80px rgba(0,0,0,.35);
  display:flex; flex-direction:column;
  max-height:90vh;
}
.crop-modal-header{
  padding:18px 22px;
  border-bottom:1px solid var(--border);
  display:flex; align-items:center; justify-content:space-between;
  flex-shrink:0;
}
.crop-modal-header h6{ font-weight:800; font-size:.95rem; color:var(--g800); margin:0; }
.crop-modal-header .close-btn{
  width:32px; height:32px; border-radius:var(--r-sm);
  border:none; background:var(--bg); cursor:pointer;
  display:flex; align-items:center; justify-content:center;
  color:var(--muted); font-size:1.1rem; transition:all var(--t);
}
.crop-modal-header .close-btn:hover{ background:var(--red-bg); color:var(--red-text); }
.crop-modal-body{
  padding:20px;
  overflow-y:auto;
  flex:1;
  background:#1a1a1a;
}
.crop-container{ max-height:420px; }
.crop-container img{ max-width:100%; display:block; }
.crop-modal-footer{
  padding:14px 20px;
  border-top:1px solid var(--border);
  display:flex; align-items:center; justify-content:space-between;
  gap:12px; flex-shrink:0;
  background:white;
}
.crop-tools{ display:flex; gap:8px; }
.crop-tool-btn{
  width:36px; height:36px; border-radius:var(--r-sm);
  border:1.5px solid var(--border); background:white;
  cursor:pointer; display:flex; align-items:center; justify-content:center;
  color:var(--muted); font-size:.95rem; transition:all var(--t);
}
.crop-tool-btn:hover{ border-color:var(--g400); color:var(--g700); background:var(--g50); }
.crop-ratio-btn{
  padding:6px 12px; border-radius:var(--r-full);
  border:1.5px solid var(--border); background:white;
  cursor:pointer; font-size:.78rem; font-weight:700;
  color:var(--muted); transition:all var(--t);
}
.crop-ratio-btn:hover{ border-color:var(--g400); color:var(--g700); }
.crop-ratio-btn.active{ background:var(--g800); border-color:var(--g800); color:white; }

/* ── Saving overlay ── */
.saving-overlay{
  display:none; position:fixed; inset:0;
  background:rgba(255,255,255,.8); z-index:3000;
  align-items:center; justify-content:center;
  flex-direction:column; gap:14px;
}
.saving-overlay.show{ display:flex; }
.saving-overlay p{ font-weight:700; color:var(--g800); font-size:.9rem; }
</style>
</head>
<body>

<!-- Saving overlay -->
<div class="saving-overlay" id="savingOverlay">
  <div class="spinner-border text-success" role="status" style="width:2.5rem;height:2.5rem;"></div>
  <p>Menyimpan gambar...</p>
</div>

<!-- ═══ CROP MODAL ═══ -->
<div class="crop-modal-overlay" id="cropOverlay">
  <div class="crop-modal">
    <div class="crop-modal-header">
      <h6><i class="bi bi-crop me-2"></i>Sesuaikan Gambar Produk</h6>
      <button class="close-btn" id="cropCancelBtn" title="Batal"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="crop-modal-body">
      <div class="crop-container">
        <img id="cropImage" src="" alt="Crop">
      </div>
    </div>
    <div class="crop-modal-footer">
      <!-- Rasio -->
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <span style="font-size:.75rem;font-weight:700;color:var(--muted);">Rasio:</span>
        <button class="crop-ratio-btn active" data-ratio="1"     onclick="setRatio(1,this)">1:1</button>
        <button class="crop-ratio-btn"        data-ratio="1.333" onclick="setRatio(4/3,this)">4:3</button>
        <button class="crop-ratio-btn"        data-ratio="1.778" onclick="setRatio(16/9,this)">16:9</button>
        <button class="crop-ratio-btn"        data-ratio="free"  onclick="setRatio(NaN,this)">Bebas</button>
      </div>
      <!-- Tools + Confirm -->
      <div class="d-flex align-items-center gap-2">
        <div class="crop-tools">
          <button class="crop-tool-btn" onclick="cropperInst.rotate(-90)" title="Putar Kiri">
            <i class="bi bi-arrow-counterclockwise"></i>
          </button>
          <button class="crop-tool-btn" onclick="cropperInst.rotate(90)" title="Putar Kanan">
            <i class="bi bi-arrow-clockwise"></i>
          </button>
          <button class="crop-tool-btn" onclick="cropperInst.scaleX(-cropperInst.getData().scaleX||1)" title="Cermin H">
            <i class="bi bi-symmetry-vertical"></i>
          </button>
          <button class="crop-tool-btn" onclick="cropperInst.reset()" title="Reset">
            <i class="bi bi-arrow-repeat"></i>
          </button>
        </div>
        <button class="m-btn m-btn-primary m-btn-sm" id="cropConfirmBtn" style="border-radius:var(--r-md);">
          <i class="bi bi-check-lg"></i>Terapkan
        </button>
      </div>
    </div>
  </div>
</div>

<div class="m-admin-layout">

  <!-- SIDEBAR -->
  <aside class="m-sidebar" id="sidebar">
    <a href="dashboard_admin.php" class="m-sidebar-brand">
      <div class="bi-icon"><i class="bi bi-leaf-fill"></i></div>
      <div><div class="b-title">Marlin Admin</div><div class="b-sub">Panel Manajemen</div></div>
    </a>
    <div class="m-sidebar-label">Menu</div>
    <a href="dashboard_admin.php" class="m-slink"><i class="bi bi-speedometer2"></i>Dashboard</a>
    <a href="admin_produk.php"    class="m-slink active"><i class="bi bi-box-seam"></i>Kelola Produk</a>
    <a href="orders.php"          class="m-slink"><i class="bi bi-bag-check"></i>Orders</a>
    <a href="data_user.php"       class="m-slink"><i class="bi bi-people"></i>Data User</a>
    <a href="laporan.php"         class="m-slink"><i class="bi bi-bar-chart-line"></i>Laporan</a>
    <div class="m-sidebar-spacer"></div>
    <a href="../index.php"  class="m-slink"><i class="bi bi-house"></i>Ke Beranda</a>
    <a href="../logout.php" class="m-slink danger"><i class="bi bi-box-arrow-left"></i>Logout</a>
  </aside>

  <!-- MAIN -->
  <div class="m-main">
    <div class="m-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="m-toggler" onclick="toggleSidebar()">
          <i class="bi bi-list"></i>
        </button>
        <div>
          <div class="m-page-title">Tambah Produk</div>
          <div class="m-sub">Tambahkan produk baru ke katalog</div>
        </div>
      </div>
      <a href="admin_produk.php" class="m-btn m-btn-ghost m-btn-sm">
        <i class="bi bi-arrow-left"></i>Kembali
      </a>
    </div>

    <div class="m-content">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="m-card m-card-body">

            <div class="d-flex align-items-center gap-2 mb-4">
              <div style="width:36px;height:36px;border-radius:10px;background:var(--g50);display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-plus-circle-fill" style="color:var(--g600);font-size:1.1rem;"></i>
              </div>
              <div>
                <div style="font-weight:800;color:var(--g800);font-size:.95rem;">Informasi Produk Baru</div>
                <div style="font-size:.75rem;color:var(--muted);">Lengkapi semua field yang diperlukan</div>
              </div>
            </div>

            <?php if($success): ?>
              <div class="m-alert m-alert-ok">
                <i class="bi bi-check-circle-fill"></i>
                <div><strong>Berhasil!</strong> <?= htmlspecialchars($success); ?></div>
              </div>
            <?php endif; ?>
            <?php if($error): ?>
              <div class="m-alert m-alert-err">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div><?= htmlspecialchars($error); ?></div>
              </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" id="mainForm">
              <!-- Hidden: nama file hasil crop dari server -->
              <input type="hidden" name="cropped_filename" id="croppedFilename">

              <div class="mb-3">
                <label class="m-label">Nama Produk <span class="text-danger">*</span></label>
                <input type="text" name="nama_produk" class="m-input"
                       placeholder="Contoh: Tas Rajut Warna-warni" required>
              </div>

              <div class="mb-3">
                <label class="m-label">Deskripsi</label>
                <textarea name="deskripsi" class="m-input m-textarea"
                          placeholder="Deskripsi singkat produk..."></textarea>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-6">
                  <label class="m-label">Harga (Rp) <span class="text-danger">*</span></label>
                  <div class="m-igroup">
                    <span class="addon">Rp</span>
                    <input type="number" name="harga" placeholder="0" min="0" required>
                  </div>
                </div>
                <div class="col-6">
                  <label class="m-label">Stok <span class="text-danger">*</span></label>
                  <input type="number" name="stok" class="m-input" placeholder="0" min="0" required>
                </div>
              </div>

              <!-- ── UPLOAD + CROP ── -->
              <div class="mb-4">
                <label class="m-label">Gambar Produk <span class="text-danger">*</span></label>

                <!-- Zone upload (disembunyikan setelah gambar dipilih) -->
                <div class="upload-zone" id="uploadZone">
                  <input type="file" id="fileInput" name="gambar" accept="image/*">
                  <i class="bi bi-cloud-upload uz-icon"></i>
                  <p class="uz-txt">Klik atau seret gambar ke sini</p>
                  <p class="uz-hint">JPG, PNG, WEBP — Maks. 5MB</p>
                </div>

                <!-- Preview setelah crop berhasil -->
                <div class="crop-result" id="cropResult">
                  <img id="croppedPreview" src="" alt="Hasil Crop">
                  <button type="button" class="change-btn" id="changeImgBtn">
                    <i class="bi bi-arrow-repeat me-1"></i>Ganti / Crop Ulang
                  </button>
                </div>

                <div id="cropInfo" style="display:none;margin-top:8px;">
                  <span class="m-badge mb-new"><i class="bi bi-check-circle me-1"></i>Gambar siap disimpan</span>
                  <span id="cropInfoName" style="font-size:.78rem;color:var(--muted);margin-left:8px;"></span>
                </div>
              </div>
              <!-- ────────────────── -->

              <hr class="m-divider">

              <div class="d-flex gap-3 justify-content-end">
                <a href="admin_produk.php" class="m-btn m-btn-ghost" style="border-radius:var(--r-md);">Batal</a>
                <button type="submit" name="simpan" class="m-btn m-btn-primary" id="submitBtn"
                        style="border-radius:var(--r-md);padding:11px 28px;">
                  <i class="bi bi-floppy-fill"></i>Simpan Produk
                </button>
              </div>

            </form>
          </div>

          <!-- Tips box -->
          <div class="m-card m-card-body mt-3" style="background:var(--g50);border-color:var(--g100);">
            <div style="font-size:.8rem;color:var(--g700);font-weight:700;margin-bottom:8px;">
              <i class="bi bi-lightbulb me-1"></i>Tips Gambar Produk
            </div>
            <ul style="font-size:.78rem;color:var(--muted);margin:0;padding-left:16px;line-height:1.8;">
              <li>Gunakan rasio <strong>1:1</strong> agar tampilan card produk konsisten</li>
              <li>Resolusi minimal <strong>600×600px</strong> agar tidak buram</li>
              <li>Pilih sudut foto yang menonjolkan detail produk</li>
              <li>Hindari background terlalu ramai agar produk lebih menonjol</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Cropper.js -->
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* ═══════════════════════════════════════════
   CROP MODULE — tambah_produk.php
   ═══════════════════════════════════════════ */
let cropperInst  = null;
let currentFile  = null;
let currentRatio = 1;   // default 1:1

const fileInput      = document.getElementById('fileInput');
const cropImage      = document.getElementById('cropImage');
const cropOverlay    = document.getElementById('cropOverlay');
const cropConfirmBtn = document.getElementById('cropConfirmBtn');
const cropCancelBtn  = document.getElementById('cropCancelBtn');
const uploadZone     = document.getElementById('uploadZone');
const cropResult     = document.getElementById('cropResult');
const croppedPreview = document.getElementById('croppedPreview');
const changeImgBtn   = document.getElementById('changeImgBtn');
const croppedFilename= document.getElementById('croppedFilename');
const cropInfo       = document.getElementById('cropInfo');
const cropInfoName   = document.getElementById('cropInfoName');
const savingOverlay  = document.getElementById('savingOverlay');

/* ── 1. Pengguna pilih file → buka crop modal ── */
fileInput.addEventListener('change', function(){
  if(!this.files || !this.files[0]) return;
  currentFile = this.files[0];

  /* Validasi tipe & ukuran */
  const allowed = ['image/jpeg','image/png','image/webp','image/gif'];
  if(!allowed.includes(currentFile.type)){
    alert('Format tidak didukung. Gunakan JPG, PNG, atau WEBP.'); return;
  }
  if(currentFile.size > 6 * 1024 * 1024){
    alert('Ukuran file terlalu besar (maks. 6MB).'); return;
  }

  const reader = new FileReader();
  reader.onload = e => {
    cropImage.src = e.target.result;
    openCropModal();
  };
  reader.readAsDataURL(currentFile);
});

/* ── 2. Buka modal & inisialisasi Cropper ── */
function openCropModal(){
  cropOverlay.classList.add('active');
  document.body.style.overflow = 'hidden';

  /* Tunggu gambar ter-load lalu init Cropper */
  cropImage.onload = () => initCropper();
  if(cropImage.complete) initCropper();
}

function initCropper(){
  if(cropperInst) { cropperInst.destroy(); cropperInst = null; }
  cropperInst = new Cropper(cropImage, {
    aspectRatio : currentRatio,
    viewMode    : 1,
    dragMode    : 'move',
    autoCropArea: 0.85,
    responsive  : true,
    guides      : true,
    center      : true,
    background  : false,
    movable     : true,
    rotatable   : true,
    scalable    : true,
    zoomable    : true,
  });
}

/* ── 3. Set rasio ── */
function setRatio(ratio, btn){
  currentRatio = isNaN(ratio) ? NaN : parseFloat(ratio);
  document.querySelectorAll('.crop-ratio-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  if(cropperInst) cropperInst.setAspectRatio(currentRatio);
}

/* ── 4. Tutup modal ── */
function closeCropModal(){
  cropOverlay.classList.remove('active');
  document.body.style.overflow = '';
  if(cropperInst){ cropperInst.destroy(); cropperInst = null; }
  /* Reset file input supaya bisa pilih file yang sama lagi */
  fileInput.value = '';
}

cropCancelBtn.addEventListener('click', closeCropModal);
cropOverlay.addEventListener('click', e => { if(e.target === cropOverlay) closeCropModal(); });

/* ── 5. Konfirmasi crop → upload ke server ── */
cropConfirmBtn.addEventListener('click', async function(){
  if(!cropperInst) return;

  cropConfirmBtn.disabled = true;
  cropConfirmBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';

  try {
    const canvas = cropperInst.getCroppedCanvas({
      width       : 800,
      height      : 800,
      imageSmoothingEnabled : true,
      imageSmoothingQuality : 'high',
      fillColor   : '#ffffff',
    });

    const mimeType = 'image/jpeg';
    const quality  = 0.88;
    const dataURL  = canvas.toDataURL(mimeType, quality);

    /* Upload ke crop_save.php */
    closeCropModal();
    savingOverlay.classList.add('show');

    const fd = new FormData();
    fd.append('image_data', dataURL);

    const resp = await fetch('crop_save.php', { method:'POST', body:fd });
    const json = await resp.json();

    savingOverlay.classList.remove('show');

    if(json.ok){
      /* Tampilkan preview hasil crop */
      croppedPreview.src = '../assets/img/' + json.filename;
      croppedFilename.value = json.filename;
      uploadZone.style.display = 'none';
      cropResult.style.display = 'block';
      cropInfo.style.display   = 'block';
      cropInfoName.textContent = json.filename;
    } else {
      alert('Gagal menyimpan gambar: ' + json.msg);
    }
  } catch(err){
    savingOverlay.classList.remove('show');
    alert('Terjadi kesalahan: ' + err.message);
  } finally {
    cropConfirmBtn.disabled = false;
    cropConfirmBtn.innerHTML = '<i class="bi bi-check-lg"></i>Terapkan';
  }
});

/* ── 6. Ganti / crop ulang ── */
changeImgBtn.addEventListener('click', function(){
  /* Hapus file lama dari hidden input & sembunyikan preview */
  croppedFilename.value = '';
  cropResult.style.display = 'none';
  cropInfo.style.display   = 'none';
  uploadZone.style.display = 'block';
  fileInput.click();
});

/* ── 7. Validasi form sebelum submit ── */
document.getElementById('mainForm').addEventListener('submit', function(e){
  const fname = croppedFilename.value.trim();
  const hasFile = fileInput.files && fileInput.files[0];
  if(!fname && !hasFile){
    e.preventDefault();
    alert('Pilih gambar produk terlebih dahulu, lalu lakukan crop.');
    return;
  }
  /* Jika ada file tapi belum di-crop, biarkan submit normal (fallback upload) */
});

function toggleSidebar() {
  const sb = document.getElementById('sidebar');
  const bd = document.getElementById('sidebarBackdrop');
  sb.classList.toggle('open');
  bd.classList.toggle('show');
}
</script>
<div class="m-sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>
</body>
</html>
