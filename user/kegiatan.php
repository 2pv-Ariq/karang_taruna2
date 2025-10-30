<?php
require '../db_connect.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'anggota') {
  header('Location: ../login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Kegiatan</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
  <h1>Kegiatan Karang Taruna</h1>
  <nav>
    <a href="profil.php">Profil</a>
    <a href="kegiatan.php">Kegiatan</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<section>
<h3>Daftar Kegiatan</h3>
<table>
<!-- <tr><th>Nama</th><th>Tanggal</th><th>Tempat</th><th>Deskripsi</th></tr> -->
<?php
$kegiatan = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal DESC");
while ($d = mysqli_fetch_assoc($kegiatan)):
?>
  <div class="kegiatan-item">
    <h3><?= htmlspecialchars($d['nama_kegiatan']) ?></h3>
    <p><strong>Tanggal:</strong> <?= htmlspecialchars($d['tanggal']) ?></p>
    <p><strong>Lokasi:</strong> <?= htmlspecialchars($d['lokasi']) ?></p>
    <p><?= nl2br(htmlspecialchars($d['keterangan'])) ?></p>
  </div>
<?php endwhile; ?>

</table>
</section>
</body>
</html>
