<?php
require_once '../config/database.php';

session_start();

?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
  <title>Login</title>
</head>

<body class="font-[Poppins] h-screen w-screen flex justify-center items-center">
  <div class="shadow-xl border border-gray-200 sm:w-96 w-96 h-96 rounded-xl overflow-hidden">
    <div class="text-black flex justify-center items-center font-bold border-b-2 border-gray-500" style="height: 15%">
      <span>Masuk</span>
    </div>

    <form href="login.php" method="post"
      class="text-black form_container flex flex-col justify-center items-center w-full" style="height: 70%">
      <?php
     
      if (isset($_SESSION['error'])) {
        echo "
        <div class='mb-2 bg-red-400 p-1 rounded-md' style='width:210px'>
        <p class='text-black'>" . $_SESSION['error'] . "</p>
        </div>
        ";
        unset($_SESSION['error']);
      }
      ?>
      <div class="username">
        <label>Username</label><br />
        <input type="text" name="username" class="border-black border rounded-md p-1 mb-4" />
      </div>
      <div class="password">
        <label>Password</label><br />
        <input type="text" name="password" class="border-black border rounded-md p-1" />
      </div>

      <button type="submit" class="text-white bg-emerald-800 mt-5 pr-2 p-1 pl-2 rounded-lg"
        style="width:100px">Masuk</button>

    </form>

    <div class="footer_form border-t-2 border-gray-500" style="height: 15%">

    </div>
  </div>
</body>

</html>




<?php

// $error="";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if (empty($_POST['username']) || empty($_POST['password'])) {
    $_SESSION['error'] = "Silahkan isi kedua form";
    header("Location: login.php");
    exit;
  }
  $username = $_POST['username'];
  $password = $_POST['password'];
  $data = mysqli_query($conn, "select * from users where email='$username' and password = '$password' limit 1 ");

  if (mysqli_num_rows($data) == 1) {
    $user = mysqli_fetch_assoc($data);
    // echo $user['email'];

    // jika pakai pattern
    // $pattern = "/tif.uad.ac.id$/";
    // if(preg_match($pattern,$username)){
    //   $_SESSION['role']='admin';
    // }else{
    //   $_SESSION['role'] = 'mahasiswa';
    // }

    if ($user['role'] == 'admin') {
      $_SESSION['role'] = $user['role'];
    } else {
      $_SESSION['role'] = $user['role'];
    }
  }else{
    $_SESSION['error']='Akun anda tidak ditemukan';
  }


  header("Location: login.php");
  exit;


}



// if()
