<?php
$conn = mysqli_connect("localhost", "root", "", "registrasi");
$conn = mysqli_connect("localhost", "root", "", "registrasi");
$conn = mysqli_connect("localhost", "root", "", "registrasi");

if (!$conn || !$conn || !$conn) {
    die("Koneksi database gagal.");
}

$data = [];

// Ambil dari database pengetahuan ombudsman
$res1 = mysqli_query($conn, "SELECT id, judul, deskripsi, jenis, file_path, tanggal_upload FROM tbl_pengetahuan ORDER BY tanggal_upload DESC LIMIT 10");
while ($row = mysqli_fetch_assoc($res1)) {
    $data[] = [
        "judul"    => $row["judul"],
        "tanggal"  => $row["tanggal_upload"],
        "jenis_db" => "pengetahuan",
        "id"       => $row["id"],
        "file"     => $row["file_path"],
        "sumber"   => "pengetahuan"
    ];
}

// Ambil dari database tugas belajar
$res2 = mysqli_query($conn, "SELECT id, nama_file, deskripsi, file_path, uploaded_at FROM tbl_tugasbelajar ORDER BY uploaded_at DESC LIMIT 10");
while ($row = mysqli_fetch_assoc($res2)) {
    $data[] = [
        "judul"    => $row["nama_file"],
        "tanggal"  => $row["uploaded_at"],
        "jenis_db" => "tugas belajar",
        "id"       => $row["id"],
        "file"     => $row["file_path"],
        "sumber"   => "tugasbelajar"
    ];
}

// Ambil dari database kajian
$res1 = mysqli_query($conn, "SELECT id, judul, deskripsi, file_path, uploaded_at FROM tbl_kajian ORDER BY uploaded_at DESC LIMIT 10");
while ($row = mysqli_fetch_assoc($res1)) {
    $data[] = [
        "judul"    => $row["judul"],
        "tanggal"  => $row["uploaded_at"],
        "jenis_db" => "kajian",
        "id"       => $row["id"],
        "file"     => $row["file_path"],
        "sumber"   => "kajian"
    ];
}


// Gabung dan urutkan berdasarkan tanggal terbaru
usort($data, fn($a, $b) => strtotime($b['tanggal']) - strtotime($a['tanggal']));
$data = array_slice($data, 0, 10);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Konten Terbaru</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
  <div class="container my-5">
    <h3 class="mb-4 text-center">Konten Terbaru</h3>

    <div class="mb-3">
      <a href="../navbar/beranda.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left-circle"></i> Kembali ke Beranda
      </a>
    </div>

    <table id="kontenTable" class="table table-bordered table-striped">
      <thead class="table-light text-center">
        <tr>
          <th>No.</th>
          <th>Judul</th>
          <th>Tanggal</th>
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
          <td><?= $row['jenis_db'] ?></td>
          <td class="text-center">
            <a href="detail_konten.php?sumber=<?= $row['sumber'] ?>&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-eye"></i> Detail
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Script -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#kontenTable').DataTable();
    });
  </script>
</body>
</html>
