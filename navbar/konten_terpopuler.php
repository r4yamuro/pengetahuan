<?php
// Koneksi ke dua database
$conn = mysqli_connect("localhost", "root", "", "registrasi");
$conn = mysqli_connect("localhost", "root", "", "registrasi");
$conn = mysqli_connect("localhost", "root", "", "registrasi");

if (!$conn || !$conn || !$conn) {
    die("Koneksi ke database gagal.");
}

$data = [];

// Ambil data populer dari database pengetahuan ombudsman
$res1 = mysqli_query($conn, "SELECT id, judul, file_path, tanggal_upload, view_count FROM tbl_pengetahuan ORDER BY view_count DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($res1)) {
    $data[] = [
        "judul" => $row["judul"],
        "tanggal" => $row["tanggal_upload"],
        "view" => $row["view_count"],
        "id" => $row["id"],
        "file" => $row["file_path"],
        "jenis_db" => "registrasi",
        "sumber" => "pengetahuan"
    ];
}

// Ambil data populer dari database tugas belajar
$res2 = mysqli_query($conn, "SELECT id, nama_file, file_path, uploaded_at, view_count FROM tbl_tugasbelajar ORDER BY view_count DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($res2)) {
    $data[] = [
        "judul" => $row["nama_file"],
        "tanggal" => $row["uploaded_at"],
        "view" => $row["view_count"],
        "id" => $row["id"],
        "file" => $row["file_path"],
        "jenis_db" => "registrasi",
        "sumber" => "tugasbelajar"
    ];
}

// Ambil data populer dari database kajian
$res2 = mysqli_query($conn, "SELECT id, nama_file, file_path, uploaded_at, view_count FROM tbl_kajian ORDER BY view_count DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($res2)) {
    $data[] = [
        "judul" => $row["nama_file"],
        "tanggal" => $row["uploaded_at"],
        "view" => $row["view_count"],
        "id" => $row["id"],
        "file" => $row["file_path"],
        "jenis_db" => "registrasi",
        "sumber" => "tugasbelajar"
    ];
}

// Urutkan semua data berdasarkan view count
usort($data, fn($a, $b) => $b['view'] <=> $a['view']);
$data = array_slice($data, 0, 10); // ambil top 10 terpopuler
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Konten Terpopuler</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
  <h3 class="mb-4 text-center">Konten Terpopuler</h3>
  <div class="mb-3">
      <a href="../navbar/beranda.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left-circle"></i> Kembali ke Beranda
      </a>
    </div>
  <table class="table table-bordered table-striped">
    <thead class="table-light text-center">
      <tr>
        <th>No.</th>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Jumlah View</th>
        <th>Jenis Database</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($data as $i => $row): ?>
      <tr>
        <td class="text-center"><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td><?= date('d F Y', strtotime($row['tanggal'])) ?></td>
        <td class="text-center"><?= $row['view'] ?></td>
        <td><?= $row['jenis_db'] ?></td>
        <td class="text-center">
          <a href="detail_konten.php?sumber=<?= $row['sumber'] ?>&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">
            Detail
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
