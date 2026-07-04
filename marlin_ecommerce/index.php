<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Marllin Store — Produk Daur Ulang Bank Sampah Marllin</title>
<meta name="description" content="Belanja produk kerajinan daur ulang berkualitas dari Bank Sampah Marllin. Ramah lingkungan, harga terjangkau.">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/css/marlin.css" rel="stylesheet">

<style>
/* ── HERO ── */
.hero-section {
  min-height: 92vh;
  background: linear-gradient(160deg, var(--m-green-50) 0%, #fff 55%, #f0faf0 100%);
  display: flex;
  align-items: center;
  position: relative;
  overflow: hidden;
  padding: 80px 0 60px;
}
.hero-section::before {
  content: '';
  position: absolute;
  top: -120px; right: -120px;
  width: 480px; height: 480px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(76,175,80,0.08) 0%, transparent 70%);
  pointer-events: none;
}
.hero-section::after {
  content: '';
  position: absolute;
  bottom: -80px; left: -80px;
  width: 320px; height: 320px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(27,94,32,0.06) 0%, transparent 70%);
  pointer-events: none;
}
.hero-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  background: var(--m-green-50);
  border: 1px solid var(--m-green-100);
  color: var(--m-green-700);
  font-size: 0.77rem;
  font-weight: 700;
  letter-spacing: .04em;
  text-transform: uppercase;
  padding: 6px 14px;
  border-radius: var(--r-full);
  margin-bottom: 20px;
}
.hero-eyebrow .dot {
  width: 7px; height: 7px;
  background: var(--m-green-500);
  border-radius: 50%;
  animation: pulse 2s ease-in-out infinite;
}
@keyframes pulse {
  0%,100%{ opacity:1; transform:scale(1); }
  50%    { opacity:.5; transform:scale(.7); }
}
.hero-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
}
.hero-img-main {
  border-radius: var(--r-xl);
  overflow: hidden;
  height: 280px;
  box-shadow: var(--shadow-lg);
}
.hero-img-main img {
  width: 100%; height: 100%;
  object-fit: cover;
  transition: transform .6s;
}
.hero-img-main:hover img { transform: scale(1.04); }
.hero-img-sm {
  border-radius: var(--r-lg);
  overflow: hidden;
  height: 130px;
  box-shadow: var(--shadow-md);
}
.hero-img-sm img {
  width: 100%; height: 100%;
  object-fit: cover;
}
.hero-tag {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: white;
  border: 1px solid var(--m-border);
  border-radius: var(--r-full);
  padding: 4px 12px 4px 6px;
  font-size: 0.77rem;
  font-weight: 600;
  color: var(--m-text);
  box-shadow: var(--shadow-sm);
}
.hero-tag .tag-icon {
  width: 22px; height: 22px;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 0.75rem;
}

/* ── STATS BAR ── */
.stats-bar {
  background: var(--m-green-800);
  padding: 24px 0;
}
.stat-item .num { font-size: 1.5rem; font-weight: 800; color: white; line-height: 1; }
.stat-item .txt { font-size: 0.8rem; color: rgba(255,255,255,.65); margin-top: 3px; }
.stat-divider { width: 1px; background: rgba(255,255,255,.15); height: 36px; }

/* ── SECTION COMMON ── */
.section-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: var(--m-green-50);
  border: 1px solid var(--m-green-100);
  color: var(--m-green-700);
  font-size: 0.75rem;
  font-weight: 700;
  letter-spacing: .05em;
  text-transform: uppercase;
  padding: 5px 12px;
  border-radius: var(--r-full);
  margin-bottom: 14px;
}

/* ── PRODUK CARD ── */
.prod-badge {
  position: absolute;
  top: 12px;
  left: 12px;
  z-index: 1;
  font-size: 0.7rem;
  font-weight: 700;
  padding: 4px 10px;
  border-radius: var(--r-full);
}

/* ── KEUNGGULAN ── */
.feature-item {
  display: flex;
  gap: 16px;
  padding: 20px;
  border-radius: var(--r-lg);
  background: var(--m-surface);
  border: 1px solid var(--m-border);
  transition: all var(--t);
}
.feature-item:hover {
  border-color: var(--m-green-300);
  box-shadow: var(--shadow-md);
  transform: translateY(-3px);
}
.feature-item .fi-icon {
  width: 48px; height: 48px; min-width: 48px;
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.3rem;
  flex-shrink: 0;
}

