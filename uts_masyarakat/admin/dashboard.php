<?php
session_start();
include "../koneksi.php";

// CEK LOGIN ADMIN
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// STATISTIK
$tot_masyarakat = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM masyarakat"))[0];
$tot_pengaduan  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pengaduan"))[0];
$tot_pending    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pengaduan WHERE status='pending'"))[0];
$tot_proses     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pengaduan WHERE status='proses'"))[0];
$tot_selesai    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pengaduan WHERE status='selesai'"))[0];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background:#f4f6fb;
}

/* SIDEBAR */
.sidebar {
    width:240px;
    height:100vh;
    position:fixed;
    background:linear-gradient(180deg, #0d6efd, #1e63d6);
    padding:25px 15px;
    color:white;
}
.sidebar h4 {
    font-weight:700;
    text-align:center;
    margin-bottom:30px;
}
.sidebar a {
    color:white;
    text-decoration:none;
    display:block;
    padding:12px 16px;
    border-radius:10px;
    margin-bottom:5px;
}
.sidebar a:hover {
    background:rgba(255,255,255,.2);
}

/* CONTENT */
.content {
    margin-left:240px;
    padding:30px;
}

/* CARD STAT */
.stat-card {
    border-radius:16px;
    padding:20px;
    color:white;
    transition:.2s;
}
.stat-card:hover {
    transform:translateY(-4px);
}
.stat-card h2 {
    font-size:36px;
    font-weight:700;
}

/* CHART CARD */
.chart-card {
    border-radius:16px;
    background:white;
    padding:25px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>ADMIN PANEL</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="data_masyarakat.php"><i class="bi bi-people me-2"></i> Data Masyarakat</a>
    <a href="data_pengaduan.php"><i class="bi bi-file-earmark-text me-2"></i> Data Pengaduan</a>
    <a href="data_tanggapan.php"><i class="bi bi-chat-left-dots me-2"></i> Data Tanggapan</a>
    <a href="laporan.php"><i class="bi bi-clipboard-data me-2"></i> Laporan</a>
    <a href="../logout.php" onclick="return confirm('Logout sekarang?')">
        <i class="bi bi-box-arrow-right me-2"></i> Logout
    </a>
</div>

<!-- CONTENT -->
<div class="content">

    <h2 class="fw-bold mb-4">Dashboard Admin</h2>

    <!-- STATISTIK -->
    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="stat-card bg-primary shadow">
                <small>Total Masyarakat</small>
                <h2><?= $tot_masyarakat ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-dark shadow">
                <small>Total Pengaduan</small>
                <h2><?= $tot_pengaduan ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-warning shadow">
                <small>Diproses</small>
                <h2><?= $tot_proses ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card bg-success shadow">
                <small>Selesai</small>
                <h2><?= $tot_selesai ?></h2>
            </div>
        </div>

    </div>

    <!-- GRAFIK -->
    <div class="row g-4">

        <div class="col-md-6">
            <div class="chart-card shadow">
                <h5 class="fw-bold mb-3">Status Pengaduan</h5>
                <canvas id="chartStatus"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="chart-card shadow">
                <h5 class="fw-bold mb-3">Ringkasan Data</h5>
                <canvas id="chartRingkasan"></canvas>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// CHART STATUS
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Proses', 'Selesai'],
        datasets: [{
            data: [<?= $tot_pending ?>, <?= $tot_proses ?>, <?= $tot_selesai ?>]
        }]
    }
});

// CHART RINGKASAN
new Chart(document.getElementById('chartRingkasan'), {
    type: 'bar',
    data: {
        labels: ['Masyarakat', 'Pengaduan'],
        datasets: [{
            label: 'Jumlah Data',
            data: [<?= $tot_masyarakat ?>, <?= $tot_pengaduan ?>]
        }]
    }
});
</script>

</body>
</html>
