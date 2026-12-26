<?php
session_start();
include "../koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$hasil  = mysqli_stmt_get_result($stmt);
$admin = mysqli_fetch_assoc($hasil);

if ($admin && password_verify($password, $admin['password'])) {
    $_SESSION['admin'] = $admin['username'];
    header("Location: data_pendaftar.php");
    exit;
} else {
    header("Location: login.php?error=1");
    exit;
}
