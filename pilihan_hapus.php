<?php
include "config.php";
$idDel = $_GET['id'];
mysqli_query($con,"DELETE FROM pilih WHERE
idPilih='$idDel'");
 echo "<script>alert('Pilihan berjaya dihapuskan');
 window.location='pilihan.php'</script>";
 ?>