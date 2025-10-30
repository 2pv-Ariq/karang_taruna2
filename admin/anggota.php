<?php
require '../db_connect.php';
session_start();

// Cegah akses tanpa login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header('Location: ../login.php');
  exit;
}

// Hapus anggota
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM anggota WHERE id_anggota='$id'");
  header('Location: anggota.php');
  exit;
}

// Ambil data untuk edit
$editData = null;
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $res = mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota='$id'");
  $editData = mysqli_fetch_assoc($res);
}

// Tambah atau update anggota
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'] ?? '';
  $id_jabatan = $_POST['id_jabatan'] ?? 'NULL';
  $nik = $_POST['nik'];
  $no_anggota = $_POST['no_anggota'];
  $nama = $_POST['nama'];
  $tempat_lahir = $_POST['tempat_lahir'];
  $tanggal_lahir = $_POST['tanggal_lahir'];
  $jenis_kelamin = $_POST['jenis_kelamin'];
  $alamat = $_POST['alamat'];
  $no_hp = $_POST['no_hp'];

  if ($id) {
    $query = "UPDATE anggota SET 
      id_jabatan=" . ($id_jabatan ? "'$id_jabatan'" : "NULL") . ",
      nik='$nik',
      no_anggota='$no_anggota',
      nama='$nama',
      tempat_lahir='$tempat_lahir',
      tanggal_lahir='$tanggal_lahir',
      jenis_kelamin='$jenis_kelamin',
      alamat='$alamat',
      no_hp='$no_hp'
      WHERE id_anggota='$id'";
  } else {
    $query = "INSERT INTO anggota (id_jabatan, nik, no_anggota, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_hp)
              VALUES (" . ($id_jabatan ? "'$id_jabatan'" : "NULL") . ", '$nik', '$no_anggota', '$nama', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$alamat', '$no_hp')";
  }

  if (!mysqli_query($conn, $query)) {
    die('Query gagal: ' . mysqli_error($conn));
  }
  header('Location: anggota.php');
  exit;
}

// Ambil data anggota dan jabatan
$result = mysqli_query($conn, "
  SELECT a.*, j.nama_jabatan 
  FROM anggota a 
  LEFT JOIN jabatan j ON a.id_jabatan = j.id_jabatan
  ORDER BY a.nama ASC
");

// Ambil daftar jabatan untuk dropdown
$jabatan = mysqli_query($conn, "SELECT * FROM jabatan ORDER BY nama_jabatan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Anggota</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
  <h1>Kelola Anggota Karang Taruna</h1>
  <nav>
    <a href="../index.php">Beranda</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="anggota.php" class="active">Anggota</a>
    <a href="jabatan.php">Jabatan</a>
    <a href="kegiatan.php">Kegiatan</a>
    <a href="keuangan.php">Keuangan</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<section>
  <h2><?= $editData ? 'Edit Data Anggota' : 'Tambah Anggota Baru' ?></h2>
  <form method="POST" class="form-container">
    <input type="hidden" name="id" value="<?= $editData['id_anggota'] ?? '' ?>">

    <label>Jabatan</label>
    <select name="id_jabatan">
      <option value="">-- Pilih Jabatan --</option>
      <?php while ($j = mysqli_fetch_assoc($jabatan)): ?>
        <option value="<?= $j['id_jabatan'] ?>" 
          <?= (isset($editData['id_jabatan']) && $editData['id_jabatan'] == $j['id_jabatan']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($j['nama_jabatan']) ?>
        </option>
      <?php endwhile; ?>
    </select>

    <label>NIK</label>
    <input type="text" name="nik" value="<?= $editData['nik'] ?? '' ?>" required>

    <label>No. Anggota</label>
    <input type="text" name="no_anggota" value="<?= $editData['no_anggota'] ?? '' ?>" required>

    <label>Nama Lengkap</label>
    <input type="text" name="nama" value="<?= $editData['nama'] ?? '' ?>" required>

    <label>Tempat Lahir</label>
    <input type="text" name="tempat_lahir" value="<?= $editData['tempat_lahir'] ?? '' ?>">

    <label>Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" value="<?= $editData['tanggal_lahir'] ?? '' ?>">

    <label>Jenis Kelamin</label>
    <select name="jenis_kelamin" required>
      <option value="">-- Pilih Jenis Kelamin --</option>
      <option value="L" <?= (isset($editData['jenis_kelamin']) && $editData['jenis_kelamin']=='L') ? 'selected' : '' ?>>Laki-laki</option>
      <option value="P" <?= (isset($editData['jenis_kelamin']) && $editData['jenis_kelamin']=='P') ? 'selected' : '' ?>>Perempuan</option>
    </select>

    <label>Alamat</label>
    <textarea name="alamat" required><?= $editData['alamat'] ?? '' ?></textarea>

    <label>No. HP</label>
    <input type="text" name="no_hp" value="<?= $editData['no_hp'] ?? '' ?>">

    <input type="submit" value="<?= $editData ? 'Perbarui Data' : 'Simpan' ?>">
  </form>
</section>

<section>
  <h2>Data Anggota</h2>
  <table>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Jabatan</th>
      <th>NIK</th>
      <th>No Anggota</th>
      <th>Jenis Kelamin</th>
      <th>No HP</th>
      <th>Aksi</th>
    </tr>
    <?php 
    $no = 1;
    while ($d = mysqli_fetch_assoc($result)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($d['nama']) ?></td>
      <td><?= htmlspecialchars($d['nama_jabatan'] ?? '-') ?></td>
      <td><?= htmlspecialchars($d['nik']) ?></td>
      <td><?= htmlspecialchars($d['no_anggota']) ?></td>
      <td><?= $d['jenis_kelamin']=='L'?'Laki-laki':'Perempuan' ?></td>
      <td><?= htmlspecialchars($d['no_hp']) ?></td>
      <td>
        <a href="?edit=<?= $d['id_anggota'] ?>">Edit</a> |
        <a href="?hapus=<?= $d['id_anggota'] ?>" onclick="return confirm('Yakin hapus anggota ini?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</section>

</body>
</html>
