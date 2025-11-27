<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['id_user'], $_SESSION['role']) || $_SESSION['role'] !== 'user') {
  header("Location: ../index.php");
  exit;
}

$id_user = $_SESSION['id_user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama_kendaraan = mysqli_real_escape_string($conn, $_POST['nama_kendaraan']);
  $no_polisi = mysqli_real_escape_string($conn, $_POST['no_polisi']);
  $id_service = $_POST['id_service'];
  $tanggal = $_POST['tanggal'];
  $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);


  $insertVehicle = "INSERT INTO vehicles (id_user, nama_kendaraan, no_polisi)
                    VALUES ($id_user, '$nama_kendaraan', '$no_polisi')";
  mysqli_query($conn, $insertVehicle);
  $id_vehicle = mysqli_insert_id($conn); // ambil id kendaraan yang baru ditambahkan

  $insertBooking = "INSERT INTO bookings (id_user, id_vehicle, id_service, tanggal_service, catatan, status)
                    VALUES ($id_user, $id_vehicle, $id_service, '$tanggal', '$catatan', 'pending')";
  mysqli_query($conn, $insertBooking);

  header("Location: bookingservice.php");
  exit;
}

$services = mysqli_query($conn, "SELECT id, nama_service FROM services");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Booking</title>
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
  </style>
</head>
<body>


<nav class="navbar navbar-dark px-3">
  <span class="navbar-brand mb-0 h1"><i class="bi bi-calendar-plus me-2"></i>Tambah Booking</span>
</nav>

<div class="container-fluid">
  <div class="row">

    <div class="col-md-2 sidebar p-3 vh-200">
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="../dashboard.php"><i class="bi bi-house-door-fill"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="bookingservice.php"><i class="bi bi-calendar-plus"></i> Booking Service</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>


    <div class="col-md-10 p-4">
      <div class="card p-4">
        <h4 class="mb-4"><i class="bi bi-calendar-plus me-2"></i>Form Tambah Booking</h4>
        <form method="post">
          <div class="mb-3">
            <label for="nama_kendaraan">Nama Kendaraan</label>
            <input type="text" name="nama_kendaraan" id="nama_kendaraan" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="no_polisi">No. Polisi</label>
            <input type="text" name="no_polisi" id="no_polisi" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="service">Service</label>
            <select name="id_service" id="service" class="form-select" required>
              <?php while ($s = mysqli_fetch_assoc($services)): ?>
                <option value="<?= $s['id'] ?>"><?= $s['nama_service'] ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="mb-3">
            <label for="tanggal">Tanggal Kunjungan</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="catatan">Catatan</label>
            <textarea name="catatan" id="catatan" class="form-control" rows="3"></textarea>
          </div>

          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="bookingservice.php" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>
