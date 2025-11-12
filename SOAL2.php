<!DOCTYPE html>
<html>
<head>
    <title>Hitung Gaji Karyawan Honorer</title>
</head>
<body>
    <h2>Perhitungan Gaji Karyawan Honorer</h2>

    <form method="post" action="">
        Masukkan jumlah jam kerja selama seminggu: 
        <input type="number" name="jamKerja" required>
        <input type="submit" value="Hitung Gaji">
    </form>

    <?php
    if (isset($_POST['jamKerja'])) {
        $jamKerja = $_POST['jamKerja'];
        $upahPerJam = 2000;
        $upahLembur = 3000;
        $batasJamNormal = 48;

        if ($jamKerja > $batasJamNormal) {
            $jamLembur = $jamKerja - $batasJamNormal;
            $totalGaji = ($batasJamNormal * $upahPerJam) + ($jamLembur * $upahLembur);
        } else {
            $jamLembur = 0;
            $totalGaji = $jamKerja * $upahPerJam;
        }

        echo "<p>Jumlah jam kerja: <b>$jamKerja</b> jam</p>";
        echo "<p>Jam lembur: <b>$jamLembur</b> jam</p>";
        echo "<p>Total gaji yang diterima: <b>Rp " . number_format($totalGaji, 0, ',', '.') . "</b></p>";
    }
    ?>
</body>
</html>
