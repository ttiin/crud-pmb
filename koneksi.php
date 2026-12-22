<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pmb";

$coon = mysqli_connect($host, $user, $pass, $db);

if (!$coon) {
    die("koneksi gagal: " . mysqli_connect_error());
}