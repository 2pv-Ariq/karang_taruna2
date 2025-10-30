<?php
require '../db_connect.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header('Location: ../login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Anggota</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
  <h1>Laporan Anggota</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="anggota.php">Anggota</a>
    <a href="laporan_keuangan.php">Laporan Keuangan</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<section>
<h3>Daftar Anggota Berdasarkan Jabatan</h3>
<table>
<tr><th>Nama</th><th>Jabatan</th><th>Alamat</th></tr>
<?php
$data = mysqli_query($conn, "SELECT a.nama, j.nama_jabatan, a.alamat FROM anggota a LEFT JOIN jabatan j ON a.id_jabatan=j.id_jabatan");
while ($d = mysqli_fetch_assoc($data)) {
  echo "<tr><td>{$d['nama']}</td><td>{$d['nama_jabatan']}</td><td>{$d['alamat']}</td></tr>";
}
?>
</table>
</section>
</body>
</html>
