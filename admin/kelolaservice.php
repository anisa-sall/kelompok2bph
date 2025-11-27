<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['username'], $_SESSION['role'], $_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Service</title>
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
    .card {
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .table th, .table td {
      vertical-align: middle;
    }
    .text-purple {
      color: #9e57af !important;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-dark px-4 d-flex justify-content-between">
  <span class="navbar-brand mb-0 h1 text-white"><i class="bi bi-tools me-2"></i>Kelola Service</span>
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
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="mb-0">Daftar Layanan Service</h4>
          <a href="tambahservice.php" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-plus-circle"></i> Tambah
          </a>
        </div>
        <table class="table table-bordered table-hover bg-white">
          <thead class="table-light">
            <tr>
              <th>Nama Service</th>
              <th>Deskripsi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $query = "SELECT * FROM services ORDER BY id DESC";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['nama_service']}</td>
                        <td>{$row['deskripsi']}</td>
                        <td>
                          <a href='ubahservice.php?id={$row['id']}' class='btn btn-warning btn-sm'><i class='bi bi-pencil'></i></a>
                          <a href='hapusservice.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin ingin menghapus?')\"><i class='bi bi-trash'></i></a>
                        </td>
                      </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body>
</html>
