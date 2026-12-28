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
    <title>Edit Data pendaftar</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Edit Data pendaftar</h1>

    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <p>
            <label>Nama Lengkap</label><br>
            <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($row['nama_lengkap']); ?>"required>
        </p>
        <p>
            <label>Email</label><br>
            <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>"required>
        </p>
        <p>
            <label>No HP</label><br>
            <input type="text" name="no_hp" value="<?php echo htmlspecialchars($row['no_hp']); ?>"required>
        </p>
        <p>
            <label>Jenis kelamin</label><br>
            <input type="radio" name="jenis_kelamin" value="laki-laki" <?php if ($row['jenis_kelamin'] == 'laki-laki') echo 'checked'; ?> required> laki-laki
            <input type="radio" name="jenis_kelamin" value="perempuan" <?php if ($row['jenis_kelamin'] == 'perempuan') echo 'checked'; ?> required> perempuan
        </p>
        <p>
            <label>Pilihan Program Studi</label><br>
            <select name="pilihan_prodi" required>
                <?php
                $daftar_prodi = ["Teknik Informatika", "Sistem Informasi"];
                foreach ($daftar_prodi as $prodi) {
                    $pilih = ($row['pilihan_prodi'] == $prodi) ? "selected" : "";
                     echo "<option value='$prodi' $pilih>$prodi</option>";
                }
                ?>
            </select>
        </p>
        <p>
            <label>Status</label><br>
            <select name="status">
                <?php
                $daftar_status = ["Menunggu", "Diterima", "Ditolak"];
                foreach ($daftar_status as $st) {
                    $pilih = ($row['status']  == $st) ? "selected" : "";
                    echo "<option value='$st' $pilih>$st</option>";
                }
                ?>
            </select>
        </p>

        <button type="submit">Simpan perubahan</button>
        <a href="data_pendaftar.php">Batal</a>
    </form>
</body>
</html>