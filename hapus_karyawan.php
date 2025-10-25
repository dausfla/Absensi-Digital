 <?php
/**
 * HAPUS KARYAWAN
 * -------------------
 * Memperbaiki masalah Foreign Key Constraint.
 * Menggunakan Transaksi untuk menghapus data terkait di tabel absensi dan konfirmasi_alfa terlebih dahulu.
 */
session_start();
include '../config/koneksi.php';

// Cek otentikasi
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// 1. Ambil ID Karyawan
$id_karyawan = $_GET['id'] ?? '';

if (empty($id_karyawan)) {
    $_SESSION['notif'] = "Error: ID Karyawan tidak ditemukan.";
    header("Location: kelola_karyawan.php");
    exit;
}

$id_karyawan_bersih = mysqli_real_escape_string($koneksi, $id_karyawan);
$nama_karyawan = ''; // Akan diisi jika penghapusan berhasil

// Mulai Transaksi
mysqli_begin_transaction($koneksi);

try {
    // Ambil nama karyawan sebelum dihapus (untuk notifikasi)
    $query_nama = mysqli_query($koneksi, "SELECT nama FROM karyawan WHERE id_karyawan = '$id_karyawan_bersih'");
    $data_nama = mysqli_fetch_assoc($query_nama);
    if ($data_nama) {
        $nama_karyawan = $data_nama['nama'];
    }

    // --- Langkah 1: Hapus data terkait di tabel konfirmasi_alfa ---
    $delete_konfirmasi = mysqli_query($koneksi, "
        DELETE FROM konfirmasi_alfa WHERE id_karyawan = '$id_karyawan_bersih'
    ");
    if (!$delete_konfirmasi) {
        throw new Exception("Gagal menghapus riwayat konfirmasi.");
    }

    // --- Langkah 2: Hapus data terkait di tabel absensi ---
    $delete_absensi = mysqli_query($koneksi, "
        DELETE FROM absensi WHERE id_karyawan = '$id_karyawan_bersih'
    ");
    if (!$delete_absensi) {
        throw new Exception("Gagal menghapus riwayat absensi.");
    }
    
    // --- Langkah 3: Hapus data karyawan itu sendiri ---
    $delete_karyawan = mysqli_query($koneksi, "
        DELETE FROM karyawan WHERE id_karyawan = '$id_karyawan_bersih'
    ");
    if (!$delete_karyawan) {
        throw new Exception("Gagal menghapus data karyawan.");
    }

    // Commit Transaksi jika semua query berhasil
    mysqli_commit($koneksi);
    
    $_SESSION['notif'] = "Karyawan **$nama_karyawan** dan seluruh riwayatnya berhasil dihapus.";

} catch (Exception $e) {
    // Rollback Transaksi jika ada error di salah satu query
    mysqli_rollback($koneksi);
    $_SESSION['notif'] = "Gagal menghapus karyawan: " . $e->getMessage() . " Silakan coba lagi. (Error DB: " . mysqli_error($koneksi) . ")";
}

// Redirect kembali ke halaman kelola karyawan
header("Location: kelola_karyawan.php");
exit;
?>