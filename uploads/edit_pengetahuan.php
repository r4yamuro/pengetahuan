<?php
include '../login/koneksi.php';
session_start();
date_default_timezone_set('Asia/Jakarta');

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Cek parameter ID
if (!isset($_GET['id'])) {
    header("Location: pengetahuan_ombudsman.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data lama
$stmt = $conn->prepare("SELECT * FROM tbl_pengetahuan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href='pengetahuan_ombudsman.php';</script>";
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kantor     = $_POST['kantor_ombudsman'];
    $unit       = $_POST['unit_kerja'];
    $pemilik    = $_POST['pemilik'];
    $jabatan    = $_POST['jabatan'];
    $judul      = $_POST['judul'];
    $deskripsi  = $_POST['deskripsi'];
    $tanggal    = date('Y-m-d H:i:s');
    $file_path  = $data['file_path']; // default: file lama

    // Jika user upload file baru
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = basename($_FILES["file"]["name"]);
        $file_path = $target_dir . time() . "_" . $file_name;
        move_uploaded_file($_FILES["file"]["tmp_name"], $file_path);
    }

    // Update ke database
    $stmt = $conn->prepare("UPDATE tbl_pengetahuan SET kantor_ombudsman=?, unit_kerja=?, pemilik=?, jabatan=?, judul=?, deskripsi=?, tanggal_upload=?, file_path=? WHERE id=?");
    $stmt->bind_param("ssssssssi", $kantor, $unit, $pemilik, $jabatan, $judul, $deskripsi, $tanggal, $file_path, $id);


    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil diperbarui'); window.location.href='pengetahuan_ombudsman.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Pengetahuan Ombudsman</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-warning text-dark">
      <h5 class="mb-0">Edit Pengetahuan Ombudsman</h5>
    </div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Kantor Ombudsman</label>
          <input type="text" class="form-control" name="kantor_ombudsman" required value="<?= htmlspecialchars($data['kantor_ombudsman'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Unit Kerja</label>
          <input type="text" class="form-control" name="unit_kerja" required value="<?= htmlspecialchars($data['unit_kerja'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Pemilik</label>
          <input type="text" class="form-control" name="pemilik" required value="<?= htmlspecialchars($data['pemilik'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Jabatan</label>
          <input type="text" class="form-control" name="jabatan" required value="<?= htmlspecialchars($data['jabatan'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Judul</label>
          <input type="text" class="form-control" name="judul" required value="<?= htmlspecialchars($data['judul']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <textarea class="form-control" name="deskripsi" rows="3" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Ganti File (Opsional)</label>
          <input type="file" class="form-control" name="file">
          <?php if (!empty($data['file_path'])): ?>
            <small class="text-muted">File saat ini: <a href="<?= $data['file_path'] ?>" target="_blank">Lihat File</a></small>
          <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="pengetahuan_ombudsman.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
