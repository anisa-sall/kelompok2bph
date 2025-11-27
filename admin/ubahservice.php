<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = (int)$_GET['id'];
$service = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM services WHERE id = $id"));

if (!$service) {
    die("Data tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    mysqli_query($conn, "UPDATE services SET nama_service='$nama', deskripsi='$deskripsi' WHERE id=$id");
    header("Location: kelolaservice.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ubah Service</title>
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
      color: rgba(21, 64, 255, 1)!important;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-dark px-4 d-flex justify-content-between">
  <span class="navbar-brand mb-0 h1 text-white"><i class="bi bi-tools me-2"></i>Ubah Service</span>
  <!-- <a href="../logout.php" class="btn btn-light btn-sm fw-semibold text-purple"> -->
    <!-- <i class="bi bi-box-arrow-right me-1"></i> Logout -->
  </a>
</nav>

<div class="container-fluid">
  <div class="row">

    <div class="col-md-2 sidebar p-3">
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="../dashboard.php"><i class="bi bi-house-door-fill"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="kelolabooking.php"><i class="bi bi-list-check"></i> Kelola Booking</a></li>
        <li class="nav-item"><a class="nav-link active" href="kelolaservice.php"><i class="bi bi-tools"></i> Kelola Service</a></li>
        <li class="nav-item"><a class="nav-link" href="kelolapengguna.php"><i class="bi bi-people-fill"></i> Data Pengguna</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>


    <div class="col-md-10 p-4">
      <div class="card p-4">
        <h4 class="mb-3">Ubah Service</h4>
        <form method="POST">
          <div class="mb-3">
            <label for="nama" class="form-label">Nama Service</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($service['nama_service']) ?>" required>
          </div>
          <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= htmlspecialchars($service['deskripsi']) ?></textarea>
          </div>
          <button type="submit" class="btn btn-success">Simpan Perubahan</button>
          <a href="kelolaservice.php" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
