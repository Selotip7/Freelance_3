<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Proteksi Akses & Metode Request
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
$mahasiswa = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$mahasiswa) {
    $_SESSION['error'] = 'Autentikasi gagal. Silakan login ulang.';
    header('Location: ../auth/login.php');
    exit;
}

$nim = $mahasiswa['nim'];
$kode_matkul = filter_input(INPUT_POST, 'kode_matkul', FILTER_SANITIZE_STRING);

if (!$kode_matkul) {
    $_SESSION['error'] = 'Data mata kuliah tidak valid.';
    header('Location: krs.php');
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT nama, sks FROM matkul WHERE kode_matkul = ?");
mysqli_stmt_bind_param($stmt, "s", $kode_matkul);
mysqli_stmt_execute($stmt);
$resultMatkul = mysqli_stmt_get_result($stmt);
$matkul = mysqli_fetch_assoc($resultMatkul);

if (!$matkul) {
    $_SESSION['error'] = 'Mata kuliah tidak terdaftar dalam sistem.';
    header('Location: krs.php');
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT id FROM krs WHERE nim = ? AND kode_matkul = ?");
mysqli_stmt_bind_param($stmt, "is", $nim, $kode_matkul);
mysqli_stmt_execute($stmt);
if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0) {
    $_SESSION['error'] = "Mata kuliah <b>{$matkul['nama']}</b> sudah ada di daftar KRS Anda.";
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
$totalSksSaatIni = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total_sks'];

$batasSks = 24;
$sksBaru = $matkul['sks'];

if (($totalSksSaatIni + $sksBaru) > $batasSks) {
    $_SESSION['error'] = "Gagal! Menambah <b>{$matkul['nama']}</b> ($sksBaru SKS) akan melampaui batas maksimum SKS ($batasSks SKS).";
    header('Location: krs.php');
    exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO krs (nim, kode_matkul) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "is", $nim, $kode_matkul);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success'] = "<b>{$matkul['nama']}</b> berhasil ditambahkan ke rencana studi.";
} else {
    $_SESSION['error'] = 'Kesalahan database: ' . mysqli_error($conn);
}

header('Location: krs.php');
exit;