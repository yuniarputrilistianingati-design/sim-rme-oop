<?php
require_once 'models/Pasien.php';
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pasien = new Pasien();
        // Menggunakan Setter (Encapsulation)
        $pasien->setNoRM($_POST['no_rm']);
        $pasien->setNIK($_POST['nik']);
        
        // Mengisi Property Public
        $pasien->nama_lengkap = $_POST['nama_lengkap'];
        $pasien->tanggal_lahir = $_POST['tanggal_lahir'];
        $pasien->jenis_kelamin = $_POST['jenis_kelamin'];
        $pasien->keluhan = $_POST['keluhan'];

        if ($pasien->simpan()) {
            header("Location: index.php?pesan=disimpan");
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
    <title>Tambah Pasien - RME</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Registrasi Pasien Baru</h5>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label>No. Rekam Medis</label>
                    <input type="text" name="no_rm" class="form-control" placeholder="Contoh: RM-001" required>
                </div>
                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>NIK (16 Digit)</label>
                    <input type="text" name="nik" class="form-control" maxlength="16" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Keluhan Awal</label>
                    <textarea name="keluhan" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-success">Simpan Data</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
