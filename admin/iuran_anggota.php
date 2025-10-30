<?php
require '../db_connect.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header('Location: ../login.php');
  exit;
}

// Hapus data iuran
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM iuran WHERE id_iuran='$id'");
  header('Location: iuran_anggota.php');
  exit;
}

// Ambil data untuk edit (jika ada)
$editData = null;
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $res = mysqli_query($conn, "SELECT * FROM iuran WHERE id_iuran='$id'");
  $editData = mysqli_fetch_assoc($res);
}

// Tambah atau update data iuran
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id_iuran = $_POST['id_iuran'] ?? '';
  $id_user = $_POST['id_user'];
  $tanggal = $_POST['tanggal'];
  $jumlah = abs((int)$_POST['jumlah']);
  $keterangan = $_POST['keterangan'];

  if ($id_iuran) {
    $query = "UPDATE iuran SET id_user='$id_user', tanggal='$tanggal', jumlah='$jumlah', keterangan='$keterangan' WHERE id_iuran='$id_iuran'";
  } else {
    $query = "INSERT INTO iuran (id_user, tanggal, jumlah, keterangan)
              VALUES ('$id_user', '$tanggal', '$jumlah', '$keterangan')";
  }

  if (!mysqli_query($conn, $query)) {
    die('Query gagal: ' . mysqli_error($conn));
  }

  header('Location: iuran_anggota.php');
  exit;
}

// Ambil semua data iuran
$data = mysqli_query($conn, "
  SELECT i.*, u.nama 
  FROM iuran i
  JOIN users u ON i.id_user = u.id
  ORDER BY i.tanggal DESC
");

// Ambil daftar anggota untuk pilihan input
$anggota = mysqli_query($conn, "SELECT * FROM users WHERE role='anggota' ORDER BY nama ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Iuran Anggota</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
  <h1>Kelola Iuran Anggota</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="anggota.php">Anggota</a>
    <a href="jabatan.php">Jabatan</a>
    <a href="kegiatan.php">Kegiatan</a>
    <a href="keuangan.php">Keuangan</a>
    <a href="iuran_anggota.php" class="active">Iuran</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<section>
  <h2><?= $editData ? 'Edit Iuran' : 'Tambah Iuran Baru' ?></h2>
  <form method="POST" class="form-container">
    <input type="hidden" name="id_iuran" value="<?= $editData['id_iuran'] ?? '' ?>">

    <label>Nama Anggota</label>
    <select name="id_user" required>
      <option value="">-- Pilih Anggota --</option>
      <?php while ($a = mysqli_fetch_assoc($anggota)): ?>
        <option value="<?= $a['id'] ?>" <?= isset($editData['id_user']) && $editData['id_user']==$a['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($a['nama']) ?>
        </option>
      <?php endwhile; ?>
    </select>

    <label>Tanggal</label>
    <input type="date" name="tanggal" value="<?= $editData['tanggal'] ?? '' ?>" required>

    <label>Jumlah (Rp)</label>
    <input type="number" name="jumlah" value="<?= $editData['jumlah'] ?? '' ?>" required>

    <label>Keterangan</label>
    <input type="text" name="keterangan" value="<?= $editData['keterangan'] ?? '' ?>" required>

    <input type="submit" value="<?= $editData ? 'Perbarui' : 'Simpan' ?>">
  </form>
</section>

<section>
  <h2>Daftar Iuran Anggota</h2>
  <table>
    <tr>
      <th>No</th>
      <th>Nama Anggota</th>
      <th>Tanggal</th>
      <th>Jumlah</th>
      <th>Keterangan</th>
      <th>Aksi</th>
    </tr>
    <?php 
    $no = 1;
    while ($d = mysqli_fetch_assoc($data)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($d['nama']) ?></td>
      <td><?= htmlspecialchars($d['tanggal']) ?></td>
      <td>Rp <?= number_format($d['jumlah'], 0, ',', '.') ?></td>
      <td><?= htmlspecialchars($d['keterangan']) ?></td>
      <td>
        <a href="?edit=<?= $d['id_iuran'] ?>">Edit</a> |
        <a href="?hapus=<?= $d['id_iuran'] ?>" onclick="return confirm('Yakin hapus iuran ini?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</section>

</body>
</html>