/* ── ABOUT ── */
.about-section { background: var(--m-gray-50); }
.about-img-mosaic .img-box {
  border-radius: var(--r-lg);
  overflow: hidden;
  box-shadow: var(--shadow-md);
}
.about-img-mosaic .img-box img { width: 100%; height: 100%; object-fit: cover; display: block; }

/* ── KONTAK ── */
.contact-card {
  background: var(--m-surface);
  border: 1px solid var(--m-border);
  border-radius: var(--r-xl);
  padding: 28px;
}
.contact-row {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 14px 0;
  border-bottom: 1px solid var(--m-gray-100);
}
.contact-row:last-child { border-bottom: none; }
.contact-row .c-icon {
  width: 40px; height: 40px; min-width: 40px;
  border-radius: 10px;
  background: var(--m-green-50);
  border: 1px solid var(--m-green-100);
  display: flex; align-items: center; justify-content: center;
  color: var(--m-green-600);
  font-size: 1rem;
}

/* ── CTA ── */
.cta-section {
  background: linear-gradient(135deg, var(--m-green-900) 0%, var(--m-green-800) 60%, var(--m-green-700) 100%);
  position: relative;
  overflow: hidden;
}
.cta-section::before {
  content: '';
  position: absolute;
  top: -100px; right: -100px;
  width: 400px; height: 400px;
  border-radius: 50%;
  background: rgba(255,255,255,0.03);
  pointer-events: none;
}
.cta-section::after {
  content: '';
  position: absolute;
  bottom: -60px; left: 10%;
  width: 240px; height: 240px;
  border-radius: 50%;
  background: rgba(255,255,255,0.03);
  pointer-events: none;
}

/* ── WA FLOAT ── */
.wa-float {
  position: fixed;
  bottom: 24px; right: 24px;
  width: 50px; height: 50px;
  background: #25D366;
  border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  color: white;
  font-size: 1.4rem;
  text-decoration: none;
  box-shadow: 0 4px 20px rgba(37,211,102,0.35);
  z-index: 999;
  transition: all var(--t);
}
.wa-float:hover { transform: scale(1.1) translateY(-2px); color: white; }

@media (max-width: 991px) {
  .hero-section { min-height: auto; padding: 100px 0 60px; }
  .hero-grid { grid-template-columns: 1fr 1fr; }
  .hero-img-main { height: 200px; }
  .hero-img-sm { height: 95px; }
  .stat-divider { display: none; }
}
@media (max-width: 576px) {
  .hero-grid { grid-template-columns: 1fr; }
  .hero-img-sm:nth-child(3) { display: none; }
}
</style>
</head>
<body>

<!-- ═══════════════════════════════════════
     NAVBAR
═══════════════════════════════════════ -->
<nav class="m-navbar" id="mainNav">
  <div class="container">
    <a class="m-navbar-brand" href="index.php">
      <div class="brand-dot"><i class="bi bi-leaf-fill"></i></div>
      <span>Marllin Store</span>
    </a>

    <!-- Desktop Nav -->
    <div class="d-none d-lg-flex align-items-center gap-1 ms-auto me-3 m-nav-desktop">
      <a class="m-nav-link active" href="#beranda">Beranda</a>
      <a class="m-nav-link" href="#produk">Produk</a>
      <a class="m-nav-link" href="#tentang">Tentang</a>
      <a class="m-nav-link" href="#kontak">Kontak</a>
    </div>

    <div class="d-none d-lg-flex align-items-center gap-2 m-nav-desktop">
      <?php if(isset($_SESSION['id'])): ?>
        <?php if($_SESSION['role'] == 'admin'): ?>
          <a href="admin/dashboard_admin.php" class="m-btn-nav outline">
            <i class="bi bi-speedometer2"></i>Dashboard
          </a>
        <?php else: ?>
          <a href="user/dashboard.php" class="m-btn-nav outline">
            <i class="bi bi-person"></i>Dashboard
          </a>
        <?php endif; ?>
      <?php else: ?>
        <a href="auth/login_register.php" class="m-btn-nav outline">Login</a>
        <a href="auth/login_register.php" class="m-btn-nav">
          <i class="bi bi-bag-fill"></i>Mulai Belanja
        </a>
      <?php endif; ?>
    </div>

    <button class="m-toggler ms-auto" id="mobileToggle" onclick="toggleMobile()">
      <i class="bi bi-list"></i>
    </button>
  </div>

  <!-- Mobile Menu -->
  <div id="mobileMenu" style="display:none;" class="m-nav-mobile">
    <a class="m-nav-link" href="#beranda" onclick="toggleMobile()">Beranda</a>
    <a class="m-nav-link" href="#produk" onclick="toggleMobile()">Produk</a>
    <a class="m-nav-link" href="#tentang" onclick="toggleMobile()">Tentang</a>
    <a class="m-nav-link" href="#kontak" onclick="toggleMobile()">Kontak</a>
    <?php if(isset($_SESSION['id'])): ?>
      <?php $dest = $_SESSION['role']=='admin' ? 'admin/dashboard_admin.php' : 'user/dashboard.php'; ?>
      <a href="<?= $dest; ?>" class="m-btn-nav" style="margin-top:10px;">
        <i class="bi bi-speedometer2"></i>Dashboard
      </a>
    <?php else: ?>
      <a href="auth/login_register.php" class="m-btn-nav">
        <i class="bi bi-bag-fill"></i>Mulai Belanja
      </a>
    <?php endif; ?>
  </div>
