<?php
require_once 'models/Pasien.php';

// Instansiasi Object dari Class Pasien
$pasienObj = new Pasien();

// Proses Hapus Data (Delete)
if (isset($_GET['hapus_id'])) {
    $pasienObj->hapus($_GET['hapus_id']);
    header("Location: index.php?pesan=dihapus");
    exit;
}

// Ambil semua data (Read)
$dataPasien = $pasienObj->bacaSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>RME Sederhana - OOP PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Data Rekam Medis Pasien (OOP)</h4>
            <a href="tambah.php" class="btn btn-light btn-sm">+ Tambah Pasien Baru</a>
        </div>
        <div class="card-body">
            <?php if (isset($_GET['pesan'])): ?>
                <div class="alert alert-success">Data berhasil <?= htmlspecialchars($_GET['pesan']) ?>!</div>
            <?php endif; ?>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No. RM</th>
                        <th>Nama Lengkap</th>
                        <th>NIK</th>
                        <th>Tgl Lahir / JK</th>
                        <th>Keluhan Awal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dataPasien)): ?>
                        <tr><td colspan="6" class="text-center">Belum ada data pasien.</td></tr>
                    <?php else: ?>
                        <?php foreach ($dataPasien as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['no_rm']) ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($row['nik']) ?></td>
                            <td><?= $row['tanggal_lahir'] ?> (<?= $row['jenis_kelamin'] ?>)</td>
                            <td><?= htmlspecialchars($row['keluhan']) ?></td>
                            <td>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="index.php?hapus_id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
