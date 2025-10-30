<?php
require 'db_connect.php';
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Karang Taruna Ariqq</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="icon" href="">
</head>
<body>
  <header>
    <h1>Karang Taruna Ariqq</h1>
    <nav>
      <a href="index.php">Beranda</a>
      <?php if (isset($_SESSION['role'])): ?>
        <?php if ($_SESSION['role'] == 'admin'): ?>
          <a href="admin/dashboard.php">Dashboard Admin</a>
        <?php elseif ($_SESSION['role'] == 'anggota'): ?>
          <a href="user/profil.php">Dashboard Anggota</a>
        <?php endif; ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </nav>
  </header>


  <section class="hero">
    <h2>Selamat Datang di Website Karang Taruna Ariqq</h2>
    <p>Bersatu, Berkarya, dan Berkontribusi untuk Kemajuan Masyarakat.</p>
  </section>


  <section>
    <h2>Tentang Karang Taruna</h2>
    <p>
      <b>Karang Taruna</b> adalah organisasi sosial kepemudaan yang tumbuh dan berkembang di tingkat desa atau kelurahan, 
      sebagai wadah generasi muda untuk mengembangkan potensi diri, semangat kebersamaan, dan kepedulian sosial terhadap masyarakat.
    </p>
    <p>
      Berdiri sejak tahun 1945, Karang Taruna ariqq ini aktif dalam berbagai kegiatan seperti kerja bakti, 
      pelatihan kewirausahaan, bakti sosial, olahraga, dan event kepemudaan, Turnamen Rutin Efootball untuk warga yg suka main bola di console. Tujuannya adalah membentuk 
      generasi muda yang tangguh, kreatif, dan berjiwa sosial tinggi.
    </p>
  </section>


  <section>
    <h2>Daftar Kegiatan Terbaru</h2>
    <div class="kegiatan-grid">
     <?php
$kegiatan = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal DESC LIMIT 5");
while ($d = mysqli_fetch_assoc($kegiatan)):
?>
  <div class="kegiatan-item">
    <h3><?= htmlspecialchars($d['nama_kegiatan']) ?></h3>
    <p><strong>Tanggal:</strong> <?= htmlspecialchars($d['tanggal']) ?></p>
    <p><strong>Lokasi:</strong> <?= htmlspecialchars($d['lokasi']) ?></p>
    <p><?= nl2br(htmlspecialchars($d['keterangan'])) ?></p>
  </div>
<?php endwhile; ?>

    </div>
  </section>


  <section>
    <h2>Kontak Kami</h2>
    <div class="kontak-box">
      <p><b>Alamat:</b> Perum Griya Adiguna Jl. Kelengkeng No 4 Rt 14 Rw 19 KAB SEMARANG Ungaran Timur</p>
      <p><b>Email:</b> karangtaruna.ariqq@gmail.com</p>
      <p><b>No. Telepon:</b> 0812-3456-7890</p>
      <p><b>Instagram:</b> <a href="https://instagram.com/mshafaariq" target="_blank">@mshafaariq</a></p>
      <p><b>Facebook:</b> <a href="https://facebook.com/karangtaruna.ariqq" target="_blank">Karang Taruna Ariqq</a></p>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Karang Taruna Ariqq. Di buat Oleh M Shafa Ariq Yasaputra.</p>
  </footer>
</body>
</html>