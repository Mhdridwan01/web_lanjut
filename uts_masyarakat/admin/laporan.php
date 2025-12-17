<?php
session_start();
include "../koneksi.php";

// CEK ADMIN
if(!isset($_SESSION['level']) || $_SESSION['level'] != "admin"){
    header("Location: ../login.php");
    exit;
}

// AMBIL DATA LAPORAN
$q = mysqli_query($conn, "
    SELECT p.*, m.nama
    FROM pengaduan p
    JOIN masyarakat m ON m.id = p.id_masyarakat
    ORDER BY p.id DESC
");

if(!$q){
    die("Query error: ".mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Pengaduan</title>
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
.badge-status {
    padding:6px 12px;
    border-radius:8px;
    font-size:13px;
}
.status-pending { background:#6c757d; color:white; }
.status-proses { background:#ffc107; color:black; }
.status-selesai { background:#28a745; color:white; }
</style>
</head>

<body>

<div class="container mt-4">

    <!-- JUDUL -->
    <div class="page-title">
        <h4 class="fw-bold m-0">Laporan Pengaduan Masyarakat</h4>
        <small>Rekap seluruh laporan yang masuk</small>
    </div>

    <!-- TOMBOL KEMBALI -->
    <a href="dashboard.php" class="btn btn-primary mb-3">
        ← Kembali ke Dashboard
    </a>

    <!-- TABLE -->
    <div class="table-card shadow-sm">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th>Nama</th>
                    <th>Judul</th>
                    <th>Isi Laporan</th>
                    <th width="12%">Status</th>
                </tr>
            </thead>

            <tbody>
            <?php $no=1; while($d = mysqli_fetch_assoc($q)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['nama'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($d['judul'] ?? '-') ?></td>
                    <td><?= nl2br(htmlspecialchars($d['isi'] ?? '-')) ?></td>

                    <td>
                        <?php if($d['status'] == 'pending'): ?>
                            <span class="badge-status status-pending">Pending</span>
                        <?php elseif($d['status'] == 'proses'): ?>
                            <span class="badge-status status-proses">Proses</span>
                        <?php else: ?>
                            <span class="badge-status status-selesai">Selesai</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>

        </table>

    </div>

</div>

</body>
</html>
