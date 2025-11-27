<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="icon" type="logomotor" href="logomotor.png">
  <title>Login</title>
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
        background-color: rgba(21, 64, 255, 1);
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
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Login</h2>
    <?php
      session_start();
      if (isset($_SESSION['error'])) {
          echo "<p style='color:red; text-align:center;'>{$_SESSION['error']}</p>";
          unset($_SESSION['error']);
      }
    ?>
    <form action="login.php" method="POST">
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit">Masuk</button>
    </form>
    <div class="footer">
        Belum memiliki akun? <a href="register.php">Register</a>
    </div>
  </div>
</body>
</html>
