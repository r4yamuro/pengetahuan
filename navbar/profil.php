<?php
session_start();
include '../login/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = $conn->query("SELECT * FROM tbl_registrasi WHERE id = '$user_id'");
$user = $query->fetch_assoc();

$foto = $user['foto_profil'] ?? '';
$foto_file = basename($foto); // fix di sini

$foto_path = "uploads/" . $foto_file;
$foto_tersedia = (!empty($foto_file) && file_exists(__DIR__ . "/uploads/" . $foto_file));
?>
<!DOCTYPE html>
<html>
<head>
  <title>Profil <?= htmlspecialchars($user['fullname']) ?></title>
  <style>
    body {
      font-family: Arial;
      background: #eef;
      padding: 40px;
    }
    .container {
      background: #fff;
      max-width: 500px;
      margin: auto;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
    }
    img {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 20px;
    }
    .btn {
      display: inline-block;
      margin: 10px 5px;
      padding: 10px 20px;
      background-color: #007bff;
      color: white;
      text-decoration: none;
      border-radius: 6px;
    }
    .btn:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Selamat Datang, <?= htmlspecialchars($user['fullname']) ?></h2>

    <?php if ($foto_tersedia): ?>
      <img src="<?= htmlspecialchars($foto_path) ?>" alt="Foto Profil">
    <?php else: ?>
      <p><em>Belum upload foto profil</em></p>
    <?php endif; ?>

    <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
    <p><strong>Instansi:</strong> <?= htmlspecialchars($user['instansi']) ?></p>

    <br><br>
    <a href="ubah_foto.php" class="btn">Ubah Foto Profil</a>
    <a href="beranda.php" class="btn">Beranda</a>
  </div>
</body>
</html>
