<?php
session_start();
include 'koneksi.php';

$user = $_POST['userid'];
$pass = $_POST['password'];

$query = mysqli_query($conn,"SELECT * FROM user WHERE userid='$user'");
$data  = mysqli_fetch_assoc($query);

if($data){

    // TANPA HASH
    if($pass == $data['password']){

        $_SESSION['login'] = true;
        $_SESSION['userid'] = $data['userid'];
        $_SESSION['user'] = $data['nama'];

        header("Location: dashboard.php");
        exit;

    } else {
        echo "Password salah!";
    }

} else {
    echo "User tidak ditemukan!";
}
?>