<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Terkirim</title>
</head>
<body>
    <h1>Terima Kasih Telah Mendaftar!</h1>
    
    <?php
        //    var_dump($_POST['nama_lengkap']);
        //    echo "<br>";
        //    var_dump($_POST['email_peserta']);
        //    echo "<br>";
           
        //    var_dump(isset($_POST['nama_lengkap']));
        //    echo "<br>";
        //    var_dump(isset($_POST['email_peserta']));
        //    echo "<br>";
           
           // Praktik baik: selalu periksa apakah data benar-benar dikirim sebelum menggunakannya
        if (isset($_POST['nama_lengkap']) && isset($_POST['email_peserta'])) {
            $nama = $_POST['nama_lengkap'];
            $email = $_POST['email_peserta'];
            
            echo "<p>Halo, <strong>" . htmlspecialchars($nama) . "</strong>!</p>";
            echo "<p>Kami akan mengirimkan konfirmasi ke alamat email Anda di: <strong>" . htmlspecialchars($email) . "</strong>.</p>";
        } else {
            echo "<p>Maaf, terjadi kesalahan. Data tidak lengkap.</p>";
        }
    ?>

    <a href="index.php">Kembali ke Formulir</a>
</body>
</html>