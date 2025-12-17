<?php
session_start();
include "../koneksi.php";

// CEK LOGIN ADMIN / PETUGAS
if(!isset($_SESSION['level']) || 
   ($_SESSION['level'] != 'admin' && $_SESSION['level'] != 'petugas')){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// DETAIL LAPORAN
$q = mysqli_query($conn, "
    SELECT p.*, 
           k.nama_kategori,
           m.nama AS nama_masyarakat
    FROM pengaduan p
    LEFT JOIN kategori k ON k.id = p.id_kategori
    LEFT JOIN masyarakat m ON m.id = p.id_masyarakat
    WHERE p.id = '$id'
");
$data = mysqli_fetch_assoc($q);

// TANGGAPAN
$tq = mysqli_query($conn, "
    SELECT t.*, u.username AS nama_petugas
    FROM tanggapan t
    LEFT JOIN users u ON u.id = t.id_petugas
    WHERE t.id_pengaduan = '$id'
");
$tanggapan = mysqli_fetch_assoc($tq);

// SIMPAN TANGGAPAN
if(isset($_POST['submit_tanggapan'])){
    $isi = mysqli_real_escape_string($conn, $_POST['tanggapan']);
    $id_petugas = $_SESSION['id_user'];

    mysqli_query($conn, "
        INSERT INTO tanggapan (id_pengaduan, id_petugas, tanggapan, created_at)
        VALUES ('$id', '$id_petugas', '$isi', NOW())
    ");

    mysqli_query($conn, "
        UPDATE pengaduan 
        SET status='proses', updated_at=NOW() 
        WHERE id='$id'
    ");

    header("Location: pengaduan_detail.php?id=".$id);
    exit;
}

// SET SELESAI
if(isset($_POST['set_selesai'])){
    mysqli_query($conn, "
        UPDATE pengaduan 
        SET status='selesai', updated_at=NOW() 
        WHERE id='$id'
    ");
    header("Location: pengaduan_detail.php?id=".$id);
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

.header-box {
    background: linear-gradient(135deg,#0d6efd,#4f9bff);
    color:white;
    padding:20px;
    border-radius:16px;
}

.card-section {
    background:white;
    border-radius:16px;
    padding:20px;
    margin-bottom:20px;
}

.badge-status {
    padding:6px 14px;
    border-radius:20px;
    font-size:14px;
}

.preview-img {
    max-width:100%;
    border-radius:12px;
    margin-top:10px;
}
</style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="header-box mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1">Detail Pengaduan</h4>
            <small>Informasi lengkap laporan masyarakat</small>
        </div>
        <a href="data_pengaduan.php" class="btn btn-light btn-sm">
            ← Kembali
        </a>
    </div>

    <!-- INFO UTAMA -->
    <div class="card-section shadow-sm">
        <h5 class="fw-bold"><?= htmlspecialchars($data['judul'] ?? '-') ?></h5>

        <div class="row mt-3">
            <div class="col-md-6">
                <p><strong>Pelapor:</strong> <?= htmlspecialchars($data['nama_masyarakat'] ?? '-') ?></p>
                <p><strong>Kategori:</strong> <?= htmlspecialchars($data['nama_kategori'] ?? '-') ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Tanggal:</strong> <?= $data['created_at'] ?></p>
                <p>
                    <strong>Status:</strong>
                    <span class="badge-status bg-<?=
                        $data['status']=='pending' ? 'secondary' :
                        ($data['status']=='proses' ? 'warning' : 'success')
                    ?>">
                        <?= ucfirst($data['status']) ?>
                    </span>
                </p>
            </div>
        </div>
    </div>

    <!-- ISI LAPORAN -->
    <div class="card-section shadow-sm">
        <h6 class="fw-bold mb-2">Isi Laporan</h6>
        <p><?= nl2br(htmlspecialchars($data['isi'] ?? '-')) ?></p>

        <h6 class="fw-bold mt-3">Lokasi Kejadian</h6>
        <p><?= htmlspecialchars($data['lokasi'] ?? '-') ?></p>

        <?php if(!empty($data['foto'])): ?>
            <h6 class="fw-bold mt-3">Foto Bukti</h6>
            <img src="../uploads/<?= $data['foto'] ?>" class="preview-img">
        <?php endif; ?>
    </div>

    <!-- TANGGAPAN -->
    <div class="card-section shadow-sm">
        <h6 class="fw-bold mb-3">Tanggapan Petugas</h6>

        <?php if($tanggapan): ?>
            <div class="alert alert-info">
                <strong><?= htmlspecialchars($tanggapan['nama_petugas'] ?? '-') ?></strong><br>
                <?= nl2br(htmlspecialchars($tanggapan['tanggapan'])) ?><br>
                <small class="text-muted"><?= $tanggapan['created_at'] ?></small>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Belum ada tanggapan.</div>
        <?php endif; ?>

        <!-- FORM -->
        <form method="post">
            <label class="fw-semibold">Berikan Tanggapan</label>
            <textarea name="tanggapan" class="form-control mt-2" rows="4" required></textarea>

            <div class="mt-3">
                <button name="submit_tanggapan" class="btn btn-primary">
                    Kirim Tanggapan
                </button>

                <?php if($data['status'] != 'selesai'): ?>
                    <button name="set_selesai" class="btn btn-success ms-2">
                        Tandai Selesai
                    </button>
                <?php endif; ?>
            </div>
        </form>
    </div>

</div>

</body>
</html>
