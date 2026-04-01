<?php
include 'koneksi.php';

$userid = "admin";
$nama   = "Administrator";
$password = "123456";

// hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// simpan ke database
mysqli_query($conn, "INSERT INTO user (userid, nama, password) 
VALUES ('$userid', '$nama', '$hash')");

echo "User berhasil ditambahkan!";
?>