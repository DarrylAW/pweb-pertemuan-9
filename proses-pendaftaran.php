<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nama = trim($_POST["nama"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$jk = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$sekolah = trim($_POST["sekolah_asal"] ?? "");

$jk_valid = in_array($jk, ["Laki-laki", "Perempuan"], true);
$agama_valid = in_array($agama, DAFTAR_AGAMA, true);

if ($nama === "" || $alamat === "" || !$jk_valid || !$agama_valid || $sekolah === "") {
    header("Location: form-daftar.php?status=kosong");
    exit;
}

$stmt = mysqli_prepare(
    $db,
    "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)"
);

if (!$stmt) {
    header("Location: index.php?status=gagal");
    exit;
}

mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);
$berhasil = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: index.php?status=" . ($berhasil ? "sukses" : "gagal"));
exit;
