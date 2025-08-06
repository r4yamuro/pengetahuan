<?php
session_start();
include 'koneksi3.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: nyoba.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $role);

    if ($stmt->execute()) {
        echo "<script>alert('User berhasil ditambahkan'); window.location='tambah_user.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan user'); history.back();</script>";
    }
}
?>

<h3>Tambah User Baru</h3>
<form method="POST">
  <label>Username:</label><br>
  <input name="username" required><br><br>
  <label>Password:</label><br>
  <input name="password" required><br><br>
  <label>Role:</label><br>
  <select name="role" required>
    <option value="admin">Admin</option>
    <option value="user">User</option>
  </select><br><br>
  <button type="submit">Tambah</button>
</form>

<p><a href="admin_dashboard.php">Kembali ke Dashboard</a></p>
