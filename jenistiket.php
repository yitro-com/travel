<?php
// Ambil data dari form sebelumnya (tiket.php)
$asal        = $_POST['asal'] ?? '';
$tujuan      = $_POST['tujuan'] ?? '';
$tgl_pergi   = $_POST['tgl_pergi'] ?? '';
$tgl_pulang = $_POST['tgl_pulang'] ?? null;
if ($tgl_pulang === "" || $tgl_pulang == "0000-00-00") {
    $tgl_pulang = null;
}
$dewasa      = $_POST['dewasa'] ?? 1;
$anak        = $_POST['anak'] ?? 0;
$kelas       = $_POST['kelas'] ?? 'Economy';
$harga_dasar = $_POST['harga_total'] ?? 0; // harga tiket dari tiket.php

// Tambahan data maskapai & jadwal
$maskapai    = $_POST['maskapai'] ?? 'Lion Air';
$kode_asal   = $_POST['kode_asal'] ?? 'MKQ';
$kode_tujuan = $_POST['kode_tujuan'] ?? 'CGK';
$jam_berangkat = $_POST['jam_berangkat'] ?? '07:40';
$jam_tiba      = $_POST['jam_tiba'] ?? '14:45';
$durasi        = $_POST['durasi'] ?? '9j 5m';
$transit       = $_POST['transit'] ?? '1 stop';
// 🟢 Logika otomatis: jika jam tiba < jam berangkat, berarti lewat tengah malam
if (!empty($tgl_pergi) && !empty($jam_berangkat) && !empty($jam_tiba)) {
    $waktu_berangkat = new DateTime("$tgl_pergi $jam_berangkat");
    $waktu_tiba = new DateTime("$tgl_pergi $jam_tiba");

    // Jika jam tiba lebih kecil dari jam berangkat → tambah 1 hari (lewat tengah malam)
    if ($waktu_tiba < $waktu_berangkat) {
        $waktu_tiba->modify('+1 day');
    }

    // Simpan hasil tanggal & jam tiba yang benar
    $tgl_tiba_final = $waktu_tiba->format('Y-m-d');
    $jam_tiba_final = $waktu_tiba->format('H:i');

    // Hitung durasi penerbangan otomatis
    $interval = $waktu_berangkat->diff($waktu_tiba);
    $durasi = $interval->h . 'j ' . $interval->i . 'm';
} else {
    // Jika data tidak lengkap, pakai default
    $tgl_tiba_final = $tgl_pergi;
    $jam_tiba_final = $jam_tiba;
    $durasi = 'Tidak diketahui';
}


// Validasi agar halaman ini tidak bisa diakses langsung tanpa isi form
if (empty($asal) || empty($tujuan) || empty($tgl_pergi) || $harga_dasar == 0) {
    echo "<script>alert('Silakan pilih tiket terlebih dahulu.'); window.location='index.php';</script>";
    exit;
}
// 🔹 Daftar logo maskapai (sesuai tiket.php)
$logo_maskapai = [
    "Garuda Indonesia"     => "../gambar/logotiket/IMG_5039.PNG",
    "Lion Air"             => "../gambar/logotiket/IMG_5040.PNG",
    "Batik Air"            => "../gambar/logotiket/IMG_5038.PNG",
    "Korean Air"           => "../gambar/logotiket/IMG_5042.PNG",
    "Citilink"             => "../gambar/logotiket/IMG_5041.PNG",
    "Singapore Airlines"   => "../gambar/logotiket/IMG_5060.PNG",
    "Jeju Air"             => "../gambar/logotiket/IMG_5043.PNG",
    "Japan Airlines"       => "../gambar/logotiket/IMG_5061.PNG",
    "Nippon Airways"       => "../gambar/logotiket/IMG_5059.PNG",
    "AirAsia"              => "../gambar/logotiket/AirAsia_New_Logo.svg.png",
    "Asiana Airlines"      => "../gambar/logotiket/IMG_5058.PNG"
];

// 🔹 Ambil logo maskapai sesuai yang dipilih user
$logo = $logo_maskapai[$maskapai] ?? "img/default.png";

