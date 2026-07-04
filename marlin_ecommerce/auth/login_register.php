<?php
session_start();
include "../config/koneksi.php";

/* Redirect jika sudah login */
if(isset($_SESSION['id'])){
    if($_SESSION['role'] == 'admin'){
        header("Location: ../admin/dashboard_admin.php");
    } else {
        header("Location: ../user/dashboard.php");
    }
    exit;
}

$error = "";
$success = "";

/* ================= LOGIN ================= */
if(isset($_POST['login'])){
    $email_or_wa = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password    = mysqli_real_escape_string($conn, $_POST['password']);

    /* ADMIN — login by email */
    $admin = mysqli_query($conn, "
        SELECT * FROM users
        WHERE email='$email_or_wa'
        AND password='$password'
        AND role='admin'
    ");

    if(mysqli_num_rows($admin) > 0){
        $data = mysqli_fetch_assoc($admin);
        $_SESSION['id']   = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = 'admin';
        header("Location: ../admin/dashboard_admin.php");
        exit;
    }

    /* USER — login by no_wa */
    $user = mysqli_query($conn, "
        SELECT * FROM users
        WHERE no_wa='$email_or_wa'
        AND password='$password'
        AND role='user'
    ");

    if(mysqli_num_rows($user) > 0){
        $data = mysqli_fetch_assoc($user);
        $_SESSION['id']   = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = 'user';
        header("Location: ../user/dashboard.php");
        exit;
    }

    $error = "Email/No WA atau password salah. Silakan coba lagi.";
}

/* ================= REGISTER ================= */
if(isset($_POST['register'])){
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $wa       = mysqli_real_escape_string($conn, trim($_POST['wa']));
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    /* Cek WA sudah terdaftar */
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE no_wa='$wa'");
    if(mysqli_num_rows($cek) > 0){
        $error = "Nomor WhatsApp sudah terdaftar. Silakan login.";
    } else {
        $query = mysqli_query($conn, "
            INSERT INTO users (nama, no_wa, password, role)
            VALUES ('$nama','$wa','$password','user')
        ");
        if($query){
            $success = "Registrasi berhasil! Silakan login dengan nomor WA Anda.";
        } else {
            $error = "Registrasi gagal. Silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login & Register — Marllin Store</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="../assets/css/marlin.css" rel="stylesheet">

<style>
body {
  min-height: 100vh;
  background: linear-gradient(160deg, var(--m-green-50) 0%, #fff 50%, #f0faf0 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px 16px;
}
.auth-wrap {
  display: flex;
  align-items: stretch;
  max-width: 880px;
  width: 100%;
  background: white;
  border: 1px solid var(--m-border);
  border-radius: var(--r-xl);
  overflow: hidden;
  box-shadow: var(--shadow-xl);
}
/* LEFT PANEL */
.auth-left {
  width: 340px;
  min-width: 340px;
  background: linear-gradient(160deg, var(--m-green-800) 0%, var(--m-green-700) 60%, var(--m-green-500) 100%);
  padding: 48px 36px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  color: white;
  position: relative;
  overflow: hidden;
}
.auth-left::before {
  content:'';
  position:absolute;top:-80px;right:-80px;
  width:250px;height:250px;border-radius:50%;
  background:rgba(255,255,255,.06);pointer-events:none;
}
.auth-left::after {
  content:'';
  position:absolute;bottom:-60px;left:-40px;
  width:200px;height:200px;border-radius:50%;
  background:rgba(255,255,255,.04);pointer-events:none;
}
.auth-left-brand { font-size:1.3rem; font-weight:800; display:flex; align-items:center; gap:10px; }
.auth-left-brand .brand-icon { width:40px;height:40px;border-radius:11px;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;font-size:1.1rem; }
.auth-left h2 { font-size:1.55rem; font-weight:800; line-height:1.3; margin:0; }
.auth-left p  { font-size:.875rem; color:rgba(255,255,255,.7); line-height:1.7; margin:0; }
.auth-left-points li { font-size:.82rem; color:rgba(255,255,255,.75); margin-bottom:8px; display:flex; align-items:center; gap:8px; }
.auth-left-points li i { color:rgba(255,255,255,.9); font-size:.95rem; }
/* RIGHT PANEL */
.auth-right { flex:1; padding: 48px 40px; }
.auth-right-title { font-size:1.3rem; font-weight:800; color:var(--m-text); margin-bottom:4px; }
.auth-right-sub   { font-size:.85rem; color:var(--m-text-muted); margin-bottom:28px; }
/* TABS */
.auth-tabs { display:flex; border-bottom:1.5px solid var(--m-border); margin-bottom:28px; }
.auth-tab {
  flex:1; text-align:center; padding:10px 6px;
  cursor:pointer; color:var(--m-text-muted);
  font-weight:600; font-size:.875rem;
  border-bottom:2.5px solid transparent;
  margin-bottom:-1.5px;
  transition:all .2s;
}
.auth-tab.active { color:var(--m-green-700); border-bottom-color:var(--m-green-600); }
/* override marlin.css form for light bg */
.m-input-group .m-addon { background:var(--m-gray-100); border-color:var(--m-border); color:var(--m-green-600); }
.auth-hint { font-size:.78rem; color:var(--m-text-muted); text-align:center; margin-top:16px; line-height:1.6; }
.auth-back { text-align:center; margin-top:16px; }
.auth-back a { font-size:.82rem; color:var(--m-text-muted); text-decoration:none; }
.auth-back a:hover { color:var(--m-green-700); }

/* Mobile: sembunyikan panel kiri, full-width panel kanan */
@media (max-width: 700px) {
  body { padding: 16px 12px; align-items: flex-start; }
  .auth-wrap { border-radius: var(--r-lg); }
  .auth-left  { display: none; }
  .auth-right { padding: 32px 22px; }
  .auth-right-title { font-size: 1.15rem; }
}

/* Extra small: lebih compact */
@media (max-width: 400px) {
  body { padding: 12px 8px; }
  .auth-right { padding: 24px 16px; }
  .auth-right-title { font-size: 1.05rem; }
  .auth-right-sub { font-size: .8rem; margin-bottom: 20px; }
  .auth-tab { font-size: .82rem; padding: 9px 4px; }
  .m-btn { font-size: .85rem; padding: 12px 16px; }
}
</style>
</head>

<body>
<div class="auth-wrap">

  <!-- LEFT PANEL -->
  <div class="auth-left">
    <div>
      <div class="auth-left-brand mb-4">
        <div class="brand-icon"><i class="bi bi-leaf-fill"></i></div>
        Marllin Store
      </div>
      <h2 class="mb-3">Belanja Produk<br>Daur Ulang<br>Berkualitas</h2>
      <p class="mb-4">Bergabunglah dengan ribuan pelanggan yang sudah mendukung gaya hidup ramah lingkungan.</p>
      <ul class="auth-left-points list-unstyled">
        <li><i class="bi bi-check-circle-fill"></i>Produk 100% daur ulang</li>
        <li><i class="bi bi-check-circle-fill"></i>Harga terjangkau & terpercaya</li>
        <li><i class="bi bi-check-circle-fill"></i>Dukung pengrajin lokal</li>
        <li><i class="bi bi-check-circle-fill"></i>Pengiriman cepat & aman</li>
      </ul>
    </div>
    <div style="font-size:.75rem;color:rgba(255,255,255,.4);">© 2026 Bank Sampah Marllin</div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="auth-right">
    <div class="auth-right-title">Selamat Datang 👋</div>
    <div class="auth-right-sub">Login atau buat akun baru untuk mulai belanja</div>

    <!-- ALERT -->
    <?php if($error): ?>
      <div class="m-alert m-alert-danger">
        <i class="bi bi-exclamation-circle-fill"></i>
        <span><?= htmlspecialchars($error); ?></span>
      </div>
    <?php endif; ?>
    <?php if($success): ?>
      <div class="m-alert m-alert-success">
        <i class="bi bi-check-circle-fill"></i>
        <span><?= htmlspecialchars($success); ?></span>
      </div>
    <?php endif; ?>

    <!-- TABS -->
    <div class="auth-tabs">
      <div class="auth-tab active" id="tab-login" onclick="switchTab('login')">
        <i class="bi bi-box-arrow-in-right me-1"></i>Login
      </div>
      <div class="auth-tab" id="tab-register" onclick="switchTab('register')">
        <i class="bi bi-person-plus me-1"></i>Registrasi
      </div>
    </div>

    <!-- FORM LOGIN -->
    <form id="form-login" method="POST">
      <div class="mb-3">
        <label class="m-form-label">Email Admin / Nomor WhatsApp</label>
        <div class="m-input-group">
          <span class="m-addon"><i class="bi bi-person"></i></span>
          <input type="text" name="email" placeholder="Email atau No. WA" required autocomplete="username">
        </div>
      </div>
      <div class="mb-4">
        <label class="m-form-label">Password</label>
        <div class="m-input-group">
          <span class="m-addon"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" id="loginPass" placeholder="Password" required autocomplete="current-password">
          <span class="m-addon m-addon-right" onclick="togglePass('loginPass',this)">
            <i class="bi bi-eye"></i>
          </span>
        </div>
      </div>
      <button type="submit" name="login" class="m-btn m-btn-primary m-btn-block" style="border-radius:var(--r-md);padding:13px;">
        <i class="bi bi-box-arrow-in-right"></i>Login ke Akun
      </button>
      <div class="auth-hint">
        Admin login pakai <strong>Email</strong> · User login pakai <strong>No. WhatsApp</strong>
      </div>
    </form>

    <!-- FORM REGISTER -->
    <form id="form-register" method="POST" style="display:none;">
      <div class="mb-3">
        <label class="m-form-label">Nama Lengkap</label>
        <div class="m-input-group">
          <span class="m-addon"><i class="bi bi-person-badge"></i></span>
          <input type="text" name="nama" placeholder="Nama lengkap Anda" required autocomplete="name">
        </div>
      </div>
      <div class="mb-3">
        <label class="m-form-label">Nomor WhatsApp</label>
        <div class="m-input-group">
          <span class="m-addon"><i class="bi bi-whatsapp"></i></span>
          <input type="text" name="wa" placeholder="Contoh: 08123456789" required autocomplete="tel">
        </div>
      </div>
      <div class="mb-4">
        <label class="m-form-label">Password</label>
        <div class="m-input-group">
          <span class="m-addon"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" id="regPass" placeholder="Buat password" required autocomplete="new-password">
          <span class="m-addon m-addon-right" onclick="togglePass('regPass',this)">
            <i class="bi bi-eye"></i>
          </span>
        </div>
      </div>
      <button type="submit" name="register" class="m-btn m-btn-primary m-btn-block" style="border-radius:var(--r-md);padding:13px;">
        <i class="bi bi-person-check"></i>Registrasi Sekarang
      </button>
    </form>

    <div class="auth-back">
      <a href="../index.php"><i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda</a>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
<?php if($success): ?>
  // Auto-switch ke tab login setelah register berhasil
  switchTab('login');
<?php endif; ?>

function switchTab(tab) {
  document.getElementById('form-login').style.display    = tab === 'login'    ? 'block' : 'none';
  document.getElementById('form-register').style.display = tab === 'register' ? 'block' : 'none';
  document.getElementById('tab-login').classList.toggle('active',    tab === 'login');
  document.getElementById('tab-register').classList.toggle('active', tab === 'register');
}

function togglePass(id, btn) {
  const input = document.getElementById(id);
  const icon  = btn.querySelector('i');
  if(input.type === 'password'){
    input.type = 'text';
    icon.classList.replace('bi-eye','bi-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.replace('bi-eye-slash','bi-eye');
  }
}

<?php if(isset($_POST['register'])): ?>
switchTab('register');
<?php endif; ?>
</script>
</body>
</html>
