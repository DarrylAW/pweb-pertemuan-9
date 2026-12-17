<?php
require_once "config.php";

if (!isset($_GET["id"]) || !ctype_digit((string) $_GET["id"])) {
    header("Location: list-siswa.php?status=tidak-ditemukan");
    exit;
}

$id = (int) $_GET["id"];
$stmt = mysqli_prepare($db, "DELETE FROM calon_siswa WHERE id = ?");

if (!$stmt) {
    header("Location: list-siswa.php?status=gagal");
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id);
$berhasil = mysqli_stmt_execute($stmt);
$terhapus = mysqli_stmt_affected_rows($stmt) > 0;
mysqli_stmt_close($stmt);

if (!$berhasil) {
    header("Location: list-siswa.php?status=gagal");
} else {
    header("Location: list-siswa.php?status=" . ($terhapus ? "dihapus" : "tidak-ditemukan"));
}
exit;