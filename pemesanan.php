<?php
$koneksi = mysqli_connect("localhost", "root", "", "242229_");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// Tangkap semua data dari halaman sebelumnya
$asal        = $_POST['asal'] ?? '';
$tujuan      = $_POST['tujuan'] ?? '';
$tgl_pergi   = $_POST['tgl_pergi'] ?? '';
$jam_berangkat = $_POST['jam_berangkat'] ?? '';
$jam_tiba    = $_POST['jam_tiba'] ?? '';
$maskapai    = $_POST['maskapai'] ?? '';
$durasi      = $_POST['durasi'] ?? '';
$transit     = $_POST['transit'] ?? '';
$kelas       = $_POST['kelas'] ?? '';
$jenis_tiket = $_POST['jenis_tiket'] ?? ''; 
$harga       = $_POST['harga'] ?? 0;
$kode_asal   = $_POST['kode_asal'] ?? '';
$kode_tujuan = $_POST['kode_tujuan'] ?? '';
// 🟢 Tambahan penting: ambil data jumlah penumpang
$dewasa = isset($_POST['dewasa']) ? (int)$_POST['dewasa'] : 0;
$anak   = isset($_POST['anak']) ? (int)$_POST['anak'] : 0;

// 🟢 Validasi agar form muncul
if ($dewasa <= 0 && $anak <= 0) {
    echo "<p style='color:red; text-align:center; font-weight:bold;'>⚠️ Jumlah penumpang tidak valid. Silakan kembali ke halaman sebelumnya.</p>";
    exit;
}


// 🟢 Logika otomatis: jika jam tiba < jam berangkat, berarti lewat tengah malam
function hitungTiba($tgl_pergi, $jam_berangkat, $jam_tiba) {
    if (!empty($tgl_pergi) && !empty($jam_berangkat) && !empty($jam_tiba)) {
        $waktu_berangkat = new DateTime("$tgl_pergi $jam_berangkat");
        $waktu_tiba = new DateTime("$tgl_pergi $jam_tiba");

        if ($waktu_tiba < $waktu_berangkat) {
            $waktu_tiba->modify('+1 day');
        }

        return [
            'tgl_tiba' => $waktu_tiba->format('Y-m-d'),
            'jam_tiba' => $waktu_tiba->format('H:i')
        ];
    }
    return [
        'tgl_tiba' => $tgl_pergi,
        'jam_tiba' => $jam_tiba
    ];
}

// Cara pakainya:
$hasil_tiba = hitungTiba($tgl_pergi, $jam_berangkat, $jam_tiba);
$tgl_tiba_final = $hasil_tiba['tgl_tiba'];
$jam_tiba_final = $hasil_tiba['jam_tiba'];


// Daftar logo maskapai otomatis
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
    return $daftar[$maskapai] ?? "img/default.png";
}

// Cara pakainya:
$logo = getLogoMaskapai($maskapai);

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pemesan & Traveler - E-Tiket</title>
<link rel="stylesheet" href="../css/pemesanan.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">
    <!-- Bagian kiri: Form -->
    <div class="form-section">
    <form action="konfirmasi.php" method="post">
    <!-- ===================== Data Pemesan ===================== -->
<div class="card-box">
    <h3>Data Pemesan (untuk E-tiket/Voucher)</h3>
    <div class="form-row">
        <div class="form-group">
            <label>Nama depan & tengah*</label>
            <input type="text" name="nama_depan" required>
        </div>
        <div class="form-group">
            <label>Nama belakang*</label>
            <input type="text" name="nama_belakang" required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>No. Handphone*</label>
            <div class="phone-input">
                <select name="kode_negara">
                    <option value="+62">🇮🇩 +62</option>
                    <option value="+60">🇲🇾 +60</option>
                    <option value="+81">🇯🇵 +81</option>
                </select>
                <input type="text" name="no_hp" required>
            </div>
        </div>
        <div class="form-group">
            <label>Email*</label>
            <input type="email" name="email" required>
        </div>
    </div>
