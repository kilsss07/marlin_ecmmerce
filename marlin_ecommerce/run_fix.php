<?php
include 'config/koneksi.php';
$sqls = [
    "ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP",
    "CREATE TABLE IF NOT EXISTS `order_items` (
        `id`          INT AUTO_INCREMENT PRIMARY KEY,
        `order_id`    INT NOT NULL,
        `product_id`  INT NOT NULL,
        `nama_produk` VARCHAR(150) NOT NULL,
        `harga`       DECIMAL(12,0) NOT NULL DEFAULT 0,
        `qty`         INT NOT NULL DEFAULT 1,
        `subtotal`    DECIMAL(14,0) NOT NULL DEFAULT 0,
        `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`order_id`)   REFERENCES `orders`(`id`)   ON DELETE CASCADE,
        FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8"
];
$results = [];
foreach ($sqls as $sql) {
    $ok = mysqli_query($conn, $sql);
    $results[] = [$ok ? '✅' : '❌', $ok ? 'OK' : mysqli_error($conn), substr($sql,0,60).'...'];
}
echo "<pre style='font-family:monospace;padding:20px;'>";
foreach ($results as $r) echo "{$r[0]} {$r[1]}: {$r[2]}\n";
echo "</pre>";
echo "<p style='padding:0 20px;'><a href='?del=1'>🗑️ Hapus file ini</a></p>";
if(isset($_GET['del'])){ @unlink(__FILE__); die('<p style="padding:20px;color:green">✅ Dihapus.</p>'); }
