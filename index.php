<?php
require_once "config.php";

$total = 0;
$count_result = mysqli_query($db, "SELECT COUNT(*) AS total FROM calon_siswa");
if ($count_result) {
    $row = mysqli_fetch_assoc($count_result);
    $total = (int) $row["total"];
}

$status = $_GET["status"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa Baru | SMK Coding</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <section class="card card-hero">
            <span class="eyebrow">Pendaftaran Siswa Baru</span>
            <h1>SMK Coding</h1>
            <p class="subtitle">Portal pendaftaran calon siswa baru yang sederhana dan terhubung ke database MySQL.</p>

            <?php if ($status === "sukses"): ?>
                <div class="alert alert-success" style="margin-top: 20px; margin-bottom: 0;">
                    Pendaftaran siswa baru berhasil!
                </div>
            <?php elseif ($status === "gagal"): ?>
                <div class="alert alert-danger" style="margin-top: 20px; margin-bottom: 0;">
                    Pendaftaran gagal. Silakan coba kembali.
                </div>
            <?php endif; ?>

            <nav class="btn-group" aria-label="Menu utama">
                <a href="form-daftar.php" class="btn btn-primary">Daftar Baru</a>
                <a href="list-siswa.php" class="btn btn-secondary">Daftar Pendaftar</a>
            </nav>

            <p class="stat-note">Total pendaftar saat ini: <strong><?= $total ?></strong> siswa</p>
        </section>
    </main>
</body>
</html>