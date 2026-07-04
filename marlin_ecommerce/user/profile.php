<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'user'){
    header("Location: ../auth/login_register.php");
    exit;
}

$id = $_SESSION['id'];
$res = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$data = mysqli_fetch_assoc($res);

if(!$data){
    session_destroy();
    header("Location: ../auth/login_register.php");
    exit;
}

$success = "";
$error   = "";

if(isset($_POST['update'])){
    $nama    = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $no_wa   = mysqli_real_escape_string($conn, trim($_POST['wa']));
    $pw_baru = trim($_POST['password']);

    /* Validasi: nama tidak boleh kosong */
    if(empty($nama) || empty($no_wa)){
        $error = "Nama dan nomor WhatsApp tidak boleh kosong.";
    } else {
        /* Cek no_wa tidak dipakai user lain */
        $cek_wa = mysqli_query($conn, "SELECT id FROM users WHERE no_wa='$no_wa' AND id != '$id'");
        if(mysqli_num_rows($cek_wa) > 0){
            $error = "Nomor WhatsApp sudah digunakan oleh akun lain.";
        } else {
            if(!empty($pw_baru)){
                $pw = mysqli_real_escape_string($conn, $pw_baru);
                mysqli_query($conn, "UPDATE users SET nama='$nama', no_wa='$no_wa', password='$pw' WHERE id='$id'");
            } else {
                mysqli_query($conn, "UPDATE users SET nama='$nama', no_wa='$no_wa' WHERE id='$id'");
            }
            $res  = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
            $data = mysqli_fetch_assoc($res);
            $_SESSION['nama'] = $data['nama'];
            $success = "Profile berhasil diperbarui!";
        }
    }
}

$res_cart   = mysqli_query($conn, "SELECT SUM(qty) AS total FROM cart WHERE user_id='$id'");
$total_cart = mysqli_fetch_assoc($res_cart)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile — Marllin Store</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">
<style>
.avatar-ring {
  width:88px; height:88px;
  border-radius:50%;
  background:linear-gradient(135deg, var(--m-green-600), var(--m-green-400));
  display:flex; align-items:center; justify-content:center;
  font-size:2.2rem; color:white;
  margin:0 auto 14px;
  border:3px solid var(--m-green-100);
  box-shadow:var(--shadow-md);
}
.profile-wrap {
  background:var(--m-surface);
  border:1px solid var(--m-border);
  border-radius:var(--r-xl);
  padding:38px 36px;
  max-width:520px;
  margin:0 auto;
  box-shadow:var(--shadow-md);
}
@media(max-width:576px){ .profile-wrap{ padding:28px 20px; } }
</style>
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
      <a class="m-user-nav-link" href="cart.php">
        <i class="bi bi-cart3"></i>Keranjang
        <?php if($total_cart > 0): ?>
          <span class="m-cart-count"><?= $total_cart; ?></span>
        <?php endif; ?>
      </a>
      <a class="m-user-nav-link" href="pembayaran.php"><i class="bi bi-credit-card"></i>Pembayaran</a>
      <a class="m-user-nav-link active" href="profile.php"><i class="bi bi-person-circle"></i>Profile</a>
      <a class="m-user-nav-logout ms-lg-1" href="../logout.php"><i class="bi bi-box-arrow-right"></i>Logout</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="profile-wrap">

    <!-- Avatar -->
    <div class="text-center mb-4">
      <div class="avatar-ring"><i class="bi bi-person-fill"></i></div>
      <h5 style="font-weight:800;color:var(--m-green-800);margin-bottom:6px;"><?= htmlspecialchars($data['nama']); ?></h5>
      <span class="m-badge m-badge-new"><i class="bi bi-shield-check me-1"></i>Pelanggan</span>
    </div>

    <!-- Alert -->
    <?php if($success): ?>
      <div class="m-alert m-alert-success">
        <i class="bi bi-check-circle-fill"></i><span><?= htmlspecialchars($success); ?></span>
      </div>
    <?php endif; ?>
    <?php if($error): ?>
      <div class="m-alert m-alert-danger">
        <i class="bi bi-exclamation-circle-fill"></i><span><?= htmlspecialchars($error); ?></span>
      </div>
    <?php endif; ?>

    <!-- Form -->
    <form method="POST">

      <div class="m-label mb-2"><i class="bi bi-person me-1"></i>Informasi Akun</div>

      <div class="mb-3">
        <label class="m-form-label">Nama Lengkap</label>
        <div class="m-input-group">
          <span class="m-addon"><i class="bi bi-person"></i></span>
          <input type="text" name="nama" placeholder="Nama lengkap"
                 value="<?= htmlspecialchars($data['nama']); ?>" required autocomplete="name">
        </div>
      </div>

      <div class="mb-3">
        <label class="m-form-label">Nomor WhatsApp</label>
        <div class="m-input-group">
          <span class="m-addon"><i class="bi bi-whatsapp"></i></span>
          <input type="text" name="wa" placeholder="08xxxxxxxxxx"
                 value="<?= htmlspecialchars($data['no_wa']); ?>" required autocomplete="tel">
        </div>
      </div>

      <hr class="m-divider">
      <div class="m-label mb-2"><i class="bi bi-lock me-1"></i>Ganti Password</div>

      <div class="mb-4">
        <label class="m-form-label">Password Baru</label>
        <div class="m-input-group">
          <span class="m-addon"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" id="passInput"
                 placeholder="Kosongkan jika tidak ingin ganti" autocomplete="new-password">
          <span class="m-addon m-addon-right" onclick="togglePass()" style="cursor:pointer;">
            <i class="bi bi-eye" id="passIcon"></i>
          </span>
        </div>
        <div style="font-size:.76rem;color:var(--m-text-muted);margin-top:5px;">
          <i class="bi bi-info-circle me-1"></i>Kosongkan jika tidak ingin mengganti password
        </div>
      </div>

      <button type="submit" name="update"
        class="m-btn m-btn-primary m-btn-block" style="border-radius:var(--r-md);padding:13px;">
        <i class="bi bi-floppy-fill"></i>Simpan Perubahan
      </button>

    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass(){
  const i=document.getElementById('passInput');
  const ic=document.getElementById('passIcon');
  if(i.type==='password'){ i.type='text'; ic.classList.replace('bi-eye','bi-eye-slash'); }
  else { i.type='password'; ic.classList.replace('bi-eye-slash','bi-eye'); }
}
</script>
</body>
</html>
