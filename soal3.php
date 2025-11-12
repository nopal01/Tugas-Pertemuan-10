<!DOCTYPE html>
<html>
<head>
    <title>Hitung Gaji Berdasarkan Golongan</title>
</head>
<body>
    <h2>Hitung Gaji Mingguan Berdasarkan Golongan</h2>
    <form method="post">
        Jumlah Jam Kerja: <input type="number" name="jam" required><br><br>
        Pilih Golongan:
        <select name="golongan" required>
            <option value="A">A - Rp 4.000</option>
            <option value="B">B - Rp 5.000</option>
            <option value="C">C - Rp 6.000</option>
            <option value="D">D - Rp 7.500</option>
        </select>
        <br><br>
        <input type="submit" value="Hitung">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $jam = $_POST['jam'];
        $golongan = $_POST['golongan'];
        $upah_lembur = 3000;

        switch ($golongan) {
            case "A": $upah = 4000; break;
            case "B": $upah = 5000; break;
            case "C": $upah = 6000; break;
            case "D": $upah = 7500; break;
            default: $upah = 0;
        }

        if ($jam <= 48) {
            $gaji = $jam * $upah;
        } else {
            $lembur = $jam - 48;
            $gaji = (48 * $upah) + ($lembur * $upah_lembur);
        }

        echo "<p>Golongan: $golongan</p>";
        echo "<p>Total jam kerja: $jam jam</p>";
        echo "<p>Total gaji: Rp " . number_format($gaji, 0, ',', '.') . "</p>";
    }
    ?>
</body>
</html>