// Hitung variasi harga berdasarkan tipe tiket
$harga_economy         = $harga_dasar;                 // dasar
$harga_economy_aman     = $harga_dasar * 1.09;         // +9%
$harga_economy_bagasi   = $harga_dasar * 1.12;         // +12%
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pilih Jenis Tiket</title>
<link rel="stylesheet" href="../css/jenistiket.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="container">
    <h2>Pilih Jenis Tiket</h2>

        <div class="flight-info">
    <!-- 🔹 Rute Pergi -->
    <div class="rute-pergi">
        <strong>Rute Pergi:</strong> <?= htmlspecialchars($asal) ?> ➜ <?= htmlspecialchars($tujuan) ?><br>
        <strong>Tanggal Penerbangan:</strong>
        <?php
            // kalau tanggal tiba beda dari tanggal pergi, tampilkan rentang hari
            if ($tgl_tiba_final !== $tgl_pergi) {
                echo date("D, d M Y", strtotime($tgl_pergi)) . " - " . date("D, d M Y", strtotime($tgl_tiba_final));
            } else {
                echo date("D, d M Y", strtotime($tgl_pergi));
            }
        ?>
    </div>

    <!-- 🔹 Rute Pulang (kalau user isi tgl_pulang) -->
<?php if ($tgl_pulang !== null && $tgl_pulang !== "" && $tgl_pulang !== "0000-00-00") : ?>
        <div class="rute-pulang" style="margin-top:10px;">
            <strong>Rute Pulang:</strong> <?= htmlspecialchars($tujuan) ?> ➜ <?= htmlspecialchars($asal) ?><br>
            <strong>Tanggal Penerbangan:</strong> <?= date("D, d M Y", strtotime($tgl_pulang)) ?>
        </div>
    <?php endif; ?>

        <!-- Informasi Penerbangan -->
        <div class="flight-header">
            <div class="maskapai">
                <img src="<?= htmlspecialchars($logo) ?>" alt="<?= htmlspecialchars($maskapai) ?>" class="maskapai-logo">
                <div>
                    <strong><?= htmlspecialchars($maskapai) ?></strong><br>
                    <small><?= htmlspecialchars($kelas) ?></small>
                </div>
            </div>

    <div class="jadwal">
    <!-- Kolom keberangkatan -->
    <div class="kolom">
        <div class="jam"><?= $jam_berangkat ?></div>
        <div class="kode"><?= $kode_asal ?></div>
        <small><?= date("D, d M Y", strtotime($tgl_pergi)) ?></small>
    </div>

    <!-- Durasi dan transit -->
    <div class="durasi">
        <?= $durasi ?><br>
        <small><?= $transit ?></small>
    </div>

    <!-- Kolom kedatangan -->
    <div class="kolom">
        <div class="jam"><?= $jam_tiba_final ?></div>
        <div class="kode"><?= $kode_tujuan ?></div>
        <small><?= date("D, d M Y", strtotime($tgl_tiba_final)) ?></small>
    </div>
