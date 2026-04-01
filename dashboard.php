<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}

// hitung data
$jml_mhs = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM mahasiswa"));
$jml_jur = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM jurusan"));
$jml_pro = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM prodi"));
?>

<?php include 'template/header.php'; ?>

<h3 class="w3-text-blue">Dashboard</h3>
<p>Selamat datang, <b><?= $_SESSION['user']; ?></b> 👋</p>

<div class="w3-row-padding">

  <!-- Mahasiswa -->
  <div class="w3-third">
    <div class="w3-card w3-blue w3-padding w3-center w3-hover-shadow">
      <h1>🎓</h1>
      <h4>Mahasiswa</h4>
      <h2><?= $jml_mhs ?></h2>
      <p>Total Data Mahasiswa</p>
      <a href="mahasiswa/index.php" class="w3-button w3-white">Kelola</a>
    </div>
  </div>

  <!-- Jurusan -->
  <div class="w3-third">
    <div class="w3-card w3-green w3-padding w3-center w3-hover-shadow">
      <h1>🏫</h1>
      <h4>Jurusan</h4>
      <h2><?= $jml_jur ?></h2>
      <p>Total Data Jurusan</p>
      <a href="jurusan/index.php" class="w3-button w3-white">Kelola</a>
    </div>
  </div>

  <!-- Prodi -->
  <div class="w3-third">
    <div class="w3-card w3-orange w3-padding w3-center w3-hover-shadow">
      <h1>📚</h1>
      <h4>Prodi</h4>
      <h2><?= $jml_pro ?></h2>
      <p>Total Data Prodi</p>
      <a href="prodi/index.php" class="w3-button w3-white">Kelola</a>
    </div>
  </div>

</div>

<br>

<!-- Info tambahan -->
<div class="w3-card w3-white w3-padding w3-margin-top">
  <h4>Informasi</h4>
  <p>Selamat datang di sistem akademik. Silakan pilih menu untuk mengelola data mahasiswa, jurusan, dan program studi.</p>
</div>

<?php include 'template/footer.php'; ?>