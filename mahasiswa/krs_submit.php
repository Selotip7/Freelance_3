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

$stmt = mysqli_prepare($conn, "SELECT nim, nama FROM mahasiswa WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$mahasiswa = mysqli_fetch_assoc($result);

if (!$mahasiswa) {
    $_SESSION['error'] = 'Sesi Anda telah berakhir atau data tidak valid.';
    header('Location: ../auth/login.php');
    exit;
}

$nim = $mahasiswa['nim'];

$stmt = mysqli_prepare($conn, "SELECT COUNT(*) as jumlah FROM krs WHERE nim = ?");
mysqli_stmt_bind_param($stmt, "i", $nim);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($data['jumlah'] == 0) {
    $_SESSION['error'] = 'Gagal! Anda belum memilih mata kuliah sama sekali di draft KRS.';
    header('Location: krs.php');
    exit;
}

$stmt = mysqli_prepare($conn, "
    SELECT IFNULL(SUM(matkul.sks), 0) AS total_sks
    FROM krs
    JOIN matkul ON krs.kode_matkul = matkul.kode_matkul
    WHERE krs.nim = ?
");
mysqli_stmt_bind_param($stmt, "i", $nim);
mysqli_stmt_execute($stmt);
$totalSks = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total_sks'];

$batasSks = 24;
if ($totalSks > $batasSks) {
    $_SESSION['error'] = "Total SKS ($totalSks) melebihi batas maksimal ($batasSks). Mohon sesuaikan kembali.";
    header('Location: krs.php');
    exit;
}

$stmt = mysqli_prepare($conn, "UPDATE mahasiswa SET jumlah_sks = ? WHERE nim = ?");
mysqli_stmt_bind_param($stmt, "ii", $totalSks, $nim);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success'] = "KRS Berhasil Diajukan! Total $totalSks SKS telah tercatat dalam sistem.";
} else {
    $_SESSION['error'] = 'Terjadi kesalahan sistem saat menyimpan data: ' . mysqli_error($conn);
}

header('Location: dashboard.php');
exit;