<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Karya Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Tambah Karya Penelitian / PKM</h1>
    <a href="index.php" class="btn">← Kembali</a>
</header>

<main>
    <form method="POST" enctype="multipart/form-data" class="form-container">
        <label>Judul Karya:</label>
        <input type="text" name="judul" required>

        <label>Ketua Tim:</label>
        <input type="text" name="ketua_tim" required>

        <label>Kategori:</label>
        <select name="kategori" required>
            <option value="Penelitian">Penelitian</option>
            <option value="PKM">PKM</option>
            <option value="Inovasi Produk">Inovasi Produk</option>
        </select>

        <label>Deskripsi:</label>
        <textarea name="deskripsi" rows="4" required></textarea>

        <label>Gambar:</label>
        <input type="file" name="gambar" accept="image/*" required>

        <button type="submit" name="simpan" class="btn">Simpan</button>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $judul = $_POST['judul'];
        $ketua = $_POST['ketua_tim'];
        $kategori = $_POST['kategori'];
        $deskripsi = $_POST['deskripsi'];

        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $folder = "uploads/";

        move_uploaded_file($tmp, $folder . $gambar);

        $sql = "INSERT INTO karya (judul, ketua_tim, kategori, deskripsi, gambar)
                VALUES ('$judul', '$ketua', '$kategori', '$deskripsi', '$gambar')";

        if (mysqli_query($koneksi, $sql)) {
            echo "<p class='success'>✅ Data berhasil disimpan!</p>";
        } else {
            echo "<p class='error'>❌ Gagal menyimpan data: " . mysqli_error($koneksi) . "</p>";
        }
    }
    ?>
</main>

</body>
</html>
