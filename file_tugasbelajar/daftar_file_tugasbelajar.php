<?php
include '../login/koneksi.php'; // koneksi user

session_start();
$username = $_SESSION['username'] ?? '';
$role = $_SESSION['role'] ?? '';

// Cek login
if (!$username) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='../login.php';</script>";
    exit;
}

// Ambil profil
$profil = null;
if ($username) {
    $stmt = $conn->prepare("SELECT * FROM tbl_registrasi WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $profil = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Ambil filter dan search
$search = trim($_GET['search'] ?? '');
$filter = $_GET['filter'] ?? 'all';

// Query data
if ($role === 'user') {
    $sql = "SELECT * FROM tbl_tugasbelajar WHERE username = ?";
    if (!empty($search)) {
        $sql .= " AND (judul LIKE CONCAT('%', ?, '%') OR deskripsi LIKE CONCAT('%', ?, '%'))";
    }
    $sql .= " ORDER BY uploaded_at DESC";
    
    $stmt = $conn->prepare($sql);
    if (!empty($search)) {
        $stmt->bind_param("sss", $username, $search, $search);
    } else {
        $stmt->bind_param("s", $username);
    }
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Admin bisa melihat semua
    $sql = "SELECT * FROM tbl_tugasbelajar WHERE 1";
    if (!empty($search)) {
        $sql .= " AND (judul LIKE '%$search%' OR deskripsi LIKE '%$search%')";
    }
    $sql .= " ORDER BY uploaded_at DESC";
    $result = $conn->query($sql);
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tugas Belajar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f7fa;
      margin: 0;
      padding: 0;
    }
    #sidebar-wrapper {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 250px;
      background-color: #f8f9fa;
      border-right: 1px solid #dee2e6;
      overflow-y: auto;
      z-index: 1030;
    }
    .content-wrapper {
      margin-left: 250px;
      padding: 20px;
      width: calc(100% - 250px);
    }
    .list-group-item {
      border: none;
      font-weight: 500;
    }
    .list-group-item.active,
    .list-group-item:hover {
      background-color: #e0f0ff;
      color: #0d6efd;
    }
    .submenu {
      padding-left: 30px;
      font-size: 0.95rem;
      color: #495057;
    }
    .navbar {
      border-bottom: 1px solid #dee2e6;
    }
    .card-body video,
    .card-body a {
      width: 100%;
      margin-top: 10px;
      display: block;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div id="sidebar-wrapper">
  <div class="sidebar-heading fw-bold px-3 pt-4">Menu</div>
  <div class="list-group list-group-flush">
    <a href="../navbar/beranda.php" class="list-group-item list-group-item-action"><i class="bi bi-house-door"></i> BERANDA</a>
    <a href="../navbar/tentang_AMAN.php" class="list-group-item list-group-item-action"><i class="bi bi-info-circle"></i> TENTANG AMAN</a>
    <a href="../uploads/pengetahuan_ombudsman.php" class="list-group-item list-group-item-action"><i class="bi bi-journal-text"></i> PENGETAHUAN OMBUDSMAN</a>
    <a href="?filter=video" class="list-group-item list-group-item-action submenu">• Video</a>
    <a href="?filter=tulisan" class="list-group-item list-group-item-action submenu">• Tulisan</a>
    <a href="../kajian/daftar_file_kajian.php" class="list-group-item list-group-item-action">KAJIAN (INVESTIGASI SISTEMIK)</a>
    <a href="#" class="list-group-item list-group-item-action"><i class="bi bi-lightbulb"></i> INOVASI</a>
    <a href="#" class="list-group-item list-group-item-action"><i class="bi bi-bar-chart"></i> INFOGRAFIK</a>
    <a href="#" class="list-group-item list-group-item-action">PENILAIAN OMBUDSMAN</a>
    <a href="#" class="list-group-item list-group-item-action submenu">• Hasil PPM</a>
    <a href="#" class="list-group-item list-group-item-action submenu">• Hasil Kepatuhan</a>
    <a href="#" class="list-group-item list-group-item-action">LAPORAN MASYARAKAT</a>
    <a href="#" class="list-group-item list-group-item-action submenu">• Hasil LAHP</a>
    <a href="#" class="list-group-item list-group-item-action submenu">• Hasil Rekomendasi</a>
    <a href="#" class="list-group-item list-group-item-action">LITERASI</a>
    <a href="#" class="list-group-item list-group-item-action submenu">• Akademis</a>
    <a href="#" class="list-group-item list-group-item-action submenu">• Non-akademis</a>
    <a href="../navbar/Opini.php" class="list-group-item list-group-item-action">OPINI</a>
    <a href="#" class="list-group-item list-group-item-action">PENGALAMAN INSAN</a>
    <a href="../file_tugasbelajar/daftar_file_tugasbelajar.php" class="list-group-item list-group-item-action">TUGAS BELAJAR</a>
    <a href="#" class="list-group-item list-group-item-action"><i class="bi bi-shield-check"></i> PENGETAHUAN REGULASI</a>
    <a href="#" class="list-group-item list-group-item-action"><i class="bi bi-person-badge"></i> NARASUMBER</a>
    <a href="#" class="list-group-item list-group-item-action"><i class="bi bi-question-circle"></i> FAQ</a>
    <a href="#" class="list-group-item list-group-item-action submenu">• Penyelesaian Laporan</a>
    <a href="#" class="list-group-item list-group-item-action submenu">• Pencegahan Maladministrasi</a>
    <a href="#" class="list-group-item list-group-item-action">KMORI - AI</a>
    <a href="../login/login.php" class="list-group-item list-group-item-action text-danger"><i class="bi bi-box-arrow-right"></i> LOGOUT</a>
  </div>
</div>

<!-- Konten -->
<div class="content-wrapper">
  <nav class="navbar navbar-light bg-white shadow-sm justify-content-end px-4" style="position: sticky; top: 0; z-index: 1020;">
    <div class="d-flex align-items-center">
      <div class="text-end me-3">
        <div class="fw-semibold">
          <?= htmlspecialchars($_SESSION['fullname']) ?>
          <span class="badge bg-<?= ($_SESSION['role'] === 'admin') ? 'danger' : 'secondary' ?> ms-1">
            <?= strtoupper($_SESSION['role']) ?>
          </span>
        </div>
        <div class="text-muted" style="font-size: 0.85rem;">
          <?= htmlspecialchars($_SESSION['instansi']) ?>
        </div>
      </div>
      <a href="../navbar/profil.php">
        <img src="<?= htmlspecialchars($_SESSION['foto'] ?? 'avatar.jpg') ?>" 
             alt="User Avatar" class="rounded-circle" width="40" height="40">
      </a>
    </div>
  </nav>

  <h4 class="mt-4">Tugas Belajar</h4>

  <!-- Search & Upload -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <form method="GET" action="daftar_file_tugasbelajar.php" class="d-flex" style="gap: 10px;">
      <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
      <input type="text" name="search" class="form-control" placeholder="Cari pengetahuan..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
    <a href="form_upload.php" class="btn btn-primary"><i class="bi bi-upload"></i> Upload Tugas</a>
  </div>

  <!-- Tabel -->
  <div class="table-responsive">
  <table class="table table-bordered align-middle">
    <thead class="table-light">
      <tr>
        <th>No</th>
        <th>Kantor Ombudsman</th>
        <th>Unit Kerja</th>
        <th>Pemilik</th>
        <th>Jabatan</th>
        <th>Judul</th>
        <th>Deskripsi</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['kantor_ombudsman'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['unit_kerja'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['pemilik'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['jabatan'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['deskripsi']) ?></td>
            <td><?= htmlspecialchars($row['uploaded_at']) ?></td>
            <td>
              <div class="btn-group" role="group">
                <a href="<?= $row['file_path'] ?>" class="btn btn-success btn-sm" target="_blank" title="Lihat"><i class="bi bi-eye"></i></a>
                <a href="edit_tugasbelajar.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-square"></i></a>
                <a href="hapus_tugasbelajar.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i></a>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="10" class="text-center">Tidak ada data ditemukan.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</div>

</body>
</html>
