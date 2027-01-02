<?php
$no_pendaftaran = $_GET['no'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pendaftaran berhasil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "includes/header.php"; ?>
    
    <div class="container">
    <h1>pendaftaran berhasil</h1>
    <p>terima kasih sudah mendaftar.</p>
    <p>Nomor pendaftaranmu: <strong><?php echo htmlspecialchars($no_pendaftaran); ?></strong></p>
    <p>Simpan nomor ini untuk mengecek status pendaftaranmu di <a href="cek_status.php">halaman cek status</a>.</p>
    <a href="index.php">kembali ke Beranda</a>
    </div>
    <p>&copy; 2026 Sistem PMB</p>
</body>
</html>