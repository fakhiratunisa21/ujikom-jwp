<?php
include '../koneksi.php';
include '../template/header.php';

$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM mahasiswa WHERE nim='$_GET[nim]'"));
$prodi = mysqli_query($conn,"SELECT * FROM prodi");

if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE mahasiswa SET
    nama='$_POST[nama]',
    tgl_lahir='$_POST[tgl_lahir]',
    alamat='$_POST[alamat]',
    agama='$_POST[agama]',
    kelamin='$_POST[kelamin]',
    no_hp='$_POST[no_hp]',
    email='$_POST[email]',
    id_prodi='$_POST[id_prodi]'
    WHERE nim='$_GET[nim]'");

    header("Location: index.php");
}
?>

<h3>Edit Mahasiswa</h3>

<form method="POST">

<input value="<?= $data['nim'] ?>" disabled class="w3-input w3-border"><br>
<input name="nama" value="<?= $data['nama'] ?>" class="w3-input w3-border"><br>

<input type="date" name="tgl_lahir" value="<?= $data['tgl_lahir'] ?>" class="w3-input w3-border"><br>

<textarea name="alamat" class="w3-input w3-border"><?= $data['alamat'] ?></textarea><br>

<input name="agama" value="<?= $data['agama'] ?>" class="w3-input w3-border"><br>
<input name="kelamin" value="<?= $data['kelamin'] ?>" class="w3-input w3-border"><br>

<input name="no_hp" value="<?= $data['no_hp'] ?>" class="w3-input w3-border"><br>
<input name="email" value="<?= $data['email'] ?>" class="w3-input w3-border"><br>

<select name="id_prodi" class="w3-input w3-border">
<?php while($p=mysqli_fetch_assoc($prodi)){ ?>
<option value="<?= $p['id_prodi'] ?>" <?= $p['id_prodi']==$data['id_prodi']?'selected':'' ?>>
<?= $p['nama_prodi'] ?>
</option>
<?php } ?>
</select><br>

<button name="update" class="w3-button w3-green">Update</button>

</form>

<?php include '../template/footer.php'; ?>