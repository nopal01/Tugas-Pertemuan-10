<!DOCTYPE html>
<html>
<head>
    <title>Jumlah Hari dalam Bulan Ini</title>
</head>
<body>
    <h2>Jumlah Hari dalam Bulan Saat Ini</h2>

    <?php
    $bulan = date("n"); 
    $tahun = date("Y");

    switch ($bulan) {
        case 1: case 3: case 5: case 7: case 8: case 10: case 12:
            $hari = 31;
            break;
        case 4: case 6: case 9: case 11:
            $hari = 30;
            break;
        case 2:
            if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0))
                $hari = 29;
            else
                $hari = 28;
            break;
        default:
            $hari = 0;
    }

    echo "<p>Bulan sekarang: " . date("F Y") . "</p>";
    echo "<p>Jumlah hari: $hari hari</p>";
    ?>
</body>
</html>