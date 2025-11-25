<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Ambil semua data dari POST
$nama_depan = $_POST['nama_depan'] ?? '';
$nama_belakang = $_POST['nama_belakang'] ?? '';
$kode_negara = $_POST['kode_negara'] ?? '';
$no_hp = $_POST['no_hp'] ?? '';
$email = $_POST['email'] ?? '';
$dewasa = $_POST['dewasa'] ?? 1;
$anak = $_POST['anak'] ?? 0;
// Data traveler dewasa
$titel_dewasa = $_POST['titel_dewasa'] ?? [];
$nama_depan_traveler_dewasa = $_POST['nama_depan_traveler_dewasa'] ?? [];
$nama_belakang_traveler_dewasa = $_POST['nama_belakang_traveler_dewasa'] ?? [];
$tgl_lahir_dewasa = $_POST['tgl_lahir_dewasa'] ?? [];
$kewarganegaraan_dewasa = $_POST['kewarganegaraan_dewasa'] ?? [];
// Data traveler anak
$titel_anak = $_POST['titel_anak'] ?? [];
$nama_depan_traveler_anak = $_POST['nama_depan_traveler_anak'] ?? [];
$nama_belakang_traveler_anak = $_POST['nama_belakang_traveler_anak'] ?? [];
$tgl_lahir_anak = $_POST['tgl_lahir_anak'] ?? [];
$kewarganegaraan_anak = $_POST['kewarganegaraan_anak'] ?? [];
// Data penerbangan
$asal = $_POST['asal'] ?? '';
$tujuan = $_POST['tujuan'] ?? '';
$maskapai = $_POST['maskapai'] ?? '';
$tgl_pergi = $_POST['tgl_pergi'] ?? '';
$jam_berangkat = $_POST['jam_berangkat'] ?? null;
$jam_tiba = $_POST['jam_tiba'] ?? '';
$kelas = $_POST['kelas'] ?? '';
$jenis_tiket = $_POST['jenis_tiket'] ?? '';
$harga = $_POST['harga'] ?? 0;
$durasi = $_POST['durasi'] ?? '';
$transit = $_POST['transit'] ?? '';
$status = $_POST['status'] ?? 'Pending'; 

// 🕒 Logika otomatis tanggal tiba
if (!empty($tgl_pergi) && !empty($jam_berangkat) && !empty($jam_tiba)) {
    try {
        $waktu_berangkat = new DateTime("$tgl_pergi $jam_berangkat");
        $waktu_tiba = new DateTime("$tgl_pergi $jam_tiba");

        // Jika jam tiba lebih kecil dari jam berangkat, berarti lewat tengah malam
        if ($waktu_tiba <= $waktu_berangkat) {
            $waktu_tiba->modify('+1 day');
        }

        $tgl_tiba_final = $waktu_tiba->format('Y-m-d');
        $jam_tiba_final = $waktu_tiba->format('H:i');
    } catch (Exception $e) {
        // Kalau format waktu salah, pakai default
        $tgl_tiba_final = $tgl_pergi;
        $jam_tiba_final = $jam_tiba;
    }
} else {
    $tgl_tiba_final = $tgl_pergi;
    $jam_tiba_final = $jam_tiba;
}

// Ambil semua data dari POST .... (kode ambil data kamu tetap)

if(isset($_POST['konfirmasi'])) {

    $koneksi = mysqli_connect("localhost", "root", "", "242229_");
    if (!$koneksi) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }

    // Insert tabel pemesanan
    $sql = "INSERT INTO `data_`
(nama_depan, nama_belakang, kode_negara, no_hp, email,
asal, kode_asal, tujuan, kode_tujuan, maskapai,
tgl_pergi, jam_berangkat, tgl_tiba, jam_tiba,
durasi, transit, kelas, jenis_tiket, harga, status)
VALUES (
'$nama_depan', '$nama_belakang', '$kode_negara', '$no_hp', '$email',
'$asal', '{$_POST['kode_asal']}', '$tujuan', '{$_POST['kode_tujuan']}', '$maskapai',
'$tgl_pergi', '$jam_berangkat', '$tgl_tiba_final', '$jam_tiba_final',
'$durasi', '$transit', '$kelas', '$jenis_tiket', '$harga', '$status')";


    mysqli_query($koneksi, $sql);
    $id_pemesan = mysqli_insert_id($koneksi);
