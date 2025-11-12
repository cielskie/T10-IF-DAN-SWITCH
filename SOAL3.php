<!DOCTYPE html>
<html>
<head>
    <title>Hitung Gaji Karyawan Berdasarkan Golongan</title>
</head>
<body>
    <h2>Perhitungan Gaji Karyawan Berdasarkan Golongan</h2>

    <form method="post" action="">
        <label>Masukkan jumlah jam kerja selama seminggu:</label>
        <input type="number" name="jamKerja" required><br><br>

        <label>Pilih golongan karyawan:</label>
        <select name="golongan" required>
            <option value="">-- Pilih Golongan --</option>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
        </select>
        <br><br>

        <input type="submit" value="Hitung Gaji">
    </form>

    <?php
    if (isset($_POST['jamKerja']) && isset($_POST['golongan'])) {
        $jamKerja = $_POST['jamKerja'];
        $golongan = $_POST['golongan'];

        // Upah per jam berdasarkan golongan
        switch ($golongan) {
            case 'A':
                $upahPerJam = 4000;
                break;
            case 'B':
                $upahPerJam = 5000;
                break;
            case 'C':
                $upahPerJam = 6000;
                break;
            case 'D':
                $upahPerJam = 7500;
                break;
            default:
                $upahPerJam = 0;
        }

        $upahLembur = 3000;
        $batasJamNormal = 48;

        if ($jamKerja > $batasJamNormal) {
            $jamLembur = $jamKerja - $batasJamNormal;
            $totalGaji = ($batasJamNormal * $upahPerJam) + ($jamLembur * $upahLembur);
        } else {
            $jamLembur = 0;
            $totalGaji = $jamKerja * $upahPerJam;
        }

        echo "<hr>";
        echo "<p>Golongan: <b>$golongan</b></p>";
        echo "<p>Jam kerja: <b>$jamKerja</b> jam</p>";
        echo "<p>Jam lembur: <b>$jamLembur</b> jam</p>";
        echo "<p>Upah per jam: <b>Rp " . number_format($upahPerJam, 0, ',', '.') . "</b></p>";
        echo "<p>Total gaji yang diterima: <b>Rp " . number_format($totalGaji, 0, ',', '.') . "</b></p>";
    }
    ?>
</body>
</html>
