<!DOCTYPE html>
<html lang="id">
<head>
    <title>Formulir Pendaftaran</title>
</head>
<body>
    <h2>Formulir Pendaftaran Kursus</h2>
    <form action="proses.php" method="POST">
        <p>
            <label>Nama Lengkap:</label>
            <input type="text" name="nama_lengkap">
        </p>
        <p>
            <label>Alamat Email:</label>
            <input type="email" name="email_peserta">
        </p>
        <button type="submit">Daftar</button>
    </form>
</body>
</html>