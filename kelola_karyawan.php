 <?php
/**
 * KELOLA KARYAWAN ADMIN (UI REV. 1)
 * -----------------------------------
 * Tampilan CRUD karyawan dengan tema Kuning/Dark yang konsisten.
 */

session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil semua data karyawan
$queryKaryawan = mysqli_query($koneksi, "
    SELECT k.*, j.nama_jabatan 
    FROM karyawan k 
    JOIN jabatan j ON k.id_jabatan = j.id_jabatan
    ORDER BY k.id_karyawan ASC
");

// Ambil semua data jabatan untuk dropdown Tambah/Edit (jika menggunakan form terpisah)
$queryJabatan = mysqli_query($koneksi, "SELECT * FROM jabatan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Karyawan - W Creative Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Gaya Dominan Kuning/Emas (SAMA dengan Dashboard.php) */
        :root {
            --wcn-yellow: #FFC300; 
            --wcn-dark: #2C3E50; 
            --wcn-hover: #FFA500; 
        }

        .bg-wcn-dark { background-color: var(--wcn-dark) !important; }
        .bg-wcn-yellow { background-color: var(--wcn-yellow) !important; color: var(--wcn-dark) !important;}
        .text-wcn-yellow { color: var(--wcn-yellow) !important; }
        .btn-wcn-yellow { 
            background-color: var(--wcn-yellow); 
            border-color: var(--wcn-yellow);
            color: var(--wcn-dark);
        }
        .btn-wcn-yellow:hover {
            background-color: var(--wcn-hover);
            border-color: var(--wcn-hover);
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-wcn-dark px-4">
    <span class="navbar-brand fw-bold text-wcn-yellow">W Creative Nusantara</span>
    <div>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
    	<a href="konfirmasi_alfa.php" class="btn btn-outline-light btn-sm me-2">Konfirmasi Alfa</a>
        <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container my-5"> 
    <h3 class="text-center mb-4 fw-bold">Manajemen Data Karyawan</h3>
    
    <div class="d-flex justify-content-end mb-3">
        <a href="tambah_karyawan.php" class="btn btn-wcn-yellow fw-bold">
            + Tambah Karyawan Baru
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-wcn-dark text-white fw-bold">
            Daftar Karyawan 
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle" style="min-width: 900px;">
                    <thead class="bg-wcn-yellow text-wcn-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Jabatan</th>
                            <th>Status Akun</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php if (mysqli_num_rows($queryKaryawan) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($queryKaryawan)): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td class="text-start"><?= htmlspecialchars($row['nama']); ?></td>
                                    <td><?= htmlspecialchars($row['username']); ?></td>
                                    <td><?= htmlspecialchars($row['nama_jabatan']); ?></td>
                                    <td>
                                        <span class='badge <?= ($row['status'] == 'aktif') ? 'bg-success' : 'bg-secondary'; ?>'>
                                            <?= strtoupper($row['status']); ?>
                                        </span>
                                    </td>
                                    <td><?= strtoupper($row['role']); ?></td>
                                    <td>
                                        <a href="edit_karyawan.php?id=<?= $row['id_karyawan']; ?>" class="btn btn-sm btn-info text-white">Edit</a>
                                        <a href="hapus_karyawan.php?id=<?= $row['id_karyawan']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus <?= htmlspecialchars($row['nama']); ?>? Tindakan ini dapat gagal jika karyawan memiliki data absensi.')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan='7'>Belum ada data karyawan yang terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>