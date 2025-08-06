<?php
session_start();

// Ambil data dari form
$role      = $_POST['role']      ?? '';
$username  = $_POST['username']  ?? '';
$password  = $_POST['password']  ?? '';
$fullname  = $_POST['fullname']  ?? '';
$email     = $_POST['email']     ?? '';
$instansi  = $_POST['instansi']  ?? '';
$foto      = $_FILES['foto_profil']['name'] ?? '';

// Validasi input kosong
if (!$role || !$username || !$password || !$fullname || !$email || !$instansi) {
    echo "<script>alert('Semua field wajib diisi.'); window.history.back();</script>";
    exit;
}

// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "registrasi");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Cek apakah username atau email sudah terdaftar
$cek = $koneksi->prepare("SELECT id FROM tbl_registrasi WHERE username = ? OR email = ?");
$cek->bind_param("ss", $username, $email);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    echo "<script>alert('Username atau email sudah terdaftar. Silakan gunakan yang lain.'); window.history.back();</script>";
    exit;
}
$cek->close();

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Proses upload foto profil
$foto_tersimpan = '';
if (!empty($foto)) {
    $uploadDir = "../navbar/uploads/";
    $foto_tersimpan = time() . '_' . basename($foto);
    $target_file = $uploadDir . $foto_tersimpan;

    // Pastikan folder ada
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Upload file
    move_uploaded_file($_FILES["foto_profil"]["tmp_name"], $target_file);
}

// Simpan ke database
$stmt = $koneksi->prepare("INSERT INTO tbl_registrasi (role, username, password, fullname, email, instansi, foto_profil) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $role, $username, $hashed_password, $fullname, $email, $instansi, $foto_tersimpan);

if ($stmt->execute()) {
    echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href = 'login.php';</script>";
} else {
    echo "<script>alert('Registrasi gagal: " . $stmt->error . "'); window.history.back();</script>";
}

$stmt->close();
$koneksi->close();
?>
