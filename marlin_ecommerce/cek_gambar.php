<?php
/**
 * cek_gambar.php — Audit & Fix Gambar Marlin Store
 * Akses: http://localhost/marlin_ecommerce/cek_gambar.php
 * Akses + fix: http://localhost/marlin_ecommerce/cek_gambar.php?fix=1
 * Hapus file ini setelah selesai.
 */
include "config/koneksi.php";

$IMG_DIR = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR;
$IMG_URL = 'assets/img/';

/* ─── Buat folder jika belum ada ─── */
if (!is_dir($IMG_DIR)) mkdir($IMG_DIR, 0755, true);

/* ─── Mode: fix atau audit ─── */
$do_fix = isset($_GET['fix']);
$log    = [];

/* ════════════════════════════════════════════════
   LANGKAH 1: Pindai & rename file fisik
   Semua file dengan spasi di nama → copy ke versi underscore
════════════════════════════════════════════════ */
$renamed_files = 0;
foreach (glob($IMG_DIR . '*.*') as $filepath) {
    if (!is_file($filepath)) continue;
    $bn = basename($filepath);
    if (strpos($bn, ' ') !== false) {
        $clean   = preg_replace('/\s+/', '_', $bn);
        $newpath = $IMG_DIR . $clean;
        if (!file_exists($newpath)) {
            if ($do_fix) {
                copy($filepath, $newpath);
                $log[] = ['type' => 'file_copied', 'from' => $bn, 'to' => $clean];
            } else {
                $log[] = ['type' => 'file_needs_copy', 'from' => $bn, 'to' => $clean];
            }
            $renamed_files++;
        }
    }
}

/* ════════════════════════════════════════════════
   LANGKAH 2: Audit & perbaiki kolom gambar di DB
   Ganti nama dengan spasi → nama dengan underscore
════════════════════════════════════════════════ */
$db_fixed   = 0;
$db_missing = 0;
$db_ok      = 0;
$products   = [];

$q = mysqli_query($conn, "SELECT id, nama_produk, gambar FROM products ORDER BY id");
while ($row = mysqli_fetch_assoc($q)) {
    $orig  = $row['gambar'] ?? '';
    $clean = preg_replace('/\s+/', '_', trim($orig));

    $db_updated  = false;
    $file_exists = false;
    $file_empty  = false;
    $note        = '';

    /* Update DB jika nama di DB mengandung spasi */
    if ($do_fix && $orig !== $clean && !empty($clean)) {
        $esc = mysqli_real_escape_string($conn, $clean);
        mysqli_query($conn, "UPDATE products SET gambar='$esc' WHERE id='{$row['id']}'");
        $db_updated = true;
        $db_fixed++;
        $note .= 'DB diperbaiki (spasi→underscore). ';
    }

    /* Cek keberadaan file fisik (pakai nama clean) */
    $filepath = $IMG_DIR . $clean;
    if (!empty($clean) && file_exists($filepath)) {
        $sz = filesize($filepath);
        if ($sz > 0) {
            $file_exists = true;
            $db_ok++;
        } else {
            $file_empty = true;
            $note .= 'File ada tapi 0 byte — perlu upload ulang. ';
            $db_missing++;
        }
    } else {
        $db_missing++;
        $note .= 'File tidak ada di server — perlu upload ulang. ';
    }

    $products[] = [
        'id'         => $row['id'],
        'nama'       => $row['nama_produk'],
        'gambar_lama'=> $orig,
        'gambar_baru'=> $db_updated ? $clean : $orig,
        'clean'      => $clean,
        'db_updated' => $db_updated,
        'file_exists'=> $file_exists,
        'file_empty' => $file_empty,
        'note'       => trim($note),
    ];
}

/* ════════════════════════════════════════════════
   LANGKAH 3: Daftar file fisik aktual
════════════════════════════════════════════════ */
$physical = [];
foreach (glob($IMG_DIR . '*.*') as $f) {
    if (!is_file($f)) continue;
    $bn = basename($f);
    $physical[$bn] = [
        'size'     => filesize($f),
        'has_space'=> strpos($bn, ' ') !== false,
        'is_empty' => filesize($f) === 0,
    ];
}
ksort($physical);

