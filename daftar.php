<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>from pendaftaran</title>
</head>
<body>
    <h1>form pendaftaran mahasiswa baru</h1>

    <form action="proses_daftar.php" method="POST">
        <p>
            <label>Nama Lengkap</label><br>
            <input type="text" name="nama_lengkap">
        </p>
        <p>
            <label>Email</label><br>
            <input type="email" name="email">
        </p>
        <p>
            <label>No HP</label><br>
            <input type="text" name="no_hp">
        </p>
        <button type="submit">daftar</button>
    </form>
</body>
</html>