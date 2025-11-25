<?php
// DEVELOPMENT: tampilkan error (matikan di production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// ----------------- konfigurasi DB -----------------
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = '242229_'; // <-- GANTI jika nama database-mu berbeda
// --------------------------------------------------

// koneksi DB yang aman (tidak memicu exception fatal)
function db_connect($host, $user, $pass, $name) {
    mysqli_report(MYSQLI_REPORT_OFF);
    $mysqli = @new mysqli($host, $user, $pass, $name);
    if ($mysqli->connect_errno) {
        error_log("DB connect error ({$mysqli->connect_errno}): " . $mysqli->connect_error);
        return null;
    }
    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}

$data = $_POST;

// pastikan session array ada
if (!isset($_SESSION['pemesanan'])) {
    $_SESSION['pemesanan'] = [];
}

// ---------------- SIMPAN DATA KE SESSION & DB ----------------
if (!empty($data) && !empty($data['nama_depan']) && !empty($data['nama_belakang']) && !empty($data['no_hp'])) {

    // simpan ke session dulu (simpan versi mentah)
    $_SESSION['pemesanan'][] = $data;
    $new_index = count($_SESSION['pemesanan']) - 1;

    // sambung DB
    $mysqli = db_connect($db_host, $db_user, $db_pass, $db_name);
    if ($mysqli) {
        // ambil field dengan fallback agar tidak memasukkan '' ke kolom DATE/TIME
        $nama_depan    = trim($data['nama_depan']);
        $nama_belakang = trim($data['nama_belakang']);
        $no_hp         = trim($data['no_hp']);
        $asal          = trim($data['asal'] ?? '');
        $kode_asal     = trim($data['kode_asal'] ?? '');
        $tujuan        = trim($data['tujuan'] ?? '');
        $kode_tujuan   = trim($data['kode_tujuan'] ?? '');
        $maskapai      = trim($data['maskapai'] ?? '');
        $tgl_pergi     = trim($data['tgl_pergi'] ?? '');
        $jam_berangkat = trim($data['jam_berangkat'] ?? '');
        // fallback tgl_tiba/jam_tiba jika kosong
        $tgl_tiba      = (!empty($data['tgl_tiba'])) ? trim($data['tgl_tiba']) : $tgl_pergi;
        $jam_tiba      = (!empty($data['jam_tiba'])) ? trim($data['jam_tiba']) : $jam_berangkat;
        $kelas         = trim($data['kelas'] ?? '');

        // Jika tanggal kosong, beri fallback ke hari ini (atau sesuaikan kebijakan)
        if (empty($tgl_pergi)) {
            $tgl_pergi = date('Y-m-d');
        }
        if (empty($jam_berangkat)) {
            $jam_berangkat = '00:00:00';
        }
        if (empty($tgl_tiba)) {
            $tgl_tiba = $tgl_pergi;
        }
        if (empty($jam_tiba)) {
            $jam_tiba = $jam_berangkat;
        }

        // validasi numerik
        $harga = (isset($data['harga']) && is_numeric($data['harga'])) ? (float)$data['harga'] : 0.0;
        $dewasa = (isset($data['dewasa']) && is_numeric($data['dewasa'])) ? (int)$data['dewasa'] : 0;
        $anak = (isset($data['anak']) && is_numeric($data['anak'])) ? (int)$data['anak'] : 0;

        $list = [];

// Dewasa
if (!empty($data['dewasa'])) {
    for ($i = 1; $i <= (int)$data['dewasa']; $i++) {
        if (!empty($data['nama_depan_traveler_dewasa'][$i])) {
            $titel = $data['titel_dewasa'][$i] ?? '';
            $nd = $data['nama_depan_traveler_dewasa'][$i] ?? '';
            $nb = $data['nama_belakang_traveler_dewasa'][$i] ?? '';
            $list[] = "$titel $nd $nb (Dewasa)";
        }
    }
}

// Anak
if (!empty($data['anak'])) {
    for ($j = 1; $j <= (int)$data['anak']; $j++) {
        if (!empty($data['nama_depan_traveler_anak'][$j])) {
            $titel = $data['titel_anak'][$j] ?? '';
            $nd = $data['nama_depan_traveler_anak'][$j] ?? '';
            $nb = $data['nama_belakang_traveler_anak'][$j] ?? '';
            $list[] = "$titel $nd $nb (Anak)";
        }
    }
}

$nama_penumpang = implode("\n", $list); 


        // HITUNG DURASI (jam & menit) dan buat string untuk disimpan
        $durasi_jam = 0; $durasi_menit = 0; $durasi_str = '';
        try {
            $s = new DateTime($tgl_pergi . ' ' . $jam_berangkat);
            $e = new DateTime($tgl_tiba . ' ' . $jam_tiba);
            // jika end < start, tambahkan hari berulang sampai end >= start
            while ($e < $s) {
                $e->modify('+1 day');
            }
            $iv = $s->diff($e);
            $durasi_jam = ($iv->days * 24) + $iv->h;
            $durasi_menit = $iv->i;
            $durasi_str = $durasi_jam . ' jam ' . $durasi_menit . ' menit';
            // juga perbarui tgl_tiba jika kita menambahkan hari ke $e
            $tgl_tiba = $e->format('Y-m-d');
            $jam_tiba = $e->format('H:i:s');
        } catch (Exception $ex) {
            $durasi_str = '0 jam 0 menit';
        }

        // Prepared statement (18 params now including durasi)
        $sql = "INSERT INTO data_pemesanan 
(nama_depan, nama_belakang, no_hp, asal, kode_asal, tujuan, kode_tujuan, maskapai, 
 tgl_pergi, jam_berangkat, tgl_tiba, jam_tiba, kelas, harga, dewasa, anak, durasi, nama_penumpang, created_at)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
if ($stmt = $mysqli->prepare($sql)) {

    $stmt->bind_param("sssssssssssssiisss",
        $nama_depan,
        $nama_belakang,
        $no_hp,
        $asal,
        $kode_asal,
        $tujuan,
        $kode_tujuan,
        $maskapai,
        $tgl_pergi,
        $jam_berangkat,
        $tgl_tiba,
        $jam_tiba,
        $kelas,
        $harga,
        $dewasa,
        $anak,
        $durasi_str, 
        $nama_penumpang
    );

    if ($stmt->execute()) {
        $insert_id = $stmt->insert_id;
        $_SESSION['pemesanan'][$new_index]['_db_id'] = $insert_id;
        $_SESSION['pemesanan'][$new_index]['nama_penumpang'] = $nama_penumpang;
        $_SESSION['pemesanan'][$new_index]['durasi'] = $durasi_str;
        $_SESSION['pemesanan'][$new_index]['tgl_tiba'] = $tgl_tiba;
        $_SESSION['pemesanan'][$new_index]['jam_tiba'] = $jam_tiba;

    } else {
        echo "<pre>DB execute error: " . htmlspecialchars($stmt->error) . "</pre>";
    }

    $stmt->close();

} else {
    echo "<pre>DB prepare error: " . htmlspecialchars($mysqli->error) . "</pre>";
}


        $mysqli->close();
    } else {
        // koneksi DB gagal — tulis log tapi jangan fatal
        echo "<pre>Gagal koneksi DB. Periksa konfigurasi koneksi.</pre>";
    }
}

