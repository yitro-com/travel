<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$koneksi = mysqli_connect("localhost", "root", "", "242229_");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
// Ambil data dari form
$asal       = $_POST['asal'] ?? '';
$tujuan     = $_POST['tujuan'] ?? '';
$tgl_pergi  = $_POST['tgl_pergi'] ?? '';
$tgl_pulang = $_POST['tgl_pulang'] ?? '';
$dewasa     = isset($_POST['dewasa']) ? (int)$_POST['dewasa'] : 0;
$anak       = isset($_POST['anak']) ? (int)$_POST['anak'] : 0;
$kelas      = $_POST['kelas'] ?? '';
// Jika halaman diakses tanpa submit form, kembali ke home
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: tiket.php");
    exit;
}
// 🔹 Validasi: semua wajib diisi kecuali tanggal pulang
if (empty($asal) || empty($tujuan) || empty($tgl_pergi) || empty($kelas)) {
    echo "<script>alert('Semua data wajib diisi (kecuali tanggal pulang).'); window.history.back();</script>";
    exit;
}
// Jika tanggal pulang kosong atau "0000-00-00", set NULL
if (!isset($_POST['tgl_pulang']) || $_POST['tgl_pulang'] == "" || $_POST['tgl_pulang'] == "0000-00-00") {
    $tgl_pulang = NULL;
} else {
    $tgl_pulang = $_POST['tgl_pulang'];
}

// 🔹 Validasi: minimal salah satu penumpang harus diisi
if ($dewasa <= 0 && $anak <= 0) {
    echo "<script>alert('Minimal salah satu penumpang (dewasa atau anak-anak) harus diisi.'); window.history.back();</script>";
    exit;
}
// ✅ Insert ke database
$query = "INSERT INTO home (asal, tujuan, tgl_pergi, tgl_pulang, dewasa, anak, kelas)
VALUES (
    '$asal', 
    '$tujuan', 
    '$tgl_pergi', 
    " . (is_null($tgl_pulang) ? "NULL" : "'$tgl_pulang'") . ", 
    $dewasa, 
    $anak, 
    '$kelas'
)";
if (mysqli_query($koneksi, $query)) {
    // JANGAN exit, biarkan lanjut ke tampilan hasil
} else {
    echo "<script>alert('Gagal menyimpan data!');</script>";
}

