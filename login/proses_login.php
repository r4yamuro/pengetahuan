<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    echo "<script>alert('Username dan password wajib diisi'); window.history.back();</script>";
    exit;
}

// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db = "registrasi";

$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data user
$stmt = $koneksi->prepare("SELECT id, username, password, fullname, email, instansi, foto_profil FROM tbl_registrasi WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $db_username, $db_password, $fullname, $email, $instansi, $foto_profil);
    $stmt->fetch();

    if (password_verify($password, $db_password)) {
        $_SESSION['user_id'] = $id;
        $_SESSION['username'] = $db_username;
        $_SESSION['fullname'] = $fullname;
        $_SESSION['email'] = $email;
        $_SESSION['instansi'] = $instansi;

        // Pastikan ada default jika foto kosong
        if (!empty($foto_profil) && file_exists("../navbar/uploads/" . $foto_profil)) {
            $_SESSION['foto'] = "../navbar/uploads/" . $foto_profil;
        } else {
            $_SESSION['foto'] = "../navbar/uploads/default.png"; // pastikan file default.png tersedia
        }

        header("Location: ../navbar/beranda.php");
        exit;
    }
}

echo "<script>alert('Username atau password salah'); window.history.back();</script>";
?>


<?php
session_start();
include 'koneksi.php'; // ganti dengan nama koneksi kamu

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // Cek data dari database
    $stmt = $conn->prepare("SELECT * FROM tbl_registrasi WHERE username = ? AND role = ?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika username & role ditemukan
    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = $row['role'];

            // Redirect sesuai role
            if ($row['role'] === 'admin') {
                header("Location: admin_dashboard.php");
                exit;
            } else if ($row['role'] === 'user') {
                header("Location: user_dashboard.php");
                exit;
            } else {
                echo "<script>alert('Role tidak dikenali'); history.back();</script>";
            }
        } else {
            echo "<script>alert('Password salah'); history.back();</script>";
        }
    } else {
        echo "<script>alert('Akun tidak ditemukan'); history.back();</script>";
    }
}
?>
