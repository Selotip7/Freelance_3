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
$semester = isset($_GET['semester']) ? (int)$_GET['semester'] : 1;

$stmt = mysqli_prepare($conn, "SELECT nim, semester FROM mahasiswa WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$mahasiswa = mysqli_fetch_assoc($result);

if (!$mahasiswa) {
    $_SESSION['error'] = 'Data mahasiswa tidak valid.';
    header('Location: krs.php');
    exit;
}

$nim = $mahasiswa['nim'];
$semester_mahasiswa = $mahasiswa['semester'];

// Validasi semester
if ($semester > $semester_mahasiswa || $semester < 1) {
    $_SESSION['error'] = 'Semester tidak valid.';
    header('Location: krs.php?semester=' . $semester);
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
$dataSks = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$totalSks = (int)$dataSks['total_sks'];

$batasSks = 24;

$stmt = mysqli_prepare($conn, "
    SELECT * FROM matkul
    WHERE kode_matkul NOT IN (SELECT kode_matkul FROM krs WHERE nim = ?)
    AND semester = ?
    ORDER BY nama ASC
");
mysqli_stmt_bind_param($stmt, "ii", $nim, $semester);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$berhasil = 0;
$gagal = 0;
$skipKuota = 0;

while ($mk = mysqli_fetch_assoc($result)) {
    if (($totalSks + $mk['sks']) > $batasSks) {
        $skipKuota++;
        continue;
    }
    
    $stmtInsert = mysqli_prepare($conn, "INSERT INTO krs (nim, kode_matkul) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmtInsert, "is", $nim, $mk['kode_matkul']);
    
    if (mysqli_stmt_execute($stmtInsert)) {
        $berhasil++;
        $totalSks += $mk['sks'];
    } else {
        $gagal++;
    }
}

if ($berhasil > 0) {
    $message = "Berhasil menambahkan $berhasil mata kuliah.";
    if ($skipKuota > 0) {
        $message .= " $skipKuota mata kuliah dilewati karena kuota SKS tidak mencukupi.";
    }
    if ($gagal > 0) {
        $message .= " $gagal mata kuliah gagal ditambahkan.";
    }
    $_SESSION['success'] = $message;
} else {
    if ($skipKuota > 0) {
        $_SESSION['error'] = "Kuota SKS tidak mencukupi untuk menambahkan mata kuliah.";
    } else {
        $_SESSION['error'] = 'Tidak ada mata kuliah yang berhasil ditambahkan.';
    }
}

header('Location: krs.php?semester=' . $semester);
exit;
?>