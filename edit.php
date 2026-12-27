<?php
require_once 'models/Pasien.php';
$pasienObj = new Pasien();
$error = "";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$data = $pasienObj->bacaSatu($_GET['id']);
if (!$data) {
    die("Data pasien tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pasienObj->setId($_GET['id']);
        $pasienObj->setNoRM($_POST['no_rm']);
        $pasienObj->setNIK($_POST['nik']);
        $pasienObj->nama_lengkap = $_POST['nama_lengkap'];
        $pasienObj->tanggal_lahir = $_POST['tanggal_lahir'];
        $pasienObj->jenis_kelamin = $_POST['jenis_kelamin'];
        $pasienObj->keluhan = $_POST['keluhan'];

        if ($pasienObj->ubah()) {
            header("Location: index.php?pesan=diperbarui");
            exit;
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pasien - RME</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Edit Data Pasien</h5>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label>No. Rekam Medis</label>
                    <input type="text" name="no_rm" class="form-control" value="<?= htmlspecialchars($data['no_rm']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>NIK (16 Digit)</label>
                    <input type="text" name="nik" class="form-control" maxlength="16" value="<?= htmlspecialchars($data['nik']) ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="<?= $data['tanggal_lahir'] ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L" <?= $data['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="P" <?= $data['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Keluhan Awal</label>
                    <textarea name="keluhan" class="form-control" rows="3"><?= htmlspecialchars($data['keluhan']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
