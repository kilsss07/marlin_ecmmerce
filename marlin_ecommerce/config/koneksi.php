<?php
$conn = mysqli_connect("localhost", "root", "", "marlin_ecommerce");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");

/**
 * Sanitasi nama file gambar:
 * - Hapus spasi dan karakter berbahaya
 * - Lowercase ekstensi
 * - Dipakai di semua titik upload agar nama file konsisten
 *
 * @param  string $original  Nama file asli dari $_FILES
 * @param  string $prefix    Prefix opsional (misal 'crop')
 * @return string            Nama file bersih siap disimpan
 */
function sanitasi_nama_gambar(string $original, string $prefix = ''): string
{
    $ext  = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    $base = pathinfo($original, PATHINFO_FILENAME);

    /* Bersihkan: spasi → underscore, buang karakter selain alfanumerik/._- */
    $base = preg_replace('/\s+/', '_', $base);
    $base = preg_replace('/[^a-zA-Z0-9._-]/', '', $base);
    $base = trim($base, '._-');

    if ($prefix !== '') {
        return time() . '_' . $prefix . '_' . ($base ?: 'img') . '.' . $ext;
    }
    return time() . '_' . ($base ?: 'img') . '.' . $ext;
}

/**
 * Kembalikan path server absolut ke folder assets/img dari mana pun.
 * Gunakan ini saat menyimpan file.
 *
 * @param  string $from_dir  __DIR__ dari file yang memanggil
 * @return string            Path absolut ke assets/img/ (dengan trailing slash)
 */
function img_dir(string $from_dir): string
{
    /* Naik ke root project, lalu masuk assets/img */
    $root = dirname($from_dir);           /* naik 1 level dari /admin atau /user */
    $dir  = $root . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    return $dir;
}

/**
 * Kembalikan URL relatif ke gambar produk.
 * Dari /admin  : ../assets/img/nama.jpg
 * Dari /user   : ../assets/img/nama.jpg
 * Dari root    : assets/img/nama.jpg
 *
 * @param  string $filename   Nama file gambar (hanya nama, bukan path)
 * @param  string $depth      'sub' (dari /admin atau /user) | 'root' (dari /)
 * @return string
 */
function img_url(string $filename, string $depth = 'sub'): string
{
    $filename = htmlspecialchars(trim($filename));
    $prefix   = $depth === 'root' ? 'assets/img/' : '../assets/img/';
    return $prefix . $filename;
}
?>
