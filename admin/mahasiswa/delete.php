<?php
session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';

// Cegah akses langsung tanpa parameter
if (!isset($_GET['nim']) || trim($_GET['nim']) === '') {
    $_SESSION['errors'] = ['NIM tidak valid'];
    header('Location: ../dashboard.php');
    exit;
}

$nim = trim($_GET['nim']);

// Cek apakah data ada
$stmt = $conn->prepare("SELECT nim FROM mahasiswa WHERE nim = ?");
$stmt->bind_param("s", $nim);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['errors'] = ['Data mahasiswa tidak ditemukan'];
    header('Location: ../dashboard.php');
    exit;
}
$stmt->close();

// Hapus data
$stmt = $conn->prepare("DELETE FROM mahasiswa WHERE nim = ?");
$stmt->bind_param("s", $nim);

if ($stmt->execute()) {
    $_SESSION['success'] = "Data mahasiswa berhasil dihapus!";
}

$stmt->close();
$conn->close();

header('Location: ../dashboard.php');
exit;
?>