<?php
session_start();
include "../koneksi.php";

// CEK ADMIN
if(!isset($_SESSION['level']) || $_SESSION['level'] != "admin"){
    header("Location: ../login.php");
    exit;
}

// AMBIL DATA
$q = mysqli_query($conn, "SELECT * FROM masyarakat ORDER BY id DESC");

if(!$q){
    die("Query error: ".mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Masyarakat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f4f6f9; }
.page-title {
    background:#0d6efd;
    color:white;
    padding:14px 20px;
    border-radius:12px;
    margin-bottom:20px;
}
.table-card {
    background:white;
    padding:20px;
    border-radius:14px;
}
</style>
</head>

<body>

<div class="container mt-4">

    <!-- JUDUL -->
    <div class="page-title">
        <h4 class="fw-bold m-0">Data Masyarakat</h4>
        <small>Daftar akun masyarakat terdaftar</small>
    </div>

    <!-- KEMBALI -->
    <a href="dashboard.php" class="btn btn-primary mb-3">
        ← Kembali ke Dashboard
    </a>

    <!-- TABLE -->
    <div class="table-card shadow-sm">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>No. Telp</th>
                </tr>
            </thead>

            <tbody>
            <?php $no=1; while($d = mysqli_fetch_assoc($q)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['nik'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($d['nama'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($d['username'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($d['telp'] ?? '-') ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>

        </table>

    </div>

</div>

</body>
</html>
