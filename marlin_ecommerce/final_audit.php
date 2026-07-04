<?php
/**
 * final_audit.php — Final Testing Report
 * http://localhost/marlin_ecommerce/final_audit.php
 */
error_reporting(E_ALL);
include 'config/koneksi.php';

$pass = []; $fail = []; $warn = [];
function p($msg) { global $pass; $pass[] = $msg; }
function f($msg) { global $fail; $fail[] = $msg; }
function w($msg) { global $warn; $warn[] = $msg; }

// ── 1. DATABASE ────────────────────────────────────────────────
$tables = ['users','products','cart','orders'];
foreach ($tables as $t) {
    $r = mysqli_query($conn, "SHOW TABLES LIKE '$t'");
    if (mysqli_num_rows($r) > 0) p("Tabel `$t` ada");
    else f("Tabel `$t` TIDAK ADA");
}

// Kolom orders
$cols_orders = [];
$r = mysqli_query($conn,"SHOW COLUMNS FROM orders");
while($c = mysqli_fetch_assoc($r)) $cols_orders[] = $c['Field'];
foreach (['id','user_id','total','status','metode_pengambilan','created_at'] as $col)
    in_array($col, $cols_orders) ? p("orders.$col ada") : f("orders.$col TIDAK ADA");

// Kolom products
$cols_prod = [];
$r = mysqli_query($conn,"SHOW COLUMNS FROM products");
while($c = mysqli_fetch_assoc($r)) $cols_prod[] = $c['Field'];
foreach (['id','nama_produk','deskripsi','harga','stok','gambar','created_at'] as $col)
    in_array($col, $cols_prod) ? p("products.$col ada") : f("products.$col TIDAK ADA");

// Kolom users
$cols_usr = [];
$r = mysqli_query($conn,"SHOW COLUMNS FROM users");
while($c = mysqli_fetch_assoc($r)) $cols_usr[] = $c['Field'];
foreach (['id','nama','no_wa','password','role','created_at'] as $col)
    in_array($col, $cols_usr) ? p("users.$col ada") : f("users.$col TIDAK ADA");

// ── 2. ADMIN DEFAULT ─────────────────────────────────────────
$r = mysqli_query($conn,"SELECT id,nama,email,role FROM users WHERE role='admin' LIMIT 1");
if (mysqli_num_rows($r) > 0) {
    $adm = mysqli_fetch_assoc($r);
    p("Admin default ada: {$adm['nama']} ({$adm['email']})");
} else f("Admin default TIDAK ADA — sistem tidak bisa login admin!");

// ── 3. PRODUK ──────────────────────────────────────────────────
$r = mysqli_query($conn,"SELECT COUNT(*) AS c FROM products");
$cnt = mysqli_fetch_assoc($r)['c'];
$cnt > 0 ? p("Produk: $cnt item di database") : w("Belum ada produk");

// ── 4. GAMBAR ──────────────────────────────────────────────────
$img_dir = __DIR__ . '/assets/img/';
is_dir($img_dir) ? p("Folder assets/img/ ada") : f("Folder assets/img/ TIDAK ADA");
is_dir(__DIR__.'/uploads') ? w("Folder /uploads/ ada (mungkin tidak dipakai)") : p("Tidak ada folder /uploads/ liar");

$r = mysqli_query($conn,"SELECT id,nama_produk,gambar FROM products");
$broken = 0;
while($row = mysqli_fetch_assoc($r)) {
    $g = $row['gambar'] ?? '';
    if (empty($g)) { f("ID{$row['id']} {$row['nama_produk']}: kolom gambar KOSONG"); $broken++; }
    elseif (!file_exists($img_dir.$g)) { f("ID{$row['id']} {$row['nama_produk']}: file [$g] TIDAK ADA"); $broken++; }
    elseif (filesize($img_dir.$g) === 0) { f("ID{$row['id']}: file 0 byte"); $broken++; }
}
$broken === 0 ? p("Semua gambar produk: file cocok dengan DB") : null;

// cek qris.jpg
file_exists($img_dir.'qris.jpg') ? p("qris.jpg ada ($img_dir)") : f("qris.jpg TIDAK ADA — QR bayar broken!");

