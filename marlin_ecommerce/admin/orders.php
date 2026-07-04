<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login_register.php"); exit;
}

if(isset($_POST['update_status'])){
    $order_id = (int)$_POST['order_id'];
    $status   = mysqli_real_escape_string($conn, $_POST['status']);
    if(in_array($status, ['pending','paid','done','cancelled'])){
        mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id='$order_id'");
    }
    header("Location: orders.php?updated=1"); exit;
}

$filter = "";
if(isset($_GET['filter']) && in_array($_GET['filter'], ['pending','paid','done','cancelled'])){
    $filter = mysqli_real_escape_string($conn, $_GET['filter']);
}
$where = $filter ? "WHERE orders.status='$filter'" : "";

$r_orders = mysqli_query($conn, "
    SELECT orders.*, users.nama, users.no_wa FROM orders
    LEFT JOIN users ON orders.user_id = users.id
    $where ORDER BY orders.id DESC
");
$total_orders = mysqli_num_rows($r_orders);

$cnt_pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM orders WHERE status='pending'"))['c'] ?? 0;
$cnt_paid    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM orders WHERE status='paid'"))['c']    ?? 0;
$cnt_done    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM orders WHERE status='done'"))['c']    ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orders — Marllin Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">
<style>
.filter-chip {
  display:inline-flex; align-items:center;
  padding:6px 16px; border-radius:var(--r-full);
  font-size:.82rem; font-weight:600;
  text-decoration:none;
  border:1.5px solid var(--m-border);
  color:var(--m-text-muted);
  transition:all var(--t);
}
.filter-chip:hover { border-color:var(--m-green-400); color:var(--m-green-700); background:var(--m-green-50); }
.filter-chip.on { background:var(--m-green-800); border-color:var(--m-green-800); color:white; }
.status-sel {
  background:var(--m-surface);
  border:1.5px solid var(--m-border);
  border-radius:var(--r-sm);
  color:var(--m-text);
  padding:5px 10px;
  font-size:.82rem;
  font-family:inherit;
  transition:border-color var(--t);
}
.status-sel:focus { border-color:var(--m-green-500); outline:none; }
.btn-set {
  display:inline-flex; align-items:center; justify-content:center;
  width:30px; height:30px;
  background:var(--m-green-800); color:white;
  border:none; border-radius:var(--r-sm);
  cursor:pointer; font-size:.85rem;
  transition:background var(--t);
}
.btn-set:hover { background:var(--m-green-600); }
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
    <a href="orders.php"          class="m-sidebar-link active"><i class="bi bi-bag-check"></i>Orders</a>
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
          <div class="m-topbar-title">Manajemen Orders</div>
          <div class="m-topbar-sub"><?= $total_orders; ?> order ditemukan</div>
        </div>
      </div>
    </div>

    <div class="m-content">

      <?php if(isset($_GET['updated'])): ?>
        <div class="m-alert m-alert-success mb-4">
          <i class="bi bi-check-circle-fill"></i><span>Status order berhasil diperbarui.</span>
        </div>
      <?php endif; ?>

      <!-- STAT MINI -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
          <div class="m-stat-card">
            <div class="m-stat-value" style="color:#f59e0b;"><?= $cnt_pending; ?></div>
            <div class="m-stat-label"><i class="bi bi-clock me-1"></i>Pending</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="m-stat-card">
            <div class="m-stat-value" style="color:var(--m-green-600);"><?= $cnt_paid; ?></div>
            <div class="m-stat-label"><i class="bi bi-check me-1"></i>Sudah Bayar</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="m-stat-card">
            <div class="m-stat-value" style="color:#3b82f6;"><?= $cnt_done; ?></div>
            <div class="m-stat-label"><i class="bi bi-check-all me-1"></i>Selesai</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="m-stat-card">
            <div class="m-stat-value"><?= $cnt_pending + $cnt_paid + $cnt_done; ?></div>
            <div class="m-stat-label"><i class="bi bi-list me-1"></i>Total</div>
          </div>
        </div>
      </div>

      <!-- FILTER -->
      <div class="d-flex gap-2 flex-wrap mb-4">
        <a href="orders.php"                  class="filter-chip <?= !$filter       ? 'on' : ''; ?>">Semua</a>
        <a href="orders.php?filter=pending"   class="filter-chip <?= $filter==='pending'   ? 'on' : ''; ?>"><i class="bi bi-clock me-1"></i>Pending</a>
        <a href="orders.php?filter=paid"      class="filter-chip <?= $filter==='paid'      ? 'on' : ''; ?>"><i class="bi bi-check me-1"></i>Sudah Bayar</a>
        <a href="orders.php?filter=done"      class="filter-chip <?= $filter==='done'      ? 'on' : ''; ?>"><i class="bi bi-check-all me-1"></i>Selesai</a>
        <a href="orders.php?filter=cancelled" class="filter-chip <?= $filter==='cancelled' ? 'on' : ''; ?>"><i class="bi bi-x-circle me-1"></i>Dibatalkan</a>
      </div>

      <!-- TABLE -->
      <div class="m-table-wrap">
        <div class="table-responsive">
          <table class="m-table">
            <thead>
              <tr><th>#Order</th><th>Pelanggan</th><th>No WA</th><th>Total</th><th>Status</th><th>Ubah Status</th></tr>
            </thead>
            <tbody>
              <?php if($total_orders > 0): ?>
                <?php while($o = mysqli_fetch_assoc($r_orders)): ?>
                <tr>
                  <td><strong style="color:var(--m-green-700);">#<?= str_pad($o['id'],5,'0',STR_PAD_LEFT); ?></strong></td>
                  <td><?= htmlspecialchars($o['nama'] ?? 'Unknown'); ?></td>
                  <td>
                    <?php if(!empty($o['no_wa'])): ?>
                      <a href="https://wa.me/62<?= ltrim($o['no_wa'],'0'); ?>" target="_blank"
                         style="color:var(--m-green-700);text-decoration:none;font-size:.85rem;">
                        <i class="bi bi-whatsapp me-1" style="color:#25D366;"></i><?= htmlspecialchars($o['no_wa']); ?>
                      </a>
                    <?php else: ?><span style="color:var(--m-gray-400);">-</span><?php endif; ?>
                  </td>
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
                  <td>
                    <form method="POST" class="d-flex gap-1 align-items-center">
                      <input type="hidden" name="order_id" value="<?= $o['id']; ?>">
                      <select name="status" class="status-sel">
                        <option value="pending"   <?= $o['status']==='pending'   ? 'selected':''; ?>>Pending</option>
                        <option value="paid"      <?= $o['status']==='paid'      ? 'selected':''; ?>>Paid</option>
                        <option value="done"      <?= $o['status']==='done'      ? 'selected':''; ?>>Done</option>
                        <option value="cancelled" <?= $o['status']==='cancelled' ? 'selected':''; ?>>Cancelled</option>
                      </select>
                      <button type="submit" name="update_status" class="btn-set" title="Simpan">
                        <i class="bi bi-check-lg"></i>
                      </button>
                    </form>
                  </td>
                </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6" class="text-center py-5" style="color:var(--m-text-muted);">
                    <i class="bi bi-inbox d-block mb-2" style="font-size:2rem;opacity:.4;"></i>Belum ada order
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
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
