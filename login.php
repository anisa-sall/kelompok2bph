<?php
session_start();
require_once 'koneksi.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT u.*, r.name AS role 
            FROM users u
            JOIN roles r ON u.id_role = r.id
            WHERE u.username = ? 
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);


        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['id_user'] = $user['id'];
            $_SESSION['role'] = $user['role'];


            header("Location: dashboard.php");
            exit;
        }
    }


    $_SESSION['error'] = "Username atau Password salah!";
    header("Location: index.php");
    exit;
}
