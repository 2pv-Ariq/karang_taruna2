<?php
require '../db_connect.php';
session_start();

// Cegah akses tanpa login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'anggota') {
  header('Location: ../login.php');
  exit;
}

// Pastikan id user ada di session
$id_user = $_SESSION['id'] ?? $_SESSION['user_id'] ?? null;
$nama_user = $_SESSION['nama'] ?? 'Tidak diketahui';

if (!$id_user) {
  die('Session user tidak ditemukan. Silakan login ulang.');
}

// Ambil iuran berdasarkan user login
$data = mysqli_query($conn, "SELECT * FROM iuran WHERE id_user='$id_user' ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Iuran Saya</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
  <h1>Iuran Saya</h1>
  <nav>
    <a href="../index.php">Beranda</a>
    <a href="profil.php">Profil</a>
    <a href="iuran.php" class="active">Iuran</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<section>
  <h2>Data Iuran: <?= htmlspecialchars($nama_user) ?></h2>
  <table>
    <tr>
      <th>No</th>
      <th>Tanggal</th>
      <th>Jumlah</th>
      <th>Keterangan</th>
    </tr>
    <?php 
    $no = 1;
    $total = 0;
    while ($d = mysqli_fetch_assoc($data)): 
      $total += $d['jumlah'];
    ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($d['tanggal']) ?></td>
      <td>Rp <?= number_format($d['jumlah'], 0, ',', '.') ?></td>
      <td><?= htmlspecialchars($d['keterangan']) ?></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <p style="margin-top:15px;font-weight:bold;">
    Total Iuran Saya: <span style="color:#004aad;">Rp <?= number_format($total, 0, ',', '.') ?></span>
  </p>
</section>

</body>
</html>
