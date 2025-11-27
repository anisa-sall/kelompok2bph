<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['username'], $_SESSION['role'], $_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$role = $_SESSION['role'];
$username = $_SESSION['username'];
$id_user = $_SESSION['id_user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="icon" type="logomotor" href="logomotor.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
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
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
  </style>
</head>
<body>
<nav class="navbar navbar-dark px-3">
  <span class="navbar-brand mb-0 h1"><i class="bi bi-speedometer2 me-2"></i>Dashboard</span>
</nav>

<div class="container-fluid">
  <div class="row">
    <div class="col-md-2 sidebar p-3 vh-100">
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-house-door-fill"></i> Home</a></li>
        <?php if ($role === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="admin/kelolabooking.php"><i class="bi bi-list-check"></i> Kelola Booking</a></li>
          <li class="nav-item"><a class="nav-link" href="admin/kelolaservice.php"><i class="bi bi-tools"></i> Kelola Service</a></li>
          <li class="nav-item"><a class="nav-link" href="admin/kelolapengguna.php"><i class="bi bi-people-fill"></i> Data Pengguna</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="user/bookingservice.php"><i class="bi bi-calendar-plus"></i> Booking Service</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>

    <div class="col-md-10 p-4">
      <h4>Selamat Datang, <strong><?= htmlspecialchars($username) ?></strong></h4>
      <hr>

      <?php if ($role === 'admin'): ?>
        <div class="row">
          <div class="col-md-4 mb-3">
            <div class="card p-3">
              <h5><i class="bi bi-people-fill"></i> Total Pengguna</h5>
              <p><?php
                $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
                echo mysqli_fetch_assoc($q)['total'];
              ?></p>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="card p-3">
              <h5><i class="bi bi-truck"></i> Total Kendaraan</h5>
              <p><?php
                $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM vehicles");
                echo mysqli_fetch_assoc($q)['total'];
              ?></p>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="card p-3">
              <h5><i class="bi bi-clipboard-data"></i> Total Booking</h5>
              <p><?php
                $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings");
                echo mysqli_fetch_assoc($q)['total'];
              ?></p>
            </div>
          </div>
        </div>
        <?php else: ?>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="card p-3">
                <h5><i class="bi bi-clipboard-data"></i> Total Booking Anda</h5>
                <p><?php
                  $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE id_user = $id_user");
                  echo mysqli_fetch_assoc($q)['total'];
                ?></p>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="card p-3">
                <h5><i class="bi bi-check-circle"></i> Booking Dikonfirmasi</h5>
                <p><?php
                  $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE id_user = $id_user AND status = 'confirmed'");
                  echo mysqli_fetch_assoc($q)['total'];
                ?></p>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="card p-3">
                <h5><i class="bi bi-clock"></i> Booking Pending</h5>
                <p><?php
                  $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE id_user = $id_user AND status = 'pending'");
                  echo mysqli_fetch_assoc($q)['total'];
                ?></p>
              </div>
            </div>
          </div>
        <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
