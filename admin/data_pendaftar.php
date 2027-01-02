<?php
include "cek_login.php";
include "../koneksi.php";

    $cari = isset ($_GET['cari']) ? $_GET['cari'] : "";
    $status = isset ($_GET['status']) ? $_GET['status'] : "";
    $kata = "%" . $cari . "%";

    if ($status != "") {
        $stmt = mysqli_prepare($conn, "SELECT * FROM pendaftar WHERE (nama_lengkap LIKE ? OR no_pendaftaran LIKE ?) AND status = ? ORDER BY id DESC ");
        mysqli_stmt_bind_param($stmt, "sss", $kata, $kata, $status);
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM pendaftar WHERE nama_lengkap LIKE ? OR no_pendaftaran LIKE ? ORDER BY id DESC ");
        mysqli_stmt_bind_param($stmt, "ss", $kata, $kata);
    }
    
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Data Pendaftar</h1>
    <p><a href="logout.php">Logout</a></p>
    <p><a href="dashboard.php">Dashboard</a></p>

    <form method="GET" action="data_pendaftar.php" class="form-cari">
        <input type="text" name="cari" placeholder="Cari nama atau no pendaftaran" value="<?php echo htmlspecialchars($cari); ?>">
        <button type="submit">cari</button>
        <a href="data_pendaftar.php">Reset</a>
    </form>
    <br>

    <table>
        <tr>
            <th>No</th>
            <th>No pendaftaran</th>
            <th>Nama lengkap</th>
            <th>Jenis kelamin</th>
            <th>No HP</th>
            <th>pilihan_prodi</th>
            <th>Tanggal Daftar</th>
            <th>status</th>
            <th>aksi</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['no_pendaftaran']); ?></td>
            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
            <td><?php echo htmlspecialchars($row['jenis_kelamin']); ?></td>
            <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
            <td><?php echo htmlspecialchars($row['pilihan_prodi']); ?></td>
            <td><?php echo htmlspecialchars($row['tanggal_daftar']); ?></td>
            <td><span class="status-<?php echo strtolower($row['status']); ?>" echo htmlspecialchars($row['status']); ?></span></td>
            <td class="aksi">
                <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn-detail">Detail</a> 
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a> 
                <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin anda akan menghapus data ini?')">hapus</a>  
                
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php if ($no == 1) { ?>
        <p>Data tidak ditemukan.</p>
    <?php } ?>
</body>
</html>