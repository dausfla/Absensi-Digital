 <?php
// Pengaturan Koneksi Database
$host = "localhost";
$user = "root"; // Sesuaikan dengan user database Anda
$pass = ""; // Sesuaikan dengan password database Anda
$database = "db_absensi_wcn"; // Nama database sesuai dump SQL

$koneksi = mysqli_connect($host, $user, $pass, $database);

// Cek koneksi
if (mysqli_connect_errno()){
    echo "Koneksi database gagal : " . mysqli_connect_error();
    exit();
}

// Atur karakter set
mysqli_set_charset($koneksi, "utf8");
?>