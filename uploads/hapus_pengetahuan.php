<?php
include '../login/koneksi.php'; // koneksi untuk tabel pengetahuan

session_start();

// Validasi parameter
$id = $_GET['id'] ?? '';
if (!$id || !is_numeric($id)) {
    echo "<script>alert('ID tidak valid.'); window.location.href='pengetahuan_ombudsman.php';</script>";
    exit;
}

// Ambil data file sebelum dihapus
$sqlSelect = "SELECT file_path FROM tbl_pengetahuan WHERE id = ?";
$stmtSelect = $conn->prepare($sqlSelect);
$stmtSelect->bind_param("i", $id);
$stmtSelect->execute();
$result = $stmtSelect->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Data tidak ditemukan.'); window.location.href='pengetahuan_ombudsman.php';</script>";
    exit;
}

$fileData = $result->fetch_assoc();
$filePath = $fileData['file_path'];

// Hapus data dari database
$sqlDelete = "DELETE FROM tbl_pengetahuan WHERE id = ?";
$stmtDelete = $conn->prepare($sqlDelete);
$stmtDelete->bind_param("i", $id);

if ($stmtDelete->execute()) {
    // Jika file ada, hapus juga file fisik dari server
    if (!empty($filePath) && file_exists($filePath)) {
        unlink($filePath);
    }

    echo "<script>alert('Data berhasil dihapus.'); window.location.href='pengetahuan_ombudsman.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data.'); window.location.href='pengetahuan_ombudsman.php';</script>";
}
?>
