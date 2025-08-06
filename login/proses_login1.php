<?php
session_start();
include 'koneksi.php'; // Pastikan file ini menginisialisasi $conn (mysqli)

// Jalankan hanya jika metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form dengan validasi fallback
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? '';

    // Query untuk cek keberadaan user berdasarkan username dan role
    $stmt = $conn->prepare("SELECT * FROM tbl_registrasi WHERE username = ? AND role = ?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika user ditemukan
    if ($row = $result->fetch_assoc()) {
        // Verifikasi password
        if (password_verify($password, $row['password'])) {
            // Set session
            $_SESSION['user_id']  = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = $row['role'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['instansi'] = $row['instansi'];
            $_SESSION['foto']     = $row['foto_profil'] ?? 'default-avatar.png';

            // Redirect sesuai peran
            if ($row['role'] === 'admin') {
                header("Location: ../navbar/beranda.php");
                exit;
            } elseif ($row['role'] === 'user') {
                header("Location: ../navbar/beranda.php");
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
