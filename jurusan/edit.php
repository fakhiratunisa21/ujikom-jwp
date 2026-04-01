<?php
include '../koneksi.php';

if(!isset($_GET['id'])){
    die("ID tidak ada!");
}

$id = $_GET['id'];

// ambil data
$query = mysqli_query($conn,"SELECT * FROM jurusan WHERE id_jurusan='$id'");

if(!$query){
    die("Query error: ".mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);
?>

<form method="POST">
    <input type="text" name="nama_jurusan" value="<?= $data['nama_jurusan'] ?>">
    <button type="submit" name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    $nama = $_POST['nama_jurusan'];

    $update = mysqli_query($conn,"UPDATE jurusan SET nama_jurusan='$nama' WHERE id_jurusan='$id'");

    if($update){
        echo "Berhasil diupdate!";
        header("Location: index.php");
    } else {
        echo "Gagal update: ".mysqli_error($conn);
    }
}
?>