</nav>

<!-- ═══════════════════════════════════════
     HERO
═══════════════════════════════════════ -->
<section class="hero-section" id="beranda">
  <div class="container" style="position:relative;z-index:1;">
    <div class="row align-items-center g-5">

      <!-- TEXT -->
      <div class="col-lg-6">
        <div class="hero-eyebrow">
          <span class="dot"></span>
          Bank Sampah Marllin — Sejak 2017
        </div>

        <h1 class="m-display mb-4">
          Dari Sampah<br>
          Jadi Karya<br>
          <span style="color:var(--m-green-500);">Bernilai</span>
        </h1>

        <p style="font-size:1.05rem; color:var(--m-text-muted); max-width:460px; line-height:1.75; margin-bottom:36px;">
          Marllin Store menghadirkan produk kerajinan berkualitas dari bahan daur ulang. 
          Belanja di sini berarti Anda turut menjaga bumi dan mendukung pengrajin lokal.
        </p>

        <div class="d-flex flex-wrap gap-3 mb-5">
          <a href="auth/login_register.php" class="m-btn m-btn-primary m-btn-lg">
            <i class="bi bi-bag-fill"></i>Belanja Sekarang
          </a>
          <a href="#produk" class="m-btn m-btn-outline m-btn-lg">
            Lihat Produk <i class="bi bi-arrow-down"></i>
          </a>
        </div>

        <!-- Trust tags -->
        <div class="d-flex flex-wrap gap-2">
          <span class="hero-tag">
            <span class="tag-icon bg-success-subtle text-success"><i class="bi bi-recycle"></i></span>
            100% Daur Ulang
          </span>
          <span class="hero-tag">
            <span class="tag-icon bg-warning-subtle text-warning"><i class="bi bi-star-fill"></i></span>
            Kualitas Terjamin
          </span>
          <span class="hero-tag">
            <span class="tag-icon bg-info-subtle text-info"><i class="bi bi-shop"></i></span>
            Ambil di Toko
          </span>
        </div>
      </div>

      <!-- IMAGES MOSAIC -->
      <div class="col-lg-6 d-none d-md-block">
        <div class="hero-grid">
          <div class="hero-img-main" style="grid-row:span 2;">
            <img src="assets/img/hand_bag_rajut_warna-warni.jpg"
                 onerror="this.style.background='#e8f5e9'"
                 alt="Tas Rajut Warna-Warni">
          </div>
          <div class="hero-img-sm">
            <img src="assets/img/topi_pantai.jpg"
                 onerror="this.style.background='#e8f5e9'"
                 alt="Topi Pantai">
          </div>
          <div class="hero-img-sm">
            <img src="assets/img/bross_flower.jpg"
                 onerror="this.style.background='#e8f5e9'"
                 alt="Bross Flower">
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════
     STATS BAR
