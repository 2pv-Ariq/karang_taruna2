<?php
require '../db_connect.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header('Location: ../login.php');
  exit;
}

if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM jabatan WHERE id_jabatan='$id'");
  header('Location: jabatan.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = $_POST['nama'];
  $deskripsi = $_POST['deskripsi'];
  if (isset($_POST['id']) && $_POST['id'] != '') {
    $id = $_POST['id'];
    mysqli_query($conn, "UPDATE jabatan SET nama_jabatan='$nama', deskripsi='$deskripsi' WHERE id_jabatan='$id'");
  } else {
    mysqli_query($conn, "INSERT INTO jabatan VALUES('', '$nama', '$deskripsi')");
  }
  header('Location: jabatan.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Jabatan</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
  <h1>Data Jabatan</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="anggota.php">Anggota</a>
    <a href="jabatan.php">Jabatan</a>
    <a href="kegiatan.php">Kegiatan</a>
    <a href="keuangan.php">Keuangan</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<section>
<h3>Tambah / Edit Jabatan</h3>
<?php
$editData = null;
if (isset($_GET['edit'])) {
  $id = $_GET['edit'];
  $res = mysqli_query($conn, "SELECT * FROM jabatan WHERE id_jabatan='$id'");
  $editData = mysqli_fetch_assoc($res);
}
?>

<form method="POST">
  <input type="hidden" name="id" value="<?= $editData['id_jabatan'] ?? '' ?>">
<label>Nama Jabatan</label>
<input type="text" name="nama" value="<?= $editData['nama_jabatan'] ?? '' ?>" required>
<label>Deskripsi</label>
<textarea name="deskripsi"><?= $editData['deskripsi'] ?? '' ?></textarea>
<input type="submit" value="<?= $editData ? 'Perbarui' : 'Simpan' ?>">

</form>

<h3>Daftar Jabatan</h3>
<table>
<tr><th>Nama Jabatan</th><th>Deskripsi</th><th>Aksi</th></tr>
<?php
$data = mysqli_query($conn, "SELECT * FROM jabatan");
while ($d = mysqli_fetch_assoc($data)) {
  echo "<tr>
    <td>{$d['nama_jabatan']}</td>
    <td>{$d['deskripsi']}</td>
    <td>
      <a class='action' href='?edit={$d['id_jabatan']}'>Edit</a> | 
      <a class='action' href='?hapus={$d['id_jabatan']}'>Hapus</a>
    </td>
  </tr>";
}
?>
</table>

</section>
</body>
</html>
