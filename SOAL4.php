<!DOCTYPE html>
<html>
<head>
    <title>Jumlah Hari dalam Bulan Ini</title>
</head>
<body>
    <h2>Menampilkan Jumlah Hari dalam Bulan Saat Ini</h2>

    <?php
    // Mengambil bulan dan tahun saat ini
    $bulan = date("n");  // n = angka bulan tanpa nol di depan (1–12)
    $tahun = date("Y");

    switch ($bulan) {
        case 1:
            $namaBulan = "Januari";
            $hari = 31;
            break;
        case 2:
            $namaBulan = "Februari";
            // Mengecek apakah tahun kabisat
            if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0))
                $hari = 29;
            else
                $hari = 28;
            break;
        case 3:
            $namaBulan = "Maret";
            $hari = 31;
            break;
        case 4:
            $namaBulan = "April";
            $hari = 30;
            break;
        case 5:
            $namaBulan = "Mei";
            $hari = 31;
            break;
        case 6:
            $namaBulan = "Juni";
            $hari = 30;
            break;
        case 7:
            $namaBulan = "Juli";
            $hari = 31;
            break;
        case 8:
            $namaBulan = "Agustus";
            $hari = 31;
            break;
        case 9:
            $namaBulan = "September";
            $hari = 30;
            break;
        case 10:
            $namaBulan = "Oktober";
            $hari = 31;
            break;
        case 11:
            $namaBulan = "November";
            $hari = 30;
            break;
        case 12:
            $namaBulan = "Desember";
            $hari = 31;
            break;
        default:
            $namaBulan = "Tidak diketahui";
            $hari = 0;
    }

    echo "<p>Sekarang bulan <b>$namaBulan $tahun</b>.</p>";
    echo "<p>Jumlah hari dalam bulan ini adalah <b>$hari hari</b>.</p>";
    ?>
</body>
</html>
