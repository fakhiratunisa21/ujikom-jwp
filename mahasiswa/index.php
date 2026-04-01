<?php
include '../koneksi.php';
include '../template/header.php';

$data = mysqli_query($conn, "
SELECT m.*, p.nama_prodi 
FROM mahasiswa m
JOIN prodi p ON m.id_prodi = p.id_prodi
");
?>

<h3>Data Mahasiswa</h3>

<a href="tambah.php" class="w3-button w3-blue">+ Tambah</a>

<table class="w3-table w3-bordered w3-striped w3-margin-top">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Tgl Lahir</th>
        <th>Alamat</th>
        <th>Agama</th>
        <th>Kelamin</th>
        <th>No HP</th>
        <th>Email</th>
        <th>Prodi</th>
        <th>Aksi</th>
    </tr>

<?php while($d = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $d['nim'] ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['tgl_lahir'] ?></td>
    <td><?= $d['alamat'] ?></td>
    <td><?= $d['agama'] ?></td>
    <td><?= $d['kelamin'] ?></td>
    <td><?= $d['no_hp'] ?></td>
    <td><?= $d['email'] ?></td>
    <td><?= $d['nama_prodi'] ?></td>
    <td>
        <a href="edit.php?nim=<?= $d['nim'] ?>" class="w3-button w3-green">Edit</a>
        <a href="hapus.php?nim=<?= $d['nim'] ?>" class="w3-button w3-red">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

<?php include '../template/footer.php'; ?>