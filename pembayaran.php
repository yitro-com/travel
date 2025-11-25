<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Ambil semua data dari POST / GET
$asal          = $_POST['asal'] ?? '';
$tujuan        = $_POST['tujuan'] ?? '';
$maskapai      = $_POST['maskapai'] ?? '';
$tgl_pergi     = $_POST['tgl_pergi'] ?? '';
$jam_berangkat = $_POST['jam_berangkat'] ?? '';
$jam_tiba      = $_POST['jam_tiba'] ?? '';
$kelas         = $_POST['kelas'] ?? '';
$kode_asal     = $_POST['kode_asal'] ?? '';
$kode_tujuan   = $_POST['kode_tujuan'] ?? '';
$harga         = $_POST['harga'] ?? 0;

$lanjutkan = isset($_POST['lanjutkan']);
$ganti_metode = isset($_POST['ganti_metode']);
$metode = $_POST['metode'] ?? '';
if ($ganti_metode) {
    $lanjutkan = false;   // supaya modal hilang
    $metode = "";         // reset pilihan bank
    $kode_pembayaran = ""; // reset kode pembayaran
}


// koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "242229_");
if (!$koneksi) die("Koneksi gagal: " . mysqli_connect_error());

// ambil id_pemesan dari GET atau POST
$id_pemesan = $_GET['id_pemesan'] ?? ($_POST['id_pemesan'] ?? 0);

// ambil data pemesanan (pastikan table name benar)
$sql_pemesanan = "SELECT * FROM data_ WHERE id_pemesan='$id_pemesan'";
$result_pemesanan = mysqli_query($koneksi, $sql_pemesanan);
$pemesanan = mysqli_fetch_assoc($result_pemesanan) ?: [];

// ambil penumpang
$sql_penumpang = "SELECT * FROM data_penumpang WHERE id_pemesan='$id_pemesan'";
$result_penumpang = mysqli_query($koneksi, $sql_penumpang);
$penumpang = [];
while($row = mysqli_fetch_assoc($result_penumpang)){
    $penumpang[] = $row;
}

// pisahkan dewasa & anak
$dewasa = array_filter($penumpang, function($p){
    return ($p['tipe_penumpang'] ?? '') === 'Dewasa';
});
$anak = array_filter($penumpang, function($p){
    return ($p['tipe_penumpang'] ?? '') === 'Anak';
});

// tanggal/times handling
if (!empty($tgl_pergi) && !empty($jam_berangkat) && !empty($jam_tiba)) {
    try {
        $waktu_berangkat = new DateTime("$tgl_pergi $jam_berangkat");
        $waktu_tiba = new DateTime("$tgl_pergi $jam_tiba");
        if ($waktu_tiba < $waktu_berangkat) {
            $waktu_tiba->modify('+1 day');
        }
        $tgl_tiba_final = $waktu_tiba->format('Y-m-d');
        $jam_tiba_final = $waktu_tiba->format('H:i');
    } catch (Exception $e) {
        $tgl_tiba_final = $tgl_pergi;
        $jam_tiba_final = $jam_tiba;
    }
} else {
    $tgl_tiba_final = $pemesanan['tgl_tiba'] ?? '';
    $jam_tiba_final = $pemesanan['jam_tiba'] ?? '';
}

// data penumpang input (form arrays)
$titel_dewasa  = $_POST['titel_dewasa'] ?? [];
$nama_depan_dewasa = $_POST['nama_depan_traveler_dewasa'] ?? [];
$nama_belakang_dewasa = $_POST['nama_belakang_traveler_dewasa'] ?? [];

$titel_anak  = $_POST['titel_anak'] ?? [];
$nama_depan_anak = $_POST['nama_depan_traveler_anak'] ?? [];
$nama_belakang_anak = $_POST['nama_belakang_traveler_anak'] ?? [];

// nomor pesanan acak
$no_pesanan = rand(1000000000, 9999999999);

// daftar kode bank
$kode_bank = [
    'BCA Virtual Account' => '1234567890',
    'Mandiri Virtual Account' => '9876543210',
    'BRI Virtual Account' => '1122334455',
    'BNI Virtual Account' => '5566778899',
    'Virtual Account lainnya' => '0001112223',
    'Transfer dari semua bank' => '9998887776',
    'ATM' => '4445556667',
    'Minimarket' => '3332221110'
];
$kode_pembayaran = $kode_bank[$metode] ?? '0000000000';

