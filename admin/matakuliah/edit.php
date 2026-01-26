<?php
// Aktifkan error reporting agar tidak putih polos jika ada salah
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';

// Pastikan session dimulai jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ambil kode_matkul dari URL (sesuai tabel matkul di database)
$kode = $_GET['kode'] ?? '';

// Jika tidak ada kode, arahkan kembali ke index
if (!$kode) {
    header('Location: index.php');
    exit;
}

// Ambil data matkul berdasarkan Primary Key 'kode_matkul'
$query = mysqli_query($conn, "SELECT * FROM matkul WHERE kode_matkul = '$kode'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// Proses Update saat tombol ditekan
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $sks = $_POST['sks'];
    $semester = $_POST['semester'];

    $sql = "UPDATE matkul SET nama='$nama', sks='$sks', semester='$semester' WHERE kode_matkul='$kode'";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Data Berhasil Diubah!";
        header('Location: index.php');
        exit;
    } else {
        $error = "Gagal mengupdate data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mata Kuliah - SI Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        primary: { 'light': '#10B981', DEFAULT: '#047857', 'dark': '#065F46' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-sans min-h-screen">

    <header class="bg-gradient-to-r from-primary-dark to-primary text-white shadow-lg p-4">
        <div class="max-w-7xl mx-auto flex items-center gap-3">
            <div class="bg-white/20 p-2 rounded-lg">
                <i class="fa-solid fa-building-columns text-xl"></i>
            </div>
            <h1 class="font-bold text-lg">Edit Data Mata Kuliah</h1>
        </div>
    </header>

    <main class="max-w-2xl mx-auto py-12 px-4">
        <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">
            <div class="p-6 bg-emerald-800 text-white">
                <h2 class="text-xl font-bold">Form Perubahan Data</h2>
                <p class="text-emerald-100 text-sm">Kode Matkul: <?= $data['kode_matkul'] ?></p>
            </div>

            <form action="" method="POST" class="p-8 space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Mata Kuliah</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary outline-none transition">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">SKS</label>
                        <input type="number" name="sks" value="<?= $data['sks'] ?>" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Semester</label>
                        <input type="number" name="semester" value="<?= $data['semester'] ?>" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary outline-none">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-100">
                    <a href="index.php" class="text-gray-500 hover:text-gray-700 font-medium">Batal</a>
                    <button type="submit" name="update" 
                            class="bg-primary hover:bg-primary-dark text-white px-8 py-3 rounded-lg font-bold shadow-lg transition transform hover:-translate-y-1">
                        Update Data
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>