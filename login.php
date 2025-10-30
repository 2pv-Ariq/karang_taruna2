<?php
require 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
  $row = mysqli_fetch_assoc($query);

  if ($row) {

    if (password_verify($password, $row['password'])) {
      $_SESSION['username'] = $row['username'];
      $_SESSION['id'] = $row['id'];
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['nama'] = $row['nama'];
      $_SESSION['role'] = $row['role'];

   
      if ($row['role'] == 'admin') {
        header('Location: admin/dashboard.php');
      } else {
        header('Location: user/profil.php');
      }
      exit;
    } else {
      $error = "Password salah!";
    }
  } else {
    $error = "Username tidak ditemukan!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Karang Taruna</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
  <h1>Login Karang Taruna</h1>
</header>

<section class="form-container">
  <?php if (isset($error)) echo "<p style='color:red;font-weight:bold;'>$error</p>"; ?>
  <form method="POST">
    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
  </form>

  <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</section>
</body>
</html>
