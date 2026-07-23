<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "squid_game"; // Sesuai dump SQL[cite: 1]

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
