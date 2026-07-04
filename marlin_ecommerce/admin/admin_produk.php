<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login_register.php"); exit;
}

$search = "";
if(isset($_GET['search']) && !empty(trim($_GET['search']))){
    $search = mysqli_real_escape_string($conn, trim($_GET['search']));
    $data = mysqli_query($conn, "SELECT * FROM products WHERE nama_produk LIKE '%$search%' ORDER BY id DESC");
} else {
    $data = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
}
$jumlah = mysqli_num_rows($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Produk — Marllin Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">
</head>
<body>

<?php if(isset($_GET['deleted'])): ?>
  <div style="position:fixed;top:16px;right:16px;z-index:9999;max-width:300px;" class="m-alert m-alert-success" id="toastDel">
    <i class="bi bi-check-circle-fill"></i><span>Produk berhasil dihapus.</span>
  </div>
  <script>setTimeout(()=>{ const a=document.getElementById('toastDel'); if(a) a.style.display='none'; },3000);</script>
<?php endif; ?>

<div class="m-admin-layout">

  <!-- SIDEBAR -->
  <aside class="m-sidebar" id="sidebar">
    <a href="dashboard_admin.php" class="m-sidebar-brand">
      <div class="brand-icon"><i class="bi bi-leaf-fill"></i></div>
      <div><div class="brand-text">Marllin Store</div><div class="brand-sub">Panel Admin</div></div>
    </a>
    <div class="m-sidebar-label">Menu Utama</div>
    <a href="dashboard_admin.php" class="m-sidebar-link"><i class="bi bi-speedometer2"></i>Dashboard</a>
    <a href="admin_produk.php"    class="m-sidebar-link active"><i class="bi bi-box-seam"></i>Kelola Produk</a>
    <a href="orders.php"          class="m-sidebar-link"><i class="bi bi-bag-check"></i>Orders</a>
    <a href="data_user.php"       class="m-sidebar-link"><i class="bi bi-people"></i>Data User</a>
    <a href="laporan.php"         class="m-sidebar-link"><i class="bi bi-bar-chart-line"></i>Laporan</a>
    <div class="m-sidebar-spacer"></div>
    <a href="../index.php"  class="m-sidebar-link"><i class="bi bi-house"></i>Ke Beranda</a>
    <a href="../logout.php" class="m-sidebar-link danger"><i class="bi bi-box-arrow-left"></i>Logout</a>
  </aside>

  <!-- MAIN -->
  <div class="m-main">
    <div class="m-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="m-toggler" onclick="toggleSidebar()">
          <i class="bi bi-list"></i>
        </button>
        <div>
          <div class="m-topbar-title">Kelola Produk</div>
          <div class="m-topbar-sub"><?= $jumlah; ?> produk<?= $search ? " untuk \"".htmlspecialchars($search)."\"" : ""; ?></div>
        </div>
      </div>
      <a href="tambah_produk.php" class="m-btn m-btn-primary m-btn-sm">
        <i class="bi bi-plus-lg"></i>Tambah Produk
      </a>
    </div>

    <div class="m-content">

      <!-- SEARCH -->
      <div class="m-card m-card-body mb-4" style="padding:14px 18px;">
        <form method="GET">
          <div class="m-input-group">
            <span class="m-addon"><i class="bi bi-search"></i></span>
            <input type="text" name="search" placeholder="Cari nama produk..." value="<?= htmlspecialchars($search); ?>">
            <button type="submit" style="background:var(--m-green-800);color:white;padding:0 18px;border:none;cursor:pointer;font-weight:700;font-size:.85rem;">
              Cari
            </button>
            <?php if($search): ?>
              <a href="admin_produk.php" class="m-addon m-addon-right" style="color:var(--m-gray-600);padding:0 12px;text-decoration:none;">
                <i class="bi bi-x-lg"></i>
              </a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- GRID -->
      <?php if($jumlah > 0): ?>
        <div class="row g-4">
          <?php while($p = mysqli_fetch_assoc($data)): ?>
            <div class="col-6 col-sm-6 col-lg-4 col-xl-3">
              <div class="m-prod-card">
                <div class="prod-img-wrap">
                  <?php if($p['stok'] <= 5): ?>
                    <span class="prod-badge badge <?= $p['stok']==0 ? 'bg-danger text-white' : 'bg-warning text-dark'; ?>">
                      <?= $p['stok']==0 ? 'Habis' : 'Tipis'; ?>
                    </span>
                  <?php endif; ?>
                  <?php
                    $gambar_admin = trim($p['gambar'] ?? '');
                    $img_dir_admin = realpath(__DIR__ . '/../assets/img') . DIRECTORY_SEPARATOR;
                    $img_path_admin = $img_dir_admin . $gambar_admin;
                    if (!empty($gambar_admin) && !empty($img_dir_admin) && file_exists($img_path_admin) && filesize($img_path_admin) > 0):
                  ?>
                  <img src="../assets/img/<?= rawurlencode($gambar_admin); ?>"
                       alt="<?= htmlspecialchars($p['nama_produk']); ?>">
                  <?php else: ?>
                  <div style="width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#f0f4f0;color:#9dab9d;gap:6px;">
                    <i class="bi bi-image" style="font-size:2rem;"></i>
                    <span style="font-size:.7rem;">No Image</span>
                  </div>
                  <?php endif; ?>
                </div>
                <div class="prod-body">
                  <div class="prod-name"><?= htmlspecialchars($p['nama_produk']); ?></div>
                  <div class="prod-price">Rp <?= number_format($p['harga'],0,',','.'); ?></div>
                  <div class="prod-stok <?= $p['stok'] <= 5 ? 'text-danger fw-bold' : ''; ?>">
                    <i class="bi bi-box-seam me-1"></i>Stok: <?= $p['stok']; ?>
                  </div>
                  <div class="d-flex gap-2 mt-auto">
                    <a href="edit_produk.php?id=<?= $p['id']; ?>"
                       class="m-btn m-btn-outline m-btn-sm flex-fill" style="justify-content:center;">
                      <i class="bi bi-pencil"></i>Edit
                    </a>
                    <a href="hapus_produk.php?id=<?= $p['id']; ?>" class="m-btn m-btn-danger m-btn-sm"
                       onclick="return confirm('Hapus produk &quot;<?= addslashes($p['nama_produk']); ?>&quot;?')">
                      <i class="bi bi-trash"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="m-empty" style="background:var(--m-surface);border:1px solid var(--m-border);border-radius:var(--r-xl);">
          <div class="empty-icon"><i class="bi bi-box"></i></div>
          <h6><?= $search ? "Produk tidak ditemukan" : "Belum ada produk"; ?></h6>
          <p><?= $search ? "Coba kata kunci lain" : "Mulai tambahkan produk pertama"; ?></p>
          <a href="<?= $search ? 'admin_produk.php' : 'tambah_produk.php'; ?>"
             class="m-btn m-btn-primary m-btn-sm mt-2">
            <i class="bi <?= $search ? 'bi-arrow-left' : 'bi-plus-lg'; ?>"></i>
            <?= $search ? 'Tampilkan Semua' : 'Tambah Produk'; ?>
          </a>
        </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<div class="m-sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>
<script>
function toggleSidebar() {
  const sb = document.getElementById('sidebar');
  const bd = document.getElementById('sidebarBackdrop');
  sb.classList.toggle('open');
  bd.classList.toggle('show');
}
</script>
</body>
</html>
