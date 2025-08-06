<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../login/koneksi.php';

// Ambil data user dari DB jika data session belum lengkap atau file foto tidak ditemukan
if (
    !isset($_SESSION['fullname']) || 
    !isset($_SESSION['instansi']) || 
    !isset($_SESSION['foto']) || 
    empty($_SESSION['foto']) || 
    !file_exists(__DIR__ . '/' . $_SESSION['foto']) // validasi path relatif
) {
    $id = $_SESSION['user_id'];

    $query = mysqli_prepare($koneksi, "SELECT fullname, instansi, foto_profil FROM tbl_registrasi WHERE id = ?");
    mysqli_stmt_bind_param($query, "i", $id);
    mysqli_stmt_execute($query);
    mysqli_stmt_bind_result($query, $fullname, $instansi, $foto_profil);
    mysqli_stmt_fetch($query);
    mysqli_stmt_close($query);

    // Path relatif dan path file fisik
    $relative_path = "../navbar/uploads/" . $foto_profil;
    $real_path = realpath(__DIR__ . "/../navbar/uploads/" . $foto_profil);

    // Tetapkan session dan validasi file foto
    $_SESSION['fullname'] = $fullname;
    $_SESSION['instansi'] = $instansi;
    $_SESSION['foto'] = (!empty($foto_profil) && file_exists($real_path)) 
        ? $relative_path 
        : "../navbar/uploads/default.png";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Opini</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      margin: 0;
      padding: 0;
    }

    #sidebar-wrapper {
      min-width: 250px;
      height: 100vh;
      background-color: #f8f9fa;
      border-right: 1px solid #dee2e6;
    }

    .list-group-item {
      border: none;
      font-weight: 500;
    }

    .list-group-item.active {
      background-color: #e0f0ff;
      color: #0d6efd;
      font-weight: bold;
    }

    .list-group-item i {
      margin-right: 8px;
    }

    .card-img-top {
      height: 200px;
      object-fit: contain;
      padding: 10px;
    }
  </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div id="sidebar-wrapper">
      <div class="sidebar-heading fw-bold px-3 pt-4">Menu</div>
      <div class="list-group list-group-flush">
        <a href="beranda.php" class="list-group-item list-group-item-action"><i class="bi bi-house-door"></i> BERANDA</a>
        <a href="tentang_AMAN.php" class="list-group-item list-group-item-action"><i class="bi bi-info-circle"></i> TENTANG AMAN</a>
        <a href="../uploads/pengetahuan_ombudsman.php" class="list-group-item list-group-item-action"><i class="bi bi-journal-text"></i> PENGETAHUAN OMBUDSMAN</a>
        <a href="../uploads/pengetahuan_ombudsman.php?filter=video" class="list-group-item list-group-item-action submenu">• Video</a>
        <a href="../uploads/pengetahuan_ombudsman.php?filter=tulisan" class="list-group-item list-group-item-action submenu">• Non Video</a>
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
        <a href="Opini.php" class="list-group-item list-group-item-action">OPINI</a>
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

      <!-- Content Wrapper -->
      <div class="flex-grow-1">
      <!-- Top Navbar -->
      <nav class="navbar navbar-light bg-white shadow-sm justify-content-end px-4">
        <!-- Baru -->
<div class="d-flex align-items-center">
  <div class="text-end me-3">
    <div class="fw-semibold"><?= htmlspecialchars($_SESSION['fullname'] ?? 'Pengguna'); ?></div>
    <div class="text-muted" style="font-size: 0.85rem;"><?= htmlspecialchars($_SESSION['instansi'] ?? ''); ?></div>
  </div>
  <a href="../navbar/profil.php">
    <img src="<?= htmlspecialchars($_SESSION['foto'] ?? 'https://ui-avatars.com/api/?name=User') ?>" 
         alt="User Avatar" class="rounded-circle" width="40" height="40">
  </a>
</div>

      </nav>

  <!-- Konten Data -->
<section id="data-section" class="container mt-5">
  <h3 class="mb-4 text-center">Opini Pengawasan Pelayanan Publik Tahun 2021</h3>
  <p>Terdapat 4 (empat) Kategori Penilaian Opini:</p>

  <div class="table-responsive">
    <table class="table table-bordered text-center">
      <thead class="table-primary">
        <tr>
          <th>Kategori</th>
          <th>Keterangan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><strong>A</strong></td>
          <td>Maladministrasi Rendah dan Kepatuhan Tinggi</td>
        </tr>
        <tr>
          <td><strong>B</strong></td>
          <td>Maladministrasi Sedang dan Kepatuhan Sedang<br>Maladministrasi Rendah dan Kepatuhan Sedang</td>
        </tr>
        <tr>
          <td><strong>C</strong></td>
          <td>Maladministrasi Sedang dan Kepatuhan Rendah<br>Maladministrasi Rendah dan Kepatuhan Rendah</td>
        </tr>
        <tr>
          <td><strong>D</strong></td>
          <td>Maladministrasi Tinggi dan Kepatuhan Rendah<br>Maladministrasi Sangat Tinggi dan Kepatuhan Rendah</td>
        </tr>
      </tbody>
    </table>
  </div>
</section>


  <!-- JavaScript -->
  <script>
    const searchInput = document.getElementById('search-input');
    const cards = document.querySelectorAll('.data-item');

    searchInput.addEventListener('input', () => {
      const keyword = searchInput.value.toLowerCase();
      cards.forEach(card => {
        const title = card.querySelector('h5').innerText.toLowerCase();
        const content = card.innerText.toLowerCase();
        card.style.display = title.includes(keyword) || content.includes(keyword) ? 'block' : 'none';
      });
    });
  </script>

</body>
</html>