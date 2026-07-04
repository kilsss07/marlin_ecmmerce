<?php
/**
 * debug_img.php — Cek URL gambar yang dirender ke browser
 * Akses: http://localhost/marlin_ecommerce/debug_img.php
 * Hapus setelah selesai debug.
 */
include "config/koneksi.php";

$q = mysqli_query($conn, "SELECT id, nama_produk, gambar FROM products ORDER BY id");
$rows = [];
while ($r = mysqli_fetch_assoc($q)) $rows[] = $r;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Debug Gambar</title>
<style>
body { font-family: monospace; background: #f5f5f5; padding: 20px; }
table { border-collapse: collapse; width: 100%; background: white; }
th { background: #1b5e20; color: white; padding: 8px 12px; text-align: left; font-size: .8rem; }
td { padding: 8px 12px; border-bottom: 1px solid #eee; font-size: .82rem; vertical-align: middle; }
img { width: 60px; height: 60px; object-fit: cover; border: 1px solid #ccc; }
.ok   { color: green; font-weight: bold; }
.fail { color: red;   font-weight: bold; }
code { background: #f0f0f0; padding: 2px 5px; border-radius: 3px; }
</style>
</head>
<body>
<h2>Debug Gambar — dari root (cek_gambar.php berhasil karena ada di root)</h2>
<p><strong>Root project:</strong> <code><?= __DIR__; ?></code></p>
<p><strong>Folder assets/img:</strong> <code><?= __DIR__ . '/assets/img/'; ?></code></p>

<h3>Test dari ROOT (seperti cek_gambar.php)</h3>
<table>
<tr><th>#</th><th>Nama</th><th>Nilai DB: gambar</th><th>URL root (assets/img/nama)</th><th>File ada?</th><th>Preview dari root</th></tr>
<?php foreach ($rows as $i => $r):
    $nama_db  = $r['gambar'];
    $filepath = __DIR__ . '/assets/img/' . $nama_db;
    $url_root = 'assets/img/' . $nama_db;
    $exists   = file_exists($filepath) && filesize($filepath) > 0;
?>
<tr>
    <td><?= $r['id']; ?></td>
    <td><?= htmlspecialchars($r['nama_produk']); ?></td>
    <td><code><?= htmlspecialchars($nama_db); ?></code></td>
    <td><code><?= htmlspecialchars($url_root); ?></code></td>
    <td class="<?= $exists ? 'ok' : 'fail'; ?>"><?= $exists ? '✅ ADA' : '❌ TIDAK ADA'; ?></td>
    <td><img src="<?= htmlspecialchars($url_root); ?>" onerror="this.outerHTML='<span class=fail>GAGAL LOAD</span>'"></td>
</tr>
<?php endforeach; ?>
</table>

<h3 style="margin-top:30px;">Test dari SUBFOLDER (seperti admin/ dan user/)</h3>
<p>Halaman admin/user pakai prefix <code>../assets/img/</code> karena mereka ada di subfolder.</p>
<table>
<tr><th>#</th><th>Nama</th><th>URL subfolder (../assets/img/nama)</th><th>Preview via ../assets/img/</th></tr>
<?php foreach ($rows as $r):
    $url_sub = '../assets/img/' . $r['gambar'];
?>
<tr>
    <td><?= $r['id']; ?></td>
    <td><?= htmlspecialchars($r['nama_produk']); ?></td>
    <td><code><?= htmlspecialchars($url_sub); ?></code></td>
    <td>
        <!-- Ini diakses dari ROOT, jadi ../assets/img/ akan naik ke htdocs — PASTI GAGAL dari sini -->
        <img src="<?= htmlspecialchars($url_sub); ?>"
             onerror="this.outerHTML='<span style=color:orange>⚠ Relatif ke root — normal gagal di sini</span>'">
    </td>
</tr>
<?php endforeach; ?>
</table>

<h3 style="margin-top:30px;">Kesimpulan</h3>
<p>
Jika kolom "Preview dari root" berhasil → file OK dan URL <code>assets/img/nama.jpg</code> benar.<br>
Jika kolom "Preview dari root" GAGAL → file tidak ada atau nama DB salah.<br>
<strong>Halaman admin/user WAJIB pakai <code>../assets/img/</code> karena berada di subfolder.</strong><br>
Jika preview root OK tapi admin/user tetap gagal → ada masalah lain (cache, XAMPP, dll).
</p>

<p style="margin-top:20px;background:#fce4ec;padding:12px;border-radius:6px;font-size:.85rem;">
🗑️ Hapus file <code>debug_img.php</code> setelah selesai debug.
</p>
</body>
</html>
