 <?php
/**
 * KONFIRMASI ALFA ADMIN (UI REV. 1)
 * -----------------------------------
 * Tampilan daftar konfirmasi alfa pending dengan tema Kuning/Dark yang konsisten.
 */

session_start();
date_default_timezone_set('Asia/Jakarta'); 
include '../config/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil data konfirmasi yang statusnya masih 'pending'
$queryKonfirmasi = mysqli_query($koneksi, "
    SELECT ka.*, k.nama, j.nama_jabatan 
    FROM konfirmasi_alfa ka 
    JOIN karyawan k ON ka.id_karyawan = k.id_karyawan 
    JOIN jabatan j ON k.id_jabatan = j.id_jabatan
    WHERE ka.status_konfirmasi = 'pending'
    ORDER BY ka.tanggal ASC
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Alfa - W Creative Nusantara</title>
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
    	<a href="kelola_karyawan.php" class="btn btn-outline-light btn-sm me-2">Kelola Karyawan</a>
        <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container my-5"> 
    <h3 class="text-center mb-4 fw-bold">Konfirmasi Keterangan Alfa (Pending)</h3>
    
    <?php if (isset($_SESSION['notif'])): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?= $_SESSION['notif']; ?>
            <?php unset($_SESSION['notif']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header bg-wcn-dark text-white fw-bold">
            Daftar Alfa yang Membutuhkan Konfirmasi
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle" style="min-width: 700px;">
                    <thead class="bg-wcn-yellow text-wcn-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th>Tanggal Alfa</th>
                            <th>Status Konfirmasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php if (mysqli_num_rows($queryKonfirmasi) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($queryKonfirmasi)): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td class="text-start"><?= htmlspecialchars($row['nama']); ?></td>
                                    <td><?= htmlspecialchars($row['nama_jabatan']); ?></td>
                                    <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
                                    <td>
                                        <span class='badge bg-warning text-dark'>
                                            <?= strtoupper($row['status_konfirmasi']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="proses_konfirmasi.php?id=<?= $row['id_konfirmasi']; ?>&status=diterima" class="btn btn-sm btn-success" onclick="return confirm('Setuju untuk mengonfirmasi status Alfa untuk tanggal ini?')">
                                            Terima (Alfa Final)
                                        </a>
                                        <a href="edit_absensi.php?id_absensi=<?= $row['id_absensi']; ?>&id_konfirmasi=<?= $row['id_konfirmasi']; ?>" class="btn btn-sm btn-danger">
                                            Tolak (Ubah Status)
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan='6'>Tidak ada permintaan konfirmasi alfa yang tertunda.</td>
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