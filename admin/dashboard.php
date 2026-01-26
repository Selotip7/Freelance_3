<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

// if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
//     header('Location: ../auth/login.php');
//     exit;
// }

// Ambil data mahasiswa dari database
$query = "SELECT * FROM mahasiswa ORDER BY nim ASC";
$result = $conn->query($query);

$mahasiswa = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $mahasiswa[] = $row;
    }
}

// Tampilkan pesan sukses jika ada
$success_message = isset($_SESSION['success']) ? $_SESSION['success'] : '';
unset($_SESSION['success']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Data Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            dark: '#065F46',
                            DEFAULT: '#047857',
                            light: '#10B981',
                        },
                        secondary: {
                            dark: '#1E293B',
                            DEFAULT: '#334155',
                            light: '#64748B',
                        },
                        accent: {
                            amber: '#D97706',
                            red: '#DC2626',
                            blue: '#2563EB',
                        },
                        background: {
                            body: '#F8FAFC',
                            card: '#FFFFFF',
                            muted: '#F1F5F9',
                        },
                        border: {
                            DEFAULT: '#E2E8F0',
                            focus: '#34D399',
                        }
                    }
                }
            }
    }
</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-background-body font-poppins">
    <!-- Header -->
    <header class="bg-primary-dark text-white shadow-lg">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <i class="fas fa-graduation-cap text-3xl"></i>
                    <div>
                        <h1 class="text-2xl font-bold">Dashboard Admin</h1>
                        <p class="text-sm text-primary-light">Sistem Informasi Mahasiswa</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- <span class="text-sm">
                        <?php// echo htmlspecialchars($_SESSION['admin_username']); ?>
                    </span> -->
                    <!-- <img src="https://ui-avatars.com/api/?name=
                    <?php //echo urlencode($_SESSION['admin_username']); ?>
                    &background=10B981&color=fff" 
                         alt="Avatar" 
                         class="w-10 h-10 rounded-full border-2 border-primary-light"> -->
                     <a href="../auth/logout.php" class="bg-white/10 hover:bg-red-500/80 hover:text-white text-white/90 p-2 rounded-lg transition" title="Logout">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-54 bg-primary-dark min-h-screen shadow-xl">
            <nav class="p-6">
                <ul class="space-y-2">
                    <li>
                        <a href="dashboard.php" 
                           class="flex items-center space-x-3 px-4 py-3 bg-primary rounded-lg text-white hover:bg-primary-light transition">
                            <i class="fas fa-users"></i>
                            <span class="font-medium">Data Mahasiswa</span>
                        </a>
                    </li>
                    <li>
                        <a href="matakuliah/index.php" 
                           class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-primary rounded-lg transition">
                            <i class="fas fa-book"></i>
                            <span class="font-medium">Mata Kuliah</span>
                        </a>
                    </li>
                    <li>
                        <a href="laporan.php" 
                           class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-primary rounded-lg transition">
                            <i class="fas fa-chart-bar"></i>
                            <span class="font-medium">Laporan</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <?php if ($success_message): ?>
            <div class="mb-6 bg-primary-light/10 border border-primary-light text-primary-dark px-6 py-4 rounded-lg flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-check-circle text-primary-light text-xl"></i>
                    <span class="font-medium"><?php echo htmlspecialchars($success_message); ?></span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-primary-dark hover:text-primary">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <?php endif; ?>

            <div class="bg-background-card rounded-xl shadow-lg">
                <!-- Card Header -->
                <div class="p-6 border-b border-border">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-secondary-dark">Data Mahasiswa</h2>
                            <p class="text-secondary-light mt-1">Kelola data mahasiswa</p>
                        </div>
                        <a href="mahasiswa/create.php" 
                           class="bg-primary hover:bg-primary-light text-white px-6 py-3 rounded-lg font-medium transition shadow-md hover:shadow-lg flex items-center space-x-2">
                            <i class="fas fa-plus"></i>
                            <span>Tambah Mahasiswa</span>
                        </a>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="p-6 border-t border-border">
                    <div class="flex items-center justify-between">
                        <p class="text-secondary-light">
                            Total: <span class="font-semibold text-secondary-dark"><?php echo count($mahasiswa); ?></span> Mahasiswa
                        </p>
                    </div>
                </div>

                <!-- Search & Filter -->
                <div class="p-6 bg-background-muted border-b border-border">
                    <div class="flex items-center space-x-4">
                        <div class="flex-1">
                            <div class="relative">
                                <input type="text" 
                                       id="searchInput"
                                       placeholder="Cari NIM mahasiswa..." 
                                       class="w-full pl-12 pr-4 py-3 border border-border rounded-lg focus:ring-2 focus:ring-border-focus focus:border-border-focus outline-none transition">
                                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-secondary-light"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-background-muted border-b border-border">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-secondary-dark uppercase tracking-wider">NIM</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-secondary-dark uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-secondary-dark uppercase tracking-wider">Email</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-secondary-dark uppercase tracking-wider">Total SKS</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-secondary-dark uppercase tracking-wider">Semester</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-secondary-dark uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border" id="tableBody">
                            <?php if (count($mahasiswa) > 0): ?>
                                <?php foreach ($mahasiswa as $mhs): ?>
                                <tr class="hover:bg-background-muted transition">
                                    <td class="px-6 py-4">
                                        <span class="font-semibold text-secondary-dark"><?php echo htmlspecialchars($mhs['nim']); ?></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-3">
                                            <span class="font-medium text-secondary-dark"><?php echo htmlspecialchars($mhs['nama']); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-secondary-DEFAULT"><?php echo htmlspecialchars($mhs['email']); ?></td>
                                    <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-primary-light/10 text-primary">
                                                <?php echo $mhs['jumlah_sks']; ?> SKS
                                            </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-accent-blue/10 text-accent-blue">
                                            Semester <?php echo $mhs['semester']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center space-x-2">
                                            <a href="mahasiswa/edit.php?nim=<?php echo urlencode($mhs['nim']); ?>" 
                                               class="bg-accent-blue hover:bg-accent-blue/90 text-white p-2 rounded-lg transition" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="mahasiswa/delete.php?nim=<?php echo urlencode($mhs['nim']); ?>" 
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa ini?')"
                                               class="bg-accent-red hover:bg-accent-red/90 text-white p-2 rounded-lg transition" 
                                               title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-secondary-light">
                                        <i class="fas fa-inbox text-4xl mb-3"></i>
                                        <p class="font-medium">Tidak ada data mahasiswa</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Simple search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tableBody tr');
            
            rows.forEach(row => {
                const nim = row.querySelector('td:first-child')?.textContent.toLowerCase() || '';
                if (nim.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>