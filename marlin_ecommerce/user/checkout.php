<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'user'){
    header("Location: ../auth/login_register.php");
    exit;
}

$user_id = $_SESSION['id'];

/* Ambil item cart beserta detail produk */
$cart_items = mysqli_query($conn, "
    SELECT cart.qty, products.id AS product_id, products.nama_produk, products.harga
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id='$user_id'
");
$items_data = [];
$total = 0;
while($row = mysqli_fetch_assoc($cart_items)){
    $subtotal = $row['harga'] * $row['qty'];
    $total   += $subtotal;
    $items_data[] = [
        'product_id'  => (int)$row['product_id'],
        'nama_produk' => $row['nama_produk'],
        'harga'       => (int)$row['harga'],
        'qty'         => (int)$row['qty'],
        'subtotal'    => $subtotal,
    ];
}

if($total == 0 || empty($items_data)){
    echo "<script>alert('Keranjang masih kosong!'); window.location='cart.php';</script>";
    exit;
}

/* Simpan order — selalu pickup */
mysqli_query($conn, "
    INSERT INTO orders (user_id, total, status, metode_pengambilan)
    VALUES ('$user_id', '$total', 'pending', 'pickup')
");
$order_id = mysqli_insert_id($conn);

/* Simpan order_items untuk laporan akurat (jika tabel ada) */
$tbl_check = mysqli_query($conn, "SHOW TABLES LIKE 'order_items'");
if(mysqli_num_rows($tbl_check) > 0 && $order_id){
    foreach($items_data as $item){
        $np  = mysqli_real_escape_string($conn, $item['nama_produk']);
        $pid = $item['product_id'];
        $hrg = $item['harga'];
        $qty = $item['qty'];
        $sub = $item['subtotal'];
        mysqli_query($conn, "
            INSERT INTO order_items (order_id, product_id, nama_produk, harga, qty, subtotal)
            VALUES ('$order_id','$pid','$np','$hrg','$qty','$sub')
        ");
        /* Kurangi stok produk */
        mysqli_query($conn, "
            UPDATE products SET stok = stok - $qty WHERE id = $pid AND stok >= $qty
        ");
    }
}

/* Kosongkan cart */
mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user_id'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout Berhasil — Marllin Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">
<style>
body {
  background: linear-gradient(160deg, var(--m-green-50) 0%, #fff 55%, #f0faf0 100%);
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
.co-wrap {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 16px;
}
.co-box {
  background: var(--m-surface);
  border: 1px solid var(--m-border);
  border-radius: var(--r-xl);
  padding: 48px 40px;
  text-align: center;
  max-width: 500px;
  width: 100%;
  box-shadow: var(--shadow-xl);
}
.co-icon {
  width: 84px; height: 84px;
  border-radius: 50%;
  background: var(--m-green-50);
  border: 2px solid var(--m-green-100);
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 22px;
  font-size: 2.4rem;
  color: var(--m-green-600);
}
.co-order-id {
  background: var(--m-gray-50);
  border: 1px solid var(--m-border);
  border-radius: var(--r-md);
  padding: 8px 18px;
  display: inline-block;
  margin: 12px 0;
  font-size: .82rem;
  color: var(--m-text-muted);
}
.co-total {
  font-size: 2.1rem;
  font-weight: 800;
  color: var(--m-green-800);
  margin: 12px 0 10px;
}
.info-pickup {
  background: #faf5ff;
  border: 1px solid #ddd6fe;
  border-radius: var(--r-lg);
  padding: 18px 20px;
  text-align: left;
  margin: 18px 0;
}
.info-pickup .ip-title {
  font-weight: 800;
  color: #5b21b6;
  font-size: .9rem;
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  gap: 7px;
}
.info-pickup .ip-row {
  display: flex;
  gap: 10px;
  align-items: flex-start;
  margin-bottom: 9px;
  font-size: .84rem;
  color: var(--m-text);
}
.info-pickup .ip-row:last-child { margin-bottom: 0; }
.info-pickup .ip-row i { color: #7c3aed; margin-top: 2px; min-width: 15px; }
@media(max-width:480px){ .co-box{ padding:36px 22px; } }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="m-user-navbar">
  <div class="container">
    <a class="m-navbar-brand" href="dashboard.php">
      <div class="brand-dot"><i class="bi bi-leaf-fill"></i></div>
      <span>Marllin Store</span>
    </a>
    <button class="m-toggler ms-auto me-2 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navCo">
      <i class="bi bi-list"></i>
    </button>
    <div class="collapse navbar-collapse d-lg-flex align-items-center gap-1 ms-auto" id="navCo">
      <a class="m-user-nav-link" href="dashboard.php"><i class="bi bi-house"></i>Dashboard</a>
      <a class="m-user-nav-link" href="produk.php"><i class="bi bi-grid"></i>Produk</a>
      <a class="m-user-nav-logout ms-lg-1" href="../logout.php"><i class="bi bi-box-arrow-right"></i>Logout</a>
    </div>
  </div>
</nav>

<div class="co-wrap">
  <div class="co-box">

    <div class="co-icon">
      <i class="bi bi-check-lg"></i>
    </div>

    <span class="m-pill mb-3"><i class="bi bi-leaf-fill"></i>Marllin Store</span>

    <h3 style="font-weight:800;color:var(--m-green-800);margin-bottom:6px;">Checkout Berhasil!</h3>
    <p style="color:var(--m-text-muted);margin-bottom:4px;">Terima kasih sudah berbelanja di Marllin Store 🌿</p>

    <div class="co-order-id">
      <i class="bi bi-hash me-1"></i>Order ID:
      <strong style="color:var(--m-text);">#<?= str_pad($order_id, 5, '0', STR_PAD_LEFT); ?></strong>
    </div>

    <div class="co-total">Rp <?= number_format($total, 0, ',', '.'); ?></div>

    <span class="m-badge m-badge-pending mb-3 d-inline-flex">
      <i class="bi bi-clock me-1"></i>Menunggu Pembayaran
    </span>

    <!-- Info Pickup -->
    <div class="info-pickup">
      <div class="ip-title"><i class="bi bi-shop"></i>Informasi Pengambilan di Toko</div>
      <div class="ip-row">
        <i class="bi bi-geo-alt-fill"></i>
        <span><strong>Alamat Toko:</strong><br>Jl. Raya Tajur Kp. Bantar Petey Rt04/Rw02, Kel. Tajur</span>
      </div>
      <div class="ip-row">
        <i class="bi bi-clock-fill"></i>
        <span><strong>Jam Operasional:</strong><br>Senin – Sabtu, 08.00 – 17.00 WIB</span>
      </div>
      <div class="ip-row">
        <i class="bi bi-info-circle-fill"></i>
        <span>Pesanan siap diambil setelah <strong>pembayaran dikonfirmasi</strong> oleh admin. Kami akan menghubungi Anda via WhatsApp.</span>
      </div>
      <div class="ip-row">
        <i class="bi bi-whatsapp"></i>
        <span>Konfirmasi &amp; info via WA:
          <a href="https://wa.me/6285773174533" target="_blank"
             style="color:#7c3aed;font-weight:700;text-decoration:none;">085773174533</a>
        </span>
      </div>
    </div>

    <p style="font-size:.84rem;color:var(--m-text-muted);margin-bottom:22px;line-height:1.7;">
      Selesaikan pembayaran terlebih dahulu. Setelah dikonfirmasi, datang ke toko dan tunjukkan nomor order Anda kepada petugas.
    </p>

    <div class="d-grid gap-2">
      <a href="pembayaran.php" class="m-btn m-btn-primary m-btn-block">
        <i class="bi bi-qr-code"></i>Bayar Sekarang
      </a>
      <a href="dashboard.php" class="m-btn m-btn-outline m-btn-block">
        <i class="bi bi-house"></i>Kembali ke Dashboard
      </a>
    </div>

    <!-- Trust badges -->
    <div class="row g-2 text-center mt-4 pt-3" style="border-top:1px solid var(--m-border);">
      <div class="col-4">
        <div style="font-size:1.3rem;">🌿</div>
        <div style="font-size:.7rem;color:var(--m-text-muted);">Ramah Lingkungan</div>
      </div>
      <div class="col-4">
        <div style="font-size:1.3rem;">🏪</div>
        <div style="font-size:.7rem;color:var(--m-text-muted);">Ambil di Toko</div>
      </div>
      <div class="col-4">
        <div style="font-size:1.3rem;">⭐</div>
        <div style="font-size:.7rem;color:var(--m-text-muted);">Kualitas Terjamin</div>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
