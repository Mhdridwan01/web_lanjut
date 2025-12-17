<?php
session_start();
require "koneksi.php";
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Pengaduan Masyarakat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f7fb;
    font-family: 'Segoe UI', sans-serif;
}

/* NAVBAR */
.navbar {
    background: #0d6efd;
}
.navbar-brand {
    font-weight: 700;
    letter-spacing: .5px;
}

/* HERO */
.hero {
    background: linear-gradient(135deg, #0d6efd, #4f9bff);
    color: white;
    padding: 100px 20px;
    border-radius: 20px;
    margin-top: 30px;
}
.hero h1 {
    font-weight: 800;
    font-size: 46px;
}
.hero p {
    font-size: 18px;
    max-width: 700px;
    margin: auto;
    opacity: .95;
}

/* SECTION */
.section-title {
    font-weight: 700;
    margin-bottom: 40px;
}

/* CARD */
.card-custom {
    border-radius: 16px;
    border: none;
    transition: .25s;
}
.card-custom:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
}

/* STEP */
.step-box {
    background: white;
    border-radius: 16px;
    padding: 30px;
    height: 100%;
}

/* FOOTER */
.footer {
    background: #0d6efd;
    color: white;
    margin-top: 80px;
    padding: 25px 0;
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php">Pengaduan Masyarakat</a>

    <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['id_masyarakat'])): ?>
            <li class="nav-item">
                <a class="nav-link" href="pengaduan_saya.php">Pengaduan Saya</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-warning"
                   href="logout.php"
                   onclick="return confirm('Yakin ingin logout?')">
                   Logout
                </a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="login.php">Login</a>
            </li>
        <?php endif; ?>
    </ul>
  </div>
</nav>

<!-- ================= HERO ================= -->
<div class="container">
    <div class="hero text-center shadow-lg">

        <h1>Layanan Pengaduan Masyarakat</h1>
        <p class="mt-3">
            Platform resmi untuk menyampaikan laporan dan keluhan masyarakat  
            secara cepat, mudah, dan transparan.
        </p>

        <?php if(!isset($_SESSION['id_masyarakat'])): ?>
            <a href="login.php" class="btn btn-light btn-lg px-5 mt-4 fw-semibold">
                Login untuk Mengajukan Pengaduan
            </a>
        <?php else: ?>
            <a href="pengaduan_buat.php" class="btn btn-warning btn-lg px-5 mt-4 fw-semibold">
                Buat Pengaduan Sekarang
            </a>
        <?php endif; ?>

    </div>
</div>

<!-- ================= KEUNGGULAN ================= -->
<div class="container mt-5">
    <h3 class="text-center section-title">Mengapa Menggunakan Sistem Ini?</h3>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card card-custom p-4 h-100">
                <h5 class="fw-bold">💬 Mudah Digunakan</h5>
                <p class="text-muted">
                    Proses pengaduan dibuat sederhana agar dapat diakses oleh seluruh masyarakat.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-4 h-100">
                <h5 class="fw-bold">⚡ Respon Cepat</h5>
                <p class="text-muted">
                    Setiap laporan akan diteruskan dan ditindaklanjuti oleh petugas terkait.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-4 h-100">
                <h5 class="fw-bold">📊 Transparan</h5>
                <p class="text-muted">
                    Status laporan dapat dipantau langsung hingga proses selesai.
                </p>
            </div>
        </div>

    </div>
</div>

<!-- ================= ALUR ================= -->
<div class="container mt-5">
    <h3 class="text-center section-title">Alur Pengaduan</h3>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="step-box text-center shadow-sm">
                <h1 class="text-primary fw-bold">1</h1>
                <p>Login / Daftar Akun</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="step-box text-center shadow-sm">
                <h1 class="text-primary fw-bold">2</h1>
                <p>Isi Form Pengaduan</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="step-box text-center shadow-sm">
                <h1 class="text-primary fw-bold">3</h1>
                <p>Diproses Petugas</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="step-box text-center shadow-sm">
                <h1 class="text-primary fw-bold">4</h1>
                <p>Selesai & Ditanggapi</p>
            </div>
        </div>

    </div>
</div>

<!-- ================= FOOTER ================= -->
<div class="footer text-center">
    <div class="container">
        <small>
            © <?= date('Y') ?> Sistem Pengaduan Masyarakat  
            | Dibuat untuk kebutuhan akademik
        </small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
