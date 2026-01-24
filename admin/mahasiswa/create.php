<?php
session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nim = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $jumlah_sks = (int)($_POST['jumlah_sks'] ?? 0);
    $semester = (int)($_POST['semester'] ?? 0);

    // Validasi
    if ($nim === '') $errors[] = "NIM wajib diisi";
    if ($nama === '') $errors[] = "Nama wajib diisi";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid";
    if ($jumlah_sks < 0) $errors[] = "Jumlah SKS tidak valid";
    if ($semester < 1 || $semester > 8) $errors[] = "Semester tidak valid";

    // Cek NIM
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT nim FROM mahasiswa WHERE nim = ?");
        $stmt->bind_param("s", $nim);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = "NIM sudah terdaftar";
        }
        $stmt->close();
    }

    // Insert
    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO mahasiswa (nim, nama, email, jumlah_sks, semester) 
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssii", $nim, $nama, $email, $jumlah_sks, $semester);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Data mahasiswa berhasil ditambahkan!";
            header('Location: ../dashboard.php');
            exit;
        } else {
            $errors[] = "Gagal menyimpan data";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - Dashboard Admin</title>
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
                        <?php //echo htmlspecialchars($_SESSION['admin_username']); ?>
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
                        <a href="../dashboard.php" 
                           class="flex items-center space-x-3 px-4 py-3 bg-primary rounded-lg text-white hover:bg-primary-light transition">
                            <i class="fas fa-users"></i>
                            <span class="font-medium">Data Mahasiswa</span>
                        </a>
                    </li>
                    <li>
                        <a href="../matakuliah/index.php" 
                           class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-primary rounded-lg transition">
                            <i class="fas fa-book"></i>
                            <span class="font-medium">Mata Kuliah</span>
                        </a>
                    </li>
                    <li>
                        <a href="../laporan.php" 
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
            <!-- Breadcrumb -->
            <div class="mb-6">
                <nav class="flex items-center space-x-2 text-sm">
                    <a href="../matakuliah/dashboard.php" class="text-accent-blue hover:underline">Data Mahasiswa</a>
                    <i class="fas fa-chevron-right text-secondary-light text-xs"></i>
                    <span class="text-secondary-light">Tambah Mahasiswa</span>
                </nav>
            </div>

            <div class="max-w-3xl">
                <div class="bg-background-card rounded-xl shadow-lg">
                    <!-- Card Header -->
                    <div class="p-6 border-b border-border">
                        <div class="flex items-center space-x-3">
                            <div class="bg-primary-light/10 p-3 rounded-lg">
                                <i class="fas fa-user-plus text-primary text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-secondary-dark">Tambah Mahasiswa Baru</h2>
                                <p class="text-secondary-light mt-1">Lengkapi formulir untuk menambah data mahasiswa</p>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($errors)): ?>
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 p-4 rounded">
                        <ul class="list-disc list-inside">
                            <?php foreach ($errors as $e): ?>
                                <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 p-4 rounded">
                        <?= htmlspecialchars($success) ?>
                    </div>
                    <?php endif; ?>

                    <!-- Form -->
                    <form method="POST" class="p-6">
                        <div class="space-y-6">
                            <!-- NIM -->
                            <div>
                                <label for="nim" class="block text-sm font-semibold text-secondary-dark mb-2">
                                    NIM <span class="text-accent-red">*</span>
                                </label>
                                <input type="text" 
                                       id="nim" 
                                       name="nim" 
                                       required
                                       placeholder="Contoh: 23001"
                                       class="w-full px-4 py-3 border border-border rounded-lg focus:ring-2 focus:ring-border-focus focus:border-border-focus outline-none transition">
                                <p class="mt-2 text-sm text-secondary-light">Nomor Induk Mahasiswa</p>
                            </div>

                            <!-- Nama -->
                            <div>
                                <label for="nama" class="block text-sm font-semibold text-secondary-dark mb-2">
                                    Nama Lengkap <span class="text-accent-red">*</span>
                                </label>
                                <input type="text" 
                                       id="nama" 
                                       name="nama" 
                                       required
                                       placeholder="Contoh: Sahroni"
                                       class="w-full px-4 py-3 border border-border rounded-lg focus:ring-2 focus:ring-border-focus focus:border-border-focus outline-none transition">
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-secondary-dark mb-2">
                                    Email <span class="text-accent-red">*</span>
                                </label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       required
                                       placeholder="Contoh: sahroni@gmail.com"
                                       class="w-full px-4 py-3 border border-border rounded-lg focus:ring-2 focus:ring-border-focus focus:border-border-focus outline-none transition">
                            </div>

                            <!-- Jumlah SKS -->
                            <div>
                                <label for="jumlah_sks" class="block text-sm font-semibold text-secondary-dark mb-2">
                                    Total SKS <span class="text-accent-red">*</span>
                                </label>
                                <input type="number" 
                                       id="jumlah_sks" 
                                       name="jumlah_sks" 
                                       required
                                       min="0"
                                       max="24"
                                       placeholder="Contoh: 24"
                                       class="w-full px-4 py-3 border border-border rounded-lg focus:ring-2 focus:ring-border-focus focus:border-border-focus outline-none transition">
                                       <p class="mt-2 text-sm text-secondary-light">Jumlah SKS yang dapat diambil (maksimal 24)</p>
                            </div>

                            <!-- Semester -->
                            <div>
                                <label for="semester" class="block text-sm font-semibold text-secondary-dark mb-2">
                                    Semester <span class="text-accent-red">*</span>
                                </label>
                                <select id="semester" 
                                        name="semester" 
                                        required
                                        class="w-full px-4 py-3 border border-border rounded-lg focus:ring-2 focus:ring-border-focus focus:border-border-focus outline-none transition">
                                    <option value="">Pilih Semester</option>
                                    <option value="1">Semester 1</option>
                                    <option value="2">Semester 2</option>
                                    <option value="3">Semester 3</option>
                                    <option value="4">Semester 4</option>
                                    <option value="5">Semester 5</option>
                                    <option value="6">Semester 6</option>
                                    <option value="7">Semester 7</option>
                                    <option value="8">Semester 8</option>
                                </select>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-border">
                            <a href="../dashboard.php" 
                               class="px-6 py-3 border border-border text-secondary-DEFAULT rounded-lg font-medium hover:bg-background-muted transition">
                                <i class="fas fa-times mr-2"></i>
                                Batal
                            </a>
                            <button type="submit" 
                                    class="bg-primary hover:bg-primary-light text-white px-6 py-3 rounded-lg font-medium transition shadow-md hover:shadow-lg">
                                <i class="fas fa-save mr-2"></i>
                                Simpan Data
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Info Box -->
                <div class="mt-6 bg-accent-blue/10 border border-accent-blue/20 rounded-lg p-4">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-info-circle text-accent-blue text-xl mt-0.5"></i>
                        <div>
                            <h3 class="font-semibold text-secondary-dark">Informasi</h3>
                            <p class="text-sm text-secondary-DEFAULT mt-1">Pastikan semua data yang dimasukkan sudah benar. Field yang ditandai dengan <span class="text-accent-red">*</span> wajib diisi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>