═══════════════════════════════════════ -->
<div class="stats-bar">
  <div class="container">
    <div class="d-flex justify-content-center align-items-center flex-wrap gap-4 gap-md-5">
      <div class="stat-item text-center">
        <div class="num">10+</div>
        <div class="txt">Produk Tersedia</div>
      </div>
      <div class="stat-divider d-none d-md-block"></div>
      <div class="stat-item text-center">
        <div class="num">200+</div>
        <div class="txt">Pelanggan Puas</div>
      </div>
      <div class="stat-divider d-none d-md-block"></div>
      <div class="stat-item text-center">
        <div class="num">100%</div>
        <div class="txt">Ramah Lingkungan</div>
      </div>
      <div class="stat-divider d-none d-md-block"></div>
      <div class="stat-item text-center">
        <div class="num">4.9★</div>
        <div class="txt">Rating Rata-rata</div>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════
     PRODUK UNGGULAN
═══════════════════════════════════════ -->
<section class="m-section" id="produk">
  <div class="container">

    <div class="row align-items-end mb-5">
      <div class="col-lg-7">
        <div class="section-eyebrow"><i class="bi bi-stars"></i>Produk Pilihan</div>
        <h2 class="m-h1 mb-2">Unggulan Kami</h2>
        <p class="m-0" style="color:var(--m-text-muted);">Kerajinan tangan berkualitas, dibuat dengan cinta dari bahan daur ulang</p>
      </div>
      <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
        <a href="auth/login_register.php" class="m-btn m-btn-outline">
          Lihat Semua Produk <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>

    <div class="row g-4">

      <?php
      $products = [
        ['gambar'=>'hand_bag_rajut_warna-warni.jpg','nama'=>'Tas Rajut Warna-Warni','desc'=>'Tas cantik berbahan rajutan daur ulang pilihan','harga'=>'200.000','badge'=>'Best Seller','badge_class'=>'bg-success text-white'],
        ['gambar'=>'topi_pantai.jpg','nama'=>'Topi Pantai Rajut','desc'=>'Topi gaya dari anyaman bahan daur ulang premium','harga'=>'300.000','badge'=>'Terlaris','badge_class'=>'bg-warning text-dark'],
        ['gambar'=>'tempat_tisu_kotak.jpg','nama'=>'Tempat Tisu Kotak','desc'=>'Tempat tisu unik & dekoratif dari limbah kreatif','harga'=>'50.000','badge'=>'Popular','badge_class'=>'bg-info text-dark'],
        ['gambar'=>'bross_flower.jpg','nama'=>'Bross Bunga','desc'=>'Aksesoris cantik handmade dari bahan daur ulang','harga'=>'10.000','badge'=>'Baru','badge_class'=>'bg-danger text-white'],
      ];
      foreach($products as $p):
      ?>
      <div class="col-sm-6 col-lg-3">
        <div class="m-prod-card">
          <div class="prod-img-wrap" style="position:relative;">
            <span class="prod-badge badge <?= $p['badge_class']; ?>"><?= $p['badge']; ?></span>
            <img src="assets/img/<?= $p['gambar']; ?>"
                 onerror="this.parentElement.style.background='#e8f5e9'"
                 alt="<?= $p['nama']; ?>">
          </div>
          <div class="prod-body">
            <div class="prod-name"><?= $p['nama']; ?></div>
            <div class="prod-desc"><?= $p['desc']; ?></div>
            <div class="prod-price">Rp <?= $p['harga']; ?></div>
            <a href="auth/login_register.php" class="m-btn m-btn-primary m-btn-block m-btn-sm">
              <i class="bi bi-cart-plus"></i>Tambah ke Keranjang
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════
     KEUNGGULAN
