<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi - AMAN</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-image: url('background.jpg'); /* Ganti sesuai file background Anda */
      background-size: cover;
      background-position: center;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
    }

    .logo-ombudsman {
      position: absolute;
      top: 20px;
      right: 20px;
      width: 80px;
    }

    .card {
      display: flex;
      width: 900px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      overflow: hidden;
    }

    .card-left {
      background-color: #f6f9ff;
      width: 45%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
      text-align: center;
    }

    .card-left img {
      width: 80px;
      margin-bottom: 15px;
    }

    .card-left h1 {
      color: #0044cc;
      font-size: 28px;
    }

    .card-left p {
      font-size: 14px;
      margin-top: 5px;
      color: #333;
    }

    .card-right {
      width: 55%;
      padding: 40px 30px;
    }

    .card-right h2 {
      font-size: 22px;
      margin-bottom: 10px;
      color: #222;
    }

    .card-right p {
      margin-bottom: 20px;
      font-size: 14px;
      color: #555;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      font-size: 14px;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    button {
      width: 100%;
      padding: 12px;
      margin-top: 25px;
      background-color: #005bff;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    button:hover {
      background-color: #0041cc;
    }

    .login-link {
      margin-top: 15px;
      text-align: center;
      font-size: 14px;
    }

    .login-link a {
      color: #005bff;
      text-decoration: none;
    }

    @media (max-width: 768px) {
      .card {
        flex-direction: column;
        width: 90%;
      }

      .card-left,
      .card-right {
        width: 100%;
      }

      .logo-ombudsman {
        width: 60px;
        top: 10px;
        right: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- Logo Ombudsman -->
  <img src="ombudsman-removebg-preview.png" alt="Logo Ombudsman" class="logo-ombudsman">

  <!-- Kontainer Form Registrasi -->
  <div class="card">
  <div class="card-left">
    <img src="logo_aman-removebg-preview (1).png" alt="Logo AMAN">
    <h1>AMAN</h1>
    <p>APLIKASI MANAJEMEN PENGETAHUAN</p>
  </div>

  <div class="card-right">
    <h2>Registrasi</h2>
    <p>Silakan isi data di bawah ini untuk membuat akun.</p>

    <form action="proses_registrasi.php" method="POST">
      <label for="role">Role</label>
      <select name="role" id="role" required style="width: 100%; padding: 10px; margin-bottom: 15px;">
        <option value="">-- Pilih Role --</option>
        <option value="admin">Admin</option>
        <option value="user">User</option>
      </select>

      <label for="fullname">Nama Lengkap</label>
      <input type="text" name="fullname" id="fullname" required>

      <label for="username">Username</label>
      <input type="text" name="username" id="username" required>

      <label for="instansi">Instansi</label>
      <input type="text" name="instansi" id="instansi" required>

      <label for="email">Email</label>
      <input type="email" name="email" id="email" required>

      <label for="password">Password</label>
      <input type="password" name="password" id="password" required>

      <button type="submit">Daftar</button>
    </form>

    <div class="login-link">
      Sudah punya akun? <a href="login.php">Masuk di sini</a>
    </div>
  </div>
</div>

</body>
</html>
