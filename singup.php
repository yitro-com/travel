<?php
// register.php
// Konfigurasi database — ubah sesuai lingkunganmu
$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = '';
$db_name = 'your_database_name';

// Sambung ke DB (mysqli)
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_errno) {
    die("Koneksi DB gagal: " . $mysqli->connect_error);
}

// Inisialisasi variabel untuk menampilkan error / sukses
$errors = [];
$success = false;

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil & sanitize input dasar
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone_code = trim($_POST['phone_code'] ?? '+62');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $agree = isset($_POST['agree']) ? true : false;

    // Validasi sisi server
    if ($fullname === '') $errors[] = "Nama lengkap harus diisi.";
    if ($username === '') $errors[] = "Username harus diisi.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";
    if ($phone_number === '' || !preg_match('/^[0-9]{6,15}$/', $phone_number)) $errors[] = "Nomor WhatsApp tidak valid (6-15 digit tanpa spasi).";
    if (strlen($password) < 8) $errors[] = "Kata sandi minimal 8 karakter.";
    if ($password !== $password_confirm) $errors[] = "Konfirmasi kata sandi tidak cocok.";
    if (!$agree) $errors[] = "Anda harus menyetujui Syarat dan Ketentuan.";

    // Cek username/email unik jika belum ada error
    if (empty($errors)) {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Username atau email sudah terdaftar.";
        }
        $stmt->close();
    }

    // Simpan ke DB jika lulus validasi
    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $mysqli->prepare("INSERT INTO users (fullname, username, email, phone_code, phone_number, password_hash) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt === false) {
            $errors[] = "Kesalahan DB: " . $mysqli->error;
        } else {
            $stmt->bind_param('ssssss', $fullname, $username, $email, $phone_code, $phone_number, $password_hash);
            if ($stmt->execute()) {
                $success = true;
                // opsional: redirect ke halaman login
                // header('Location: login.php'); exit;
            } else {
                $errors[] = "Gagal menyimpan data: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Daftar</title>
<link rel="stylesheet" href="../css/singup.css">
</head>
<body>
<div class="modal" role="dialog" aria-labelledby="title-register" aria-modal="true">
  <!-- contoh menggunakan image yang ada -->
  <img class="header-img" src="/mnt/data/5cc62725-3b48-49be-b846-f6d2e18deb6e.png" alt="sample" />
  <h1 id="title-register">Daftar</h1>
  <p class="lead">Masukkan informasi pendaftaran yang valid.</p>

  <!-- tampilkan pesan error atau sukses -->
  <?php if (!empty($errors)): ?>
    <div class="error">
      <ul style="margin:0;padding-left:18px">
      <?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
      <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="success">Pendaftaran berhasil. Silakan masuk menggunakan kredensial Anda.</div>
  <?php endif; ?>

  <!-- Form -->
  <form id="registerForm" method="post" novalidate>
    <div class="form-row">
      <div class="field">
        <label>Nama lengkap</label>
        <input type="text" name="fullname" placeholder="Nama lengkap" value="<?= isset($fullname) ? htmlspecialchars($fullname) : '' ?>" required>
      </div>
      <div class="field">
        <label>Username</label>
        <input type="text" name="username" placeholder="Username" value="<?= isset($username) ? htmlspecialchars($username) : '' ?>" required>
      </div>
    </div>

    <div class="field" style="margin-bottom:16px">
      <label>Alamat email</label>
      <input type="email" name="email" placeholder="Alamat email" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>
    </div>

    <div class="field" style="margin-bottom:16px">
      <label>Nomor WhatsApp</label>
      <div class="phone-wrapper">
        <select name="phone_code" class="phone-code" aria-label="kode negara">
          <option value="+62" <?= (isset($phone_code) && $phone_code=='+62')? 'selected':'' ?>>🇮🇩 +62</option>
          <option value="+1" <?= (isset($phone_code) && $phone_code=='+1')? 'selected':'' ?>>🇺🇸 +1</option>
          <option value="+44" <?= (isset($phone_code) && $phone_code=='+44')? 'selected':'' ?>>🇬🇧 +44</option>
        </select>
        <input type="text" name="phone_number" placeholder="+62" value="<?= isset($phone_number) ? htmlspecialchars($phone_number) : '' ?>" required>
      </div>
    </div>

    <div class="form-row">
      <div class="field">
        <label>Kata sandi</label>
        <div class="pw-wrap">
          <input id="password" type="password" name="password" placeholder="Kata sandi" required>
          <button type="button" class="eye" data-target="password">👁️</button>
        </div>
      </div>
      <div class="field">
        <label>Konfirmasi kata sandi</label>
        <div class="pw-wrap">
          <input id="password_confirm" type="password" name="password_confirm" placeholder="Konfirmasi kata sandi" required>
          <button type="button" class="eye" data-target="password_confirm">👁️</button>
        </div>
      </div>
    </div>

    <div class="checkbox-row">
      <input id="agree" type="checkbox" name="agree" <?= (isset($agree) && $agree)?'checked':'' ?>>
      <label for="agree" class="small">Saya setuju dengan <a href="#" class="accent">Syarat dan Ketentuan</a> dan <a href="#" class="accent">Kebijakan Pribadi</a>.</label>
    </div>

    <div style="margin-top:8px">
      <button type="submit" class="btn">Daftar</button>
    </div>
<script src="assets/js/register.js"></script>
</body>
</html>