<?php
session_start();
if (isset($_POST['index'])) {
  $index = $_POST['index'];
  $_SESSION['index'] = $index;
  header("Location: create.php");
  exit;
}else{
  header("Location: create.php");
  exit;
}
// if(isset($_POST['matkul'])){
//   $
// }
?>