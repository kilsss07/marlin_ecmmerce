<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'user'){
    header("Location: ../auth/login_register.php");
    exit;
}

$user_id = $_SESSION['id'];

if(isset($_GET['hapus'])){
    $hapus_id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM cart WHERE id='$hapus_id' AND user_id='$user_id'");
    header("Location: cart.php?deleted=1");
    exit;
}

if(isset($_POST['update_qty'])){
    $cart_id = (int)$_POST['cart_id'];
    $qty     = max(1, (int)$_POST['qty']);
    mysqli_query($conn, "UPDATE cart SET qty='$qty' WHERE id='$cart_id' AND user_id='$user_id'");
    header("Location: cart.php?updated=1");
    exit;
}

$data = mysqli_query($conn, "
    SELECT cart.id, cart.qty, products.nama_produk, products.harga, products.gambar, products.stok
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = '$user_id'
");

$grand_total = 0;
$items = [];
while($row = mysqli_fetch_assoc($data)){
    $row['subtotal'] = $row['harga'] * $row['qty'];
    $grand_total += $row['subtotal'];
    $items[] = $row;
}
$total_cart = array_sum(array_column($items, 'qty'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Keranjang — Marllin Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">
<style>
.prod-thumb {
  width: 64px; height: 64px;
  object-fit: cover;
  border-radius: var(--r-md);
  border: 1px solid var(--m-border);
  background: var(--m-gray-100);
  flex-shrink: 0;
}
.qty-ctrl { display: flex; align-items: center; gap: 6px; }
.qty-ctrl input {
  width: 58px;
  padding: 6px 8px;
  border: 1.5px solid var(--m-border);
  border-radius: var(--r-sm);
  font-size: 0.88rem;
  text-align: center;
  color: var(--m-text);
  background: var(--m-surface);
  font-family: inherit;
  transition: border-color var(--t);
}
.qty-ctrl input:focus { border-color: var(--m-green-500); outline: none; box-shadow: 0 0 0 3px rgba(76,175,80,.1); }
.qty-btn {
  display: inline-flex; align-items: center; justify-content: center;
  width: 30px; height: 30px;
  border: 1.5px solid var(--m-border);
  border-radius: var(--r-sm);
  background: var(--m-surface);
  color: var(--m-green-600);
  cursor: pointer;
  transition: all var(--t);
  font-size: 0.82rem;
}
.qty-btn:hover { background: var(--m-green-50); border-color: var(--m-green-400); }
.summary-sticky {
  background: var(--m-surface);
  border: 1px solid var(--m-border);
  border-radius: var(--r-xl);
  padding: 24px;
  position: sticky;
  top: 80px;
}
.summary-line {
  display: flex; justify-content: space-between;
  padding: 9px 0;
  font-size: 0.88rem;
  color: var(--m-text-muted);
  border-bottom: 1px solid var(--m-gray-100);
}
.summary-grand {
  display: flex; justify-content: space-between;
  padding-top: 14px;
  margin-top: 4px;
  font-size: 1.05rem;
  font-weight: 800;
  color: var(--m-green-800);
  border-top: 2px solid var(--m-border);
}
/* Info pickup */
.pickup-info-box {
  background: #faf5ff;
  border: 1px solid #ddd6fe;
  border-radius: var(--r-md);
  padding: 13px 15px;
  display: flex;
  gap: 11px;
  align-items: flex-start;
}
.pickup-info-box .pi-icon {
  width: 34px; height: 34px; min-width: 34px;
  border-radius: 9px;
  background: #ede9fe;
  color: #6d28d9;
  display: flex; align-items: center; justify-content: center;
  font-size: 1rem;
}
.pickup-info-box .pi-title {
  font-size: .82rem;
  font-weight: 700;
  color: #5b21b6;
  margin-bottom: 2px;
}
.pickup-info-box .pi-desc {
  font-size: .78rem;
  color: var(--m-text-muted);
  line-height: 1.5;
}

/* ── Cart mobile card (tampil di xs, sembunyikan tabel) ── */
.cart-cards-mobile { display: none; }
.cart-item-card {
  background: var(--m-surface);
  border: 1px solid var(--m-border);
  border-radius: var(--r-lg);
  padding: 14px;
  margin-bottom: 10px;
}
.cart-item-card .ci-top {
  display: flex; gap: 12px; align-items: flex-start; margin-bottom: 10px;
}
.cart-item-card .ci-thumb {
  width: 70px; height: 70px; flex-shrink: 0;
  border-radius: var(--r-sm); object-fit: cover;
  border: 1px solid var(--m-border); background: var(--m-gray-100);
}
.cart-item-card .ci-thumb-placeholder {
  width: 70px; height: 70px; flex-shrink: 0;
  border-radius: var(--r-sm);
  background: var(--m-gray-100); border: 1px solid var(--m-border);
  display: flex; align-items: center; justify-content: center;
  color: var(--m-gray-400); font-size: 1.4rem;
}
.cart-item-card .ci-name { font-size: .9rem; font-weight: 700; color: var(--m-text); margin-bottom: 3px; }
.cart-item-card .ci-price { font-size: .82rem; color: var(--m-text-muted); }
.cart-item-card .ci-bottom {
  display: flex; align-items: center; justify-content: space-between; gap: 10px;
}
.cart-item-card .ci-subtotal { font-size: .95rem; font-weight: 800; color: var(--m-green-700); }

@media (max-width: 576px) {
  .cart-table-desktop { display: none !important; }
  .cart-cards-mobile  { display: block !important; }
  .summary-sticky { position: static; top: auto; }
}</style>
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
      <a class="m-user-nav-link active" href="cart.php">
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

  <?php if(isset($_GET['deleted'])): ?>
    <div class="m-alert m-alert-success mb-3">
      <i class="bi bi-check-circle-fill"></i><span>Item berhasil dihapus dari keranjang.</span>
    </div>
  <?php endif; ?>
  <?php if(isset($_GET['updated'])): ?>
    <div class="m-alert m-alert-success mb-3">
      <i class="bi bi-check-circle-fill"></i><span>Jumlah produk berhasil diperbarui.</span>
    </div>
  <?php endif; ?>

  <!-- Page header -->
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h4 style="font-weight:800;color:var(--m-green-800);margin-bottom:2px;">
        <i class="bi bi-cart3 me-2" style="color:var(--m-green-500);"></i>Keranjang Belanja
      </h4>
      <small style="color:var(--m-text-muted);"><?= count($items); ?> item dalam keranjang</small>
    </div>
    <a href="produk.php" class="m-btn m-btn-ghost m-btn-sm"><i class="bi bi-arrow-left"></i>Lanjut Belanja</a>
  </div>

  <div class="row g-4">

    <!-- TABEL KERANJANG -->
    <div class="col-lg-8">
      <?php if(count($items) > 0): ?>

        <!-- Desktop: tabel -->
        <div class="m-table-wrap cart-table-desktop">
          <table class="m-table">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($items as $row): ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <?php
                      $gambar_cart = trim($row['gambar'] ?? '');
                      $img_dir_cart = realpath(__DIR__ . '/../assets/img') . DIRECTORY_SEPARATOR;
                      $img_path_cart = $img_dir_cart . $gambar_cart;
                      if (!empty($gambar_cart) && !empty($img_dir_cart) && file_exists($img_path_cart) && filesize($img_path_cart) > 0):
                    ?>
                    <img class="prod-thumb"
                         src="../assets/img/<?= rawurlencode($gambar_cart); ?>"
                         alt="<?= htmlspecialchars($row['nama_produk']); ?>">
                    <?php else: ?>
                    <div class="prod-thumb d-flex align-items-center justify-content-center" style="background:var(--m-gray-100);border-radius:var(--r-sm);">
                      <i class="bi bi-image" style="color:var(--m-gray-400);font-size:1.2rem;"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                      <div style="font-weight:700;font-size:.9rem;color:var(--m-text);"><?= htmlspecialchars($row['nama_produk']); ?></div>
                      <small style="color:var(--m-text-muted);"><i class="bi bi-box-seam me-1"></i>Stok: <?= $row['stok']; ?></small>
                    </div>
                  </div>
                </td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td>
                  <form method="POST">
                    <input type="hidden" name="cart_id" value="<?= $row['id']; ?>">
                    <div class="qty-ctrl">
                      <input type="number" name="qty" value="<?= $row['qty']; ?>" min="1" max="<?= $row['stok']; ?>">
                      <button type="submit" name="update_qty" class="qty-btn" title="Update jumlah">
                        <i class="bi bi-arrow-repeat"></i>
                      </button>
                    </div>
                  </form>
                </td>
                <td><strong style="color:var(--m-green-700);">Rp <?= number_format($row['subtotal'], 0, ',', '.'); ?></strong></td>
                <td>
                  <a href="cart.php?hapus=<?= $row['id']; ?>" class="m-btn m-btn-danger m-btn-sm"
                     onclick="return confirm('Hapus item ini dari keranjang?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Mobile: card layout -->
        <div class="cart-cards-mobile">
          <?php foreach($items as $row):
            $gambar_cart = trim($row['gambar'] ?? '');
            $img_dir_cart = realpath(__DIR__ . '/../assets/img') . DIRECTORY_SEPARATOR;
            $img_path_cart = $img_dir_cart . $gambar_cart;
            $img_ok = !empty($gambar_cart) && !empty($img_dir_cart) && file_exists($img_path_cart) && filesize($img_path_cart) > 0;
          ?>
          <div class="cart-item-card">
            <div class="ci-top">
              <?php if($img_ok): ?>
                <img class="ci-thumb"
                     src="../assets/img/<?= rawurlencode($gambar_cart); ?>"
                     alt="<?= htmlspecialchars($row['nama_produk']); ?>">
              <?php else: ?>
                <div class="ci-thumb-placeholder"><i class="bi bi-image"></i></div>
              <?php endif; ?>
              <div style="flex:1;min-width:0;">
                <div class="ci-name"><?= htmlspecialchars($row['nama_produk']); ?></div>
                <div class="ci-price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?> / item</div>
                <div style="font-size:.75rem;color:var(--m-gray-400);margin-top:2px;">
                  <i class="bi bi-box-seam me-1"></i>Stok: <?= $row['stok']; ?>
                </div>
              </div>
              <a href="cart.php?hapus=<?= $row['id']; ?>"
                 class="m-btn m-btn-danger m-btn-sm"
                 style="align-self:flex-start;padding:6px 10px;"
                 onclick="return confirm('Hapus item ini dari keranjang?')">
                <i class="bi bi-trash"></i>
              </a>
            </div>
            <div class="ci-bottom">
              <form method="POST" class="d-flex align-items-center gap-2">
                <input type="hidden" name="cart_id" value="<?= $row['id']; ?>">
                <div class="qty-ctrl">
                  <input type="number" name="qty" value="<?= $row['qty']; ?>" min="1" max="<?= $row['stok']; ?>">
                  <button type="submit" name="update_qty" class="qty-btn" title="Update">
                    <i class="bi bi-arrow-repeat"></i>
                  </button>
                </div>
              </form>
              <div class="ci-subtotal">Rp <?= number_format($row['subtotal'], 0, ',', '.'); ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="m-empty" style="background:var(--m-surface);border:1px solid var(--m-border);border-radius:var(--r-xl);">
          <div class="empty-icon"><i class="bi bi-cart-x"></i></div>
          <h6>Keranjang masih kosong</h6>
          <p>Temukan produk daur ulang berkualitas dan tambahkan ke keranjang</p>
          <a href="produk.php" class="m-btn m-btn-primary m-btn-sm mt-3"><i class="bi bi-grid"></i>Lihat Produk</a>
        </div>
      <?php endif; ?>
    </div>

    <!-- RINGKASAN PESANAN -->
    <div class="col-lg-4">
      <div class="summary-sticky">
        <h6 style="font-weight:800;color:var(--m-green-800);margin-bottom:18px;">
          <i class="bi bi-receipt me-2" style="color:var(--m-green-500);"></i>Ringkasan Pesanan
        </h6>

        <div class="summary-line">
          <span>Subtotal (<?= count($items); ?> item)</span>
          <span>Rp <?= number_format($grand_total, 0, ',', '.'); ?></span>
        </div>
        <div class="summary-grand">
          <span>Total</span>
          <span>Rp <?= number_format($grand_total, 0, ',', '.'); ?></span>
        </div>

        <!-- INFO PICKUP -->
        <div class="pickup-info-box mt-4">
          <div class="pi-icon"><i class="bi bi-shop"></i></div>
          <div>
            <div class="pi-title"><i class="bi bi-shop me-1"></i>Ambil di Toko (Pickup)</div>
            <div class="pi-desc">
              Jl. Raya Tajur Kp. Bantar Petey Rt04/Rw02, Kel. Tajur<br>
              Senin – Sabtu, 08.00 – 17.00 WIB
            </div>
          </div>
        </div>

        <div class="d-grid gap-2 mt-3">
          <?php if(count($items) > 0): ?>
            <a href="checkout.php"
               class="m-btn m-btn-primary m-btn-block"
               onclick="return confirm('Lanjutkan checkout? Keranjang akan dikosongkan dan pesanan dibuat.')">
              <i class="bi bi-bag-check-fill"></i>Checkout Sekarang
            </a>
          <?php else: ?>
            <button class="m-btn m-btn-block" disabled
              style="background:var(--m-gray-100);color:var(--m-gray-400);cursor:not-allowed;border-radius:var(--r-md);">
              <i class="bi bi-bag-x"></i>Keranjang Kosong
            </button>
          <?php endif; ?>
          <a href="produk.php" class="m-btn m-btn-outline m-btn-block">
            <i class="bi bi-arrow-left"></i>Lanjut Belanja
          </a>
        </div>

        <div class="mt-4 pt-3" style="border-top:1px solid var(--m-border);">
          <div class="d-flex align-items-center gap-2 mb-2" style="font-size:.78rem;color:var(--m-text-muted);">
            <i class="bi bi-shield-check" style="color:var(--m-green-500);"></i>Produk berkualitas &amp; bergaransi
          </div>
          <div class="d-flex align-items-center gap-2" style="font-size:.78rem;color:var(--m-text-muted);">
            <i class="bi bi-whatsapp" style="color:#25D366;"></i>Dukungan via WhatsApp 7 hari
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
