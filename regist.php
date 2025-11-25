<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
// =========================
//  KONEKSI DATABASE
// =========================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "242229_";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$error = "";

// =========================
//  PROSES REGISTER
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $wa       = trim($_POST['wa']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    // cek password
    if ($password !== $confirm) {
        $error = "Kata sandi tidak sama!";
    } else {

        // cek apakah email sudah ada
        $cek = $conn->prepare("SELECT id FROM daftar WHERE email=?");
        $cek->bind_param("s", $email);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $error = "Email sudah digunakan!";
        } else {
            // hash password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // simpan ke database
            $q = $conn->prepare("
    INSERT INTO daftar (nama, username, email, wa, password, provider) 
    VALUES (?, ?, ?, ?, ?, 'local')
");
$q->bind_param("sssss", $nama, $username, $email, $wa, $hash);

if ($q->execute()) {
    header("Location: index.php?register=success");
    exit;
} else {
    $error = "Gagal menyimpan ke database: " . $conn->error;
}

        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar</title>

    <link rel="stylesheet" href="../css/regist.css">
</head>
<body>

<div class="overlay">
    <div class="modal-box">

        <button onclick="window.location.href='index.php'" class="close-btn">✕</button>

        <h2 class="title">Daftar</h2>
        <p class="subtitle">Masukkan informasi pendaftaran yang valid.</p>

        <?php if (!empty($error)) : ?>
            <div class="alert error"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="row-2">
                <div>
                    <label class="label">Nama lengkap</label>
                    <input type="text" name="nama" class="input" required>
                </div>

                <div>
                    <label class="label">Username</label>
                    <input type="text" name="username" class="input" required>
                </div>
            </div>

            <div>
                <label class="label">Alamat email</label>
                <input type="email" name="email" class="input" required>
            </div>

            <div>
                <label class="label">Nomor WhatsApp</label>
                <div class="wa-box">
                    <div class="wa-prefix">
                        🇮🇩 <span>+62</span>
                    </div>
                    <input type="text" name="wa" class="input" required>
                </div>
            </div>

            <div class="row-2">
                <div>
                    <label class="label">Kata sandi</label>
                    <input type="password" name="password" class="input" required>
                </div>

                <div>
                    <label class="label">Konfirmasi kata sandi</label>
                    <input type="password" name="confirm" class="input" required>
                </div>
            </div>

            <div class="checkbox-box">
                <input type="checkbox" required>
                <p>Saya setuju dengan <span class="highlight">Syarat dan Ketentuan</span> serta <span class="highlight">Kebijakan Privasi</span>.</p>
            </div>

            <div class="row-2">
                <button class="submit-btn">Daftar</button>
                <button type="button" class="login-btn" onclick="window.location.href='login.php'">Login</button>
            </div>

        </form>

        <div class="social-row">

            <form action="google-login.php" method="GET">
                <button class="google-btn">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="social-logo">
                    Google
                </button>
            </form>

            <form action="facebook-login.php" method="GET">
                <button class="fb-btn">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/51/Facebook_f_logo_%282019%29.svg" class="social-logo">
                    Facebook
                </button>
            </form>

            <form action="apple-login.php" method="GET">
                <button class="apple-btn">
                    <img src="https://cdn-icons-png.flaticon.com/512/0/747.png" class="social-logo">
                    Apple
                </button>
            </form>

        </div>

    </div>
</div>

</body>
</html>
