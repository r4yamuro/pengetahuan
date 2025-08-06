<?php
session_start();
include '../login/koneksi.php';

// Pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses ditolak.'); window.location.href='../navbar/beranda.php';</script>";
    exit;
}

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='kelola_carousel.php';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil data dari database
$stmt = $conn->prepare("SELECT * FROM tbl_carousel WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href='kelola_carousel.php';</script>";
    exit;
}

$data = $result->fetch_assoc();
$stmt->close();

// Proses update jika ada submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $link  = $_POST['link'];

    // Cek jika admin ingin mengubah gambar
    if (!empty($_FILES['gambar']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);

        $gambar_baru = time() . '_' . basename($_FILES['gambar']['name']);
        $target_file = $target_dir . $gambar_baru;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($file_type, $allowed_types)) {
            echo "<script>alert('Format gambar tidak didukung!'); window.history.back();</script>";
            exit;
        }

        // Upload file baru
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
            // Hapus gambar lama
            $gambar_lama = "uploads/" . $data['gambar'];
            if (file_exists($gambar_lama)) unlink($gambar_lama);

            // Update data dengan gambar baru
            $stmt = $conn->prepare("UPDATE tbl_carousel SET judul=?, link=?, gambar=? WHERE id=?");
            $stmt->bind_param("sssi", $judul, $link, $gambar_baru, $id);
        } else {
            echo "<script>alert('Gagal upload gambar.');</script>";
            exit;
        }
    } else {
        // Update data tanpa ganti gambar
        $stmt = $conn->prepare("UPDATE tbl_carousel SET judul=?, link=? WHERE id=?");
        $stmt->bind_param("ssi", $judul, $link, $id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location.href='kelola_carousel.php';</script>";
    } else {
        echo "Gagal memperbarui: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Carousel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h3>Edit Carousel</h3>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="judul" class="form-label">Judul</label>
      <input type="text" name="judul" id="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>" required>
    </div>
    <div class="mb-3">
      <label for="link" class="form-label">Link</label>
      <input type="text" name="link" id="link" class="form-control" value="<?= htmlspecialchars($data['link']) ?>">
    </div>
    <div class="mb-3">
      <label for="gambar" class="form-label">Gambar (kosongkan jika tidak ingin diganti)</label><br>
      <img src="uploads/<?= htmlspecialchars($data['gambar']) ?>" width="150" class="mb-2"><br>
      <input type="file" name="gambar" id="gambar" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="kelola_carousel.php" class="btn btn-secondary">Batal</a>
  </form>
</body>
</html>
