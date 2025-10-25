<?php
session_start();
include '../config/koneksi.php';

// Cek apakah sudah login sebagai admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// --- Tambah Data ---
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $id_jabatan = $_POST['id_jabatan'];
    $status = $_POST['status'];

    mysqli_query($koneksi, "INSERT INTO karyawan (nama, username, password, id_jabatan, status) 
                            VALUES ('$nama', '$username', '$password', '$id_jabatan', '$status')");
    header("Location: data_karyawan.php");
    exit;
}

// --- Edit Data ---
if (isset($_POST['edit'])) {
    $id = $_POST['id_karyawan'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $id_jabatan = $_POST['id_jabatan'];
    $status = $_POST['status'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($koneksi, "UPDATE karyawan SET nama='$nama', username='$username', password='$password', id_jabatan='$id_jabatan', status='$status' WHERE id_karyawan='$id'");
    } else {
        mysqli_query($koneksi, "UPDATE karyawan SET nama='$nama', username='$username', id_jabatan='$id_jabatan', status='$status' WHERE id_karyawan='$id'");
    }

    header("Location: data_karyawan.php");
    exit;
}

// --- Hapus Data ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM karyawan WHERE id_karyawan='$id'");
    header("Location: data_karyawan.php");
    exit;
}

// Ambil data karyawan + jabatan
$data_karyawan = mysqli_query($koneksi, "
    SELECT karyawan.*, jabatan.nama_jabatan 
    FROM karyawan 
    JOIN jabatan ON karyawan.id_jabatan = jabatan.id_jabatan
    ORDER BY id_karyawan DESC
");

// Ambil data jabatan (untuk form tambah/edit)
$data_jabatan = mysqli_query($koneksi, "SELECT * FROM jabatan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan | W. Creative Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">W Creative Nusantara</a>
        <div class="d-flex">
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-4 text-center">Kelola Data Karyawan</h3>

    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Karyawan</button>

    <!-- Tabel Data -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($data_karyawan)) { ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nama']; ?></td>
                            <td><?= $row['username']; ?></td>
                            <td><?= $row['nama_jabatan']; ?></td>
                            <td><?= ucfirst($row['status']); ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id_karyawan']; ?>">Edit</button>
                                <a href="?hapus=<?= $row['id_karyawan']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="editModal<?= $row['id_karyawan']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST">
                                        <div class="modal-header bg-warning">
                                            <h5 class="modal-title">Edit Karyawan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id_karyawan" value="<?= $row['id_karyawan']; ?>">
                                            <div class="mb-3">
                                                <label>Nama</label>
                                                <input type="text" name="nama" value="<?= $row['nama']; ?>" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Username</label>
                                                <input type="text" name="username" value="<?= $row['username']; ?>" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Password (kosongkan jika tidak diubah)</label>
                                                <input type="password" name="password" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>Jabatan</label>
                                                <select name="id_jabatan" class="form-select" required>
                                                    <?php
                                                    mysqli_data_seek($data_jabatan, 0);
                                                    while ($jab = mysqli_fetch_assoc($data_jabatan)) {
                                                        $selected = ($jab['id_jabatan'] == $row['id_jabatan']) ? 'selected' : '';
                                                        echo "<option value='{$jab['id_jabatan']}' $selected>{$jab['nama_jabatan']}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label>Status</label>
                                                <select name="status" class="form-select" required>
                                                    <option value="aktif" <?= $row['status']=='aktif'?'selected':''; ?>>Aktif</option>
                                                    <option value="nonaktif" <?= $row['status']=='nonaktif'?'selected':''; ?>>Nonaktif</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="edit" class="btn btn-warning">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Karyawan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jabatan</label>
                        <select name="id_jabatan" class="form-select" required>
                            <option value="">-- Pilih Jabatan --</option>
                            <?php
                            mysqli_data_seek($data_jabatan, 0);
                            while ($jab = mysqli_fetch_assoc($data_jabatan)) {
                                echo "<option value='{$jab['id_jabatan']}'>{$jab['nama_jabatan']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
