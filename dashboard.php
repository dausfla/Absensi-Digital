 <?php
session_start();
date_default_timezone_set('Asia/Jakarta'); 
include '../config/koneksi.php';

// 1. CEK OTENTIKASI DAN OTORISASI
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// 2. TENTUKAN FILTER BULAN DAN TAHUN
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$bulan_bersih = mysqli_real_escape_string($koneksi, $bulan);
$tahun_bersih = mysqli_real_escape_string($koneksi, $tahun);

// 3. AMBIL DATA RINGKASAN LENGKAP UNTUK GRAFIK
$status_counts = [];
$status_list = ['hadir', 'izin', 'sakit', 'alfa'];
$total_semua_absensi = 0;

foreach ($status_list as $status) {
    $query = mysqli_query($koneksi, "
        SELECT COUNT(*) AS total 
        FROM absensi 
        WHERE MONTH(tanggal)='$bulan_bersih' 
        AND YEAR(tanggal)='$tahun_bersih' 
        AND keterangan='$status'
    ");
    $data = mysqli_fetch_assoc($query);
    $status_counts[$status] = $data['total'] ?? 0;
    $total_semua_absensi += $status_counts[$status];
}

// Data yang digunakan di tampilan ringkasan:
$totalHadir = $status_counts['hadir'];
$totalAlfa = $status_counts['alfa'];

// Data untuk Chart.js (dalam format JSON)
$chart_labels = json_encode(['Hadir', 'Izin', 'Sakit', 'Alfa']);
$chart_data = json_encode(array_values($status_counts));
$chart_colors = json_encode(['#198754', '#0dcaf0', '#ffc107', '#dc3545']); // Hijau, Biru Muda, Kuning, Merah

// 4. AMBIL DATA ABSENSI LENGKAP (Tabel Detail)
$queryAbsensi = mysqli_query($koneksi, "
    SELECT a.*, k.nama, j.nama_jabatan 
    FROM absensi a 
    JOIN karyawan k ON a.id_karyawan = k.id_karyawan 
    JOIN jabatan j ON k.id_jabatan = j.id_jabatan 
    WHERE MONTH(a.tanggal)='$bulan_bersih' 
    AND YEAR(a.tanggal)='$tahun_bersih' 
    ORDER BY a.tanggal DESC, a.keterangan ASC
");

// Array mapping bulan Indonesia
$nama_bulan_id = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', 
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', 
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];
$bulan_terpilih_nama = $nama_bulan_id[$bulan] ?? 'Bulan Tidak Valid';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - W Creative Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        /* Gaya Dominan Kuning/Emas */
        :root {
            --wcn-yellow: #FFC300; /* Kuning Emas Cerah */
            --wcn-dark: #2C3E50; /* Biru Tua/Gelap Elegan */
            --wcn-hover: #FFA500; /* Kuning Oranye */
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
        .card-ringkasan-wcn {
            border-left: 5px solid var(--wcn-yellow);
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-wcn-dark px-4">
    <span class="navbar-brand fw-bold text-wcn-yellow">W Creative Nusantara</span>
    <div>
        <a href="kelola_karyawan.php" class="btn btn-outline-light btn-sm me-2">Kelola Karyawan</a>
    	<a href="konfirmasi_alfa.php" class="btn btn-outline-light btn-sm me-2">Konfirmasi Alfa</a>
        <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container-fluid my-5"> 
    <h3 class="text-center mb-4 fw-bold">Dashboard Absensi <span class="text-wcn-yellow"><?= $bulan_terpilih_nama . ' ' . $tahun; ?></span></h3>

    <form method="GET" class="row justify-content-center mb-4">
        <div class="col-md-3">
            <select name="bulan" class="form-select">
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <?php $selected = ($bulan == $i) ? 'selected' : ''; ?>
                    <option value="<?= $i; ?>" <?= $selected; ?>>
                        <?= date('F', mktime(0, 0, 0, $i, 10)); ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="tahun" class="form-select">
                <?php for ($t = 2023; $t <= date('Y'); $t++): ?>
                    <?php $selected = ($tahun == $t) ? 'selected' : ''; ?>
                    <option value="<?= $t; ?>" <?= $selected; ?>>
                        <?= $t; ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-wcn-yellow w-100">Filter</button>
        </div>
    </form>
    
    <div class="row mb-5">
        
        <div class="col-md-7 mb-4">
            <div class="card shadow-sm h-100 p-3">
                <div class="card-header bg-white border-0 fw-bold">
                    Persentase Status Kehadiran Bulan Ini (Total: <?= $total_semua_absensi; ?> Data)
                </div>
                <div class="card-body">
                    <canvas id="absensiChart"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="card shadow-sm h-100 p-3">
                <div class="card-header bg-white border-0 fw-bold">
                    Ringkasan Total Status
                </div>
                <div class="card-body">
                    <?php 
                        // Fungsi untuk membuat card ringkasan
                        function create_summary_card($label, $total, $color_class) {
                            return "
                                <div class='d-flex justify-content-between align-items-center mb-3 p-3 {$color_class} text-white rounded shadow-sm'>
                                    <h6 class='mb-0'>Total " . $label . "</h6>
                                    <h3 class='mb-0 fw-bold'>" . $total . "</h3>
                                </div>
                            ";
                        }
                    ?>
                    <?= create_summary_card('Hadir', $status_counts['hadir'], 'bg-success'); ?>
                    <?= create_summary_card('Izin', $status_counts['izin'], 'bg-info'); ?>
                    <?= create_summary_card('Sakit', $status_counts['sakit'], 'bg-warning text-dark'); ?>
                    <?= create_summary_card('Alfa', $status_counts['alfa'], 'bg-danger'); ?>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-wcn-dark text-white fw-bold">
            Daftar Detail Absensi (Semua Status)
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle" style="min-width: 800px;">
                    <thead class="bg-wcn-yellow text-wcn-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Tanggal</th>
                            <th>Masuk/Keluar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php if (mysqli_num_rows($queryAbsensi) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($queryAbsensi)): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td class="text-start"><?= $row['nama']; ?></td>
                                    <td><?= $row['nama_jabatan']; ?></td>
                                    <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
                                    <td>
                                        <small>M: <?= $row['jam_masuk'] ?? '-'; ?></small><br>
                                        <small>K: <?= $row['jam_keluar'] ?? '-'; ?></small>
                                    </td>
                                    <td>
                                        <?php 
                                            // Menentukan badge class berdasarkan keterangan
                                            $badge_class = 'bg-secondary';
                                            if ($row['keterangan'] == 'hadir') $badge_class = 'bg-success';
                                            if ($row['keterangan'] == 'alfa') $badge_class = 'bg-danger'; 
                                            if ($row['keterangan'] == 'sakit') $badge_class = 'bg-warning text-dark';
                                            if ($row['keterangan'] == 'izin') $badge_class = 'bg-info';
                                        ?>
                                        <span class='badge <?= $badge_class; ?>'>
                                            <?= strtoupper($row['keterangan']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan='6'>Belum ada data absensi untuk periode ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const totalAbsensi = <?= $total_semua_absensi ?>;
        
        // Hanya tampilkan grafik jika ada data
        if (totalAbsensi > 0) {
            const ctx = document.getElementById('absensiChart');
            
            // Ambil data PHP yang sudah di-encode
            const labels = <?= $chart_labels; ?>;
            const data = <?= $chart_data; ?>;
            const backgroundColors = <?= $chart_colors; ?>;

            new Chart(ctx, {
                type: 'bar', // Menggunakan chart batang
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Absensi',
                        data: data,
                        backgroundColor: backgroundColors,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Jumlah Data'
                            },
                            // Memastikan label sumbu y adalah bilangan bulat
                            ticks: {
                                precision: 0
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false // Sembunyikan legenda karena warnanya jelas
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    // Hitung persentase
                                    const value = context.raw;
                                    const percentage = totalAbsensi > 0 ? ((value / totalAbsensi) * 100).toFixed(2) : 0;
                                    
                                    return label + value + ' (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
</body>
</html>