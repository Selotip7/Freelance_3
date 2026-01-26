<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

// Ambil parameter filter jika ada
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? 'all';

// Susun Query Dasar dengan LEFT JOIN agar mahasiswa yang belum KRS tetap muncul
$query_text = "SELECT m.nim, m.nama as nama_mhs, mk.nama as nama_mk, mk.sks, mk.semester 
               FROM mahasiswa m
               LEFT JOIN krs k ON m.nim = k.nim
               LEFT JOIN matkul mk ON k.kode_matkul = mk.kode_matkul
               WHERE (m.nama LIKE '%$search%' OR m.nim LIKE '%$search%')";

// Tambahan filter berdasarkan status KRS
if ($status == 'sudah') {
    $query_text .= " AND k.id IS NOT NULL";
} elseif ($status == 'belum') {
    $query_text .= " AND k.id IS NULL";
}

$query_text .= " ORDER BY m.nim ASC";
$result = $conn->query($query_text);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan KRS - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { poppins: ['Poppins', 'sans-serif'] },
                    colors: {
                        primary: { dark: '#065F46', DEFAULT: '#047857', light: '#10B981' },
                        secondary: { dark: '#1E293B', DEFAULT: '#334155', light: '#64748B' },
                        background: { body: '#F8FAFC', card: '#FFFFFF', muted: '#F1F5F9' },
                        border: { DEFAULT: '#E2E8F0' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background-body font-poppins">
    <header class="bg-primary-dark text-white shadow-lg no-print">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <i class="fas fa-graduation-cap text-3xl"></i>
                <h1 class="text-2xl font-bold">Dashboard Admin</h1>
            </div>
            <button onclick="window.print()" class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg transition">
                <i class="fas fa-print mr-2"></i> Cetak Laporan
            </button>
        </div>
    </header>

    <div class="flex">
        <aside class="w-64 bg-primary-dark min-h-screen no-print">
            <nav class="p-6">
                <ul class="space-y-2 text-white">
                    <li><a href="dashboard.php" class="flex items-center space-x-3 px-4 py-3 hover:bg-primary rounded-lg transition"><i class="fas fa-users w-5"></i><span>Data Mahasiswa</span></a></li>
                    <li><a href="matakuliah/index.php" class="flex items-center space-x-3 px-4 py-3 hover:bg-primary rounded-lg transition"><i class="fas fa-book w-5"></i><span>Mata Kuliah</span></a></li>
                    <li><a href="laporan.php" class="flex items-center space-x-3 px-4 py-3 bg-primary rounded-lg transition"><i class="fas fa-chart-bar w-5"></i><span>Laporan</span></a></li>
                </ul>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            <div class="bg-background-card rounded-xl shadow-lg overflow-hidden border border-border">
                
                <div class="p-6 border-b border-border bg-white no-print">
                    <h2 class="text-2xl font-bold text-secondary-dark mb-4">Laporan Pengambilan KRS</h2>
                    <form method="GET" class="flex flex-wrap gap-4">
                        <div class="flex-1 min-w-[200px]">
                            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari Nama atau NIM..." class="w-full px-4 py-2 border border-border rounded-lg focus:ring-2 focus:ring-primary outline-none">
                        </div>
                        <div class="w-48">
                            <select name="status" class="w-full px-4 py-2 border border-border rounded-lg focus:ring-2 focus:ring-primary outline-none">
                                <option value="all" <?= $status == 'all' ? 'selected' : '' ?>>Semua Mahasiswa</option>
                                <option value="sudah" <?= $status == 'sudah' ? 'selected' : '' ?>>Sudah KRS</option>
                                <option value="belum" <?= $status == 'belum' ? 'selected' : '' ?>>Belum KRS</option>
                            </select>
                        </div>
                        <button type="submit" class="bg-secondary-dark text-white px-6 py-2 rounded-lg hover:bg-secondary transition font-medium">
                            <i class="fas fa-filter mr-2"></i> Filter
                        </button>
                        <a href="laporan.php" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition flex items-center">Reset</a>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-background-muted text-secondary-dark uppercase text-xs font-bold">
                            <tr>
                                <th class="px-6 py-4 text-left">NIM</th>
                                <th class="px-6 py-4 text-left">Mahasiswa</th>
                                <th class="px-6 py-4 text-left">Mata Kuliah</th>
                                <th class="px-6 py-4 text-center">SKS</th>
                                <th class="px-6 py-4 text-center">Sem.</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-semibold text-secondary-dark"><?= $row['nim'] ?></td>
                                    <td class="px-6 py-4 text-secondary-DEFAULT"><?= $row['nama_mhs'] ?></td>
                                    <td class="px-6 py-4">
                                        <?php if ($row['nama_mk']): ?>
                                            <span class="text-secondary-DEFAULT"><?= $row['nama_mk'] ?></span>
                                        <?php else: ?>
                                            <span class="text-red-500 italic text-sm">Belum Ambil KRS</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <?php if ($row['sks']): ?>
                                            <span class="px-2 py-1 bg-primary-light/10 text-primary text-xs font-bold rounded-full"><?= $row['sks'] ?> SKS</span>
                                        <?php else: ?>
                                            <span class="text-gray-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-center text-secondary-light">
                                        <?= $row['semester'] ?? '-' ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic">Data tidak ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <style>
        @media print { 
            .no-print { display: none !important; } 
            aside { display: none !important; } 
            main { width: 100% !important; padding: 0 !important; } 
            .rounded-xl { border: none !important; shadow: none !important; }
        }
    </style>
</body>
</html>