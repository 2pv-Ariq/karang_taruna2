<?php
require '../db_connect.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header('Location: ../login.php');
  exit;
}

// Hapus kegiatan
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM kegiatan WHERE id_kegiatan='$id'");
  header('Location: kegiatan.php');
  exit;
}

// Ambil data untuk edit
$editData = null;
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $res = mysqli_query($conn, "SELECT * FROM kegiatan WHERE id_kegiatan='$id'");
  $editData = mysqli_fetch_assoc($res);
}

// Tambah / Update data kegiatan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'] ?? '';
  $nama = $_POST['nama_kegiatan'];
  $tanggal = $_POST['tanggal'];
  $lokasi = $_POST['lokasi'];
  $keterangan = $_POST['keterangan'];

  if ($id) {
    // Update
    $sql = "UPDATE kegiatan 
            SET nama_kegiatan='$nama', tanggal='$tanggal', lokasi='$lokasi', keterangan='$keterangan'
            WHERE id_kegiatan='$id'";
  } else {
    // Tambah
    $sql = "INSERT INTO kegiatan (nama_kegiatan, tanggal, lokasi, keterangan)
            VALUES ('$nama', '$tanggal', '$lokasi', '$keterangan')";
  }

  if (!mysqli_query($conn, $sql)) {
    die('Query gagal: ' . mysqli_error($conn));
  }
  header('Location: kegiatan.php');
  exit;
}

// Ambil semua data kegiatan
$data = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Kegiatan</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
  <h1>Kelola Kegiatan Karang Taruna</h1>
  <nav>
    <a href="../index.php">Beranda</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="anggota.php">Anggota</a>
    <a href="jabatan.php">Jabatan</a>
    <a href="kegiatan.php" class="active">Kegiatan</a>
    <a href="keuangan.php">Keuangan</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<section>
  <h2><?= $editData ? 'Edit Kegiatan' : 'Tambah Kegiatan Baru' ?></h2>
  <form method="POST" class="form-container">
    <input type="hidden" name="id" value="<?= $editData['id_kegiatan'] ?? '' ?>">

    <label>Nama Kegiatan</label>
    <input type="text" name="nama_kegiatan" value="<?= $editData['nama_kegiatan'] ?? '' ?>" required>

    <label>Tanggal</label>
    <input type="date" name="tanggal" value="<?= $editData['tanggal'] ?? '' ?>" required>

    <label>Lokasi</label>
    <input type="text" name="lokasi" value="<?= $editData['lokasi'] ?? '' ?>" required>

    <label>Keterangan</label>
    <textarea name="keterangan" required><?= $editData['keterangan'] ?? '' ?></textarea>

    <input type="submit" value="<?= $editData ? 'Perbarui' : 'Simpan' ?>">
  </form>
</section>

<section>
  <h2>Daftar Kegiatan</h2>
  <table>
    <tr>
      <th>No</th>
      <th>Nama Kegiatan</th>
      <th>Tanggal</th>
      <th>Lokasi</th>
      <th>Keterangan</th>
      <th>Aksi</th>
    </tr>
    <?php 
    $no = 1;
    while ($d = mysqli_fetch_assoc($data)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($d['nama_kegiatan']) ?></td>
      <td><?= htmlspecialchars($d['tanggal']) ?></td>
      <td><?= htmlspecialchars($d['lokasi']) ?></td>
      <td><?= htmlspecialchars($d['keterangan']) ?></td>
      <td>
        <a href="?edit=<?= $d['id_kegiatan'] ?>">Edit</a> |
        <a href="?hapus=<?= $d['id_kegiatan'] ?>" onclick="return confirm('Yakin hapus kegiatan ini?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</section>

</body>
</html>
