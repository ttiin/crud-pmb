<?php
include "cek_login.php";
include "../koneksi.php";

$id = $_GET['id'];

$stmt = mysqli_prepare($conn, "DELETE FROM pendaftar WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data_pendaftar.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}