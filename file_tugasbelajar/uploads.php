<?php
include '../login/koneksi.php';

// Ambil data dari form
$judul     = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];

// Lokasi direktori penyimpanan file
$uploadDir = "upload/";
$namaFileAsli = basename($_FILES["file"]["name"]);
$namaFileSimpan = time() . "_" . $namaFileAsli;
$targetFile = $uploadDir . $namaFileSimpan;

// Tentukan ekstensi file
$fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

$allowedExtensions = ['mp4', 'mov', 'pdf', 'docx', 'pptx', 'jpg', 'jpeg', 'png', 'xls', 'xlsx'];
if (!in_array($fileType, $allowedExtensions)) {
    echo "<script>alert('Jenis file tidak didukung!'); window.history.back();</script>";
    exit;
}

// Proses upload
if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
  $query = "INSERT INTO tbl_tugasbelajar (judul, deskripsi, nama_file, file_path)
            VALUES (?, ?, ?, ?, ?)";
  
  $stmt = $conn->prepare($query);
  $stmt->bind_param("sssss", $judul, $deskripsi, $namaFileAsli, $targetFile);
  
  if ($stmt->execute()) {
    echo "<script>alert('File berhasil diupload!'); window.location.href='daftar_file_tugasbelajar.php';</script>";
  } else {
    echo "Gagal menyimpan ke database: " . $stmt->error;
  }

  $stmt->close();
} else {
  echo "Gagal mengupload file.";
}
?>