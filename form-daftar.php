<?php
require_once "config.php";
$status = $_GET["status"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran | SMK Coding</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <header class="page-head">
            <div>
                <h1>Formulir Pendaftaran</h1>
                <p class="subtitle">Lengkapi data calon siswa baru di bawah ini.</p>
            </div>
            <a href="index.php" class="btn btn-secondary btn-sm">&larr; Beranda</a>
        </header>

        <section class="card">
            <?php if ($status === "kosong"): ?>
                <div class="alert alert-danger">
                    Semua kolom wajib diisi dengan data yang valid.
                </div>
            <?php endif; ?>

            <form action="proses-pendaftaran.php" method="POST" class="form-stack">
                <div class="field">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" class="control" placeholder="Nama lengkap siswa" maxlength="100" required>
                </div>

                <div class="field">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" class="control" placeholder="Alamat tempat tinggal" maxlength="255" required></textarea>
                </div>

                <fieldset class="field">
                    <legend>Jenis Kelamin</legend>
                    <div class="radio-row">
                        <label class="radio-option">
                            <input type="radio" name="jenis_kelamin" value="Laki-laki" required>
                            Laki-laki
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="jenis_kelamin" value="Perempuan" required>
                            Perempuan
                        </label>
                    </div>
                </fieldset>

                <div class="field">
                    <label for="agama">Agama</label>
                    <select id="agama" name="agama" class="control" required>
                        <option value="">Pilih agama</option>
                        <?php foreach (DAFTAR_AGAMA as $agama): ?>
                            <option value="<?= e($agama) ?>"><?= e($agama) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="sekolah_asal">Sekolah Asal</label>
                    <input type="text" id="sekolah_asal" name="sekolah_asal" class="control" placeholder="Nama sekolah asal" maxlength="100" required>
                </div>

                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" name="daftar" class="btn btn-primary">Daftar</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>