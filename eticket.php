<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// koneksi database (samakan dengan konfigurasi kamu)
$koneksi = mysqli_connect("localhost", "root", "", "242229_");
if (!$koneksi) die("Koneksi gagal: " . mysqli_connect_error());

// ambil id_pemesan dari GET atau POST (aman: cast ke int)
$id_pemesan = isset($_GET['id_pemesan']) ? (int)$_GET['id_pemesan'] : (isset($_POST['id_pemesan']) ? (int)$_POST['id_pemesan'] : 0);
if ($id_pemesan <= 0) {
    // jika tidak ada id, bisa redirect atau tampil pesan
    die("id_pemesan tidak ditemukan. Pastikan memanggil eticket.php?id_pemesan=XXX");
}

// ambil data pemesanan
$sql_pemesanan = "SELECT * FROM data_ WHERE id_pemesan = $id_pemesan LIMIT 1";
$result_pemesanan = mysqli_query($koneksi, $sql_pemesanan);
$pemesanan = mysqli_fetch_assoc($result_pemesanan) ?: [];

// ambil penumpang dari tabel data_penumpang
$sql_penumpang = "SELECT * FROM data_penumpang WHERE id_pemesan = $id_pemesan ORDER BY FIELD(tipe_penumpang, 'Dewasa','Anak') ASC, id_penumpang ASC";
$result_penumpang = mysqli_query($koneksi, $sql_penumpang);
$penumpang = [];
while ($row = mysqli_fetch_assoc($result_penumpang)) {
    $penumpang[] = $row;
}
// ====== SIMPAN DATA KE TABEL etiket =======
if ($id_pemesan > 0 && count($penumpang) > 0) {

    // Ambil data penerbangan
    $asal            = $pemesanan['asal'] ?? '';
    $tujuan          = $pemesanan['tujuan'] ?? '';
    $maskapai        = $pemesanan['maskapai'] ?? '';
    $tgl_pergi       = $pemesanan['tgl_pergi'] ?? '';
    $jam_berangkat   = $pemesanan['jam_berangkat'] ?? '';
    $jam_tiba        = $pemesanan['jam_tiba'] ?? '';
    $harga           = $pemesanan['harga'] ?? 0;

    foreach ($penumpang as $p) {

        // gabungkan nama
        $nama_gabung = trim(
            ($p['titel'] ?? '') . ' ' .
            ($p['nama_depan'] ?? '') . ' ' .
            ($p['nama_belakang'] ?? '')
        );
        if ($nama_gabung == '') $nama_gabung = "Nama Tidak Dikenal";

        $kategori = strtolower($p['tipe_penumpang'] ?? 'dewasa');

        // cek apakah data sudah disimpan
        $cek = mysqli_query($koneksi, "
            SELECT 1 FROM etiket
            WHERE id_pemesan = '$id_pemesan'
              AND nama_penumpang = '" . mysqli_real_escape_string($koneksi, $nama_gabung) . "'
            LIMIT 1
        ");

        if (mysqli_num_rows($cek) == 0) {

            mysqli_query($koneksi, "
                INSERT INTO etiket (
                    id_pemesan,
                    nama_penumpang,
                    kategori,
                    maskapai,
                    asal,
                    tujuan,
                    tanggal,
                    jam_berangkat,
                    jam_tiba,
                    harga
                ) VALUES (
                    '$id_pemesan',
                    '" . mysqli_real_escape_string($koneksi, $nama_gabung) . "',
                    '$kategori',
                    '$maskapai',
                    '$asal',
                    '$tujuan',
                    '$tgl_pergi',
                    '$jam_berangkat',
                    '$jam_tiba',
                    '$harga'
                )
            ");
        }
    }
}

// pisahkan dewasa & anak (opsional, untuk sidebar)
$dewasa = array_filter($penumpang, function($p){ return (($p['tipe_penumpang'] ?? '') === 'Dewasa'); });
$anak   = array_filter($penumpang, function($p){ return (($p['tipe_penumpang'] ?? '') === 'Anak'); });

// fasilitas default
$facility_text = 'Baggage 15kg / Cabin 7kg';

// helper: fungsi logo maskapai
function getLogoMaskapai($maskapai) {
    $daftar = [
        "Garuda Indonesia"   => "../gambar/logotiket/IMG_5039.PNG",
        "Lion Air"           => "../gambar/logotiket/IMG_5040.PNG",
        "Batik Air"          => "../gambar/logotiket/IMG_5038.PNG",
        "Korean Air"         => "../gambar/logotiket/IMG_5042.PNG",
        "Citilink"           => "../gambar/logotiket/IMG_5041.PNG",
        "Singapore Airlines" => "../gambar/logotiket/IMG_5060.PNG",
        "Jeju Air"           => "../gambar/logotiket/IMG_5043.PNG",
        "Japan Airlines"     => "../gambar/logotiket/IMG_5061.PNG",
        "Nippon Airways"     => "../gambar/logotiket/IMG_5059.PNG",
        "AirAsia"            => "../gambar/logotiket/AirAsia_New_Logo.svg.png",
        "Asiana Airlines"    => "../gambar/logotiket/IMG_5058.PNG"
    ];
    return $daftar[$maskapai] ?? "../gambar/logotiket/default.png";
}

// helper: format tanggal indo
function formatTanggalIndo($tanggal) {
    if (empty($tanggal) || strtotime($tanggal) === false) return '-';
    $bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $time = strtotime($tanggal);
    return $hari[date('w', $time)] . ', ' . date('j', $time) . ' ' .
        $bulan[(int)date('n', $time) - 1] . ' ' . date('Y', $time);
}

// Ambil nilai pemesanan (fallback bila POST belum ada)
$asal            = $pemesanan['asal'] ?? '';
$tujuan          = $pemesanan['tujuan'] ?? '';
$maskapai        = $pemesanan['maskapai'] ?? '';
$kelas           = $pemesanan['kelas'] ?? '';
$tgl_pergi       = $pemesanan['tgl_pergi'] ?? '';
$jam_berangkat   = $pemesanan['jam_berangkat'] ?? '';
$jam_tiba        = $pemesanan['jam_tiba'] ?? '';
$kode_asal       = $pemesanan['kode_asal'] ?? '';
$kode_tujuan     = $pemesanan['kode_tujuan'] ?? '';
$booking_id      = $pemesanan['booking_id'] ?? $pemesanan['id_pemesan'] ?? '-';
$pnr             = $pemesanan['pnr'] ?? strtoupper(substr(md5(rand()), 0, 6));
$kode_penerbangan= $pemesanan['kode_penerbangan'] ?? '';
$bagasi          = $pemesanan['bagasi'] ?? '15kg / Cabin 7kg';
$harga           = $pemesanan['harga'] ?? 0;

// nama bandara (opsional)
$nama_bandara = [
    "UPG" => "Sultan Hasanuddin",
    "DPS" => "Bandara Internasional I Gusti Ngurah Rai",
    "HND" => "Bandara Internasional Haneda",
    "ICN" => "Incheon International Airport",
    "RJM" => "Bandara Marinda",
    "SIN" => "Changi Airport"
];
$bandara_asal   = $nama_bandara[$kode_asal] ?? ($pemesanan['bandara_asal'] ?? 'Bandara Tidak Diketahui');
$bandara_tujuan = $nama_bandara[$kode_tujuan] ?? ($pemesanan['bandara_tujuan'] ?? 'Bandara Tidak Diketahui');

// siapkan logo maskapai
$logo_maskapai_terpilih = getLogoMaskapai($maskapai);

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>E-ticket / E-tiket</title>
<link rel="stylesheet" href="../css/eticket.css">
</head>
<body>

<div class="container">
    <!-- HEADER -->
    <div class="header">
        <div class="title">
            <h2>E-ticket <span>/ E-tiket</span></h2>
            <p>Departure Flight / <span>Penerbangan Pergi</span></p>
        </div>
        <div class="logo-jelajahtravel">
            <img src="../gambar/N-removebg-preview.png" alt="jelajahtravel">
        </div>
    </div>

    <!-- FLIGHT INFO -->
    <div class="flight-section">
        <div class="left">
            <img src="<?= htmlspecialchars($logo_maskapai_terpilih) ?>" alt="<?= htmlspecialchars($maskapai) ?>" class="maskapai-logo">
            <p class="flight-code"><?= htmlspecialchars($maskapai) ?> <?= htmlspecialchars($kode_penerbangan) ?><br><span><?= htmlspecialchars($kelas ?: 'Subclass N (Economy)') ?></span></p>
        </div>

        <div class="middle">
            <?php
            $tgl_berangkat_format = formatTanggalIndo($tgl_pergi);
            $tgl_tiba_format = formatTanggalIndo($pemesanan['tgl_tiba'] ?? $tgl_pergi);
            ?>
            <p class="date">
                <strong>Tanggal Keberangkatan:</strong>
                <?= htmlspecialchars($tgl_berangkat_format) ?>
                <?php if (($pemesanan['tgl_tiba'] ?? '') && $pemesanan['tgl_tiba'] !== $tgl_pergi): ?>
                    → <?= htmlspecialchars($tgl_tiba_format) ?>
                <?php endif; ?>
            </p>
            <div class="route">
                <div class="city">
                    <div class="city-name"><?= htmlspecialchars($asal) ?> (<?= htmlspecialchars($kode_asal) ?>)</div>
                    <div class="time"><?= htmlspecialchars($jam_berangkat) ?></div>
                    <div class="city-airport"><?= htmlspecialchars($bandara_asal) ?></div>
                </div>
                <div class="to"></div>
                <div class="city">
                    <div class="city-name"><?= htmlspecialchars($tujuan) ?> (<?= htmlspecialchars($kode_tujuan) ?>)</div>
                    <div class="time"><?= htmlspecialchars($jam_tiba) ?></div>
                    <div class="city-airport"><?= htmlspecialchars($bandara_tujuan) ?></div>
                </div>
            </div>
        </div>

        <div class="right">
            <p>Booking ID</p>
            <h3><?= htmlspecialchars($booking_id ?: '-') ?></h3>
            <p>Airline Booking Code (PNR)<br><b><?= htmlspecialchars($pnr) ?></b></p>
            <span class="refund">BISA REFUND</span>
        </div>
    </div>

    <!-- REMINDER -->
    <div class="reminder">
        <div>
            <img src="../gambar/etiket/images.png" alt="">
            <p>Tunjukkan e-tiket dan identitas para penumpang saat check-in</p>
        </div>
        <div>
            <img src="https://cdn-icons-png.flaticon.com/512/992/992700.png" alt="">
            <p>Check-in paling lambat <b>90 menit</b> sebelum keberangkatan</p>
        </div>
        <div>
            <img src="../gambar/etiket/seru.png" alt="">
            <p>Waktu tertera adalah waktu bandara setempat</p>
        </div>
    </div>

    <!-- PENUMPANG -->
    <table class="passenger-table">
        <tr>
            <th>No.</th>
            <th>Passenger</th>
            <th>Ticket Type</th>
            <th>Facilities (Baggage)</th>
        </tr>

        <?php 
        $no = 1;
        if (count($penumpang) === 0): ?>
            <tr>
                <td colspan="4">Tidak ada data penumpang.</td>
            </tr>
        <?php else: 
            foreach ($penumpang as $p):
                // gabungkan nama sesuai struktur tabel data_penumpang
                $nama_gabung = trim((($p['titel'] ?? '') . ' ' . ($p['nama_depan'] ?? '') . ' ' . ($p['nama_belakang'] ?? '')));
                if ($nama_gabung === '') {
                    // fallback hanya jika baris DB kosong (seharusnya tidak terjadi)
                    $nama_gabung = 'Nama Tidak Dikenal';
                }
                $tipe = $p['tipe_penumpang'] ?? ($p['type'] ?? 'Dewasa');
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($nama_gabung) ?></td>
                <td><?= htmlspecialchars($tipe) ?></td>
                <td><?= htmlspecialchars($facility_text) ?></td>
            </tr>
        <?php endforeach; endif; ?>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <div class="contact">
            <p><b>Customer Service (Indonesia)</b><br>0804-1500-308</p>
            <p><b>Customer Service Email</b><br>cs@jelajahtravel.com</p>
        </div>
        <div class="print-info">
            <p><b>Tidak perlu print!</b><br>
            Tunjukkan e-tiket di Traveloka App atau mobile web saat check-in.</p>
        </div>
    </div>
</div>

</body>
</html>
