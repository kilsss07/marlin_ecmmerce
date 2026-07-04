<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'user'){
    header("Location: ../auth/login_register.php");
    exit;
}

$user_id = $_SESSION['id'];

/* Tambah ke keranjang */
if(isset($_GET['add_to_cart'])){
    $product_id = (int)$_GET['add_to_cart'];

    /* Cek produk ada */
    $cek_produk = mysqli_query($conn, "SELECT stok FROM products WHERE id='$product_id'");
    if(mysqli_num_rows($cek_produk) > 0){
        $p = mysqli_fetch_assoc($cek_produk);

        /* Cek sudah ada di cart */
        $cek = mysqli_query($conn, "SELECT id, qty FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");
        if(mysqli_num_rows($cek) > 0){
            $c = mysqli_fetch_assoc($cek);
            $newqty = $c['qty'] + 1;
            mysqli_query($conn, "UPDATE cart SET qty='$newqty' WHERE id='{$c['id']}'");
        } else {
            mysqli_query($conn, "INSERT INTO cart (user_id, product_id, qty) VALUES ('$user_id','$product_id','1')");
        }

        header("Location: produk.php?added=1");
        exit;
    }
}

/* Ambil jumlah cart */
$res_cart = mysqli_query($conn, "SELECT SUM(qty) AS total FROM cart WHERE user_id='$user_id'");
$cart_data = mysqli_fetch_assoc($res_cart);
$total_cart = $cart_data['total'] ?? 0;

