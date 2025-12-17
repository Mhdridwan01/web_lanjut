<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['level']) || $_SESSION['level'] != "masyarakat") {
    header("location:login.php?msg=Anda harus login dahulu");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Buat Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<?php include "navbar.php"; ?>

<div class="container mt-4" style="max-width:700px;">
    <div class="card shadow-sm p-4">
        <h3 class="mb-3">Buat Pengaduan Baru</h3>

        <form action="pengaduan_simpan.php" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="id_kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    $kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
                    while ($k = mysqli_fetch_assoc($kategori)) {
                        echo "<option value='$k[id_kategori]'>$k[nama_kategori]</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Laporan</label>
                <textarea name="isi_laporan" class="form-control" rows="4" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Foto (opsional)</label>
                <input type="file" name="foto" class="form-control">
            </div>

            <button class="btn btn-primary w-100">Kirim Pengaduan</button>
        </form>
    </div>
</div>

</body>
</html>
