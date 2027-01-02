<?php
include "koneksi.php";

$hasil = null;
$dicari = false;

if (isset($_GET['no']) && $_GET['no'] !="") {
    $dicari = true;
    $no = $_GET['no'];
    $stmt = mysqli_prepare($conn, "SELECT nama_lengkap, pilihan_prodi, status FROM pendaftar WHERE no_pendaftaran = ?");
    mysqli_stmt_bind_param($stmt, "s", $no);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek status pendaftaran</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "includes/header.php"; ?>

    <div class="container">
        <h1>Cek status pendaftaran</h1>
        <form method="GET" action="cek_status.php">
            <p>
                <label> Nomor pendaftaran</label><br>
                <input type="text" name="no" placeholder="Contoh: PMB-270101-283" required>
            </p>
            <button type="submit">Cek status</button>
        </form>

        <?php if ($dicari && $hasil) { ?>
            <p>Nama: <strong><?php echo htmlspecialchars($hasil['nama_lengkap']); ?></strong></p>
            <p>Prodi: <?php echo htmlspecialchars($hasil['pilihan_prodi']); ?></p>
            <p>Status: <span class="status-<?php echo strtolower($hasil['status']); ?>"><?php echo htmlspecialchars($hasil['status']); ?></span></p>
        <?php } elseif ($dicari) { ?>
            <p>Nomor pendaftaran tidak ditemukan.</p>
        <?php } ?>

    </div>
</body>
</html>
