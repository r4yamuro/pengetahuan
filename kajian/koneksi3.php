<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "file_kajian";

// Membuat koneksi dengan nama $koneksi2
$koneksi3 = new mysqli($host, $user, $pass, $db);

// Periksa koneksi
if ($koneksi3->connect_error) {
    die("Koneksi gagal: " . $koneksi3->connect_error);
}
?>
