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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: krs.php');
    exit;
}

$email = $_SESSION['user']['email'];

$stmt = mysqli_prepare($conn, "SELECT nim FROM mahasiswa WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$mahasiswa = mysqli_fetch_assoc($result);

if (!$mahasiswa) {
    $_SESSION['error'] = 'Data mahasiswa tidak valid';
    header('Location: krs.php');
    exit;
}

$nim = $mahasiswa['nim'];
$krs_id = intval($_POST['krs_id'] ?? 0);

if ($krs_id <= 0) {
    $_SESSION['error'] = 'ID KRS tidak valid';
    header('Location: krs.php');
    exit;
}

$stmt = mysqli_prepare($conn, "
    SELECT matkul.nama 
    FROM krs 
    JOIN matkul ON krs.kode_matkul = matkul.kode_matkul 
    WHERE krs.id = ? AND krs.nim = ?
");
mysqli_stmt_bind_param($stmt, "ii", $krs_id, $nim);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    $_SESSION['error'] = 'Data KRS tidak ditemukan atau bukan milik Anda';
    header('Location: krs.php');
    exit;
}

$nama_matkul = $data['nama'];

$stmt = mysqli_prepare($conn, "DELETE FROM krs WHERE id = ? AND nim = ?");
mysqli_stmt_bind_param($stmt, "ii", $krs_id, $nim);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['success'] = 'Mata kuliah "' . $nama_matkul . '" berhasil dihapus dari KRS';
    } else {
        $_SESSION['error'] = 'Gagal menghapus mata kuliah';
    }
} else {
    $_SESSION['error'] = 'Terjadi kesalahan: ' . mysqli_error($conn);
}

header('Location: krs.php');
exit;