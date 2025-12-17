<?php
session_start();
include "koneksi.php";

// CEK LOGIN USER
if(!isset($_SESSION['id_masyarakat'])){
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_masyarakat'];
$msg = "";

// Ambil daftar kategori
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

// CEK JIKA TABEL KATEGORI MASIH KOSONG
$jumlah_kategori = mysqli_num_rows($kategori);

// SIMPAN DATA
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    if(!isset($_POST['id_kategori']) || $_POST['id_kategori'] == ""){
        $msg = "<div class='alert alert-danger text-center'>Kategori wajib dipilih!</div>";
    } else {

        $id_kategori = $_POST['id_kategori'];
        $judul       = mysqli_real_escape_string($conn, $_POST['judul']);
        $isi         = mysqli_real_escape_string($conn, $_POST['isi']);
        $lokasi      = mysqli_real_escape_string($conn, $_POST['lokasi']);

        $foto = NULL;
        if(!empty($_FILES['foto']['name'])){
            $foto = time() . "_" . $_FILES['foto']['name'];
            move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);
        }

        $save = mysqli_query($conn, "
            INSERT INTO pengaduan 
            (id_masyarakat, id_kategori, judul, isi, lokasi, foto, status, created_at)
            VALUES 
            ('$id_user', '$id_kategori', '$judul', '$isi', '$lokasi', '$foto', 'pending', NOW())
        ");

        if($save){
            $msg = "<div class='alert alert-success text-center fw-bold'>Pengaduan berhasil dikirim!</div>";
        } else {
            $msg = "<div class='alert alert-danger text-center'>Gagal mengirim pengaduan!</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Buat Pengaduan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #eef2f7;
}

/* HEADER */
.page-header {
    background: linear-gradient(135deg, #0d6efd, #4fa3ff);
    color: white;
    padding: 30px;
    border-radius: 18px;
    margin-bottom: 25px;
}

/* CARD FORM */
.card-form {
    border-radius: 18px;
    padding: 30px;
    background: white;
}

/* FORM */
.form-label {
    font-weight: 600;
}
.form-control {
    border-radius: 10px;
}

/* BUTTON */
.btn {
    border-radius: 10px;
    padding: 10px 18px;
}
</style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="page-header shadow-sm">
        <h2 class="fw-bold mb-1">Buat Pengaduan</h2>
        <p class="mb-0">Sampaikan laporan Anda dengan jelas dan lengkap</p>
    </div>

    <!-- CARD -->
    <div class="card card-form shadow-sm">

        <?= $msg ?>

        <?php if($jumlah_kategori == 0): ?>
            <div class="alert alert-warning text-center fw-bold">
                Kategori belum tersedia! Silakan hubungi admin.
            </div>
        <?php else: ?>

        <form method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Kategori Laporan</label>
                <select name="id_kategori" class="form-control" required>
                    <option value="">-- Pilih kategori --</option>
                    <?php 
                    mysqli_data_seek($kategori, 0);
                    while($k = mysqli_fetch_assoc($kategori)): ?>
                        <option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Pengaduan</label>
                <input type="text" name="judul" class="form-control" placeholder="Contoh: Jalan rusak di RT 03" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Laporan</label>
                <textarea name="isi" class="form-control" rows="5" placeholder="Jelaskan permasalahan secara detail" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi Kejadian</label>
                <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Jl. Merdeka No.10" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Foto (Opsional)</label>
                <input type="file" name="foto" class="form-control">
            </div>

            <div class="d-flex justify-content-between">
                <a href="pengaduan_saya.php" class="btn btn-outline-secondary">
                    ← Kembali
                </a>
                <button class="btn btn-primary">
                    Kirim Pengaduan
                </button>
            </div>

        </form>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
