<?php

$host = "localhost"; 
$user = "root";       // jika di hosting biasanya bukan root
$pass = "";           // hosting biasanya isi
$db   = "242229_";     // nama database kamu

$conn = new mysqli($host, $user, $pass, $db);

// Jika koneksi gagal
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}
?>
