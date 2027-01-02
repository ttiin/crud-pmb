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
    <div class="container">
        <h1>Dashboard  Admin</h1>
        <p>Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</p>

        <div class="kartu-wadah">
        <a href="data_pendaftar.php" class="kartu">
            <div class="angka"><?php echo $total; ?></div>
            <div class="label">Total pendaftar</div>
        </a>
        <a href="data_pendaftar.php?status=menunggu" class="kartu">
            <div class="angka"><?php echo $menunggu; ?></div>
            <div class="label">Menunggu</div>
        </a>
        <a href="data_pendaftar.php?status=diterima" class="kartu">
            <div class="angka"><?php echo $diterima; ?></div>
            <div class="label">Diterima</div>
        </a>
        <a href="data_pendaftar.php?status=ditolak" class="kartu">
            <div class="angka"><?php echo $ditolak; ?></div>
            <div class="label">Ditolak</div>
        </a>
    </div>

    <p>
        <a href="data_pendaftar.php">Lihat data pendaftar</a> |
        <a href="logout.php">Logout</a>
    </p>
    </div>
    
</body>
</html>