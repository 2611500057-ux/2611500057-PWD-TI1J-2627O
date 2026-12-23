<?php

// Konfigurasi koneksi database.
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'db_pwd_2611500057';
$port = 3306;

// Kegagalan diperiksa dengan if, bukan dilempar sebagai exception (bawaan PHP 8.1).
mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = mysqli_connect($host, $username, $password, $database, $port);

if ($koneksi) {
  mysqli_set_charset($koneksi, 'utf8mb4');
} else {
  // Detail galat dicatat di log, tidak ditampilkan kepada pengunjung.
  error_log('Koneksi database gagal: ' . mysqli_connect_error());
}