═══════════════════════════════════════ -->
<section class="m-section" style="background:var(--m-gray-50);">
  <div class="container">
    <div class="text-center m-section-header">
      <div class="section-eyebrow" style="margin:0 auto 14px;"><i class="bi bi-shield-check"></i>Mengapa Marllin Store</div>
      <h2 class="m-h1 mb-2">Belanja Cerdas, Berdampak Nyata</h2>
      <p style="color:var(--m-text-muted);max-width:500px;margin:0 auto;">
        Setiap produk yang Anda beli bukan sekadar barang — ini adalah aksi nyata menjaga lingkungan
      </p>
    </div>

    <div class="row g-3">
      <?php
      $features = [
        ['icon'=>'bi-recycle','color'=>'#d1fae5','icolor'=>'#065f46','title'=>'100% Daur Ulang','desc'=>'Semua produk dibuat dari bahan daur ulang yang dipilih dan diolah secara teliti oleh pengrajin berpengalaman'],
        ['icon'=>'bi-people','color'=>'#dbeafe','icolor'=>'#1e40af','title'=>'Dukung UMKM Lokal','desc'=>'Setiap pembelian langsung mendukung penghasilan pengrajin dan ibu rumah tangga lokal di sekitar bank sampah'],
        ['icon'=>'bi-award','color'=>'#fef3c7','icolor'=>'#92400e','title'=>'Kualitas Terjamin','desc'=>'Setiap produk melalui pengecekan kualitas ketat sebelum siap diambil oleh pelanggan'],
        ['icon'=>'bi-headset','color'=>'#ede9fe','icolor'=>'#5b21b6','title'=>'Layanan 7 Hari','desc'=>'Tim kami siap membantu via WhatsApp setiap hari mulai pukul 08.00 hingga 17.00 WIB'],
      ];
      foreach($features as $f):
      ?>
      <div class="col-sm-6 col-lg-3">
        <div class="feature-item h-100">
          <div class="fi-icon" style="background:<?= $f['color']; ?>;color:<?= $f['icolor']; ?>;">
            <i class="bi <?= $f['icon']; ?>"></i>
          </div>
          <div>
            <div class="fw-700 mb-1" style="font-weight:700;font-size:.9rem;"><?= $f['title']; ?></div>
            <div style="font-size:.82rem;color:var(--m-text-muted);line-height:1.6;"><?= $f['desc']; ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════
     TENTANG
═══════════════════════════════════════ -->
<section class="m-section about-section" id="tentang">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Images -->
      <div class="col-lg-5">
        <div class="about-img-mosaic">
          <div class="row g-3">
            <div class="col-12">
              <div class="img-box" style="height:240px;">
                <img src="assets/img/hand_bag_rajut_flower.jpg"
                     onerror="this.parentElement.style.background='#e8f5e9'"
                     alt="Produk Kerajinan">
              </div>
            </div>
            <div class="col-6">
              <div class="img-box" style="height:130px;">
                <img src="assets/img/shopping_bag_karung.jpg"
                     onerror="this.parentElement.style.background='#e8f5e9'"
                     alt="Shopping Bag">
              </div>
            </div>
            <div class="col-6">
              <div class="img-box" style="height:130px;">
                <img src="assets/img/sling_bag_tumbler.jpg"
                     onerror="this.parentElement.style.background='#e8f5e9'"
                     alt="Sling Bag">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Text -->
      <div class="col-lg-7">
        <div class="section-eyebrow"><i class="bi bi-bank2"></i>Tentang Kami</div>
        <h2 class="m-h1 mb-3">Bank Sampah Marllin</h2>
        <p style="color:var(--m-text-muted);line-height:1.8;margin-bottom:16px;">
          <strong style="color:var(--m-text);">Marllin Store</strong> adalah toko online resmi dari 
          <strong style="color:var(--m-green-700);">Bank Sampah Marllin</strong> — sebuah inisiatif 
          komunitas yang berdiri sejak 2017. Kami percaya bahwa sampah yang dikelola dengan tepat 
          bisa menjadi sumber daya bernilai.
        </p>
        <p style="color:var(--m-text-muted);line-height:1.8;margin-bottom:28px;">
          Bersama pengrajin lokal, kami mengolah bahan daur ulang menjadi produk kerajinan yang 
          cantik, fungsional, dan ramah lingkungan. Setiap rupiah yang Anda belanjakan berkontribusi 
          langsung pada kesejahteraan pengrajin dan kelestarian lingkungan.
        </p>

        <div class="row g-3 mb-4">
          <?php
          $points = [
            ['icon'=>'bi-check-circle-fill','text'=>'Dikelola komunitas lokal'],
            ['icon'=>'bi-check-circle-fill','text'=>'Produk bergaransi kualitas'],
            ['icon'=>'bi-check-circle-fill','text'=>'Mendukung ekonomi sirkular'],
            ['icon'=>'bi-check-circle-fill','text'=>'Harga terjangkau & transparan'],
          ];
          foreach($points as $pt):
          ?>
          <div class="col-6">
            <div style="display:flex;align-items:center;gap:8px;font-size:.875rem;font-weight:600;color:var(--m-text);">
              <i class="bi <?= $pt['icon']; ?> text-success"></i>
              <?= $pt['text']; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <a href="auth/login_register.php" class="m-btn m-btn-primary">
          <i class="bi bi-bag-heart-fill"></i>Belanja Sekarang
        </a>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════
     CTA BANNER
