<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['username'], $_SESSION['role'], $_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: ../index.php");
    exit;
}

$username = $_SESSION['username'];
$id_user = $_SESSION['id_user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Booking</title>
  <link rel="icon" type="logomotor" href="../logomotor.png">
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
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    tbody tr {
      background-color: white !important;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-dark px-3">
  <span class="navbar-brand mb-0 h1"><i class="bi bi-clock-history me-2"></i>Riwayat Booking</span>
</nav>

<div class="container-fluid">
  <div class="row">

    <div class="col-md-2 sidebar p-3 vh-100">
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="../dashboard.php"><i class="bi bi-house-door-fill"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="bookingservice.php"><i class="bi bi-calendar-plus"></i> Booking Service</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>

    <div class="col-md-10 p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="bi bi-clock-history me-2"></i>Riwayat Booking Anda</h4>
        <a href="tambahbooking.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle"></i> Tambah Booking</a>
      </div>

      <div class="card p-4 mt-2">
        <table class="table table-bordered table-hover bg-white rounded shadow-sm">
          <thead class="table-light text-center">
            <tr>
              <th>User</th>
              <th>Nama Kendaraan</th>
              <th>No.Polisi</th>
              <th>Tanggal</th>
              <th>Service</th>
              <th>Catatan</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $query = "SELECT 
                        b.id AS id_booking,
                        u.username, 
                        v.nama_kendaraan, 
                        v.no_polisi, 
                        b.tanggal_service, 
                        s.nama_service, 
                        b.catatan, 
                        b.status
                      FROM bookings b
                      JOIN users u ON b.id_user = u.id
                      JOIN vehicles v ON b.id_vehicle = v.id
                      JOIN services s ON b.id_service = s.id
                      WHERE b.id_user = $id_user
                      ORDER BY b.tanggal_service DESC";

            $res = mysqli_query($conn, $query);

            while ($row = mysqli_fetch_assoc($res)) {
                $status_text = strtolower(trim($row['status']));
                $status_badge = match($status_text) {
                    'confirmed', 'dikonfirmasi' => "<span class='badge bg-success'>confirmed</span>",
                    'pending'   => "<span class='badge bg-warning text-dark'>pending</span>",
                    'canceled'  => "<span class='badge bg-danger'>canceled</span>",
                    default     => "<span class='badge bg-secondary'>{$row['status']}</span>"
                };

                echo "<tr class='text-center'>
                        <td>{$row['username']}</td>
                        <td>{$row['nama_kendaraan']}</td>
                        <td>{$row['no_polisi']}</td>
                        <td>{$row['tanggal_service']}</td>
                        <td>{$row['nama_service']}</td>
                        <td>{$row['catatan']}</td>
                        <td>$status_badge</td>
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
