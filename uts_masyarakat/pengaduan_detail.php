<?php
session_start();
include "koneksi.php";

// CEK LOGIN
if(!isset($_SESSION['id_masyarakat'])){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// AMBIL DATA
$q = mysqli_query($conn, "
    SELECT p.*, k.nama_kategori, m.nama 
    FROM pengaduan p
    LEFT JOIN kategori k ON k.id = p.id_kategori
    LEFT JOIN masyarakat m ON m.id = p.id_masyarakat
    WHERE p.id = '$id'
");

$data = mysqli_fetch_assoc($q);

if(!$data){
    echo "<h3 class='text-center mt-5'>Data tidak ditemukan</h3>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Pengaduan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#eef1f6; }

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
    padding: 22px;
}

/* BADGE STATUS */
.badge-status {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
}
.pending { background:#adb5bd; color:white; }
.proses { background:#ffc107; color:#333; }
.selesai { background:#28a745; color:white; }

/* FOTO */
.img-preview {
    max-width: 100%;
    border-radius: 12px;
    margin-top: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="header-box d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1">
                <?= htmlspecialchars($data['judul'] ?? '-') ?>
            </h4>
            <small>
                Kategori: <?= htmlspecialchars($data['nama_kategori'] ?? '-') ?>
            </small>
        </div>

        <?php
        $statusClass = $data['status']=='pending' ? 'pending' :
                       ($data['status']=='proses' ? 'proses' : 'selesai');
        ?>
        <span class="badge-status <?= $statusClass ?>">
            <?= ucfirst($data['status']) ?>
        </span>
    </div>

    <!-- KEMBALI -->
    <a href="pengaduan_saya.php" class="btn btn-secondary mb-3">
        ← Kembali ke Pengaduan Saya
    </a>

    <!-- CONTENT -->
    <div class="row g-4">

        <!-- INFO -->
        <div class="col-md-4">
            <div class="card-custom shadow-sm">
                <h6 class="fw-bold mb-3">Informasi Pelapor</h6>

                <p class="mb-1"><strong>Nama</strong></p>
                <p class="text-muted"><?= htmlspecialchars($data['nama'] ?? '-') ?></p>

                <p class="mb-1"><strong>Tanggal Laporan</strong></p>
                <p class="text-muted"><?= htmlspecialchars($data['created_at'] ?? '-') ?></p>

                <p class="mb-1"><strong>Lokasi Kejadian</strong></p>
                <p class="text-muted"><?= htmlspecialchars($data['lokasi'] ?? '-') ?></p>
            </div>
        </div>

        <!-- ISI LAPORAN -->
        <div class="col-md-8">
            <div class="card-custom shadow-sm">

                <h5 class="fw-bold mb-3">Isi Laporan</h5>
                <p><?= nl2br(htmlspecialchars($data['isi'] ?? '-')) ?></p>

                <?php if(!empty($data['foto'])): ?>
                    <hr>
                    <h6 class="fw-bold">Foto Bukti</h6>
                    <img src="uploads/<?= htmlspecialchars($data['foto']) ?>" class="img-preview">
                <?php endif; ?>

            </div>
        </div>

    </div>

</div>

</body>
</html>
