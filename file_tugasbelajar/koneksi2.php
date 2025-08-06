<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "file_tugas_belajar";

// Membuat koneksi dengan nama $koneksi2
$conn2 = new mysqli($host, $user, $pass, $db);

// Periksa koneksi
if ($conn2->connect_error) {
    die("Koneksi gagal: " . $conn2->connect_error);
}
?>
