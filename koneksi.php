<?php
// Koneksi ke database MySQL
$host = "localhost";
$user = "root";
$pass = ""; // default XAMPP passwordnya kosong
$db   = "db_web_inventaris";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal, cek dulu MySQL-nya udah jalan belum.");
}
