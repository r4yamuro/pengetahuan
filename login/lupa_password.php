<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';

    if (!$email) {
        echo "<script>alert('Email harus diisi!'); window.history.back();</script>";
        exit;
    }

    $stmt = mysqli_prepare($koneksi, "SELECT id FROM tbl_registrasi WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        $token = bin2hex(random_bytes(16));
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $update = mysqli_prepare($koneksi, "UPDATE tbl_registrasi SET reset_token = ?, token_expiry = ? WHERE id = ?");
        mysqli_stmt_bind_param($update, "ssi", $token, $expiry, $user['id']);
        mysqli_stmt_execute($update);

        $resetLink = "http://localhost/reset_password.php?token=$token";

        echo "<script>alert('Link reset telah dikirim ke email Anda. (Simulasi)');</script>";
        echo "<div style='text-align:center; margin-top:20px; font-family:sans-serif;'>Klik link berikut untuk reset password:<br><a href='$resetLink'>$resetLink</a></div>";
    } else {
        echo "<script>alert('Email tidak ditemukan!'); window.history.back();</script>";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lupa Password</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f2f2f2;
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
        }

        .form-container {
            background-color: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
        }

        input[type="email"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            background-color: #005bff;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #005bff;
        }

        .back-link {
            text-align: center;
            margin-top: 15px;
        }

        .back-link a {
            color: #333;
            text-decoration: none;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Lupa Password</h2>
        <form method="POST" action="">
            <label for="email">Email:</label>
            <input type="email" name="email" required>
            <button type="submit">Kirim Link Reset</button>
        </form>
        <div class="back-link">
            <a href="login.php">← Kembali ke Login</a>
        </div>
    </div>
</body>
</html>
