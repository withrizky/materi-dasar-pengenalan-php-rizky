<?php
$nilai = 75;

if ($nilai >= 85) {
    echo "Grade: A";
} elseif ($nilai >= 70) {
    echo "Grade: B";
} else {
    echo "Grade: C";
}

echo "<br>Nilai 1 sampai 5:<br>";
for ($i = 1; $i <= 5; $i++) {
    echo $i . "<br>";
}
?>
