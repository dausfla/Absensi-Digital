 <?php
include '../config/koneksi.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM karyawan WHERE id_karyawan='$id'"));
$jabatan = mysqli_query($koneksi, "SELECT * FROM jabatan ORDER BY nama_jabatan ASC");

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $id_jabatan = $_POST['id_jabatan'];
    $status = $_POST['status'];
    $role = $_POST['role'];

    $query = "UPDATE karyawan SET 
                nama='$nama', username='$username', password='$password',
                id_jabatan='$id_jabatan', status='$status', role='$role'
              WHERE id_karyawan='$id'";
    mysqli_query($koneksi, $query);

    header("Location: kelola_karyawan.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Karyawan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-warning text-dark">
      <h5>Edit Karyawan</h5>
    </div>
    <div class="card-body">
      <form method="POST">
        <div class="mb-3">
          <label>Nama</label>
          <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Username</label>
          <input type="text" name="username" value="<?= $data['username'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Password</label>
          <input type="text" name="password" value="<?= $data['password'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Jabatan</label>
          <select name="id_jabatan" class="form-select" required>
            <?php while($j = mysqli_fetch_assoc($jabatan)) { ?>
              <option value="<?= $j['id_jabatan'] ?>" <?= $data['id_jabatan'] == $j['id_jabatan'] ? 'selected' : '' ?>>
                <?= $j['nama_jabatan'] ?>
              </option>
            <?php } ?>
          </select>
        </div>
        <div class="mb-3">
          <label>Status</label>
          <select name="status" class="form-select">
            <option value="aktif" <?= $data['status']=='aktif'?'selected':'' ?>>Aktif</option>
            <option value="nonaktif" <?= $data['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
          </select>
        </div>
        <div class="mb-3">
          <label>Role</label>
          <select name="role" class="form-select">
            <option value="karyawan" <?= $data['role']=='karyawan'?'selected':'' ?>>Karyawan</option>
            <option value="admin" <?= $data['role']=='admin'?'selected':'' ?>>Admin</option>
          </select>
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="kelola_karyawan.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
