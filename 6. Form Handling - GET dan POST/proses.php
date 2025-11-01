<?php
$nama = $_POST['nama'] ?? '';
$umur = $_POST['umur'] ?? 0;

echo "Nama: $nama<br>";
echo "Umur: $umur<br>";

// Validasi sederhana
if ($nama == '' || $umur <= 0) {
    echo "Data tidak valid!";
}
?>
