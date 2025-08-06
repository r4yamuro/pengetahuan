<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../login/koneksi.php';

// Validasi admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login/login.php');
    exit;
}

// Ambil data user jika belum lengkap atau file foto tidak ditemukan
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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin - Beranda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body { margin: 0; padding: 0; }
    .navbar { height: 60px; position: sticky; top: 0; z-index: 1000; background-color: #fff; }
    #sidebar-wrapper { min-width: 250px; height: 100vh; background-color: #f8f9fa; border-right: 1px solid #dee2e6; }
    .list-group-item { border: none; font-weight: 500; }
    .list-group-item.active { background-color: #e0f0ff; color: #0d6efd; font-weight: bold; }
    .list-group-item i { margin-right: 8px; }
    .admin-badge { font-size: 0.75rem; padding: 2px 6px; background-color: #dc3545; color: white; border-radius: 4px; margin-left: 5px; }
  </style>
</head>
<body>

<nav class="navbar navbar-light shadow-sm justify-content-end px-4">
  <div class="d-flex align-items-center">
    <div class="text-end me-3">
      <div class="fw-semibold">
        <?= htmlspecialchars($_SESSION['fullname']) ?>
        <span class="admin-badge">ADMIN</span>
      </div>
      <div class="text-muted" style="font-size: 0.85rem;"><?= htmlspecialchars($_SESSION['instansi']) ?></div>
    </div>
    <a href="profil.php">
      <img src="<?= htmlspecialchars($_SESSION['foto']) ?>" alt="User Avatar" class="rounded-circle" width="40" height="40">
    </a>
  </div>
</nav>

<div class="d-flex">
  <div id="sidebar-wrapper">
    <div class="sidebar-heading fw-bold px-3 pt-4">Menu Admin</div>
    <div class="list-group list-group-flush">
      <a href="beranda_admin.php" class="list-group-item list-group-item-action"><i class="bi bi-house-door"></i> DASHBOARD</a>
      <a href="kelola_pengguna.php" class="list-group-item list-group-item-action"><i class="bi bi-people"></i> KELOLA PENGGUNA</a>
      <a href="manajemen_konten.php" class="list-group-item list-group-item-action"><i class="bi bi-folder2-open"></i> MANAJEMEN KONTEN</a>
      <a href="laporan_akses.php" class="list-group-item list-group-item-action"><i class="bi bi-bar-chart-line"></i> LAPORAN AKSES</a>
      <a href="../login/logout.php" class="list-group-item list-group-item-action text-danger"><i class="bi bi-box-arrow-right"></i> LOGOUT</a>
    </div>
  </div>

  <div class="flex-grow-1 p-4">
    <h2 class="fw-bold mb-4">Selamat Datang, <?= htmlspecialchars($_SESSION['fullname']) ?>!</h2>
    <p class="lead">Ini adalah panel admin. Gunakan menu di sebelah kiri untuk mengelola sistem.</p>
    <div class="alert alert-info">
      Anda login sebagai <strong>Administrator</strong>.
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
