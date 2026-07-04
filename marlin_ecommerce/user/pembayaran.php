<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'user'){
    header("Location: ../auth/login_register.php");
    exit;
}

$user_id = $_SESSION['id'];

if(isset($_POST['konfirmasi'])){
    mysqli_query($conn, "
        UPDATE orders SET status='paid'
        WHERE user_id='$user_id' AND status='pending'
        ORDER BY id DESC LIMIT 1
    ");
    header("Location: pembayaran.php?confirmed=1");
    exit;
}

$res_order = mysqli_query($conn, "
    SELECT * FROM orders WHERE user_id='$user_id' AND status='pending'
    ORDER BY id DESC LIMIT 1
");
$order = mysqli_fetch_assoc($res_order);

$res_cart = mysqli_query($conn, "SELECT SUM(qty) AS total FROM cart WHERE user_id='$user_id'");
$total_cart = mysqli_fetch_assoc($res_cart)['total'] ?? 0;

$res_all = mysqli_query($conn, "
    SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pembayaran — Marllin Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">
<style>
.step-item { display:flex; align-items:flex-start; gap:13px; margin-bottom:14px; }
.step-num {
  width:28px; height:28px; min-width:28px;
  border-radius:50%;
  background:var(--m-green-800);
  color:white;
  display:flex; align-items:center; justify-content:center;
  font-weight:700; font-size:.78rem; flex-shrink:0;
}
.step-text { font-size:.875rem; color:var(--m-text-muted); line-height:1.6; }
.step-text strong { color:var(--m-text); }
.qr-frame {
  background: white;
  border: 2px solid var(--m-green-100);
  border-radius: var(--r-xl);
  padding: 20px 20px 14px;
  text-align: center;
  display: inline-block;
  box-shadow: var(--shadow-md);
  max-width: 260px;
  width: 100%;
}
.qr-frame img {
  width: 100%;
  max-width: 200px;
  height: auto;
  display: block;
  margin: 0 auto 10px;
  border-radius: 8px;
}
.qr-frame .qr-label {
  font-size: .82rem;
  font-weight: 700;
  color: var(--m-green-700);
  margin-bottom: 2px;
}
.qr-frame .qr-sublabel {
  font-size: .72rem;
  color: var(--m-text-muted);
}
.tagihan-box {
  background:var(--m-green-50);
  border:1px solid var(--m-green-100);
  border-radius:var(--r-xl);
  padding:22px;
  text-align:center;
}
.tagihan-box .amount {
  font-size:1.9rem; font-weight:800;
  color:var(--m-green-800); margin:8px 0 6px;
}
.pickup-steps {
  background:#faf5ff;
  border:1px solid #ddd6fe;
  border-radius:var(--r-lg);
  padding:16px 18px;
  margin-bottom:16px;
}
.pickup-steps .ps-title {
  font-weight:700;
  color:#5b21b6;
  font-size:.875rem;
  margin-bottom:12px;
  display:flex;
  align-items:center;
  gap:7px;
}
.pickup-steps .step-num { background:#7c3aed; }

@media (max-width: 576px) {
  .tagihan-box .amount { font-size: 1.5rem; }
  .qr-frame { max-width: 220px; padding: 16px 16px 10px; }
}
</style>
</head>
<body style="background:var(--m-gray-50);">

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
      <a class="m-user-nav-link" href="produk.php"><i class="bi bi-grid"></i>Produk</a>
      <a class="m-user-nav-link" href="cart.php">
        <i class="bi bi-cart3"></i>Keranjang
        <?php if($total_cart > 0): ?>
          <span class="m-cart-count"><?= $total_cart; ?></span>
        <?php endif; ?>
      </a>
      <a class="m-user-nav-link active" href="pembayaran.php"><i class="bi bi-credit-card"></i>Pembayaran</a>
      <a class="m-user-nav-link" href="profile.php"><i class="bi bi-person-circle"></i>Profile</a>
      <a class="m-user-nav-logout ms-lg-1" href="../logout.php"><i class="bi bi-box-arrow-right"></i>Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">

  <?php if(isset($_GET['confirmed'])): ?>
    <div class="m-alert m-alert-success mb-4">
      <i class="bi bi-check-circle-fill"></i>
      <span><strong>Pembayaran dikonfirmasi!</strong> Pesanan Anda sedang diproses. Kami akan menghubungi Anda via WhatsApp saat pesanan siap diambil.</span>
    </div>
  <?php endif; ?>

  <!-- Page title -->
  <div class="mb-4">
    <h4 style="font-weight:800;color:var(--m-green-800);margin-bottom:2px;">
      <i class="bi bi-credit-card me-2" style="color:var(--m-green-500);"></i>Pembayaran
    </h4>
    <small style="color:var(--m-text-muted);">Selesaikan pembayaran, lalu ambil pesanan langsung di toko</small>
  </div>

  <div class="row g-4">

    <!-- KIRI: Instruksi bayar + QR -->
    <div class="col-lg-5">
      <div class="m-card m-card-body">
        <h6 style="font-weight:800;color:var(--m-green-800);margin-bottom:20px;">
          <i class="bi bi-qr-code-scan me-2" style="color:var(--m-green-500);"></i>Cara Pembayaran
        </h6>

        <div class="step-item">
          <div class="step-num">1</div>
          <div class="step-text">Buka aplikasi pembayaran Anda ( GOPAY)</div>
        </div>
        <div class="step-item">
          <div class="step-num">2</div>
          <div class="step-text">Pilih <strong>Scan QR</strong> atau transfer ke nomor WA: <strong>085773174533</strong></div>
        </div>
        <div class="step-item">
          <div class="step-num">3</div>
          <div class="step-text">Masukkan nominal sesuai total tagihan Anda</div>
        </div>
        <div class="step-item" style="margin-bottom:0;">
          <div class="step-num">4</div>
          <div class="step-text">Klik <strong>"Saya Sudah Bayar"</strong> setelah transfer selesai</div>
        </div>

        <div class="text-center mt-4">
          <div class="qr-frame">
            <img src="../assets/img/qris.jpg"
                 alt="QR Code Pembayaran QRIS Marllin Store"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
            <div style="display:none;width:200px;height:200px;border:2px dashed var(--m-border);border-radius:8px;align-items:center;justify-content:center;margin:0 auto 10px;flex-direction:column;gap:6px;color:var(--m-gray-400);">
              <i class="bi bi-qr-code" style="font-size:2.5rem;"></i>
              <span style="font-size:.72rem;">qris.jpg tidak ditemukan</span>
            </div>
            <div class="qr-label">Scan QRIS / GoPay</div>
            <div class="qr-sublabel">Marllin Store</div>
          </div>
        </div>

        <div class="text-center mt-3 px-2" style="font-size:.83rem;color:var(--m-green-700);font-weight:600;line-height:1.6;">
          <i class="bi bi-qr-code-scan me-1"></i>
          Silakan scan QRIS/GoPay untuk melakukan pembayaran.
        </div>

        <div class="text-center mt-3" style="font-size:.85rem;color:var(--m-text-muted);">
          <i class="bi bi-whatsapp me-1" style="color:#25D366;"></i>
          Konfirmasi via WA:
          <a href="https://wa.me/6285773174533" target="_blank"
             style="color:var(--m-green-700);font-weight:700;text-decoration:none;">085773174533</a>
        </div>
      </div>
    </div>

    <!-- KANAN: Tagihan + riwayat -->
    <div class="col-lg-7">

      <!-- TAGIHAN AKTIF -->
      <?php if($order): ?>
        <div class="m-card m-card-body mb-4">
          <h6 style="font-weight:800;color:var(--m-green-800);margin-bottom:18px;">
            <i class="bi bi-receipt me-2" style="color:var(--m-green-500);"></i>Tagihan Aktif
          </h6>

          <div class="tagihan-box mb-4">
            <div style="font-size:.82rem;color:var(--m-text-muted);">
              <i class="bi bi-cart-check me-1"></i>Total Tagihan
            </div>
            <div class="amount">Rp <?= number_format($order['total'], 0, ',', '.'); ?></div>
            <span class="m-badge m-badge-pending"><i class="bi bi-clock me-1"></i>Menunggu Pembayaran</span>
            <div style="font-size:.78rem;color:var(--m-text-muted);margin-top:8px;">
              Order #<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?>
            </div>
          </div>

          <!-- Langkah pengambilan di toko -->
          <div class="pickup-steps">
            <div class="ps-title"><i class="bi bi-shop"></i>Cara Pengambilan di Toko</div>
            <div class="step-item">
              <div class="step-num">1</div>
              <div class="step-text">Selesaikan pembayaran via QR atau transfer di atas</div>
            </div>
            <div class="step-item">
              <div class="step-num">2</div>
              <div class="step-text">Tunggu konfirmasi dari kami via <strong>WhatsApp 085773174533</strong></div>
            </div>
            <div class="step-item">
              <div class="step-num">3</div>
              <div class="step-text">Datang ke toko: <strong>Jl. Raya Tajur Kp. Bantar Petey Rt04/Rw02, Kel. Tajur</strong> &middot; Senin–Sabtu 08.00–17.00 WIB</div>
            </div>
            <div class="step-item" style="margin-bottom:0;">
              <div class="step-num">4</div>
              <div class="step-text">Tunjukkan nomor order <strong>#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></strong> kepada petugas</div>
            </div>
          </div>

          <form method="POST" onsubmit="return confirm('Konfirmasi pembayaran untuk order ini?')">
            <button type="submit" name="konfirmasi"
              class="m-btn m-btn-primary m-btn-block" style="border-radius:var(--r-md);padding:13px;">
              <i class="bi bi-check-circle-fill"></i>Saya Sudah Bayar
            </button>
          </form>
        </div>

      <?php else: ?>
        <div class="m-card m-card-body mb-4">
          <div class="m-empty" style="padding:32px 20px;">
            <div class="empty-icon"><i class="bi bi-check-circle"></i></div>
            <h6>Tidak ada tagihan aktif</h6>
            <p>Semua pesanan sudah dibayar atau belum ada pesanan baru.</p>
            <a href="produk.php" class="m-btn m-btn-outline m-btn-sm mt-2">
              <i class="bi bi-grid"></i>Belanja Lagi
            </a>
          </div>
        </div>
      <?php endif; ?>

      <!-- RIWAYAT -->
      <div class="m-card m-card-body">
        <h6 style="font-weight:800;color:var(--m-green-800);margin-bottom:18px;">
          <i class="bi bi-clock-history me-2" style="color:var(--m-green-500);"></i>Riwayat Pesanan
        </h6>
        <?php if(mysqli_num_rows($res_all) > 0): ?>
          <div class="m-table-wrap">
            <table class="m-table">
              <thead>
                <tr><th>#Order</th><th>Total</th><th>Status</th><th>Tanggal</th></tr>
              </thead>
              <tbody>
                <?php while($o = mysqli_fetch_assoc($res_all)): ?>
                <tr>
                  <td><small style="color:var(--m-text-muted);">#<?= str_pad($o['id'],5,'0',STR_PAD_LEFT); ?></small></td>
                  <td>Rp <?= number_format($o['total'],0,',','.'); ?></td>
                  <td>
                    <?php
                      $st = strtolower($o['status'] ?? 'pending');
                      if($st==='paid') $cls='m-badge m-badge-paid';
                      elseif($st==='done') $cls='m-badge m-badge-done';
                      elseif($st==='cancelled') $cls='m-badge m-badge-cancelled';
                      else $cls='m-badge m-badge-pending';
                    ?>
                    <span class="<?= $cls; ?>"><?= ucfirst($o['status']); ?></span>
                  </td>
                  <td style="font-size:.82rem;color:var(--m-text-muted);">
                    <?= isset($o['created_at']) ? date('d/m/Y', strtotime($o['created_at'])) : '-'; ?>
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="m-empty" style="padding:28px 20px;">
            <div class="empty-icon"><i class="bi bi-inbox"></i></div>
            <h6>Belum ada riwayat</h6>
            <p>Riwayat pesanan Anda akan muncul di sini</p>
          </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
