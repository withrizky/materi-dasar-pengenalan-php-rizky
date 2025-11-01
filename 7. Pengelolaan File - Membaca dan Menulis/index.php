<?php
// Menulis ke file
$file = fopen("data.txt", "w");
fwrite($file, "Halo, ini data dari PHP.\n");
fclose($file);

// Membaca file
$file = fopen("data.txt", "r");
while (!feof($file)) {
    echo fgets($file) . "<br>";
}
fclose($file);
?>
