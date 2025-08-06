<?php
include 'koneksi.php';

$token = $_GET['token'] ?? '';

if (!$token) {
    echo "Token tidak valid.";
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT id, token_expiry FROM tbl_registrasi WHERE reset_token = ?");
mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($user = mysqli_fetch_assoc($result)) {
    if (strtotime($user['token_expiry']) < time()) {
        echo "Token sudah kedaluwarsa.";
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($new_password !== $confirm_password) {
            echo "<script>alert('Password tidak cocok!');</script>";
        } else {
            $hash = password_hash($new_password, PASSWORD_DEFAULT);
            $update = mysqli_prepare($koneksi, "UPDATE tbl_registrasi SET password = ?, reset_token = NULL, token_expiry = NULL WHERE id = ?");
            mysqli_stmt_bind_param($update, "si", $hash, $user['id']);
            mysqli_stmt_execute($update);

            echo "<script>alert('Password berhasil diubah! Silakan login.'); window.location='login.php';</script>";
            exit;
        }
    }
} else {
    echo "Token tidak valid.";
    exit;
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>
    <h2>Atur Ulang Password</h2>
    <form method="POST" action="">
        <label>Password Baru:</label><br>
        <input type="password" name="new_password" required><br><br>
        <label>Konfirmasi Password:</label><br>
        <input type="password" name="confirm_password" required><br><br>
        <button type="submit">Reset Password</button>
    </form>
</body>
</html>
