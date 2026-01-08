<?php
session_start();
include "config/koneksi.php";

/* ================= PROTEKSI LOGIN ================= */
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

/* ================= VALIDASI ID ================= */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  echo "<script>
    alert('Data tidak valid');
    window.location='index.php';
  </script>";
  exit;
}

$id = intval($_GET['id']);

/* ================= AMBIL DATA KONTEN ================= */
$query = mysqli_query($koneksi, "
  SELECT * FROM konten 
  WHERE id_konten = $id
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
  echo "<script>
    alert('Data tidak ditemukan');
    window.location='index.php';
  </script>";
  exit;
}

/* ================= AMBIL GALERI ================= */
$galeri = mysqli_query($koneksi, "
  SELECT * FROM galeri 
  WHERE id_konten = $id
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($data['judul']); ?> | Explore Paradise</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f0f8ff;
      color: #000;
    }

    header {
      background-color: #01579b;
      color: white;
      padding: 15px 20px;
      text-align: center;
    }

    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .main-image {
      width: 100%;
      max-height: 450px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,.15);
    }

    h2 {
      color: #01579b;
      margin-bottom: 10px;
    }

    p {
      line-height: 1.7;
      text-align: justify;
    }

    .gallery {
      margin-top: 30px;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 15px;
    }

    .gallery img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,.2);
      transition: transform .3s;
    }

    .gallery img:hover {
      transform: scale(1.05);
    }

    .btn-back {
      display: inline-block;
      margin-top: 30px;
      padding: 10px 16px;
      background-color: #0288d1;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      transition: background-color .3s;
    }

    .btn-back:hover {
      background-color: #0277bd;
    }
  </style>
</head>

<body>

<header>
  <h1><?= htmlspecialchars($data['judul']); ?></h1>
</header>

<div class="container">

  <!-- GAMBAR UTAMA -->
  <img 
    src="asset/<?= htmlspecialchars($data['gambar']); ?>" 
    alt="<?= htmlspecialchars($data['judul']); ?>" 
    class="main-image"
  >

  <!-- DESKRIPSI -->
  <p><?= nl2br(htmlspecialchars($data['deskripsi'])); ?></p>

  <!-- GALERI -->
  <?php if (mysqli_num_rows($galeri) > 0): ?>
    <h2>Galeri</h2>
    <div class="gallery">
      <?php while ($g = mysqli_fetch_assoc($galeri)): ?>
        <img 
          src="asset/<?= htmlspecialchars($g['gambar']); ?>" 
          alt="Galeri <?= htmlspecialchars($data['judul']); ?>"
        >
      <?php endwhile; ?>
    </div>
  <?php endif; ?>

  <a href="index.php" class="btn-back">← Kembali</a>
</div>

</body>
</html>
