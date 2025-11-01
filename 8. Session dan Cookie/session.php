<?php
// memulai session
session_start();

// Membuat session
$_SESSION['username'] = "rizky123";

// Membaca session
echo "Username session: " . $_SESSION['username'];

// Menghapus session
// session_destroy();
?>
