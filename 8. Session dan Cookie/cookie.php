<?php
// Membuat cookie selama 1 hari
setcookie("user", "rizky123", time() + 86400);

// Membaca cookie
if(isset($_COOKIE["user"])) {
    echo "User cookie: " . $_COOKIE["user"];
}
?>
