<?php
include "cek_login.php";
include "../koneksi.php";

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM pendaftar"))['jumlah'];
$menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM pendaftar WHERE status = 'menunggu'"))['jumlah'];
$diterima = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM pendaftar WHERE status = 'diterima'"))['jumlah'];
$ditolak = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM pendaftar WHERE status = 'ditolak'"))['jumlah'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Dashboard Admin</h1>
    <p>Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Total pendaftar</th>
            <th>Menunggu</th>
            <th>Diterima</th>
            <th>Ditolak</th>
        </tr>
        <tr>
            <td><?php echo $total; ?></td>
            <td><?php echo $menunggu; ?></td>
            <td><?php echo $diterima; ?></td>
            <td><?php echo $ditolak; ?></td>
        </tr>
    </table>
    <p>
        <a href="data_pendaftar.php">Lihat data pendaftar</a> |
        <a href="logout.php">logout</a>
    </p>
</body>
</html>