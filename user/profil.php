<?php
require '../db_connect.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'anggota') {
  header('Location: ../login.php');
  exit;
}

$username = $_SESSION['username'];
$qUser = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($qUser);
$id_user = $user['id'];


$qAnggota = mysqli_query($conn, "SELECT * FROM anggota WHERE id_user='$id_user'");
$profil = mysqli_fetch_assoc($qAnggota);


if (!$profil) {
  mysqli_query($conn, "INSERT INTO anggota (id_user, nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_hp, id_jabatan)
                       VALUES ('$id_user', '$username', '{$user['nama']}', '', '', 'L', '', '', NULL)");
  $profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM anggota WHERE id_user='$id_user'"));
}


$mode = isset($_GET['mode']) ? $_GET['mode'] : 'view';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = $_POST['nama'];
  $tempat = $_POST['tempat'];
  $tgl = $_POST['tgl'];
  $jk = $_POST['jk'];
  $alamat = $_POST['alamat'];
  $nohp = $_POST['nohp'];

  $update = "UPDATE anggota SET 
               nama='$nama', tempat_lahir='$tempat', tanggal_lahir='$tgl', 
               jenis_kelamin='$jk', alamat='$alamat', no_hp='$nohp'
             WHERE id_user='$id_user'";
  mysqli_query($conn, $update);
  $profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM anggota WHERE id_user='$id_user'"));
  $msg = "Profil berhasil diperbarui!";
  $mode = 'view';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Saya</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
  <h1>Profil Saya</h1>
  <nav>
    <a href="../index.php">Beranda</a>
    <a href="profil.php" class="active">Profil</a>
    <a href="kegiatan.php">Kegiatan</a>
    <!-- <a href="iuran.php">Iuran</a> -->
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<section>
<?php if ($mode === 'edit'): ?>
  <h2>Edit Profil</h2>
  <form method="POST" class="form-container">
    <label>NIK / Nomor Anggota</label>
    <input type="text" value="<?= $profil['nik'] ?>" readonly>

    <label>Nama Lengkap</label>
    <input type="text" name="nama" value="<?= $profil['nama'] ?>" required>

    <label>Tempat Lahir</label>
    <input type="text" name="tempat" value="<?= $profil['tempat_lahir'] ?>">

    <label>Tanggal Lahir</label>
    <input type="date" name="tgl" value="<?= $profil['tanggal_lahir'] ?>">

    <label>Jenis Kelamin</label>
    <select name="jk">
      <option value="L" <?= ($profil['jenis_kelamin']=='L')?'selected':'' ?>>Laki-laki</option>
      <option value="P" <?= ($profil['jenis_kelamin']=='P')?'selected':'' ?>>Perempuan</option>
    </select>

    <label>Alamat</label>
    <textarea name="alamat"><?= $profil['alamat'] ?></textarea>

    <label>No HP</label>
    <input type="text" name="nohp" value="<?= $profil['no_hp'] ?>">

    <input type="submit" value="Simpan Perubahan">
    <a class="btn" href="profil.php">Batal</a>
  </form>

<?php else: ?>
  <h2>Profil Lengkap Saya</h2>
  <?php if (isset($msg)) echo "<p style='color:green;font-weight:bold;'>$msg</p>"; ?>
  <div class="profil-view">
    <p><span class="label">NIK / Nomor Anggota:</span> <?= $profil['nik'] ?></p>
    <p><span class="label">Nama Lengkap:</span> <?= $profil['nama'] ?></p>
    <p><span class="label">Tempat, Tanggal Lahir:</span> <?= $profil['tempat_lahir'] ?>, <?= $profil['tanggal_lahir'] ?></p>
    <p><span class="label">Jenis Kelamin:</span> <?= ($profil['jenis_kelamin']=='L') ? 'Laki-laki' : 'Perempuan' ?></p>
    <p><span class="label">Alamat:</span> <?= $profil['alamat'] ?></p>
    <p><span class="label">No HP:</span> <?= $profil['no_hp'] ?></p>
  </div>
  <a class="btn" href="profil.php?mode=edit">Edit Profil</a>
<?php endif; ?>
</section>

</body>
</html>
