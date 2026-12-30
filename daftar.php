<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>from pendaftaran</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include "includes/header.php"; ?>
    
    <h1>form pendaftaran mahasiswa baru</h1>

    <form action="proses_daftar.php" method="POST">
        <p>
            <label>Nama Lengkap</label><br>
            <input type="text" name="nama_lengkap" required>
        </p>
        <p>
            <label>Email</label><br>
            <input type="email" name="email" require>
        </p>
        <p>
            <label>No HP</label><br>
            <input type="text" name="no_hp" pattern="[0-9]{10,15}" title="isi dengan angka 10 sampai 15 digit" required>
        </p>
        <p>
            <label>Jenis kelamin</label><br>
            <input type="radio" name="jenis_kelamin" value="laki-laki" require> laki-laki
            <input type="radio" name="jenis_kelamin" value="perempuan"> perempuan
        </p>
        <p>
            <label>Tempat Lahir</label><br>
            <input type="text" name="tempat_lahir" require>
        </p>
        <p>
            <label>Tanggal Lahir</label><br>
            <input type="date" name="tanggal_lahir" require>
        </p>
        <p>
            <label>Alamat</label><br>
            <textarea name="alamat" rows="3" cols="30" require></textarea>
        </p>
        <p>
            <label>Asal Sekolah</label><br>
            <input type="text" name="asal_sekolah" require>
        </p>
        <p>
            <label>Pilihan Program Studi</label><br>

            <select name="pilihan prodi" require>
                <option value="">-- pilih prodi> --<</option>
                <option value="Teknik Informatika">Teknik Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>

            </select>
        </p>
        <button type="submit">daftar</button>
    </form>
    <p>&copy; 2026 Sistem PMB</p>
</body>
</html>