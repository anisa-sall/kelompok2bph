<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['username'], $_SESSION['role'], $_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Booking</title>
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
  </style>
</head>
<body>

<nav class="navbar navbar-dark px-4">
  <span class="navbar-brand mb-0 h1"><i class="bi bi-tools me-2"></i>Kelola Booking</span>
</nav>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-2 sidebar p-3">
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="../dashboard.php"><i class="bi bi-house-door-fill"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="kelolabooking.php"><i class="bi bi-list-check"></i> Kelola Booking</a></li>
        <li class="nav-item"><a class="nav-link" href="kelolaservice.php"><i class="bi bi-tools"></i> Kelola Service</a></li>
        <li class="nav-item"><a class="nav-link" href="kelolapengguna.php"><i class="bi bi-people-fill"></i> Data Pengguna</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>
    <div class="col-md-10 p-4">
      <div class="card p-4">
        <h4 class="mb-3">Daftar Booking Service</h4>
        <table class="table table-bordered table-hover bg-white">
          <thead class="table-light">
            <tr>
              <th>User</th>
              <th>Kendaraan</th>
              <th>No Polisi</th>
              <th>Tanggal</th>
              <th>Nama Service</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $query = "SELECT b.*, u.username, v.nama_kendaraan, v.no_polisi, s.nama_service 
                        FROM bookings b
                        JOIN users u ON b.id_user = u.id
                        JOIN vehicles v ON b.id_vehicle = v.id
                        JOIN services s ON b.id_service = s.id
                        ORDER BY b.tanggal_service DESC";

              $result = mysqli_query($conn, $query);
              while ($row = mysqli_fetch_assoc($result)) {
                  echo "<tr>
                          <td>{$row['username']}</td>
                          <td>{$row['nama_kendaraan']}</td>
                          <td>{$row['no_polisi']}</td>
                          <td>{$row['tanggal_service']}</td>
                          <td>{$row['nama_service']}</td>
                          <td><span class='badge bg-" . ($row['status'] == 'pending' ? 'warning' : 'success') . "'>" . ucfirst($row['status']) . "</span></td>
                          <td>
                            <form method='post' action='konfirmasibooking.php' class='d-inline'>
                              <input type='hidden' name='id_booking' value='{$row['id']}'>
                              <button type='submit' class='btn btn-success btn-sm' title='Konfirmasi'>
                                <i class='bi bi-check-circle'></i>
                              </button>
                            </form>
                            <form method='post' action='hapusbooking.php' class='d-inline' onsubmit=\"return confirm('Yakin ingin menghapus booking ini?');\">
                              <input type='hidden' name='id_booking' value='{$row['id']}'>
                              <button type='submit' class='btn btn-danger btn-sm' title='Hapus'>
                                <i class='bi bi-trash-fill'></i>
                              </button>
                            </form>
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
