<?php
$host = "localhost";
$user = "root";        // default XAMPP
$pass = "";            // default XAMPP kosong
$db   = "uts_db";

// Koneksi ke database
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>