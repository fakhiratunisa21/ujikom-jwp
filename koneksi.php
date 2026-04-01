<?php
$host = "sql200.infinityfree.com";
$user = "if0_41540168";
$pass = "Parkjimin1313";
$db   = "if0_41540168_Parkjimin1313";

$conn = mysqli_connect($host, $user, $pass, "db_mahasiswa_jwp");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>