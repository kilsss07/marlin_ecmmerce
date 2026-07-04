<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Live Test — Marlin Store</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Segoe UI',sans-serif;background:#f0f4f0;padding:20px;color:#1a2e1a}
h1{color:#1b5e20;margin-bottom:4px;font-size:1.3rem}
.sub{color:#666;font-size:.82rem;margin-bottom:20px}
.section{background:white;border-radius:10px;border:1px solid #d4e6d4;margin-bottom:16px;overflow:hidden}
.sec-title{background:#1b5e20;color:white;padding:10px 16px;font-weight:700;font-size:.875rem}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:8px;padding:12px}
a.btn{display:flex;align-items:center;gap:8px;padding:9px 14px;border-radius:7px;
  background:#e8f5e9;color:#1b5e20;text-decoration:none;font-size:.82rem;font-weight:600;
  border:1px solid #c8e6c9;transition:all .15s}
a.btn:hover{background:#1b5e20;color:white;border-color:#1b5e20}
a.btn.danger{background:#fef2f2;color:#991b1b;border-color:#fecaca}
a.btn.danger:hover{background:#991b1b;color:white}
a.btn.warn{background:#fffbeb;color:#92400e;border-color:#fde68a}
.icon{font-size:.9rem;flex-shrink:0}
.img-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:8px;padding:12px}
.img-card{text-align:center;border:1px solid #eee;border-radius:6px;overflow:hidden;background:#f9f9f9}
.img-card img{width:100%;height:90px;object-fit:cover;display:block}
.img-card .name{font-size:.68rem;padding:4px;word-break:break-all;color:#555}
.img-card.fail{border-color:#fca5a5}
.img-card.fail .name{color:#991b1b}
.info{padding:12px 16px;font-size:.82rem;color:#555;border-top:1px solid #f0f0f0}
.info b{color:#1a2e1a}
.badge{display:inline-block;padding:2px 8px;border-radius:20px;font-size:.72rem;font-weight:700}
.b-ok{background:#d1fae5;color:#065f46}
.b-fail{background:#fee2e2;color:#991b1b}
.b-warn{background:#fef3c7;color:#92400e}
</style>
</head>
<body>

<h1>🧪 Live Test — Marlin Store</h1>
<p class="sub">Klik setiap link untuk test langsung di browser. Tab baru akan terbuka.</p>

<!-- SESSION INFO -->
<?php session_start(); include 'config/koneksi.php'; ?>
<div class="section">
  <div class="sec-title">📋 Status Sesi & Server</div>
  <div class="info">
    <b>PHP:</b> <?= PHP_VERSION ?> &nbsp;|&nbsp;
    <b>Session:</b> <?= isset($_SESSION['id']) ? "Login sebagai <b>{$_SESSION['nama']}</b> ({$_SESSION['role']})" : '<span class="badge b-warn">Belum login</span>' ?> &nbsp;|&nbsp;
    <b>DB:</b> <?= $conn ? '<span class="badge b-ok">Terhubung</span>' : '<span class="badge b-fail">Gagal</span>' ?> &nbsp;|&nbsp;
    <b>Base URL:</b> <?= 'http://'.$_SERVER['HTTP_HOST'].'/marlin_ecommerce/' ?>
  </div>
  <div class="info">
    <b>Produk di DB:</b> <?= mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM products"))['c'] ?> &nbsp;|&nbsp;
    <b>Users:</b> <?= mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM users"))['c'] ?> &nbsp;|&nbsp;
    <b>Orders:</b> <?= mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM orders"))['c'] ?> &nbsp;|&nbsp;
    <b>Cart rows:</b> <?= mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM cart"))['c'] ?>
  </div>
</div>

<!-- NAVIGASI UTAMA -->
<div class="section">
  <div class="sec-title">🔗 Halaman Utama</div>
  <div class="grid">
    <a class="btn" href="index.php" target="_blank"><span class="icon">🏠</span>Landing Page (index.php)</a>
    <a class="btn" href="auth/login_register.php" target="_blank"><span class="icon">🔐</span>Login / Register</a>
    <a class="btn" href="logout.php" target="_blank"><span class="icon">🚪</span>Logout</a>
  </div>
</div>

<!-- USER PAGES -->
<div class="section">
  <div class="sec-title">👤 Halaman User (perlu login user)</div>
  <div class="grid">
    <a class="btn" href="user/dashboard.php" target="_blank"><span class="icon">📊</span>User Dashboard</a>
    <a class="btn" href="user/produk.php" target="_blank"><span class="icon">🛍️</span>Produk</a>
    <a class="btn" href="user/cart.php" target="_blank"><span class="icon">🛒</span>Keranjang (Cart)</a>
    <a class="btn" href="user/checkout.php" target="_blank"><span class="icon">✅</span>Checkout</a>
    <a class="btn" href="user/pembayaran.php" target="_blank"><span class="icon">💳</span>Pembayaran / QRIS</a>
    <a class="btn" href="user/profile.php" target="_blank"><span class="icon">👤</span>Profile User</a>
  </div>
</div>

<!-- ADMIN PAGES -->
<div class="section">
  <div class="sec-title">🛠️ Halaman Admin (perlu login admin)</div>
  <div class="grid">
    <a class="btn" href="admin/dashboard_admin.php" target="_blank"><span class="icon">📈</span>Dashboard Admin</a>
    <a class="btn" href="admin/admin_produk.php" target="_blank"><span class="icon">📦</span>Kelola Produk</a>
    <a class="btn" href="admin/tambah_produk.php" target="_blank"><span class="icon">➕</span>Tambah Produk</a>
    <a class="btn" href="admin/orders.php" target="_blank"><span class="icon">🧾</span>Kelola Orders</a>
    <a class="btn" href="admin/data_user.php" target="_blank"><span class="icon">👥</span>Data User</a>
    <a class="btn" href="admin/laporan.php" target="_blank"><span class="icon">📊</span>Laporan</a>
  </div>
</div>

<!-- GAMBAR -->
<div class="section">
  <div class="sec-title">🖼️ Test Gambar Produk (dari root)</div>
  <?php
  $img_dir = __DIR__ . '/assets/img/';
  $q = mysqli_query($conn, "SELECT id, nama_produk, gambar FROM products ORDER BY id");
  ?>
  <div class="img-grid">
    <?php while($p = mysqli_fetch_assoc($q)):
      $g   = $p['gambar'] ?? '';
      $url = 'assets/img/' . rawurlencode($g);
      $fp  = $img_dir . $g;
      $ada = !empty($g) && file_exists($fp) && filesize($fp) > 0;
    ?>
    <div class="img-card <?= $ada ? '' : 'fail' ?>">
      <?php if($ada): ?>
        <img src="<?= $url ?>" alt="" onerror="this.parentElement.classList.add('fail');this.src='';this.style.height='90px';this.style.background='#fef2f2'">
      <?php else: ?>
        <div style="height:90px;background:#fef2f2;display:flex;align-items:center;justify-content:center;color:#fca5a5;font-size:1.5rem;">✗</div>
      <?php endif; ?>
      <div class="name"><?= htmlspecialchars($g ?: 'KOSONG') ?></div>
    </div>
    <?php endwhile; ?>
  </div>
  <div class="info">
    <b>assets/img/ path:</b> <code><?= $img_dir ?></code> &nbsp;|&nbsp;
    <b>realpath:</b> <code><?= realpath($img_dir) ?: '❌ null' ?></code>
  </div>
</div>

<!-- CSS & ASSETS -->
<div class="section">
  <div class="sec-title">🎨 Assets CSS & File Kritis</div>
  <div class="grid">
    <a class="btn" href="assets/css/marlin.css" target="_blank"><span class="icon">🎨</span>marlin.css</a>
    <a class="btn" href="assets/img/qris.jpg" target="_blank"><span class="icon">📱</span>qris.jpg (QRIS)</a>
    <a class="btn <?= file_exists(__DIR__.'/final_audit.php') ? 'warn' : 'danger' ?>"
       href="final_audit.php" target="_blank">
      <span class="icon">🔍</span>final_audit.php <?= file_exists(__DIR__.'/final_audit.php') ? '(ada, hapus!)' : '(tidak ada)' ?>
    </a>
    <a class="btn <?= file_exists(__DIR__.'/run_fix.php') ? 'warn' : 'danger' ?>"
       href="run_fix.php" target="_blank">
      <span class="icon">🔧</span>run_fix.php <?= file_exists(__DIR__.'/run_fix.php') ? '(jalankan dulu!)' : '(tidak ada)' ?>
    </a>
  </div>
</div>

<!-- QUICK LOGIN TEST -->
<div class="section">
  <div class="sec-title">🔑 Kredensial Login (dari DB)</div>
  <?php
  $admins = mysqli_query($conn,"SELECT nama,email,no_wa FROM users WHERE role='admin' LIMIT 3");
  $users  = mysqli_query($conn,"SELECT nama,no_wa FROM users WHERE role='user' LIMIT 3");
  ?>
  <div class="info">
    <b>Admin (login pakai email + password):</b><br>
    <?php while($a = mysqli_fetch_assoc($admins)): ?>
      &nbsp;• <?= htmlspecialchars($a['nama']) ?> — email: <b><?= htmlspecialchars($a['email'] ?? '-') ?></b><br>
    <?php endwhile; ?>
  </div>
  <div class="info">
    <b>User (login pakai No. WA + password):</b><br>
    <?php while($u = mysqli_fetch_assoc($users)): ?>
      &nbsp;• <?= htmlspecialchars($u['nama']) ?> — WA: <b><?= htmlspecialchars($u['no_wa']) ?></b><br>
    <?php endwhile; ?>
    <?php if(mysqli_num_rows($users) === 0): ?>
      <span class="badge b-warn">⚠ Belum ada user terdaftar — coba register dulu</span>
    <?php endif; ?>
  </div>
</div>

<!-- URL PATHS CHECK -->
<div class="section">
  <div class="sec-title">📍 Path & URL Check</div>
  <?php
  $checks = [
    'index.php'                => __DIR__.'/index.php',
    'auth/login_register.php' => __DIR__.'/auth/login_register.php',
    'user/dashboard.php'      => __DIR__.'/user/dashboard.php',
    'user/produk.php'         => __DIR__.'/user/produk.php',
    'user/cart.php'           => __DIR__.'/user/cart.php',
    'user/checkout.php'       => __DIR__.'/user/checkout.php',
    'user/pembayaran.php'     => __DIR__.'/user/pembayaran.php',
    'user/profile.php'        => __DIR__.'/user/profile.php',
    'admin/dashboard_admin.php' => __DIR__.'/admin/dashboard_admin.php',
    'admin/admin_produk.php'  => __DIR__.'/admin/admin_produk.php',
    'admin/orders.php'        => __DIR__.'/admin/orders.php',
    'admin/laporan.php'       => __DIR__.'/admin/laporan.php',
    'admin/data_user.php'     => __DIR__.'/admin/data_user.php',
    'assets/css/marlin.css'   => __DIR__.'/assets/css/marlin.css',
    'config/koneksi.php'      => __DIR__.'/config/koneksi.php',
    'logout.php'              => __DIR__.'/logout.php',
  ];
  ?>
  <div style="padding:12px 16px;display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:4px;">
  <?php foreach($checks as $rel => $abs): ?>
    <div style="font-size:.78rem;padding:4px 0;border-bottom:1px solid #f5f5f5;display:flex;align-items:center;gap:6px;">
      <span><?= file_exists($abs) ? '✅' : '❌' ?></span>
      <code style="color:<?= file_exists($abs) ? '#065f46' : '#991b1b' ?>"><?= $rel ?></code>
    </div>
  <?php endforeach; ?>
  </div>
</div>

<!-- INSTRUKSI -->
<div style="background:#e8f5e9;border:1px solid #c8e6c9;border-radius:10px;padding:14px;margin-bottom:16px;font-size:.82rem;">
  <b>📋 Langkah testing:</b><br>
  1. Jalankan <a href="run_fix.php" target="_blank"><b>run_fix.php</b></a> terlebih dahulu (tambah kolom DB + tabel order_items)<br>
  2. Buka <a href="auth/login_register.php" target="_blank"><b>Login</b></a> → register user baru atau login dengan kredensial di atas<br>
  3. Test semua link di atas satu per satu<br>
  4. Hapus file test ini setelah selesai
</div>

<p style="background:#fce4ec;padding:10px;border-radius:6px;font-size:.82rem">
  🗑️ <b>Hapus file ini setelah testing:</b> <code>test_live.php</code>
  <a href="?del=1" style="margin-left:12px;color:#b71c1c;font-weight:700">→ Hapus sekarang</a>
</p>
<?php if(isset($_GET['del'])){ @unlink(__FILE__); die('<p style="padding:20px;color:green">✅ File dihapus.</p>'); } ?>
</body></html>
