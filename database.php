<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "mindcare_db"; // Pastikan nama database sama dengan di phpMyAdmin

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>