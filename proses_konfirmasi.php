 <?php
/**
 * PROSES KONFIRMASI ALFA
 * ----------------------
 * Menangani persetujuan atau penolakan permintaan konfirmasi alfa.
 */

session_start();
include '../config/koneksi.php'; 

// Cek otentikasi
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil ID Konfirmasi dan Status Aksi
$id_konfirmasi = $_GET['id'] ?? '';
$status_aksi = $_GET['status'] ?? ''; // 'diterima' atau 'ditolak'

if (empty($id_konfirmasi) || !in_array($status_aksi, ['diterima', 'ditolak'])) {
    $_SESSION['notif'] = "Aksi tidak valid.";
    header("Location: konfirmasi_alfa.php");
    exit;
}

// Sanitize input
$id_konfirmasi_bersih = mysqli_real_escape_string($koneksi, $id_konfirmasi);
$status_aksi_bersih = mysqli_real_escape_string($koneksi, $status_aksi);

// 1. Update status di tabel konfirmasi_alfa
$update_konfirmasi = mysqli_query($koneksi, "
    UPDATE konfirmasi_alfa 
    SET status_konfirmasi = '$status_aksi_bersih' 
    WHERE id_konfirmasi = '$id_konfirmasi_bersih'
");

if (!$update_konfirmasi) {
    $_SESSION['notif'] = "Gagal memperbarui status konfirmasi: " . mysqli_error($koneksi);
    header("Location: konfirmasi_alfa.php");
    exit;
}

// 2. Jika DITERIMA, UPDATE keterangan di tabel absensi
if ($status_aksi == 'diterima') {
    // Ambil detail absensi dari tabel konfirmasi_alfa
    $query_detail = mysqli_query($koneksi, "
        SELECT id_karyawan, tanggal FROM konfirmasi_alfa 
        WHERE id_konfirmasi = '$id_konfirmasi_bersih'
    ");
    $detail = mysqli_fetch_assoc($query_detail);

    if ($detail) {
        $id_karyawan_bersih = mysqli_real_escape_string($koneksi, $detail['id_karyawan']);
        $tanggal_bersih = mysqli_real_escape_string($koneksi, $detail['tanggal']);
        
        // Asumsi konfirmasi 'diterima' berarti karyawan Izin (bisa dimodifikasi jika ada form lebih detail)
        $new_keterangan = 'izin'; 

        // Update keterangan di tabel absensi (mengubah status Alfa menjadi Izin)
        $update_absensi = mysqli_query($koneksi, "
            UPDATE absensi 
            SET keterangan = '$new_keterangan', jam_masuk = NULL, jam_keluar = NULL
            WHERE id_karyawan = '$id_karyawan_bersih' 
            AND tanggal = '$tanggal_bersih'
        ");

        if ($update_absensi) {
            $_SESSION['notif'] = "Konfirmasi **DITERIMA**. Status absensi karyawan berhasil diubah menjadi **".strtoupper($new_keterangan)."**.";
        } else {
            $_SESSION['notif'] = "Konfirmasi diterima, namun GAGAL memperbarui absensi: " . mysqli_error($koneksi);
        }
    }
} elseif ($status_aksi == 'ditolak') {
    // Jika DITOLAK, status di absensi tetap 'alfa' (tidak perlu update lagi)
    $_SESSION['notif'] = "Konfirmasi **DITOLAK**. Status absensi karyawan tetap **ALFA**.";
}


header("Location: konfirmasi_alfa.php");
exit;
?>