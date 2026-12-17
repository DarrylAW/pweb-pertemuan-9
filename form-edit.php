<?php
require_once "config.php";

if (!isset($_GET["id"]) || !ctype_digit((string) $_GET["id"])) {
    header("Location: list-siswa.php?status=tidak-ditemukan");
    exit;
}

$id = (int) $_GET["id"];
$stmt = mysqli_prepare(
    $db,
    "SELECT id, nama, alamat, jenis_kelamin, agama, sekolah_asal FROM calon_siswa WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$siswa = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$siswa) {
    header("Location: list-siswa.php?status=tidak-ditemukan");
    exit;
}

$status = $_GET["status"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa | SMK Coding</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <header class="page-head">
            <div>
                <h1>Edit Data Siswa</h1>
                <p class="subtitle">Perbarui informasi calon siswa yang dipilih.</p>
            </div>
            <a href="list-siswa.php" class="btn btn-secondary btn-sm">&larr; Kembali</a>
        </header>

        <section class="card">
            <?php if ($status === "kosong"): ?>
                <div class="alert alert-danger">
                    Semua kolom wajib diisi dengan data yang valid.
                </div>
            <?php endif; ?>

            <form action="proses-edit.php" method="POST" class="form-stack">
                <input type="hidden" name="id" value="<?= (int) $siswa["id"] ?>">

                <div class="field">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" class="control" value="<?= e($siswa["nama"]) ?>" maxlength="100" required>
                </div>

                <div class="field">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" class="control" maxlength="255" required><?= e($siswa["alamat"]) ?></textarea>
                </div>

                <fieldset class="field">
                    <legend>Jenis Kelamin</legend>
                    <div class="radio-row">
                        <label class="radio-option">
                            <input type="radio" name="jenis_kelamin" value="Laki-laki" <?= $siswa["jenis_kelamin"] === "Laki-laki" ? "checked" : "" ?> required>
                            Laki-laki
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="jenis_kelamin" value="Perempuan" <?= $siswa["jenis_kelamin"] === "Perempuan" ? "checked" : "" ?> required>
                            Perempuan
                        </label>
                    </div>
                </fieldset>

                <div class="field">
                    <label for="agama">Agama</label>
                    <select id="agama" name="agama" class="control" required>
                        <option value="">Pilih agama</option>
                        <?php foreach (DAFTAR_AGAMA as $agama): ?>
                            <option value="<?= e($agama) ?>" <?= $siswa["agama"] === $agama ? "selected" : "" ?>>
                                <?= e($agama) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="sekolah_asal">Sekolah Asal</label>
                    <input type="text" id="sekolah_asal" name="sekolah_asal" class="control" value="<?= e($siswa["sekolah_asal"]) ?>" maxlength="100" required>
                </div>

                <div class="form-actions">
                    <a href="list-siswa.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>