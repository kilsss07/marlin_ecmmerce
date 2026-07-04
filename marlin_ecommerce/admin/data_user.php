<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login_register.php"); exit;
}

/* ── HAPUS USER ── */
if(isset($_GET['hapus'])){
    $hapus_id = (int)$_GET['hapus'];

    /* Cegah admin menghapus dirinya sendiri */
    if($hapus_id === (int)$_SESSION['id']){
        header("Location: data_user.php?err=self"); exit;
    }

    /* Pastikan target adalah user biasa, bukan admin */
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE id='$hapus_id' AND role='user'");
    if(mysqli_num_rows($cek) > 0){
        /* Cascade delete: cart & orders sudah ditangani FK ON DELETE CASCADE */
        mysqli_query($conn, "DELETE FROM users WHERE id='$hapus_id' AND role='user'");
        header("Location: data_user.php?deleted=1"); exit;
    }
    header("Location: data_user.php?err=notfound"); exit;
}

$search = "";
if(isset($_GET['search']) && !empty(trim($_GET['search']))){
    $search  = mysqli_real_escape_string($conn, trim($_GET['search']));
    $r_users = mysqli_query($conn,"SELECT * FROM users WHERE role='user' AND (nama LIKE '%$search%' OR no_wa LIKE '%$search%') ORDER BY id DESC");
} else {
    $r_users = mysqli_query($conn,"SELECT * FROM users WHERE role='user' ORDER BY id DESC");
}
$total = mysqli_num_rows($r_users);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data User — Marllin Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">
<style>
.avatar-sm {
  width:36px; height:36px; min-width:36px;
  border-radius:50%;
  background:linear-gradient(135deg, var(--m-green-600), var(--m-green-400));
  display:flex; align-items:center; justify-content:center;
  color:white; font-weight:800; font-size:.85rem;
}

/* Modal konfirmasi hapus */
.del-modal-backdrop {
  display:none;
  position:fixed; inset:0;
  background:rgba(0,0,0,.45);
  z-index:1050;
  align-items:center;
  justify-content:center;
}
.del-modal-backdrop.show { display:flex; }
.del-modal {
  background:var(--m-surface);
  border-radius:var(--r-xl);
  padding:32px 28px;
  max-width:380px;
  width:90%;
  box-shadow:0 20px 60px rgba(0,0,0,.2);
  text-align:center;
  animation:modalIn .18s ease;
}
@keyframes modalIn {
  from { transform:scale(.94); opacity:0; }
  to   { transform:scale(1);   opacity:1; }
}
.del-modal .del-icon {
  width:60px; height:60px;
  border-radius:50%;
  background:#fee2e2;
  border:2px solid #fecaca;
  display:flex; align-items:center; justify-content:center;
  margin:0 auto 16px;
  font-size:1.6rem;
  color:#dc2626;
}
.del-modal h6 { font-weight:800; color:var(--m-text); margin-bottom:8px; font-size:1rem; }
.del-modal p  { font-size:.875rem; color:var(--m-text-muted); margin-bottom:22px; line-height:1.6; }
.del-modal .user-badge {
  display:inline-flex; align-items:center; gap:7px;
  background:var(--m-gray-50); border:1px solid var(--m-border);
  border-radius:var(--r-full); padding:5px 14px;
  font-size:.82rem; font-weight:700; color:var(--m-text);
  margin-bottom:20px;
}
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
    <a href="data_user.php"       class="m-sidebar-link active"><i class="bi bi-people"></i>Data User</a>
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
          <div class="m-topbar-title">Data User</div>
          <div class="m-topbar-sub"><?= $total; ?> user<?= $search ? " cocok \"".htmlspecialchars($search)."\"" : " terdaftar"; ?></div>
        </div>
      </div>
    </div>

    <div class="m-content">

      <!-- ALERTS -->
      <?php if(isset($_GET['deleted'])): ?>
        <div class="m-alert m-alert-success mb-4" id="alertDel">
          <i class="bi bi-check-circle-fill"></i>
          <span>User berhasil dihapus dari sistem.</span>
        </div>
        <script>setTimeout(()=>{ const a=document.getElementById('alertDel'); if(a) a.style.display='none'; },3500);</script>
      <?php endif; ?>

      <?php if(isset($_GET['err'])): ?>
        <div class="m-alert m-alert-danger mb-4">
          <i class="bi bi-exclamation-circle-fill"></i>
          <span>
            <?php
              if($_GET['err']==='self') echo 'Tidak dapat menghapus akun Anda sendiri.';
              else echo 'User tidak ditemukan atau tidak dapat dihapus.';
            ?>
          </span>
        </div>
      <?php endif; ?>

      <!-- SEARCH -->
      <div class="m-card m-card-body mb-4" style="padding:14px 18px;">
        <form method="GET">
          <div class="m-input-group">
            <span class="m-addon"><i class="bi bi-search"></i></span>
            <input type="text" name="search" placeholder="Cari nama atau nomor WA..." value="<?= htmlspecialchars($search); ?>">
            <button type="submit" style="background:var(--m-green-800);color:white;padding:0 18px;border:none;cursor:pointer;font-weight:700;font-size:.85rem;">
              Cari
            </button>
            <?php if($search): ?>
              <a href="data_user.php" class="m-addon m-addon-right" style="color:var(--m-gray-600);padding:0 12px;text-decoration:none;">
                <i class="bi bi-x-lg"></i>
              </a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- TABLE -->
      <div class="m-table-wrap">
        <div class="table-responsive">
          <table class="m-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama</th>
                <th>No WhatsApp</th>
                <th>Total Order</th>
                <th>Total Belanja</th>
                <th style="text-align:center;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if($total > 0): ?>
                <?php $no=1; while($u=mysqli_fetch_assoc($r_users)): ?>
                  <?php
                    $uid  = $u['id'];
                    $uord = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS cnt, SUM(total) AS sum FROM orders WHERE user_id='$uid'"));
                    $cnt_order = $uord['cnt'] ?? 0;
                  ?>
                  <tr>
                    <td style="color:var(--m-text-muted);"><?= $no++; ?></td>
                    <td>
                      <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sm"><?= strtoupper(substr($u['nama'],0,1)); ?></div>
                        <span style="font-weight:600;"><?= htmlspecialchars($u['nama']); ?></span>
                      </div>
                    </td>
                    <td>
                      <a href="https://wa.me/62<?= ltrim($u['no_wa'],'0'); ?>" target="_blank"
                         style="color:var(--m-green-700);text-decoration:none;font-size:.875rem;">
                        <i class="bi bi-whatsapp me-1" style="color:#25D366;"></i><?= htmlspecialchars($u['no_wa']); ?>
                      </a>
                    </td>
                    <td><span class="m-badge m-badge-new"><?= $cnt_order; ?> order</span></td>
                    <td style="font-weight:700;color:var(--m-green-700);">
                      Rp <?= number_format($uord['sum'] ?? 0, 0, ',', '.'); ?>
                    </td>
                    <td style="text-align:center;">
                      <button
                        class="m-btn m-btn-danger m-btn-sm"
                        onclick="confirmHapus(<?= $uid; ?>, '<?= addslashes(htmlspecialchars($u['nama'])); ?>', <?= $cnt_order; ?>)"
                        title="Hapus user ini">
                        <i class="bi bi-trash"></i>
                      </button>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6" class="text-center py-5" style="color:var(--m-text-muted);">
                    <i class="bi bi-people d-block mb-2" style="font-size:2rem;opacity:.4;"></i>Tidak ada user ditemukan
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

