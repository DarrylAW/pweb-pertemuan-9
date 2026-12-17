<?php
mysqli_report(MYSQLI_REPORT_OFF);

$server = "localhost";
$user = "root";
$password = "";
$nama_database = "pendaftaran_siswa";

$db = mysqli_connect($server, $user, $password, $nama_database);

if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}

mysqli_set_charset($db, "utf8mb4");

const DAFTAR_AGAMA = [
    "Islam",
    "Kristen",
    "Katolik",
    "Hindu",
    "Buddha",
    "Konghucu"
];

function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}