// ── 5. FILE PHP KRITIS ─────────────────────────────────────────
$files = [
    'index.php','logout.php',
    'auth/login_register.php',
    'config/koneksi.php',
    'admin/dashboard_admin.php','admin/admin_produk.php','admin/tambah_produk.php',
    'admin/edit_produk.php','admin/hapus_produk.php','admin/orders.php',
    'admin/data_user.php','admin/laporan.php','admin/crop_save.php',
    'user/dashboard.php','user/produk.php','user/cart.php',
    'user/checkout.php','user/pembayaran.php','user/profile.php',
];
foreach ($files as $f_path) {
    $full = __DIR__ . '/' . $f_path;
    if (!file_exists($full)) f("FILE HILANG: $f_path");
    else {
        // cek syntax PHP
        $out = shell_exec('php -l "' . $full . '" 2>&1');
        if (strpos($out, 'No syntax errors') !== false) p("Syntax OK: $f_path");
        else f("Syntax ERROR: $f_path → " . trim($out));
    }
}

// ── 6. SESSION & SECURITY CHECK (static) ──────────────────────
$user_files  = ['user/dashboard.php','user/produk.php','user/cart.php','user/checkout.php','user/pembayaran.php','user/profile.php'];
$admin_files = ['admin/dashboard_admin.php','admin/admin_produk.php','admin/orders.php','admin/data_user.php'];
foreach ($user_files as $uf) {
    $c = file_get_contents(__DIR__.'/'.$uf);
    if (strpos($c,"session_start") !== false && strpos($c,"SESSION['id']") !== false) p("Auth guard: $uf");
    else f("Auth guard HILANG: $uf");
}
foreach ($admin_files as $af) {
    $c = file_get_contents(__DIR__.'/'.$af);
    if (strpos($c,"role.*admin") !== false || preg_match("/role.*admin/", $c)) p("Admin guard: $af");
    else f("Admin guard HILANG: $af");
}

// ── 7. VIEWPORT META ──────────────────────────────────────────
$check_vp = ['index.php','auth/login_register.php','user/dashboard.php','user/produk.php','user/cart.php','admin/dashboard_admin.php'];
foreach ($check_vp as $vp) {
    $c = file_get_contents(__DIR__.'/'.$vp);
    strpos($c,'viewport') !== false ? p("Viewport meta: $vp") : f("Viewport meta HILANG: $vp");
}

// ── 8. BOOTSTRAP & CSS ────────────────────────────────────────
file_exists(__DIR__.'/assets/css/marlin.css') ? p("marlin.css ada") : f("marlin.css TIDAK ADA");

// ── 9. HAPUS PRODUK — cek path gambar ────────────────────────
$c = file_get_contents(__DIR__.'/admin/hapus_produk.php');
if (strpos($c,'assets/img') !== false) {
    if (strpos($c,'realpath') === false && strpos($c,'__DIR__') === false)
        w("hapus_produk.php: pakai path relatif '../assets/img/' — bisa gagal di beberapa kondisi");
    else p("hapus_produk.php: path gambar pakai realpath/DIR");
}

// ── 10. LAPORAN — order_items vs cart ────────────────────────
$r = mysqli_query($conn,"SHOW TABLES LIKE 'order_items'");
if (mysqli_num_rows($r) > 0) p("Tabel order_items ada (laporan akurat)");
else w("Tabel order_items TIDAK ADA — laporan.php hitung dari tabel cart (bukan transaksi final)");

// ── 11. QRIS FILE SIZE ────────────────────────────────────────
if (file_exists($img_dir.'qris.jpg')) {
    $sz = filesize($img_dir.'qris.jpg');
    $sz > 1000 ? p("qris.jpg ukuran normal ($sz bytes)") : w("qris.jpg sangat kecil ($sz bytes) — mungkin placeholder");
}

