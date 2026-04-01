<?php
include '../koneksi.php';

if(!isset($_GET['id'])){
    die("ID tidak ada!");
}

$id = $_GET['id'];

$hapus = mysqli_query($conn,"DELETE FROM jurusan WHERE id_jurusan='$id'");

if($hapus){
    header("Location: index.php");
} else {
    echo "Gagal hapus: ".mysqli_error($conn);
}
?>