</div>
            <!-- ===================== Detail Traveler ===================== -->
            <div class="card-box">
                <h3>Detail Traveler</h3>

                <!-- Dewasa -->
                <?php for($i = 1; $i <= $dewasa; $i++): ?>
                    <p><strong>Dewasa <?= $i ?></strong></p>
                    <div class="warning-box">
                        ⚠️ <strong>Masukkan nama sesuai KTP/SIM</strong><br>
                        Kesalahan penulisan bisa menyebabkan gagal boarding atau biaya tambahan.
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Titel*</label>
                            <select name="titel_dewasa[<?= $i ?>]" required>
                                <option value="">-- Pilih --</option>
                                <option value="Tn.">Tn.</option>
                                <option value="Ny.">Ny.</option>
                                <option value="Nn.">Nn.</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nama depan & tengah (jika ada)*</label>
                            <input type="text" name="nama_depan_traveler_dewasa[<?= $i ?>]" required>
                        </div>
                        <div class="form-group">
                            <label>Nama belakang/keluarga*</label>
                            <input type="text" name="nama_belakang_traveler_dewasa[<?= $i ?>]" required>
                        </div>
                    </div>
                    <div class="form-row checkbox-row">
                        <label><input type="checkbox" name="satu_kata_dewasa[<?= $i ?>]"> Nama penumpang hanya satu kata</label>
                    </div>
                    <!-- Tambahan baru -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal Lahir*</label>
                            <input type="date" name="tgl_lahir_dewasa[<?= $i ?>]" required>
                            <small>Penumpang Dewasa (12 tahun ke atas)</small>
                        </div>
                        <div class="form-group">
                            <label>Kewarganegaraan*</label>
                            <select name="kewarganegaraan_dewasa[<?= $i ?>]" required>
                                <option value="Indonesia" selected>Indonesia</option>
                                <option value="Malaysia">Malaysia</option>
                                <option value="Singapura">Singapura</option>
                                <option value="Thailand">Thailand</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <hr>
        <?php endfor; ?>
                <!-- Anak -->
                <?php if($anak > 0): ?>
    <?php for($j = 1; $j <= $anak; $j++): ?>
        <p><strong>Anak <?= $j ?></strong></p>
        <div class="warning-box">
            ⚠️ <strong>Masukkan nama sesuai Akta Lahir/Paspor</strong>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Titel*</label>
                <select name="titel_anak[<?= $j ?>]" required>
                    <option value="">-- Pilih --</option>
                    <option value="Tn.">Tn.</option>
                    <option value="Nn.">Nn.</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Nama depan & tengah (jika ada)*</label>
                <input type="text" name="nama_depan_traveler_anak[<?= $j ?>]" required>
            </div>
            <div class="form-group">
                <label>Nama belakang/keluarga*</label>
                <input type="text" name="nama_belakang_traveler_anak[<?= $j ?>]" required>
            </div>
        </div>

        <!-- Tambahan: Tanggal Lahir & Kewarganegaraan -->
        <div class="form-row">
            <div class="form-group">
                <label>Tanggal Lahir*</label>
                <input type="date" name="tgl_lahir_anak[<?= $j ?>]" required>
                <small>Penumpang Anak (2–11 tahun)</small>
            </div>
            <div class="form-group">
                <label>Kewarganegaraan*</label>
                <select name="kewarganegaraan_anak[<?= $j ?>]" required>
                    <option value="Indonesia" selected>Indonesia</option>
                    <option value="Malaysia">Malaysia</option>
                    <option value="Singapura">Singapura</option>
                    <option value="Thailand">Thailand</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
        </div>
        <hr>
    <?php endfor; ?>
<?php endif; ?>
</div>
        <!-- ===================== Kirim data ke konfirmasi ===================== -->
        <input type="hidden" name="dewasa" value="<?= htmlspecialchars($dewasa) ?>">
        <input type="hidden" name="anak" value="<?= htmlspecialchars($anak) ?>">
        <input type="hidden" name="asal" value="<?= htmlspecialchars($asal) ?>">
        <input type="hidden" name="tujuan" value="<?= htmlspecialchars($tujuan) ?>">
        <input type="hidden" name="maskapai" value="<?= htmlspecialchars($maskapai) ?>">
        <input type="hidden" name="tgl_pergi" value="<?= htmlspecialchars($tgl_pergi) ?>">
        <input type="hidden" name="jam_berangkat" value="<?= htmlspecialchars($jam_berangkat) ?>">
        <input type="hidden" name="jam_tiba" value="<?= htmlspecialchars($jam_tiba) ?>">
        <input type="hidden" name="durasi" value="<?= htmlspecialchars($durasi) ?>">
        <input type="hidden" name="transit" value="<?= htmlspecialchars($transit) ?>">
        <input type="hidden" name="kelas" value="<?= htmlspecialchars($kelas) ?>">
        <input type="hidden" name="jenis_tiket" value="<?= htmlspecialchars($jenis_tiket) ?>">
        <input type="hidden" name="harga" value="<?= htmlspecialchars($harga) ?>">
        <input type="hidden" name="kode_asal" value="<?= htmlspecialchars($kode_asal) ?>">
        <input type="hidden" name="kode_tujuan" value="<?= htmlspecialchars($kode_tujuan) ?>">
        <button type="submit" class="btn-lanjut">Lanjutkan ke Pembayaran</button>
        </form>
    </div>

    <!-- Bagian kanan: Ringkasan Otomatis -->
    <div class="summary-section">
        <div class="card">
            <div class="card-header">
                <h3>Ringkasan Penerbangan</h3>
                <a href="#">Detail</a>
            </div>

            <div class="flight-summary">
                <div class="flight-info">
                    <div class="kota">
                        <strong><?= htmlspecialchars($asal) ?></strong>
                        <p><?= date('D, d M Y', strtotime($tgl_pergi)) ?></p>
                    </div>

                    <div class="durasi">
                        <div class="jam">
                            <?= htmlspecialchars($jam_berangkat) ?> ─────── <?= htmlspecialchars($jam_tiba_final) ?>
                        </div>
                        <?="Langsung" ?>
                    </div>

                    <div class="kota">
                        <strong><?= htmlspecialchars($tujuan) ?></strong>
                        <p><?= date('D, d M Y', strtotime($tgl_tiba_final)) ?></p>
                    </div>
                </div>

                <div class="maskapai">
                    <img src="<?= htmlspecialchars($logo) ?>" alt="<?= htmlspecialchars($maskapai) ?>">
                    <p><?= htmlspecialchars($maskapai) ?></p>
                    <div class="tipe-tiket">
                        <?php if (stripos($jenis_tiket, 'Aman') !== false): ?>
                            <span class="label aman">Aman</span> · <span><?= htmlspecialchars($kelas) ?></span>
                        <?php else: ?>
                            <span><?= htmlspecialchars($kelas) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="refund-buttons">
                    <?php if (stripos($jenis_tiket, 'Aman') !== false): ?>
                        <button>Bisa Refund 100%</button>
                        <button>Bisa Reschedule</button>
                    <?php else: ?>
                        <button>Bisa Refund</button>
                        <button>Bisa Reschedule</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>Rincian Harga</h3>
            <div class="harga-row">
                <p>Harga yang Anda bayar</p>
                <span class="harga">Rp <?= number_format($harga, 0, ',', '.') ?></span>
            </div>
        </div>
    </div>
</div>
</body>
</html>
