<?php
require_once "config.php";

$query = mysqli_query(
    $db,
    "SELECT id, nama, alamat, jenis_kelamin, agama, sekolah_asal FROM calon_siswa ORDER BY id DESC"
);
$total = $query ? mysqli_num_rows($query) : 0;
$status = $_GET["status"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pendaftar | SMK Coding</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container container-wide">
        <header class="page-head">
            <div>
                <h1>Daftar Pendaftar</h1>
                <p class="subtitle">Data calon siswa yang sudah terdaftar di SMK Coding.</p>
            </div>
            <div class="head-actions">
                <a href="index.php" class="btn btn-secondary">Beranda</a>
                <a href="form-daftar.php" class="btn btn-primary">+ Tambah Baru</a>
            </div>
        </header>

        <?php if ($status === "diedit"): ?>
            <div class="alert alert-success">Perubahan data siswa berhasil disimpan.</div>
        <?php elseif ($status === "dihapus"): ?>
            <div class="alert alert-success">Data siswa berhasil dihapus.</div>
        <?php elseif ($status === "tidak-ditemukan"): ?>
            <div class="alert alert-danger">Data siswa tidak ditemukan.</div>
        <?php elseif ($status === "gagal"): ?>
            <div class="alert alert-danger">Terjadi kesalahan saat memproses data.</div>
        <?php endif; ?>

        <section class="card table-card">
            <?php if ($total === 0): ?>
                <div class="empty-state">
                    Belum ada siswa yang terdaftar. Klik <strong>+ Tambah Baru</strong> untuk memulai.
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Jenis Kelamin</th>
                                <th>Agama</th>
                                <th>Sekolah Asal</th>
                                <th class="cell-actions">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($siswa = mysqli_fetch_assoc($query)): ?>
                                <?php $badge = $siswa["jenis_kelamin"] === "Perempuan" ? "badge-pink" : "badge-blue"; ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="cell-name"><?= e($siswa["nama"]) ?></td>
                                    <td><?= e($siswa["alamat"]) ?></td>
                                    <td>
                                        <span class="badge <?= $badge ?>">
                                            <?= e($siswa["jenis_kelamin"]) ?>
                                        </span>
                                    </td>
                                    <td><?= e($siswa["agama"]) ?></td>
                                    <td><?= e($siswa["sekolah_asal"]) ?></td>
                                    <td class="cell-actions">
                                        <div class="action-group">
                                            <a href="form-edit.php?id=<?= (int) $siswa["id"] ?>" class="btn btn-secondary btn-sm">Edit</a>
                                            <a
                                                href="hapus.php?id=<?= (int) $siswa["id"] ?>"
                                                class="btn btn-danger-outline btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus data siswa ini?');"
                                            >Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <div class="table-foot">
                Total pendaftar: <strong><?= $total ?></strong> siswa
            </div>
        </section>
    </main>
</body>
</html>