<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$conn = new mysqli("localhost", "root", "", "242229_");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "
        SELECT id, nama, email, password, 'admin' AS role 
        FROM admins 
        WHERE email = ?

        UNION
        
        SELECT id, nama, email, password, 'user' AS role 
        FROM daftar 
        WHERE email = ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $error = "Email tidak ditemukan!";
    } else {
        $data = $result->fetch_assoc();

        // CEK PASSWORD HASH
        if (!password_verify($password, $data['password'])) {
            $error = "Password salah!";
        } else {

            // SIMPAN SESSION
            $_SESSION['user'] = [
                "id"    => $data['id'],
                "nama"  => $data['nama'],
                "email" => $data['email'],
            ];

            // ADMIN
            if ($data['role'] === "admin") {
                header("Location: admin_dashboard.php");
                exit;
            }

            // USER
            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
