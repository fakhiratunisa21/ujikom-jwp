<?php include '../koneksi.php'; ?>
<?php include '../template/header.php'; ?>

<div class="w3-card w3-white w3-padding">

<h3>Tambah Jurusan</h3>

<form method="POST">

<input class="w3-input w3-border w3-margin-bottom" name="nama_jurusan" placeholder="Nama Jurusan">

<button class="w3-button w3-blue" name="simpan">Simpan</button>

</form>

</div>

<?php
if(isset($_POST['simpan'])){
mysqli_query($conn,"INSERT INTO jurusan (nama_jurusan) VALUES ('$_POST[nama_jurusan]')");
header("location:index.php");
}
?>

<?php include '../template/footer.php'; ?>