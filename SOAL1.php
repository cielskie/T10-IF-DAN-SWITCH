<!DOCTYPE html>
<html>
<head>
    <title>Cek Tahun Kabisat</title>
</head>
<body>
    <h2>Cek Tahun Kabisat</h2>
    <form method="post" action="">
        Masukkan Tahun: <input type="number" name="tahun" required>
        <input type="submit" value="Cek">
    </form>

    <?php
    if (isset($_POST['tahun'])) {
        $tahun = $_POST['tahun'];

        // Logika untuk menentukan tahun kabisat
        if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
            echo "<p>Tahun <b>$tahun</b> adalah <b>tahun kabisat</b>.</p>";
        } else {
            echo "<p>Tahun <b>$tahun</b> <b>bukan tahun kabisat</b>.</p>";
        }
    }
    ?>
</body>
</html>
