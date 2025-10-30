<?php
require '../db_connect.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header('Location: ../login.php');
  exit;
}
$total_masuk = 0;
$total_keluar = 0;
$data = mysqli_query($conn, "SELECT * FROM keuangan");
while ($d = mysqli_fetch_assoc($data)) {
  if ($d['jenis'] == 'Masuk') $total_masuk += $d['jumlah'];
  else $total_keluar += $d['jumlah'];
}
$saldo = $total_masuk - $total_keluar;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Keuangan</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
  <h1>Laporan Keuangan</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<section>
<h3>Rekapitulasi Keuangan</h3>
<p>Total Pemasukan: Rp <?= $total_masuk ?></p>
<p>Total Pengeluaran: Rp <?= $total_keluar ?></p>
<p><b>Saldo Akhir: Rp <?= $saldo ?></b></p>

<table>
<tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th>Jumlah</th></tr>
<?php
$data = mysqli_query($conn, "SELECT * FROM keuangan ORDER BY tanggal DESC");
while ($d = mysqli_fetch_assoc($data)) {
  echo "<tr><td>{$d['tanggal']}</td><td>{$d['jenis']}</td><td>{$d['keterangan']}</td><td>{$d['jumlah']}</td></tr>";
}
?>
</table>
</section>
</body>
</html>