// fungsi logo maskapai (rapikan)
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

// fungsi logo bank
function getLogoBank($metode) {
    $daftar = [
        'BCA Virtual Account'      => "../gambar/pembayarantiket/logo_bca,_bank_mandiri,_bni,_bri_(1)_1689600101 2.jpg",
        'Mandiri Virtual Account'  => "../gambar/pembayarantiket/Salinan logo-bank-indonesia 2.jpg",
        'BRI Virtual Account'      => "../gambar/pembayarantiket/BRIVA-BRI.jpg",
        'BNI Virtual Account'      => "../gambar/pembayarantiket/Salinan logo_bca,_bank_mandiri,_bni,_bri_(1)_1689600101 2.jpg",
        'Virtual Account lainnya'  => "../gambar/pembayarantiket/illustration-of-virtual-account-icon-in-dark-color-and-white-background-vector.jpg",
        'Transfer dari semua bank' => "../gambar/pembayarantiket/bank.jpg",
        'ATM'                      => "../gambar/pembayarantiket/pngtree-atm-vector-icon-design-illustration-png-image_9005100.png",
        'Minimarket'               => "../gambar/pembayarantiket/Strategi produk Apa yang digunakan oleh Alfamart dan Indomaret.jpg"
    ];
    return $daftar[$metode] ?? "../gambar/pembayarantiket/default-bank.png";
}

// PASTIKAN: selalu set $logo_bank_terpilih sebelum modal ditampilkan
$logo_bank_terpilih = getLogoBank($metode);