// ---------------- HAPUS DATA VIA AJAX ----------------
if (isset($_POST['ajax_hapus_index'])) {
    $hapus_index = intval($_POST['ajax_hapus_index']);
    if (isset($_SESSION['pemesanan'][$hapus_index])) {

        // jika ada id DB, hapus juga
        if (!empty($_SESSION['pemesanan'][$hapus_index]['_db_id'])) {
    $db_id = intval($_SESSION['pemesanan'][$hapus_index]['_db_id']);
    $mysqli = db_connect($db_host, $db_user, $db_pass, $db_name);
    if ($mysqli) {
        // HAPUS DATA 100% DARI DATABASE
        $del_sql = "DELETE FROM data_pemesanan WHERE id_pemesan = ?";
        
        if ($del_stmt = $mysqli->prepare($del_sql)) {
            $del_stmt->bind_param('i', $db_id);
            $del_stmt->execute();
            $del_stmt->close();
        } else {
            error_log("DB delete prepare error: " . $mysqli->error);
        }

        $mysqli->close();
    }
}


        unset($_SESSION['pemesanan'][$hapus_index]);
        $_SESSION['pemesanan'] = array_values($_SESSION['pemesanan']);
        echo 'success';
    } else {
        echo 'error: index tidak valid';
    }
    exit;
}

