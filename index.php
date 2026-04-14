<!DOCTYPE html>
<html>
<head>
    <title>Hitung FPB</title>
</head>
<body>

    <h2>Hitung FPB (Algoritma Euclidean)</h2>

    <form method="POST">
        <label>Nilai A:</label><br>
        <input type="number" name="a" required><br><br>

        <label>Nilai B:</label><br>
        <input type="number" name="b" required><br><br>

        <button type="submit" name="hitung">Hitung FPB</button>
    </form>

    <br>

    <?php
    if (isset($_POST['hitung'])) {
        $a = $_POST['a'];
        $b = $_POST['b'];

        // Fungsi Algoritma Euclidean
        function fpb($a, $b) {
            while ($b != 0) {
                $temp = $b;
                $b = $a % $b;
                $a = $temp;
            }
            return $a;
        }

        $hasil = fpb($a, $b);

        echo "<h3>Hasil FPB dari $a dan $b adalah: $hasil</h3>";

        if ($hasil == 1) {
            echo "<p><b>Kedua angka RELATIF PRIMA</b></p>";
        } else {
            echo "<p><b>TIDAK RELATIF PRIMA</b></p>";
        }
    }
    ?>

</body>
</html>