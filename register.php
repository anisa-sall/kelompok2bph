<?php
session_start();
require_once 'koneksi.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm_password']);

    if (empty($username) || empty($password) || empty($confirm)) {
        $_SESSION['error'] = "Semua field harus diisi.";
        header("Location: register.php");
        exit;
    }

    if ($password !== $confirm) {
        $_SESSION['error'] = "Konfirmasi password tidak sesuai.";
        header("Location: register.php");
        exit;
    }

    $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($cek, "s", $username);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        $_SESSION['error'] = "Username sudah digunakan.";
        header("Location: register.php");
        exit;
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $default_role_id = 2;

    $insert = mysqli_prepare($conn, "INSERT INTO users (username, password, id_role) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($insert, "ssi", $username, $hashed, $default_role_id);
    $success = mysqli_stmt_execute($insert);

    if ($success) {
        $_SESSION['success'] = "Registrasi berhasil. Silakan login.";
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['error'] = "Registrasi gagal. Silakan coba lagi.";
        header("Location: register.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="icon" type="logomotor" href="logomotor.png">
  <title>Register</title>
  <style>
    body {
        background-color: rgba(216, 220, 255, 1);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .login-container {
        background-color: #fff;
        padding: 30px 40px;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        max-width: 350px;
        width: 100%;
    }
    .login-container h2 {
        text-align: center;
        margin-bottom: 20px;
    }
    .login-container input {
        width: 94%;
        padding: 10px;
        margin: 8px 0 16px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }
    .login-container button {
        width: 100%;
        padding: 10px;
        background-color:  rgba(21, 64, 255, 1);
        border: none;
        color: white;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
    }
    .login-container button:hover {
        background-color: rgba(106, 115, 170, 1);
    }
    .footer {
        margin-top: 15px;
        text-align: center;
        font-size: 14px;
        color: #888;
    }
    .alert {
        text-align: center;
        margin-bottom: 15px;
        padding: 10px;
        border-radius: 6px;
        font-size: 14px;
    }
    .alert-danger {
        background-color: #ffe5e5;
        color: #a94442;
    }
    .alert-success {
        background-color: #e1f3e1;
        color: #3c763d;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Register</h2>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<div class='alert alert-danger'>{$_SESSION['error']}</div>";
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
        echo "<div class='alert alert-success'>{$_SESSION['success']}</div>";
        unset($_SESSION['success']);
    }
    ?>

    <form method="POST" action="register.php">
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required />
        <button type="submit">Daftar</button>
    </form>

    <div class="footer">
        Sudah punya akun? <a href="index.php">Login</a>
    </div>
  </div>
</body>
</html>
