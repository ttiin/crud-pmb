<?php
include "koneksi.php";

$nama_lengkap = $_POST['nama_lengkap'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tempat_lahir = $_POST['tempat_lahir'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$alamat = $_POST['alamat'];
$asal_sekolah = $_POST['asal_sekolah'];
$pilihan_prodi = $_POST['pilihan_prodi'];

$no_pendaftaran = "PMB-" . date("ymd")  . "-" . rand(100, 999);
$tanggal_daftar = date("Y-m-d");

$sql = "INSERT INTO pendaftar
        (no_pendaftaran, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir,
         no_hp, email, alamat, asal_sekolah, pilihan_prodi, tanggal_daftar)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssssssssss",
    $no_pendaftaran, $nama_lengkap, $jenis_kelamin, $tempat_lahir, $tanggal_lahir,
    $no_hp, $email, $alamat, $asal_sekolah, $pilihan_prodi, $tanggal_daftar);
    
if (mysqli_stmt_execute($stmt)) {
    echo "Data berhasil disimpan! No pendaftaran: " . $no_pendaftaran;
} else {
    echo "Gagal menyimpan data: " . mysqli_error($conn);
}