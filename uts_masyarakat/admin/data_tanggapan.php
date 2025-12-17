<?php
session_start();
include "../koneksi.php";

// CEK ADMIN
if(!isset($_SESSION['level']) || $_SESSION['level'] != "admin"){
    header("Location: ../login.php");
    exit;
}

// AMBIL DATA TANGGAPAN
$q = mysqli_query($conn, "
    SELECT t.*, p.judul 
    FROM tanggapan t
    JOIN pengaduan p ON p.id = t.id_pengaduan
    ORDER BY t.id DESC
");

if(!$q){
    die("Query error: ".mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Tanggapan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background:#eef1f6;
    font-size:15px;
}

/* HEADER */
.header-box {
    background: linear-gradient(135deg, #0d6efd, #4f9bff);
    color: white;
    padding: 22px;
    border-radius: 16px;
    margin-bottom: 20px;
}

/* CARD */
.card-custom {
    background: white;
    border-radius: 16px;
    padding: 20px;
}

/* TABLE */
.table thead th {
    font-weight: 600;
    color: #555;
    border-bottom: 2px solid #eee;
}
.table tbody tr:hover {
    background: #f6fffb;
}

/* TANGGAPAN TEXT */
.tanggapan-text {
    max-width: 420px;
    white-space: normal;
}

/* DATE */
.date-text {
    font-size: 13px;
    color: #888;
}
</style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="header-box d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1">Data Tanggapan</h4>
            <small>Daftar seluruh tanggapan petugas</small>
        </div>
        <a href="dashboard.php" class="btn btn-light btn-sm">
            ← Dashboard
        </a>
    </div>

    <!-- TABLE CARD -->
    <div class="card-custom shadow-sm">

        <table class="table align-middle">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th>Judul Pengaduan</th>
                    <th>Tanggapan</th>
                    <th width="18%">Tanggal</th>
                </tr>
            </thead>

            <tbody>
            <?php $no=1; while($d = mysqli_fetch_assoc($q)): ?>
                <tr>
                    <td class="text-muted"><?= $no++ ?></td>

                    <td>
                        <strong><?= htmlspecialchars($d['judul'] ?? '-') ?></strong>
                    </td>

                    <td class="tanggapan-text">
                        <?= nl2br(htmlspecialchars($d['tanggapan'] ?? '-')) ?>
                    </td>

                    <td class="date-text">
                        <?= htmlspecialchars($d['created_at'] ?? '-') ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>

        </table>

    </div>

</div>

</body>
</html>
