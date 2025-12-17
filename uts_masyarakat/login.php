<?php
session_start();
include "koneksi.php";

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    // -------------------------
    // 1) Cek di tabel users (admin/petugas)
    // -------------------------
    $admin_q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if($admin_q && mysqli_num_rows($admin_q) > 0){
        $a = mysqli_fetch_assoc($admin_q);
        if(password_verify($password, $a['password'])){
            // login admin/petugas
            $_SESSION['id_user'] = $a['id'];
            $_SESSION['username'] = $a['username'];
            $_SESSION['level'] = $a['level']; // 'admin' atau 'petugas'
            header("Location: admin/dashboard.php");
            exit;
        } else {
            // Username ada di users tetapi password salah
            $error = "Username atau password salah.";
        }
    }

    // Jika belum berhasil login sebagai admin/petugas, coba masyarakat
    if ($error === "") {
        // -------------------------
        // 2) Cek di tabel masyarakat (user biasa)
        // -------------------------
        $user_q = mysqli_query($conn, "SELECT * FROM masyarakat WHERE username='$username'");
        if($user_q && mysqli_num_rows($user_q) > 0){
            $u = mysqli_fetch_assoc($user_q);
            if(password_verify($password, $u['password'])){
                // login masyarakat
                $_SESSION['id_masyarakat'] = $u['id'];
                $_SESSION['nama'] = $u['nama'];
                $_SESSION['username'] = $u['username'];
                $_SESSION['level'] = 'masyarakat'; // agar konsisten
                header("Location: beranda_user.php"); // arahkan ke beranda user
                exit;
            } else {
                $error = "Username atau password salah.";
            }
        } else {
            // Tidak ditemukan di users maupun masyarakat
            if ($error === "") $error = "Username atau password salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="card p-4 shadow" style="width:380px;">
        <h4 class="text-center mb-3">Login</h4>

        <?php if(!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <label>Username</label>
            <input type="text" name="username" class="form-control mb-3" required autofocus>

            <label>Password</label>
            <input type="password" name="password" class="form-control mb-3" required>

            <button class="btn btn-primary w-100">Login</button>
        </form>

        <div class="text-center mt-3">
            <a href="register.php">Belum punya akun? Buat Akun Baru</a>
        </div>
    </div>
</div>
</body>
</html>
