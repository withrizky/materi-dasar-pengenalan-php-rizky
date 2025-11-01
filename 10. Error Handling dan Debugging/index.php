<?php
// Menampilkan error
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Contoh try-catch
try {
    if (!file_exists("file.txt")) {
        throw new Exception("File tidak ditemukan!");
    }
    $content = file_get_contents("file.txt");
    echo $content;
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

// Debugging sederhana
$var = ["nama" => "Rizky", "umur" => 25];
var_dump($var);
?>
