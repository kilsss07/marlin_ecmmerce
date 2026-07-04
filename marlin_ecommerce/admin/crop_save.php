<?php
/**
 * crop_save.php
 * Menerima gambar base64 hasil crop dari client,
 * menyimpannya ke assets/img/, mengembalikan nama file (JSON).
 */
session_start();
include "../config/koneksi.php";

header('Content-Type: application/json');

/* Proteksi: hanya admin */
if(!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin'){
    http_response_code(403);
    echo json_encode(['ok'=>false, 'msg'=>'Unauthorized']);
    exit;
}

if(empty($_POST['image_data'])){
    echo json_encode(['ok'=>false, 'msg'=>'Tidak ada data gambar.']);
    exit;
}

$data = $_POST['image_data'];

/* Format: data:image/jpeg;base64,/9j/4AA... */
if(!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/i', $data, $match)){
    echo json_encode(['ok'=>false, 'msg'=>'Format data tidak valid.']);
    exit;
}

$ext      = strtolower($match[1]) === 'jpg' ? 'jpeg' : strtolower($match[1]);
$raw      = base64_decode(preg_replace('/^data:image\/\w+;base64,/', '', $data));

if($raw === false || strlen($raw) < 100){
    echo json_encode(['ok'=>false, 'msg'=>'Data gambar rusak.']);
    exit;
}

/* Validasi ukuran maks 6 MB */
if(strlen($raw) > 6 * 1024 * 1024){
    echo json_encode(['ok'=>false, 'msg'=>'Ukuran gambar terlalu besar (maks. 6MB).']);
    exit;
}

$dir = realpath(__DIR__ . '/../assets/img') . DIRECTORY_SEPARATOR;
if (!$dir || !is_dir($dir)) {
    $dir = __DIR__ . '/../assets/img/';
    mkdir($dir, 0755, true);
}

$fname = time() . '_crop_' . bin2hex(random_bytes(4)) . '.' . $ext;
$path  = $dir . $fname;

if(file_put_contents($path, $raw) === false){
    echo json_encode(['ok'=>false, 'msg'=>'Gagal menyimpan file.']);
    exit;
}

echo json_encode(['ok'=>true, 'filename'=>$fname]);
exit;
?>
