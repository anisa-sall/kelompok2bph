<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_booking'])) {
    $id = (int)$_POST['id_booking'];
    mysqli_query($conn, "UPDATE bookings SET status = 'confirmed' WHERE id = $id");
}

header("Location: kelolabooking.php");
exit;