// Ringkasan
$total_pass = count($pass);
$total_fail = count($fail);
$total_warn = count($warn);
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Final Audit Report</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Segoe UI',sans-serif;background:#f5f5f5;padding:24px;font-size:14px;color:#1a2e1a}
h1{color:#1b5e20;margin-bottom:6px;font-size:1.4rem}
.sub{color:#5a6b5a;font-size:.85rem;margin-bottom:20px}
.summary{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:24px}
.card{background:#fff;border-radius:10px;padding:18px;border:1px solid #ddd;text-align:center}
.card .num{font-size:2rem;font-weight:800;line-height:1}
.card .lbl{font-size:.78rem;margin-top:4px;color:#666}
.c-pass{border-color:#a7f3d0}.c-fail{border-color:#fca5a5}.c-warn{border-color:#fde68a}
.n-pass{color:#065f46}.n-fail{color:#991b1b}.n-warn{color:#92400e}
.section{background:#fff;border:1px solid #ddd;border-radius:10px;margin-bottom:16px;overflow:hidden}
.sec-head{padding:12px 16px;font-weight:700;font-size:.9rem;display:flex;align-items:center;gap:8px}
.sec-head.h-fail{background:#fef2f2;color:#991b1b;border-bottom:1px solid #fca5a5}
.sec-head.h-warn{background:#fffbeb;color:#92400e;border-bottom:1px solid #fde68a}
.sec-head.h-pass{background:#ecfdf5;color:#065f46;border-bottom:1px solid #a7f3d0}
ul{list-style:none;padding:10px 16px}
li{padding:5px 0;border-bottom:1px solid #f5f5f5;font-size:.83rem}
li:last-child{border:none}
.dot{display:inline-block;width:8px;height:8px;border-radius:50%;margin-right:8px;flex-shrink:0}
.d-pass{background:#10b981}.d-fail{background:#ef4444}.d-warn{background:#f59e0b}
.ready{background:#ecfdf5;border:1px solid #a7f3d0;border-radius:10px;padding:20px;text-align:center;margin-bottom:16px}
.not-ready{background:#fef2f2;border:1px solid #fca5a5;border-radius:10px;padding:20px;text-align:center;margin-bottom:16px}
</style></head><body>
<h1>🔍 Final Testing Report — Marlin Store</h1>
<p class="sub">Generated: <?= date('d/m/Y H:i:s') ?> | PHP <?= PHP_VERSION ?> | MySQL <?= mysqli_get_server_info($conn) ?></p>

<?php if ($total_fail === 0): ?>
<div class="ready">✅ <strong>SISTEM SIAP DEMO!</strong> Tidak ada critical error ditemukan.</div>
<?php else: ?>
<div class="not-ready">❌ <strong>ADA <?= $total_fail ?> MASALAH KRITIS</strong> yang harus diperbaiki sebelum demo.</div>
<?php endif; ?>

<div class="summary">
  <div class="card c-pass"><div class="num n-pass"><?= $total_pass ?></div><div class="lbl">✅ Passed</div></div>
  <div class="card c-fail"><div class="num n-fail"><?= $total_fail ?></div><div class="lbl">❌ Failed</div></div>
  <div class="card c-warn"><div class="num n-warn"><?= $total_warn ?></div><div class="lbl">⚠️ Warning</div></div>
</div>

<?php if (!empty($fail)): ?>
<div class="section">
  <div class="sec-head h-fail">❌ CRITICAL ISSUES (<?= count($fail) ?>)</div>
  <ul><?php foreach($fail as $f): ?><li><span class="dot d-fail"></span><?= htmlspecialchars($f) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<?php if (!empty($warn)): ?>
<div class="section">
  <div class="sec-head h-warn">⚠️ WARNINGS (<?= count($warn) ?>)</div>
  <ul><?php foreach($warn as $w): ?><li><span class="dot d-warn"></span><?= htmlspecialchars($w) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<div class="section">
  <div class="sec-head h-pass">✅ PASSED (<?= count($pass) ?>)</div>
  <ul><?php foreach($pass as $p): ?><li><span class="dot d-pass"></span><?= htmlspecialchars($p) ?></li><?php endforeach; ?></ul>
</div>

<p style="margin-top:16px;background:#fce4ec;padding:10px;border-radius:6px;font-size:.82rem">
  🗑️ Hapus file ini setelah selesai: <code>final_audit.php</code>
  <a href="?del=1" style="margin-left:12px;color:#b71c1c;font-weight:700">→ Hapus sekarang</a>
</p>
<?php if(isset($_GET['del'])){ @unlink(__FILE__); die('<p style="padding:20px;color:green">✅ File dihapus.</p>'); } ?>
</body></html>
