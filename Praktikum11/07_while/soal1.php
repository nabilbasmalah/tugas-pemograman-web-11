<!DOCTYPE html>
<html>
<head>
    <title>Hitung Saldo Bank</title>
</head>
<body>
    <h3>Program Hitung Saldo Akhir Nasabah</h3>
    <form method="POST" action="">
        <label>Saldo Awal (Rp):</label><br>
        <input type="number" name="saldo_awal" required value="<?php echo isset($_POST['saldo_awal']) ? $_POST['saldo_awal'] : '1000000'; ?>"><br><br>
        
        <label>Jangka Waktu (Bulan):</label><br>
        <input type="number" name="bulan" required value="<?php echo isset($_POST['bulan']) ? $_POST['bulan'] : ''; ?>"><br><br>
        
        <input type="submit" name="hitung" value="Hitung Saldo Akhir">
    </form>
    <hr>

    <?php
    if (isset($_POST['hitung'])) {
        $saldo = $_POST['saldo_awal'];
        $durasi = $_POST['bulan'];
        $biaya_admin = 9000;

        echo "Saldo Awal: Rp. " . number_format($saldo, 0, ',', '.') . "<br>";
        echo "Jangka Waktu: " . $durasi . " bulan<br><br>";

        // Proses perulangan per bulan
        for ($i = 1; $i <= $durasi; $i++) {
            // Tentukan bunga berdasarkan saldo saat ini
            if ($saldo < 1100000) {
                $bunga_pa = 0.03; // 3%
            } else {
                $bunga_pa = 0.04; // 4%
            }

            // Hitung bunga bulanan (Bunga p.a dibagi 12 bulan)
            $bunga_bulanan = $saldo * ($bunga_pa / 12);
            
            // Hitung saldo baru: Saldo Lama + Bunga - Admin
            $saldo = $saldo + $bunga_bulanan - $biaya_admin;
        }

        echo "<b>Saldo Akhir setelah $durasi bulan adalah: Rp. " . number_format($saldo, 2, ',', '.') . "</b>";
    }
    ?>
</body>
</html>