// Daftar logo maskapai
function getLogoMaskapai() {
    return [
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
}

// 🔹 Fungsi untuk mengambil daftar tiket (database mini)
function getDaftarTiket() {
    return [
        // Makassar → Jepang
        ["asal" => "Makassar", "tujuan" => "Jepang", "maskapai" => "AirAsia", "harga" => 7900000, "jam" => "23:00", "durasi" => "8 jam 40 mnt", "bagasi" => "10kg"],
        ["asal" => "Makassar", "tujuan" => "Jepang", "maskapai" => "Nippon Airways", "harga" => 8800000, "jam" => "19:00", "durasi" => "8 jam 15 mnt"],
        ["asal" => "Makassar", "tujuan" => "Jepang", "maskapai" => "Japan Airlines", "harga" => 8200000, "jam" => "16:00", "durasi" => "8 jam 20 mnt"],
        ["asal" => "Makassar", "tujuan" => "Jepang", "maskapai" => "Garuda Indonesia", "harga" => 8800000, "jam" => "21:00", "durasi" => "8 jam"],

        // Makassar → Bali
        ["asal" => "Makassar", "tujuan" => "Bali", "maskapai" => "Lion Air", "harga" => 950000, "jam" => "07:00", "durasi" => "1 jam 15 mnt"],
        ["asal" => "Makassar", "tujuan" => "Bali", "maskapai" => "Citilink", "harga" => 1100000, "jam" => "10:30", "durasi" => "1 jam 10 mnt"],
        ["asal" => "Makassar", "tujuan" => "Bali", "maskapai" => "Batik Air", "harga" => 1350000, "jam" => "14:00", "durasi" => "1 jam 5 mnt"],
        ["asal" => "Makassar", "tujuan" => "Bali", "maskapai" => "Garuda Indonesia", "harga" => 1600000, "jam" => "18:45", "durasi" => "1 jam"],

        // Makassar → Korea
        ["asal" => "Makassar", "tujuan" => "Korea", "maskapai" => "Jeju Air", "harga" => 5600000, "jam" => "07:00", "durasi" => "6 jam 50 mnt"],
        ["asal" => "Makassar", "tujuan" => "Korea", "maskapai" => "Asiana Airlines", "harga" => 5900000, "jam" => "11:00", "durasi" => "7 jam"],
        ["asal" => "Makassar", "tujuan" => "Korea", "maskapai" => "Korean Air", "harga" => 6200000, "jam" => "17:30", "durasi" => "6 jam 45 mnt"],
        ["asal" => "Makassar", "tujuan" => "Korea", "maskapai" => "Garuda Indonesia", "harga" => 6700000, "jam" => "21:00", "durasi" => "7 jam"],

        // Makassar → Raja Ampat
        ["asal" => "Makassar", "tujuan" => "Raja Ampat", "maskapai" => "Lion Air", "harga" => 2200000, "jam" => "09:20", "durasi" => "2 jam 15 mnt"],
        ["asal" => "Makassar", "tujuan" => "Raja Ampat", "maskapai" => "Citilink", "harga" => 2400000, "jam" => "13:00", "durasi" => "2 jam 10 mnt"],
        ["asal" => "Makassar", "tujuan" => "Raja Ampat", "maskapai" => "Batik Air", "harga" => 2600000, "jam" => "17:00", "durasi" => "2 jam 5 mnt"],
        ["asal" => "Makassar", "tujuan" => "Raja Ampat", "maskapai" => "Garuda Indonesia", "harga" => 2800000, "jam" => "20:00", "durasi" => "2 jam"],

        // Makassar → Singapura
        ["asal" => "Makassar", "tujuan" => "Singapura", "maskapai" => "Batik Air", "harga" => 2700000, "jam" => "09:00", "durasi" => "3 jam"],
        ["asal" => "Makassar", "tujuan" => "Singapura", "maskapai" => "Citilink", "harga" => 2900000, "jam" => "13:00", "durasi" => "3 jam 10 mnt"],
        ["asal" => "Makassar", "tujuan" => "Singapura", "maskapai" => "Garuda Indonesia", "harga" => 3300000, "jam" => "17:00", "durasi" => "3 jam 15 mnt"],
        ["asal" => "Makassar", "tujuan" => "Singapura", "maskapai" => "Singapore Airlines", "harga" => 3600000, "jam" => "21:00", "durasi" => "3 jam"]
    ];
}
function formatTanggal($tanggal) {
    return date("D, d M Y", strtotime($tanggal));
}

// 🔹 Fungsi menghitung total harga tiket
function hitungHargaTiket($harga_dasar, $kelas, $dewasa, $anak, $tgl_pulang = "") {
    // 🔹 Pengali harga per kelas layanan
    $kelas_multiplier = [
        "Economy"     => 1.0,
        "BusinessClass"    => 1.5,
        "First Class" => 2.0
    ];

    // 🔹 Hitung harga dasar per penumpang dewasa
    $harga_dewasa = $harga_dasar * $kelas_multiplier[$kelas];

    // 🔹 Anak-anak dapat potongan 50%
    $harga_anak = $harga_dewasa * 0.5;

    // 🔹 Total harga tanpa diskon
    $total = ($dewasa * $harga_dewasa) + ($anak * $harga_anak);

    // 🔹 Jika tiket pulang-pergi (ada tanggal pulang), harga dikali 2
    if (!empty($tgl_pulang)) {
        $total *= 2;
    }

    // 🔹 Diskon 10% jika total penumpang >= 4 (berlaku untuk semua kelas)
    $total_penumpang = $dewasa + $anak;
    if ($total_penumpang >= 4) {
        $total *= 0.9; // Potong 10%
    }

    return $total;
}

// Fungsi hitung jam sampai
function hitungJamSampai($jam_berangkat, $durasi) {
    list($jam, $mnt) = explode(':', $jam_berangkat);
    $total_menit = $jam * 60 + $mnt;
    preg_match('/(\d+)\s*jam(?:\s*(\d+)\s*mnt)?/', $durasi, $matches);
    $jam_durasi = (int)$matches[1];
    $mnt_durasi = isset($matches[2]) ? (int)$matches[2] : 0;
    $total_menit += $jam_durasi * 60 + $mnt_durasi;
    $jam_sampai = floor($total_menit / 60) % 24;
    $mnt_sampai = $total_menit % 60;
    return sprintf("%02d:%02d", $jam_sampai, $mnt_sampai);
}
$logo_maskapai = getLogoMaskapai();
$tiket = getDaftarTiket();
$hasil = [];

// Filter tiket
foreach ($tiket as $t) {
    if (strcasecmp($t['asal'], $asal) == 0 && strcasecmp($t['tujuan'], $tujuan) == 0) {
    $total_harga = hitungHargaTiket($t['harga'], $kelas, $dewasa, $anak, $tgl_pulang);
        $t['kelas'] = $kelas;
        $t['dewasa'] = $dewasa;
        $t['anak'] = $anak;
        $t['tgl_pergi'] = $tgl_pergi;
        $t['tgl_pulang'] = $tgl_pulang;
        $t['harga_total'] = $total_harga;

        $t['jam_sampai_pergi'] = hitungJamSampai($t['jam'], $t['durasi']);

        // Jadwal pulang acak dan berbeda tiap maskapai
        if (!empty($tgl_pulang)) {
            $jam_pulang_opsi = ["08:00", "11:30", "15:00", "19:30", "22:00"];
            $t['jam_pulang'] = $jam_pulang_opsi[array_rand($jam_pulang_opsi)];
            $t['durasi_pulang'] = $t['durasi'];
            $t['jam_sampai_pulang'] = hitungJamSampai($t['jam_pulang'], $t['durasi_pulang']);
        }

        $hasil[] = $t;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Pencarian Tiket</title>
<link rel="stylesheet" href="../css/tiket.css">
</head>
<body>

<div class="hasil-tiket">
<h2>Hasil Tiket dari <?= ucwords(htmlspecialchars($asal)) ?> ke <?= ucwords(htmlspecialchars($tujuan)) ?></h2>

<?php if (count($hasil) > 0): ?>
    <?php foreach ($hasil as $t): ?>
    <div class="tiket-card">
        <h3>
        <?php if(isset($logo_maskapai[$t['maskapai']])): ?>
        <img src="<?= $logo_maskapai[$t['maskapai']] ?>" alt="<?= $t['maskapai'] ?> Logo" class="logo-maskapai">
        <?php endif; ?>
        <?= htmlspecialchars($t['maskapai']) ?>
        </h3>

        <p><strong>Kelas:</strong> <?= htmlspecialchars($t['kelas']) ?></p>
        <p><strong>Dewasa:</strong> <?= $t['dewasa'] ?> | <strong>Anak-anak:</strong> <?= $t['anak'] ?></p>

        <div class="tiket-info">
            <div class="pergi">
                <p><strong>Pergi</strong></p>
                <p>Tanggal: <?= htmlspecialchars($t['tgl_pergi']) ?></p>
                <p>Jam: <?= $t['jam'] ?> → Sampai: <?= $t['jam_sampai_pergi'] ?></p>
                <p>Durasi: <?= $t['durasi'] ?></p>
            </div>

<?php if ($t['tgl_pulang'] !== null && $t['tgl_pulang'] != "" && $t['tgl_pulang'] != "0000-00-00"): ?>
            <div class="pulang">
                <p><strong>Pulang</strong></p>
                <p>Tanggal: <?= htmlspecialchars($t['tgl_pulang']) ?></p>
                <p>Jam: <?= $t['jam_pulang'] ?> → Sampai: <?= $t['jam_sampai_pulang'] ?></p>
                <p>Durasi: <?= $t['durasi_pulang'] ?></p>
            </div>
            <?php endif; ?>
        </div>

        <p><strong>Total Harga:</strong> Rp <?= number_format($t['harga_total'], 0, ',', '.') ?></p>
        <form action="jenistiket.php" method="POST">
    <!-- Data utama -->
    <input type="hidden" name="asal" value="<?= htmlspecialchars($t['asal']) ?>">
    <input type="hidden" name="tujuan" value="<?= htmlspecialchars($t['tujuan']) ?>">
    <input type="hidden" name="maskapai" value="<?= htmlspecialchars($t['maskapai']) ?>">
    <input type="hidden" name="kelas" value="<?= htmlspecialchars($t['kelas']) ?>">
    <input type="hidden" name="dewasa" value="<?= htmlspecialchars($t['dewasa']) ?>">
    <input type="hidden" name="anak" value="<?= htmlspecialchars($t['anak']) ?>">
    <input type="hidden" name="tgl_pergi" value="<?= htmlspecialchars($t['tgl_pergi']) ?>">
<?php if ($t['tgl_pulang'] !== null && $t['tgl_pulang'] != "" && $t['tgl_pulang'] != "0000-00-00"): ?>
    <input type="hidden" name="tgl_pulang" value="<?= htmlspecialchars($t['tgl_pulang']) ?>">
<?php endif; ?>
    <input type="hidden" name="harga_total" value="<?= htmlspecialchars($t['harga_total']) ?>">

    <!-- 🔹 Tambahan agar tampil sesuai tiket yang dipilih -->
    <input type="hidden" name="jam_berangkat" value="<?= htmlspecialchars($t['jam']) ?>">
    <input type="hidden" name="jam_tiba" value="<?= htmlspecialchars($t['jam_sampai_pergi']) ?>">
    <input type="hidden" name="durasi" value="<?= htmlspecialchars($t['durasi']) ?>">
    <input type="hidden" name="transit" value="Langsung">

    <!-- 🔹 Kode bandara otomatis (contoh disesuaikan rute umum) -->
    <?php
        $kode_bandara = [
            "Makassar" => "UPG",
            "Bali" => "DPS",
            "Jepang" => "HND",
            "Korea" => "ICN",
            "Raja Ampat" => "RJM",
            "Singapura" => "SIN"
        ];
        $kode_asal   = $kode_bandara[$t['asal']] ?? 'XXX';
        $kode_tujuan = $kode_bandara[$t['tujuan']] ?? 'YYY';
    ?>
    <input type="hidden" name="kode_asal" value="<?= $kode_asal ?>">
    <input type="hidden" name="kode_tujuan" value="<?= $kode_tujuan ?>">

    <button type="submit" class="btn-pesan">Pesan Sekarang</button>
</form>

    </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="not-found">❌ Tidak ada tiket untuk rute ini.</p>
<?php endif; ?>

<a href="index.php" class="btn-kembali">← Kembali ke Pencarian</a>
</div>

</body>
</html>
