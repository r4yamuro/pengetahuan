<?php
include '../login/koneksi.php';

// Ambil data dari form
$judul     = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];
$jenis     = $_POST['jenis'];

// Lokasi direktori penyimpanan file
$uploadDir = "upload/";
$namaFileAsli = basename($_FILES["file"]["name"]);
$namaFileSimpan = time() . "_" . $namaFileAsli;
$targetFile = $uploadDir . $namaFileSimpan;

// Tentukan ekstensi file
$fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

// Jenis file yang diizinkan per kategori
$allowedTypes = [
  'video'   => ['mp4', 'mov'],
  'tulisan' => ['pdf', 'docx', 'pptx'],
  'gambar'  => ['jpg', 'jpeg', 'png'],
  'excel'   => ['xls', 'xlsx']
];

// Periksa apakah jenis valid
if (!isset($allowedTypes[$jenis]) || !in_array($fileType, $allowedTypes[$jenis])) {
  echo "<script>alert('Jenis file tidak didukung untuk kategori $jenis!'); window.history.back();</script>";
  exit;
}

// Proses upload
if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
  $query = "INSERT INTO tbl_pengetahuan (judul, deskripsi, jenis, nama_file, file_path)
            VALUES (?, ?, ?, ?, ?)";
  
  $stmt = $conn->prepare($query);
  $stmt->bind_param("sssss", $judul, $deskripsi, $jenis, $namaFileAsli, $targetFile);
  
  if ($stmt->execute()) {
    echo "<script>alert('File berhasil diupload!'); window.location.href='pengetahuan_ombudsman.php';</script>";
  } else {
    echo "Gagal menyimpan ke database: " . $stmt->error;
  }

  $stmt->close();
} else {
  echo "Gagal mengupload file.";
}
?>