<!-- ── MODAL KONFIRMASI HAPUS ── -->
<div class="del-modal-backdrop" id="delModal" onclick="closeModal(event)">
  <div class="del-modal">
    <div class="del-icon"><i class="bi bi-person-x-fill"></i></div>
    <h6>Hapus User?</h6>
    <p>Anda akan menghapus akun:</p>
    <div class="user-badge">
      <i class="bi bi-person-circle"></i>
      <span id="modalUserName">—</span>
    </div>
    <p id="modalWarning" style="display:none;background:#fff7ed;border:1px solid #fed7aa;border-radius:var(--r-md);padding:10px 14px;font-size:.82rem;color:#92400e;margin-bottom:18px;">
      <i class="bi bi-exclamation-triangle-fill me-1"></i>
      User ini memiliki <strong id="modalOrderCount">0</strong> order.
      Semua data order akan ikut terhapus.
    </p>
    <p style="margin-bottom:22px;">Tindakan ini <strong>tidak dapat dibatalkan</strong>.</p>
    <div class="d-flex gap-2 justify-content-center">
      <button class="m-btn m-btn-outline" onclick="closeModal()"
              style="min-width:100px;">
        <i class="bi bi-x-lg"></i>Batal
      </button>
      <a id="btnHapusConfirm" href="#"
         class="m-btn m-btn-danger"
         style="min-width:120px;">
        <i class="bi bi-trash"></i>Ya, Hapus
      </a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmHapus(id, nama, orderCount) {
  document.getElementById('modalUserName').textContent = nama;
  document.getElementById('btnHapusConfirm').href = 'data_user.php?hapus=' + id
    + '<?= $search ? "&search=".urlencode($search) : ""; ?>';

  const warn = document.getElementById('modalWarning');
  if (orderCount > 0) {
    document.getElementById('modalOrderCount').textContent = orderCount;
    warn.style.display = 'block';
  } else {
    warn.style.display = 'none';
  }

  document.getElementById('delModal').classList.add('show');
}

function closeModal(e) {
  /* Tutup hanya jika klik backdrop, bukan isi modal */
  if (!e || e.target === document.getElementById('delModal')) {
    document.getElementById('delModal').classList.remove('show');
  }
}

/* Tutup modal dengan ESC */
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') document.getElementById('delModal').classList.remove('show');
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
