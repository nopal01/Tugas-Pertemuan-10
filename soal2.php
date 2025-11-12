<!DOCTYPE html>
<html>
<head>
    <title>Hitung Gaji Karyawan</title>
</head>
<body>
    <h2>Hitung Gaji Mingguan Karyawan</h2>
    <form method="post">
        Jumlah Jam Kerja: <input type="number" name="jam" required>
        <input type="submit" value="Hitung">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $jam = $_POST['jam'];
        $upah_normal = 2000;
        $upah_lembur = 3000;

        if ($jam <= 48) {
            $gaji = $jam * $upah_normal;
        } else {
            $lembur = $jam - 48;
            $gaji = (48 * $upah_normal) + ($lembur * $upah_lembur);
        }

        echo "<p>Total jam kerja: $jam jam</p>";
        echo "<p>Total gaji: Rp " . number_format($gaji, 0, ',', '.') . "</p>";
    }
    ?>
</body>
</html>