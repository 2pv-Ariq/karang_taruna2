<?php
require '../db_connect.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header('Location: ../login.php');
  exit;
}

// Hapus data keuangan
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM keuangan WHERE id_keuangan='$id'");
  header('Location: keuangan.php');
  exit;
}

// Ambil data untuk edit
$editData = null;
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $res = mysqli_query($conn, "SELECT * FROM keuangan WHERE id_keuangan='$id'");
  $editData = mysqli_fetch_assoc($res);
}

// Tambah / update data keuangan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'] ?? '';
  $tanggal = $_POST['tanggal'];
  $jenis = $_POST['jenis'];
  $jumlah = abs((int)$_POST['jumlah']);
  $keterangan = $_POST['keterangan'];

  if ($id) {
    $sql = "UPDATE keuangan SET tanggal='$tanggal', jenis='$jenis', jumlah='$jumlah', keterangan='$keterangan' WHERE id_keuangan='$id'";
  } else {
    $sql = "INSERT INTO keuangan (tanggal, jenis, jumlah, keterangan)
            VALUES ('$tanggal', '$jenis', '$jumlah', '$keterangan')";
  }

  if (!mysqli_query($conn, $sql)) {
    die('Query gagal: ' . mysqli_error($conn));
  }
  header('Location: keuangan.php');
  exit;
}

// Ambil semua data keuangan
$data = mysqli_query($conn, "SELECT * FROM keuangan ORDER BY tanggal DESC");

// Hitung total saldo
$total = 0;
$saldo = 0;
$res = mysqli_query($conn, "SELECT * FROM keuangan");
while ($r = mysqli_fetch_assoc($res)) {
  if ($r['jenis'] === 'pemasukan') $saldo += $r['jumlah'];
  else $saldo -= $r['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Keuangan</title>
<link rel="stylesheet" href="../css/style.css">
<style>
.tombol-iuran {
  display: inline-block;
  padding: 10px 15px;
  background: #007bff;
  color: white;
  border-radius: 8px;
  text-decoration: none;
  font-weight: bold;
  margin-bottom: 20px;
}
.tombol-iuran:hover {
  background: #0056b3;
}
</style>
</head>
<body>

<header>
  <h1>Kelola Keuangan</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="anggota.php">Anggota</a>
    <a href="jabatan.php">Jabatan</a>
    <a href="kegiatan.php">Kegiatan</a>
    <a href="keuangan.php" class="active">Keuangan</a>
    <a href="iuran_anggota.php">Iuran Anggota</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<section>
  <h2>Tambah Data Keuangan</h2>
  <!-- Tombol langsung menuju halaman iuran -->
  <a href="iuran_anggota.php" class="tombol-iuran">➕ Tambah Iuran Anggota</a>

  <form method="POST" class="form-container">
    <input type="hidden" name="id" value="<?= $editData['id_keuangan'] ?? '' ?>">

    <label>Tanggal</label>
    <input type="date" name="tanggal" value="<?= $editData['tanggal'] ?? '' ?>" required>

    <label>Jenis Transaksi</label>
    <select name="jenis" required>
      <option value="pemasukan" <?= (isset($editData['jenis']) && $editData['jenis']=='pemasukan')?'selected':''; ?>>Pemasukan</option>
      <option value="pengeluaran" <?= (isset($editData['jenis']) && $editData['jenis']=='pengeluaran')?'selected':''; ?>>Pengeluaran</option>
    </select>

    <label>Jumlah (Rp)</label>
    <input type="number" name="jumlah" value="<?= $editData['jumlah'] ?? '' ?>" required>

    <label>Keterangan</label>
    <input type="text" name="keterangan" value="<?= $editData['keterangan'] ?? '' ?>" required>

    <input type="submit" value="<?= $editData ? 'Perbarui' : 'Simpan' ?>">
  </form>
</section>

<section>
  <h2>Laporan Data Keuangan</h2>
  <table>
    <tr>
      <th>No</th>
      <th>Tanggal</th>
      <th>Jenis</th>
      <th>Jumlah</th>
      <th>Keterangan</th>
      <th>Aksi</th>
    </tr>
    <?php 
    $no = 1;
    while ($d = mysqli_fetch_assoc($data)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($d['tanggal']) ?></td>
      <td><?= htmlspecialchars($d['jenis']) ?></td>
      <td>Rp <?= number_format($d['jumlah'], 0, ',', '.') ?></td>
      <td><?= htmlspecialchars($d['keterangan']) ?></td>
      <td>
        <a href="?edit=<?= $d['id_keuangan'] ?>">Edit</a> |
        <a href="?hapus=<?= $d['id_keuangan'] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>

  <p style="margin-top:15px;font-weight:bold;">
    Saldo Kas Sekarang: <span style="color:#007bff;">Rp <?= number_format($saldo, 0, ',', '.') ?></span>
  </p>
</section>

</body>
</html>
