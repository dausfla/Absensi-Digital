 <?php
/**
 * PROSES ABSENSI KARYAWAN (FINAL REV. 5 - TANPA DETAIL/BUKTI)
 * -----------------------
 * Kembali ke logika awal: Hanya mencatat status (hadir/izin/sakit/alfa) di kolom 'keterangan'.
 */

session_start();
date_default_timezone_set('Asia/Jakarta'); 

include '../config/koneksi.php'; 

// Cek otentikasi
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'karyawan' || !isset($_SESSION['id_karyawan'])) {
    header("Location: ../login.php");
    exit;
}

$id_karyawan = $_SESSION['id_karyawan'];
$tanggal_hari_ini = date('Y-m-d');
$jam_sekarang = date('H:i:s');
$aksi = $_POST['aksi'] ?? '';

// Sanitize data
$id_karyawan_bersih = mysqli_real_escape_string($koneksi, $id_karyawan);
$tanggal_bersih = mysqli_real_escape_string($koneksi, $tanggal_hari_ini);
$jam_bersih = mysqli_real_escape_string($koneksi, $jam_sekarang);

if ($aksi == 'masuk') {
    // Ambil keterangan dari form (izin, sakit, atau hadir)
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan'] ?? 'alfa');
    
    // 1. Cek apakah sudah ada data absensi hari ini 
    $cek = mysqli_query($koneksi, "
        SELECT id_absensi FROM absensi 
        WHERE id_karyawan = '$id_karyawan_bersih' AND tanggal = '$tanggal_bersih'
    ");
    
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['notif'] = "Anda sudah memiliki catatan absensi hari ini. Tidak dapat absen masuk lagi.";
        header("Location: dashboard.php");
        exit;
    } 

    // 2. Persiapkan nilai Jam Masuk (Hadir vs Non-Hadir)
    // Jika keterangan adalah 'hadir', catat jam masuk. Selain itu, jam masuk NULL.
    $jam_masuk_value = ($keterangan == 'hadir') ? "'$jam_bersih'" : 'NULL';


    // 3. Lakukan Absen Masuk (INSERT) 
    // TIDAK ADA KOLOM detail_keterangan dan bukti_file di query ini
    $insert = mysqli_query($koneksi, "
        INSERT INTO absensi (id_karyawan, tanggal, jam_masuk, jam_keluar, keterangan) 
        VALUES ('$id_karyawan_bersih', '$tanggal_bersih', $jam_masuk_value, NULL, '$keterangan')
    ");

    if ($insert) {
        if ($keterangan == 'hadir') {
            $_SESSION['notif'] = "Absen **MASUK** berhasil dicatat pada $jam_sekarang. Jangan lupa Absen Pulang!";
        } else {
             $_SESSION['notif'] = "Keterangan kehadiran berhasil dicatat sebagai **".ucfirst($keterangan)."**.";
        }
    } else {
        $_SESSION['notif'] = "Error saat mencatat absensi: " . mysqli_error($koneksi);
    }

} elseif ($aksi == 'keluar') {
    // Logika Absen Keluar tetap sama
    
    $cek = mysqli_query($koneksi, "
        SELECT id_absensi, jam_masuk, jam_keluar, keterangan FROM absensi 
        WHERE id_karyawan = '$id_karyawan_bersih' AND tanggal = '$tanggal_bersih'
    ");

    if ($data = mysqli_fetch_assoc($cek)) {
        if ($data['keterangan'] != 'hadir') {
            $_SESSION['notif'] = "Absen Pulang tidak diperlukan karena status Anda hari ini adalah **".ucfirst($data['keterangan'])."**.";
        } elseif (empty($data['jam_masuk'])) {
            $_SESSION['notif'] = "Anda belum absen masuk hari ini. Silakan Absen Masuk terlebih dahulu.";
        } elseif (empty($data['jam_keluar'])) {
            $update = mysqli_query($koneksi, "
                UPDATE absensi SET jam_keluar = '$jam_bersih' 
                WHERE id_absensi = '{$data['id_absensi']}'
            ");
            
            if ($update) {
                $_SESSION['notif'] = "Absen **PULANG** berhasil dicatat pada $jam_sekarang. Terima kasih!";
            } else {
                $_SESSION['notif'] = "Error saat absen keluar: " . mysqli_error($koneksi);
            }
        } else {
            $_SESSION['notif'] = "Anda sudah absen masuk dan pulang hari ini.";
        }
    } else {
        $_SESSION['notif'] = "Anda belum melakukan absen masuk hari ini.";
    }
}

header("Location: dashboard.php");
exit;
?>