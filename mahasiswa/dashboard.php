<?php
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mahasiswa') {
    header('Location: ../auth/login.php');
    exit;
}

$email = $_SESSION['user']['email'];

$stmt = mysqli_prepare($conn, "SELECT * FROM mahasiswa WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$mahasiswa = mysqli_fetch_assoc($result);

if (!$mahasiswa) {
    session_destroy();
    die('Data mahasiswa tidak valid. Silakan login ulang.');
}

$nim = $mahasiswa['nim'];

$stmt = mysqli_prepare($conn, "
    SELECT IFNULL(SUM(matkul.sks), 0) AS total_sks
    FROM krs
    JOIN matkul ON krs.kode_matkul = matkul.kode_matkul
    WHERE krs.nim = ?
");
mysqli_stmt_bind_param($stmt, "i", $nim);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$dataSks = mysqli_fetch_assoc($result);
$totalSks = (int)$dataSks['total_sks'];

// --- GET LIST MATKUL ---
$stmt = mysqli_prepare($conn, "
    SELECT 
        matkul.kode_matkul,
        matkul.nama,
        matkul.sks,
        matkul.semester
    FROM krs
    JOIN matkul ON krs.kode_matkul = matkul.kode_matkul
    WHERE krs.nim = ?
    ORDER BY matkul.semester ASC, matkul.nama ASC
");
mysqli_stmt_bind_param($stmt, "i", $nim);
mysqli_stmt_execute($stmt);
$resultMatkul = mysqli_stmt_get_result($stmt);

$batasSks = 24;
$persentaseSks = min(100, ($totalSks / $batasSks) * 100);
$jumlahMatkul = mysqli_num_rows($resultMatkul);
$statusKrs = $totalSks > 0 ? 'Aktif' : 'Belum Mengisi';

?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= htmlspecialchars($mahasiswa['nama']) ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        primary: {
                            'light': '#10B981',
                            DEFAULT: '#047857', 
                            'dark': '#065F46',
                            50: '#ecfdf5',
                            100: '#d1fae5',
                        },
                        gray: { 50: '#F9FAFB' }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .hover-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .hover-card:hover { transform: translateY(-4px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <header class="bg-gradient-to-r from-primary-dark to-primary text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                        <i class="fa-solid fa-building-columns text-xl text-white"></i>
                    </div>
                    <div>
                        <h1 class="font-bold text-lg leading-tight">Sistem KRS Online</h1>
                        <p class="text-xs text-white/80 font-medium">Prodi Informatika</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <span class="text-sm font-medium hidden md:block">Halo, <?= explode(' ', $mahasiswa['nama'])[0] ?></span>
                    <a href="../auth/logout.php" class="bg-white/10 hover:bg-red-500/80 hover:text-white text-white/90 p-2 rounded-lg transition" title="Logout">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Ringkasan Studi</h2>
                <p class="text-gray-500 text-sm">Informasi akademik Anda semester ini.</p>
            </div>
            <div class="bg-white px-4 py-2 rounded-full shadow-sm border border-gray-200 text-sm font-medium text-gray-600 flex items-center gap-2">
                <i class="fa-regular fa-id-card text-primary"></i>
                NIM: <span class="text-gray-900 font-bold"><?= htmlspecialchars($mahasiswa['nim']) ?></span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <div class="bg-gradient-to-br from-primary to-primary-dark rounded-2xl p-6 text-white shadow-lg hover-card relative overflow-hidden group">
                <div class="absolute right-0 top-0 opacity-10 transform translate-x-2 -translate-y-2 group-hover:scale-110 transition">
                    <i class="fa-solid fa-chart-pie text-8xl"></i>
                </div>
                <div class="relative z-10">
                    <p class="text-primary-100 text-sm font-medium mb-1">Total SKS Diambil</p>
                    <div class="flex items-baseline gap-1 mb-4">
                        <span class="text-4xl font-bold"><?= $totalSks ?></span>
                        <span class="text-lg opacity-80">/ <?= $batasSks ?></span>
                    </div>
                    <div class="w-full bg-black/20 rounded-full h-2">
                        <div class="bg-white h-2 rounded-full transition-all duration-1000" style="width: <?= $persentaseSks ?>%"></div>
                    </div>
                    <p class="text-xs mt-2 text-primary-100"><?= $batasSks - $totalSks ?> SKS tersisa</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover-card">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                        <i class="fa-solid fa-layer-group text-xl"></i>
                    </div>
                </div>
                <h3 class="text-gray-500 text-sm font-medium">Semester Aktif</h3>
                <p class="text-3xl font-bold text-gray-800"><?= htmlspecialchars($mahasiswa['semester']) ?></p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover-card">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-orange-50 rounded-xl text-orange-500">
                        <i class="fa-solid fa-book text-xl"></i>
                    </div>
                </div>
                <h3 class="text-gray-500 text-sm font-medium">Mata Kuliah</h3>
                <p class="text-3xl font-bold text-gray-800"><?= $jumlahMatkul ?> <span class="text-sm font-normal text-gray-400">Matkul</span></p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover-card flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="p-3 bg-purple-50 rounded-xl text-purple-600">
                            <i class="fa-solid fa-clipboard-check text-xl"></i>
                        </div>
                        <span class="px-2 py-1 rounded text-xs font-bold <?= $totalSks > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' ?>">
                            <?= $statusKrs ?>
                        </span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-medium">Status KRS</h3>
                </div>
                <a href="krs.php" class="mt-4 w-full block text-center bg-gray-50 hover:bg-primary hover:text-white text-gray-600 font-medium py-2 rounded-lg text-sm transition border border-gray-200 hover:border-primary">
                    Kelola KRS <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-primary"></i> Kartu Rencana Studi (KRS)
                </h3>
                
                <div class="flex gap-2">
                    <a href="../report/krs_print.php" target="_blank" class="px-4 py-2 bg-white border border-gray-300 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-50 hover:text-primary transition flex items-center gap-2">
                        <i class="fa-solid fa-print"></i> Cetak
                    </a>
                    <a href="krs.php" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-dark shadow-md shadow-primary/20 transition flex items-center gap-2">
                        <i class="fa-solid fa-pen-to-square"></i> Edit KRS
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <?php if ($jumlahMatkul > 0): ?>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                            <th class="px-6 py-4 font-semibold w-16 text-center">No</th>
                            <th class="px-6 py-4 font-semibold">Kode Matkul</th>
                            <th class="px-6 py-4 font-semibold">Nama Mata Kuliah</th>
                            <th class="px-6 py-4 font-semibold text-center">Semester</th>
                            <th class="px-6 py-4 font-semibold text-center">SKS</th>
                            <th class="px-6 py-4 font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php 
                        $no = 1;
                        mysqli_data_seek($resultMatkul, 0); // Reset pointer
                        while ($mk = mysqli_fetch_assoc($resultMatkul)): 
                        ?>
                        <tr class="hover:bg-primary-50/30 transition duration-150">
                            <td class="px-6 py-4 text-center text-gray-500 text-sm"><?= $no++ ?></td>
                            <td class="px-6 py-4">
                                <span class="bg-gray-100 text-gray-600 text-xs font-mono px-2 py-1 rounded border border-gray-200">
                                    <?= htmlspecialchars($mk['kode_matkul']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-800 block"><?= htmlspecialchars($mk['nama']) ?></span>
                            </td>
                            <td class="px-6 py-4 text-center text-gray-500 text-sm">
                                <?= $mk['semester'] ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-bold text-gray-700"><?= $mk['sks'] ?></span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-full font-bold border border-green-200 flex items-center justify-center gap-1 w-fit mx-auto">
                                    <i class="fa-solid fa-check"></i> Diambil
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <tr class="bg-gray-50 border-t border-gray-200">
                            <td colspan="4" class="px-6 py-3 text-right font-bold text-gray-600 text-sm uppercase">Total SKS</td>
                            <td class="px-6 py-3 text-center font-bold text-primary text-lg"><?= $totalSks ?></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                            <i class="fa-solid fa-clipboard-list text-3xl text-gray-300"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-gray-800">KRS Masih Kosong</h4>
                        <p class="text-gray-500 text-sm mb-6 max-w-sm">Anda belum mengambil mata kuliah apapun untuk semester ini. Silakan ambil mata kuliah sekarang.</p>
                        <a href="krs.php" class="px-6 py-3 bg-primary text-white rounded-xl shadow-lg shadow-primary/30 hover:bg-primary-dark transition font-medium">
                            Ambil Mata Kuliah Sekarang
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </main>

    <footer class="bg-white border-t border-gray-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
            <p>&copy; <?= date('Y') ?> Universitas Ahmad Dahlan V2. All rights reserved.</p>
            <p>Sistem Informasi Akademik v2.0</p>
        </div>
    </footer>

</body>
</html>