// Simpan penumpang dewasa
for ($i = 1; $i <= $dewasa; $i++) {
    mysqli_query($koneksi, "
    INSERT INTO data_penumpang (id_pemesan, tipe_penumpang, titel, nama_depan, nama_belakang, tgl_lahir, kewarganegaraan)
    VALUES (
        '$id_pemesan', 'Dewasa', '{$titel_dewasa[$i]}',
        '{$nama_depan_traveler_dewasa[$i]}', '{$nama_belakang_traveler_dewasa[$i]}',
        '{$tgl_lahir_dewasa[$i]}', '{$kewarganegaraan_dewasa[$i]}'
    )");
}

// Simpan penumpang anak
for ($j = 1; $j <= $anak; $j++) {
    mysqli_query($koneksi, "
    INSERT INTO data_penumpang (id_pemesan, tipe_penumpang, titel, nama_depan, nama_belakang, tgl_lahir, kewarganegaraan)
    VALUES (
        '$id_pemesan', 'Anak', '{$titel_anak[$j]}',
        '{$nama_depan_traveler_anak[$j]}', '{$nama_belakang_traveler_anak[$j]}',
        '{$tgl_lahir_anak[$j]}', '{$kewarganegaraan_anak[$j]}'
    )");
}

header("Location: pembayaran.php?id_pemesan=$id_pemesan");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pemesanan</title>
<link rel="stylesheet" href="../css/konfirmasi.css">
</head>
<body>
<div class="container">
    <h2>Data Pemesanan</h2>

    <h3>Data Pemesan</h3>
    <p>Nama: <?= htmlspecialchars($nama_depan . ' ' . $nama_belakang) ?></p>
    <p>Telepon: <?= htmlspecialchars($kode_negara . ' ' . $no_hp) ?></p>
    <p>Email: <?= htmlspecialchars($email) ?></p>

    <h3>Detail Traveler Dewasa</h3>
    <?php for($i=1; $i<=$dewasa; $i++): ?>
        <p><strong>Dewasa <?= $i ?></strong></p>
        <p>Nama: <?= htmlspecialchars($titel_dewasa[$i] . ' ' . $nama_depan_traveler_dewasa[$i] . ' ' . $nama_belakang_traveler_dewasa[$i]) ?></p>
        <p>Tanggal Lahir: <?= htmlspecialchars($tgl_lahir_dewasa[$i]) ?></p>
        <p>Kewarganegaraan: <?= htmlspecialchars($kewarganegaraan_dewasa[$i]) ?></p>
        <hr>
    <?php endfor; ?>

    <?php if($anak > 0): ?>
        <h3>Detail Traveler Anak</h3>
        <?php for($j=1; $j<=$anak; $j++): ?>
            <p><strong>Anak <?= $j ?></strong></p>
            <p>Nama: <?= htmlspecialchars($titel_anak[$j] . ' ' . $nama_depan_traveler_anak[$j] . ' ' . $nama_belakang_traveler_anak[$j]) ?></p>
            <p>Tanggal Lahir: <?= htmlspecialchars($tgl_lahir_anak[$j]) ?></p>
            <p>Kewarganegaraan: <?= htmlspecialchars($kewarganegaraan_anak[$j]) ?></p>
            <hr>
        <?php endfor; ?>
    <?php endif; ?>

    <h3>Data Penerbangan</h3>
    <p>Asal: <?= htmlspecialchars($asal) ?></p>
    <p>Tujuan: <?= htmlspecialchars($tujuan) ?></p>
    <p>Maskapai: <?= htmlspecialchars($maskapai) ?></p>
    <p>Tanggal Pergi: <?= htmlspecialchars($tgl_pergi) ?></p>
    <p>Tanggal Tiba: <?= htmlspecialchars($tgl_tiba_final) ?></p>
    <p>Jam: <?= htmlspecialchars($jam_berangkat) ?> - <?= htmlspecialchars($jam_tiba_final) ?></p>
    <p>Kelas: <?= htmlspecialchars($kelas) ?></p>
    <p>Jenis Tiket: <?= htmlspecialchars($jenis_tiket) ?></p>
    <p>Harga: Rp <?= number_format($harga,0,',','.') ?></p>

    <div class="button-group">
        <button type="submit" form="form-ya" class="btn-lanjut">Ya, Data Sudah Benar</button>
        <button type="submit" form="form-cek" class="btn-masuk">Cek Lagi</button>
    </div>
<form id="form-ya" action="" method="post">
<input type="hidden" name="konfirmasi" value="1">
        <?php
        // Kirim ulang semua data via hidden input
        foreach($_POST as $key => $value){
            if(is_array($value)){
                foreach($value as $k=>$v){
                    echo '<input type="hidden" name="'.htmlspecialchars($key).'['.htmlspecialchars($k).']" value="'.htmlspecialchars($v).'">';
                }
            }else{
                echo '<input type="hidden" name="'.htmlspecialchars($key).'" value="'.htmlspecialchars($value).'">';
            }
        }
        ?>
        <input type="hidden" name="kode_asal" value="<?= htmlspecialchars($_POST['kode_asal'] ?? '') ?>">
        <input type="hidden" name="kode_tujuan" value="<?= htmlspecialchars($_POST['kode_tujuan'] ?? '') ?>">
    </form>
    <form id="form-cek" action="ceklagi.php" method="post">
<?php
// Kirim semua data kecuali "konfirmasi"
foreach($_POST as $key => $value){

    // ⛔ Abaikan konfirmasi supaya tombol "Cek Lagi" tidak ikut submit sebagai YA
    if ($key === 'konfirmasi') continue;

    if(is_array($value)){
        foreach($value as $k=>$v){
            echo '<input type="hidden" name="'.htmlspecialchars($key).'['.htmlspecialchars($k).']" value="'.htmlspecialchars($v).'">';
        }
    }else{
        echo '<input type="hidden" name="'.htmlspecialchars($key).'" value="'.htmlspecialchars($value).'">';
    }
}
?>
</form>

</div>
</body>
</html>
