<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - AMAN</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-image: url('background.jpg'); /* Ganti sesuai file */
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

    .login-container {
      display: flex;
      width: 850px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      overflow: hidden;
    }

    .left {
      background-color: #f6f9ff;
      width: 45%;
      padding: 40px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .left img {
      width: 80px;
      margin-bottom: 15px;
    }

    .left h1 {
      color: #0044cc;
      font-size: 28px;
    }

    .left p {
      font-size: 14px;
      color: #333;
    }

    .right {
      width: 55%;
      padding: 40px 30px;
    }

    .right h2 {
      font-size: 24px;
      color: #222;
      margin-bottom: 10px;
    }

    .right p {
      font-size: 14px;
      margin-bottom: 20px;
      color: #666;
    }

    label {
      font-weight: bold;
      font-size: 14px;
      margin-top: 15px;
      display: block;
    }

    input[type="text"],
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
      margin-top: 20px;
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

    .forgot {
      margin-top: 10px;
      font-size: 13px;
      text-align: right;
    }

    .forgot a {
      color: #005bff;
      text-decoration: none;
    }

    .remember {
      margin-top: 10px;
      font-size: 13px;
    }

    @media (max-width: 768px) {
      .login-container {
        flex-direction: column;
        width: 90%;
      }

      .left, .right {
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

  <!-- Kontainer Login -->
<div class="login-container">
  <div class="left">
    <img src="logo_aman-removebg-preview (1).png" alt="Logo AMAN">
    <h1>AMAN</h1>
    <p>APLIKASI MANAJEMEN PENGETAHUAN</p>
  </div>

  <div class="right">
    <h2>Login</h2>
    <p>Silakan login untuk melanjutkan</p>

    <form action="proses_login1.php" method="POST">
      <label for="role">Role</label>
      <select name="role" id="role" style="width: 100%; padding: 10px; margin-bottom: 15px;" required>
        <option value="">-- Pilih Role --</option>
        <option value="admin">Admin</option>
        <option value="user">User</option>
      </select>

      <label for="username">Username</label>
      <input type="text" name="username" id="username" style="width: 100%; padding: 10px; margin-bottom: 15px;" required>

      <label for="password">Password</label>
      <input type="password" name="password" id="password" style="width: 100%; padding: 10px; margin-bottom: 15px;" required>

      <div class="remember" style="margin-bottom: 15px;">
        <input type="checkbox" name="remember" id="remember">
        <label for="remember">Ingat saya</label>
      </div>

      <button type="submit" style="width: 100%; padding: 10px;">MASUK</button>

      <div class="forgot" style="margin-top: 5px;">
        <a href="lupa_password.php">Lupa kata sandi?</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>