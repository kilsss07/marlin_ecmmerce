<?php
session_start();
include "../config/koneksi.php";

/* Proteksi: hanya admin */
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login_register.php");
    exit;
}

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: admin_produk.php");
    exit;
}

$id = (int)$_GET['id'];

/* Ambil nama gambar untuk dihapus dari filesystem */
$q = mysqli_query($conn, "SELECT gambar FROM products WHERE id='$id'");
if($q && mysqli_num_rows($q) > 0){
    $p = mysqli_fetch_assoc($q);
    /* Hapus file gambar jika ada — gunakan path absolut dari root project */
    if(!empty($p['gambar'])){
        $img_root = realpath(__DIR__ . '/../assets/img');
        if($img_root){
            $file = $img_root . DIRECTORY_SEPARATOR . basename($p['gambar']);
            if(file_exists($file)) @unlink($file);
        }
    }
}

mysqli_query($conn, "DELETE FROM products WHERE id='$id'");

header("Location: admin_produk.php?deleted=1");
exit;
?>