/* Statistik */
$total    = count($products);
$ok       = count(array_filter($products, fn($p) => $p['file_exists']));
$missing  = count(array_filter($products, fn($p) => !$p['file_exists'] && !$p['file_empty']));
$empty    = count(array_filter($products, fn($p) => $p['file_empty']));
$need_fix = count(array_filter($products, fn($p) => $p['gambar_lama'] !== $p['clean']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Audit Gambar — Marlin Store</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Segoe UI', sans-serif; background: #f5f9f5; color: #1a2e1a; padding: 24px 16px; }
.w { max-width: 1080px; margin: 0 auto; }
h1 { font-size: 1.4rem; color: #1b5e20; margin-bottom: 4px; }
.sub { font-size: .82rem; color: #5a6b5a; margin-bottom: 22px; }
h2 { font-size: .95rem; color: #2e7d32; margin: 24px 0 10px; display: flex; align-items: center; gap: 7px; }
.grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px; margin: 16px 0; }
.card { background: white; border: 1px solid #d4e6d4; border-radius: 10px; padding: 14px 18px; }
.card .v { font-size: 1.65rem; font-weight: 800; line-height: 1; }
.card .l { font-size: .72rem; color: #5a6b5a; margin-top: 3px; }
.ok  { color: #1b5e20; } .warn { color: #e65100; } .err { color: #b71c1c; } .info { color: #1565c0; }
.box { border-radius: 9px; padding: 12px 16px; margin-bottom: 12px; font-size: .84rem; line-height: 1.55; }
.box-ok   { background: #e8f5e9; border: 1px solid #a5d6a7; color: #1b5e20; }
.box-warn { background: #fff8e1; border: 1px solid #ffe082; color: #5d4037; }
.box-err  { background: #ffebee; border: 1px solid #ef9a9a; color: #b71c1c; }
.box-del  { background: #fce4ec; border: 1px solid #f48fb1; color: #880e4f; margin-top: 24px; }
table { width: 100%; border-collapse: collapse; background: white; border: 1px solid #d4e6d4; border-radius: 10px; overflow: hidden; font-size: .82rem; }
thead th { background: #1b5e20; color: white; padding: 9px 12px; text-align: left; font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; }
tbody td { padding: 9px 12px; border-bottom: 1px solid #e8f5e9; vertical-align: middle; }
tbody tr:last-child td { border-bottom: none; }
tbody tr:hover { background: #f0faf0; }
code { background: #f0f4f0; padding: 2px 5px; border-radius: 4px; font-size: .78rem; word-break: break-all; }
.b { display: inline-flex; align-items: center; gap: 3px; padding: 2px 8px; border-radius: 50px; font-size: .7rem; font-weight: 700; white-space: nowrap; }
.b-ok    { background: #d1fae5; color: #065f46; }
.b-miss  { background: #fee2e2; color: #991b1b; }
.b-empty { background: #fef3c7; color: #92400e; }
.b-fix   { background: #dbeafe; color: #1e40af; }
.b-space { background: #fff3e0; color: #e65100; }
.btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 20px; border-radius: 7px; font-weight: 700; font-size: .875rem; text-decoration: none; cursor: pointer; }
.btn-fix  { background: #1b5e20; color: white; }
.btn-fix:hover { background: #2e7d32; color: white; }
.btn-sec  { background: #e8f5e9; color: #1b5e20; margin-left: 8px; }
.thumb { width: 44px; height: 44px; object-fit: cover; border-radius: 6px; border: 1px solid #d4e6d4; display: block; }
.no-img { width: 44px; height: 44px; border-radius: 6px; border: 1px dashed #fca5a5; background: #fef2f2; display: flex; align-items: center; justify-content: center; font-size: .6rem; color: #ef4444; text-align: center; line-height: 1.2; }
</style>
</head>
<body>
<div class="w">

<h1>🔍 Audit Gambar — Marlin Store</h1>
<p class="sub">
  Mode: <strong><?= $do_fix ? '⚡ AUTO-FIX AKTIF' : '🔍 Audit Saja (belum ada perubahan)'; ?></strong>
  &nbsp;·&nbsp; Folder: <code>assets/img/</code> (<?= count($physical); ?> file fisik)
</p>

<?php if ($do_fix): ?>
  <div class="box box-ok">
    ✅ <strong>Fix selesai!</strong>
    <?php if ($db_fixed): ?>
      <?= $db_fixed; ?> nama gambar di database diperbaiki (spasi→underscore).
    <?php endif; ?>
    <?php if ($renamed_files): ?>
      <?= $renamed_files; ?> file fisik di-copy ke nama bersih.
    <?php endif; ?>
    <?php if (!$db_fixed && !$renamed_files): ?>
      Tidak ada yang perlu diperbaiki — semua sudah bersih.
    <?php endif; ?>
    <a href="cek_gambar.php" class="btn btn-sec" style="margin-left:12px;display:inline-flex;">Refresh →</a>
  </div>
  <?php foreach ($log as $entry): ?>
    <div class="box box-ok" style="font-size:.8rem;">
      📄 <?= htmlspecialchars($entry['from']); ?> → <?= htmlspecialchars($entry['to']); ?>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <?php $total_problems = $missing + $empty + $need_fix + $renamed_files; ?>
  <?php if ($total_problems > 0): ?>
    <div class="box box-warn">
      ⚠️ Ditemukan <strong><?= $total_problems; ?> masalah</strong>.
      Klik <strong>Jalankan Fix</strong> untuk memperbaiki otomatis.
    </div>
  <?php else: ?>
    <div class="box box-ok">✅ Semua gambar terdeteksi normal!</div>
  <?php endif; ?>
  <a href="cek_gambar.php?fix=1" class="btn btn-fix">⚡ Jalankan Fix Otomatis</a>
  <a href="admin/admin_produk.php" class="btn btn-sec">Panel Admin →</a>
<?php endif; ?>

<!-- ── STATISTIK ── -->
<div class="grid">
  <div class="card"><div class="v info"><?= $total; ?></div><div class="l">Total Produk</div></div>
  <div class="card"><div class="v ok"><?= $ok; ?></div><div class="l">✅ Gambar OK</div></div>
  <div class="card"><div class="v err"><?= $missing; ?></div><div class="l">❌ File Hilang</div></div>
  <div class="card"><div class="v warn"><?= $empty; ?></div><div class="l">⚠️ File Kosong</div></div>
  <div class="card"><div class="v warn"><?= $need_fix; ?></div><div class="l">⚠️ DB Perlu Fix</div></div>
  <div class="card"><div class="v ok"><?= count($physical); ?></div><div class="l">File Fisik</div></div>
</div>

<!-- ── PRODUK YANG PERLU UPLOAD ULANG ── -->
<?php $needs_upload = array_filter($products, fn($p) => !$p['file_exists']); ?>
<?php if ($needs_upload): ?>
<div class="box box-err">
  <strong>❌ <?= count($needs_upload); ?> produk perlu upload ulang gambarnya:</strong><br><br>
  <?php foreach ($needs_upload as $p): ?>
    • <a href="admin/edit_produk.php?id=<?= $p['id']; ?>"
         style="color:#b71c1c;font-weight:700;"><?= htmlspecialchars($p['nama']); ?></a>
      <span style="color:#888;">(<?= htmlspecialchars($p['clean']); ?>)</span><br>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- ── DETAIL SEMUA PRODUK ── -->
<h2>📦 Detail Setiap Produk</h2>
<div style="overflow-x:auto;">
<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Preview</th>
      <th>Nama Produk</th>
      <th>Nilai di DB (gambar)</th>
      <th>Status File</th>
      <th>Catatan</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($products as $p):
      $disp = $do_fix ? $p['gambar_baru'] : $p['gambar_lama'];
    ?>
    <tr>
      <td><?= $p['id']; ?></td>
      <td>
        <?php if ($p['file_exists']): ?>
          <img class="thumb"
               src="<?= $IMG_URL . rawurlencode($p['clean']); ?>"
               onerror="this.style.display='none'" alt="">
        <?php else: ?>
          <div class="no-img">No<br>File</div>
        <?php endif; ?>
      </td>
      <td><?= htmlspecialchars($p['nama']); ?></td>
      <td>
        <?php if ($p['db_updated']): ?>
          <code style="color:#999;text-decoration:line-through;"><?= htmlspecialchars($p['gambar_lama']); ?></code>
          <span style="color:#5a6b5a;margin:0 3px;">→</span>
        <?php endif; ?>
        <code><?= htmlspecialchars($disp); ?></code>
        <?php if ($p['db_updated']): ?><span class="b b-fix">DB Fixed</span><?php endif; ?>
        <?php if (!$do_fix && $p['gambar_lama'] !== $p['clean']): ?>
          <span class="b b-space">⚠ Ada Spasi</span>
        <?php endif; ?>
      </td>
      <td>
        <?php if ($p['file_exists']): ?>
          <span class="b b-ok">✅ OK</span>
        <?php elseif ($p['file_empty']): ?>
          <span class="b b-empty">⚠ 0 Byte</span>
        <?php else: ?>
          <span class="b b-miss">❌ Hilang</span>
        <?php endif; ?>
      </td>
      <td style="color:#5a6b5a;font-size:.76rem;"><?= htmlspecialchars($p['note'] ?: '—'); ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>

<!-- ── FILE FISIK ── -->
<h2>📁 File di <code>assets/img/</code></h2>
<div style="overflow-x:auto;">
<table>
  <thead><tr><th>#</th><th>Preview</th><th>Nama File</th><th>Ukuran</th><th>Status</th></tr></thead>
  <tbody>
    <?php $n = 1; foreach ($physical as $fn => $info): ?>
    <tr>
      <td><?= $n++; ?></td>
      <td>
        <?php if (!$info['is_empty']): ?>
          <img class="thumb" src="<?= $IMG_URL . rawurlencode($fn); ?>"
               onerror="this.style.display='none'" alt="">
        <?php else: ?>
          <div class="no-img">0B</div>
        <?php endif; ?>
      </td>
      <td><code><?= htmlspecialchars($fn); ?></code></td>
      <td><?= $info['is_empty'] ? '<span style="color:#ef4444">0 byte</span>' : number_format($info['size'] / 1024, 1) . ' KB'; ?></td>
      <td>
        <?php if ($info['is_empty']): ?>
          <span class="b b-empty">⚠ Kosong</span>
        <?php elseif ($info['has_space']): ?>
          <span class="b b-space">⚠ Nama Spasi</span>
        <?php else: ?>
          <span class="b b-ok">✅ OK</span>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>

<div class="box box-del" style="margin-top:24px;">
  🗑️ <strong>PENTING:</strong> Hapus file ini setelah selesai!
  <a href="?delete=1" style="color:#880e4f;font-weight:700;margin-left:12px;">→ Hapus cek_gambar.php sekarang</a>
</div>

</div>
</body>
</html>
<?php
if (isset($_GET['delete'])) {
    @unlink(__FILE__);
    die('<p style="font-family:sans-serif;padding:24px;color:green;">✅ File berhasil dihapus.</p>');
}
?>
