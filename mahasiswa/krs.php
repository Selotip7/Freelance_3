<?php
require_once __DIR__ . '/../config/session.php';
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
    die('Data mahasiswa tidak valid.');
}

$nim = $mahasiswa['nim'];
$semester_mahasiswa = $mahasiswa['semester'];

$filterSemester = isset($_GET['semester']) ? $_GET['semester'] : $semester_mahasiswa;

if ($filterSemester !== 'all') {
    $filterSemester = (int)$filterSemester;
    if ($filterSemester > $semester_mahasiswa) $filterSemester = $semester_mahasiswa;
    if ($filterSemester < 1) $filterSemester = 1;
}

$stmt = mysqli_prepare($conn, "
    SELECT IFNULL(SUM(matkul.sks), 0) AS total_sks
    FROM krs
    JOIN matkul ON krs.kode_matkul = matkul.kode_matkul
    WHERE krs.nim = ?
");
mysqli_stmt_bind_param($stmt, "i", $nim);
mysqli_stmt_execute($stmt);
$dataSks = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$totalSks = (int)$dataSks['total_sks'];

$batasSks = 24;
$sisaSks = $batasSks - $totalSks;
$persentaseSks = min(100, ($totalSks / $batasSks) * 100);

if ($filterSemester === 'all') {
    $stmt = mysqli_prepare($conn, "
        SELECT krs.id AS krs_id, matkul.*
        FROM matkul
        JOIN krs ON matkul.kode_matkul = krs.kode_matkul
        WHERE krs.nim = ? AND matkul.semester <= ?
        ORDER BY matkul.semester ASC, matkul.nama ASC
    ");
    mysqli_stmt_bind_param($stmt, "ii", $nim, $semester_mahasiswa);
} else {
    $stmt = mysqli_prepare($conn, "
        SELECT krs.id AS krs_id, matkul.*
        FROM matkul
        JOIN krs ON matkul.kode_matkul = krs.kode_matkul
        WHERE krs.nim = ? AND matkul.semester = ?
        ORDER BY matkul.nama ASC
    ");
    mysqli_stmt_bind_param($stmt, "ii", $nim, $filterSemester);
}
mysqli_stmt_execute($stmt);
$matkulDiambil = mysqli_stmt_get_result($stmt);

if ($filterSemester === 'all') {
    $stmt = mysqli_prepare($conn, "
        SELECT * FROM matkul
        WHERE kode_matkul NOT IN (SELECT kode_matkul FROM krs WHERE nim = ?)
        AND semester <= ?
        ORDER BY semester ASC, nama ASC
    ");
    mysqli_stmt_bind_param($stmt, "ii", $nim, $semester_mahasiswa);
} else {
    $stmt = mysqli_prepare($conn, "
        SELECT * FROM matkul
        WHERE kode_matkul NOT IN (SELECT kode_matkul FROM krs WHERE nim = ?)
        AND semester = ?
        ORDER BY nama ASC
    ");
    mysqli_stmt_bind_param($stmt, "ii", $nim, $filterSemester);
}
mysqli_stmt_execute($stmt);
$matkulTersedia = mysqli_stmt_get_result($stmt);

$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola KRS - <?= htmlspecialchars($mahasiswa['nama']) ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        primary: {
                            'light-hover': '#34d399', 
                            'light': '#10B981',    
                            DEFAULT: '#047857',    
                            'dark': '#065F46', 
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                        },
                        gray: { 50: '#F9FAFB' }
                    }
                }
            }
        }
    </script>
    <style>
        .card-hover { transition: all 0.2s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 4px 6px -1px rgba(4, 120, 87, 0.1), 0 2px 4px -1px rgba(4, 120, 87, 0.06); }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

<header class="bg-gradient-to-r from-primary-dark to-primary text-white shadow-lg sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-3">
                <div class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                    <i class="fa-solid fa-graduation-cap text-xl text-white"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg leading-tight">Kelola KRS</h1>
                    <p class="text-xs text-white/80 font-medium"><?= htmlspecialchars($mahasiswa['nama']) ?> - <?= htmlspecialchars($mahasiswa['nim']) ?></p>
                </div>
            </div>
            <a href="dashboard.php" class="bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white font-medium text-sm transition flex items-center gap-2 px-4 py-2 rounded-lg">
                <i class="fa-solid fa-arrow-left"></i> Dashboard
            </a>
        </div>
    </div>
</header>

<main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

    <?php if ($success): ?>
        <script>document.addEventListener('DOMContentLoaded', () => { Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= $success ?>', timer: 2000, showConfirmButton: false, confirmButtonColor: '#047857' }); });</script>
    <?php endif; ?>
    <?php if ($error): ?>
        <script>document.addEventListener('DOMContentLoaded', () => { Swal.fire({ icon: 'error', title: 'Gagal!', text: '<?= $error ?>', confirmButtonColor: '#047857' }); });</script>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8 items-start">
        
        <div class="lg:col-span-2 bg-white rounded-xl p-6 shadow-sm border border-gray-200">
            <div class="flex justify-between items-end mb-4">
                <div>
                    <h2 class="text-gray-500 text-sm font-semibold uppercase tracking-wider mb-1">Total SKS Diambil</h2>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-bold text-primary"><?= $totalSks ?></span>
                        <span class="text-gray-400 font-medium">/ <?= $batasSks ?> SKS</span>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-medium <?= $sisaSks > 0 ? 'text-primary-light' : 'text-red-600' ?>">
                        <?= $sisaSks > 0 ? 'Sisa Kuota: ' . $sisaSks . ' SKS' : 'Kuota Penuh' ?>
                    </p>
                </div>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden">
                <div class="h-3 rounded-full transition-all duration-1000 ease-out <?= $persentaseSks >= 100 ? 'bg-red-500' : 'bg-primary-light' ?>" 
                     style="width: <?= $persentaseSks ?>%"></div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 h-full flex flex-col justify-center">
            <form method="GET" class="w-full">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Semester Studi</label>
                <div class="flex gap-2">
                    <div class="relative flex-grow">
                        <select name="semester" onchange="this.form.submit()"
                                class="w-full appearance-none bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-primary-light focus:border-primary-light block p-3 pr-8 outline-none transition">
                            <option value="all" <?= ($filterSemester === 'all') ? 'selected' : '' ?>>
                                Semua Semester
                            </option>
                            <?php for ($i = 1; $i <= $semester_mahasiswa; $i++): ?>
                                <option value="<?= $i ?>" <?= ($filterSemester == $i) ? 'selected' : '' ?>>
                                    Semester <?= $i ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                    <button type="submit" class="bg-primary hover:bg-primary-dark text-white p-3 rounded-xl transition shadow-md shadow-primary/20">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">

        <div class="space-y-4">
            <div class="flex items-center justify-between mb-2 flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-book-open text-primary"></i> Katalog Matkul 
                        <?= $filterSemester === 'all' ? '(Semua)' : '(Sem ' . $filterSemester . ')' ?>
                    </h3>
                    <span class="bg-primary-50 text-primary-dark text-xs font-bold px-3 py-1 rounded-full">
                        <?= mysqli_num_rows($matkulTersedia) ?> Tersedia
                    </span>
                </div>
                
                <?php if (mysqli_num_rows($matkulTersedia) > 0 && $filterSemester !== 'all'): ?>
                <button onclick="confirmTakeAll()" class="bg-primary-light hover:bg-primary text-white text-xs font-medium px-3 py-2 rounded-lg transition flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-layer-group"></i> Ambil Semua
                </button>
                <?php endif; ?>
            </div>

            <?php if (mysqli_num_rows($matkulTersedia) > 0): ?>
                <div class="grid gap-4">
                    <?php 
                    $currentSem = null;
                    while ($mk = mysqli_fetch_assoc($matkulTersedia)): 
                        if ($filterSemester === 'all' && $currentSem !== $mk['semester']) {
                            $currentSem = $mk['semester'];
                            echo '<div class="text-xs font-bold text-gray-500 uppercase tracking-wider mt-2 px-2">Semester ' . $currentSem . '</div>';
                        }
                    ?>
                        <div class="group bg-white rounded-xl p-4 border border-gray-200 card-hover flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="bg-gray-100 text-gray-600 text-xs font-mono px-2 py-0.5 rounded border border-gray-200">
                                        <?= htmlspecialchars($mk['kode_matkul']) ?>
                                    </span>
                                    <span class="bg-primary-50 text-primary-dark text-xs font-bold px-2 py-0.5 rounded border border-primary-100">
                                        <?= $mk['sks'] ?> SKS
                                    </span>
                                    <?php if ($filterSemester === 'all'): ?>
                                    <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-2 py-0.5 rounded">
                                        Sem <?= $mk['semester'] ?>
                                    </span>
                                    <?php endif; ?>
                                </div>
                                <h4 class="font-semibold text-gray-800 group-hover:text-primary transition"><?= htmlspecialchars($mk['nama']) ?></h4>
                            </div>
                            
                            <form action="krs_store.php" method="POST" class="w-full sm:w-auto">
                                <input type="hidden" name="kode_matkul" value="<?= htmlspecialchars($mk['kode_matkul']) ?>">
                                <button type="submit" 
                                        <?= ($totalSks + $mk['sks']) > $batasSks ? 'disabled' : '' ?>
                                        class="w-full sm:w-auto flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all
                                        <?= ($totalSks + $mk['sks']) > $batasSks 
                                            ? 'bg-gray-100 text-gray-400 cursor-not-allowed' 
                                            : 'bg-white text-primary border border-primary-200 hover:bg-primary-50 hover:border-primary-light shadow-sm' ?>">
                                    <?php if(($totalSks + $mk['sks']) > $batasSks): ?>
                                        <i class="fa-solid fa-ban"></i> Penuh
                                    <?php else: ?>
                                        <i class="fa-solid fa-plus"></i> Ambil
                                    <?php endif; ?>
                                </button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-xl p-8 text-center border border-dashed border-gray-300">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fa-regular fa-folder-open text-2xl text-gray-400"></i>
                    </div>
                    <p class="text-gray-500 text-sm">Tidak ada mata kuliah tersedia di semester ini.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="space-y-4">
            <div class="flex items-center justify-between mb-2 flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-cart-shopping text-primary-light"></i> KRS 
                        <?= $filterSemester === 'all' ? '(Semua)' : 'Semester ' . $filterSemester ?>
                    </h3>
                    <span class="bg-primary-50 text-primary-dark text-xs font-bold px-3 py-1 rounded-full">
                        <?= mysqli_num_rows($matkulDiambil) ?> Diambil
                    </span>
                </div>
                
                <?php if (mysqli_num_rows($matkulDiambil) > 0): ?>
                <button onclick="confirmDeleteAll()" class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-medium px-3 py-2 rounded-lg transition flex items-center gap-2 border border-red-200">
                    <i class="fa-solid fa-trash-can"></i> Hapus Semua
                </button>
                <?php endif; ?>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col h-full min-h-[300px]">
                <div class="flex-grow p-4 space-y-3 max-h-[500px] overflow-y-auto">
                    <?php if (mysqli_num_rows($matkulDiambil) > 0): ?>
                        <?php 
                        mysqli_data_seek($matkulDiambil, 0);
                        $currentSem = null;
                        while ($mk = mysqli_fetch_assoc($matkulDiambil)): 
                            if ($filterSemester === 'all' && $currentSem !== $mk['semester']) {
                                $currentSem = $mk['semester'];
                                echo '<div class="text-xs font-bold text-gray-500 uppercase tracking-wider mt-3 mb-2 px-2">Semester ' . $currentSem . '</div>';
                            }
                        ?>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 border border-gray-100 hover:border-primary-200 transition group relative overflow-hidden">
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-primary"></div>
                            
                            <div class="pl-3">
                                <h4 class="font-semibold text-gray-800 text-sm"><?= htmlspecialchars($mk['nama']) ?></h4>
                                <div class="text-xs text-gray-500 mt-1 flex items-center gap-2">
                                    <i class="fa-regular fa-clock"></i> <?= $mk['sks'] ?> SKS
                                    <span class="text-gray-300">|</span>
                                    <span>Kode: <?= htmlspecialchars($mk['kode_matkul']) ?></span>
                                    <?php if ($filterSemester === 'all'): ?>
                                    <span class="text-gray-300">|</span>
                                    <span>Sem <?= $mk['semester'] ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <form action="krs_delete.php" method="POST" class="delete-form">
                                <input type="hidden" name="krs_id" value="<?= $mk['krs_id'] ?>">
                                <button type="button" onclick="confirmDelete(this)" class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-lg transition">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="h-full flex flex-col items-center justify-center text-center p-8 opacity-60">
                            <i class="fa-solid fa-cart-arrow-down text-6xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500 font-medium">Belum ada mata kuliah diambil.</p>
                            <p class="text-xs text-gray-400">Pilih mata kuliah dari panel kiri.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100">
                    <div class="flex justify-between items-center mb-4 text-sm font-medium text-gray-600">
                        <span>Total SKS Kumulatif:</span>
                        <span class="text-gray-900 font-bold"><?= $totalSks ?> SKS</span> 
                    </div>
                    
                    <?php if ($totalSks > 0): ?>
                    <a href="krs_submit.php" id="btn-submit-krs" class="block w-full bg-gradient-to-r from-primary to-primary-light hover:shadow-lg text-white text-center font-semibold py-3 rounded-xl transition">
                        Ajukan KRS <i class="fa-solid fa-paper-plane ml-2"></i>
                    </a>
                    <?php else: ?>
                    <button disabled class="block w-full bg-gray-200 text-gray-400 text-center font-semibold py-3 rounded-xl cursor-not-allowed">
                        Pilih Mata Kuliah Dulu
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</main>

<script>
    function confirmDelete(btn) {
        Swal.fire({
            title: 'Hapus Mata Kuliah?',
            text: "Mata kuliah akan dihapus dari draft KRS Anda.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#9ca3af',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                btn.closest('.delete-form').submit();
            }
        })
    }

    function confirmDeleteAll() {
        Swal.fire({
            title: 'Hapus Semua Mata Kuliah?',
            text: "Semua mata kuliah yang telah diambil akan dihapus dari draft KRS Anda. Aksi ini tidak dapat dibatalkan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#9ca3af',
            confirmButtonText: 'Ya, Hapus Semua!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'krs_delete_all.php';
            }
        })
    }

    function confirmTakeAll() {
        Swal.fire({
            title: 'Ambil Semua Mata Kuliah?',
            text: "Semua mata kuliah yang tersedia di semester ini akan ditambahkan ke KRS Anda (jika kuota SKS mencukupi).",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#047857',
            cancelButtonColor: '#9ca3af',
            confirmButtonText: 'Ya, Ambil Semua!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'krs_take_all.php?semester=<?= $filterSemester ?>';
            }
        })
    }

    const submitBtn = document.getElementById('btn-submit-krs');
    if(submitBtn) {
        submitBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            
            Swal.fire({
                title: 'Ajukan KRS Final?',
                text: "Pastikan pilihan Anda sudah benar. Data tidak dapat diubah setelah diajukan.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#047857', 
                cancelButtonColor: '#9ca3af',
                confirmButtonText: 'Ya, Ajukan!',
                cancelButtonText: 'Cek Lagi'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            })
        });
    }
</script>

</body>
</html>