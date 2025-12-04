<?php include 'header.php'; ?>
<html>
<!-- PANGGIL MENU -->
<div id="menu">
    <?php include 'menu2.php'; ?>
</div>
<!-- PANGGIL isi -->
<div id="isi">
<body>
<center>
<h2><U>STATISTIK PILIHAN PENGGUNA</U></h2>
</center>
<table width="90%" border=1 align="left">
<!-- PAPAR MAKLUMAT PRODUK -->
<tr>
<td>BIL</td>
<td>NAMA PENGGUNA</td>
<td>NAMA PRODUK</b></td>
<td>HARGA</td>
<td>GAMBAR</td>
<td>Tindakan</td>
</tr>
<?php
$no=1;
$data1=mysqli_query($con,"
SELECT * FROM pilih AS t1
INNER JOIN PRODUK AS t2
ON t1.idProduk=t2.idProduk
INNER JOIN PENGGUNA AS t3
ON t1.idPengguna=t3.idPengguna
ORDER BY t1.idPilih ASC");
while ($info1=mysqli_fetch_array($data1))
{
?>
<tr>
<td><?php echo $no; ?></td>
<td><?php echo $info1['nama']; ?></td>
<td><?php echo $info1['namaProduk']; ?></td>
<td>RM<?php echo $info1['harga']; ?></td>
<td width="200px"><img src="gambar/
<?php echo $info1['gambar']; ?>" width="auto"
height="120px"></td>
<td>
<a href="pilihan_hapus.php?id=
<?php echo $info1['idPilih'];?>"
onclick="return confirm('ANDA PASTI?')">HAPUS</a></td>
</tr>
</tr>
<?php $no++; } ?>
<tr>
<td colspan="6" align="center">
<font style='font-size:10px'>* Senarai Tamat *<br />
Jumlah Pilihan:
<?php echo $no-1; ?>
</font>
<p><button onclick="javascript:window.print()">
Cetak</button></p>
</td>
</tr>
</table>
</body>
</div>
</html>