═══════════════════════════════════════ -->
<section class="cta-section py-5">
  <div class="container py-3" style="position:relative;z-index:1;">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <div style="font-size:.78rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.5);margin-bottom:10px;">
          Bergabung Sekarang
        </div>
        <h2 style="font-size:clamp(1.4rem,3vw,2rem);font-weight:800;color:white;margin-bottom:8px;line-height:1.25;">
          Siap Belanja Produk Ramah Lingkungan?
        </h2>
        <p style="color:rgba(255,255,255,.6);font-size:.9rem;margin:0;">
          Daftarkan diri Anda dan mulai berkontribusi pada gaya hidup yang lebih baik
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="auth/login_register.php" class="m-btn m-btn-lg" style="background:white;color:var(--m-green-800);border-radius:var(--r-full);">
          <i class="bi bi-person-plus-fill"></i>Registrasi Gratis
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════
     KONTAK
═══════════════════════════════════════ -->
<section class="m-section" id="kontak">
  <div class="container">
    <div class="text-center m-section-header">
      <div class="section-eyebrow" style="margin:0 auto 14px;"><i class="bi bi-chat-dots"></i>Kontak Kami</div>
      <h2 class="m-h1 mb-2">Ada yang Ingin Ditanyakan?</h2>
      <p style="color:var(--m-text-muted);max-width:460px;margin:0 auto;">
        Kami selalu siap membantu. Hubungi kami melalui salah satu channel berikut.
      </p>
    </div>

    <div class="row g-4 justify-content-center">

      <div class="col-md-5">
        <div class="contact-card h-100">
          <div class="fw-bold mb-1" style="font-size:1rem;color:var(--m-text);">Informasi Kontak</div>
          <div style="font-size:.82rem;color:var(--m-text-muted);margin-bottom:20px;">Jam operasional: Senin – Sabtu, 08.00–17.00 WIB</div>

          <div class="contact-row">
            <div class="c-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div>
              <div style="font-size:.8rem;font-weight:700;color:var(--m-gray-600);text-transform:uppercase;letter-spacing:.04em;">Alamat</div>
              <div style="font-size:.88rem;color:var(--m-text);">Jl. Raya Tajur Kp. Bantar Petey Rt04/Rw02, Kel. Tajur</div>
            </div>
          </div>
          <div class="contact-row">
            <div class="c-icon"><i class="bi bi-whatsapp" style="color:#25D366;"></i></div>
            <div>
              <div style="font-size:.8rem;font-weight:700;color:var(--m-gray-600);text-transform:uppercase;letter-spacing:.04em;">WhatsApp</div>
              <a href="https://wa.me/6285773174533" target="_blank" style="font-size:.88rem;color:var(--m-green-700);text-decoration:none;font-weight:600;">085773174533</a>
            </div>
          </div>
          <div class="contact-row">
            <div class="c-icon"><i class="bi bi-envelope-fill"></i></div>
            <div>
              <div style="font-size:.8rem;font-weight:700;color:var(--m-gray-600);text-transform:uppercase;letter-spacing:.04em;">Email</div>
              <div style="font-size:.88rem;color:var(--m-text);">marlinstore@gmail.com</div>
            </div>
          </div>
          <div class="contact-row">
            <div class="c-icon"><i class="bi bi-clock-fill"></i></div>
            <div>
              <div style="font-size:.8rem;font-weight:700;color:var(--m-gray-600);text-transform:uppercase;letter-spacing:.04em;">Jam Operasional</div>
              <div style="font-size:.88rem;color:var(--m-text);">Senin – Sabtu, 08.00 – 17.00 WIB</div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-5">
        <div class="contact-card h-100">
          <div class="fw-bold mb-1" style="font-size:1rem;color:var(--m-text);">Kirim Pesan</div>
          <div style="font-size:.82rem;color:var(--m-text-muted);margin-bottom:20px;">Pesan akan dikirim langsung via WhatsApp</div>

          <div class="mb-3">
            <label class="m-form-label">Nama Anda</label>
            <input type="text" class="m-input" placeholder="Masukkan nama Anda" id="msgNama">
          </div>
          <div class="mb-3">
            <label class="m-form-label">Nomor WhatsApp</label>
            <input type="text" class="m-input" placeholder="08xxxxxxxxxx" id="msgWA">
          </div>
          <div class="mb-4">
            <label class="m-form-label">Pesan</label>
            <textarea class="m-input" rows="3" placeholder="Tulis pesan Anda di sini..." id="msgPesan"></textarea>
          </div>
          <button class="m-btn m-btn-primary m-btn-block" onclick="sendWA()">
            <i class="bi bi-whatsapp"></i>Kirim via WhatsApp
          </button>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════
     FOOTER
