<?php
require '../db_connect.php';
session_start();

// Cegah akses tanpa login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header('Location: ../login.php');
  exit;
}

$nama_admin = $_SESSION['nama'] ?? $_SESSION['username'];

// Ambil ringkasan data
$total_anggota   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM anggota"))['jml'];
$total_kegiatan  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM kegiatan"))['jml'];

$qSaldo = "
  SELECT 
    COALESCE(SUM(
      CASE 
        WHEN LOWER(TRIM(jenis))='pemasukan' THEN jumlah
        WHEN LOWER(TRIM(jenis))='pengeluaran' THEN -jumlah
        ELSE 0 
      END
    ),0) AS saldo 
  FROM keuangan
";
$result = mysqli_query($conn, $qSaldo);
if (!$result) {
  die('Query saldo gagal: ' . mysqli_error($conn));
}
$total_keuangan = mysqli_fetch_assoc($result)['saldo'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
  <h1>Dashboard Admin Karang Taruna</h1>
  <nav>
    <a href="../index.php">Beranda</a>
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="anggota.php">Anggota</a>
    <a href="jabatan.php">Jabatan</a>
    <a href="kegiatan.php">Kegiatan</a>
    <a href="keuangan.php">Keuangan</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<section>
  <h2>Selamat datang, <span style="color:#004aad;"><?= htmlspecialchars($nama_admin) ?></span>!</h2>

  <div class="dashboard-summary">
    <div class="card">
      <h3>Total Anggota</h3>
      <p><?= $total_anggota ?></p>
    </div>
    <div class="card">
      <h3>Total Kegiatan</h3>
      <p><?= $total_kegiatan ?></p>
    </div>
    <div class="card">
      <h3>Saldo Kas</h3>
      <p>Rp <?= number_format($total_keuangan, 0, ',', '.') ?></p>
    </div>
  </div>
</section>
</body>
</html>
