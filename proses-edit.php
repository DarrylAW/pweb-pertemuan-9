<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: list-siswa.php");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);
$nama = trim($_POST["nama"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$jk = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$sekolah = trim($_POST["sekolah_asal"] ?? "");

if ($id <= 0) {
    header("Location: list-siswa.php?status=tidak-ditemukan");
    exit;
}

$jk_valid = in_array($jk, ["Laki-laki", "Perempuan"], true);
$agama_valid = in_array($agama, DAFTAR_AGAMA, true);

if ($nama === "" || $alamat === "" || !$jk_valid || !$agama_valid || $sekolah === "") {
    header("Location: form-edit.php?id=" . $id . "&status=kosong");
    exit;
}

$stmt = mysqli_prepare(
    $db,
    "UPDATE calon_siswa SET nama = ?, alamat = ?, jenis_kelamin = ?, agama = ?, sekolah_asal = ? WHERE id = ?"
);

if (!$stmt) {
    header("Location: list-siswa.php?status=gagal");
    exit;
}

mysqli_stmt_bind_param($stmt, "sssssi", $nama, $alamat, $jk, $agama, $sekolah, $id);
$berhasil = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: list-siswa.php?status=" . ($berhasil ? "diedit" : "gagal"));
exit;