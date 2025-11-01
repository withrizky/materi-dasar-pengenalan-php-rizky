<?php
/**
 * Fungsi untuk menghitung luas persegi panjang
 *
 * @param float $panjang
 * @param float $lebar
 * @return float
 */
function hitungLuas($panjang, $lebar) {
    // Validasi input
    if ($panjang <= 0 || $lebar <= 0) {
        return 0;
    }
    return $panjang * $lebar;
}

// Contoh pemanggilan fungsi
echo "Luas: " . hitungLuas(5, 3);
?>