// ---------------- ambil list untuk ditampilkan ----------------
$pemesanan_list = $_SESSION['pemesanan'];

?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Data Pemesanan</title>
    <link rel="stylesheet" href="../css/ceklagi.css">
</head>
<body>

<h2>DATA PEMESANAN TIKET</h2>
<table class="horizontal">
    <thead>
        <tr>
            <th>Nama Pemesan</th>
            <th>No HP</th>
            <th>Nama Penumpang</th>
            <th>Asal</th>
            <th>Tujuan</th>
            <th>Maskapai</th>
            <th>Tanggal Pergi</th>
            <th>Tanggal Tiba</th>
            <th>Durasi</th>
            <th>Kelas</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pemesanan_list as $index => $data_item):
            if (empty($data_item['nama_depan']) || empty($data_item['nama_belakang'])) continue;

            // safe tanggal untuk tampilan (session sudah diperbarui saat insert)
            $tgl_pergi_display = $data_item['tgl_pergi'] ?? '';
            $jam_berangkat_display = $data_item['jam_berangkat'] ?? '';
            $tgl_tiba_display = $data_item['tgl_tiba'] ?? $tgl_pergi_display;
            $jam_tiba_display = $data_item['jam_tiba'] ?? $jam_berangkat_display;

            // durasi: prioritas dari session['durasi'] jika ada, jika tidak hitung
            $durasi_display = $data_item['durasi'] ?? '';
            if (empty($durasi_display)) {
                // hitung fallback (sama logic: tambahkan hari sampai end >= start)
                try {
                    if (!empty($tgl_pergi_display) && !empty($jam_berangkat_display) && !empty($tgl_tiba_display) && !empty($jam_tiba_display)) {
                        $s = new DateTime($tgl_pergi_display . ' ' . $jam_berangkat_display);
                        $e = new DateTime($tgl_tiba_display . ' ' . $jam_tiba_display);
                        while ($e < $s) $e->modify('+1 day');
                        $iv = $s->diff($e);
                        $durasi_display = (($iv->days*24)+$iv->h) . ' jam ' . $iv->i . ' menit';
                    } else {
                        $durasi_display = '0 jam 0 menit';
                    }
                } catch (Exception $ex) {
                    $durasi_display = '0 jam 0 menit';
                }
            }

            // build nama penumpang: coba decode dari nama_penumpang (JSON) di session
            $list_penumpang = "";
            if (!empty($data_item['nama_penumpang'])) {
                $pj = json_decode($data_item['nama_penumpang'], true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    foreach (['dewasa','anak'] as $grp) {
                        if (!empty($pj[$grp]) && is_array($pj[$grp])) {
                            foreach ($pj[$grp] as $p) {
                                $list_penumpang .= htmlspecialchars(trim(($p['titel'] ?? '') . ' ' . ($p['nama_depan'] ?? '') . ' ' . ($p['nama_belakang'] ?? ''))) . ' (' . ucfirst($grp) . ')<br>';
                            }
                        }
                    }
                } else {
                    // fallback: tampilkan raw
                    $list_penumpang = htmlspecialchars($data_item['nama_penumpang']);
                }
            } else {
                // fallback ke struktur input lama di session (jika ada)
                if(!empty($data_item['dewasa'])){
                    for($i=1; $i <= (int)$data_item['dewasa']; $i++){
                        if(!empty($data_item['nama_depan_traveler_dewasa'][$i])){
                            $list_penumpang .= htmlspecialchars(($data_item['titel_dewasa'][$i] ?? '') . " " . ($data_item['nama_depan_traveler_dewasa'][$i] ?? '') . " " . ($data_item['nama_belakang_traveler_dewasa'][$i] ?? '') . " (Dewasa)") . "<br>";
                        }
                    }
                }
                if(!empty($data_item['anak'])){
                    for($j=1; $j <= (int)$data_item['anak']; $j++){
                        if(!empty($data_item['nama_depan_traveler_anak'][$j])){
                            $list_penumpang .= htmlspecialchars(($data_item['titel_anak'][$j] ?? '') . " " . ($data_item['nama_depan_traveler_anak'][$j] ?? '') . " " . ($data_item['nama_belakang_traveler_anak'][$j] ?? '') . " (Anak)") . "<br>";
                        }
                    }
                }
            }
        ?>
        <tr>
            <td><?= htmlspecialchars($data_item['nama_depan'] . ' ' . $data_item['nama_belakang']) ?></td>
            <td><?= htmlspecialchars($data_item['no_hp'] ?? '') ?></td>
            <td><?= $list_penumpang ?></td>
            <td><?= htmlspecialchars($data_item['asal'] ?? '') ?> (<?= htmlspecialchars($data_item['kode_asal'] ?? '') ?>)</td>
            <td><?= htmlspecialchars($data_item['tujuan'] ?? '') ?> (<?= htmlspecialchars($data_item['kode_tujuan'] ?? '') ?>)</td>
            <td><?= htmlspecialchars($data_item['maskapai'] ?? '') ?></td>
            <td><?= htmlspecialchars($tgl_pergi_display) ?> - <?= htmlspecialchars($jam_berangkat_display) ?></td>
            <td><?= htmlspecialchars($tgl_tiba_display) ?> - <?= htmlspecialchars($jam_tiba_display) ?></td>
            <td><?= htmlspecialchars($durasi_display) ?></td>
            <td><?= htmlspecialchars($data_item['kelas'] ?? '') ?></td>
            <td>Rp <?= number_format($data_item['harga'] ?? 0,0,',','.') ?></td>
            <td>
                <a href="index.php" class="btn edit">Edit</a>
                <button type="button" class="btn hapus" data-index="<?= $index ?>">Hapus</button>
                <?php if(!empty($data_item['_db_id'])): ?>
                    <div style="font-size:0.8em;color:#666">DB id: <?= intval($data_item['_db_id']) ?></div>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<form action="konfirmasi.php" method="post">
    <?php foreach ($pemesanan_list as $data_item): ?>
        <?php if (empty($data_item['nama_depan'])) continue; ?>
        <?php foreach ($data_item as $key => $value): ?>
            <?php if ($key === '_db_id') : ?>
                <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= intval($value) ?>">
            <?php elseif (is_array($value)): ?>
                <?php foreach ($value as $k => $v): ?>
                    <input type="hidden" name="<?= htmlspecialchars($key) ?>[<?= htmlspecialchars($k) ?>]" value="<?= htmlspecialchars($v) ?>">
                <?php endforeach; ?>
            <?php else: ?>
                <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endforeach; ?>
    <div class="btn-container">
        <button type="submit" class="btn-lanjut">Lanjutkan</button>
    </div>
</form>

<script>
document.querySelectorAll('.btn.hapus').forEach(button => {
    button.addEventListener('click', function() {
        if (!confirm('Yakin ingin menghapus data ini?')) return;
        const row = this.closest('tr');
        const index = this.dataset.index;

        fetch('', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: 'ajax_hapus_index=' + encodeURIComponent(index)
        })
        .then(res=>res.text())
        .then(res=>{
            if(res.trim()=='success') row.remove();
            else alert('Gagal hapus: '+res);
        })
        .catch(err=>{
            console.error(err);
            alert('Terjadi kesalahan jaringan.');
        });
    });
});
</script>

</body>
</html>
