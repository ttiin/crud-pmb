<?php
include "cek_login.php";
include "../koneksi.php";

$id = $_POST['id'];
$nama_lengkap = $_POST['nama_lengkap'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tempat_lahir = $_POST['tempat_lahir'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$alamat = $_POST['alamat'];
$asal_sekolah = $_POST['asal_sekolah'];
$pilihan_prodi = $_POST['pilihan_prodi'];
$status = $_POST['status'];

$sql = "UPDATE pendaftar SET 
        nama_lengkap = ? , jenis_kelamin = ?, tempat_lahir = ?, tanggal_lahir = ?,
        no_hp = ?, email = ?, alamat = ?, asal_sekolah = ?, pilihan_prodi = ?, status =?
         WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssssssssssi",
    $nama_lengkap, $jenis_kelamin, $tempat_lahir, $tanggal_lahir,
    $no_hp, $email, $alamat, $asal_sekolah, $pilihan_prodi, $status, $id);

if (mysqli_stmt_execute($stmt)) {
    header("location: data_pendaftar.php");
    exit;
} else {
    echo "Gagal mengubah data: " . mysqli_error($conn);
}