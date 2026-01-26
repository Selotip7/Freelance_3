<?php
require_once __DIR__ . '/../../config/database.php';

require_once __DIR__ . '/../../config/session.php';

session_start();
if (isset($_SESSION['user'])) {
  $role = $_SESSION['user']['role'];

  if ($role != 'admin') {
    header('Location: ../login.php');
    exit();
  }
}

// header('Location: auth/login.php');
// exit();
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
            <a href="../dashboard.php">
            <h1 class="font-bold text-lg leading-tight">Sistem KRS Online</h1>
            <p class="text-xs text-white/80 font-medium">Prodi Informatika</p>
            </a>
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
  <div class=" min-h-screen w-full">
  
    <div id="success-popup" 
     class="fixed top-24 left-1/2 transform -translate-x-1/2 -translate-y-1/2 
            bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg opacity-0 
            transition-opacity duration-500">
  Data berhasil disimpan!
</div>
  

    <div id="sideBar" class=" text-black sideBar fixed h-24 top-16 left-0 bg-white  shadow-lg w-80  ">
      <div class="flex justify-center items-center" style="height: 50%;">
        <a href="dashboard.php">Kelola Matkul</a>
      </div>
      <hr>
      <div class=" flex justify-center items-center w-full" style="height: 50%;">
        <a href="../dashboard.php">Kelola Mahasiswa</a>
      </div>
    </div>


    <main class="md:w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full min-h-0.5">



      <div class="flex flex-col justify-center w-full overflow-x-auto min-h-80 p-6 rounded-lg border-gray-200 border shadow-xl ">
        <div class="text-white shadow-xl  border border-gray-400  text-center w-48 mb-4 py-1 rounded-lg bg-emerald-800/75 hover:bg-emerald-800 ">
          <!-- <i class="fa-solid fa-plus  text-3xl  mx-2"></i> -->
          <a href="create.php"><p class="text-center">Tambah Mata Kuliah</p></a>
        </div>
        <table class=" bg-white " >
          <thead>
            <tr>
              <th class="w-1/4 text-center">Kode Mata Kuliah</th>
              <th class="w-1/4 text-center">Nama Mata Kuliah</th>
              <th class="w-1/5 text-center">Sks</th>
              <th class="w-1/5 text-center">Semester</th>
              <th class="w-1/12 sm:w-1/12 md:w-1/2 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $data = mysqli_query($conn, 'select * from matkul');

            while ($row = $data->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['kode_matkul'] . "</td>";
    echo "<td>" . $row['nama'] . "</td>";
    echo "<td>" . $row['sks'] . "</td>";
    echo "<td>" . $row['semester'] . "</td>";
    
    // Perbaikan Baris 192 (Link Edit)
    echo "<td>
            <div class='flex justify-center items-center gap-2'>
              <a href='edit.php?kode=" . $row['kode_matkul'] . "' class='p-2 bg-yellow-400 w-8 h-8 flex items-center justify-center'><i class='fa-solid fa-pen-to-square'></i></a>
              <button command='show-modal' commandfor='" . $row['kode_matkul'] . "' class='p-2 bg-red-600 w-8 h-8 flex items-center justify-center'><i class='fa-solid fa-eraser'></i></button>
            </div>
          </td>";
    echo "</tr>";

              echo "
              <form action='delete.php' method='post'>
              <input type='hidden' name='kode_matkul' value='{$row['kode_matkul']}'>
              <el-dialog>
  <dialog id='{$row['kode_matkul']}' aria-labelledby='dialog-title' class='fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent'>
    <el-dialog-backdrop class='fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in'></el-dialog-backdrop>

    <div tabindex='0' class='flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0'>
      <el-dialog-panel class='relative transform overflow-hidden rounded-lg bg-emerald-800 text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95'>
        <div class='bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4'>
          <div class='sm:flex sm:items-start'>
            <div class='mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-red-500 sm:mx-0 sm:size-10'>
              <svg viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.5' data-slot='icon' aria-hidden='true' class='size-6 text-red'>
                <path d='M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z' stroke-linecap='round' stroke-linejoin='round' />
              </svg>
            </div>
            <div class='mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left'>
              <h3 id='dialog-title' class='text-base font-semibold text-black'>Hapus Matakuliah</h3>
              <div class='mt-2'>
                <p class='text-sm text-black '>Apakah anda yakin menghapus mata kuliah <span class='font-black'>{$row['nama']}</span></p>
              </div>
            </div>
          </div>
        </div>
        <div class='bg-gray-700/25 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6'>
          <button type='submit' command='close' commandfor='{$row['kode_matkul']}' class='inline-flex w-full justify-center rounded-md bg-red-500 px-3 py-2 text-sm font-semibold text-white hover:bg-red-400 sm:ml-3 sm:w-auto'>Hapus</button>
          <button type='button' command='close' commandfor='{$row['kode_matkul']}' class='mt-3 inline-flex w-full justify-center rounded-md bg-white/10 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-white/20 sm:mt-0 sm:w-auto'>Cancel</button>
        </div>
      </el-dialog-panel>
    </div>
  </dialog>
</el-dialog>
</form>
              ";

            }
            ?>
          </tbody>

        </table>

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

  function showSuccessPopup() {
  const popup = document.getElementById('success-popup');
  
  // munculkan
  popup.classList.remove('opacity-0');
  popup.classList.add('opacity-100');

  // hilang otomatis setelah 3 detik
  setTimeout(() => {
    popup.classList.remove('opacity-100');
    popup.classList.add('opacity-0');
  }, 3000);
}

  // hamburger.addEventListener('click',function () {alert('ea')});
</script>



</html>

<?php
if (isset($_SESSION['success'])) {
  echo "<script>showSuccessPopup();</script>";
  // echo "sssssssssss";
  unset($_SESSION['success']);
  unset($_SESSION['matkul']);
}
?>