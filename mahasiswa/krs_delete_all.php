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

$stmt = mysqli_prepare($conn, "SELECT nim FROM mahasiswa WHERE email = ?");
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

$stmt = mysqli_prepare($conn, "DELETE FROM krs WHERE nim = ?");
mysqli_stmt_bind_param($stmt, "i", $nim);

if (mysqli_stmt_execute($stmt)) {
    $affected = mysqli_stmt_affected_rows($stmt);
    $_SESSION['success'] = "Berhasil menghapus $affected mata kuliah dari KRS.";
} else {
    $_SESSION['error'] = 'Gagal menghapus mata kuliah.';
}

header('Location: krs.php');
exit;
?>