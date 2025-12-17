<?php
session_start();
include "../koneksi.php";

// CEK ADMIN
if(!isset($_SESSION['level']) || $_SESSION['level'] != "admin"){
    header("Location: ../login.php");
    exit;
}

// AMBIL KEYWORD SEARCH
$search = $_GET['search'] ?? '';
$search_sql = "";

if($search != ''){
    $s = mysqli_real_escape_string($conn, $search);
    $search_sql = "WHERE 
        m.nama LIKE '%$s%' OR
        p.judul LIKE '%$s%' OR
        k.nama_kategori LIKE '%$s%' OR
        p.status LIKE '%$s%'";
}

// QUERY DATA
$q = mysqli_query($conn, "
    SELECT 
        p.*, 
        m.nama AS nama_masyarakat, 
        k.nama_kategori 
    FROM pengaduan p
    LEFT JOIN masyarakat m ON m.id = p.id_masyarakat
    LEFT JOIN kategori k ON k.id = p.id_kategori
    $search_sql
    ORDER BY p.id DESC
");

if(!$q){
    die(mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pengaduan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#eef1f6; }
.header-box {
    background: linear-gradient(135deg,#0d6efd,#4f9bff);
    color:white;
    padding:22px;
    border-radius:16px;
    margin-bottom:20px;
}
.card-custom {
    background:white;
    border-radius:16px;
    padding:20px;
}
.badge-pill {
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
}
.pending { background:#e9ecef; }
.proses { background:#fff3cd; }
.selesai { background:#d4edda; }
</style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="header-box d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1">Data Pengaduan</h4>
            <small>Kelola & cari laporan masyarakat</small>
        </div>
        <a href="dashboard.php" class="btn btn-light btn-sm">← Dashboard</a>
    </div>

    <!-- SEARCH -->
    <form method="get" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari nama, judul, kategori, status..."
                   value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-primary">Search</button>
        </div>
    </form>

    <!-- TABLE -->
    <div class="card-custom shadow-sm">

        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Pelapor</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th width="8%">Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php $no=1; while($d = mysqli_fetch_assoc($q)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['nama_masyarakat'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($d['judul'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($d['nama_kategori'] ?? '-') ?></td>
                    <td>
                        <?php if($d['status']=='pending'): ?>
                            <span class="badge-pill pending">Pending</span>
                        <?php elseif($d['status']=='proses'): ?>
                            <span class="badge-pill proses">Proses</span>
                        <?php else: ?>
                            <span class="badge-pill selesai">Selesai</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="pengaduan_detail.php?id=<?= $d['id'] ?>"
                           class="btn btn-sm btn-primary">Detail</a>
                    </td>
                </tr>
            <?php endwhile; ?>

            <?php if(mysqli_num_rows($q) == 0): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Data tidak ditemukan
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
