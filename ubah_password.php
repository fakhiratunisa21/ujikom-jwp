<?php
session_start();
include 'koneksi.php';

// CEK LOGIN
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}

$userid = $_SESSION['userid'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ubah Password</title>
</head>
<body>

<h2>Ubah Password</h2>

<form method="POST">
    <input type="password" name="pass_lama" placeholder="Password Lama" required><br><br>
    <input type="password" name="pass_baru" placeholder="Password Baru" required><br><br>
    <input type="password" name="konfirmasi" placeholder="Konfirmasi Password Baru" required><br><br>

    <button type="submit" name="ubah">Ubah Password</button>
</form>

<br>

<?php
if(isset($_POST['ubah'])){

    $lama = $_POST['pass_lama'];
    $baru = $_POST['pass_baru'];
    $konf = $_POST['konfirmasi'];

    // ambil data user
    $query = mysqli_query($conn,"SELECT * FROM user WHERE userid='$userid'");
    $data  = mysqli_fetch_assoc($query);

    // VALIDASI PASSWORD LAMA
    if($lama != $data['password']){
        echo "❌ Password lama salah!";
    }

    // VALIDASI KONFIRMASI
    else if($baru != $konf){
        echo "❌ Konfirmasi password tidak cocok!";
    }

    else{
        // update password
        $update = mysqli_query($conn,"UPDATE user SET password='$baru' WHERE userid='$userid'");

        if($update){
            echo "✅ Password berhasil diubah!";
        } else {
            echo "❌ Gagal update!";
        }
    }
}
?>

<br><br>
<a href="dashboard.php">⬅ Kembali ke Dashboard</a>

</body>
</html>
