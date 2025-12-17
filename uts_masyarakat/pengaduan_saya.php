<?php
session_start();
include "koneksi.php";

// CEK USER LOGIN
if(!isset($_SESSION['id_masyarakat'])){
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_masyarakat'];

$q = mysqli_query($conn, "
    SELECT p.*, k.nama_kategori 
    FROM pengaduan p
    LEFT JOIN kategori k ON k.id = p.id_kategori
    WHERE p.id_masyarakat='$id_user'
    ORDER BY p.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengaduan Saya</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background:#eef1f6; }

/* HEADER */
.page-header {
    background: linear-gradient(135deg, #0d6efd, #4fa3ff);
    color: white;
    padding: 30px;
    border-radius: 16px;
}

/* CARD */
.card-custom {
    border-radius: 16px;
    overflow: hidden;
    background: white;
    border: none;
    height: 100%;
    transition: .2s;
}
.card-custom:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

/* PHOTO */
.card-photo {
    height: 170px;
    background-size: cover;
    background-position: center;
}

/* TAG */
.tag-kategori {
    background: #0d6efd15;
    color: #0d6efd;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
}

/* STATUS */
.badge-status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
}
</style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="page-header mb-4">
        <h2 class="fw-bold mb-1">Pengaduan Saya</h2>
        <p class="mb-0">Kelola dan pantau laporan yang telah Anda kirim</p>
    </div>

    <!-- NAVIGATION -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="beranda_user.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

    <!-- LIST DATA -->
    <div class="row g-4">

        <?php if(mysqli_num_rows($q) == 0): ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i><br>
                    Anda belum memiliki pengaduan.<br>
                    <a href="pengaduan_buat.php" class="btn btn-primary mt-2">
                        Buat Pengaduan Sekarang
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <?php while($d = mysqli_fetch_assoc($q)): ?>

        <div class="col-md-4">

            <div class="card card-custom shadow-sm">

                <!-- Foto -->
                <div class="card-photo"
                     style="background-image:url('uploads/<?= $d['foto'] ?: "noimage.png" ?>');">
                </div>

                <div class="p-3 d-flex flex-column">

                    <!-- Kategori -->
                    <span class="tag-kategori mb-2">
                        <?= $d['nama_kategori'] ?: "Tanpa Kategori" ?>
                    </span>

                    <!-- Judul -->
                    <h5 class="fw-bold"><?= htmlspecialchars($d['judul']) ?></h5>

                    <!-- Isi -->
                    <p class="text-muted small flex-grow-1">
                        <?= htmlspecialchars(substr($d['isi'], 0, 100)) ?>...
                    </p>

                    <!-- Status -->
                    <?php 
                        $warna = [
                            "pending" => "secondary",
                            "proses" => "warning",
                            "selesai" => "success"
                        ];
                    ?>
                    <span class="badge badge-status bg-<?= $warna[$d['status']] ?>">
                        <?= ucfirst($d['status']) ?>
                    </span>

                    <!-- Tanggal -->
                    <small class="text-muted mt-2">
                        <i class="bi bi-calendar-event"></i>
                        <?= $d['created_at'] ?>
                    </small>

                    <!-- Button -->
                    <a href="pengaduan_detail.php?id=<?= $d['id'] ?>" 
                       class="btn btn-outline-primary btn-sm mt-3 w-100">
                        Lihat Detail
                    </a>
                </div>

            </div>

        </div>

        <?php endwhile; ?>

    </div>

</div>

</body>
</html>
