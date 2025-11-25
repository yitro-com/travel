<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

/* Koneksi langsung ke database */
$conn = new mysqli("localhost", "root", "", "242229_");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    /* ===============================
    CEK ADMIN + USER (TABEL daftar)
    =============================== */
    $sql = "
    SELECT 
        id,
        nama,
        email,
        password,
        '' AS username,
        '' AS provider,
        'admin' AS role
    FROM admins 
    WHERE email = ?

    UNION

    SELECT 
        id,
        nama,
        email,
        password,
        username,
        provider,
        'user' AS role
    FROM daftar 
    WHERE email = ?
";


    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $email);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if (!$data) {
        $error = "Email tidak ditemukan!";
    } else {

        if (!password_verify($password, $data['password'])) {
            $error = "Password salah!";
        } else {

            if ($data['role'] === "admin") {

                $_SESSION['admin'] = [
                    "id"    => $data["id"],
                    "email" => $data["email"],
                    "nama"  => $data["nama"]
                ];

                header("Location: admin_dashboard.php");
                exit;
            }

            if ($data['role'] === "user") {

                $_SESSION['user'] = [
                    "id"       => $data["id"],
                    "email"    => $data["email"],
                    "username" => $data["username"],
                    "nama"     => $data["nama"],
                    "provider" => $data["provider"]
                ];

                header("Location: index.php?welcome=1");
                exit;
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
    <title>Login</title>

    <link rel="stylesheet" href="../css/login.css">
</head>
<body>

<div class="overlay">
    <div class="modal-box">

        <button onclick="window.location.href='index.php'" class="close-btn">✕</button>

        <h2>Login</h2>

        <!-- Pesan Error -->
        <?php if ($error): ?>
            <div class="error-box"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST">

            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required>

            <label>Kata Sandi</label>
            <input type="password" name="password" placeholder="Masukkan kata sandi" required>

            <button type="submit" class="login-btn">Masuk</button>
        </form>

        <div class="separator">Atau Login Menggunakan</div>

        <button class="google-btn">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="social-logo">
            Google
        </button>

        <button class="fb-btn">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/51/Facebook_f_logo_%282019%29.svg/2048px-Facebook_f_logo_%282019%29.svg.png" class="social-logo">
            Facebook
        </button>

        <button class="apple-btn">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNw7QG9ltH125HUWoX0GoIi5_d3zGvmJc2zg&s" class="social-logo">
            Apple
        </button>

        <p class="register-text">
            Belum punya akun? <a href="regist.php">Daftar sekarang</a>.
        </p>

    </div>
</div>

</body>
</html>
