<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "registrasi"; // Ganti jika nama database kamu berbeda

$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
