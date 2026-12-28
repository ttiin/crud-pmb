<?php
include "cek_login.php";
include "../koneksi.php";

$id = $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM pendaftar WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($hasil);

if (!$row) {
    die("Data tidak ditemukan");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail pendaftar</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Detail pendaftar</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th> No pendaftaran</th>
            <td><?php echo htmlspecialchars($row['no_pendaftaran']); ?></td>
        </tr>
        <tr>
            <th>Nama Lengkap</th>
            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
        </tr>
        <tr>
            <th>Jenis kelamin</th>
            <td><?php echo htmlspecialchars($row['jenis_kelamin']); ?></td>
        </tr>
        <tr>
            <th>Tempat, Tanggal lahir</th>
            <td><?php echo htmlspecialchars($row['tempat_lahir']); ?>, <?php echo htmlspecialchars($row['tanggal_lahir']); ?> </td>
        </tr>
        <tr>
            <th>No HP</th>
            <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td><?php echo htmlspecialchars($row['alamat']); ?></td>
        </tr>
        <tr>
            <th>Asal Sekolah</th>
            <td><?php echo htmlspecialchars($row['asal_sekolah']); ?></td>
        </tr>
        <tr>
            <th>Pilihan prodi</th>
            <td><?php echo htmlspecialchars($row['pilihan_prodi']); ?></td>
        </tr>
        <tr>
            <th>Tanggal Daftar</th>
            <td><?php echo htmlspecialchars($row['tanggal_daftar']); ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
        </tr>
    </table>

    <p>
        <a href="edit.php?id"<?php echo $row['id']; ?>">Edit</a> |
        <a href="data_pendaftar.php">Kembali</a>
    </p>
</body>
</html>