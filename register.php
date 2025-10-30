<?php
require 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = $_POST['nik'];
    $no_anggota = $_POST['no_anggota'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'anggota';


    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Username sudah digunakan!";
    } else {
   
        $query = "INSERT INTO users (nik, no_anggota, nama, username, password, role) 
                  VALUES ('$nik', '$no_anggota', '$nama', '$username', '$password', '$role')";
        if (mysqli_query($conn, $query)) {
         
            $id_user = mysqli_insert_id($conn);

     
            mysqli_query($conn, "INSERT INTO anggota (id_user, nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_hp)
                     VALUES ('$id_user', '$nik', '$nama', '', '', 'L', '', '')");


            $success = "Registrasi berhasil! Silakan login.";
        } else {
            $error = "Terjadi kesalahan: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Registrasi Anggota</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
  <h1>Registrasi Anggota Karang Taruna</h1>
</header>

<section class="form-container">
  <?php if (isset($error)) echo "<p style='color:red;font-weight:bold;'>$error</p>"; ?>
  <?php if (isset($success)) echo "<p style='color:green;font-weight:bold;'>$success</p>"; ?>

  <form method="POST">
    <label>NIK</label>
    <input type="text" name="nik" required>

    <label>Nomor Anggota</label>
    <input type="text" name="no_anggota" required>

    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Daftar</button>
  </form>

  <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</section>

</body>
</html>
