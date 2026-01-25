<?php

// require_once __DIR__ . '/config/session.php';

if (isset($_SESSION['user'])) {
    $role = $_SESSION['user']['role'];
    
    if ($role === 'admin') {
        header('Location: admin/dashboard.php');
        exit();
    }
    if ($role === 'mahasiswa') {
        header('Location: mahasiswa/dashboard.php');
        exit();
    }
}

header('Location: auth/login.php');
exit();