<?php
$target = 25;
$jumlah_penyelesaian = 0;

echo "<h3>Daftar Pasangan Nilai x, y, z yang memenuhi x + y + z = $target</h3>";

// Kita batasi loop sampai 23 saja agar efisien, 
// karena minimal nilai angka lain adalah 1 (1+1 = 2), jadi max angka adalah 23.
// Tapi meloop sampai 25 pun tidak masalah secara logika, hanya kurang efisien.

for ($x = 1; $x <= $target; $x++) {
    for ($y = 1; $y <= $target; $y++) {
        for ($z = 1; $z <= $target; $z++) {
            
            // Cek apakah jumlahnya 25
            if (($x + $y + $z) == $target) {
                echo "x = $x, y = $y, z = $z <br/>";
                $jumlah_penyelesaian++; // Tambah hitungan
            }

        }
    }
}

echo "<br/>";
echo "<b>Jumlah penyelesaian : $jumlah_penyelesaian</b>";
?>