<?php
session_start();
include '../login/koneksi.php';
date_default_timezone_set('Asia/Jakarta');

// Ambil username dari session
$username = $_SESSION['username'] ?? '';

// Cek jika user belum login
if (empty($username)) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kantor    = $_POST['kantor_ombudsman'];
    $unit      = $_POST['unit_kerja'];
    $pemilik   = $_POST['pemilik'];
    $jabatan   = $_POST['jabatan'];
    $judul     = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $jenis     = $_POST['jenis'];
    $tanggal   = date('Y-m-d H:i:s');

    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir);

    $file_name = basename($_FILES["file"]["name"]);
    $file_simpan = time() . "_" . $file_name;
    $target_file = $target_dir . $file_simpan;

    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = [
        'video'   => ['mp4', 'mov'],
        'tulisan' => ['pdf', 'docx', 'pptx'],
    ];

    if (!isset($allowed_types[$jenis]) || !in_array($file_type, $allowed_types[$jenis])) {
        echo "<script>alert('Jenis file tidak didukung untuk kategori $jenis!'); window.history.back();</script>";
        exit;
    }

    if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO tbl_pengetahuan 
            (kantor_ombudsman, unit_kerja, pemilik, jabatan, judul, deskripsi, jenis, tanggal_upload, file_path, nama_file, username) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssss", $kantor, $unit, $pemilik, $jabatan, $judul, $deskripsi, $jenis, $tanggal, $target_file, $file_name, $username);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        echo "<script>alert('File berhasil diupload!'); window.location.href='pengetahuan_ombudsman.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal mengupload file!'); window.history.back();</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Upload Pengetahuan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Upload Pengetahuan Ombudsman</h5>
    </div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Kantor Ombudsman</label>
          <input type="text" class="form-control" name="kantor_ombudsman" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Unit Kerja</label>
          <input type="text" class="form-control" name="unit_kerja" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Pemilik</label>
          <input type="text" class="form-control" name="pemilik" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Jabatan</label>
          <input type="text" class="form-control" name="jabatan" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Judul</label>
          <input type="text" class="form-control" name="judul" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <textarea class="form-control" name="deskripsi" rows="3" required></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Jenis</label>
          <select class="form-select" name="jenis" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="video">Video</option>
            <option value="tulisan">Tulisan</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">File</label>
          <input type="file" class="form-control" name="file" required>
        </div>
        <button type="submit" class="btn btn-success">Upload</button>
        <a href="pengetahuan_ombudsman.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
