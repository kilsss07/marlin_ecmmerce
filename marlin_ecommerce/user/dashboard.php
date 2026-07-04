<?php
session_start();
include "../config/koneksi.php";

/* Proteksi: harus login sebagai user */
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'user'){
    header("Location: ../auth/login_register.php");
    exit;
}

$user_id = $_SESSION['id'];

/* Data user */
$res_user = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($res_user);

/* Jumlah item di keranjang */
$res_cart = mysqli_query($conn, "SELECT SUM(qty) AS total_item FROM cart WHERE user_id='$user_id'");
$cart_data = mysqli_fetch_assoc($res_cart);
$total_cart = $cart_data['total_item'] ?? 0;

/* Jumlah orders user */
$res_orders = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE user_id='$user_id'");
$orders_data = mysqli_fetch_assoc($res_orders);
$total_orders = $orders_data['total'] ?? 0;

/* Order terbaru */
$res_recent = mysqli_query($conn, "
    SELECT * FROM orders
    WHERE user_id='$user_id'
    ORDER BY id DESC
    LIMIT 5
");

/* Total belanja */
$res_total = mysqli_query($conn, "SELECT SUM(total) AS grand FROM orders WHERE user_id='$user_id'");
$total_data = mysqli_fetch_assoc($res_total);
$grand_total = $total_data['grand'] ?? 0;

/* Produk terbaru */
$res_produk = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 4");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Marllin Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">
<style>
.welcome-banner {
  background: linear-gradient(135deg, #e8f5e9 0%, #f1f8e9 100%);
  border: 1px solid var(--m-border);
  border-radius: var(--r-xl);
  padding: 30px 36px;
  position: relative;
  overflow: hidden;
}
.welcome-banner::before {
  content: '';
  position: absolute;
  top: -40px; right: -40px;
  width: 200px; height: 200px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(76,175,80,0.12), transparent);
  pointer-events: none;
}
.welcome-banner h4 { color: var(--m-green-800); font-weight: 800; margin-bottom: 6px; }
.welcome-banner p  { color: var(--m-text-muted); margin: 0; }
.section-card {
  background: var(--m-surface);
  border: 1px solid var(--m-border);
  border-radius: var(--r-xl);
  padding: 24px;
}
.section-card h5 { color: var(--m-green-800); font-weight: 700; margin-bottom: 18px; font-size: 1rem; }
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
      <a class="m-user-nav-link active" href="dashboard.php"><i class="bi bi-house"></i>Dashboard</a>
      <a class="m-user-nav-link" href="produk.php"><i class="bi bi-grid"></i>Produk</a>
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

  <!-- WELCOME BANNER -->
  <div class="welcome-banner mb-4">
    <div class="row align-items-center">
      <div class="col">
        <h4><i class="bi bi-hand-wave me-2"></i>Halo, <?= htmlspecialchars($user['nama'] ?? 'Pelanggan'); ?>!</h4>
        <p>Selamat datang di Marllin Store — platform belanja produk daur ulang terpercaya.</p>
      </div>
      <div class="col-auto d-none d-md-block">
        <i class="bi bi-person-circle" style="font-size:4rem;color:rgba(27,94,32,0.12);"></i>
      </div>
    </div>
  </div>

  <!-- STAT CARDS -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-4">
      <div class="m-stat-card">
        <div class="d-flex align-items-center gap-3">
          <div class="m-stat-icon bg-success-subtle text-success"><i class="bi bi-bag-check"></i></div>
          <div>
            <div class="m-stat-value"><?= $total_orders; ?></div>
            <div class="m-stat-label">Total Pesanan</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-lg-4">
      <div class="m-stat-card">
        <div class="d-flex align-items-center gap-3">
          <div class="m-stat-icon bg-warning-subtle text-warning"><i class="bi bi-cart3"></i></div>
          <div>
            <div class="m-stat-value"><?= $total_cart; ?></div>
            <div class="m-stat-label">Item di Keranjang</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-lg-4">
      <div class="m-stat-card">
        <div class="d-flex align-items-center gap-3">
          <div class="m-stat-icon bg-info-subtle text-info"><i class="bi bi-wallet2"></i></div>
          <div>
            <div class="m-stat-value" style="font-size:1.1rem;">Rp <?= number_format($grand_total, 0, ',', '.'); ?></div>
            <div class="m-stat-label">Total Belanja</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">

    <!-- RIWAYAT ORDER -->
    <div class="col-lg-7">
      <div class="section-card h-100">
        <h5><i class="bi bi-clock-history me-2" style="color:var(--m-green-500);"></i>Riwayat Pesanan</h5>
        <?php if(mysqli_num_rows($res_recent) > 0): ?>
          <div class="m-table-wrap">
            <table class="m-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th>Waktu</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1; while($ord = mysqli_fetch_assoc($res_recent)): ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td>Rp <?= number_format($ord['total'], 0, ',', '.'); ?></td>
                  <td>
                    <?php
                      $st = strtolower($ord['status'] ?? 'pending');
                      if($st === 'paid' || $st === 'lunas') $cls = 'm-badge m-badge-paid';
                      elseif($st === 'done' || $st === 'selesai') $cls = 'm-badge m-badge-done';
                      elseif($st === 'cancelled') $cls = 'm-badge m-badge-cancelled';
                      else $cls = 'm-badge m-badge-pending';
                    ?>
                    <span class="<?= $cls; ?>"><?= ucfirst($ord['status'] ?? 'Pending'); ?></span>
                  </td>
                  <td style="font-size:0.82rem;color:var(--m-text-muted);"><?= isset($ord['created_at']) ? date('d/m/Y', strtotime($ord['created_at'])) : '-'; ?></td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="m-empty">
            <div class="empty-icon"><i class="bi bi-bag-x"></i></div>
            <h6>Belum ada pesanan</h6>
            <p>Mulai belanja produk favorit Anda</p>
            <a href="produk.php" class="m-btn m-btn-primary m-btn-sm mt-3">
              <i class="bi bi-cart-plus"></i>Mulai Belanja
            </a>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="col-lg-5">
      <div class="section-card h-100">
        <h5><i class="bi bi-lightning-charge me-2" style="color:var(--m-green-500);"></i>Menu Cepat</h5>
        <div class="d-grid gap-2">
          <a href="produk.php" class="m-btn m-btn-outline" style="border-radius:var(--r-md);padding:13px 20px;justify-content:flex-start;">
            <i class="bi bi-grid-fill"></i>Lihat Semua Produk
          </a>
          <a href="cart.php" class="m-btn m-btn-outline" style="border-radius:var(--r-md);padding:13px 20px;justify-content:flex-start;">
            <i class="bi bi-cart3"></i>Keranjang Belanja
            <?php if($total_cart > 0): ?>
              <span class="m-cart-count ms-1"><?= $total_cart; ?></span>
            <?php endif; ?>
          </a>
          <a href="pembayaran.php" class="m-btn m-btn-outline" style="border-radius:var(--r-md);padding:13px 20px;justify-content:flex-start;">
            <i class="bi bi-qr-code"></i>Halaman Pembayaran
          </a>
          <a href="profile.php" class="m-btn m-btn-outline" style="border-radius:var(--r-md);padding:13px 20px;justify-content:flex-start;">
            <i class="bi bi-person-gear"></i>Edit Profile
          </a>
        </div>
      </div>
    </div>

  </div>

  <!-- PRODUK TERBARU -->
  <div class="section-card mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h5 class="mb-0" style="color:var(--m-green-800);font-weight:700;font-size:1rem;">
        <i class="bi bi-stars me-2" style="color:var(--m-green-500);"></i>Produk Terbaru
      </h5>
      <a href="produk.php" class="m-btn m-btn-ghost m-btn-sm">Lihat Semua <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-3">
      <?php if(mysqli_num_rows($res_produk) > 0): ?>
        <?php while($p = mysqli_fetch_assoc($res_produk)): ?>
        <div class="col-6 col-sm-6 col-lg-3">
          <div class="m-prod-card">
            <div class="prod-img-wrap">
              <?php
                $gambar_dash = trim($p['gambar'] ?? '');
                $img_dir_dash = realpath(__DIR__ . '/../assets/img') . DIRECTORY_SEPARATOR;
                $img_path_dash = $img_dir_dash . $gambar_dash;
                if (!empty($gambar_dash) && !empty($img_dir_dash) && file_exists($img_path_dash) && filesize($img_path_dash) > 0):
              ?>
              <img src="../assets/img/<?= rawurlencode($gambar_dash); ?>"
                   alt="<?= htmlspecialchars($p['nama_produk']); ?>">
              <?php else: ?>
              <div style="width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#f0faf0;color:#9dab9d;gap:6px;">
                <i class="bi bi-image" style="font-size:2rem;"></i>
                <span style="font-size:.7rem;">No Image</span>
              </div>
              <?php endif; ?>
            </div>
            <div class="prod-body">
              <div class="prod-name"><?= htmlspecialchars($p['nama_produk']); ?></div>
              <div class="prod-price">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></div>
              <a href="produk.php?add_to_cart=<?= $p['id']; ?>" class="m-btn m-btn-primary m-btn-block m-btn-sm">
                <i class="bi bi-cart-plus"></i>Tambah ke Keranjang
              </a>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="m-empty">
            <div class="empty-icon"><i class="bi bi-box-seam"></i></div>
            <h6>Belum ada produk tersedia</h6>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
