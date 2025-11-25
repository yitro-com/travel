<?php
$koneksi = mysqli_connect("localhost", "root", "", "242229_");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Ambil data dari form
$asal       = $_POST['asal'];
$tujuan     = $_POST['tujuan'];
$tgl_pergi  = $_POST['tgl_pergi'];
$tgl_pulang = $_POST['tgl_pulang'];
$dewasa     = (int)$_POST['dewasa'];
$anak       = (int)$_POST['anak'];
$kelas      = $_POST['kelas'];

// Jika tgl_pulang kosong → set NULL
if ($tgl_pulang == "") {
    $tgl_pulang = "NULL";
} else {
    $tgl_pulang = "'$tgl_pulang'";
}
// Validasi
if (empty($asal) || empty($tujuan) || empty($tgl_pergi) || empty($kelas)) {
    echo "<script>alert('Semua data wajib diisi kecuali tanggal pulang.'); window.history.back();</script>";
    exit;
}

if ($dewasa <= 0 && $anak <= 0) {
    echo "<script>alert('Minimal 1 penumpang required'); window.history.back();</script>";
    exit;
}

// Simpan ke database
$query = "INSERT INTO home (asal, tujuan, tgl_pergi, tgl_pulang, dewasa, anak, kelas)
        VALUES ('$asal', '$tujuan', '$tgl_pergi', $tgl_pulang, '$dewasa', '$anak', '$kelas')";

if (mysqli_query($koneksi, $query)) {
    echo "<script>
            alert('Data berhasil disimpan!');
            window.location.href='tiket.php';
        </script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
