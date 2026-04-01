<?php
session_start();
include "koneksi.php";

$error = "";

if (isset($_POST['login'])) {

    $userid = $_POST['userid'];
    $pass   = $_POST['password'];

    // ambil data user
    $query = mysqli_query($conn, "SELECT * FROM user WHERE userid='$userid'");
    $data  = mysqli_fetch_assoc($query);

    // cek login (tanpa hash biar gampang)
    if ($data && $pass == $data['password']) {
        $_SESSION['user'] = $data['nama'];
        $_SESSION['userid'] = $data['userid'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Login gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #00c6ff, #0072ff);
        }
        .login-box {
            max-width: 400px;
            margin: 100px auto;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card login-box shadow">
        <div class="card-body">

            <h3 class="text-center mb-4">Login</h3>

            <?php if ($error != "") { ?>
                <div class="alert alert-danger text-center">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label>User ID</label>
                    <input type="text" name="userid" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" name="login" class="btn btn-primary w-100">
                    Login
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>