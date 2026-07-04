<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Debug Session</title>
<style>
body{font-family:monospace;background:#f5f5f5;padding:24px;font-size:13px}
pre{background:#fff;padding:14px;border:1px solid #ddd;border-radius:6px;overflow:auto}
h2{color:#1b5e20;margin-bottom:12px}
.ok{color:green;font-weight:700} .fail{color:red;font-weight:700} .warn{color:orange;font-weight:700}
table{border-collapse:collapse;width:100%;background:#fff;margin:12px 0}
th{background:#1b5e20;color:#fff;padding:6px 10px;text-align:left}
td{padding:6px 10px;border-bottom:1px solid #eee}
a.btn{display:inline-block;padding:8px 16px;background:#1b5e20;color:#fff;text-decoration:none;border-radius:5px;font-size:.85rem;margin:4px}
a.btn.red{background:#991b1b}
a.btn.orange{background:#92400e}
</style>
</head>
<body>
<?php
session_start();
include 'config/koneksi.php';

// ===== AKSI =====
if(isset($_GET['login_admin'])){
    // Auto-login admin untuk test
    $r = mysqli_query($conn,"SELECT * FROM users WHERE role='admin' LIMIT 1");
    if($d = mysqli_fetch_assoc($r)){
        $_SESSION['id']   = $d['id'];
        $_SESSION['nama'] = $d['nama'];
        $_SESSION['role'] = 'admin';
        header("Location: debug_session.php?msg=admin_login_ok"); exit;
    } else {
        header("Location: debug_session.php?msg=no_admin"); exit;
    }
}
if(isset($_GET['login_user'])){
    $r = mysqli_query($conn,"SELECT * FROM users WHERE role='user' LIMIT 1");
    if($d = mysqli_fetch_assoc($r)){
        $_SESSION['id']   = $d['id'];
        $_SESSION['nama'] = $d['nama'];
        $_SESSION['role'] = 'user';
        header("Location: debug_session.php?msg=user_login_ok"); exit;
    } else {
        header("Location: debug_session.php?msg=no_user"); exit;
    }
}
if(isset($_GET['logout'])){
    session_unset(); session_destroy();
    header("Location: debug_session.php?msg=logout_ok"); exit;
}
if(isset($_GET['create_user'])){
    // Buat user test jika belum ada
    $cek = mysqli_query($conn,"SELECT id FROM users WHERE no_wa='08111111111'");
    if(mysqli_num_rows($cek) === 0){
        mysqli_query($conn,"INSERT INTO users (nama,no_wa,password,role) VALUES ('User Test','08111111111','test123','user')");
    }
    header("Location: debug_session.php?msg=user_created"); exit;
}
?>

<h2>🔍 Debug Session & Routing — Marlin Store</h2>

<?php if(isset($_GET['msg'])): ?>
<p class="<?= strpos($_GET['msg'],'ok')!==false||strpos($_GET['msg'],'created')!==false?'ok':'fail' ?>">
  ✔ <?= htmlspecialchars($_GET['msg']) ?>
</p>
<?php endif; ?>

<!-- SESSION -->
<h3>📦 Session Saat Ini</h3>
<pre><?php
echo "session_id: " . session_id() . "\n";
echo "session_status: " . session_status() . " (1=disabled,2=none,3=active)\n\n";
if(isset($_SESSION['id'])){
    echo "LOGIN sebagai:\n";
    echo "  id   = " . $_SESSION['id'] . "\n";
    echo "  nama = " . $_SESSION['nama'] . "\n";
    echo "  role = " . $_SESSION['role'] . "\n";
} else {
    echo "BELUM LOGIN\n";
}
?></pre>

<!-- AKSI CEPAT -->
<h3>⚡ Aksi Cepat</h3>
<div>
  <?php if(!isset($_SESSION['id'])): ?>
    <a class="btn" href="?login_admin">Login sebagai Admin</a>
    <a class="btn" href="?login_user">Login sebagai User</a>
    <a class="btn orange" href="?create_user">Buat User Test (08111111111/test123)</a>
  <?php else: ?>
    <a class="btn red" href="?logout">Logout</a>
    <?php if($_SESSION['role']==='admin'): ?>
      <a class="btn" href="admin/dashboard_admin.php" target="_blank">→ Admin Dashboard</a>
      <a class="btn" href="admin/admin_produk.php" target="_blank">→ Kelola Produk</a>
      <a class="btn" href="admin/orders.php" target="_blank">→ Orders</a>
    <?php else: ?>
      <a class="btn" href="user/dashboard.php" target="_blank">→ User Dashboard</a>
      <a class="btn" href="user/produk.php" target="_blank">→ Produk</a>
      <a class="btn" href="user/cart.php" target="_blank">→ Cart</a>
    <?php endif; ?>
  <?php endif; ?>
  <a class="btn" href="auth/login_register.php" target="_blank">→ Login Form</a>
  <a class="btn" href="index.php" target="_blank">→ Landing Page</a>
</div>

<!-- DB USERS -->
<h3 style="margin-top:20px">👥 User di Database</h3>
<table>
<tr><th>ID</th><th>Nama</th><th>Email</th><th>No WA</th><th>Password</th><th>Role</th></tr>
<?php
$r = mysqli_query($conn,"SELECT id,nama,email,no_wa,password,role FROM users ORDER BY role,id");
while($u = mysqli_fetch_assoc($r)): ?>
<tr>
  <td><?= $u['id'] ?></td>
  <td><?= htmlspecialchars($u['nama']) ?></td>
  <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
  <td><?= htmlspecialchars($u['no_wa']) ?></td>
  <td><code><?= htmlspecialchars($u['password']) ?></code></td>
  <td class="<?= $u['role']==='admin'?'warn':'ok' ?>"><?= $u['role'] ?></td>
</tr>
<?php endwhile; ?>
</table>
<p style="font-size:.8rem;color:#666">
  Admin login pakai <b>email</b>.<br>
  User login pakai <b>no_wa</b>.
</p>

<!-- HEADER TEST -->
<h3>🌐 PHP & Server Info</h3>
<pre><?php
echo "PHP: " . PHP_VERSION . "\n";
echo "__DIR__: " . __DIR__ . "\n";
echo "DOCUMENT_ROOT: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'n/a') . "\n";
echo "HTTP_HOST: " . ($_SERVER['HTTP_HOST'] ?? 'n/a') . "\n";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'n/a') . "\n";
echo "session.save_path: " . session_save_path() . "\n";
?></pre>

<!-- PRODUK SUMMARY -->
<h3>📦 Summary DB</h3>
<pre><?php
$tbls=['users','products','cart','orders'];
foreach($tbls as $t){
    $c=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM $t"))['c'];
    echo "$t: $c rows\n";
}
// order_items
$r=mysqli_query($conn,"SHOW TABLES LIKE 'order_items'");
echo "order_items: " . (mysqli_num_rows($r)>0 ? mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM order_items"))['c']." rows" : "TABLE TIDAK ADA") . "\n";
// created_at di users
$r=mysqli_query($conn,"SHOW COLUMNS FROM users LIKE 'created_at'");
echo "users.created_at: " . (mysqli_num_rows($r)>0 ? "ADA" : "TIDAK ADA — jalankan run_fix.php!") . "\n";
?></pre>

<p style="margin-top:20px;background:#fce4ec;padding:10px;border-radius:6px;font-size:.82rem">
  🗑️ Hapus file ini setelah selesai: <code>debug_session.php</code>
  <a href="?del=1" style="margin-left:12px;color:#991b1b;font-weight:700">→ Hapus</a>
</p>
<?php if(isset($_GET['del'])){ session_destroy(); @unlink(__FILE__); die('<p style="padding:20px;color:green">✅ Dihapus.</p>'); } ?>
</body></html>
