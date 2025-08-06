<?php
session_start();
include '../login/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login/login.php');
    exit;
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $link = $_POST['link'];
    $urutan = $_POST['urutan'];
    $status = $_POST['status'];

    // Handle upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];

    // Buat folder uploads jika belum ada
    $folder = '../uploads/';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $upload_path = $folder . basename($gambar);

    if (move_uploaded_file($tmp_name, $upload_path)) {
        $query = "INSERT INTO tbl_carousel (judul, link, gambar, status, urutan) 
                  VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'ssssi', $judul, $link, $gambar, $status, $urutan);

        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Slide berhasil ditambahkan.";
        } else {
            $pesan = "Gagal menyimpan ke database.";
        }
    } else {
        $pesan = "Upload gambar gagal.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Carousel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h2 class="mb-4">Tambah Slide Carousel</h2>

    <?php if ($pesan) : ?>
        <div class="alert alert-info"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" name="judul" id="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="link" class="form-label">Link</label>
            <input type="url" name="link" id="link" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar</label>
            <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*" required>
        </div>

        <div class="mb-3">
            <label for="urutan" class="form-label">Urutan Tampil</label>
            <input type="number" name="urutan" id="urutan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="kelola_carousel.php" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>
