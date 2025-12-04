<?php
#ID DARI URL
if(empty($_GET['brand'])) {
$idBrand=0;
}else{
$idBrand=$_GET['brand'];
}
#PAPAR HEADER
include 'header.php';
?>
<html>
<div>
    <?php include 'menu2.php'; ?>
</div>
<!-- PANGGIL ISI -->
<div id="isi">
<head>
<h2 style="text-align:center">SENARAI PRODUK IKUT JENAMA
</h2>
</head>
<body>
<?php
$query_jenama = "SELECT * FROM jenama AS t1
INNER JOIN produk  AS t2
ON  t1.idJenama=t2.idJenama
WHERE t1.idJenama=$idBrand
ORDER BY t2.namaProduk ASC";
$papar_query_jenama  = mysqli_query($con, $query_jenama);
if(mysqli_num_rows($papar_query_jenama) > 0){
include 'harga_menu.php';
echo "<hr>";
foreach($papar_query_jenama as $senarai_jenama)
        {
?>
<center>
<!-- PAPAR PRODUK -->
<div class="card">
<div class="gambar">
<img src="gambar/<?php echo $senarai_jenama['gambar']; ?>"
width="auto" height="120px">
</div>
<h3><?php echo $senarai_jenama['namaProduk']; ?></h3>
<p class="price">RM<?php echo $senarai_jenama['harga'];
?></p>

<p>
<form action="produk_detail2.php">
<input type="text" name="id"
value="<?php echo $senarai_jenama['idProduk']; ?>" hidden>
<button type="submit">Detail</button></form>
</p>

<!-- SIMPAN KE TABLE PILIHAN-->
<p>
<form method="POST" action="pilihan_simpan.php">
<input type="text" name="idProduk" value=
"<?php echo $senarai_jenama['idProduk']; ?>" hidden>
<input type="text" name="idPengguna" value=
"<?php echo $_SESSION['id']; ?>" hidden>
<button name="submit" type="submit" onclick="return confirm('ANDA PASTI?')">Pilih</button></a>
</form>

</p>
</div>
<?php
    }
        }else{
    echo "Tiada ditemui jenama ini";
    }
?>
</div>
</center>
<br>
</body>
</html>