<?php
require_once '../../config/database.php';

$kode=$_POST['kode_matkul'];

mysqli_query($conn,"delete from matkul where  kode_matkul='$kode'");

header("Location: dashboard.php" );
exit;

?>