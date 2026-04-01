<?php include '../koneksi.php'; ?>
<?php include '../template/header.php'; ?>

<div class="w3-card w3-white w3-padding">

<h3>Data Jurusan</h3>

<table class="w3-table w3-bordered w3-striped">

<tr class="w3-blue">
<th>ID</th>
<th>Nama Jurusan</th>
</tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM jurusan");
while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $d['id_jurusan']; ?></td>
<td><?= $d['nama_jurusan']; ?></td>
</tr>

<?php } ?>

</table>

</div>

<?php include '../template/footer.php'; ?>