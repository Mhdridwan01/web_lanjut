<?php
session_start();
include "koneksi.php";

$nik = $_SESSION['nik'];
$id_kategori = $_POST['id_kategori'];
$isi = $_POST['isi_laporan'];
$tgl = date("Y-m-d");

// Upload foto
$foto_name = "";
if (!empty($_FILES['foto']['name'])) {
    $foto_name = time() . "_" . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "upload/" . $foto_name);
}

mysqli_query($conn, "INSERT INTO pengaduan VALUES(
    NULL,
    '$tgl',
    '$nik',
    '$id_kategori',
    '$isi',
    '$foto_name',
    '0'
)");

header("location:pengaduan_saya.php?msg=Pengaduan berhasil dikirim!");
?>
