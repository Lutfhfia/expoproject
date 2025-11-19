<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Katalog Expo Penelitian & PKM Polsri</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="icon" type="image/png" href="img/logo.png" />
</head>
<body>

  <!-- ========== NAVBAR ========== -->
  <nav class="navbar">
    <div class="container">
      <div class="logo">
        <img src="img/logo.png" alt="Logo" />
        <span>Expo PKM Polsri</span>
      </div>
      <ul class="menu">
        <li><a href="#">Beranda</a></li>
        <li><a href="#">Acara</a></li>
        <li><a href="#">Daftar Exhibitor</a></li>
        <li><a href="#">Kontak</a></li>
        <li><a href="#">Berita</a></li>
      </ul>
      <a href="tambah.php" class="btn-daftar">+ Tambah Karya</a>
    </div>
  </nav>

  <!-- ========== HERO SECTION ========== -->
  <section class="hero">
    <div class="hero-content">
      <h1>Coming Soon!</h1>
      <h2>Expo Penelitian & PKM Politeknik Negeri Sriwijaya 2026</h2>
      <p>
        Ajang karya inovasi dan penelitian terbaik dari dosen serta mahasiswa Polsri.
      </p>
      <a href="https://wa.me/6285179662536" class="btn-hero" target="_blank">
        Hubungi Kami
      </a>
    </div>

    <div class="hero-image">
      <img src="img/hero.jpg" alt="Expo Image" />
    </div>
  </section>

  <!-- ========== DAFTAR KARYA ========== -->
  <main>
    <h2 style="text-align:center; margin-top:50px;">Daftar Karya Terbaru</h2>
    <div class="grid">
      <?php
      $query = "SELECT * FROM karya ORDER BY id DESC";
      $result = mysqli_query($koneksi, $query);

      while ($data = mysqli_fetch_assoc($result)) {
          echo "
          <div class='card'>
              <img src='uploads/{$data['gambar']}' alt='{$data['judul']}'>
              <h3>{$data['judul']}</h3>
              <p><strong>Ketua Tim:</strong> {$data['ketua_tim']}</p>
              <p><strong>Kategori:</strong> {$data['kategori']}</p>
              <p>{$data['deskripsi']}</p>
          </div>
          ";
      }
      ?>
    </div>
  </main>

  <!-- ========== FOOTER ========== -->
  <footer>
    <p>© 2025 Politeknik Negeri Sriwijaya | Expo PKM & Penelitian</p>
  </footer>

  <!-- ========== WHATSAPP FLOATING BUTTON ========== -->
  <a href="https://wa.me/6285179662536" class="whatsapp-float" target="_blank">
    <img src="img/wa.png" alt="WhatsApp" />
  </a>

</body>
</html>