/* Search */
$search = "";
if(isset($_GET['search']) && !empty(trim($_GET['search']))){
    $search = mysqli_real_escape_string($conn, trim($_GET['search']));
    $data = mysqli_query($conn, "SELECT * FROM products WHERE nama_produk LIKE '%$search%' ORDER BY id DESC");
} else {
    $data = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
}
$total_produk = mysqli_num_rows($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produk — Marllin Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">
<style>
.page-header {
  background: linear-gradient(135deg, #e8f5e9 0%, #f8faf8 100%);
  border: 1px solid var(--m-border);
  border-radius: var(--r-xl);
  padding: 28px 32px;
  margin-bottom: 28px;
}
.page-header h4 { color: var(--m-green-800); font-weight: 800; margin: 0 0 4px; }
</style>
</head>
<body style="background:#f8faf8;">

<!-- NAVBAR -->
<nav class="m-user-navbar">
  <div class="container">
    <a class="m-navbar-brand" href="dashboard.php">
      <div class="brand-dot"><i class="bi bi-leaf-fill"></i></div>
      <span>Marllin Store</span>
    </a>
    <button class="m-toggler ms-auto me-2 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navUser">
      <i class="bi bi-list"></i>
    </button>
    <div class="collapse navbar-collapse d-lg-flex align-items-center gap-1 ms-auto" id="navUser">
      <a class="m-user-nav-link" href="dashboard.php"><i class="bi bi-house"></i>Dashboard</a>
      <a class="m-user-nav-link active" href="produk.php"><i class="bi bi-grid"></i>Produk</a>
      <a class="m-user-nav-link" href="cart.php">
        <i class="bi bi-cart3"></i>Keranjang
        <?php if($total_cart > 0): ?>
          <span class="m-cart-count"><?= $total_cart; ?></span>
        <?php endif; ?>
      </a>
      <a class="m-user-nav-link" href="pembayaran.php"><i class="bi bi-credit-card"></i>Pembayaran</a>
      <a class="m-user-nav-link" href="profile.php"><i class="bi bi-person-circle"></i>Profile</a>
      <a class="m-user-nav-logout ms-lg-1" href="../logout.php"><i class="bi bi-box-arrow-right"></i>Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">

  <!-- ALERT BERHASIL -->
  <?php if(isset($_GET['added'])): ?>
    <div class="m-alert m-alert-success mb-4" id="alertAdded">
      <i class="bi bi-check-circle-fill"></i>
      <span>Produk berhasil ditambahkan ke keranjang!
        <a href="cart.php" class="fw-bold ms-2" style="color:var(--m-green-700);">Lihat Keranjang →</a>
      </span>
    </div>
    <script>setTimeout(()=>{ const a=document.getElementById('alertAdded'); if(a) a.style.display='none'; }, 3000);</script>
  <?php endif; ?>

  <!-- PAGE HEADER -->
  <div class="page-header">
    <div class="row align-items-center g-3">
      <div class="col-md-6">
        <h4><i class="bi bi-grid-fill me-2"></i>Produk Daur Ulang</h4>
        <small style="color:var(--m-text-muted);">
          <?= $total_produk; ?> produk<?= $search ? " untuk pencarian \"".htmlspecialchars($search)."\"" : " tersedia"; ?>
        </small>
      </div>
      <div class="col-md-6">
        <form method="GET">
          <div class="m-input-group">
            <input type="text" name="search" placeholder="Cari produk..." value="<?= htmlspecialchars($search); ?>" class="m-input" style="border:none;background:white;">
            <button type="submit" class="m-addon m-addon-right" style="background:var(--m-green-800);color:white;padding:0 16px;border-left:none;">
              <i class="bi bi-search"></i>
            </button>
            <?php if($search): ?>
              <a href="produk.php" class="m-addon m-addon-right" style="color:var(--m-gray-600);padding:0 12px;">
                <i class="bi bi-x-lg"></i>
              </a>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- PRODUK GRID -->
  <?php if($total_produk > 0): ?>
    <div class="row g-4">
      <?php while($row = mysqli_fetch_assoc($data)): ?>
        <div class="col-6 col-sm-6 col-lg-3">
          <div class="m-prod-card">
            <div class="prod-img-wrap">
              <?php
                $gambar_user = trim($row['gambar'] ?? '');
                $img_dir_user = realpath(__DIR__ . '/../assets/img') . DIRECTORY_SEPARATOR;
                $img_path_user = $img_dir_user . $gambar_user;
                if (!empty($gambar_user) && !empty($img_dir_user) && file_exists($img_path_user) && filesize($img_path_user) > 0):
              ?>
              <img src="../assets/img/<?= rawurlencode($gambar_user); ?>"
                   alt="<?= htmlspecialchars($row['nama_produk']); ?>">
              <?php else: ?>
              <div style="width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#f0faf0;color:#9dab9d;gap:6px;">
                <i class="bi bi-image" style="font-size:2rem;"></i>
                <span style="font-size:.7rem;">No Image</span>
              </div>
              <?php endif; ?>
            </div>
            <div class="prod-body">
              <div class="prod-name"><?= htmlspecialchars($row['nama_produk']); ?></div>
              <div class="prod-desc"><?= htmlspecialchars($row['deskripsi'] ?? ''); ?></div>
              <div class="prod-price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></div>
              <div class="prod-stok"><i class="bi bi-box-seam me-1"></i>Stok: <?= $row['stok']; ?></div>
              <?php if($row['stok'] > 0): ?>
                <a href="produk.php?add_to_cart=<?= $row['id']; ?>" class="m-btn m-btn-primary m-btn-block m-btn-sm">
                  <i class="bi bi-cart-plus"></i>Tambah ke Keranjang
                </a>
              <?php else: ?>
                <button class="m-btn m-btn-block m-btn-sm" style="background:#f1f5f1;color:#9dab9d;border:1px solid var(--m-border);cursor:not-allowed;" disabled>
                  <i class="bi bi-x-circle"></i>Stok Habis
                </button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>

  <?php else: ?>
    <div class="m-empty" style="background:white;border:1px solid var(--m-border);border-radius:var(--r-xl);">
      <div class="empty-icon"><i class="bi bi-search"></i></div>
      <h6><?= $search ? "Produk \"".htmlspecialchars($search)."\" tidak ditemukan" : "Belum ada produk"; ?></h6>
      <p>Coba kata kunci lain atau lihat semua produk</p>
      <?php if($search): ?>
        <a href="produk.php" class="m-btn m-btn-outline m-btn-sm mt-2">
          <i class="bi bi-arrow-left"></i>Kembali
        </a>
      <?php endif; ?>
    </div>
  <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
