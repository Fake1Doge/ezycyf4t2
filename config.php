<?php
#SETTING DATABASE
$host="localhost";
$user="root";

#NAMA DB, UBAH DI SINI
$db="pilihancyf4t2";
$password="";

#SAMBUNGAN PANGKALAN DATA
$con = mysqli_connect($host,$user,$password,$db);

#PAPARAN MSG JIKA SAMBUNGAN GAGAL
if (mysqli_connect_errno()){
echo "Pangkalan data tidak berhubung!:
".mysqli_connect_error();
}

#TETAPAN SISTEM-UBAH DI SINI
        $namasys = "SISTEM SOKONGAN PEMILIHAN TEH";
        $kedai = "KEDAI TEH";
        $motto = "Terbaik di Jit Sin";
        $lain2 = "Sejak tahun 1957";
?>