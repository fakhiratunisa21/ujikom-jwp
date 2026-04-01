<?php
include '../koneksi.php';
include '../template/header.php';

$prodi = mysqli_query($conn, "SELECT * FROM prodi");

if(isset($_POST['simpan'])){
    mysqli_query($conn, "INSERT INTO mahasiswa VALUES(
        '$_POST[nim]',
        '$_POST[nama]',
        '$_POST[tgl_lahir]',
        '$_POST[alamat]',
        '$_POST[agama]',
        '$_POST[kelamin]',
        '$_POST[no_hp]',
        '$_POST[email]',
        '$_POST[id_prodi]'
    )");

    header("Location: index.php");
}
?>

<h3>Tambah Mahasiswa</h3>

<form method="POST">

<input name="nim" placeholder="NIM" class="w3-input w3-border"><br>
<input name="nama" placeholder="Nama" class="w3-input w3-border"><br>
<input type="date" name="tgl_lahir" class="w3-input w3-border"><br>
<textarea name="alamat" class="w3-input w3-border" placeholder="Alamat"></textarea><br>

<select name="agama" class="w3-input w3-border">
<option>Islam</option>
<option>Kristen</option>
<option>Hindu</option>
<option>Budha</option>
</select><br>

<select name="kelamin" class="w3-input w3-border">
<option>Laki-laki</option>
<option>Perempuan</option>
</select><br>

<input name="no_hp" placeholder="No HP" class="w3-input w3-border"><br>
<input name="email" placeholder="Email" class="w3-input w3-border"><br>

<select name="id_prodi" class="w3-input w3-border">
<?php while($p=mysqli_fetch_assoc($prodi)){ ?>
<option value="<?= $p['id_prodi'] ?>"><?= $p['nama_prodi'] ?></option>
<?php } ?>
</select><br>

<button class="w3-button w3-blue" name="simpan">Simpan</button>
<button onclick="history.back()" class="w3-button w3-gray w3-margin-bottom">
    ← Kembali
</button>
</form>

<?php include '../template/footer.php'; ?>