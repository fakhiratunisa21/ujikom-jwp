<?php
include 'koneksi.php';

$userid = "admin";
$nama   = "Administrator";
$password = password_hash("123456", PASSWORD_DEFAULT);

// hapus dulu kalau ada
mysqli_query($conn,"DELETE FROM user WHERE userid='$userid'");

// insert baru
mysqli_query($conn,"INSERT INTO user (userid, nama, password) 
VALUES ('$userid','$nama','$password')");

echo "User berhasil dibuat!";
?>