// ketika user menekan tombol "Sudah Bayar"
if (isset($_POST['sudah_bayar'])) {
    $id_pemesan = $_POST['id_pemesan'] ?? $id_pemesan;
    $metode = trim($_POST['metode'] ?? $metode);
    $nama_bank = $metode ?: '';
    $kode_pembayaran = $kode_bank[$metode] ?? '0000000000';
    $logo_bank_terpilih = getLogoBank($metode);

    $total = $pemesanan['harga'] ?? 0;
    $id_bayar = rand(1000, 9999);
    $tgl_bayar = date('Y-m-d H:i:s');

    $sql_insert = "INSERT INTO pembayaran 
    (id_bayar, id_pemesan, nama_bank, kode_pembayaran, total, tgl_bayar)
    VALUES 
    ('$id_bayar', '$id_pemesan', '$nama_bank', '$kode_pembayaran', '$total', '$tgl_bayar')";


    if (mysqli_query($koneksi, $sql_insert)) {
        header("Location: eticket.php?id_pemesan=$id_pemesan");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pembayaran</title>
<link rel="stylesheet" href="../css/pembayaran.css">
</head>
<body>
<div class="container">
    <!-- BAGIAN KIRI -->
    <div class="left">
    <h2>Mau bayar pakai metode apa?</h2>
<form action="" method="post">
    <div class="bank-option">
        <label>
            <input type="radio" name="metode" value="BCA Virtual Account" <?= ($metode == 'BCA Virtual Account') ? 'checked' : '' ?>>
            <span>BCA Virtual Account</span>
            <img src="../gambar/pembayarantiket/logo_bca,_bank_mandiri,_bni,_bri_(1)_1689600101 2.jpg" alt="BCA" class="bank-logo">
        </label>
    </div>

    <!-- (sisa opsi bank sama seperti kode awal) -->
    <div class="bank-option">
        <label>
            <input type="radio" name="metode" value="Mandiri Virtual Account" <?= ($metode == 'Mandiri Virtual Account') ? 'checked' : '' ?>>
            <span>Mandiri Virtual Account</span>
            <img src="../gambar/pembayarantiket/Salinan logo-bank-indonesia 2.jpg" alt="Mandiri" class="bank-logo">
        </label>
    </div>
    <div class="bank-option">
        <label>
            <input type="radio" name="metode" value="BRI Virtual Account" <?= ($metode == 'BRI Virtual Account') ? 'checked' : '' ?>>
            <span>BRI Virtual Account</span>
            <img src="../gambar/pembayarantiket/BRIVA-BRI.jpg" alt="BRI" class="bank-logo">
        </label>
    </div>
    <div class="bank-option">
        <label>
            <input type="radio" name="metode" value="BNI Virtual Account" <?= ($metode == 'BNI Virtual Account') ? 'checked' : '' ?>>
            <span>BNI Virtual Account</span>
            <img src="../gambar/pembayarantiket/Salinan logo_bca,_bank_mandiri,_bni,_bri_(1)_1689600101 2.jpg" alt="BNI" class="bank-logo">
        </label>
    </div>
    <div class="bank-option">
        <label>
            <input type="radio" name="metode" value="Virtual Account lainnya" <?= ($metode == 'Virtual Account lainnya') ? 'checked' : '' ?>>
            <span>Virtual Account lainnya</span>
            <img src="../gambar/pembayarantiket/illustration-of-virtual-account-icon-in-dark-color-and-white-background-vector.jpg" alt="VA Lainnya" class="bank-logo">
        </label>
    </div>
    <div class="bank-option">
        <label>
            <input type="radio" name="metode" value="Transfer dari semua bank" <?= ($metode == 'Transfer dari semua bank') ? 'checked' : '' ?>>
            <span>Transfer dari semua bank</span>
            <img src="../gambar/pembayarantiket/bank.jpg" alt="Transfer" class="bank-logo">
        </label>
    </div>
    <div class="bank-option">
        <label>
            <input type="radio" name="metode" value="ATM" <?= ($metode == 'ATM') ? 'checked' : '' ?>>
            <span>ATM</span>
            <img src="../gambar/pembayarantiket/pngtree-atm-vector-icon-design-illustration-png-image_9005100.png" alt="ATM" class="bank-logo">
        </label>
    </div>
    <div class="bank-option">
        <label>
            <input type="radio" name="metode" value="Minimarket" <?= ($metode == 'Minimarket') ? 'checked' : '' ?>>
            <span>Minimarket</span>
            <img src="../gambar/pembayarantiket/Strategi produk Apa yang digunakan oleh Alfamart dan Indomaret.jpg" alt="Minimarket" class="bank-logo">
        </label>
    </div>

    <button type="submit" name="lanjutkan" class="btn-bayar">Lanjutkan Pembayaran</button>

    <?php
foreach($_POST as $key => $value){

    // JANGAN kirim ulang tombol ganti metode
    if($key == 'ganti_metode') continue;

    // JANGAN kirim ulang metode lama
    if($key == 'metode') continue;

    // JANGAN kirim ulang kode pembayaran lama
    if($key == 'kode_pembayaran') continue;


    if(is_array($value)){
        foreach($value as $index => $v){
            echo '<input type="hidden" name="'.htmlspecialchars($key).'['.htmlspecialchars($index).']" value="'.htmlspecialchars($v).'">';
        }
    } else {
        echo '<input type="hidden" name="'.htmlspecialchars($key).'" value="'.htmlspecialchars($value).'">';
    }
}
?>

    <input type="hidden" name="no_pesanan" value="<?= $no_pesanan ?>">
</form>
    </div>

<?php if ($lanjutkan && !empty($metode)): ?>
<!-- MODAL OVERLAY KONFIRMASI -->
<div class="modal-overlay">
<div class="modal-box">
    <img src="<?= htmlspecialchars($logo_bank_terpilih) ?>" alt="<?= htmlspecialchars($metode) ?>" class="bank-logo-besar">
    <h3>Konfirmasi Pembayaran</h3>
    <p><strong><?= htmlspecialchars($asal) ?> ➝ <?= htmlspecialchars($tujuan) ?></strong></p>
    <p><?= htmlspecialchars($tgl_pergi) ?></p>
    <p>Metode: <strong><?= htmlspecialchars($metode) ?></strong></p>
<p>Kode Pembayaran: <strong><?= htmlspecialchars($kode_pembayaran) ?></strong></p>
    <p><strong>Total: Rp <?= number_format($pemesanan['harga'] ?? 0, 0, ',', '.') ?></strong></p>
<form method="post">

<?php 
// Kirim ulang semua data agar tidak hilang
foreach($_POST as $key => $value){
    if($key == 'ganti_metode') continue;

    if(is_array($value)){
        foreach($value as $index => $v){
            echo '<input type="hidden" name="'.htmlspecialchars($key).'['.htmlspecialchars($index).']" value="'.htmlspecialchars($v).'">';
        }
    } else {
        echo '<input type="hidden" name="'.htmlspecialchars($key).'" value="'.htmlspecialchars($value).'">';
    }
}
?>

<!-- INI YANG WAJIB -->
<input type="hidden" name="metode" value="<?= htmlspecialchars($metode) ?>">
<input type="hidden" name="kode_pembayaran" value="<?= htmlspecialchars($kode_pembayaran) ?>">
<input type="hidden" name="kode_asal" value="<?= htmlspecialchars($kode_asal) ?>">
<input type="hidden" name="kode_tujuan" value="<?= htmlspecialchars($kode_tujuan) ?>">
<input type="hidden" name="tgl_tiba_final" value="<?= htmlspecialchars($tgl_tiba_final) ?>">
<input type="hidden" name="jam_tiba_final" value="<?= htmlspecialchars($jam_tiba_final) ?>">
<input type="hidden" name="tgl_pergi" value="<?= htmlspecialchars($tgl_pergi) ?>">

<div class="button-group">
    <button type="submit" name="ganti_metode" value="1" formaction="" class="btn-ganti">
        Ganti Metode Pembayaran
    </button>

    <input type="hidden" name="id_pemesan" value="<?= htmlspecialchars($id_pemesan) ?>">
    <button type="submit" name="sudah_bayar" class="btn-konfirmasi">
        YA, Saya Sudah Bayar
    </button>
</div>
</form>

</div>
</div>
<?php endif; ?>

    <!-- BAGIAN KANAN -->
    <div class="right">
        <h3>Rincian Tiket Penerbangan</h3>
        <div class="detail">
            <p><strong>No. Pesanan <?= htmlspecialchars($pemesanan['id_pemesan'] ?? '') ?></strong></p>
            <div class="maskapai">
                <img src="<?= htmlspecialchars(getLogoMaskapai($pemesanan['maskapai'] ?? '')) ?>" 
                    alt="<?= htmlspecialchars($pemesanan['maskapai'] ?? '') ?>">
                <span><?= htmlspecialchars($pemesanan['maskapai'] ?? '') ?> · <?= htmlspecialchars($pemesanan['kelas'] ?? '') ?></span>
            </div>
            <p><strong><?= htmlspecialchars($pemesanan['asal'] ?? '') ?> </strong> → <strong><?= htmlspecialchars($pemesanan['tujuan'] ?? '') ?></strong></p>
        </div>

        <div class="jadwal">
            <div>
                <strong><?= htmlspecialchars($pemesanan['jam_berangkat'] ?? $jam_berangkat) ?></strong><br>
                <small><?= htmlspecialchars($pemesanan['tgl_pergi'] ?? $tgl_pergi) ?></small>
            </div>
            <div>─── langsung ───</div>
            <div>
                <strong><?= htmlspecialchars($pemesanan['jam_tiba'] ?? $jam_tiba_final) ?></strong><br>
                <small><?= htmlspecialchars($pemesanan['tgl_tiba'] ?? $tgl_tiba_final) ?></small>
            </div>
        </div>

        <p>✓ Bisa Refund</p>
        <p>✓ Bisa Reschedule</p>
        <hr>
        <p><strong>Detail Penumpang</strong></p>
    <div class="penumpang">
        <?php foreach($dewasa as $d): ?>
            <p><?= htmlspecialchars(($d['titel'] ?? '') . ' ' . ($d['nama_depan'] ?? '') . ' ' . ($d['nama_belakang'] ?? '')) ?> <small>(Dewasa)</small></p>
        <?php endforeach; ?>

        <?php foreach($anak as $a): ?>
            <p><?= htmlspecialchars(($a['titel'] ?? '') . ' ' . ($a['nama_depan'] ?? '') . ' ' . ($a['nama_belakang'] ?? '')) ?> <small>(Anak)</small></p>
        <?php endforeach; ?>
    </div>

        <hr>
        <p><strong>Total: Rp <?= number_format($pemesanan['harga'] ?? 0, 0, ',', '.') ?></strong></p>
    </div>
</div>

</body>
</html>
