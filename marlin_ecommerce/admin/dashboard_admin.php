<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login_register.php"); exit;
}

$r_orders   = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
$r_revenue  = mysqli_query($conn, "SELECT SUM(total) AS total FROM orders WHERE status='paid' OR status='lunas'");
$r_products = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$r_users    = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='user'");

$stat_orders   = mysqli_fetch_assoc($r_orders)['total']   ?? 0;
$stat_revenue  = mysqli_fetch_assoc($r_revenue)['total']  ?? 0;
$stat_products = mysqli_fetch_assoc($r_products)['total'] ?? 0;
$stat_users    = mysqli_fetch_assoc($r_users)['total']    ?? 0;

$r_recent = mysqli_query($conn, "
    SELECT orders.*, users.nama FROM orders
    LEFT JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC LIMIT 8
");
$r_stok = mysqli_query($conn, "SELECT * FROM products WHERE stok <= 5 ORDER BY stok ASC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin — Marllin Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">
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
    <a href="dashboard_admin.php" class="m-sidebar-link active"><i class="bi bi-speedometer2"></i>Dashboard</a>
    <a href="admin_produk.php"    class="m-sidebar-link"><i class="bi bi-box-seam"></i>Kelola Produk</a>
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
          <div class="m-topbar-title">Dashboard</div>
          <div class="m-topbar-sub"><?= date('l, d F Y'); ?></div>
        </div>
      </div>
      <span class="m-pill d-none d-md-inline-flex"><i class="bi bi-shield-check"></i>Administrator</span>
    </div>

    <div class="m-content">

      <!-- STAT CARDS -->
      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
          <div class="m-stat-card">
            <div class="d-flex align-items-center gap-3">
              <div class="m-stat-icon bg-success-subtle text-success"><i class="bi bi-bag-check"></i></div>
              <div><div class="m-stat-value"><?= number_format($stat_orders); ?></div><div class="m-stat-label">Total Orders</div></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="m-stat-card">
            <div class="d-flex align-items-center gap-3">
              <div class="m-stat-icon bg-warning-subtle text-warning"><i class="bi bi-wallet2"></i></div>
              <div>
                <div class="m-stat-value" style="font-size:1rem;">Rp <?= number_format($stat_revenue,0,',','.'); ?></div>
                <div class="m-stat-label">Pendapatan</div>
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

      <div class="row g-4 mb-4">

        <!-- RECENT ORDERS -->
        <div class="col-lg-8">
          <div class="m-card m-card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h6 style="font-weight:800;color:var(--m-green-800);margin:0;">
                <i class="bi bi-clock-history me-2" style="color:var(--m-green-500);"></i>Order Terbaru
              </h6>
              <a href="orders.php" class="m-btn m-btn-ghost m-btn-sm">Lihat Semua <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <div class="m-table-wrap">
              <table class="m-table">
                <thead><tr><th>#ID</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                  <?php if(mysqli_num_rows($r_recent) > 0): ?>
                    <?php while($o = mysqli_fetch_assoc($r_recent)): ?>
                    <tr>
                      <td><small style="color:var(--m-text-muted);">#<?= str_pad($o['id'],5,'0',STR_PAD_LEFT); ?></small></td>
                      <td><?= htmlspecialchars($o['nama'] ?? 'Unknown'); ?></td>
                      <td>Rp <?= number_format($o['total'],0,',','.'); ?></td>
                      <td>
                        <?php
                          $st = strtolower($o['status'] ?? 'pending');
                          if($st==='paid'||$st==='lunas') $cls='m-badge m-badge-paid';
                          elseif($st==='done'||$st==='selesai') $cls='m-badge m-badge-done';
                          elseif($st==='cancelled') $cls='m-badge m-badge-cancelled';
                          else $cls='m-badge m-badge-pending';
                        ?>
                        <span class="<?= $cls; ?>"><?= ucfirst($o['status']); ?></span>
                      </td>
                    </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr><td colspan="4" class="text-center py-4" style="color:var(--m-text-muted);"><i class="bi bi-inbox me-2"></i>Belum ada order</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- STOK RENDAH -->
        <div class="col-lg-4">
          <div class="m-card m-card-body h-100">
            <h6 style="font-weight:800;color:var(--m-green-800);margin-bottom:18px;">
              <i class="bi bi-exclamation-triangle me-2" style="color:#f59e0b;"></i>Stok Hampir Habis
            </h6>
            <?php if(mysqli_num_rows($r_stok) > 0): ?>
              <?php while($p = mysqli_fetch_assoc($r_stok)): ?>
              <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--m-border);">
                <span style="font-size:.875rem;max-width:150px;" class="text-truncate fw-600"><?= htmlspecialchars($p['nama_produk']); ?></span>
                <span class="fw-bold <?= $p['stok'] <= 2 ? 'text-danger' : ''; ?>" style="<?= $p['stok'] > 2 ? 'color:var(--m-green-600);' : ''; ?>">
                  <?= $p['stok']; ?> stok
                </span>
              </div>
              <?php endwhile; ?>
            <?php else: ?>
              <div class="m-empty" style="padding:20px;">
                <div class="empty-icon"><i class="bi bi-check-circle"></i></div>
                <h6>Semua stok aman</h6>
              </div>
            <?php endif; ?>
            <div class="mt-3">
              <a href="admin_produk.php" class="m-btn m-btn-outline m-btn-block m-btn-sm">
                <i class="bi bi-box-seam"></i>Kelola Produk
              </a>
            </div>
          </div>
        </div>

      </div>

      <!-- QUICK ACTIONS -->
      <div class="m-card m-card-body">
        <h6 style="font-weight:800;color:var(--m-green-800);margin-bottom:14px;">
          <i class="bi bi-lightning-charge me-2" style="color:var(--m-green-500);"></i>Aksi Cepat
        </h6>
        <div class="d-flex flex-wrap gap-2">
          <a href="tambah_produk.php" class="m-btn m-btn-primary m-btn-sm"><i class="bi bi-plus-lg"></i>Tambah Produk</a>
          <a href="orders.php"        class="m-btn m-btn-outline m-btn-sm"><i class="bi bi-bag-check"></i>Kelola Orders</a>
          <a href="data_user.php"     class="m-btn m-btn-outline m-btn-sm"><i class="bi bi-people"></i>Data User</a>
          <a href="laporan.php"       class="m-btn m-btn-outline m-btn-sm"><i class="bi bi-bar-chart-line"></i>Laporan</a>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Sidebar backdrop (mobile) -->
<div class="m-sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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
