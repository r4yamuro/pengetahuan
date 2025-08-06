<?php
session_start();
include '../login/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header('Location: ../login/login.php');
  exit;
}

$query = "SELECT id, judul, gambar, link FROM tbl_carousel ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Carousel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

  <h2 class="mb-4">Kelola Carousel</h2>

  <div class="d-flex justify-content-between mb-3">
    <a href="beranda.php" class="btn btn-secondary">← Kembali ke Beranda</a>
    <a href="tambah_carousel.php" class="btn btn-success">+ Tambah Slide</a>
  </div>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>#</th>
        <th>Judul</th>
        <th>Link</th>
        <th>Gambar</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['judul']) ?></td>
          <td><a href="<?= htmlspecialchars($row['link']) ?>" target="_blank">Lihat</a></td>
          <td><img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="" width="100"></td>
          <td>
            <a href="edit_carousel.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="hapus_carousel.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus slide ini?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</body>
</html>