</div>

        </div>
    </div>

    <div class="ticket-options">
        <!-- Economy -->
        <div class="ticket-card">
            <h3>Economy</h3>
            <p class="price">Rp <?= number_format($harga_economy, 0, ',', '.') ?> / org</p>
            <ul>
                <li>Bagasi kabin 7 kg</li>
                <li>Bagasi 10 kg</li>
                <li>Biaya reschedule Rp 100.000</li>
                <li>Bisa direfund hingga 75%</li>
            </ul>
            <form action="pemesanan.php" method="post">
                <input type="hidden" name="asal" value="<?= $asal ?>">
                <input type="hidden" name="tujuan" value="<?= $tujuan ?>">
                <input type="hidden" name="tgl_pergi" value="<?= $tgl_pergi ?>">
                <input type="hidden" name="kelas" value="<?= $kelas ?>">
                <input type="hidden" name="harga" value="<?= $harga_economy ?>">
                <input type="hidden" name="jenis_tiket" value="Economy">
                <input type="hidden" name="maskapai" value="<?= $maskapai ?>">
                <!-- Tambahan penting -->
                <input type="hidden" name="jam_berangkat" value="<?= $jam_berangkat ?>">
                <input type="hidden" name="jam_tiba" value="<?= $jam_tiba ?>">
                <input type="hidden" name="durasi" value="<?= $durasi ?>">
                <input type="hidden" name="transit" value="<?= $transit ?>">
                <input type="hidden" name="dewasa" value="<?= $dewasa ?>">
                <input type="hidden" name="anak" value="<?= $anak ?>">
                <input type="hidden" name="kode_asal" value="<?= $kode_asal ?>">
                <input type="hidden" name="kode_tujuan" value="<?= $kode_tujuan ?>">
                <button type="submit" class="btn-pilih">Pilih</button>
            </form>
        </div>

        <!-- Economy Aman -->
        <div class="ticket-card">
            <h3>Economy | Aman</h3>
            <p class="price">Rp <?= number_format($harga_economy_aman, 0, ',', '.') ?> / org</p>
            <ul>
                <li>Bagasi kabin 7 kg</li>
                <li>Bagasi 10 kg</li>
                <li>Refund 100% dari harga tiket</li>
                <li>Asuransi perjalanan</li>
            </ul>
            <form action="pemesanan.php" method="post">
                <input type="hidden" name="asal" value="<?= $asal ?>">
                <input type="hidden" name="tujuan" value="<?= $tujuan ?>">
                <input type="hidden" name="tgl_pergi" value="<?= $tgl_pergi ?>">
                <input type="hidden" name="kelas" value="<?= $kelas ?>">
                <input type="hidden" name="harga" value="<?= $harga_economy_aman ?>">
                <input type="hidden" name="jenis_tiket" value="Economy Aman">
                <input type="hidden" name="maskapai" value="<?= $maskapai ?>">
                <input type="hidden" name="jam_berangkat" value="<?= $jam_berangkat ?>">
                <input type="hidden" name="jam_tiba" value="<?= $jam_tiba ?>">
                <input type="hidden" name="durasi" value="<?= $durasi ?>">
                <input type="hidden" name="transit" value="<?= $transit ?>">
                <input type="hidden" name="dewasa" value="<?= $dewasa ?>">
                <input type="hidden" name="anak" value="<?= $anak ?>">
                <input type="hidden" name="kode_asal" value="<?= $kode_asal ?>">
                <input type="hidden" name="kode_tujuan" value="<?= $kode_tujuan ?>">
                <button type="submit" class="btn-pilih">Pilih</button>
            </form>
        </div>

        <!-- Economy Bagasi+ -->
        <div class="ticket-card">
            <h3>Economy | Bagasi+</h3>
            <p class="price">Rp <?= number_format($harga_economy_bagasi, 0, ',', '.') ?> / org</p>
            <ul>
                <li>Bagasi kabin 7 kg</li>
                <li>Bagasi 15 kg</li>
                <li>Biaya reschedule Rp 100.000</li>
                <li>Bisa direfund hingga 75%</li>
            </ul>
            <form action="pemesanan.php" method="post">
                <input type="hidden" name="asal" value="<?= $asal ?>">
                <input type="hidden" name="tujuan" value="<?= $tujuan ?>">
                <input type="hidden" name="tgl_pergi" value="<?= $tgl_pergi ?>">
                <input type="hidden" name="kelas" value="<?= $kelas ?>">
                <input type="hidden" name="harga" value="<?= $harga_economy_bagasi ?>">
                <input type="hidden" name="jenis_tiket" value="Economy Bagasi+">
                <input type="hidden" name="maskapai" value="<?= $maskapai ?>">
                <input type="hidden" name="jam_berangkat" value="<?= $jam_berangkat ?>">
                <input type="hidden" name="jam_tiba" value="<?= $jam_tiba ?>">
                <input type="hidden" name="durasi" value="<?= $durasi ?>">
                <input type="hidden" name="transit" value="<?= $transit ?>">
                <input type="hidden" name="dewasa" value="<?= $dewasa ?>">
                <input type="hidden" name="anak" value="<?= $anak ?>">
                <input type="hidden" name="kode_asal" value="<?= $kode_asal ?>">
                <input type="hidden" name="kode_tujuan" value="<?= $kode_tujuan ?>">
                <button type="submit" class="btn-pilih">Pilih</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
