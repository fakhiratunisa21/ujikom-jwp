
<!DOCTYPE html>
<html>
<head>
<title>Sistem Akademik</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

</head>

<body>

<!-- HEADER + MENU -->
<div class="w3-top">
  <div class="w3-bar w3-blue w3-large">

    <!-- Hamburger (HP) -->
    <button class="w3-bar-item w3-button w3-hide-large" onclick="toggleMenu()">☰</button>

    <!-- Judul -->
    <span class="w3-bar-item"><b>🎓 Sistem Akademik</b></span>

    <!-- Menu Desktop -->
    <div class="w3-right w3-hide-small">
      <a href="/ujikom-jwp/dashboard.php" class="w3-bar-item w3-button">Dashboard</a>
      <a href="/ujikom-jwp/mahasiswa/index.php" class="w3-bar-item w3-button">Mahasiswa</a>
      <a href="/ujikom-jwp/jurusan/index.php" class="w3-bar-item w3-button">Jurusan</a>
      <a href="/ujikom-jwp/prodi/index.php" class="w3-bar-item w3-button">Prodi</a>
      <a href="/ujikom-jwp/ubah_password.php" class="w3-bar-item w3-button">Ubah Password</a>
      <a href="/ujikom-jwp/logout.php" class="w3-bar-item w3-button">Logout</a>
    </div>

  </div>
</div>

<!-- MENU MOBILE -->
<div id="mobileMenu" class="w3-bar-block w3-blue w3-hide w3-hide-large w3-top" style="margin-top:50px">
  <a href="/ujikom-jwp/dashboard.php" class="w3-bar-item w3-button">Dashboard</a>
  <a href="/ujikom-jwp/mahasiswa/index.php" class="w3-bar-item w3-button">Mahasiswa</a>
  <a href="/ujikom-jwp/jurusan/index.php" class="w3-bar-item w3-button">Jurusan</a>
  <a href="/ujikom-jwp/prodi/index.php" class="w3-bar-item w3-button">Prodi</a>
  <a href="/ujikom-jwp/ubah_password.php" class="w3-bar-item w3-button">Ubah Password</a>
  <a href="/ujikom-jwp/logout.php" class="w3-bar-item w3-button">Logout</a>
</div>

<!-- CONTENT -->
<div class="w3-container" style="margin-top:70px;">