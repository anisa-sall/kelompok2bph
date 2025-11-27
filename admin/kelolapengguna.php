<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Pengguna</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="icon" type="logomotor" href="../logomotor.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet"/>
  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background: linear-gradient(to right, rgba(21, 64, 255, 1), #d5ddffff);
    }
    .sidebar {
      background-color: #fff;
      box-shadow: 2px 0 10px rgba(0,0,0,0.05);
      height: 100vh;
    }
    .nav-link {
      color: #333;
      font-weight: 500;
      margin-bottom: 5px;
      border-radius: 5px;
    }
    .nav-link:hover, .nav-link.active {
      background-color: #e9ecef;
    }
    .text-purple {
      color: #9e57af !important;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-dark px-4 d-flex justify-content-between">
  <span class="navbar-brand mb-0 h1 text-white"><i class="bi bi-people-fill me-2"></i>Kelola Pengguna</span>
  <!-- <a href="../logout.php" class="btn btn-light btn-sm fw-semibold text-purple"> -->
  </a>
</nav>

<div class="container-fluid">
  <div class="row">

    <div class="col-md-2 sidebar p-3">
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="../dashboard.php"><i class="bi bi-house-door-fill"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="kelolabooking.php"><i class="bi bi-list-check"></i> Kelola Booking</a></li>
        <li class="nav-item"><a class="nav-link" href="kelolaservice.php"><i class="bi bi-tools"></i> Kelola Service</a></li>
        <li class="nav-item"><a class="nav-link active" href="kelolapengguna.php"><i class="bi bi-people-fill"></i> Data Pengguna</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>

    <div class="col-md-10 p-4">
      <div class="card p-4">
        <h4 class="mb-4">Daftar Pengguna</h4>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($result)) : ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['id_role']) ?></td>
              </tr>
              <?php endwhile; ?>
              <?php if (mysqli_num_rows($result) === 0) : ?>
              <tr>
                <td colspan="4" class="text-center">Belum ada pengguna.</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
