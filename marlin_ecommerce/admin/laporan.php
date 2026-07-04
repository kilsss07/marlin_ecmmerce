<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login_register.php"); exit;
}

$stat_total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM orders"))['c'] ?? 0;
$stat_pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM orders WHERE status='pending'"))['c'] ?? 0;
$stat_paid    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM orders WHERE status='paid' OR status='lunas'"))['c'] ?? 0;
$stat_revenue = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total) AS s FROM orders WHERE status='paid' OR status='lunas'"))['s'] ?? 0;
$stat_all_rev = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total) AS s FROM orders"))['s'] ?? 0;
$stat_products= mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM products"))['c'] ?? 0;
$stat_users   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM users WHERE role='user'"))['c'] ?? 0;
$stat_low     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM products WHERE stok <= 5"))['c'] ?? 0;

/* Produk terlaris: gunakan order_items jika ada, fallback ke cart */
$has_order_items = mysqli_num_rows(mysqli_query($conn,"SHOW TABLES LIKE 'order_items'")) > 0;
if($has_order_items){
    $r_top = mysqli_query($conn,"
        SELECT oi.nama_produk, products.harga, products.stok,
               SUM(oi.qty) AS total_terjual
        FROM order_items oi
        JOIN products ON oi.product_id = products.id
        JOIN orders ON oi.order_id = orders.id
        WHERE orders.status IN ('paid','done','lunas')
        GROUP BY oi.product_id ORDER BY total_terjual DESC LIMIT 5
    ");
} else {
    /* Fallback: hitung dari cart aktif (estimasi) */
    $r_top = mysqli_query($conn,"
        SELECT products.nama_produk, products.harga, products.stok,
               SUM(cart.qty) AS total_terjual
        FROM cart JOIN products ON cart.product_id = products.id
        GROUP BY products.id ORDER BY total_terjual DESC LIMIT 5
    ");
}

$base = $stat_total > 0 ? $stat_total : 1;
$pct_pending = round($stat_pending / $base * 100);
$pct_paid    = round($stat_paid    / $base * 100);
$pct_done    = max(0, 100 - $pct_pending - $pct_paid);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan — Marllin Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">
<style>
.prog-track { height:8px; border-radius:4px; background:var(--m-gray-100); overflow:hidden; margin-top:6px; }
.prog-fill  { height:100%; border-radius:4px; }
</style>
</head>
<body>

<div class="m-admin-layout">

  <!-- SIDEBAR -->
  <aside class="m-sidebar" id="sidebar">
    <a href="dashboard_admin.php" class="m-sidebar-brand">
      <div class="brand-icon"><i class="bi bi-leaf-fill"></i></div>
      <div><div class="brand-text">Marllin Store</div><div class="brand-sub">Panel Admin</div></div>
    </a>
    <div class="m-sidebar-label">Menu Utama</div>
    <a href="dashboard_admin.php" class="m-sidebar-link"><i class="bi bi-speedometer2"></i>Dashboard</a>
    <a href="admin_produk.php"    class="m-sidebar-link"><i class="bi bi-box-seam"></i>Kelola Produk</a>
    <a href="orders.php"          class="m-sidebar-link"><i class="bi bi-bag-check"></i>Orders</a>
    <a href="data_user.php"       class="m-sidebar-link"><i class="bi bi-people"></i>Data User</a>
    <a href="laporan.php"         class="m-sidebar-link active"><i class="bi bi-bar-chart-line"></i>Laporan</a>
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
          <div class="m-topbar-title">Laporan Penjualan</div>
          <div class="m-topbar-sub">Rekap data — <?= date('d F Y'); ?></div>
        </div>
      </div>
    </div>

    <div class="m-content">

      <!-- STAT CARDS -->
      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
          <div class="m-stat-card">
            <div class="d-flex align-items-center gap-3">
              <div class="m-stat-icon bg-success-subtle text-success"><i class="bi bi-bag-check"></i></div>
              <div><div class="m-stat-value"><?= number_format($stat_total); ?></div><div class="m-stat-label">Total Order</div></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="m-stat-card">
            <div class="d-flex align-items-center gap-3">
              <div class="m-stat-icon bg-warning-subtle text-warning"><i class="bi bi-wallet2"></i></div>
              <div>
                <div class="m-stat-value" style="font-size:.95rem;">Rp <?= number_format($stat_revenue,0,',','.'); ?></div>
                <div class="m-stat-label">Pendapatan Lunas</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="m-stat-card">
            <div class="d-flex align-items-center gap-3">
              <div class="m-stat-icon bg-info-subtle text-info"><i class="bi bi-box-seam"></i></div>
              <div><div class="m-stat-value"><?= $stat_products; ?></div><div class="m-stat-label">Total Produk</div></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="m-stat-card">
            <div class="d-flex align-items-center gap-3">
              <div class="m-stat-icon bg-primary-subtle text-primary"><i class="bi bi-people"></i></div>
              <div><div class="m-stat-value"><?= $stat_users; ?></div><div class="m-stat-label">Total User</div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4">

        <!-- STATUS ORDER -->
        <div class="col-lg-5">
          <div class="m-card m-card-body h-100">
            <h6 style="font-weight:800;color:var(--m-green-800);margin-bottom:22px;">
              <i class="bi bi-pie-chart me-2" style="color:var(--m-green-500);"></i>Distribusi Status Order
            </h6>

            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center">
                <span style="font-size:.875rem;font-weight:600;"><i class="bi bi-clock me-1" style="color:#f59e0b;"></i>Pending</span>
                <strong><?= $stat_pending; ?></strong>
              </div>
              <div class="prog-track"><div class="prog-fill" style="width:<?= $pct_pending; ?>%;background:#f59e0b;"></div></div>
            </div>

            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center">
                <span style="font-size:.875rem;font-weight:600;"><i class="bi bi-check me-1" style="color:var(--m-green-600);"></i>Sudah Bayar</span>
                <strong><?= $stat_paid; ?></strong>
              </div>
              <div class="prog-track"><div class="prog-fill" style="width:<?= $pct_paid; ?>%;background:var(--m-green-500);"></div></div>
            </div>

            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center">
                <span style="font-size:.875rem;font-weight:600;"><i class="bi bi-check-all me-1" style="color:#3b82f6;"></i>Selesai</span>
                <strong><?= max(0, $stat_total - $stat_pending - $stat_paid); ?></strong>
              </div>
              <div class="prog-track"><div class="prog-fill" style="width:<?= $pct_done; ?>%;background:#3b82f6;"></div></div>
            </div>

            <hr class="m-divider">
            <div class="d-flex justify-content-between align-items-center">
              <span style="font-size:.875rem;color:var(--m-text-muted);">Total Nilai Semua Order</span>
              <strong style="color:var(--m-green-700);">Rp <?= number_format($stat_all_rev,0,',','.'); ?></strong>
            </div>

            <?php if($stat_low > 0): ?>
              <div class="m-alert m-alert-warning mt-4 mb-0">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                  <div class="fw-bold"><?= $stat_low; ?> produk stok hampir habis</div>
                  <a href="admin_produk.php" style="font-size:.8rem;color:inherit;">Lihat Produk →</a>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- TOP PRODUK -->
        <div class="col-lg-7">
          <div class="m-card m-card-body h-100">
            <h6 style="font-weight:800;color:var(--m-green-800);margin-bottom:22px;">
              <i class="bi bi-trophy me-2" style="color:#f59e0b;"></i>Produk Paling Diminati
            </h6>
            <?php if($r_top && mysqli_num_rows($r_top) > 0): ?>
              <div class="m-table-wrap">
                <table class="m-table">
                  <thead><tr><th>#</th><th>Produk</th><th>Harga</th><th>Stok</th><th>Diorder</th></tr></thead>
                  <tbody>
                    <?php $rank=1; while($t=mysqli_fetch_assoc($r_top)): ?>
                    <tr>
                      <td><?= $rank<=3 ? ['🥇','🥈','🥉'][$rank-1] : "<span style='color:var(--m-text-muted);'>$rank</span>"; ?></td>
                      <td><?= htmlspecialchars($t['nama_produk']); ?></td>
                      <td>Rp <?= number_format($t['harga'],0,',','.'); ?></td>
                      <td><?= $t['stok']; ?></td>
                      <td><strong style="color:var(--m-green-700);"><?= $t['total_terjual']; ?>x</strong></td>
                    </tr>
                    <?php $rank++; endwhile; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <div class="m-empty">
                <div class="empty-icon"><i class="bi bi-trophy"></i></div>
                <h6>Data belum tersedia</h6>
                <p>Akan muncul setelah ada transaksi</p>
              </div>
            <?php endif; ?>
          </div>
        </div>

      </div>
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
