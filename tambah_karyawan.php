 <?php
session_start();
include '../config/koneksi.php';

// CEK OTENTIKASI
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$notif = '';

// Ambil data jabatan untuk dropdown
$queryJabatan = mysqli_query($koneksi, "SELECT * FROM jabatan ORDER BY nama_jabatan ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $id_jabatan = mysqli_real_escape_string($koneksi, $_POST['id_jabatan']);
    $role = mysqli_real_escape_string($koneksi, $_POST['role']);
    
    // --- PERBAIKAN: CEK DUPLIKAT USERNAME ---
    $cek_username = mysqli_query($koneksi, "SELECT username FROM karyawan WHERE username = '$username'");
    if (mysqli_num_rows($cek_username) > 0) {
        $notif = "Gagal: Username '$username' sudah terdaftar. Silakan gunakan username lain.";
    } else {
        // PERHATIAN: Di sini kita menggunakan password string biasa sesuai data dump.
        // Sebaiknya, ganti dengan HASH (misal: password_hash($password, PASSWORD_DEFAULT))
        
        $insert = mysqli_query($koneksi, "
            INSERT INTO karyawan (nama, username, password, id_jabatan, status, role) 
            VALUES ('$nama', '$username', '$password', '$id_jabatan', 'aktif', '$role')
        ");

        if ($insert) {
            $_SESSION['notif'] = "Karyawan **$nama** berhasil ditambahkan.";
            header("Location: kelola_karyawan.php");
            exit;
        } else {
            $notif = "Gagal menambahkan karyawan: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Karyawan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">Tambah Karyawan Baru</span>
    <div>
        <a href="kelola_karyawan.php" class="btn btn-outline-light btn-sm">Kembali</a>
    </div>
</nav>

<div class="container my-5">
    <h3 class="mb-4 fw-bold">Form Tambah Karyawan</h3>
    
    <?php if ($notif): ?>
        <div class="alert alert-danger"><?= $notif; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Username (untuk Login)</label>
                    <input type="text" name="username" id="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="id_jabatan" class="form-label">Jabatan</label>
                    <select name="id_jabatan" id="id_jabatan" class="form-select" required>
                        <option value="">-- Pilih Jabatan --</option>
                        <?php while ($j = mysqli_fetch_assoc($queryJabatan)): ?>
                            <option value="<?= $j['id_jabatan']; ?>"><?= $j['nama_jabatan']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="role" class="form-label">Hak Akses (Role)</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="karyawan" selected>Karyawan</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Karyawan</button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>