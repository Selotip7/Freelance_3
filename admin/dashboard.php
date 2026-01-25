<?php
require_once __DIR__ . '/../config/database.php';
session_start();
if (isset($_SESSION['user'])) {
  $role = $_SESSION['user']['role'];

  if ($role != 'admin') {
    header('Location: ../auth/login.php');
    exit();
  }
}


?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Admin
  </title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Poppins', 'sans-serif'] },
          colors: {
            // Warna Hijau sesuai permintaan
            primary: {
              'light': '#10B981',
              DEFAULT: '#047857',
              'dark': '#065F46',
              50: '#ecfdf5',
              100: '#d1fae5',
            },
            gray: { 50: '#F9FAFB' }
          }
        }
      }
    }
  </script>
  <style>
    .glass-effect {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
    }

    .hover-card {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .hover-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    .hidden{
      display:none;
    }

    
    .sideBar {
      transform: translateY(-100%); 
      transition: transform 0.3s ease, opacity 0.3s ease;
      opacity: 0;
    }

    .sideBarOpen {
      transform: translateY(0);
      opacity: 1;
    }

  </style>
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

  <header class="bg-gradient-to-r from-primary-dark to-primary text-white shadow-lg sticky top-0 z-50">
    <div class="w-7xl  md:w-full mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16 items-center">
        <div class="hamburger h-5 w-5 " id="side_togle">
          <i class="fa-solid fa-bars" id="hamburger"></i>
          <i class="fa-solid fa-less-than hidden" id="less-than"></i>
        </div>
        <div class="flex items-center gap-3">
          <div class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
            <i class="fa-solid fa-building-columns text-xl text-white"></i>
          </div>
          <div>
            <h1 class="font-bold text-lg leading-tight">Sistem KRS Online</h1>
            <p class="text-xs text-white/80 font-medium">Prodi Informatika</p>
          </div>
        </div>

        <div class="flex items-center gap-4">
         
           
          <a href="../auth/logout.php"
            class="bg-white/10 hover:bg-red-500/80 hover:text-white text-white/90 p-2 rounded-lg transition"
            title="Logout">
            <i class="fa-solid fa-power-off"></i>
          </a>
        </div>
      </div>
    </div>
  </header>
  <div class="relative h-screen">
    <div id="sideBar" class=" text-black sideBar fixed h-24 top-16 left-0 bg-white  shadow-lg w-80  "  >
      <div class="flex justify-center items-center" style="height: 50%;">
        <a href="../admin/matakuliah/dashboard.php">Kelola Matkul</a>
      </div>
      <hr>
      <div class=" flex justify-center items-center w-full" style="height: 50%;">
        <a href="#">Kelola Mahasiswa</a>
      </div>
    </div>

  
  <main class=" w-7xl md:w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full min-h-0.5">
    <!-- <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
      <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
          <i class="fa-solid fa-list-check text-primary"></i> Kartu Rencana Studi (KRS)
        </h3>

        <div class="flex gap-2">
          <a href="../report/krs_print.php" target="_blank"
            class="px-4 py-2 bg-white border border-gray-300 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-50 hover:text-primary transition flex items-center gap-2">
            <i class="fa-solid fa-print"></i> Cetak
          </a>
          <a href="krs.php"
            class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-dark shadow-md shadow-primary/20 transition flex items-center gap-2">
            <i class="fa-solid fa-pen-to-square"></i> Edit KRS
          </a>
        </div>
      </div>

      <div class="overflow-x-auto">
        
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                <th class="px-6 py-4 font-semibold w-16 text-center">No</th>
                <th class="px-6 py-4 font-semibold">Kode Matkul</th>
                <th class="px-6 py-4 font-semibold">Nama Mata Kuliah</th>
                <th class="px-6 py-4 font-semibold text-center">Semester</th>
                <th class="px-6 py-4 font-semibold text-center">SKS</th>
                <th class="px-6 py-4 font-semibold text-center">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              
          <div class="flex flex-col items-center justify-center py-12 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
              <i class="fa-solid fa-clipboard-list text-3xl text-gray-300"></i>
            </div>
            <h4 class="text-lg font-semibold text-gray-800">KRS Masih Kosong</h4>
            <p class="text-gray-500 text-sm mb-6 max-w-sm">Anda belum mengambil mata kuliah apapun untuk semester ini.
              Silakan ambil mata kuliah sekarang.</p>
            <a href="krs.php"
              class="px-6 py-3 bg-primary text-white rounded-xl shadow-lg shadow-primary/30 hover:bg-primary-dark transition font-medium">
              Ambil Mata Kuliah Sekarang
            </a>
          </div>
        
      </div>
    </div> -->

    <div class="flex justify-around bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full p-8 ">
    <div class="w-1/4  shadow-md rounded-md  flex flex-col justify-center items-center p-8">
      <i class="fa-solid fa-book text-7xl "></i>
      <p class="mt-5 font-bold text-center">Jumlah Matkul</p>
      <p class="mt-5">
        <?php 
        $query=mysqli_query($conn,'select count(*) as total from matkul');
        $row = mysqli_fetch_assoc($query);
        echo $row['total'];
        ?>
      </p>
    </div>
    <div class="w-1/4 shadow-md rounded-md  flex flex-col justify-center items-center p-8">
       <i class="fa-solid fa-person text-7xl"></i>
        <p class="mt-5 font-bold text-center">Jumlah Mahasiswa</p>
      <p class="mt-5">0</p>
    </div>  
  </div>

    

  </main>
  </div>
  <footer class="bg-white border-t border-gray-200 mt-auto ">
    <div
      class="max-w-7xl mx-auto px-4 py-6 flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
      <p>&copy;
        <?= date('Y') ?> Universitas Anda. All rights reserved.
      </p>
      <p>Sistem Informasi Akademik v2.0</p>
    </div>
  </footer>

</body>
<script>
const hamburger = document.getElementById('hamburger');
const side = document.getElementById('side_togle');
const less = document.getElementById('less-than');
const sideBar = document.getElementById('sideBar');


let sideIsOpen = false;

side.addEventListener('click', () => {
  sideIsOpen = !sideIsOpen;

  if (sideIsOpen) {
  hamburger.classList.add('hidden'); 
  less.classList.remove('hidden');
  sideBar.classList.add('sideBarOpen');
  } else {
    sideBar.classList.remove('sideBarOpen');
    hamburger.classList.remove('hidden'); 
  less.classList.add('hidden');
  }
});


  // hamburger.addEventListener('click',function () {alert('ea')});
</script>

</html>