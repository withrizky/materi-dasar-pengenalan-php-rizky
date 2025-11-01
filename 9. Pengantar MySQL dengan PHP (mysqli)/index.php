<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_latihan";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Insert data
$sql = "INSERT INTO users (nama, umur) VALUES ('Rizky', 25)";
$conn->query($sql);

// Select data
$result = $conn->query("SELECT * FROM users");

while ($row = $result->fetch_assoc()) {
    echo $row['nama'] . " - " . $row['umur'] . "<br>";
}

$conn->close();
?>
