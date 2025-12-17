<?php
session_start();
include "koneksi.php";

$msg = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $telp = $_POST['telp'];

    // CEK username sudah terpakai apa belum
    $cek = mysqli_query($conn, "SELECT * FROM masyarakat WHERE username='$username'");
    if(mysqli_num_rows($cek) > 0){
        $msg = "<div class='alert alert-warning text-center'>Username sudah digunakan!</div>";
    } else {
        $save = mysqli_query($conn, "
            INSERT INTO masyarakat (nik, nama, username, password, telp)
            VALUES ('$nik', '$nama', '$username', '$password', '$telp')
        ");

        if($save){
            $msg = "<div class='alert alert-success text-center'>Akun berhasil dibuat! Silakan login.</div>";
        } else {
            $msg = "<div class='alert alert-danger text-center'>Gagal membuat akun!</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Buat Akun Baru</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f5f7fa;
}
.card-form {
    width: 420px;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">

    <div class="card card-form shadow p-4">

        <h3 class="text-center fw-bold mb-3">Buat Akun Masyarakat</h3>
        <p class="text-center text-muted">Daftar untuk membuat pengaduan</p>

        <?= $msg ?>

        <form method="post">

            <label>NIK</label>
            <input type="text" name="nik" class="form-control mb-3" required placeholder="Masukkan NIK">

            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control mb-3" required placeholder="Masukkan Nama Lengkap">

            <label>Username</label>
            <input type="text" name="username" class="form-control mb-3" required placeholder="Masukkan Username">

            <label>Password</label>
            <input type="password" name="password" class="form-control mb-3" required placeholder="Masukkan Password">

            <label>No Telepon</label>
            <input type="text" name="telp" class="form-control mb-3" required placeholder="Masukkan Nomor Telepon">

            <button class="btn btn-success w-100 mt-2">Buat Akun</button>
        </form>

        <div class="text-center mt-3">
            <a href="login.php" class="text-decoration-none">Sudah punya akun? Login di sini</a>
        </div>

    </div>

</div>

</body>
</html>
