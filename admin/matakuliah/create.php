<?php
require_once '../../config/database.php';
session_start();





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

    .hidden {
      display: none;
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

    table {
      border-collapse: collapse;
      width: 100%;

    }

    th,
    td {
      border: 1px solid black;
      padding: 8px;
      text-align: left;
    }

    thead {
      background-color: #f2f2f2;
    }

    .aksi {
      width: 50px
    }
  </style>
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

  <header class="bg-gradient-to-r from-primary-dark to-primary text-white shadow-lg sticky top-0 z-50">
    <div class="w-7xl  md:w-full mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16 items-center">
        <div class="hamburger h-5 w-5 " id="side_togle">
          <i class="fa-solid fa-bars" id="hamburger"></i>
          <i class="fa-solid fa-angle-down hidden" id="less-than"></i>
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
  <div class=" min-h-screen">
    <div id="sideBar" class=" text-black sideBar fixed h-24 top-16 left-0 bg-white  shadow-lg w-80  ">
      <div class="flex justify-center items-center" style="height: 50%;">
        <a href="index.php">Kelola Matkul</a>
      </div>
      <hr>
      <div class=" flex justify-center items-center w-full" style="height: 50%;">
        <a href="../dashboard.php">Kelola Mahasiswa</a>
      </div>
    </div>


    <main class="md:w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full min-h-0.5">



      <div
        class="flex flex-col  justify-center w-full overflow-x-auto min-h-80 p-6 rounded-lg border-gray-200 border shadow-xl ">
        <h1 class="text-3xl text-center mb-8 font-bold">Menambahkan Mata Kuliah</h1 class="text-xl">
        <?php 
        // if(isset($_SESSION['success'])){
        //   echo "<div class='w-full p-3'>".$_SESSION['success']."</div>";
        // }

        if (isset($_SESSION['error'])) {
         
          echo "<div class='w-full p-3 bg-red-200 mb-6'><p class='font-semibold'>Error :</p>" . "* ".$_SESSION['error'] . "</div>";
        }
        unset($_SESSION['error']);
        ?>
        <form method="post" action="prosesCreate.php">
          <div id="index-cont"></div>
          <div id="form-cont">
            <?php
            if (isset($_SESSION['matkul'])) {
              // if(isset($_SESSION['index'])){

              //   echo "<input type='hidden' id='index' value='" . $_SESSION['index'] . "'>";
              // }
    
              // for ($i = 0; $i < $_SESSION['index']; $i++) {

              foreach($_SESSION['matkul'] as $i=>$row){

                echo "
                <label for='kode_matkul_$i'>Kode Mata Kuliah</label><br>
                <input class='w-full border border-gray-400 rounded-lg mb-4 px-2 py-1' type='text' name='matkul[$i][kode_matkul]' id='kode_matkul_$i' value='".$row['kode_matkul']."' required><br>
                
                <label for='nama_$i'>Nama Mata Kuliah</label><br>
                <input class='w-full border border-gray-400 rounded-lg mb-4 px-2 py-1' type='text' name='matkul[$i][nama]' id='nama_$i' value='" . $row['nama'] . "' required><br>
                
                <label for='sks_$i'>Jumlah Sks</label><br>
                <input class='w-full border border-gray-400 rounded-lg mb-4 px-2 py-1' type='text' name='matkul[$i][sks]' id='sks_$i' value='" . $row['sks'] . "' required><br>
                
                <label for='semester_$i'>Semester</label><br>
                <input class='w-full border border-gray-400 rounded-lg mb-4 px-2 py-1' type='text' name='matkul[$i][semester]' id='semester_$i' value='" . $row['semester'] . "' required><br>
                <hr>
                ";
                }
              // }
              unset($_SESSION['matkul']);
            
            } else {
              echo " 
           <label  for='kode_matkul_0'>Kode Mata Kuliah</label><br>
          <input class='w-full border border-gray-400 rounded-lg mb-4 px-2 py-1' type='text' name='matkul[0][kode_matkul]' id='kode_matkul_0' required><br>
          <label for='nama_0'>Nama Mata Kuliah</label><br>
          <input class='w-full border border-gray-400 rounded-lg mb-4 px-2 py-1'  type='text' name='matkul[0][nama]' id='nama_0' required><br>
          <label for='sks_0'>Jumlah Sks</label><br>
          <input class='w-full border border-gray-400 rounded-lg mb-4 px-2 py-1' type='text' name='matkul[0][sks]' id='sks_0' required><br>
          <label for='semester_0'>Semester</label><br>
          <input class='w-full border border-gray-400 rounded-lg mb-4 px-2 py-1' type='text' name='matkul[0][semester]' id='semester_0' required><br>
          ";

            }
            // session_destroy();

            ?>

            <!-- <label  for="kode_matkul_0">Kode Mata Kuliah</label><br>
          <input class="w-full border border-gray-400 rounded-lg mb-4" type="text" name="matkul[0][kode_matkul]" id="kode_matkul_0" ><br>
          <label for="nama_0">Nama Mata Kuliah</label><br>
          <input class="w-full border border-gray-400 rounded-lg mb-4"  type="text" name="matkul[0][nama]" id="nama_0" ><br>
          <label for="sks_0">Jumlah Sks</label><br>
          <input class="w-full border border-gray-400 rounded-lg mb-4" type="text" name="matkul[0][sks]" id="sks_0" ><br>
          <label for="semester_0">Semester</label><br>
          <input class="w-full border border-gray-400 rounded-lg mb-4" type="text" name="matkul[0][semester]" id="semester_0" ><br> -->
          </div>
          <div class="flex justify-between">

            <button id="tambah-btn" class="text-white h-10 bg-emerald-800/75 p-2 rounded-lg hover:bg-emerald-800"
              type="button">Tambah Inputan matkul lagi?</button>
            <button class="text-white h-10 bg-emerald-800/75 p-2 rounded-lg hover:bg-emerald-800"
              type="submit">Selesai</button>
          </div>
        </form>

      </div>



    </main>
  </div>
  <footer class=" bg-white border-t border-gray-200 mt-auto  ">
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

  const tambah_btn = document.getElementById('tambah-btn');
  const form_cont = document.getElementById('form-cont');
  const index_cont = document.getElementById('index-cont');

  const isIndex=document.getElementById('index');

  let index = 1
  if(isIndex!=null){
    index = isIndex.value
  }
  // alert(index);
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

  function addForm() {
    index++;
    const indexHTML = `
  <input type='hidden' name='index' value=${index}></input>
  `;
    const innerHTML = `
  <hr class='border border-black mb-3'>
    <label for="kode_matkul_${index}">Kode Mata Kuliah</label><br>
    <input class="w-full border border-gray-400 rounded-lg mb-4 px-2 py-1" type="text" name="matkul[${index}][kode_matkul]" id="kode_matkul_${index}" required><br>

    <label for="nama_${index}">Nama Mata Kuliah</label><br>
    <input class="w-full border border-gray-400 rounded-lg mb-4 px-2 py-1" type="text" name="matkul[${index}][nama]" id="nama_${index}" required><br>

    <label for="sks_${index}">Jumlah Sks</label><br>
    <input class="w-full border border-gray-400 rounded-lg mb-4 px-2 py-1" type="text" name="matkul[${index}][sks]" id="sks_${index}" required><br>

    <label for="semester_${index}">Semester</label><br>
    <input class="w-full border border-gray-400 rounded-lg mb-4 px-2 py-1" type="text" name="matkul[${index}][semester]" id="semester_${index}" required><br>
  `;
    index_cont.innerHTML = indexHTML
    form_cont.insertAdjacentHTML("beforeend", innerHTML)
    console.log(index)
  }


  tambah_btn.addEventListener('click', addForm);

  // hamburger.addEventListener('click',function () {alert('ea')});
</script>



</html>