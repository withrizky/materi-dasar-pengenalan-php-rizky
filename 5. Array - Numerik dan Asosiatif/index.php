<?php
// Array numerik
$buah = ["Apel", "Jeruk", "Mangga"];
echo $buah[1]; // Jeruk

// Array asosiatif
$mahasiswa = [
    "nama" => "Rizky",
    "umur" => 25,
    "jurusan" => "Teknik Informatika"
];
echo "<br>Nama mahasiswa: " . $mahasiswa["nama"];

// Looping array
echo "<br>Daftar buah:<br>";
foreach ($buah as $b) {
    echo "- $b<br>";
}
?>
