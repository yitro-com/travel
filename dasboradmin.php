<?php
session_start();

// jika belum login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// jika bukan admin
if ($_SESSION['user']['role'] !== 'admin') {
    echo "Akses ditolak! Halaman ini hanya untuk admin.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
</head>
<body>

<h1>Selamat datang, Admin <?= $_SESSION['user']['nama']; ?></h1>

<a href="logout.php">Logout</a>

</body>
</html>
