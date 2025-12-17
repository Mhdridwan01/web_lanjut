<?php
session_start();
include "koneksi.php";

// CEK USER MASYARAKAT
if(!isset($_SESSION['id_masyarakat'])){
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_masyarakat'];

// Ambil statistik pengaduan user
$pending  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pengaduan WHERE id_masyarakat='$id_user' AND status='pending'"))[0];
$proses   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pengaduan WHERE id_masyarakat='$id_user' AND status='proses'"))[0];
$selesai  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pengaduan WHERE id_masyarakat='$id_user' AND status='selesai'"))[0];
$total    = $pending + $proses + $selesai;

// Ambil nama user
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama FROM masyarakat WHERE id='$id_user'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Beranda Masyarakat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background:#eef1f6; }

/* HERO */
.hero {
    background: linear-gradient(135deg, #0d6efd, #4fa3ff);
    padding: 40px;
    border-radius: 18px;
    color: white;
    position: relative;
}
.hero h1 { font-weight: 700; }

/* STAT CARD */
.card-stat {
    border-radius: 16px;
    padding: 20px;
    background: white;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    text-align: center;
}
.card-stat h2 {
    font-size: 36px;
    font-weight: 700;
}
.card-stat small {
    font-size: 14px;
}

/* BUTTON */
.btn-big {
    padding: 12px 22px;
    font-size: 17px;
    border-radius: 12px;
}
</style>
</head>

<body>

<div class="container mt-4">

    <!-- HERO -->
    <div class="hero mb-4">

        <!-- LOGOUT -->
        <a href="logout.php"
           onclick="return confirm('Yakin ingin logout?')"
           class="btn btn-sm btn-outline-light position-absolute top-0 end-0 m-3">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

        <h1>Halo, <?= htmlspecialchars($user['nama']) ?> 👋</h1>
        <p class="mb-3">
            Selamat datang di Sistem Pengaduan Masyarakat.  
            Laporkan permasalahan di lingkungan Anda dengan mudah dan cepat.
        </p>

        <a href="pengaduan_buat.php" class="btn btn-light btn-big">
            <i class="bi bi-plus-circle"></i> Buat Pengaduan Baru
        </a>
    </div>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card-stat">
                <h2><?= $total ?></h2>
                <small>Total Pengaduan</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stat bg-secondary text-white">
                <h2><?= $pending ?></h2>
                <small>Pending</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stat bg-warning">
                <h2><?= $proses ?></h2>
                <small>Proses</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stat bg-success text-white">
                <h2><?= $selesai ?></h2>
                <small>Selesai</small>
            </div>
        </div>

    </div>

    <!-- AKSI -->
    <div class="text-center">
        <a href="pengaduan_saya.php" class="btn btn-primary btn-big">
            <i class="bi bi-files"></i> Lihat Pengaduan Saya
        </a>
    </div>

</div>

</body>
</html>
