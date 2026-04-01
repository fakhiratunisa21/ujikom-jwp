<?php include '../koneksi.php'; ?>
<?php include '../template/header.php'; ?>

<div class="w3-card w3-white w3-padding">

<h3>Data Prodi</h3>

<table class="w3-table w3-bordered w3-striped">

<tr class="w3-blue">
<th>ID</th>
<th>Nama Prodi</th>
<th>Jurusan</th>
</tr>

<?php
$data = mysqli_query($conn,"
SELECT prodi.*, jurusan.nama_jurusan 
FROM prodi 
JOIN jurusan ON prodi.id_jurusan = jurusan.id_jurusan
");

while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $d['id_prodi']; ?></td>
<td><?= $d['nama_prodi']; ?></td>
<td><?= $d['nama_jurusan']; ?></td>
</tr>

<?php } ?>

</table>

</div>

<?php include '../template/footer.php'; ?>