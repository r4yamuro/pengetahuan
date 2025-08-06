<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../login/koneksi.php';

// Redirect jika belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}

// Ambil data user jika belum lengkap atau foto tidak valid
if (
    !isset($_SESSION['fullname']) ||
    !isset($_SESSION['instansi']) ||
    !isset($_SESSION['foto']) ||
    empty($_SESSION['foto']) ||
    !file_exists(__DIR__ . '/' . $_SESSION['foto'])
) {
    $id = $_SESSION['user_id'];
    $query = mysqli_prepare($conn, "SELECT fullname, instansi, foto_profil FROM tbl_registrasi WHERE id = ?");
    mysqli_stmt_bind_param($query, "i", $id);
    mysqli_stmt_execute($query);
    mysqli_stmt_bind_result($query, $fullname, $instansi, $foto_profil);
    mysqli_stmt_fetch($query);
    mysqli_stmt_close($query);

    $relative_path = "../navbar/uploads/" . $foto_profil;
    $real_path = realpath(__DIR__ . "/../navbar/uploads/" . $foto_profil);

    $_SESSION['fullname'] = $fullname;
    $_SESSION['instansi'] = $instansi;
    $_SESSION['foto'] = (!empty($foto_profil) && file_exists($real_path))
        ? $relative_path
        : "../navbar/uploads/default.png";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda</title>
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
  </style>
</head>
<body>

<nav class="navbar navbar-light shadow-sm justify-content-end px-4">
  <div class="d-flex align-items-center">
    <div class="text-end me-3">
      <div class="fw-semibold"><?= htmlspecialchars($_SESSION['fullname']) ?></div>
      <div class="text-muted" style="font-size: 0.85rem;"><?= htmlspecialchars($_SESSION['instansi']) ?></div>
    </div>
    <a href="profil.php">
      <img src="<?= htmlspecialchars($_SESSION['foto']) ?>" alt="User Avatar" class="rounded-circle" width="40" height="40">
    </a>
  </div>
</nav>


<!-- Sidebar -->
<div id="sidebar-wrapper">
  <div class="sidebar-heading fw-bold px-3 pt-4">Menu</div>
  <div class="list-group list-group-flush">
    <a href="../navbar/beranda.php" class="list-group-item list-group-item-action"><i class="bi bi-house-door"></i> BERANDA</a>
    <a href="../navbar/tentang_AMAN.php" class="list-group-item list-group-item-action"><i class="bi bi-info-circle"></i> TENTANG AMAN</a>
    <a href="../uploads/pengetahuan_ombudsman.php" class="list-group-item list-group-item-action"><i class="bi bi-journal-text"></i> PENGETAHUAN OMBUDSMAN</a>
    <a href="../uploads/pengetahuan_ombudsman.php?filter=video" class="list-group-item list-group-item-action submenu">• Video</a>
    <a href="../uploads/pengetahuan_ombudsman.php?filter=tulisan" class="list-group-item list-group-item-action submenu">• Tulisan</a>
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

<!-- Konten Utama -->
<div class="content-wrapper">
  <!-- Konten di sini -->
   <div class="flex-grow-1">
    <div id="page-content-wrapper" class="p-3">
      <div id="carouselSorotan" class="carousel slide mb-5" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <a href="https://ombudsman.go.id/news/r/-ombudsman-ri-perkuat-pengawasan-program-makan-bergizi-gratis" target="_blank">
              <img src="pak yeka.jpeg" class="d-block w-100" alt="KEPAU Episode 05">
            </a>
          </div>
          <div class="carousel-item">
            <a href="https://example.com/studi-teknologi-hijau" target="_blank">
              <img src="background.jpg" class="d-block w-100" alt="Studi Teknologi Hijau">
            </a>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselSorotan" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselSorotan" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>

      <section class="text-center my-5">
        <h3 class="fw-bold mb-4">SOROTAN PENGETAHUAN</h3>
        <div class="d-flex justify-content-center mb-3">
          <div class="underline" style="width: 60px; height: 3px; background-color: #0d6efd;"></div>
        </div>
        <div class="row justify-content-center">
          <div class="col-md-4 mb-4">
            <a href="konten_terbaru.php" class="text-decoration-none">
              <div class="card shadow-sm border-0 position-relative">
                <div class="position-absolute top-0 start-0 m-3 badge bg-light text-primary fw-bold">NEW</div>
                <div class="card-body text-white text-start" style="background: rgba(0,123,255,0.85); height: 200px; background-image: url('keyboard.jpg'); background-size: cover; background-blend-mode: multiply;">
                  <h4 class="fw-bold">KONTEN TERBARU</h4>
                </div>
                <div class="card-footer text-center fw-semibold text-dark">KONTEN TERBARU</div>
              </div>
            </a>
          </div>

          <div class="col-md-4 mb-4">
            <a href="konten_terpopuler.php" class="text-decoration-none">
              <div class="card shadow-sm border-0 position-relative opacity-50">
                <div class="position-absolute top-0 start-0 m-3 badge bg-light text-secondary fw-bold"><i class="bi bi-hand-thumbs-up"></i></div>
                <div class="card-body text-dark text-start" style="background: rgba(240,240,240,0.85); height: 200px; background-image: url('keyboard.jpg'); background-size: cover; background-blend-mode: lighten;">
                  <h4 class="fw-bold">POPULER</h4>
                </div>
                <div class="card-footer text-center fw-semibold text-dark">POPULER</div>
              </div>
            </a>
          </div>
        </div>
      </section>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
