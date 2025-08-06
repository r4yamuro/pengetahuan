<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pengetahuan ombudsman";

// Membuat koneksi
$conn1 = new mysqli($host, $user, $pass, $db);

// Periksa koneksi
if ($conn1->connect_error) {
    die("Koneksi gagal: " . $conn1->connect_error);
}
?>
