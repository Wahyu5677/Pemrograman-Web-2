<?php

mysqli_report(MYSQLI_REPORT_OFF);

$connection = mysqli_connect(
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASSWORD') ?: '',
    getenv('DB_NAME') ?: 'latihan'
);

if (!$connection) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

$query = 'SELECT * FROM tabel_yang_salah';

mysqli_query($connection, $query)
    or die('Query gagal: ' . mysqli_error($connection));
