<?php
require_once '../../config/database.php';
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db = "sistem_informasi_akademik";

try {
  $pdo = new PDO(
    "mysql:host=$host;dbname=$db;charset=utf8",
    $user,
    $pass
  );
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Koneksi gagal: " . $e->getMessage());
}


// $temp=[];

if (isset($_POST['index'])) {
  $index = $_POST['index'];
  $_SESSION['index'] = $index;
  // header("Location: create.php");
}

if(isset($_POST['matkul'])){
  foreach ($_POST['matkul']as $row){
    if(!empty($row)){
      // $temp=[
      //  'kode_matkul'=> $row['kode_matkul'],
      //  'nama'=>$row['nama'],
      //  'sks'=>$row['sks'],
      //  'semester'=>$row['semester']
      // ];
      


      $_SESSION['matkul'][] = [
        
          'kode_matkul' => $row['kode_matkul'],
          'nama' => $row['nama'],
          'sks' => $row['sks'],
          'semester' => $row['semester']
        
       
      ];

    }
  } 
}

function dbErrorMessage(PDOException $e)
{
  $code = $e->errorInfo[1];

  return match ($code) {
    1062 => "Kode mata kuliah sudah ada",
    1451 => "Data masih dipakai di tabel lain",
    1048 => "Field wajib tidak boleh kosong",
    default => "Terjadi kesalahan database"
  };
}


$stmt=$pdo->prepare("INSERT INTO matkul (kode_matkul, nama, semester, sks)
        VALUES (?, ?, ?, ?)");

try {
  $pdo->beginTransaction();

  foreach ($_SESSION['matkul'] as $row) {
    if (!is_numeric($row['sks']) || !is_numeric($row['semester'])) {
      $_SESSION['error'] = "SKS dan Semester harus berupa angka";
      header("Location: create.php");
      exit;
    }
    $stmt->execute([
       $row['kode_matkul'],
       $row['nama'],
       $row['semester'],
       $row['sks'],
    ]);
  }

  $pdo->commit();
  $_SESSION['success'] = "Data berhasil disimpan";
  header("Location: dashboard.php");
  exit;

} catch (PDOException $e) {
  $pdo->rollBack();
  $_SESSION['error'] = dbErrorMessage($e);
  header("Location: create.php");
  exit;
}




