<?php
session_start();
include '../login/koneksi.php';

$id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_dir = "uploads/";
    $foto_name = basename($_FILES["foto_profil"]["name"]);
    $target_file = $target_dir . $foto_name;

    // Simpan file
    if (move_uploaded_file($_FILES["foto_profil"]["tmp_name"], $target_file)) {
    // Update database
    $stmt = mysqli_prepare($conn, "UPDATE tbl_registrasi SET foto_profil = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $foto_name, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Update session
    $_SESSION['foto'] = "../navbar/uploads/" . $foto_name;


    echo "<script>alert('Foto berhasil diubah!'); window.location='profil.php';</script>";
} else {
    echo "<script>alert('Gagal mengunggah file.'); window.history.back();</script>";
}

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ubah Foto Profil</title>
    <style>
        body { font-family: Arial; background: #eaeaea; }
        .container { max-width: 400px; margin: auto; background: white; padding: 30px; margin-top: 80px; border-radius: 10px; text-align: center; }
        input[type="file"] { margin-top: 20px; }
        input[type="submit"] {
            margin-top: 20px;
            padding: 10px 25px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Ubah Foto Profil</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="foto_profil" accept="image/*" required>
        <br>
        <input type="submit" value="Upload Foto">
    </form>
</div>
</body>
</html>
