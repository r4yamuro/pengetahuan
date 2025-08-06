<?php
session_start();
include 'koneksi_carousel.php';

// Pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../navbar/beranda.php';</script>";
    exit;
}

// Periksa apakah ID disediakan
if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='kelola_carousel.php';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil nama file gambar sebelum hapus
$stmt = $conn->prepare("SELECT gambar FROM tbl_carousel WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href='kelola_carousel.php';</script>";
    exit;
}

$data = $result->fetch_assoc();
$gambar_path = "uploads/" . $data['gambar'];
$stmt->close();

// Hapus data dari database
$stmt = $conn->prepare("DELETE FROM tbl_carousel WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Hapus file gambar jika ada
    if (file_exists($gambar_path)) {
        unlink($gambar_path);
    }

    echo "<script>alert('Data berhasil dihapus!'); window.location.href='kelola_carousel.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data.'); window.location.href='kelola_carousel.php';</script>";
}

$stmt->close();
?>