═══════════════════════════════════════ -->
<footer class="m-footer">
  <div class="container">
    <div class="row g-5 mb-5">
      <div class="col-lg-4">
        <div class="footer-brand mb-3">
          <div style="width:32px;height:32px;border-radius:9px;background:rgba(255,255,255,.12);display:inline-flex;align-items:center;justify-content:center;margin-right:8px;">
            <i class="bi bi-leaf-fill text-white"></i>
          </div>
          Marllin Store
        </div>
        <p>Platform e-commerce resmi Bank Sampah Marllin. Produk daur ulang berkualitas, harga terjangkau, berdampak nyata bagi lingkungan.</p>
        <div class="d-flex gap-2 mt-3">
          <a href="#" class="m-social-btn"><i class="bi bi-instagram"></i></a>
          <a href="#" class="m-social-btn"><i class="bi bi-facebook"></i></a>
          <a href="https://wa.me/6285773174533" target="_blank" class="m-social-btn"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <h6>Navigasi</h6>
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><a href="#beranda">Beranda</a></li>
          <li class="mb-2"><a href="#produk">Produk</a></li>
          <li class="mb-2"><a href="#tentang">Tentang</a></li>
          <li class="mb-2"><a href="#kontak">Kontak</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6>Akun</h6>
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><a href="auth/login_register.php">Login</a></li>
          <li class="mb-2"><a href="auth/login_register.php">Registrasi</a></li>
          <?php if(isset($_SESSION['id'])): ?>
            <?php $dest = $_SESSION['role']=='admin' ? 'admin/dashboard_admin.php' : 'user/dashboard.php'; ?>
            <li class="mb-2"><a href="<?= $dest; ?>">Dashboard</a></li>
            <li class="mb-2"><a href="logout.php">Logout</a></li>
          <?php endif; ?>
        </ul>
      </div>
      <div class="col-lg-4">
        <h6>Hubungi Kami</h6>
        <p><i class="bi bi-geo-alt me-2"></i>Jl. Raya Tajur Kp. Bantar Petey Rt04/Rw02, Kel. Tajur</p>
        <p><i class="bi bi-whatsapp me-2"></i>085773174533</p>
        <p><i class="bi bi-envelope me-2"></i>marllinstore@gmail.com</p>
        <p><i class="bi bi-clock me-2"></i>Senin–Sabtu, 08.00–17.00</p>
      </div>
    </div>
    <hr class="m-footer-divider">
    <p class="m-footer-bottom mb-0">
      © 2026 Marllin Store — Bank Sampah Marllin. Dibuat dengan ❤ untuk bumi yang lebih baik.
    </p>
  </div>
</footer>

<!-- WA Float -->
<a href="https://wa.me/6285773174533" target="_blank" class="wa-float" title="Chat WhatsApp">
  <i class="bi bi-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* Navbar scroll effect */
window.addEventListener('scroll', () => {
  document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 40);
});

/* Mobile menu */
function toggleMobile() {
  const m = document.getElementById('mobileMenu');
  m.style.display = m.style.display === 'none' ? 'block' : 'none';
}

/* WA message builder */
function sendWA() {
  const nama  = document.getElementById('msgNama').value.trim();
  const wa    = document.getElementById('msgWA').value.trim();
  const pesan = document.getElementById('msgPesan').value.trim();
  if(!pesan){ alert('Silakan tulis pesan terlebih dahulu.'); return; }
  const text = `Halo Marllin Store!\n\nNama: ${nama || '-'}\nWA: ${wa || '-'}\nPesan: ${pesan}`;
  window.open('https://wa.me/6285773174533?text=' + encodeURIComponent(text), '_blank');
}

/* Smooth anchor offset */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const id = a.getAttribute('href');
    if(id === '#') return;
    const el = document.querySelector(id);
    if(el){ e.preventDefault(); el.scrollIntoView({ behavior:'smooth', block:'start' }); }
  });
});
</script>
</body>
</html>
