<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Validasi input
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: login.php');
  exit;
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validasi field kosong
if (empty($email) || empty($password)) {
  $_SESSION['login_error'] = 'Email dan password harus diisi';
  header('Location: login.php');
  exit;
}

// Query menggunakan prepared statement untuk keamanan (mencegah SQL injection)
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");

if (!$stmt) {
  $_SESSION['login_error'] = 'Terjadi kesalahan sistem';
  header('Location: login.php');
  exit;
}

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Verifikasi user dan password
if (!$user) {
  $_SESSION['login_error'] = 'Email atau password salah';
  header('Location: login.php');
  exit;
}

// Verifikasi password
// CATATAN: Untuk production, gunakan password_hash() dan password_verify()
// Saat ini menggunakan plaintext untuk development
if ($user['password'] !== $password) {
  $_SESSION['login_error'] = 'Email atau password salah';
  header('Location: login.php');
  exit;
}

// Simpan session
$_SESSION['user'] = [
  'id' => $user['id'],
  'email' => $user['email'],
  'role' => $user['role']
];

// Redirect berdasarkan role
if ($user['role'] === 'mahasiswa') {
  header('Location: ../mahasiswa/dashboard.php');
  exit;
}

if ($user['role'] === 'admin') {
  header('Location: ../admin/dashboard.php');
  exit;
}

// Jika role tidak valid
$_SESSION['login_error'] = 'Role tidak valid';
session_destroy();
header('Location: login.php');
exit;