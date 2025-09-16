<?php
$host = "localhost";
$user = "root"; // default XAMPP
$pass = "";     // default kosong
$db   = "akta_kematian_db"; // nama database kamu

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
