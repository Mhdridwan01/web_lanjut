<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['level']) || $_SESSION['level'] != "admin"){
    header("Location: ../login.php");
    exit;
}

$query = mysqli_query($conn, "
    SELECT p.*, m.nama 
    FROM pengaduan p 
    JOIN masyarakat m ON p.id_masyarakat = m.id
    ORDER BY p.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Data Pengaduan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h3>Data Pengaduan</h3>
<table class="table table-bordered table-striped mt-3">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Judul</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php 
    $no = 1;
    while($d = mysqli_fetch_assoc($query)): 
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $d['nama'] ?></td>
        <td><?= $d['judul'] ?></td>
        <td><?= $d['status'] ?></td>
        <td>
            <a href="pengaduan_detail.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-primary">Detail</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
